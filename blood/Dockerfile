# The Blood programs for Linux. Build them from the repository's root:
#   docker build -f blood/Dockerfile --target router -t logres-router-blood blood
#   docker build -f blood/Dockerfile --target scheduler -t logres-scheduler-blood blood
#   docker build -f blood/Dockerfile --target outbox -t logres-outbox-blood blood
#   docker build -f blood/Dockerfile --target stream -t logres-stream-blood blood
FROM debian:trixie-slim AS build
ARG TARGETARCH
ARG BLOOD=0.0.22
RUN apt-get update -qq && apt-get install -y -qq --no-install-recommends ca-certificates clang curl git lld >/dev/null
RUN set -eu; \
    case "$TARGETARCH" in \
      arm64) arch=arm64; sum=2a40114ff137097ea3910351f8859762712af567d5d4387ccf92ed15071da468 ;; \
      amd64) arch=x86_64; sum=f2189452575967f00d754e8a9c67dc6a915f9d8e8110b65514dcf52547e20b7b ;; \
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

FROM base AS scheduler
COPY --from=build /scheduler /usr/local/bin/logres-scheduler-blood
ENTRYPOINT ["/usr/local/bin/logres-scheduler-blood"]
