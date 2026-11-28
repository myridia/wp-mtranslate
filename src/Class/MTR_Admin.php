<?php

namespace MTR\Class;

if (!function_exists('add_settings_section')) {
    require_once ABSPATH.'wp-admin/includes/template.php';
}

/**
 * Main Admin Class.
 *
 * Register and un-register the plugin. Setting Page render.
 *
 * @since 1.0.0
 */
class MTR_Admin
{
    private $mt;
    private $products_ids;
    private $table = 'wpmtr_translate';
    private $table2 = 'wpmtr_rate';
    private $option_name = 'wpmtr_settings';
    private $options;
    private $lang_codes = [
        ['af', 'Afrikaans'],
        ['sq', 'Albanian'],
        ['am', 'Amharic'],
        ['ar', 'Arabic'],
        ['hy', 'Armenian'],
        ['az', 'Azerbaijani'],
        ['eu', 'Basque'],
        ['be', 'Belarusian'],
        ['bn', 'Bengali'],
        ['bs', 'Bosnian'],
        ['bg', 'Bulgarian'],
        ['ca', 'Catalan'],
        ['ceb', 'Cebuano'],
        ['ny', 'Chichewa'],
        ['zh-CN', 'Chinese (Simplified)'],
        ['zh-TW', 'Chinese (Traditional)'],
        ['co', 'Corsican'],
        ['hr', 'Croatian'],
        ['cs', 'Czech'],
        ['da', 'Danish'],
        ['nl', 'Dutch'],
        ['en', 'English'],
        ['eo', 'Esperanto'],
        ['et', 'Estonian'],
        ['tl', 'Filipino'],
        ['fi', 'Finnish'],
        ['fr', 'French'],
        ['fy', 'Frisian'],
        ['gl', 'Galician'],
        ['ka', 'Georgian'],
        ['de', 'German'],
        ['el', 'Greek'],
        ['gu', 'Gujarati'],
        ['ht', 'Haitian Creole'],
        ['ha', 'Hausa'],
        ['haw', 'Hawaiian'],
        ['iw', 'Hebrew'],
        ['hi', 'Hindi'],
        ['hmn', 'Hmong'],
        ['hu', 'Hungarian'],
        ['is', 'Icelandic'],
        ['ig', 'Igbo'],
        ['id', 'Indonesian'],
        ['ga', 'Irish'],
        ['it', 'Italian'],
        ['ja', 'Japanese'],
        ['jw', 'Javanese'],
        ['kn', 'Kannada'],
        ['kk', 'Kazakh'],
        ['km', 'Khmer'],
        ['ko', 'Korean'],
        ['ku', 'Kurdish (Kurmanji)'],
        ['ky', 'Kyrgyz'],
        ['lo', 'Lao'],
        ['la', 'Latin'],
        ['lv', 'Latvian'],
        ['lt', 'Lithuanian'],
        ['lb', 'Luxembourgish'],
        ['mk', 'Macedonian'],
        ['mg', 'Malagasy'],
        ['ms', 'Malay'],
        ['ml', 'Malayalam'],
        ['mt', 'Maltese'],
        ['mi', 'Maori'],
        ['mr', 'Marathi'],
        ['mn', 'Mongolian'],
        ['my', 'Burmese'],
        ['ne', 'Nepali'],
        ['no', 'Norwegian'],
        ['or', 'Odia'],
        ['ps', 'Pashto'],
        ['fa', 'Persian'],
        ['pl', 'Polish'],
        ['pt', 'Portuguese'],
        ['pa', 'Punjabi'],
        ['ro', 'Romanian'],
        ['ru', 'Russian'],
        ['sm', 'Samoan'],
        ['gd', 'Scots Gaelic'],
        ['sr', 'Serbian'],
        ['st', 'Sesotho'],
        ['sn', 'Shona'],
        ['sd', 'Sindhi'],
        ['si', 'Sinhala'],
        ['sk', 'Slovak'],
        ['sl', 'Slovenian'],
        ['so', 'Somali'],
        ['es', 'Spanish'],
        ['su', 'Sundanese'],
        ['sw', 'Swahili'],
        ['sv', 'Swedish'],
        ['tg', 'Tajik'],
        ['ta', 'Tamil'],
        ['te', 'Telugu'],
        ['th', 'Thai'],
        ['tr', 'Turkish'],
        ['uk', 'Ukrainian'],
        ['ur', 'Urdu'],
        ['uz', 'Uzbek'],
        ['vi', 'Vietnamese'],
        ['cy', 'Welsh'],
        ['xh', 'Xhosa'],
        ['yi', 'Yiddish'],
        ['yo', 'Yoruba'],
        ['zu', 'Zulu'],
        ['', '']];

    private $currency_symbol = [
        ['eur', '&euro;'],          // €
        ['usd', '$'],              // $
        ['jpy', '&yen;'],          // ¥
        ['czk', 'K&ccaron;'],      // Kč
        ['dkk', '&#107;&#114;'],    // kr
        ['gbp', '&pound;'],        // £
        ['huf', 'Ft'],             // Ft
        ['pln', 'z&#322;'],        // zł
        ['ron', 'lei'],            // lei
        ['sek', '&#107;&#114;'],    // kr
        ['chf', 'CHF'],            // CHF
        ['isk', '&#107;&#114;'],    // kr
        ['nok', '&#107;&#114;'],    // kr
        ['aud', '$'],              // $
        ['brl', 'R$'],             // R$
        ['cad', '$'],              // $
        ['cny', '&yen;'],          // ¥
        ['hkd', '$'],              // $
        ['idr', 'Rp'],             // Rp
        ['ils', '&#8362;'],        // ₪
        ['inr', '&#8377;'],        // ₹
        ['krw', '&#8361;'],        // ₩
        ['mxn', '$'],              // $
        ['myr', 'RM'],             // RM
        ['nzd', '$'],              // $
        ['php', '&#8369;'],        // ₱
        ['sgd', '$'],              // $
        ['thb', '&#3647;'],        // ฿
        ['zar', 'R'],              // R
        ['rub', '&#8381;'],        // ₽
        ['', '']];

    private $currency_codes = [
        ['eur', 'Euro'],
        ['usd', 'United States Dollar'],
        ['jpy', 'Japanese Yen'],
        ['czk', 'Czech Koruna'],
        ['dkk', 'Danish Krone'],
        ['gbp', 'British Pound Sterling'],
        ['huf', 'Hungarian Forint'],
        ['pln', 'Polish Zloty'],
        ['ron', 'Romanian Leu'],
        ['sek', 'Swedish Krona'],
        ['chf', 'Swiss Franc'],
        ['isk', 'Icelandic Króna'],
        ['nok', 'Norwegian Krone'],
        ['aud', 'Australian Dollar'],
        ['brl', 'Brazilian Real'],
        ['cad', 'Canadian Dollar'],
        ['cny', 'Chinese Yuan'],
        ['hkd', 'Hong Kong Dollar'],
        ['idr', 'Indonesian Rupiah'],
        ['ils', 'Israeli New Shekel'],
        ['inr', 'Indian Rupee'],
        ['krw', 'South Korean Won'],
        ['mxn', 'Mexican Peso'],
        ['myr', 'Malaysian Ringgit'],
        ['nzd', 'New Zealand Dollar'],
        ['php', 'Philippine Peso'],
        ['sgd', 'Singapore Dollar'],
        ['thb', 'Thai Baht'],
        ['zar', 'South African Rand'],
        ['rub', 'Russian Ruble'],
        ['', '']];

    /**
     * Create Database.
     *
     * @since 1.0.0
     */
    public function __construct()
    {
        $this->mt = new MTR_Mtrans();
        $this->products_ids = $this->mt->get_all_products_ids();
        add_action('admin_enqueue_scripts', [$this, 'add_styles']);
        add_filter('manage_edit-product_columns', [$this, 'add_product_column']);
        add_filter('manage_posts_custom_column', [$this, 'fill_product_column'], 99, 2);

        $this->set_options();
    }

    public function add_styles()
    {
        wp_register_style('mtranslate', plugins_url('css/mtr_mtranslate.css', MTR_PLUGIN_FILE), [], 1);
        wp_enqueue_style('mtranslate');
        wp_enqueue_editor();
    }

    public function fill_product_column($column_name, $product_id)
    {
        if ('mtranslate' === $column_name) {
            if (in_array($product_id, $this->products_ids)) {
                $url = admin_url('admin.php?page=mtranslate&tab=translations&s='.$product_id);
                echo '<a href="'.esc_url($url).'">'.$product_id.'</a>';
            }
        }
    }

    public function add_product_column($column_name)
    {
        return wp_parse_args(
            [
                'mtranslate' => 'Translate',
            ],
            $column_name
        );
    }

    public function my_plugin_cron_schedules($schedules)
    {
        if (!isset($schedules['5min'])) {
            $schedules['5min'] = [
                'interval' => 5 * 60,
                'display' => __('Once every 5 minutes', 'your-plugin-textdomain')];
        }
        if (!isset($schedules['30min'])) {
            $schedules['30min'] = [
                'interval' => 30 * 60,
                'display' => __('Once every 30 minutes', 'your-plugin-textdomain')];
        }

        return $schedules;
    }

    public function my_plugin_schedule_cron_event()
    {
        if (!wp_next_scheduled('my_plugin_fivemin_schedule_hook')) {
            wp_schedule_event(time(), '5min', 'my_plugin_fivemin_schedule_hook');
        }
    }

    public function cron_translate()
    {
        wp_mail('veto@myridia.com', 'sssss', 'bbb');
    }

    public function create_db()
    {
        global $wpdb;
        $table_name = $wpdb->prefix.$this->table;
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
  id mediumint(9) NOT NULL AUTO_INCREMENT,
  hash varchar(32) DEFAULT '' NOT NULL,
  scode varchar(4) DEFAULT '' NOT NULL,
  tcode varchar(4) DEFAULT '' NOT NULL,
  source_text text NOT NULL,
  target_text text NOT NULL,
  product_id mediumint(9) DEFAULT 0 NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE INDEX `hash`  (hash, scode, tcode)
) $charset_collate;";

        // error_log($sql);
        require_once ABSPATH.'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    public function create_db2()
    {
        global $wpdb;
        $table_name2 = $wpdb->prefix.$this->table2;
        $charset_collate = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE $table_name2 (
  id mediumint(9) NOT NULL AUTO_INCREMENT,
  `date` varchar(10) NOT NULL,
  `base` varchar(3) NOT NULL,
jpy  float DEFAULT 0 NOT NULL,
czk  float DEFAULT 0 NOT NULL,
dkk  float DEFAULT 0 NOT NULL,
gbp  float DEFAULT 0 NOT NULL,
huf  float DEFAULT 0 NOT NULL,
pln  float DEFAULT 0 NOT NULL,
ron  float DEFAULT 0 NOT NULL,
sek  float DEFAULT 0 NOT NULL,
chf  float DEFAULT 0 NOT NULL,
isk  float DEFAULT 0 NOT NULL,
nok  float DEFAULT 0 NOT NULL,
aud  float DEFAULT 0 NOT NULL,
brl  float DEFAULT 0 NOT NULL,
cad  float DEFAULT 0 NOT NULL,
cny  float DEFAULT 0 NOT NULL,
hkd  float DEFAULT 0 NOT NULL,
idr  float DEFAULT 0 NOT NULL,
ils  float DEFAULT 0 NOT NULL,
inr  float DEFAULT 0 NOT NULL,
krw  float DEFAULT 0 NOT NULL,
mxn  float DEFAULT 0 NOT NULL,
myr  float DEFAULT 0 NOT NULL,
nzd  float DEFAULT 0 NOT NULL,
php  float DEFAULT 0 NOT NULL,
sgd  float DEFAULT 0 NOT NULL,
thb  float DEFAULT 0 NOT NULL,
zar  float DEFAULT 0 NOT NULL,
rub  float DEFAULT 0 NOT NULL, 
usd  float DEFAULT 0 NOT NULL, 
eur  float DEFAULT 0 NOT NULL, 
PRIMARY KEY  (id),
UNIQUE INDEX `_date_base` (date,base)
) $charset_collate;";

        // error_log($sql);

        require_once ABSPATH.'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    /**
     * Default Activate.
     *
     * Place Holder for the moment
     *
     * @since 1.0.0
     */
    public static function activate()
    {
        $p = new MTR_Admin();
        $options = ['domains' => [], 'source_lang_code' => 'en', 'active' => 0, 'rate_online_update' => 1];
        if (false == get_option($p->option_name)) {
            update_option($p->option_name, $options);
        }
        $p->create_db();
        $p->create_db2();
    }

    /**
     * Default Deactivate.
     *
     * @since 1.0.0
     */
    public static function deactivate()
    {
        $p = new MTR_Admin();
        // delete_option($p->option_name);
    }

    /**
     * Default Uninstall.
     *
     * @since 1.0.0
     */
    public static function uninstall()
    {
        global $wpdb;
        $table_name = $wpdb->prefix.'wpmtr_translate';
        $wpdb->query("DROP TABLE IF EXISTS $table_name");
        $table_name2 = $wpdb->prefix.'wpmtr_translate';
        $wpdb->query("DROP TABLE IF EXISTS $table_name2");
    }

    /**
     * Add Menu Setting.
     *
     * The Menu will appear under Settings
     *
     * @since 1.0.0
     */
    public function add_menu_setting()
    {
        add_submenu_page(
            'tools.php', // Parent slug (Tools)
            esc_html__('MTranslate', 'mtranslate'),
            esc_html__('MTranslate', 'mtranslate'),
            'manage_options',
            'mtranslate',
            [$this, 'admin_page_html'],
            99
        );
    }

    /**
     * Add an API based Setting Page
     * doc: https://developer.wordpress.org/plugins/settings/custom-settings-page/.
     *
     * @since 1.0.0
     */
    public function register_settings()
    {
        // https://developer.wordpress.org/reference/functions/add_settings_section/
        register_setting($this->option_name, $this->option_name, [
            'type' => 'string',
            'sanitize_callback' => [$this, 'validate'],
        ]);

        \add_settings_section(
            'section',
            __('Settings:', 'mtranslate'),
            [$this, 'callback'],
            $this->option_name
        );

        /************************* General ************************************/
        add_settings_field(
            'active',
            __('Active:', 'mtranslate'),
            [$this, 'make_checkbox'],
            $this->option_name,
            'section',
            [
                'name' => 'active',
                'label_for' => "{$this->option_name}[active]",
            ]
        );

        add_settings_field(
            'source_lang_code',
            __('Source Lang Code:', 'mtranslate'),
            [$this, 'echo_select'],
            $this->option_name,
            'section',
            [
                'label_for' => "{$this->option_name}[source_lang_code]",
                'name' => 'source_lang_code',
                'values' => $this->lang_codes,
            ]
        );

        add_settings_field(
            'source_currency_code',
            __('Source Currency Code:', 'mtranslate'),
            [$this, 'echo_select'],
            $this->option_name,
            'section',
            [
                'label_for' => "{$this->option_name}[source_currency_code]",
                'name' => 'source_currency_code',
                'values' => $this->currency_codes,
            ]
        );

        add_settings_field(
            'rate_online_update',
            __('Update Rates automatically:', 'mtranslate'),
            [$this, 'make_checkbox'],
            $this->option_name,
            'section',
            [
                'name' => 'rate_online_update',
                'label_for' => "{$this->option_name}[rate_online_update]",
            ]
        );

        add_settings_field(
            'round_all_rates_up',
            __('Round all rates up(ceil)):', 'mtranslate'),
            [$this, 'make_checkbox'],
            $this->option_name,
            'section',
            [
                'name' => 'round_all_rates_up',
                'label_for' => "{$this->option_name}[round_all_rates_up]",
            ]
        );

        /************************* Domains ************************************/
        add_settings_field(
            'domains',
            __('Domains:', 'mtranslate'),
            [$this, 'make_domain_input'],
            $this->option_name,
            'section',
            [
                'name' => 'domains',
                'label_for' => "{$this->option_name}[domains]",
            ]
        );
    }

    /**
     * Generate a text checkbox field.
     *
     * @since 1.0.0
     *
     * @param array $args {Field array }
     *
     * @return string
     */
    public function make_checkbox($args)
    {
        $name = esc_attr($args['name']);
        $o = get_option($this->option_name);
        $checked = '';
        if (isset($o[$name])) {
            if ('on' == $o[$name]) {
                $checked = 'checked=checked';
            }
        }
        $html_content = "<input type='checkbox' name='{$args['label_for']}'  {$checked} />";
        echo wp_kses($html_content, [
            'input' => [
                'id' => [],
                'name' => [],
                'type' => [],
                'value' => [],
                'checked' => [],
            ],
        ]);
    }

    public function make_input($label_for, $k, $name, $value)
    {
        $html = '';
        $html_content = "<input type='text' name='{$label_for}[$k][$name]' value='{$value}'   />";
        $html .= wp_kses($html_content, [
            'input' => [
                'id' => [],
                'name' => [],
                'type' => [],
                'value' => [],
                'checked' => [],
            ],
        ]);

        return $html;
    }

    public function make_select($label_for, $k, $kname, $value, $values)
    {
        $html = '';

        $h = "<select name='{$label_for}[$k][$kname]' />";
        foreach ($values as $x) {
            $code = $x[0];
            $name = $x[1];
            $selected = '';
            if ($value == $code) {
                $selected = 'selected';
            }

            $h .= "<option value='{$code}' {$selected} >{$name}</option>";
        }
        $h .= '</select>';

        $html .= wp_kses($h, [
            'select' => [
                'name' => true,
                'id' => true,
                'class' => true,
            ],
            'option' => [
                'value' => true,
                'selected' => true,
            ],
        ]);

        return $html;
    }

    /**
     * Generate a text input field.
     *
     * @since 1.0.0
     *
     * @param array $args {Field array }
     *
     * @return string
     */
    public function make_domain_input($args)
    {
        $html = "<table class='wp-list-table widefat fixed striped'>";
        $html .= '<thead><tr><td>'.__('Domain', 'mtranslate').'</td><td>'.__('Language', 'mtranslate').'</td><td>'.__('Currency', 'mtranslate').'</td><td>'.__('Delete', 'mtranslate').'</td></tr></thead>';
        $name = esc_attr($args['name']);
        $o = get_option($this->option_name);

        $a = $o[$name];
        // var_dump($a);
        $nk = 0;

        foreach ($a as $k => $i) {
            $html .= '<tr>';
            if (isset($i['domain']) && isset($i['lang']) && isset($i['currency'])) {
                $nk = $k + 1;
                $html .= '<td>'.$this->make_input($args['label_for'], $k, 'domain', $i['domain']).'</td>';
                $html .= '<td>'.$this->make_select($args['label_for'], $k, 'lang', $i['lang'], $this->lang_codes).'</td>';

                $html .= '<td>'.$this->make_select($args['label_for'], $k, 'currency', $i['currency'], $this->currency_codes).'</td>';

                $html .= "<td><button class='button action' onClick=\"(function(){
            const el = this.event.target ;
            el.parentElement.parentElement.remove();
            return false;
            })();return false;\">".__('Delete', 'mtranslate').'</button></td>';
                $html .= '</tr>';
            }
        }

        $html .= '<tr>';
        $html .= '<td>'.$this->make_input($args['label_for'], $nk, 'domain', '').'</td>';
        $html .= '<td>'.$this->make_select($args['label_for'], $nk, 'lang', '', $this->lang_codes).'</td>';
        $html .= '<td>'.$this->make_select($args['label_for'], $nk, 'currency', '', $this->currency_codes).'</td>';
        $html .= '</tr>';
        $html .= '</table>';

        echo $html;
    }

    /**
     * Generate HTML Select.
     *
     * @since 1.0.0
     *
     * @param array $args { Field array}
     *
     * @return string
     */
    public function echo_select($args)
    {
        $html = '';
        $name = esc_attr($args['name']);
        $values = $args['values'];
        $o = get_option($this->option_name);
        $key = '';
        if (isset($o[$name])) {
            $key = esc_attr($o[$name]);
        }

        $html = "<select name='{$args['label_for']}' />";
        foreach ($values as $i) {
            $code = $i[0];
            $name = $i[1];
            $selected = '';
            if ($key == $code) {
                $selected = 'selected';
            }

            $html .= "<option value='{$code}' {$selected} >{$name}</option>";
        }
        $html .= '</select>';

        echo wp_kses($html, [
            'select' => [
                'name' => true,
                'id' => true,
                'class' => true,
            ],
            'option' => [
                'value' => true,
                'selected' => true,
            ],
        ]);
    }

    /**
     * Check for valid Domain.
     *
     * @since 1.0.0
     *
     * @param string $domain_name
     *
     * @return bool $ok
     */
    public function is_valid_domain_name($domain_name)
    {
        $ok = preg_match("/^([a-z\d](-*[a-z\d])*)(\.([a-z\d](-*[a-z\d])*))*$/i", $domain_name) // valid chars check
                && preg_match('/^.{1,253}$/', $domain_name) // overall length check
                && preg_match("/^[^\.]{1,63}(\.[^\.]{1,63})*$/", $domain_name); // length of each label
        if ('localhost' != $domain_name) {
            if (false == strpos($domain_name, '.')) {
                $ok = false;
            }
        }

        return $ok;
    }

    /**
     * Validate input of valid Domains.
     *
     * @since 1.0.0
     *
     * @param string $input
     *
     * @return string $input
     */
    public function validate($input)
    {
        $msg = __('Settings saved successfully', 'mtranslate');
        foreach ($input['domains'] as $k => $v) {
            if (false == $this->is_valid_domain_name($v['domain'])) {
                unset($input['domains'][$k]);
                $msg .= ' - '.__('One domain was invalid and was removed', 'mtranslate');
            }
        }

        add_settings_error('wporg_messages', 'wporg_message', $msg, 'updated');

        return $input;
    }

    /**
     * Callback after add Settings - for the moment a placeholder.
     *
     * @since 1.0.0
     */
    public function callback()
    {
        // esc_html_e('Settings added to ', 'mtranslate');
    }

    /**
     * Check if the plugin is set Active.
     *
     * @return boolen - true or false
     *
     * @since 1.0.0
     */
    public function set_options()
    {
        $o = get_option($this->option_name);
        $this->options = $o;
    }

    /***************************************************************
     * Table Based Pages with Tabs
     ***************************************************************/

    /**
     * Admin Main Page.
     *
     * @return boolen - true or false
     *
     * @since 1.0.0
     */
    public function admin_page_html()
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $default_tab = null;
        $tab = isset($_GET['tab']) ? $_GET['tab'] : $default_tab;

        ?>
       <div class="wrap">
       <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
       <nav class="nav-tab-wrapper">
         <a href="?page=mtranslate" class="nav-tab <?php if (null === $tab) { ?>nav-tab-active<?php } ?>">Rates</a>
         <a href="?page=mtranslate&tab=translations" class="nav-tab <?php if ('translations' === $tab || 'translations_edit' === $tab) { ?>nav-tab-active<?php } ?>">Translations</a>           
         <a href="?page=mtranslate&tab=settings" class="nav-tab <?php if ('settings' === $tab) { ?>nav-tab-active<?php } ?>">Settings</a>
       </nav>

       <div class="tab-content">
       <?php switch ($tab) {
           case 'settings':
               $this->tab_settings();
               break;
           case 'translations':
               $this->tab_translations();
               break;

           case 'translations_edit':
               $this->tab_translations_edit();
               break;
           default:
               $this->tab_rates();
               break;
       } ?>
    </div>
  </div>
  <?php
    }

    public function tab_rates()
    {
        $base_currency = $this->options['source_currency_code'];
        $update = 0;
        if (isset($this->options['rate_online_update'])) {
            $update = 1;
        }
        $used_currencies = $this->used_currency();
        if (isset($_POST['submit'])) {
            if (isset($_POST['id'])) {
                $to_update = [];
                $id = $_POST['id'];
                foreach ($used_currencies as $k => $v) {
                    if (isset($_POST[$v])) {
                        $to_update[$v] = $_POST[$v];
                    }
                }
                if (count($to_update)) {
                    $mr = new MTR_Mrate();
                    $mr->update_db($id, $to_update);
                }
            }
        } elseif (isset($_POST['update_online_rates'])) {
            $mr = new MTR_Mrate();
            $id = $_POST['id'];
            $mr->upsert_db($base_currency, $id);
        }
        // var_dump($used_currencies);

        $table = new MTR_Table_Rates($base_currency, $used_currencies, $update);

        echo '<div class="wrap">';
        echo '<h2>Rates based on: <strong style="text-transform:uppercase">'.$base_currency.'</strong> </h2>';
        $table->prepare_items();
        echo '<form id="mtransalste_update_rates" method="post">';
        echo '<input type="hidden" name="id" value="'.$table->id.'">';
        echo '<style type="text/css"> .wp-list-table {width:250px} </style>';
        $table->display();
        submit_button('Save');
        echo '</form>';
        echo '<form id="mtransalste_update_rates2" method="post">';
        echo '<input type="hidden" name="id" value="'.$table->id.'">';
        echo '<div>Currency last Online Update: : '.$table->date.'</div>';
        echo '<br><div><input type="submit" name="update_online_rates" id="update_online_rates" class="button button-primary" value="Update from Online Rates"></div>';
        echo '</form>';

        echo '</div>';
    }

    /**
     * Generate Setting Page.
     *
     * Generate a text input fields for the Domain names
     *
     * @since 1.0.0
     */
    public function tab_translations()
    {
        if (!current_user_can('manage_options')) {
            return;
        }
        settings_errors('wporg_messages');
        $table = new MTR_Table();
        echo '<div class="wrap">';
        echo '<h2>Translations</h2>';
        echo '<p style="text-align:right;">Search by Text and Product ID</p>';
        $tip = 'test';
        $table->prepare_items();
        echo '<form id="mtransalste_search" method="post">';
        echo '<input type="hidden" name="page" value="'.esc_attr($_REQUEST['page']).'" />';
        $table->search_box('Search', 's');
        $table->display();
        $table->process_bulk_action();
        echo '</form>';
        echo '</div>';
    }

    /**
     * Generate Setting Page.
     *
     * Generate a text input fields for the Domain names
     *
     * @since 1.0.0
     */
    public function tab_translations_edit()
    {
        if (!current_user_can('manage_options')) {
            return;
        }
        settings_errors('wporg_messages');
        echo '<div class="wrap">';
        echo '<h2>Edit the Translation</h2>';
        echo '<p>You can edit the current translation here. To prevent specific text from being translated, modify the original source code (HTML) by adding the class "notranslate" to the relevant tag. For example: <span class="notranslate">This text will not be translated</span></p>';
        $mt = new MTR_Mtrans();

        if (isset($_POST['id'])) {
            $id = sanitize_text_field($_POST['id']);
        }

        if (isset($_POST['update_target'])) { // Check if the form has been submitted
            if (isset($_POST['my_custom_content'])) {
                $content = sanitize_text_field(htmlspecialchars($_POST['my_custom_content']));
                $mt->save_target_text($id, $content);
            }
        } elseif (isset($_POST['translate_target'])) { // Check if the form has been submitted
            if (isset($_POST['product_id'])) {
                $product_id = sanitize_text_field($_POST['product_id']);
                $mt->re_translate_id($id);
            }
        }

        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            if (is_numeric($id)) {
                $data = $mt->get_by_id($id);

                echo '<form id="mtransalste_edit" method="post">';
                echo '<input type="hidden" name="id" value="'.$id.'">';
                echo '<input type="hidden" name="product_id" value="'.$data['product_id'].'">';
                echo '<label class="label">Target translation text into <span>'.strtoupper($data['tcode']).'</span>:';
                $settings = [
                    'textarea_name' => 'my_custom_content',
                    'media_buttons' => false,
                    'teeny' => false,
                    'textarea_rows' => 10,
                ];
                $text = html_entity_decode($data['target_text']);
                // $text = "<h1>hello</h1><p>test sfdsfdsfd sfsfdsfd</p>";

                wp_editor($text, 'my_custom_content', $settings);
                echo '</label>';
                echo '<div class="left_align">';
                submit_button('Update Target Translation', 'submit', 'update_target');
                submit_button('Re-Translate', 'submit', 'translate_target');
                echo '</div>';

                echo '<br class="clear">';

                echo '</form>';

                echo '<h2>Original Source Text:</h2>';
                echo '<pre class="pre"><code class="code">';
                echo $data['source_text'];
                echo '</code></pre>';
            }
        }

        echo '</div>';
    }

    /**
     * Generate Setting Page.
     *
     * Generate a text input fields for the Domain names
     *
     * @since 1.0.0
     */
    public function tab_settings()
    {
        if (!current_user_can('manage_options')) {
            return;
        }
        settings_errors('wporg_messages');
        ?>
	<div class="wrap">
		<h1><?php echo esc_html(get_admin_page_title()); ?></h1>
		<form action="options.php" method="post">
	    <?php
        wp_nonce_field('wpds_save', 'wpds_nonce');
        settings_fields($this->option_name);
        do_settings_sections($this->option_name);
        submit_button(__('Save Settings', 'mtranslate'));
        ?>
		</form>
	</div>
	<?php
    }

    public function used_currency()
    {
        // $currencies = ['dkk', 'eur'];
        $domains = $this->options['domains'];
        foreach ($domains as $k => $i) {
            $currencies[] = $i['currency'];
        }
        $currencies = array_unique($currencies);

        return $currencies;
    }
}
