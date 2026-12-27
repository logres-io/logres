package main

// seedSQL makes targets of every kind the scheduler treats differently.
var seedSQL = []string{
	`SELECT setseed(0.42)`,
	`INSERT INTO tnt_clients (id, name, identifier) VALUES
	   ('clt_a', 'A', 'acme'), ('clt_b', 'B', 'beta.co_za x'), ('clt_c', 'C', 'gamma')`,
	`INSERT INTO msg_dispatch_pools (id, code, name, client_identifier, status) VALUES
	   ('dpl_a', 'main', 'a', 'acme', 'ACTIVE'), ('dpl_b', 'shared', 'b', NULL, 'ACTIVE'),
	   ('dpl_s', 'slow', 's', 'acme', 'SUSPENDED'), ('dpl_x', 'old', 'x', NULL, 'ARCHIVED')`,
	`INSERT INTO msg_connections (id, code, name, service_account_id, status) VALUES
	   ('con_a', 'a', 'a', 'sac_1', 'ACTIVE'), ('con_p', 'p', 'p', 'sac_1', 'PAUSED'), ('con_d', 'd', 'd', 'sac_1', 'DISABLED')`,
	`INSERT INTO msg_subscriptions (id, code, name, target, connection_id, status, queue) VALUES
	   ('sub_a', 'a', 'a', 'http://x', 'con_a', 'ACTIVE', NULL),
	   ('sub_h', 'h', 'h', 'http://x', 'con_a', 'ACTIVE', ' high_priority '),
	   ('sub_o', 'o', 'o', 'http://x', NULL, 'ACTIVE', 'other'),
	   ('sub_p', 'p', 'p', 'http://x', 'con_a', 'PAUSED', NULL),
	   ('sub_c', 'c', 'c', 'http://x', 'con_p', 'ACTIVE', NULL),
	   ('sub_r', 'r', 'r', 'http://x', 'con_a', 'ACTIVE', NULL)`,
	`INSERT INTO msg_subscription_replays (id, subscription_id, from_at, to_at, status) VALUES
	   ('rpl_1', 'sub_r', now(), now(), 'RUNNING'), ('rpl_2', 'sub_a', now(), now(), 'COMPLETED')`,
	// More than ParkAbove jobs behind a pause.
	`INSERT INTO msg_dispatch_jobs (id, code, target_url, message_group, subscription_id, mode, sequence, created_at, updated_at)
	 SELECT 'P' || lpad(n::text, 12, '0'), 'a:b:c:d', 'http://x', CASE WHEN n % 10 = 0 THEN NULL ELSE 'paused:' || n % 97 END, 'sub_p', 'IMMEDIATE',
	        n % 7, now() - interval '2 hours' + n * interval '1 millisecond', now() - interval '2 hours'
	   FROM generate_series(1, 11000) n`,
}

// jobsSQL makes the mixed jobs. A group's jobs have mixed modes, sequences and states.
const jobsSQL = `
INSERT INTO msg_dispatch_jobs (id, code, target_url, message_group, sequence, mode, client_id, dispatch_pool_id,
                               subscription_id, connection_id, queue, status, scheduled_for, created_at, updated_at)
SELECT 'J' || lpad(n::text, 12, '0'), 'a:b:c:d', 'http://x',
       CASE WHEN r1 < 0.15 THEN NULL WHEN r1 < 0.16 THEN 'od"d {group}, \ <é>&' || g %% 3 ELSE 'orders:' || g END,
       CASE WHEN r2 < 0.7 THEN 99 ELSE (r2 * 1000)::int %% 5 END,
       (ARRAY['IMMEDIATE', 'NEXT_ON_ERROR', 'BLOCK_ON_ERROR', 'BLOCK_ON_ERROR', ''])[1 + g %% 5],
       (ARRAY['clt_a', 'clt_b', 'clt_c', 'clt_gone', NULL])[1 + g %% 5],
       (ARRAY['dpl_a', 'dpl_b', NULL, NULL, 'dpl_a', 'dpl_gone', 'dpl_s', 'dpl_x'])[1 + g %% 8],
       (ARRAY['sub_a', 'sub_h', 'sub_o', NULL, 'sub_a', 'sub_c', 'sub_r', 'sub_a', 'sub_h'])[1 + g %% 9],
       (ARRAY[NULL, NULL, NULL, 'con_a', NULL, NULL, NULL, NULL, NULL, 'con_d'])[1 + g %% 10],
       CASE WHEN r3 < 0.05 THEN 'high_priority' WHEN r3 < 0.08 THEN 'DEFAULT' WHEN r3 < 0.1 THEN 'nonsense' END,
       CASE WHEN r4 < 0.01 THEN 'FAILED' WHEN r4 < 0.012 THEN 'ERROR' WHEN r4 < 0.05 THEN 'COMPLETED'
            WHEN r4 < 0.07 THEN 'QUEUED' WHEN r4 < 0.09 THEN 'PROCESSING' ELSE 'PENDING' END,
       CASE WHEN r5 < 0.01 THEN now() + interval '3 hours' WHEN r5 < 0.2 THEN now() - interval '1 minute' END,
       now() - interval '1 day' + n * interval '1.000001 second',
       CASE WHEN r5 < 0.5 THEN now() - interval '20 minutes' ELSE now() - interval '80 minutes' END
  FROM (SELECT n, floor(random() * 700)::int AS g, random() r1, random() r2, random() r3, random() r4, random() r5
          FROM generate_series(1, %d) n) s`

// returnedSQL remembers the jobs that the scan for stale jobs may return while the schedulers run.
const returnedSQL = `CREATE TABLE cmp_returned AS SELECT id, status FROM msg_dispatch_jobs WHERE status IN ('QUEUED', 'PROCESSING')`

func orderSQL(in, returned string) string {
	return `SELECT message_group_id || ': ' || string_agg(id, ' ' ORDER BY created_at) FROM queue_messages
	    WHERE message_group_id IS NOT NULL AND id ` + in + ` (SELECT id FROM cmp_returned` + returned + `)
	    GROUP BY message_group_id ORDER BY message_group_id COLLATE "C"`
}

// comparisons are statements whose text rows must be the same in both databases.
var comparisons = []struct{ name, sql string }{
	{"messages, with their exact body", `SELECT concat_ws('|', id, queue_name, message_group_id, payload) FROM queue_messages ORDER BY id COLLATE "C"`},
	// A returned job goes after what was sent already, and that differs with the time when the scan comes.
	{"order of a group's waiting jobs", orderSQL("NOT IN", "")},
	// Both return the jobs of each status in a statement of its own, and a claim may come between the two.
	{"order of returned QUEUED jobs", orderSQL("IN", " WHERE status = 'QUEUED'")},
	{"order of returned PROCESSING jobs", orderSQL("IN", " WHERE status = 'PROCESSING'")},
	{"jobs: status, reason, parked", `SELECT concat_ws('|', id, status, last_error, parked, queued_at IS NOT NULL, updated_at > now() - interval '10 minutes')
	    FROM msg_dispatch_jobs ORDER BY id COLLATE "C"`},
	{"parked targets", `SELECT concat_ws('|', subscription_id, connection_id, dispatch_pool_id) FROM msg_parked_targets ORDER BY 1`},
	{"messages sent for jobs not QUEUED", `SELECT m.id FROM queue_messages m JOIN msg_dispatch_jobs j ON j.id = m.id WHERE j.status <> 'QUEUED' ORDER BY 1`},
	{"two messages with one order number", `SELECT created_at::text FROM queue_messages GROUP BY created_at HAVING count(*) > 1`},
}
