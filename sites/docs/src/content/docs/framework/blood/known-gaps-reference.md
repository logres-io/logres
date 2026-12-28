---
title: "Known gaps of Seroni on Blood"
description: "What the Blood port of Seroni cannot do yet, what behaves differently from the other languages, and how it is tested."
sources:
  - "fw:blood/README.md"
  - "fw:.github/workflows/blood.yml"
---

This is the state with Blood 0.0.25. The [README of the port](https://github.com/logres-io/seroni/blob/main/blood/README.md)
has the details, and changes with the code.

## Read these before you try it

| Gap | What to do |
|---|---|
| A panic ends the process: an overflow, an index out of bounds or a failed `requires`. The other languages answer `500` and go on | Check input first, and run more than one instance |
| Blood's cryptography and TLS have not been audited | Do not use it for a service that people depend on |
| No ML-DSA-65 signatures | Have the platform sign this application's tokens with RS256 |
| TLS 1.3 only, and IPv4 only for outgoing calls | Check that each server you call supports both. A mail server or collector must speak TLS 1.3 |
| There is no way to run without the platform (`LOGRES_ENABLED=false`) | Run `logres` on your machine |
| No numbered releases | Name one commit for every package |

## HTTP

| Gap | Effect |
|---|---|
| A handler cannot see the caller's address | A limit by address reads `X-Forwarded-For`. Set `AUTH_PROXIES` for the sign-in. Without a proxy all callers share one budget |
| A request over a rate limit never waits for its turn | It is refused at once |
| A malformed `%` in a path, or a body over 1 MiB on a route without its own limit | Refused by Blood itself with a plain `400` or `413`, without the error envelope |
| JSON names are said twice | Do not rename a field with `std.Json(rename: ..)`: the OpenAPI document keeps its own name |
| No Brotli | Pages are compressed with gzip |

## Data and files

| Gap | Effect |
|---|---|
| PostgreSQL finishes a statement that nobody waits for any more | Set `client_connection_check_interval` or `statement_timeout` for the role |
| A use case that joins another's transaction cannot send mail with `smtp` | Use `MAIL_DRIVER=platform` |
| Files are signed with Ed25519 only | The policies `hybrid` and `pq` accept no file |
| Links to the memory and folder stores hold the whole file in memory | At most 64 MiB there. Links to S3 have no such limit |
| The S3 store was tested with RustFS and LocalStack | Not yet with Amazon S3 |
| AWS profiles that use SSO, another role or a command are refused | Put the keys into the environment with `aws configure export-credentials` |

## Platform

| Gap | Effect |
|---|---|
| A state of a workflow or a step of a long run that panics ends the process | The platform sends it again, so one that always panics does so each time |
| A scheduled job waits in memory after it was answered | It does not run when the process is killed first |
| A push holds at most 16,384 bytes | `PUSH_MAX_DATA_BYTES` is ignored, with a warning |
| Decisions of process managers need Logres 0.57.3 or later | Earlier versions sign them differently, and the service answers `401` |

## How it is tested

The port runs the same [conformance tests](/framework/conformance/) as Go, Java, TypeScript and Rust, on every change. Where a
case cannot apply, such as a file signed with ML-DSA, the README says so beside the test. Its orders example is also started as a
whole against a stand-in platform, with a sign-in, deliveries and refused requests.
