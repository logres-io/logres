package example

import (
	"context"

	"github.com/logres-io/go-sdk/usecaseop"
)

type Cmd struct{}
type Evt struct{}

type AliasedOp = usecaseop.Operation[Cmd, Evt]
type AliasedTxOp = usecaseop.TxOperation[Cmd, string]

// LocalOperation has the same name in another package and must not be flagged.
type Operation struct {
	Name string
}

func checkAccess(_ context.Context, _ Cmd) error { return nil }

func validOps() {
	_ = usecaseop.Operation[Cmd, Evt]{
		Name:      "PublicOp",
		Authorize: usecaseop.Public[Cmd],
	}
	_ = usecaseop.Operation[Cmd, Evt]{
		Name:      "CheckedOp",
		Authorize: checkAccess,
	}
	_ = usecaseop.Operation[Cmd, Evt]{
		Name: "InlineOp",
		Authorize: func(_ context.Context, _ Cmd) error {
			return nil
		},
	}
	_ = AliasedOp{
		Name:      "AliasedValid",
		Authorize: checkAccess,
	}
	_ = usecaseop.TxOperation[Cmd, string]{
		Name:      "TxValid",
		Authorize: usecaseop.Public[Cmd],
	}
	_ = usecaseop.Operation[Cmd, Evt]{"PositionalValid", nil, checkAccess, nil}
	_ = Operation{Name: "Unrelated"}
}

func invalidOps() {
	_ = usecaseop.Operation[Cmd, Evt]{} // want `usecaseop\.Operation literal must set Authorize`

	_ = usecaseop.Operation[Cmd, Evt]{ // want `usecaseop\.Operation literal must set Authorize`
		Name: "MissingAuthorize",
	}

	_ = usecaseop.Operation[Cmd, Evt]{ // want `usecaseop\.Operation literal must set Authorize`
		Name:      "NilAuthorize",
		Authorize: nil,
	}

	_ = usecaseop.Operation[Cmd, Evt]{ // want `usecaseop\.Operation literal must set Authorize`
		Name:      "ParenNilAuthorize",
		Authorize: (nil),
	}

	_ = usecaseop.Operation[Cmd, Evt]{ // want `usecaseop\.Operation literal must set Authorize`
		Name:      "TypedNilAuthorize",
		Authorize: (func(context.Context, Cmd) error)(nil),
	}

	_ = usecaseop.Operation[Cmd, Evt]{"PositionalNil", nil, nil, nil} // want `usecaseop\.Operation literal must set Authorize`

	_ = AliasedOp{ // want `usecaseop\.Operation literal must set Authorize`
		Name: "AliasedMissing",
	}

	_ = AliasedOp{ // want `usecaseop\.Operation literal must set Authorize`
		Name:      "AliasedNil",
		Authorize: nil,
	}

	_ = usecaseop.TxOperation[Cmd, string]{ // want `usecaseop\.Operation literal must set Authorize`
		Name: "TxMissing",
	}

	_ = AliasedTxOp{ // want `usecaseop\.Operation literal must set Authorize`
		Name:      "TxNil",
		Authorize: nil,
	}
}
