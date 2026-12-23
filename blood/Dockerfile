# The Blood programs for Linux. Build them from the repository's root:
#   docker build -f blood/Dockerfile --target router -t logres-router-blood blood
#   docker build -f blood/Dockerfile --target scheduler -t logres-scheduler-blood blood
FROM debian:trixie-slim AS build
ARG TARGETARCH
ARG BLOOD=0.0.19
RUN apt-get update -qq && apt-get install -y -qq --no-install-recommends ca-certificates clang curl git lld >/dev/null
RUN set -eu; \
    case "$TARGETARCH" in \
      arm64) arch=arm64; sum=248d179c4d42c238a05ab8508b5de2c9ee32782290532274e8056393e46d1e90 ;; \
      amd64) arch=x86_64; sum=1ed9c1a22f26a5de04901a0cd2ac4e5dc86fc74dc1151231d30cc01f88a1b9c8 ;; \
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

FROM debian:trixie-slim AS base
RUN apt-get update -qq && apt-get install -y -qq --no-install-recommends ca-certificates >/dev/null && rm -rf /var/lib/apt/lists/*
USER 65532:65532
EXPOSE 9090

FROM base AS router
COPY --from=build /router /usr/local/bin/logres-router-blood
ENTRYPOINT ["/usr/local/bin/logres-router-blood"]

FROM base AS scheduler
COPY --from=build /scheduler /usr/local/bin/logres-scheduler-blood
ENTRYPOINT ["/usr/local/bin/logres-scheduler-blood"]
