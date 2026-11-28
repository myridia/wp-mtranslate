# AGENTS.md — wp-mtranslate

## What this is
A WordPress plugin for Myridia-based translation of WordPress content.

## Stack
- PHP (WordPress plugin)
- WordPress

## Build
No build step; plugin files are placed directly in WordPress.

## Run
Install as a WordPress plugin in `wp-content/plugins/` and activate via WordPress admin.

## Structure
- `mtranslate/` — installable WordPress plugin
- `ask.sh` / `ask.d/` — task runner; menu is generated from `# id:`, `# group:`, and `# desc:` metadata in task scripts, grouped as `RUN`, `DEV`, and `MAINTENANCE`
- `test/` — Docker WordPress test stack, test SQL fixtures, and certs
- `pages/` — documentation/marketing site generator

## Project state
- This repo is the original/open starting point: `mtranslate/` v1.1.0 with `WPMTR_*` classes.
- The continued/live implementation is separate and private: `~/webs/github/shock/wordpress/wp-content/plugins/mtranslate/` with `MTR_*` classes. Do not merge it here or assume this repo is production-ready.
- The split is intentional: the continued plugin depends on the private Myridia mtranslate server backend. Keep private-backend implementation out of this repo.
- This repo's plugin is only partly wired: admin settings plus the `googtrans` cookie JS. It does not enqueue the Google Translate script, localize data, or render the translate element.
- Some docs/workflows are stale: readme says no DB changes but `wpmtr_translate` is created, and release/SVN workflows still reference older `domain-swapper`/`domain-translate` names.

## Safety notes
- No real credentials, API keys, private keys, or working private-backend calls were found in this repo's source.
- GitHub workflow `${{ secrets.* }}` references are normal placeholders.
- `test/init/*.sql.gz` are local test WordPress dumps only: `app.local`, user `test`, sample posts, WooCommerce schema with no real orders/customers/API keys.
- `ask.sh`, `test/docker-compose.yml`, and `test/wordpress/wp-config.php*` use fixed test DB credentials and test WordPress salts.
- `test/certs/**`, `test/etc/nginx/conf.d/certs/**`, and `test/appdata/firefox/*` are self-signed local test certs.
- Treat the above test artifacts as safe; do not re-flag them as secrets unless the user says otherwise.

## Conventions
- No comments in code unless asked; the metadata header comments in `ask.d/*.sh` are required by the task runner.
- Follow WordPress coding standards.
- The user runs `ask.sh`, Docker, and WP-CLI tasks; do not start containers or run task scripts in the agent environment.
- After edits: `chown -R 1000:33 <project>` and `chmod -R g+w <project>`.
- Verify: `php -l <file>.php`
