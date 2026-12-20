package common

import "testing"

func TestParseOutboxItemTypeCaseInsensitive(t *testing.T) {
	cases := []struct {
		in   string
		want OutboxItemType
		ok   bool
	}{
		{"EVENT", OutboxItemEvent, true},
		{"event", OutboxItemEvent, true},
		{"  Event  ", OutboxItemEvent, true},
		{"dispatch_job", OutboxItemDispatchJob, true},
		{"dispatch-job", OutboxItemDispatchJob, true},
		{"DispatchJob", OutboxItemDispatchJob, true},
		{"audit_log", OutboxItemAuditLog, true},
		{"audit-log", OutboxItemAuditLog, true},
		{"auditlog", OutboxItemAuditLog, true},
		{"push", OutboxItemPush, true},
		{"usage", OutboxItemUsage, true},
		{"mail", OutboxItemMail, true},
		{"unknown", "", false},
		{"", "", false},
	}
	for _, tc := range cases {
		got, ok := ParseOutboxItemType(tc.in)
		if ok != tc.ok || got != tc.want {
			t.Errorf("ParseOutboxItemType(%q) = (%q, %v), want (%q, %v)", tc.in, got, ok, tc.want, tc.ok)
		}
	}
}
