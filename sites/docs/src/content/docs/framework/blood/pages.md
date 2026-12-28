---
title: "Pages in Blood"
description: "Server-rendered pages in Blood with Seroni's component kit: a page, live updates, forms and dialogs, a theme for each client, and texts in several languages."
sources:
  - "fw:blood/pages"
  - "fw:blood/kit"
  - "fw:blood/i18n"
  - "fw:blood/README.md"
  - "fw:blood/examples/orders/order_page.blood"
  - "fw:blood/examples/orders/desk.blood"
  - "fw:blood/examples/orders/around.blood"
  - "fw:blood/examples/orders/words.blood"
---

A Blood service can render its own pages with the same component kit, style sheet and icons as the
[server-rendered UI](/framework/ui/server-rendered/) in Go. The [component gallery](/framework/ui/components/) shows how
the components look. A new project has an API and no pages; the orders example has both.

## A page

A page is built from components into `seroni.kit.Html`, which escapes every text. For example, part of the page of an order:

```blood title="orders/order_page.blood" {1,6}
h.page_header_with(
    "Order ${o.id}", "${o.quantity} for ${o.customer}", actions,
)
if may_cancel && o.status == "PLACED" {
    h.confirm(seroni.kit.Confirm {
        id: "cancel-order", action: "/orders/${o.id}/page/cancel",
        title: "Cancel this order?",
        message: "The parcel will not be sent. This cannot be undone.",
        confirm: "Cancel the order", tone: .Danger,
    })
}
h.raw("<p role=\"status\">")
h.badge(seroni.kit.Badge { look: look_of(o.status) }, seroni.kit.text(o.status))
h.raw("</p>")
```

The route answers with `site.answer(call, title, content)`. That is a whole document, or only the content when an open page
asked for it. Never pass a value to `raw`: it is for your own markup.

## A page that stays current

Put a listener into the page. When a push arrives on one of its topics, the page asks its route again, with all its checks:

```blood title="orders/order_page.blood"
h.safe(site.listener(
    "order-live", "/orders/${o.id}/page", topics, "/api/push/ticket",
)?)
```

While the push gateway cannot be reached the page asks every 15 seconds. For a page that nothing pushes to, mark the answer
with `seroni.http.go_on(answer, every_ms)`: the route is then asked again on the same connection, and no worker waits
meanwhile.

## What is around a page

A layer of `seroni.pages.Frame` adds the navigation, the user menu and the theme. For example, a link that only shows for
people who may open it:

```blood title="orders/around.blood"
if cx.may(READ) {
    nav[0].items.push(seroni.kit.NavItem {
        label: seroni.i18n.word("app.orders"),
        href: "/desk/orders", icon: "list",
    })
}
```

This only hides the link. The route checks the permission itself.

## Forms

A route that a page's form posts to needs `.forms()`. All other routes take only JSON from a signed-in browser, because any
site can send a form:

```blood title="orders/api.blood"
seroni.http.post("cancelOnPage", "/orders/{id}/page/cancel", .Permission(CANCEL))
    .forms(),
```

Read it with `call.form()?`. Check the values again on the server: the browser's checks are only a help. Answer with a
redirect (`303`), or with the changes to the open page. `desk.blood` in the orders example has a list with search and filters,
a dialog and its error messages, and works without a script too.

## Colours

Set colours with the tokens of the [theme](/framework/ui/ui-kit/), for the application or for each client. For example, a
client's own main colour, for light and dark pages:

```blood title="orders/colours.blood"
seroni.kit.ClientTheme {
    root: [("--primary", c.light.clone())],
    dark: [("--primary", c.dark.clone())],
}
```

Do not write a style sheet that overrides the kit's classes.

## Texts in several languages

Every text on a page is a key with a value in each language. For example:

```blood title="orders/desk.blood"
seroni.i18n.word("app.shown", [("count", "$shown")])
```

The catalog has the text, with its plural forms:

```json title="English catalog"
{ "app.shown": { "one": "{count} order", "other": "{count} orders" } }
```

The reader's language is chosen when the page is sent, so a word is not its text yet: do not cut, measure or log one. The
kit has its own labels in English and Afrikaans. See [languages](/framework/ui/i18n/).

## Pages for operators

| Page | Shows | Add |
|---|---|---|
| `/admin/workflows` | Runs of workflows, with retry, cancel and answers to a wait | `seroni.logres.workflows.WithAdminPages` |
| `/admin/platform-config` | The application's configuration and secrets on the platform | `seroni.logres.secrets.WithAdminPages` |

For example, in `main.blood`:

```blood title="orders/main.blood"
seroni.logres.secrets.WithAdmin("orders"),
seroni.logres.secrets.WithAdminPages("orders", site),
```

Each needs permissions of its own, which you give to a role. A secret is shown as `***`; reading it needs the permission
`reveal` and is logged. Flags, partitions and clients have an API for operators and no pages yet.
