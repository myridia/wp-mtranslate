#!/bin/sh

# id: 10
# group: DEV
# desc: Create language POT file

TASK_DIR=$(cd "$(dirname "$0")" && pwd)
ROOT=$(cd "$TASK_DIR/.." && pwd)
. "$ROOT/ask.d/lib.sh"

printf "  Dev — create language POT file\n"
require_container wpcli
docker exec wpcli wp i18n make-pot wp-content/plugins/mtranslate wp-content/plugins/mtranslate/languages/mtranslate.pot --allow-root || fail "wp i18n make-pot failed"
