#!/bin/sh

# id: 2
# group: RUN
# desc: Start pages site

TASK_DIR=$(cd "$(dirname "$0")" && pwd)
ROOT=$(cd "$TASK_DIR/.." && pwd)
. "$ROOT/ask.d/lib.sh"

printf "  Run — pages site\n"
pages_compose up -d || fail "docker-compose failed"
printf "  Open:\n"
printf "  http://127.0.0.1:88\n"
