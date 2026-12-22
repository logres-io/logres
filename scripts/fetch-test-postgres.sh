#!/usr/bin/env bash
# Put the PostgreSQL archive of the integration tests (internal/testpg/pgbin,
# linux/amd64) where the embedded-postgres library looks for it. For CI: Maven
# Central refuses downloads from the hosted runners at times, and the library
# tries it once, without a retry or another source. Does nothing when the
# archive is already there (the CI cache).
#
# The version must match pgbin.Version; the checksum is Maven Central's own.
set -euo pipefail

version="18.3.0"
sha256="1974c3a59c3ae010e9818e81637e425aad94eaac26e4ef533b42e081fe7ca345"
name="embedded-postgres-binaries-linux-amd64"
hosts=(
	"https://repo1.maven.org/maven2"
	"https://maven-central.storage-download.googleapis.com/maven2" # Google's mirror of Maven Central
)

dir="${HOME}/.embedded-postgres-go"
dest="${dir}/${name}-${version}.txz"
if [ -s "$dest" ]; then echo "already there: $dest"; exit 0; fi

mkdir -p "$dir"
jar="$(mktemp)"

for host in "${hosts[@]}"; do
	url="${host}/io/zonky/test/postgres/${name}/${version}/${name}-${version}.jar"
	echo "fetching $url"
	curl -fsSL --retry 3 --retry-all-errors --max-time 120 -o "$jar" "$url" || continue
	got="$( (sha256sum "$jar" 2>/dev/null || shasum -a 256 "$jar") | cut -d' ' -f1)"
	if [ "$got" != "$sha256" ]; then echo "checksum mismatch from $host: $got" >&2; continue; fi
	unzip -p "$jar" '*.txz' > "$dest.part"
	mv "$dest.part" "$dest"
	echo "stored $dest"
	exit 0
done
echo "could not fetch PostgreSQL ${version} for the tests from any source" >&2
exit 1
