#!/bin/sh

# id: 3
# group: MAINTENANCE
# desc: Clean Docker containers and volumes

TASK_DIR=$(cd "$(dirname "$0")" && pwd)
ROOT=$(cd "$TASK_DIR/.." && pwd)
. "$ROOT/ask.d/lib.sh"

printf "  Maintenance — clean Docker containers and volumes\n"
printf "  This affects all Docker containers and dangling volumes on the host.\n"
stop_all_containers
remove_all_containers
remove_dangling_volumes
prune_networks
