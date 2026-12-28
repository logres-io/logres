package event

import (
	"strings"
	"testing"

	"github.com/stretchr/testify/assert"
)

func TestEventProblem(t *testing.T) {
	ok := func() *Event { return New("shop:orders:order:placed", "s", "", nil) }
	assert.Empty(t, ok().Problem())

	long := func(n int) *string { s := strings.Repeat("é", n); return &s }
	for want, change := range map[string]func(e *Event){
		"id may have at most 13 characters":                 func(e *Event) { e.ID = "12345678901234" },
		"type may have at most 200 characters":              func(e *Event) { e.Type = strings.Repeat("a:", 101) },
		"each part of type may have at most 100 characters": func(e *Event) { e.Type = "a:b:" + *long(101) },
		"clientId may have at most 17 characters":           func(e *Event) { e.ClientID = long(18) },
		"messageGroup may have at most 200 characters":      func(e *Event) { e.MessageGroup = long(201) },
		"subject contains a NUL character":                  func(e *Event) { e.Subject = "a\x00" },
		"contextData[1] contains a NUL character":           func(e *Event) { e.Context = []ContextEntry{{Key: "k"}, {Key: "k", Value: "\x00"}} },
	} {
		e := ok()
		change(e)
		assert.Equal(t, want, e.Problem())
	}

	e := ok()
	e.Subject = *long(500)
	e.ID = "1234567890123  "
	e.Type = "a:b:c:" + *long(150)
	assert.Empty(t, e.Problem(), "characters are counted, not bytes; PostgreSQL cuts spaces off; only three parts are columns")
}

func TestSameJSON_NumbersByValue(t *testing.T) {
	for _, c := range [][2]string{
		{`1e3`, `1000`},
		{`1.0`, `1`},
		{`-0`, `0`},
		{`0.0e5`, `0`},
		{`1E-3`, `0.001`},
		{`[12.50e1]`, `[125]`},
		{`{"a":-1.5e+2}`, `{"a":-150}`},
		{`1e999999999`, `10e999999998`},
	} {
		assert.True(t, sameJSON([]byte(c[0]), []byte(c[1])), c)
	}
	for _, c := range [][2]string{
		{`1e3`, `100`},
		{`1`, `-1`},
		{`9007199254740993`, `9007199254740992`},
		{`0.1`, `0.10000000000000001`},
		{`1000`, `"1000"`},
		{`1e99999999999999999999`, `1e99999999999999999998`},
	} {
		assert.False(t, sameJSON([]byte(c[0]), []byte(c[1])), c)
	}
}
