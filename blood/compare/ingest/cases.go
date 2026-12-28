package main

import (
	"context"
	"encoding/base64"
	"encoding/json"
	"fmt"
	"maps"
	"slices"
	"strings"
	"time"

	"github.com/golang-jwt/jwt/v5"
	"github.com/jackc/pgx/v5"

	"github.com/logres-io/logres/internal/platform/auth/jwtkeys"
	"github.com/logres-io/logres/internal/platform/shared/idtime"
	"github.com/logres-io/logres/internal/tsid"
)

type request struct {
	name, method, path string
	headers            map[string]string
	body               string
}

const (
	one   = "/api/events"
	batch = "/api/events/batch"
	write = "platform:messaging:batch:events-write"
)

type mint struct {
	keys map[string]jwtkeys.Key
	now  time.Time
}

func newMint(keys map[string]jwtkeys.Key) mint { return mint{keys, time.Now()} }

func must[T any](v T, err error) T {
	if err != nil {
		panic(err)
	}
	return v
}

// token is an anchor's, with the claims that are given in place of its own; nil takes one away.
func (m mint) token(changes jwt.MapClaims) string { return m.signed(jwtkeys.RS256, changes) }

func (m mint) signed(alg string, changes jwt.MapClaims) string {
	c := jwt.MapClaims{
		"iss": issuer, "aud": issuer, "sub": "prn_cmp", "iat": m.now.Unix(), "nbf": m.now.Unix(), "exp": m.now.Add(time.Hour).Unix(), "jti": "x",
		"type": "SERVICE", "tier": "ANCHOR", "scope": write, "name": "Cmp", "clients": []string{"*"}, "roles": []string{}, "applications": []string{"*"},
		"all_applications": true, "token_use": "api",
	}
	maps.Copy(c, changes)
	maps.DeleteFunc(c, func(_ string, v any) bool { return v == nil })
	return must(jwtkeys.Sign(jwtkeys.NewStatic([]jwtkeys.Key{m.keys[alg]}, nil), alg, c, nil))
}

func bearer(token string) map[string]string {
	return map[string]string{"Authorization": "Bearer " + token, "Content-Type": "application/json"}
}

func quoted(s string) string { return string(must(json.Marshal(s))) }

// idAt is the TSID of an instant.
func idAt(t time.Time, n int64) string { return tsid.FromLong(t.UnixMilli()<<22 | n) }

func cases(m mint, now time.Time) []request {
	var out []request
	anchor := bearer(m.token(nil))
	add := func(name, path string, headers map[string]string, body string) {
		out = append(out, request{name: name, method: "POST", path: path, headers: headers, body: body})
	}
	items := func(s ...string) string { return `{"items":[` + strings.Join(s, ",") + `]}` }
	n := 0
	// item is a good one with a place of its own; more is added to it.
	item := func(more string) string {
		n++
		if more != "" {
			more = "," + more
		}
		return fmt.Sprintf(`{"type":"shop:orders:order:placed","source":"cmp","subject":"s%d","data":{"n":%d}%s}`, n, n, more)
	}
	event := func(more string) string {
		return strings.Replace(item(more), `"type"`, `"eventType"`, 1)
	}

	// Who may write.
	who := []struct {
		name    string
		headers map[string]string
	}{
		{"nobody", map[string]string{"Content-Type": "application/json"}},
		{"basic", map[string]string{"Authorization": "Basic eDp5"}},
		{"bearer without a token", map[string]string{"Authorization": "Bearer "}},
		{"small letters", map[string]string{"Authorization": "bearer   " + m.token(nil)}},
		{"garbage", bearer("abc")},
		{"three parts of garbage", bearer("a.b.c")},
		{"a handle", bearer(strings.Repeat("a", 43))},
		{"no permission", bearer(m.token(jwt.MapClaims{"scope": "platform:messaging:event:view"}))},
		{"wildcard", bearer(m.token(jwt.MapClaims{"scope": "x platform:*:*:*"}))},
		{"short wildcard", bearer(m.token(jwt.MapClaims{"scope": "* platform:*"}))},
		{"by role", bearer(m.token(jwt.MapClaims{"scope": nil, "roles": []string{"cmp:none", "cmp:reader", "cmp:writer"}}))},
		{"by another role", bearer(m.token(jwt.MapClaims{"scope": nil, "roles": []string{"cmp:reader"}}))},
		{"scope before role", bearer(m.token(jwt.MapClaims{"scope": "a:b:c:d", "roles": []string{"cmp:writer"}}))},
		{"no scope, no role", bearer(m.token(jwt.MapClaims{"scope": nil}))},
		{"a user with nothing", bearer(m.token(jwt.MapClaims{"scope": nil, "type": "USER"}))},
		{"a user", bearer(m.token(jwt.MapClaims{"type": "USER"}))},
		{"identity", bearer(m.token(jwt.MapClaims{"token_use": "identity"}))},
		{"no use", bearer(m.token(jwt.MapClaims{"token_use": nil}))},
		{"no use, no audience", bearer(m.token(jwt.MapClaims{"token_use": nil, "aud": nil}))},
		{"no audience", bearer(m.token(jwt.MapClaims{"aud": nil}))},
		{"empty audience", bearer(m.token(jwt.MapClaims{"aud": ""}))},
		{"audiences", bearer(m.token(jwt.MapClaims{"aud": []string{"x", issuer}}))},
		{"another audience", bearer(m.token(jwt.MapClaims{"aud": "x"}))},
		{"another issuer", bearer(m.token(jwt.MapClaims{"iss": "x"}))},
		{"session", bearer(m.token(jwt.MapClaims{"token_use": "session"}))},
		{"client assertion", bearer(m.token(jwt.MapClaims{"token_use": "client_assertion"}))},
		{"half signed in", bearer(m.token(jwt.MapClaims{"prp": "x"}))},
		{"expired", bearer(m.token(jwt.MapClaims{"exp": m.now.Add(-2 * time.Second).Unix()}))},
		{"never expires", bearer(m.token(jwt.MapClaims{"exp": nil}))},
		{"too early", bearer(m.token(jwt.MapClaims{"nbf": m.now.Add(time.Hour).Unix()}))},
		{"made later", bearer(m.token(jwt.MapClaims{"iat": m.now.Add(time.Hour).Unix()}))},
		{"exp as text", bearer(m.token(jwt.MapClaims{"exp": "soon"}))},
		{"no subject", bearer(m.token(jwt.MapClaims{"sub": nil}))},
		{"EdDSA", bearer(m.signed(jwtkeys.EdDSA, nil))},
		{"signature cut", bearer(m.token(nil)[:300])},
		{"wrong signature", bearer(flip(m.token(nil)))},
		{"no signature", bearer(unsigned(m.token(nil)))},
		{"padded", bearer(m.token(nil) + "=")},
		{"tier unknown", bearer(m.token(jwt.MapClaims{"tier": "OTHER"}))},
	}
	for _, w := range who {
		add("batch: "+w.name, batch, w.headers, items(item("")))
	}
	add("one: nobody", one, map[string]string{}, event(""))
	add("one: no permission", one, bearer(m.token(jwt.MapClaims{"scope": nil})), event(""))
	add("body before permission", batch, bearer(m.token(jwt.MapClaims{"scope": nil})), `{"items":5}`)
	out = append(out, request{name: "cookie", method: "POST", path: batch, headers: map[string]string{"Cookie": "fc_session=" + m.token(nil), "Content-Type": "application/json"}, body: items(item(""))})
	out = append(out, request{name: "PUT", method: "PUT", path: batch, headers: anchor, body: items(item(""))})
	out = append(out, request{name: "a path below", method: "POST", path: batch + "/x", headers: anchor, body: items(item(""))})

	// Whose data.
	callers := []struct {
		name  string
		claim jwt.MapClaims
	}{
		{"anchor", nil},
		{"one client", jwt.MapClaims{"tier": "CLIENT", "clients": []string{"clt_one:one"}}},
		{"one bare client", jwt.MapClaims{"tier": "CLIENT", "clients": []string{"clt_one"}}},
		{"two clients", jwt.MapClaims{"tier": "PARTNER", "clients": []string{"clt_one:one", "clt_two:two"}}},
		{"no client", jwt.MapClaims{"tier": "PARTNER", "clients": []string{}}},
		{"star, not anchor", jwt.MapClaims{"tier": "PARTNER", "clients": []string{"*"}}},
	}
	targets := []string{"", `"clientId":"clt_one"`, `"client_id":"clt_two"`, `"clientId":"clt_none"`, `"clientId":" "`, `"clientCode":"one"`, `"client_code":"two"`, `"clientCode":"none"`, `"clientCode":" "`, `"clientId":"clt_one","clientCode":"two"`, `"clientId":"","client_id":"clt_two"`}
	for _, c := range callers {
		for _, t := range targets {
			add(c.name+" for "+t, batch, bearer(m.token(c.claim)), items(item(t)))
			if !strings.Contains(t, "_") && !strings.Contains(t, "Code") {
				add(c.name+" one for "+t, one, bearer(m.token(c.claim)), event(t))
			}
		}
		add(c.name+" good and bad", batch, bearer(m.token(c.claim)), items(item(`"clientId":"clt_one"`), item(`"clientId":"clt_three"`), item(`"type":""`)))
	}
	apps := []struct {
		name  string
		claim jwt.MapClaims
	}{
		{"its application", jwt.MapClaims{"all_applications": false, "applications": []string{"app_shop:shop"}}},
		{"no application", jwt.MapClaims{"all_applications": false, "applications": []string{}}},
		{"star application", jwt.MapClaims{"all_applications": false}},
	}
	for _, a := range apps {
		h := bearer(m.token(a.claim))
		types := []string{"shop:a:b:c", "other:a:b:c", "unknown:a:b:c", ":a", " shop:x", "shop"}
		var list []string
		for _, t := range types {
			list = append(list, item(`"type":`+quoted(t)))
			add(a.name+" one "+t, one, h, event(`"eventType":`+quoted(t)))
		}
		add(a.name, batch, h, items(list...))
	}

	// What a request may look like.
	for _, b := range []string{
		``, ` `, `null`, `{}`, `[]`, `5`, `{"items":null}`, `{"items":[]}`, `{"items":{}}`, `{"items":[5]}`, `{"items":[null]}`, `{"items":[{}]}`, `{"items":[]`, `{"items":[]} x`,
		`{"items":[],"more":1}`, `{"Items":[]}`, `{"items":[{"type":5}]}`, `{"items":[{"type":null}]}`, "{\"items\":[{\"type\":\"a\x01\"}]}", `{"items":[{"contextData":5}]}`, "\xef\xbb\xbf{\"items\":[]}",
		`{"items":[],"items":[{}]}`,
	} {
		add("batch body "+b, batch, anchor, b)
	}
	for _, b := range []string{
		``, `null`, `{}`, `[]`, `{"eventType":"shop:x"}`, `{"data":{}}`, `{"eventType":"","data":{}}`, `{"eventType":" ","data":1}`, `{"eventType":"shop:x","data":null}`, `{"eventType":5,"data":1}`, `{"eventType":null,"data":1}`,
		`{"eventType":"shop:x","data":1,"more":1}`, `{"eventType":"shop:x","data":1,"source":5}`, `{"eventType":"shop:x","data":1,"source":null}`, `{"eventType":"shop:x","data":1,"messageGroup":null}`, `{"event_type":"shop:x","data":1}`,
		`{"eventType":"shop:x","data":1,"contextData":null}`, `{"eventType":"shop:x","data":1,"contextData":[{"key":"a"}]}`, `{"eventType":"shop:x","data":1,"contextData":[{"key":"a","value":"b","c":1}]}`,
		`{"eventType":"shop:x","data":"{\"a\":1}"}`, `{"eventType":"shop:x","data":""}`, `{"eventType":"shop:x","data":[ 1 , 2.50 ]}`, `{"eventType":"shop:x","data":1,"id":5}`,
	} {
		add("one body "+b, one, anchor, b)
	}
	add("no content type", batch, map[string]string{"Authorization": anchor["Authorization"]}, items(item("")))
	add("text", batch, map[string]string{"Authorization": anchor["Authorization"], "Content-Type": "text/plain"}, items(item("")))
	add("charset", batch, map[string]string{"Authorization": anchor["Authorization"], "Content-Type": "application/json; charset=utf-8"}, items(item("")))
	add("problem json", batch, map[string]string{"Authorization": anchor["Authorization"], "Content-Type": "application/problem+json"}, items(item("")))
	for _, t := range []string{
		`{"event_type":"shop:old:a:b","spec_version":"0.9","source":"cmp","subject":"old1","data":{},"correlation_id":"c","causation_id":"d","message_group":"g","client_id":"clt_one","context_data":[{"key":"k","value":"v"}],"deduplication_id":"old-1"}`,
		`{"type":"shop:new:a:b","event_type":"shop:old:a:b","specVersion":"","spec_version":"0.8","source":"cmp","subject":"old2","data":1,"correlationId":"","correlation_id":"c","contextData":[],"context_data":[{"key":"k","value":"v"}]}`,
		`{"type":"","event_type":"shop:old:a:b","subject":"old3","data":1,"contextData":null,"context_data":[{"key":"k","value":"v"}],"clientId":null,"client_id":"clt_two"}`,
		`{"TYPE":"shop:big:a:b","subject":"old4","data":1}`, `{"type":"shop:big:a:b","Subject":"old5","data":1,"Data":2}`, `{"type":"shop:twice:a:b","subject":"old6","data":1,"type":"shop:last:a:b"}`, `{"type":"shop:unknown:a","subject":"old7","data":1,"more":{"a":[1]}}`,
		`{"event_type":"shop:old:a:b","subject":"old8","spec_version":"1.1","deduplication_id":"old-d","message_group":"g","correlation_id":"c","causation_id":"ca","context_data":[{"key":"k","value":"v"},{"key":"k","more":1}],"data":1}`,
		`{"event_type":"shop:old:a:b","type":"","messageGroup":"new","message_group":"old","contextData":[],"context_data":[{"key":"k","value":"v"}],"subject":"old9","data":1}`,
	} {
		add("other names "+t, batch, anchor, items(t))
	}
	add("some that cannot be stored", batch, anchor, items(item(`"data":1`), item(`"data":{"a":"\u0000"}`), item(`"data":"\ud800"`), item(`"subject":"\u0000"`), item(`"contextData":[{"key":"k","value":"\u0000"}]`),
		item(`"type":"shop:`+strings.Repeat("é", 101)+`:b:c"`), item(`"type":"shop:a:b:`+strings.Repeat("é", 150)+`"`), item(`"clientId":"`+strings.Repeat("c", 18)+`"`), item(`"id":"X            "`), item(`"data":2`)))
	add("one that cannot be stored", one, anchor, event(`"data":{"a":"\u0000"}`))
	for _, t := range []string{
		`"specVersion":5`, `"source":null`, `"source":" "`, `"source":" x "`, `"subject":null`, `"data":null`, `"data":false`, `"data":0`, `"data":""`, `"data":"text"`, `"data":"{\"a\": 1}"`, `"data":" [1,2] "`, `"data":"{no"`, `"data":"\"{}\""`, `"data":"\u007b\u007d"`, `"data":"{\"a\":\"\\u0000\"}"`,
		`"data":[1, 2.50, 1e3 ,"é\u00e9<>&"]`, `"data":{"b":1,"a":{"z":null},"b":2}`, `"data":12345678901234567890.123`, `"data":"\ud800"`,
		`"messageGroup":""`, `"messageGroup":null`, `"correlationId":""`, `"causationId":"x"`, `"contextData":[{"key":"a","value":"b"},{"key":"","value":""}]`, `"contextData":[{"key":"a"}]`, `"contextData":[{"key":"a","value":5}]`, `"contextData":[{"key":"a","value":null}]`, `"contextData":[{"key":"a","value":"b","more":1}]`, `"contextData":[null]`,
		`"time":null`, `"time":""`, `"time":" "`, `"time":" 2026-11-09T10:15:02.481Z "`, `"time":"2026-11-09T10:15:02.123456789+02:00"`, `"time":"2026-11-09"`, `"time":"2026-11-09 10:15:02Z"`, `"time":"2026-11-09t10:15:02z"`, `"time":"2026-13-09T10:15:02Z"`, `"time":"2026-02-30T10:15:02Z"`, `"time":"2026-11-09T24:00:00Z"`, `"time":"2026-11-09T10:15:60Z"`, `"time":"2026-11-09T10:15:02,5Z"`, `"time":"2026-11-09T1:15:02Z"`, `"time":"2026-11-09T10:15:02+25:00"`, `"time":"1905-01-01T00:00:00Z"`, `"time":"0002-01-01T00:00:00Z"`, `"time":5`,
		`"time":` + quoted(now.Add(4*time.Minute).UTC().Format(time.RFC3339Nano)), `"time":` + quoted(now.Add(9*time.Minute).UTC().Format(time.RFC3339Nano)),
		`"clientId":5`, `"id":5`, `"id":null`, `"type":" "`, `"type":"shop: x"`,
	} {
		add("item "+t, batch, anchor, items(item(t)))
	}
	add("limits of context data", batch, anchor, items(item(contextOf(20, 3, 3)), item(contextOf(21, 3, 3)), item(contextOf(50, 3, 3)), item(contextOf(51, 3, 3)), item(contextOf(100, 3, 3)), item(contextOf(101, 3, 3)),
		item(contextOf(1, 100, 1000)), item(contextOf(1, 101, 3)), item(contextOf(1, 3, 1001)), item(contextOf(1, 200, 5)), item(contextOf(1, 256, 5)), item(contextOf(1, 257, 5)), item(contextOf(1, 5, 4096)), item(contextOf(1, 5, 4097)), item(`"contextData":[{"key":"é`+strings.Repeat("é", 99)+`","value":"x"}]`)))
	add("limits of one's context data", one, anchor, event(contextOf(101, 3, 3)))
	add("largest data", batch, anchor, items(item(`"data":"`+strings.Repeat("x", 99_998)+`"`), item(`"data":"`+strings.Repeat("x", 99_999)+`"`), item("")))
	add("one's largest data", one, anchor, event(`"data":"`+strings.Repeat("x", 99_999)+`"`))
	add("too large", batch, anchor, items(item(`"data":"`+strings.Repeat("x", 300_000)+`"`)))
	add("one too large", one, anchor, event(`"data":"`+strings.Repeat("x", 270_000)+`"`))
	add("1000", batch, anchor, items(many(1000, `{"type":"shop:a:b:many","data":1}`)...))
	add("1001", batch, anchor, items(many(1001, `{"type":"shop:a:b:many","data":1}`)...))
	add("too long a type", batch, anchor, items(item(`"type":"shop:`+strings.Repeat("x", 300)+`"`), item("")))
	add("too long an id", batch, anchor, items(item(`"id":"12345678901234"`), item("")))
	add("one with too long an id", one, anchor, event(`"id":"12345678901234"`))
	add("a zero byte", batch, anchor, items(item(`"subject":"a\u0000b"`)))

	// The same event again.
	id := func(back time.Duration, k int64) string { return quoted(idAt(now.Add(-back), k)) }
	first := item(`"id":` + id(time.Minute, 1))
	add("an id", batch, anchor, items(first))
	add("an id again", batch, anchor, items(first, first))
	add("an id for something else", batch, anchor, items(strings.Replace(first, `"n"`, `"m"`, 1)))
	add("an id for another type", batch, anchor, items(strings.Replace(first, `placed`, `gone`, 1)))
	add("an id for another client", batch, anchor, items(strings.Replace(first, `"data"`, `"clientId":"clt_one","data"`, 1)))
	add("the data in another order", batch, anchor, items(`{"type":"shop:a:b:c","subject":"order","id":`+id(time.Minute, 2)+`,"data":{"a":1,"b":[1.0,"x"]}}`))
	add("the data in another order, again", batch, anchor, items(`{"type":"shop:a:b:c","subject":"order","id":`+id(time.Minute, 2)+`,"data":{ "b":[1.0,"\u0078"], "a":1}}`))
	add("another number", batch, anchor, items(`{"type":"shop:a:b:c","subject":"order","id":`+id(time.Minute, 2)+`,"data":{"a":1,"b":[1,"x"]}}`))
	for range 2 {
		add("a number with an exponent", batch, anchor, items(`{"type":"shop:a:b:c","subject":"exponent","id":`+id(time.Minute, 14)+`,"data":{"a":1e3}}`))
	}
	add("two under one id", batch, anchor, items(item(`"id":`+id(time.Minute, 3)), item(`"id":`+id(time.Minute, 3))))
	add("one with an id", one, anchor, `{"eventType":"shop:a:b:c","source":"cmp","subject":"single","data":{"a":1},"id":`+id(time.Minute, 4)+`,"messageGroup":"g","correlationId":"","contextData":[{"key":"a","value":"<b>"}]}`)
	add("one with an id again", one, anchor, `{"eventType":"shop:a:b:c","source":"cmp","subject":"single","data":{"a":1},"id":`+id(time.Minute, 4)+`,"messageGroup":"g","correlationId":"","contextData":[{"key":"a","value":"<b>"}]}`)
	add("an old id", batch, anchor, items(item(`"id":`+id(5*365*24*time.Hour, 5))))
	add("a later id", batch, anchor, items(item(`"id":`+id(-5*365*24*time.Hour, 6))))
	add("ids that are none", batch, anchor, items(item(`"id":"order-1"`), item(`"id":"order-1"`), item(`"id":"ZZZZZZZZZZZZZ"`), item(`"id":""`), item(`"id":" "`), item(`"id":`+strings.ToLower(id(time.Minute, 7)))))
	// The same fact again.
	add("a fact", batch, anchor, items(item(`"deduplicationId":"d1"`)))
	add("a fact again", batch, anchor, items(item(`"deduplicationId":"d1"`), item(`"deduplicationId":"d1","clientId":"clt_one"`), item(`"deduplicationId":"d1","type":"other:a:b:c"`), item(`"deduplicationId":"d1","type":"shop:other:b:c"`)))
	add("facts in one batch", batch, anchor, items(item(`"deduplicationId":"d2"`), item(`"deduplicationId":"d2"`), item(`"deduplicationId":" "`), item(`"deduplicationId":" "`), item(`"deduplicationId":" d2"`)))
	add("a fact is its id", batch, anchor, items(item(`"id":`+id(time.Minute, 8)+`,"deduplicationId":`+id(time.Minute, 8)), item(`"id":`+id(time.Minute, 9)+`,"deduplicationId":"shop:orders:order:placed-`+strings.Trim(id(time.Minute, 9), `"`)+`"`)))
	add("a fact of two at one instant", batch, anchor, items(item(`"id":`+id(time.Minute, 10)+`,"deduplicationId":"d3","clientId":"clt_one"`), item(`"id":`+id(time.Minute, 11)+`,"deduplicationId":"d3","clientId":"clt_two"`), item(`"id":`+id(time.Minute, 12)+`,"deduplicationId":"d3","clientId":"clt_one"`)))
	add("a fact with an old id", batch, anchor, items(item(`"id":`+id(26*time.Hour, 13)+`,"deduplicationId":"d4"`)))
	add("a fact, a day later", batch, anchor, items(item(`"deduplicationId":"d4"`)))
	add("one fact", one, anchor, event(`"deduplicationId":"d5","contextData":[{"key":"b","value":"1"}],"data":{"z":1,"a":[1.50]}`))
	add("one fact again", one, anchor, event(`"deduplicationId":"d5"`))
	return out
}

func many(n int, s string) []string {
	out := make([]string, n)
	for i := range out {
		out[i] = s
	}
	return out
}

func contextOf(entries, key, value int) string {
	list := many(entries, fmt.Sprintf(`{"key":%q,"value":%q}`, strings.Repeat("k", key), strings.Repeat("v", value)))
	return `"contextData":[` + strings.Join(list, ",") + `]`
}

// flip changes a byte in the middle of the signature.
func flip(token string) string {
	i := len(token) - 40
	c := "A"
	if token[i] == 'A' {
		c = "B"
	}
	return token[:i] + c + token[i+1:]
}

func unsigned(token string) string {
	return base64.RawURLEncoding.EncodeToString([]byte(`{"alg":"none","typ":"JWT"}`)) + "." + strings.Split(token, ".")[1] + "."
}

// settle takes out of an answer what differs between two runs: ids and instants that the server made, and the words of
// a refusal that a library chose.
func settle(body []byte, began time.Time) string {
	var v any
	d := json.NewDecoder(strings.NewReader(string(body)))
	d.UseNumber()
	if d.Decode(&v) != nil || d.More() {
		return string(body)
	}
	return string(must(json.Marshal(settled(v, began))))
}

func settled(v any, began time.Time) any {
	switch x := v.(type) {
	case []any:
		for i := range x {
			x[i] = settled(x[i], began)
		}
	case map[string]any:
		// Only the Go server names a schema, and repeats what was wrong.
		delete(x, "error_description")
		delete(x, "$schema")
		if list, ok := x["errors"].([]any); ok {
			x["errors"] = problems(list)
		}
		for k := range x {
			if k != "data" {
				x[k] = settled(x[k], began)
			}
		}
	case string:
		return settledText(x, began)
	}
	return v
}

// problems are in no order that means something. What a library says about a text that is no JSON is its own.
func problems(list []any) []any {
	var out []string
	for _, e := range list {
		p, _ := e.(map[string]any)
		text := fmt.Sprint(p["location"], ": ", p["message"])
		if p["location"] == "body" && !strings.HasPrefix(text, "body: expected") && !strings.HasPrefix(text, "body: unknown content type") {
			text = "body: not JSON"
		}
		out = append(out, text)
	}
	slices.Sort(out)
	all := make([]any, len(out))
	for i := range out {
		all[i] = out[i]
	}
	return all
}

func settledText(s string, began time.Time) string {
	if at, ok := idtime.Of(s); ok && isNow(at, began) {
		return "(an id of now)"
	}
	if at, err := time.Parse(time.RFC3339Nano, s); err == nil && isNow(at, began) {
		return "(now)"
	}
	return s
}

// isNow says whether the server made it. What the requests bring is a minute old or older.
func isNow(at, began time.Time) bool {
	return at.After(began.Add(-5*time.Second)) && at.Before(time.Now().Add(5*time.Second))
}

const rowsSQL = `SELECT e.id, e.created_at, e.time, concat_ws(' | ', coalesce(e.spec_version, '-'), e.type, e.source, coalesce(e.subject, '-'), coalesce(e.data::text, '-'),
       coalesce(e.correlation_id, '-'), coalesce(e.causation_id, '-'), coalesce(e.deduplication_id, '-'), coalesce(e.message_group, '-'), coalesce(e.client_id, '-'),
       coalesce(e.context_data::text, '-'), coalesce(e.audience_application_code, '-'), (e.payload_id IS NOT NULL)::text, coalesce(p.data, '-'), coalesce(p.ref, '-'), coalesce(p.size::text, '-'))
  FROM msg_events e LEFT JOIN msg_payloads p ON p.id = e.payload_id AND p.created_at = e.created_at
 WHERE e.type NOT LIKE 'platform:%'`

func readRows(ctx context.Context, dsn string, began time.Time) ([]string, error) {
	conn, err := pgx.Connect(ctx, dsn)
	if err != nil {
		return nil, err
	}
	defer func() { _ = conn.Close(context.WithoutCancel(ctx)) }()
	rows, err := conn.Query(ctx, rowsSQL)
	if err != nil {
		return nil, err
	}
	return pgx.CollectRows(rows, func(r pgx.CollectableRow) (string, error) {
		var id, rest string
		var created, at time.Time
		if err := r.Scan(&id, &created, &at, &rest); err != nil {
			return "", err
		}
		text := func(t time.Time) string {
			if isNow(t, began) {
				return "(now)"
			}
			return t.UTC().Format(time.RFC3339Nano)
		}
		of := ""
		if t, ok := idtime.Of(id); ok && t.Equal(created) {
			of = "(of its id)"
		}
		return strings.Join([]string{settledText(id, began), text(created) + of, text(at), rest}, " | "), nil
	})
}
