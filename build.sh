#!/usr/bin/env bash
# POSIX build helper: runs npm build if available, otherwise uses PHP fallback
if ! command -v npm >/dev/null 2>&1; then
  echo "npm not found; running PHP fallback"
  php tools/minify_fallback.php
  exit 0
fi
npm install
npm run build
echo "Build finished."
