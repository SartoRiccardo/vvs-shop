#!/usr/bin/env bash
# Deploy a version to prod: push main, tag, wait for the ghcr image build,
# flip compose.override.yaml on the VPS, recreate containers, restart the
# reverse nginx (it caches upstream DNS), then health-check.
#
# Usage: scripts/deploy.sh [version]     version = X.Y.Z (no leading v)
set -euo pipefail

VERSION="${1:-}"
VPS="sarto@sartori.vps"
DIR="/mnt/block-sda/home/sarto/services/vvs"
IMAGE="ghcr.io/sartoriccardo/bagisto"

[ -n "$VERSION" ] || { echo "usage: $0 X.Y.Z" >&2; exit 1; }

# 1. Local state: clean tree, on main, up to date.
[ -z "$(git status --porcelain --untracked-files=no)" ] || { echo "dirty tree" >&2; exit 1; }
[ "$(git branch --show-current)" = "main" ] || { echo "not on main" >&2; exit 1; }
git fetch origin main --quiet
[ "$(git rev-parse HEAD)" = "$(git rev-parse origin/main)" ] || { echo "main not in sync" >&2; exit 1; }

# 2. Push main + tag (tag triggers the docker_publish workflow).
git push origin main
git tag "v$VERSION"
git push origin "v$VERSION"
echo "== tag v$VERSION pushed, waiting for image build..."

# 3. Wait for the docker_publish run for this tag to succeed.
for i in $(seq 1 120); do
    STATUS=$(gh run list --workflow=docker_publish.yml --branch "v$VERSION" \
        --limit 1 --json status,conclusion --jq '.[0].status + ":" + (.[0].conclusion // "pending")')
    [ "$STATUS" = "completed:success" ] && break
    [ "$STATUS" = "completed:failure" ] && { echo "image build failed" >&2; exit 1; }
    sleep 15
done
[ "$STATUS" = "completed:success" ] || { echo "build timed out" >&2; exit 1; }
echo "== image $IMAGE:$VERSION built"

# 4. Flip the tag on the VPS: exactly 2 services must move
#    (smallplushies + worker).
ssh "$VPS" "cd $DIR && \
    cp compose.override.yaml compose.override.yaml.bak && \
    grep -c \"$IMAGE:[0-9.]*\" compose.override.yaml | grep -qx 2 || { echo 'unexpected tag count in override' >&2; exit 1; } && \
    sed -i \"s#$IMAGE:[0-9.]*#$IMAGE:$VERSION#g\" compose.override.yaml && \
    docker compose pull && docker compose up -d"

# 5. Verify both containers run the new tag, restart reverse nginx.
ssh "$VPS" "
    NEW=\$(docker ps --format '{{.Image}}' | grep -c \"$IMAGE:$VERSION\")
    [ \"\$NEW\" = 2 ] || { echo \"only \$NEW containers on $VERSION\" >&2; exit 1; }
    docker restart reverse
    sleep 5
"

# 6. Health check.
CODE=$(curl -s -o /dev/null -w '%{http_code}' https://smallplushies.com/)
[ "$CODE" = "200" ] || { echo "health check failed: HTTP $CODE" >&2; exit 1; }

echo "== deployed $VERSION, prod healthy"
