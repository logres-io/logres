package main

import (
	"testing"

	"github.com/spf13/cobra"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"
)

// The outbox poller takes its credentials from the service's own variables.
// A service on the logres spelling must serve it as one on the legacy
// spelling does.
func TestResolveEnvFlagMultiReadsTheLogresSpellingOfEachName(t *testing.T) {
	names := []string{"FC_OUTBOX_CLIENT_ID", "FLOWCATALYST_CLIENT_ID"}
	newCmd := func() *cobra.Command {
		cmd := &cobra.Command{}
		cmd.Flags().String("client-id", "", "")
		return cmd
	}
	clear := func(t *testing.T) {
		for _, n := range []string{"FC_OUTBOX_CLIENT_ID", "LOGRES_OUTBOX_CLIENT_ID", "FLOWCATALYST_CLIENT_ID", "LOGRES_CLIENT_ID"} {
			t.Setenv(n, "")
		}
	}

	t.Run("the service's logres variable", func(t *testing.T) {
		clear(t)
		t.Setenv("LOGRES_CLIENT_ID", "svc")
		assert.Equal(t, "svc", resolveEnvFlagMulti(newCmd(), "client-id", names...))
	})
	t.Run("the service's legacy variable", func(t *testing.T) {
		clear(t)
		t.Setenv("FLOWCATALYST_CLIENT_ID", "old")
		assert.Equal(t, "old", resolveEnvFlagMulti(newCmd(), "client-id", names...))
	})
	t.Run("the poller's own variable comes before the service's", func(t *testing.T) {
		clear(t)
		t.Setenv("LOGRES_CLIENT_ID", "svc")
		t.Setenv("FC_OUTBOX_CLIENT_ID", "poller")
		assert.Equal(t, "poller", resolveEnvFlagMulti(newCmd(), "client-id", names...))
	})
	t.Run("a flag that was passed wins", func(t *testing.T) {
		clear(t)
		t.Setenv("LOGRES_CLIENT_ID", "svc")
		cmd := newCmd()
		require.NoError(t, cmd.Flags().Set("client-id", "flag"))
		assert.Equal(t, "flag", resolveEnvFlagMulti(cmd, "client-id", names...))
	})
}
