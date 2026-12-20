package usecaseop

import "context"

type Plan[E any] struct{}

type Operation[C any, E any] struct {
	Name      string
	Validate  func(ctx context.Context, cmd C) error
	Authorize func(ctx context.Context, cmd C) error
	Execute   func(ctx context.Context, cmd C) (Plan[E], error)
}

type TxOperation[C any, R any] struct {
	Name      string
	Validate  func(ctx context.Context, cmd C) error
	Authorize func(ctx context.Context, cmd C) error
	Execute   func(ctx context.Context, cmd C) (R, error)
}

func Public[C any](_ context.Context, _ C) error { return nil }
