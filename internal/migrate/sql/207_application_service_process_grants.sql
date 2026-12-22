-- +goose Up
-- An application's own service account selects a client's flow for its application's scenarios and
-- cancels instances of its application's process managers (docs/process-managers-spec.md section 8.2).
-- The handlers confine it to the applications it is bound to and the clients it may act for. The
-- seeder never rewrites an existing role's permissions, so existing deployments pick the grants up
-- here, once.
INSERT INTO iam_role_permissions (role_id, permission)
SELECT r.id, p.permission
  FROM iam_roles r
 CROSS JOIN (VALUES
        ('platform:application-service:process:bind'),
        ('platform:application-service:process:cancel')
      ) AS p(permission)
 WHERE r.name = 'platform:application-service'
ON CONFLICT DO NOTHING;

-- +goose Down
DELETE FROM iam_role_permissions
 WHERE permission IN (
        'platform:application-service:process:bind',
        'platform:application-service:process:cancel')
   AND role_id IN (SELECT id FROM iam_roles WHERE name = 'platform:application-service');
