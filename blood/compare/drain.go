package main

import (
	"context"
	"slices"
	"strings"
	"sync"

	"github.com/aws/aws-sdk-go-v2/aws"
	awsconfig "github.com/aws/aws-sdk-go-v2/config"
	"github.com/aws/aws-sdk-go-v2/service/sqs"
	sqstypes "github.com/aws/aws-sdk-go-v2/service/sqs/types"
	"github.com/jackc/pgx/v5"
)

// sqsPrefix is the prefix when SQS is used, else "".
func sqsPrefix(url, p string) string {
	if url == "" {
		return ""
	}
	return p
}

type drained struct{ id, queue, group, body string }

// drain receives everything on the queues with a prefix, in order, and writes it to queue_messages without
// the prefix, so that both schedulers' queues have the same names.
func drain(ctx context.Context, dsn, prefix string) error {
	cfg, err := awsconfig.LoadDefaultConfig(ctx)
	if err != nil {
		return err
	}
	client := sqs.NewFromConfig(cfg)
	list, err := client.ListQueues(ctx, &sqs.ListQueuesInput{QueueNamePrefix: aws.String(prefix)})
	if err != nil {
		return err
	}
	// The rows are numbered queue by queue, and the server lists the queues in any order.
	slices.Sort(list.QueueUrls)
	var wg sync.WaitGroup
	got := make([][]drained, len(list.QueueUrls))
	errs := make([]error, len(list.QueueUrls))
	for i, url := range list.QueueUrls {
		wg.Go(func() { got[i], errs[i] = drainQueue(ctx, client, url, prefix) })
	}
	wg.Wait()
	conn, err := pgx.Connect(ctx, dsn)
	if err != nil {
		return err
	}
	defer func() { _ = conn.Close(ctx) }()
	if _, err := conn.Exec(ctx, queueTable); err != nil {
		return err
	}
	var rows [][]any
	for i := range got {
		if errs[i] != nil {
			return errs[i]
		}
		for _, m := range got[i] {
			rows = append(rows, []any{m.id, m.queue, m.group, m.body, int64(len(rows)), int64(0)})
		}
	}
	_, err = conn.CopyFrom(ctx, pgx.Identifier{"queue_messages"},
		[]string{"id", "queue_name", "message_group_id", "payload", "created_at", "visible_at"}, pgx.CopyFromRows(rows))
	return err
}

const queueTable = `CREATE TABLE IF NOT EXISTS queue_messages (id TEXT PRIMARY KEY, queue_name TEXT, message_group_id TEXT,
	payload TEXT, created_at BIGINT, visible_at BIGINT)`

func drainQueue(ctx context.Context, client *sqs.Client, url, prefix string) ([]drained, error) {
	var out []drained
	name := strings.TrimPrefix(url[strings.LastIndex(url, "/")+1:], prefix)
	for {
		r, err := client.ReceiveMessage(ctx, &sqs.ReceiveMessageInput{
			QueueUrl: aws.String(url), MaxNumberOfMessages: 10,
			MessageSystemAttributeNames: []sqstypes.MessageSystemAttributeName{sqstypes.MessageSystemAttributeNameMessageGroupId, sqstypes.MessageSystemAttributeNameMessageDeduplicationId},
		})
		if err != nil {
			return nil, err
		}
		if len(r.Messages) == 0 {
			return out, nil
		}
		var gone []sqstypes.DeleteMessageBatchRequestEntry
		for _, m := range r.Messages {
			id, _, _ := strings.Cut(m.Attributes["MessageDeduplicationId"], ":")
			out = append(out, drained{id: id, queue: name, group: m.Attributes["MessageGroupId"], body: *m.Body})
			gone = append(gone, sqstypes.DeleteMessageBatchRequestEntry{Id: aws.String(id), ReceiptHandle: m.ReceiptHandle})
		}
		if _, err := client.DeleteMessageBatch(ctx, &sqs.DeleteMessageBatchInput{QueueUrl: aws.String(url), Entries: gone}); err != nil {
			return nil, err
		}
	}
}
