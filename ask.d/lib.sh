#!/bin/sh

DB_NAME=${DB_NAME:-dbsql1}
DB_USER=${DB_USER:-dbsql1}
DB_PASSWORD=${DB_PASSWORD:-passpass}
DATE=$(date +"%F")

fail() {
  printf 'FAIL  %s\n' "$1" >&2
  exit 1
}

test_compose() {
  (cd "$ROOT/test" && docker-compose "$@")
}

pages_compose() {
  (cd "$ROOT/pages/dockers" && docker-compose "$@")
}

stop_all_containers() {
  ids=$(docker ps -qa 2>/dev/null)
  [ -z "$ids" ] || docker stop $ids
}

remove_all_containers() {
  ids=$(docker ps -qa 2>/dev/null)
  [ -z "$ids" ] || docker rm $ids
}

remove_dangling_volumes() {
  ids=$(docker volume ls -q --force --filter dangling=true 2>/dev/null)
  [ -z "$ids" ] || docker volume rm $ids
}

prune_networks() {
  docker network prune --force
}

remove_all_images() {
  ids=$(docker images -aq 2>/dev/null)
  [ -z "$ids" ] || docker rmi --force $ids
}

require_container() {
  docker ps -q --filter "name=$1" 2>/dev/null | grep -q . || fail "$1 container is not running"
}

dump_test_db() {
  dump="$ROOT/test/init/${DB_NAME}-${DATE}.sql"
  docker run -i --rm --net=host salamander1/mysqldump --verbose -h db -u "$DB_USER" -p"$DB_PASSWORD" "$DB_NAME" > "$dump" || { rm -f "$dump"; return 1; }
  gzip -f "$dump" || { rm -f "$dump"; return 1; }
  cp "$dump.gz" "$ROOT/test/init/${DB_NAME}.sql.gz" || return 1
}
