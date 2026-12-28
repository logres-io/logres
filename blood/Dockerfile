# The Blood programs for Linux. Build them from the repository's root:
#   docker build -f blood/Dockerfile --target router -t logres-router-blood blood
#   docker build -f blood/Dockerfile --target scheduler -t logres-scheduler-blood blood
#   docker build -f blood/Dockerfile --target outbox -t logres-outbox-blood blood
#   docker build -f blood/Dockerfile --target stream -t logres-stream-blood blood
#   docker build -f blood/Dockerfile --target ingest -t logres-ingest-blood blood
FROM debian:trixie-slim AS build
ARG TARGETARCH
ARG BLOOD=0.0.25
RUN apt-get update -qq && apt-get install -y -qq --no-install-recommends ca-certificates clang curl git lld >/dev/null
RUN set -eu; \
    case "$TARGETARCH" in \
      arm64) arch=arm64; sum=68a0dd09f4386ee8a39c4120857e015fc94afa1830ca98341bb7a0fb294b2249 ;; \
      amd64) arch=x86_64; sum=0c5e90877eda2a174500dbe02f37b35b0c5e771a7e60919b3eb42cb517fd7e84 ;; \
      *) echo "no Blood for $TARGETARCH" >&2; exit 1 ;; \
    esac; \
    curl -fsSLo /tmp/blood.tar.gz "https://github.com/anomalyco/blood/releases/download/v$BLOOD/blood-$BLOOD-linux-$arch.tar.gz"; \
    echo "$sum  /tmp/blood.tar.gz" | sha256sum -c -; \
    mkdir -p /opt/blood; tar -xzf /tmp/blood.tar.gz -C /opt/blood; rm /tmp/blood.tar.gz
ENV PATH=/opt/blood:$PATH
WORKDIR /src
COPY . .
RUN blood pkg fetch && blood check
RUN blood build logres.scheduler.main --release -o /scheduler
RUN blood build logres.router.main --release -o /router
RUN blood build logres.outbox.main --release -o /outbox
RUN blood build logres.stream.main --release -o /stream
RUN blood build logres.ingest.main --release -o /ingest

FROM debian:trixie-slim AS base
RUN apt-get update -qq && apt-get install -y -qq --no-install-recommends ca-certificates >/dev/null && rm -rf /var/lib/apt/lists/*
USER 65532:65532
EXPOSE 9090

FROM base AS router
COPY --from=build /router /usr/local/bin/logres-router-blood
ENTRYPOINT ["/usr/local/bin/logres-router-blood"]

FROM base AS outbox
COPY --from=build /outbox /usr/local/bin/logres-outbox-blood
ENTRYPOINT ["/usr/local/bin/logres-outbox-blood"]

FROM base AS stream
COPY --from=build /stream /usr/local/bin/logres-stream-blood
ENTRYPOINT ["/usr/local/bin/logres-stream-blood"]

FROM base AS ingest
COPY --from=build /ingest /usr/local/bin/logres-ingest-blood
EXPOSE 8080
ENTRYPOINT ["/usr/local/bin/logres-ingest-blood"]

FROM base AS scheduler
COPY --from=build /scheduler /usr/local/bin/logres-scheduler-blood
ENTRYPOINT ["/usr/local/bin/logres-scheduler-blood"]
