package pushgw

import (
	"context"
	"fmt"

	"seroni.logres.io/go/push"

	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/client"
	"github.com/logres-io/logres/internal/platform/shared/sdk"
)

// TicketClients resolves the client a ticket names to the client id the gateway logs pushes under
// (the module's push.TicketClientResolver). A framework service mints its tickets, and writes its
// PUSH rows, naming its client by identifier; ingest logs the push under the client's id
// (sdk.ResolveEventClient), so a stream filed under the identifier would never hear it.
//
// A claim with the shape of a client id (ids.ParseClientID) is taken as it is, as before: no lookup,
// no existence check. Any other claim is an identifier, looked up with ingest's client-code lookup
// (sdk.ClientCodes); one that names no client is push.ErrUnknownClient, and the ticket grants
// nothing. There is no access check: the application signs the ticket with its own key and so
// decides the client it serves, and a stream hears only pushes ingest accepted under that client
// for the application's topics through a credential it checked. A failing read is an error (500).
// Nothing is cached, as for ingest: the module asks once per application and client in a subscribe.
type TicketClients struct {
	Clients *client.Repository
}

var _ push.TicketClientResolver = (*TicketClients)(nil)

// NewTicketClients returns the resolver over the client repository of the platform database.
func NewTicketClients(clients *client.Repository) *TicketClients {
	return &TicketClients{Clients: clients}
}

// ResolveClient implements push.TicketClientResolver. The application does not change the answer:
// identifiers and ids are the platform's, the same for every application.
func (tc *TicketClients) ResolveClient(ctx context.Context, _, claim string) (string, error) {
	if _, err := ids.ParseClientID(claim); err == nil {
		return claim, nil
	}
	id, err := sdk.NewClientCodes(tc.Clients).Resolve(ctx, claim)
	if err != nil {
		return "", fmt.Errorf("push gateway: resolve a ticket's client: %w", err)
	}
	if id == nil {
		return "", fmt.Errorf("%w: no client has the identifier %s", push.ErrUnknownClient, claim)
	}
	return *id, nil
}
