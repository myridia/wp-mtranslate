#!/bin/sh

# id: 4
# group: MAINTENANCE
# desc: Clean Docker containers, volumes and images

TASK_DIR=$(cd "$(dirname "$0")" && pwd)
ROOT=$(cd "$TASK_DIR/.." && pwd)
. "$ROOT/ask.d/lib.sh"

printf "  Maintenance — clean Docker containers, volumes and images\n"
printf "  This affects all Docker resources on the host.\n"
stop_all_containers
remove_all_containers
remove_dangling_volumes
prune_networks
remove_all_images
