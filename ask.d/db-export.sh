#!/bin/sh

# id: 7
# group: MAINTENANCE
# desc: Export test database to test/init

TASK_DIR=$(cd "$(dirname "$0")" && pwd)
ROOT=$(cd "$TASK_DIR/.." && pwd)
. "$ROOT/ask.d/lib.sh"

printf "  Maintenance — export test database\n"
dump_test_db || fail "database export failed"
printf "  Wrote %s/test/init/%s-%s.sql.gz\n" "$ROOT" "$DB_NAME" "$DATE"
printf "  Wrote %s/test/init/%s.sql.gz\n" "$ROOT" "$DB_NAME"
