#!/bin/sh

# id: 1
# group: RUN
# desc: Start WordPress test stack

TASK_DIR=$(cd "$(dirname "$0")" && pwd)
ROOT=$(cd "$TASK_DIR/.." && pwd)
. "$ROOT/ask.d/lib.sh"

printf "  Run — WordPress test stack\n"
test_compose up -d || fail "docker-compose failed"
printf "  Open:\n"
printf "  http://127.0.0.1:5800\n"
printf "  https://app.local\n"
