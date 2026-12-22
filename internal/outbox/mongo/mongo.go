// Package mongo is the MongoDB-backed outbox repository. It is
// schema-compatible with the SDK customer outbox (a single shared
// `outbox_messages` collection discriminated by a `type` field), so the Go
// processor can be pointed at a real customer MongoDB created by the SDK.
//
// Document shape (matches the SDK representation EXACTLY — these
// are the wire types a drop-in must read/write):
//
//	{ id, type, message_group, payload (STRING json), status (INT code),
//	  retry_count (INT), error_message, created_at (RFC3339 STRING),
//	  updated_at (RFC3339 STRING), client_id, payload_size, headers (STRING) }
//
// status codes: 0 PENDING, 9 IN_PROGRESS (claimed), 1 SUCCESS, 2 BAD_REQUEST,
// 3 INTERNAL_ERROR, 4 UNAUTHORIZED, 5 FORBIDDEN, 6 GATEWAY_ERROR. The
// processor claims PENDING (0), DELETEs on success, and on failure bumps
// retry_count + records error_message (retryable -> back to PENDING, always;
// non-retryable -> keeps its status code).
//
// Unlike the SQL backends there is no FOR UPDATE SKIP LOCKED: a claim marks the
// PENDING docs it found with a claim_id of its own and takes only those that
// carry it, so pollers that overlap never share a doc or split a group.
package mongo

import (
	"context"
	"encoding/json"
	"fmt"
	"regexp"
	"slices"
	"strings"
	"time"

	"go.mongodb.org/mongo-driver/v2/bson"
	"go.mongodb.org/mongo-driver/v2/mongo"
	"go.mongodb.org/mongo-driver/v2/mongo/options"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/outbox"
)

const (
	collectionName  = "outbox_messages"
	isoMillisFormat = "2006-01-02T15:04:05.000Z"
)

// Repository is the MongoDB outbox repository.
type Repository struct {
	client *mongo.Client
	coll   *mongo.Collection
}

// New wires a repository against an existing client + database name.
func New(client *mongo.Client, dbName string) *Repository {
	return &Repository{
		client: client,
		coll:   client.Database(dbName).Collection(collectionName),
	}
}

// Connect dials the supplied URI and returns a repository. The caller owns
// the returned client's lifetime via Close.
func Connect(_ context.Context, uri, dbName string) (*Repository, error) {
	// v2's mongo.Connect takes no context (v1 ignored it for the connection).
	client, err := mongo.Connect(options.Client().ApplyURI(uri))
	if err != nil {
		return nil, fmt.Errorf("mongo connect: %w", err)
	}
	return New(client, dbName), nil
}

// Close disconnects the underlying client.
func (r *Repository) Close(ctx context.Context) error { return r.client.Disconnect(ctx) }

// doc is the stored representation. Timestamps + payload + headers are
// STRINGS and status is an INT code — matching the SDK schema.
type doc struct {
	ID           string  `bson:"id"`
	Type         string  `bson:"type"`
	MessageGroup *string `bson:"message_group,omitempty"`
	Payload      string  `bson:"payload"`
	Status       int32   `bson:"status"`
	RetryCount   int32   `bson:"retry_count"`
	ErrorMessage *string `bson:"error_message,omitempty"`
	CreatedAt    string  `bson:"created_at"`
	UpdatedAt    string  `bson:"updated_at"`
}

func (d doc) toItem() outbox.Item {
	created := parseISO(d.CreatedAt)
	updated := parseISO(d.UpdatedAt)
	item := outbox.Item{
		ID:           d.ID,
		ItemType:     common.OutboxItemType(d.Type),
		MessageGroup: d.MessageGroup,
		Payload:      json.RawMessage(d.Payload),
		Status:       common.FromOutboxCode(int(d.Status)),
		AttemptCount: int(d.RetryCount),
		CreatedAt:    created,
		UpdatedAt:    updated,
	}
	if d.ErrorMessage != nil {
		item.StatusMessage = *d.ErrorMessage
	}
	return item
}

// InitSchema creates the indexes (idempotent).
func (r *Repository) InitSchema(ctx context.Context) error {
	_, err := r.coll.Indexes().CreateMany(ctx, []mongo.IndexModel{
		{
			Keys:    bson.D{{Key: "status", Value: 1}, {Key: "type", Value: 1}, {Key: "message_group", Value: 1}, {Key: "created_at", Value: 1}},
			Options: options.Index().SetName("idx_pending"),
		},
		{
			Keys:    bson.D{{Key: "status", Value: 1}, {Key: "type", Value: 1}, {Key: "created_at", Value: 1}},
			Options: options.Index().SetName("idx_stuck"),
		},
		{
			Keys:    bson.D{{Key: "client_id", Value: 1}, {Key: "status", Value: 1}, {Key: "created_at", Value: 1}},
			Options: options.Index().SetName("idx_client_pending"),
		},
		pendingAgeIndex,
	})
	if err != nil {
		return fmt.Errorf("mongo create indexes: %w", err)
	}
	return nil
}

// pendingAgeIndex serves the claim's sort, the oldest first: status = 0, then (created_at, id).
var pendingAgeIndex = mongo.IndexModel{
	Keys:    bson.D{{Key: "status", Value: 1}, {Key: "created_at", Value: 1}, {Key: "id", Value: 1}},
	Options: options.Index().SetName("idx_pending_age"),
}

// CreatePendingAgeIndex adds the index the oldest-first claim sorts on to an existing collection
// (idempotent: createIndexes does nothing for an index that is there already).
func (r *Repository) CreatePendingAgeIndex(ctx context.Context) error {
	if _, err := r.coll.Indexes().CreateOne(ctx, pendingAgeIndex); err != nil {
		return fmt.Errorf("mongo create index idx_pending_age: %w", err)
	}
	return nil
}

// ClaimOrder implements [outbox.ClaimOrderer]: always the oldest first (see ClaimPending).
func (r *Repository) ClaimOrder() outbox.ClaimOrder { return outbox.ClaimOrderAge }

// ClaimPending finds up to batchSize PENDING docs outside skip, the oldest
// first ((created_at, id), like the SQL backends, on idx_pending_age) and flips
// them to IN_PROGRESS. Another claim may run at the same time: a doc goes to
// the one that marks it, and a group's docs are given up while an earlier one is elsewhere.
func (r *Repository) ClaimPending(ctx context.Context, batchSize int, skip outbox.ClaimFilter) ([]outbox.Item, error) {
	// A group with a doc IN_PROGRESS is passed over whole: after a relay dies mid-send those docs
	// wait for RecoverStuck, and sending the group's later docs meanwhile would break its order.
	distinct := r.coll.Distinct(ctx, "message_group", bson.M{
		"status":        int(common.OutboxInProgress),
		"message_group": bson.M{"$exists": true, "$nin": ungroupedValues()},
	})
	var busy []any
	if err := distinct.Err(); err != nil {
		return nil, fmt.Errorf("mongo in-progress groups: %w", err)
	}
	if err := distinct.Decode(&busy); err != nil {
		return nil, fmt.Errorf("mongo in-progress groups: %w", err)
	}
	groups := slices.Clone(skip.Groups)
	for _, g := range busy {
		if s, ok := g.(string); ok {
			groups = append(groups, s)
		}
	}
	skip.Groups = groups
	cur, err := r.coll.Find(ctx,
		claimFilter(skip),
		options.Find().
			SetSort(bson.D{{Key: "created_at", Value: 1}, {Key: "id", Value: 1}}).
			SetLimit(int64(batchSize)))
	if err != nil {
		return nil, fmt.Errorf("mongo find pending: %w", err)
	}
	defer func() { _ = cur.Close(ctx) }()

	var items []outbox.Item
	var ids []string
	for cur.Next(ctx) {
		var d doc
		if err := cur.Decode(&d); err != nil {
			return nil, fmt.Errorf("mongo decode: %w", err)
		}
		items = append(items, d.toItem())
		ids = append(ids, d.ID)
	}
	if err := cur.Err(); err != nil {
		return nil, err
	}
	if len(ids) == 0 {
		return nil, nil
	}

	claimID := bson.NewObjectID().Hex()
	res, err := r.coll.UpdateMany(ctx,
		bson.M{"id": bson.M{"$in": ids}, "status": int(common.OutboxPending)},
		bson.M{"$set": bson.M{"status": int(common.OutboxInProgress), "claim_id": claimID, "updated_at": nowISO()}})
	if err != nil {
		return nil, fmt.Errorf("mongo mark in_progress: %w", err)
	}
	if res.ModifiedCount != int64(len(ids)) {
		if items, err = r.keepClaimed(ctx, items, ids, claimID); err != nil {
			return nil, err
		}
	}
	return r.putBackOutOfOrder(ctx, items, claimID)
}

// keepClaimed drops from items those another claim marked first.
func (r *Repository) keepClaimed(ctx context.Context, items []outbox.Item, ids []string, claimID string) ([]outbox.Item, error) {
	cur, err := r.coll.Find(ctx,
		bson.M{"id": bson.M{"$in": ids}, "status": int(common.OutboxInProgress), "claim_id": claimID},
		options.Find().SetProjection(bson.M{"id": 1}))
	if err != nil {
		return nil, fmt.Errorf("mongo read claimed: %w", err)
	}
	var won []doc
	if err := cur.All(ctx, &won); err != nil {
		return nil, fmt.Errorf("mongo read claimed: %w", err)
	}
	mine := make(map[string]bool, len(won))
	for _, d := range won {
		mine[d.ID] = true
	}
	return slices.DeleteFunc(items, func(it outbox.Item) bool { return !mine[it.ID] }), nil
}

// putBackOutOfOrder drops from a claim, and returns to PENDING, the docs that would go out ahead of
// an earlier doc of their group: one another claim took between this claim's look at the groups in
// progress and its own marks. The look is made after this claim's marks, so of two claims that
// split a group at least the one with the later docs sees the other. The docs are claimed again, in
// order, once the earlier one is settled.
func (r *Repository) putBackOutOfOrder(ctx context.Context, items []outbox.Item, claimID string) ([]outbox.Item, error) {
	var ids, groups []string
	var last time.Time
	for _, it := range items {
		ids = append(ids, it.ID)
		if g := groupOf(it); g != "" {
			if !slices.Contains(groups, g) {
				groups = append(groups, g)
			}
			last = it.CreatedAt // the oldest first
		}
	}
	if len(groups) == 0 {
		return items, nil
	}
	cur, err := r.coll.Find(ctx,
		bson.M{
			"status":        bson.M{"$in": bson.A{int(common.OutboxPending), int(common.OutboxInProgress)}},
			"message_group": bson.M{"$in": groups},
			// A millisecond on, for a created_at written with more digits than formatISOMillis keeps.
			"created_at": bson.M{"$lte": formatISOMillis(last.Add(time.Millisecond))},
			"id":         bson.M{"$nin": ids},
		},
		options.Find().SetProjection(bson.M{"id": 1, "message_group": 1, "created_at": 1}))
	if err != nil {
		return nil, fmt.Errorf("mongo claim order check: %w", err)
	}
	var others []doc
	if err := cur.All(ctx, &others); err != nil {
		return nil, fmt.Errorf("mongo claim order check: %w", err)
	}
	earliest := map[string]outbox.Item{}
	for _, d := range others {
		it := d.toItem()
		if e, ok := earliest[groupOf(it)]; !ok || before(it, e) {
			earliest[groupOf(it)] = it
		}
	}
	var back []string
	items = slices.DeleteFunc(items, func(it outbox.Item) bool {
		e, ok := earliest[groupOf(it)]
		if !ok || !before(e, it) {
			return false
		}
		back = append(back, it.ID)
		return true
	})
	if len(back) == 0 {
		return items, nil
	}
	if _, err := r.coll.UpdateMany(ctx,
		bson.M{"id": bson.M{"$in": back}, "status": int(common.OutboxInProgress), "claim_id": claimID},
		bson.M{"$set": bson.M{"status": int(common.OutboxPending), "updated_at": nowISO()}}); err != nil {
		return nil, fmt.Errorf("mongo put back out of order: %w", err)
	}
	return items, nil
}

// groupOf is an item's message group, "" for none.
func groupOf(it outbox.Item) string {
	if it.MessageGroup == nil {
		return ""
	}
	return *it.MessageGroup
}

// before is the claim's order: (created_at, id).
func before(a, b outbox.Item) bool {
	if c := a.CreatedAt.Compare(b.CreatedAt); c != 0 {
		return c < 0
	}
	return a.ID < b.ID
}

// claimFilter selects the PENDING docs a claim may take: not in a skipped
// group, not an ungrouped doc of a skipped type, not a skipped doc.
func claimFilter(skip outbox.ClaimFilter) bson.M {
	f := bson.M{"status": int(common.OutboxPending)}
	if len(skip.Groups) > 0 {
		f["message_group"] = bson.M{"$nin": skip.Groups} // a missing or null group matches $nin
	}
	if len(skip.Types) > 0 {
		types := make([]string, 0, len(skip.Types))
		for _, t := range skip.Types {
			types = append(types, string(t))
		}
		f["$nor"] = bson.A{bson.M{"message_group": bson.M{"$in": ungroupedValues()}, "type": bson.M{"$in": types}}}
	}
	if len(skip.IDs) > 0 {
		f["id"] = bson.M{"$nin": skip.IDs}
	}
	return f
}

// ungroupedValues are the message_group values of an ungrouped doc: missing or
// null ($in null matches both) or empty.
func ungroupedValues() bson.A { return bson.A{nil, ""} }

// MarkSuccess deletes successfully dispatched docs (SUCCESS is terminal; the
// platform now owns the message, so the customer collection stays bounded).
func (r *Repository) MarkSuccess(ctx context.Context, ids []string) error {
	if len(ids) == 0 {
		return nil
	}
	_, err := r.coll.DeleteMany(ctx, bson.M{"id": bson.M{"$in": ids}})
	return err
}

// MarkFailed bumps retry_count, records error_message, and sets the status.
// Requeued docs are returned to PENDING (0) so a later poll re-claims them;
// the others keep their code. Mirrors the SQL backends.
func (r *Repository) MarkFailed(ctx context.Context, ids []string, status common.OutboxStatus, msg string, requeue bool) error {
	if len(ids) == 0 {
		return nil
	}
	newStatus := status.Code()
	if requeue {
		newStatus = int(common.OutboxPending)
	}
	_, err := r.coll.UpdateMany(ctx,
		bson.M{"id": bson.M{"$in": ids}},
		bson.M{
			"$set": bson.M{"status": newStatus, "error_message": msg, "updated_at": nowISO()},
			"$inc": bson.M{"retry_count": 1},
		})
	return err
}

// RecoverStuck resets IN_PROGRESS docs older than olderThan back to PENDING.
// updated_at is an RFC3339 string, so the cutoff is compared lexically (RFC3339
// is lexicographically ordered for a fixed offset — the SDK writes UTC "Z").
// Release returns claimed (IN_PROGRESS) docs to PENDING without a failure
// penalty. Used by block-on-error to re-run a group's undispatched items in
// order behind a failed one.
func (r *Repository) Release(ctx context.Context, ids []string) error {
	if len(ids) == 0 {
		return nil
	}
	_, err := r.coll.UpdateMany(ctx,
		bson.M{"id": bson.M{"$in": ids}, "status": int(common.OutboxInProgress)},
		bson.M{"$set": bson.M{"status": int(common.OutboxPending), "updated_at": nowISO()}})
	return err
}

// Requeue resets docs to PENDING from any status, clearing retry_count + error
// for a fresh attempt (the state machine's Unblock-retry of a poison item).
func (r *Repository) Requeue(ctx context.Context, ids []string) error {
	if len(ids) == 0 {
		return nil
	}
	_, err := r.coll.UpdateMany(ctx,
		bson.M{"id": bson.M{"$in": ids}},
		bson.M{"$set": bson.M{"status": int(common.OutboxPending), "retry_count": 0, "error_message": "", "updated_at": nowISO()}})
	return err
}

// MarkSkipped puts outbox.SkippedMarker in place of a leading
// outbox.BlockingMarker in the docs' error_message (once), leaving their
// status alone.
func (r *Repository) MarkSkipped(ctx context.Context, ids []string) error {
	if len(ids) == 0 {
		return nil
	}
	msg := bson.M{"$ifNull": bson.A{"$error_message", ""}}
	withoutBlocking := bson.M{"$cond": bson.A{
		bson.M{"$eq": bson.A{bson.M{"$indexOfCP": bson.A{msg, outbox.BlockingMarker}}, 0}},
		bson.M{"$substrCP": bson.A{msg, len(outbox.BlockingMarker), bson.M{"$strLenCP": msg}}},
		msg,
	}}
	_, err := r.coll.UpdateMany(ctx,
		bson.M{"id": bson.M{"$in": ids}, "error_message": bson.M{"$not": markerPattern(outbox.SkippedMarker)}},
		mongo.Pipeline{{{Key: "$set", Value: bson.M{
			"error_message": bson.M{"$concat": bson.A{outbox.SkippedMarker, withoutBlocking}},
			"updated_at":    nowISO(),
		}}}})
	return err
}

// MarkLegacyRefusals prefixes outbox.SkippedBeforeUpgradeMarker to the
// error_message of docs in a non-retryable failure status (2 BAD_REQUEST,
// 5 FORBIDDEN) that carry no marker.
func (r *Repository) MarkLegacyRefusals(ctx context.Context) (int, error) {
	res, err := r.coll.UpdateMany(ctx,
		bson.M{
			"status": bson.M{"$in": terminalFailureCodes()},
			"error_message": bson.M{"$not": markerPattern(
				outbox.BlockingMarker, outbox.SkippedMarker, outbox.SkippedBeforeUpgradeMarker)},
		},
		mongo.Pipeline{{{Key: "$set", Value: bson.M{
			"error_message": bson.M{"$concat": bson.A{
				outbox.SkippedBeforeUpgradeMarker, bson.M{"$ifNull": bson.A{"$error_message", ""}},
			}},
			"updated_at": nowISO(),
		}}}})
	if err != nil {
		return 0, err
	}
	return int(res.ModifiedCount), nil
}

func terminalFailureCodes() bson.A {
	return bson.A{common.OutboxBadRequest.Code(), common.OutboxForbidden.Code()}
}

// RequeueRetryableFailures returns docs in a retryable failure status
// (3 INTERNAL_ERROR, 4 UNAUTHORIZED, 6 GATEWAY_ERROR) to PENDING, keeping
// retry_count and error_message.
func (r *Repository) RequeueRetryableFailures(ctx context.Context) (int, error) {
	res, err := r.coll.UpdateMany(ctx,
		bson.M{"status": bson.M{"$in": bson.A{
			common.OutboxInternalError.Code(), common.OutboxUnauthorized.Code(), common.OutboxGatewayError.Code(),
		}}},
		bson.M{"$set": bson.M{"status": int(common.OutboxPending), "updated_at": nowISO()}})
	if err != nil {
		return 0, err
	}
	return int(res.ModifiedCount), nil
}

// BlockingFailures returns each message group's oldest doc in a non-retryable
// failure status (2 BAD_REQUEST, 5 FORBIDDEN) marked outbox.BlockingMarker.
func (r *Repository) BlockingFailures(ctx context.Context) ([]outbox.Item, error) {
	cur, err := r.coll.Find(ctx,
		bson.M{
			"status":        bson.M{"$in": terminalFailureCodes()},
			"message_group": bson.M{"$nin": ungroupedValues()},
			"error_message": markerPattern(outbox.BlockingMarker),
		},
		options.Find().
			SetSort(bson.D{{Key: "created_at", Value: 1}, {Key: "id", Value: 1}}).
			SetProjection(bson.M{"payload": 0}))
	if err != nil {
		return nil, fmt.Errorf("mongo find blocking failures: %w", err)
	}
	defer func() { _ = cur.Close(ctx) }()
	var out []outbox.Item
	seen := map[string]bool{}
	for cur.Next(ctx) {
		var d doc
		if err := cur.Decode(&d); err != nil {
			return nil, fmt.Errorf("mongo decode: %w", err)
		}
		if d.MessageGroup == nil || seen[*d.MessageGroup] {
			continue // the group's oldest came first
		}
		seen[*d.MessageGroup] = true
		out = append(out, d.toItem())
	}
	return out, cur.Err()
}

// markerPattern matches an error_message starting with one of markers.
func markerPattern(markers ...string) bson.Regex {
	quoted := make([]string, len(markers))
	for i, m := range markers {
		quoted[i] = regexp.QuoteMeta(m)
	}
	return bson.Regex{Pattern: "^(" + strings.Join(quoted, "|") + ")"}
}

func (r *Repository) RecoverStuck(ctx context.Context, olderThan time.Duration) (int, error) {
	cutoff := formatISOMillis(time.Now().Add(-olderThan))
	res, err := r.coll.UpdateMany(ctx,
		bson.M{"status": int(common.OutboxInProgress), "updated_at": bson.M{"$lt": cutoff}},
		bson.M{"$set": bson.M{"status": int(common.OutboxPending), "updated_at": nowISO()}})
	if err != nil {
		return 0, err
	}
	return int(res.ModifiedCount), nil
}

// Healthy pings the server.
func (r *Repository) Healthy(ctx context.Context) bool {
	c, cancel := context.WithTimeout(ctx, 2*time.Second)
	defer cancel()
	return r.client.Ping(c, nil) == nil
}

func formatISOMillis(t time.Time) string {
	return t.UTC().Format(isoMillisFormat)
}

func parseISO(s string) time.Time {
	if t, err := time.Parse(time.RFC3339Nano, s); err == nil {
		return t
	}
	t, _ := time.Parse(time.RFC3339, s)
	return t
}

// nowISO is the fixed millisecond UTC ISO-8601 string form
// ("2006-01-02T15:04:05.000Z") the SDKs write for created_at / updated_at,
// keeping lexical ordering monotonic across millisecond writes.
func nowISO() string { return formatISOMillis(time.Now()) }

var _ outbox.Repository = (*Repository)(nil)
