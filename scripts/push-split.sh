#!/bin/sh
# Pushes a split commit to main of a split repository, without losing work there.
#
#   scripts/push-split.sh <repository url> <split sha> <monorepo path>
#
# The split repositories are copies of a monorepo path. If main there has
# commits that the split does not contain (somebody pushed to it directly), this
# stops, lists them and changes nothing. OVERWRITE=true replaces them anyway.
#
# Run it in a full clone that contains the split commit.

set -eu

repo=$1
sha=$2
prefix=$3

tip=$(git ls-remote "$repo" refs/heads/main | cut -f1)

if [ -z "$tip" ]; then
  git push "$repo" "$sha:refs/heads/main"
  exit 0
fi

git fetch --quiet --no-tags "$repo" "$tip"

if git merge-base --is-ancestor "$tip" "$sha"; then
  # Not forced: if somebody pushes after the check, git rejects this push.
  git push "$repo" "$sha:refs/heads/main"
  exit 0
fi

echo "Commits on main of the split repository that $prefix does not contain:"
git log --format='  %h %ad %an: %s' --date=short "$tip" "^$sha"

if [ "${OVERWRITE:-false}" = true ]; then
  echo "OVERWRITE is set: replacing $tip."
  git push --force-with-lease="refs/heads/main:$tip" "$repo" "$sha:refs/heads/main"
  exit 0
fi

echo "::error::Not pushed: the split repository has commits that $prefix does not contain (listed above). Bring them into $prefix and merge that. If they are not needed, run this workflow by hand with 'overwrite'."
exit 1
