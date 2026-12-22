# syntax=docker/dockerfile:1
#
# Production image for the unified logres-server binary. Multi-stage:
#   1. build the static Go binary (embeds SQL migrations and /ui console assets,
#      so the runtime image needs ONLY the binary)
#   2. minimal alpine runtime with a working HEALTHCHECK
#
# Build:  docker build -t logres-server --build-arg VERSION=$(git rev-parse --short HEAD) .
# Run:    docker run -p 8080:8080 -e LOGRES_DATABASE_URL=... logres-server

# ── Stage 1 — Go binary ────────────────────────────────────────────────────
# Pinned to the build host's platform and cross-compiled (CGO is off), so a
# multi-arch buildx run does not compile the Go tree under QEMU.
FROM --platform=$BUILDPLATFORM golang:1.27.5-alpine3.24 AS build
WORKDIR /src
ENV CGO_ENABLED=0
ARG TARGETOS
ARG TARGETARCH
# Module layer cached independently of source. The Go SDK (pkg/fcsdk) is its
# own module that go.mod pulls in through a `replace ./pkg/fcsdk`, so its
# go.mod/go.sum must be present before `go mod download` resolves the graph.
COPY go.mod go.sum ./
COPY pkg/fcsdk/go.mod pkg/fcsdk/go.sum ./pkg/fcsdk/
RUN go mod download
COPY . .
ARG VERSION=docker
RUN GOOS=${TARGETOS} GOARCH=${TARGETARCH} go build -trimpath \
      -ldflags="-s -w -X github.com/logres-io/logres/internal/server.Version=${VERSION} -X github.com/logres-io/logres/internal/router/api.Version=${VERSION}" \
      -o /out/logres-server ./cmd/logres-server

# ── Stage 2 — runtime ──────────────────────────────────────────────────────
# Alpine (not distroless) so the image carries wget for a self-contained
# HEALTHCHECK. ca-certificates for outbound TLS (SQS/Secrets Manager/webhooks).
FROM alpine:3.24 AS runtime
RUN apk add --no-cache ca-certificates wget \
 && adduser -D -u 10001 logres
COPY --from=build /out/logres-server /usr/local/bin/logres-server
RUN ln -s /usr/local/bin/logres-server /usr/local/bin/fc-server
USER logres
ENV LOGRES_API_PORT=8080
# 8080 = API (+ /ui console), 9090 = Prometheus metrics.
EXPOSE 8080 9090
# GET (not --spider/HEAD): the /health route is GET-only, so a HEAD probe 405s.
HEALTHCHECK --interval=30s --timeout=3s --start-period=20s --retries=3 \
  CMD wget -q -O /dev/null http://127.0.0.1:8080/health || exit 1
ENTRYPOINT ["/usr/local/bin/logres-server"]
