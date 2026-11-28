#!/bin/sh

# id: 5
# group: RUN
# desc: WP-CLI - enter wpcli container

TASK_DIR=$(cd "$(dirname "$0")" && pwd)
ROOT=$(cd "$TASK_DIR/.." && pwd)
. "$ROOT/ask.d/lib.sh"

printf "  Run — WP-CLI shell in wpcli container\n"
require_container wpcli
printf "  Inside: wp <command>\n"
docker exec -it wpcli bash
