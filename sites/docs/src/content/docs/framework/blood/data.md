---
title: "Data and settings in Blood"
description: "Client settings, feature flags, files, client secrets, encrypted personal data, locks, exact money and tables that only grow, in Blood."
sources:
  - "fw:blood/settings"
  - "fw:blood/flags"
  - "fw:blood/objectstore"
  - "fw:blood/secrets"
  - "fw:blood/protect"
  - "fw:blood/partitions"
  - "fw:blood/measure"
  - "fw:blood/README.md"
  - "fw:blood/examples/orders/colours.blood"
  - "fw:blood/examples/orders/phone.blood"
  - "fw:blood/examples/orders/api.blood"
  - "fw:blood/examples/orders/main.blood"
---

Beside the records of your use cases, a service has files, settings, secrets and data about people. Each has its own place,
with the same tables and formats as in the other languages.

## Where a value belongs

| The value is | Use |
|---|---|
| The same for the whole deployment | A [setting of the service](/framework/blood/getting-started/#settings) |
| Different for each client, and changed by people | A [client setting](#client-settings) |
| A switch that operators change while the service runs | A [feature flag](#feature-flags) |
| A client's password or key | A [secret](#secrets-of-clients) |
| A name, phone number or other personal data | A [protected field](#data-about-people) |
| A file | An [object store](#files) |

## Client settings

A setting is a type with a key, a default and a rule. For example, the colours of a client's pages:

```blood title="orders/colours.blood"
pub struct Look {}
impl seroni.settings.Setting<seroni.kit.ClientTheme> for Look {
    fn key(s: Self) -> str { "orders.look" }
    fn standard(s: Self) -> seroni.kit.ClientTheme {
        seroni.kit.ClientTheme {}
    }
    fn problem(s: Self, value: seroni.kit.ClientTheme) -> Option<str> {
        match try value.check() {
            .Ok(_) => .None, .Err(e) => .Some(e.why.clone()),
        }
    }
}
```

Read it with `seroni.settings.read(pool, cx.client, Look {})?`. Changing it is a use case of your own, because only you know
who may do it. See [client settings](/framework/core/client-settings/).

## Feature flags

Declare a flag in a function, with the value that holds when nothing can be read. For example:

```blood title="orders/main.blood"
pub fn photos_wanted() -> seroni.flags.Flag {
    seroni.flags.toggle("orders.parcel-photos", true)
        .about("Photos of parcels can be added to orders.")
        .for_clients_to_manage().expose()
}
```

Ask it with the caller's context:

```blood title="orders/api.blood"
if !seroni.flags.on(cx, photos_wanted()) {
    fail seroni.business_rule(
        "PHOTOS_OFF", "photos of parcels are switched off for this client",
    )
}
```

Flags are kept in PostgreSQL, in Redis or on the platform: choose one. A flag is not a permission, so check that as well. See
[feature flags](/framework/core/feature-flags/).

## Files

Files go into an object store: Amazon S3, or memory and a folder for tests and your own machine. Check the caller, then sign a
link, and the browser sends or fetches the file itself. For example, a link to upload a photo:

```blood title="orders/api.blood" {4-6}
let link = seroni.objectstore.Objects.write_url(
    photo_key(o),
    seroni.objectstore.Upload {
        size: body.size.to_u64(),
        content_type: body.contentType.clone(),
        seconds: 300,
    },
) catch { e => fail e.error() }
```

The upload must have exactly that size and type. **A signed link is a credential**: keep it short, and never log or store it.
Large files are read and written in pieces with `Reading` and `Writing`. AWS keys are found where the AWS tools look for them:
the environment, a profile, or the role of the container or machine.

## Secrets of clients

Store a reference to a client's credential, never the value, and read the value when you need it with
`seroni.secrets.need(cx.client, reference)`. The secret stores are environment variables, files and the platform's encrypted
configuration. A value is kept in memory for five minutes. A reference cannot name a client, so it never reaches
another client's secret. See [client secrets](/framework/core/secrets/).

## Data about people

A protected field is encrypted with a key of its client. For example, the phone number for a delivery:

```blood title="orders/phone.blood"
impl seroni.protect.Field for Phone {
    fn label(_f: Self) -> str { "order.phone" }
    /// `+27 82 555 0101` and `+27825550101` are one number.
    fn normal(_f: Self, value: str) -> str { value.replace(" ", "") }
}
```

Seal the value before the use case, so that no command, event or audit record ever holds it:

```blood title="orders/phone.blood"
let sealed = seroni.protect.seal(cx, Phone {}, phone) catch { e =>
    fail e.error()
}
let index = seroni.protect.index(cx, Phone {}, phone) catch { e =>
    fail e.error()
}
```

`sealed` is what you store. `index` is a second column, with which you find the row by the exact value. Do both before you take
a database connection: the key may have to come from the platform.

Destroying a client's key makes all its protected values unreadable for good, in backups too. See
[data protection](/framework/core/data-protection/).

## Tables that only grow

Cut a log or a history into partitions from its first migration, because `DELETE` on such a table costs as much as writing did.
You say how long rows are kept, and whether they go to an object store first:

| Retention | Old rows |
|---|---|
| `.KeepForever` | Stay |
| `.DropAfterDays(days)` | Are deleted for good |
| `.ArchiveThenDropAfterDays(days, store)` | Are written to the store as compressed JSON lines, read back and compared, then dropped |

An archive is cut into objects of about 16 MiB. Nothing reads it back into the table. See
[partitioned tables](/framework/core/partitions/).

## Money, locks and usage

| You need | Use |
|---|---|
| Money, weights and quantities | `seroni.measure`: exact values that round only where you say. Never use an `f64`. See [money and units](/framework/core/money-and-units/) |
| One instance at a time | `seroni.locks.Locks.take(..)`, in PostgreSQL or Redis. See [locks](/framework/core/locks/) |
| At most N at once over all instances | `seroni.locks.take_slot(..)` |
| To count what a client uses | A `seroni.metering.Meter`, recorded on the plan of the use case |
| An export that others can verify | `seroni.filesign`. See [signed files](/framework/core/file-signing/) |
| A document for somebody without an account | `seroni.doclinks`: a link in a mail, stored with the mail |

For example, a use case that counts each order for the bill adds this to its plan:

```blood title="orders/order.blood"
.step(seroni.metering.record(orders_placed(), 1, cmd.id))
```
