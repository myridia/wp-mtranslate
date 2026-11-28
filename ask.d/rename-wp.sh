#!/bin/sh

# id: 8
# group: DEV
# desc: Rename test host to app.local

TASK_DIR=$(cd "$(dirname "$0")" && pwd)
ROOT=$(cd "$TASK_DIR/.." && pwd)
. "$ROOT/ask.d/lib.sh"

printf "  Dev — rename https://en.app.local to https://app.local\n"
(cd "$ROOT/test/wordpress" && wp search-replace "https://en.app.local" "https://app.local" --skip-columns=guid) || fail "wp search-replace failed"
