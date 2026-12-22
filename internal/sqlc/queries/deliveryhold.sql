-- name: DeliveryHoldStart :exec
INSERT INTO msg_delivery_holds (kind, target_id, started_at)
VALUES (@kind, @target_id, clock_timestamp())
ON CONFLICT (kind, target_id) WHERE ended_at IS NULL DO NOTHING;

-- name: DeliveryHoldEnd :exec
UPDATE msg_delivery_holds SET ended_at = GREATEST(clock_timestamp(), started_at)
WHERE kind = @kind AND target_id = @target_id AND ended_at IS NULL;

-- name: DeliveryHoldsSince :many
-- The holds a job made at since has waited behind: its subscription's, its
-- connection's (its own, or its subscription's) and its pool's.
SELECT h.started_at, h.ended_at
FROM msg_delivery_holds h
WHERE (h.ended_at IS NULL OR h.ended_at > @since)
  AND ((h.kind = 'SUBSCRIPTION' AND h.target_id = @subscription_id)
    OR (h.kind = 'POOL' AND h.target_id = sqlc.narg(pool_id)::text)
    OR (h.kind = 'CONNECTION' AND h.target_id IN (
          sqlc.narg(connection_id)::text,
          (SELECT s.connection_id FROM msg_subscriptions s WHERE s.id = @subscription_id))))
ORDER BY h.started_at;
