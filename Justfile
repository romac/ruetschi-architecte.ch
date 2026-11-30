build:
  #!/bin/sh
  set -eu
  stage=$(mktemp -d)
  trap 'rm -rf "$stage"' EXIT
  lake exe portfolio "$stage"
  mkdir -p dist
  rsync -a --delete "$stage/" dist/

serve: build
  python3 scripts/preview.py
