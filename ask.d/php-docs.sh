#!/bin/sh

# id: 6
# group: DEV
# desc: Generate PHP docs to pages/public/docs

TASK_DIR=$(cd "$(dirname "$0")" && pwd)
ROOT=$(cd "$TASK_DIR/.." && pwd)
. "$ROOT/ask.d/lib.sh"

printf "  Dev — generate PHP docs\n"
command -v phpDocumentor >/dev/null 2>&1 || fail "phpDocumentor is not installed"
mkdir -p "$ROOT/pages/public/docs" || fail "cannot create docs directory"
phpDocumentor run -d "$ROOT/test/wordpress/wp-content/plugins/mtranslate/" -t "$ROOT/pages/public/docs/" || fail "phpDocumentor failed"
