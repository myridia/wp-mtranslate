<img src="wp-mtranslate.svg" alt="wp-mtranslate" width="120">

# wp-mtranslate

MTranslate maps a WordPress hostname to a target language and translates page content in the visitor's browser with the Google Translate JavaScript API.

> This repository is the original/open version (`1.1.0`). The continued/live implementation is private because it uses the Myridia mtranslate server backend. This repo is the safe open reference and includes the settings page, the browser script, a Docker test stack, and the project site generator.

## Requirements

- WordPress 6.7 or newer
- PHP 8.2 or newer
- A publicly reachable hostname for browser translation, or `localhost` for testing

## Install

1. Copy `mtranslate/` into `wp-content/plugins/` as `mtranslate`.
2. In WordPress admin, go to **Plugins → Installed Plugins**.
3. Activate **MTranslate**.
4. Go to **Settings → MTranslate**.

Activation creates the `wp_wpmtr_translate` table. Uninstall removes it. The open version does not store translated content in the database.

## Configure

On **Settings → MTranslate**:

1. Tick **Active**.
2. Select the **Source Lang Code**, usually the language your site is written in.
3. In the **Domains** table, add one row per hostname you want translated.
   - **Domain**: the exact host visitors use, for example `example.com` or `de.example.com`.
   - **Language**: the language Google should translate that host into.
   - Use the empty last row to add another domain.
   - Use **Delete** to remove a row.
4. Click **Save Settings**.

Invalid domain names are removed automatically when settings are saved. `localhost` is allowed for local testing.

Domains are matched exactly against `HTTP_HOST`; there is no wildcard matching. If a host has no row, no target language is selected and translation will not start.

## How it works

1. The plugin reads the current hostname.
2. It looks up the hostname in the saved domain list.
3. The browser script sets the `googtrans` cookie to `/source-language/target-language` for 60 days.
4. Google Translate initializes in the `#google_translate_element` element.
5. Page text is translated in the visitor's browser. The original server content is not changed.

This is client-side translation, so it is useful for user experience and accessibility, not multilingual SEO. Search engines normally index the original language.

## Preventing translation of specific content

Use `class="notranslate"` on a normal HTML element to keep its text unchanged. It is **not** a custom `<notranslate>` tag.

```html
<p>Translate this sentence.</p>

<span class="notranslate">Order number: AB-123</span>

<div class="notranslate">
  Brand names, legal text, code samples, and other content that must stay as-is.
</div>
```

The browser Google Translate element used by this plugin respects this class. The private continued plugin documents the same convention in its translation editor, and the `mtranslate` backend HTML API also skips text nodes whose parent or any ancestor has a class containing `notranslate`. Wrapping a block protects all nested text.

Plain text translation has no HTML structure, so it cannot skip content this way. See `notranslate.md` for more examples, including the block editor and PHP templates.

## Manual frontend wiring for this version

The open version includes the settings UI and `js/domain-translate.js`, but it does **not** automatically enqueue the scripts or print the translate element. Add this to your theme's `functions.php` if you want to use this repository directly:

```php
add_action('wp_enqueue_scripts', function () {
    if (!defined('WPMTR_PLUGIN_FILE')) {
        return;
    }

    $options = get_option('wpmtr_settings', []);
    if (empty($options['active']) || 'on' !== $options['active']) {
        return;
    }

    $host = sanitize_text_field(wp_unslash($_SERVER['HTTP_HOST'] ?? ''));
    $parts = array_reverse(explode('.', $host));
    $base = count($parts) > 2 ? $parts[1] . '.' . $parts[0] : '';

    $domains = [];
    foreach ($options['domains'] ?? [] as $row) {
        if (!empty($row['domain'])) {
            $domains[$row['domain']] = $row['lang'] ?? '';
        }
    }

    wp_enqueue_style(
        'mtranslate',
        plugins_url('/css/domain-translate.css', WPMTR_PLUGIN_FILE),
        [],
        null
    );

    wp_enqueue_script(
        'mtranslate-domain',
        plugins_url('/js/domain-translate.js', WPMTR_PLUGIN_FILE),
        [],
        null,
        true
    );

    wp_localize_script('mtranslate-domain', 'domain_translate_data', [
        'domain' => $host,
        'base_domain' => $base,
        'domains' => $domains,
        'source_lang_code' => $options['source_lang_code'] ?? 'en',
        'target_lang_code' => $domains[$host] ?? '',
    ]);

    wp_enqueue_script(
        'google-translate-element',
        'https://translate.google.com/translate_a/element.js?cb=domain_translate_init',
        ['mtranslate-domain'],
        null,
        true
    );
});

add_action('wp_footer', function () {
    if (defined('WPMTR_PLUGIN_FILE')) {
        echo wp_kses_post('<div id="google_translate_element"></div>');
    }
}, 5);
```

The private continued build already handles this wiring and uses the private mtranslate backend. Do not copy that backend code into this repository.

## Local test environment

From the repository root, start the interactive helper:

```bash
./ask.sh
```

The menu is generated from the `# id:`, `# group:`, and `# desc:` metadata in `ask.d/*.sh`, grouped as `RUN`, `DEV`, and `MAINTENANCE`. Task IDs are stable, and each task can also be run directly, for example `./ask.d/up.sh`.

Enter a task ID and press Enter. After each task the script waits a few seconds and shows the menu again. Enter `0` to exit.

| ID | Task | Notes |
| --- | --- | --- |
| `1` | Start the WordPress test stack | Runs `docker-compose up -d` in `test/`. |
| `2` | Start the pages site | Runs `docker-compose up -d` in `pages/dockers/`. |
| `3` | Clean Docker containers/volumes | Stops and removes **all** containers and dangling volumes on the host. |
| `4` | Clean all Docker resources | Same as `3`, plus removes **all** local images. |
| `5` | Open WP-CLI | Opens a shell in the `wpcli` container from `test/wordpress/`. |
| `6` | Generate PHP docs | Requires `phpDocumentor`; writes to `pages/public/docs/`. |
| `7` | Export the test database | Writes a dated and current `test/init/dbsql1*.sql.gz`. |
| `8` | Rename test host | Runs `wp search-replace https://en.app.local https://app.local`. |
| `9` | Watch `debug.log` | Clears `test/wordpress/wp-content/debug.log`, then tails it. Uses `sudo`. |
| `10` | Create the language POT file | Runs `wp i18n make-pot` inside the `wpcli` container. |
| `11` | Stop Docker | Stops **all** running containers on the host. |
| `0` | Exit | Closes the menu. |

You can also start the WordPress stack directly:

```bash
cd test
docker-compose up -d
```

Useful URLs:

- `http://127.0.0.1:5800`
- `https://app.local`

> Tasks `3`, `4`, and `11` act on all Docker resources on the host, not only this project. Use them with care if you run other containers.

`test/ask.sh` is currently an empty placeholder; use the root `ask.sh`.

The SQL files in `test/init/` are local test fixtures only. They contain a test WordPress site on `app.local`, sample posts, and no production orders, customers, or API keys.

## Privacy and limitations

This plugin uses `https://translate.google.com/translate_a/element.js`. Visitor page content is sent to Google Translate. Google may collect IP address and device/service activity data. Site owners should handle consent with an appropriate GDPR/CCPA plugin where required.

Machine translation is automatic and may be inaccurate for technical, legal, or context-sensitive content. Human review is recommended for critical pages.

## Repository layout

- `mtranslate/` — installable WordPress plugin
- `test/` — Docker WordPress test environment and test SQL fixtures
- `pages/` — documentation/marketing site generator
- `AGENTS.md` — project notes for coding agents

## Support

Questions and feature requests: `mtranslate@myridia.com`

## License

GPL-2.0 or later.
