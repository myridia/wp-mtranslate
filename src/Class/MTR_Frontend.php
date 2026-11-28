<?php

namespace MTR\Class;

use WP_HTML_Tag_Processor;

// use $_SERVER['DOCUMENT_ROOT']. "/wp-includes/html-api/class-wp-html-tag-processor.php";
// require_once $_SERVER['DOCUMENT_ROOT']. "/wp-includes/html-api/class-wp-html-tag-processor.php";
// $html = "<p>xxxxx<em>hello</em></p>";
// $tags = new WP_HTML_Tag_Processor( $html );

/**
 * Class Frontend.
 *
 * Handle all Request to to browser Frontend
 *
 * @since 1.0.0
 */
class MTR_Frontend
{
    private $option_name = 'wpmtr_settings';
    private $domain;
    private $base_domain;
    private $options;
    private $scode;
    private $tcode;
    private $lang_codes;
    private $domains;
    private $sccode;
    private $tccode;
    private $mt;
    private $mr;

    private $currency_symbol = [
        'eur' => '&euro;',          // €
        'usd' => '$',              // $
        'jpy' => '&yen;',          // ¥
        'czk' => 'K&ccaron;',      // Kč
        'dkk' => 'DKK',           // DKK
        'gbp' => '&pound;',        // £
        'huf' => 'Ft',             // Ft
        'pln' => 'z&#322;',        // zł
        'ron' => 'lei',            // lei
        'sek' => '&#107;&#114;',    // kr
        'chf' => 'CHF',            // CHF
        'isk' => '&#107;&#114;',    // kr
        'nok' => '&#107;&#114;',    // kr
        'aud' => '$',              // $
        'brl' => 'R$',             // R$
        'cad' => '$',              // $
        'cny' => '&yen;',          // ¥
        'hkd' => '$',              // $
        'idr' => 'Rp',             // Rp
        'ils' => '&#8362;',        // ₪
        'inr' => '&#8377;',        // ₹
        'krw' => '&#8361;',        // ₩
        'mxn' => '$',              // $
        'myr' => 'RM',             // RM
        'nzd' => '$',              // $
        'php' => '&#8369;',        // ₱
        'sgd' => '$',              // $
        'thb' => '&#3647;',        // ฿
        'zar' => 'R',              // R
        'rub' => '&#8381;',        // ₽
        '' => '',                // Empty fallback
    ];

    /**
     * Class Constructor.
     *
     * If Source and Target is set, init the plugins
     *  https://woocommerce.github.io/code-reference/hooks/hooks.html
     *  https://wp-kama.com/plugin/woocommerce/hook/wc_price
     *
     * @since 1.0.0
     */
    public function __construct()
    {
        $this->mt = new MTR_Mtrans();
        $this->mr = new MTR_Mrate();
        if ($this->is_active()) {
            $this->set_domain();
            $this->set_lang_codes($this->domain, $this->options);
            if ($this->scode && $this->tcode) {
                // error_log('xxxxxxxxxxxxxxxxxxxxxxxx');
                // error_log($this->sccode);
                // error_log($this->tccode);

                remove_action('woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10);
                add_action('woocommerce_archive_description', [$this, 'trans_00'], 10);
                add_filter('woocommerce_page_title', [$this, 'trans_title']);
                add_filter('widget_title', [$this, 'trans_01'], 10, 3);
                // remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10);
                // add_action('woocommerce_shop_loop_item_title', [$this, 'trans_05'], 10);

                add_action('wp_get_attachment_image_attributes', [$this, 'trans_06'], 99, 2);
                add_filter('the_content', [$this, 'trans_10'], 10, 3);
                add_filter('gettext', [$this, 'trans_11'], 10, 3);
                add_filter('woocommerce_shipping_rate_label', [$this, 'trans_12'], 10, 2);
                add_filter('wc_price', [$this, 'rate_01'], 10, 5);
                add_filter('wpseo_title', [$this, 'trans_13'], 10);
                add_filter('wpseo_metadesc', [$this, 'trans_13'], 10);
                add_filter('wpseo_opengraph_title', [$this, 'trans_13'], 10);
                add_filter('wpseo_opengraph_desc', [$this, 'trans_13'], 10);
                add_filter('wp_get_attachment_image_attributes', [$this, 'trans_14'], 10, 2);
            }
        }
    }

    public function trans_14($attr, $attachment)
    {
        $new_alt = '';
        $alt = $attr['alt'];
        if ('' != '') {
            $new_alt = $this->mt->translate($this->scode, $this->tcode, $alt, 'html');
        }
        if ('' != $new_alt) {
            $attr['alt'] = $new_alt;
        }

        return $attr;
    }

    public function trans_13($string)
    {
        $new_string = '';
        if ('' != $string) {
            $new_string = $this->mt->translate($this->scode, $this->tcode, $string, 'html');
        }
        if ('' != $new_string) {
            $string = $new_string;
        }

        return $string;
    }

    public function trans_12($label, $rate)
    {
        $new_label = $label;
        $new_label = $this->mt->translate($this->scode, $this->tcode, $label, 'html');

        return $new_label;
    }

    public function trans_10($content)
    {
        global $product;
        /* product page */
        // error_log('xxxxxxxxxxxxxxxx');
        // error_log($this->scode);
        // error_log('xxxxxxxxxxxxxxxx');
        $new_content = '';
        if (is_product()) {
            if ($product) {
                $product_id = $product->get_id();
                // error_log('xxxxxxxxxxxxxxxx');
                // error_log($product_id);
                $new_content = $this->mt->translate($this->scode, $this->tcode, $content, 'html', $product_id);
            }
        }
        if ('' != $new_content) {
            $content = html_entity_decode($new_content);
        }

        return $content;
    }

    public function trans_06($attr, $b)
    {
        if (isset($attr['alt'])) {
            $attr['alt'] = $this->mt->translate($this->scode, $this->tcode, $attr['alt'], 'text');
        }

        return $attr;
    }

    public function trans_05()
    {
        global $product; // Access the global product object
        $title = get_the_title();
        $ntitle = $title;
        $ntitle = $this->mt->translate($this->scode, $this->tcode, $title, 'text');
        echo '<h2 class="woocommerce-loop-product__title">'.$ntitle.'</h2>';
    }

    public function trans_01($title, $instance, $id_base)
    {
        $ntitle = $title;
        $ntitle = $this->mt->translate($this->scode, $this->tcode, $title, 'text');

        return $ntitle;
    }

    public function trans_00()
    {
        if (!is_tax('product_cat')) {
            return;
        }

        $term = get_queried_object();
        if (!$term) {
            return;
        }

        $orig = term_description($term->term_id, $term->taxonomy);
        $trans = '';
        $trans = $this->mt->translate($this->scode, $this->tcode, $orig, 'text');

        $custom = '<div class="custom-cat-desc term-description">';
        $custom .= wp_kses_post($trans); // keep the original HTML but sanitize
        $custom .= '</div>';

        echo wp_kses_post(wpautop($custom));
    }

    public function trans_title($title)
    {
        $ntitle = $title;
        $ntitle = $this->mt->translate($this->scode, $this->tcode, $title, 'text');

        return $ntitle;
    }

    public function trans_11($translation, $text, $domain)
    {
        if (str_starts_with($text, '&') && str_ends_with($text, ';')) {
            return $translation;
        }

        if ('default' != $domain) {
            return $translation;
        }

        if ($text === $translation) {
            // error_log($domain.' | '.$text.' > '.$translation);
            $translation = $this->mt->translate('en', $this->tcode, $translation, 'text');
        }

        return $translation;
    }

    public function rate_01($return, $price, $args, $unformatted_price, $original_price)
    {
        $update = 0;
        $p = $original_price;
        if ('' != $this->sccode && '' != $this->tccode) {
            $s = $this->currency_symbol['eur'];

            if (isset($this->currency_symbol[$this->tccode])) {
                $s = $this->currency_symbol[$this->tccode];
            }

            if (isset($this->options['rate_online_update'])) {
                $update = 1;
            }

            $p = $this->mr->rate($this->sccode, $this->tccode, $original_price, $update);
            if ($p == $original_price) {
                if (isset($this->currency_symbol[$this->sccode])) {
                    $s = $this->currency_symbol[$this->sccode];
                } else {
                    $s = '';
                }
            }
            if (isset($this->options['round_all_rates_up'])) {
                $p = ceil($p);
            }
            $return = '<span class="woocommerce-Price-amount amount"><bdi>'.$p.'&nbsp;<span class="woocommerce-Price-currencySymbol">'.$s.'</span></bdi></span>';
        }

        return $return;
    }

    /**
     * Class function to set all set domain target language combinations.
     *
     * @return void
     *
     * @since 1.0.0
     */
    public function set_lang_codes($domain, $options)
    {
        $domains = [];
        $currencies = [];
        if (isset($options['source_lang_code'])) {
            $this->scode = esc_attr($options['source_lang_code']);
        }

        if (isset($options['source_currency_code'])) {
            $this->sccode = esc_attr($options['source_currency_code']);
        } else {
            $this->sccode = '';
        }

        foreach ($options['domains'] as $k => $i) {
            $domains[$i['domain']] = $i['lang'];
        }

        foreach ($options['domains'] as $k => $i) {
            $currencies[$i['domain']] = $i['currency'];
        }

        if (array_key_exists($domain, $domains)) {
            $this->tcode = $domains[$domain];
        }

        if (array_key_exists($domain, $domains)) {
            $this->tccode = $currencies[$domain];
        } else {
            $this->tccode = '';
        }
        $this->domains = $domains;
    }

    /**
     * Check if the plugin is set Active.
     *
     * @return boolen - true or false
     *
     * @since 1.0.0
     */
    public function is_active()
    {
        $o = get_option($this->option_name);
        if (isset($o['active'])) {
            $this->options = $o;

            return true;
        } else {
            $this->options = [];

            return false;
        }
    }

    /**
     * Set Class Propertier like actual Domain.
     *
     * @return string - Actual Domain
     *
     * @since 1.0.0
     */
    public function set_domain()
    {
        $domain = get_option('siteurl'); // Set default url from the wordpress setting
        if (isset($_SERVER['HTTP_HOST'])) {
            $unslashed = sanitize_text_field(wp_unslash($_SERVER['HTTP_HOST']));
            if ('' != $unslashed) {
                $domain = $unslashed;
            }
        } elseif (isset($_SERVER['SERVER_NAME'])) {
            $unslashed = sanitize_text_field(wp_unslash($_SERVER['SERVER_NAME']));
            if ('' != $unslashed) {
                $domain = $unslashed;
            }
        }

        $a = array_reverse(explode('.', $domain));
        if (count($a) > 2) {
            $this->base_domain = $a[1].'.'.$a[0];
        }
        $this->domain = $domain;

        return $domain;
    }
}
