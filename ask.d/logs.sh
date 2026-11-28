#!/bin/sh

# id: 9
# group: DEV
# desc: Watch WordPress debug.log

TASK_DIR=$(cd "$(dirname "$0")" && pwd)
ROOT=$(cd "$TASK_DIR/.." && pwd)
. "$ROOT/ask.d/lib.sh"

printf "  Dev — watch WordPress debug.log\n"
sudo sh -c ': > "$1"' sh "$ROOT/test/wordpress/wp-content/debug.log" || fail "cannot clear debug.log"
tail -f "$ROOT/test/wordpress/wp-content/debug.log"
