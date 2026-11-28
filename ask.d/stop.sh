#!/bin/sh

# id: 11
# group: MAINTENANCE
# desc: Stop Docker containers

TASK_DIR=$(cd "$(dirname "$0")" && pwd)
ROOT=$(cd "$TASK_DIR/.." && pwd)
. "$ROOT/ask.d/lib.sh"

printf "  Maintenance — stop Docker containers\n"
printf "  This stops all running containers on the host.\n"
stop_all_containers
