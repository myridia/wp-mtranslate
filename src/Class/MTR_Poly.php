<?php

namespace MTR\Class;

/**
 * Class Poly.
 *
 * @since 1.0.0
 */
class MTR_Poly
{
    public function __construct()
    {
    }

    public function translate_strings()
    {
        \WP_CLI::success('...start fn mtranslate_pstring');
        $languages = pll_languages_list();
        $slang = pll_default_language();
        $mt = new MTR_Mtrans();
        // $strings = pll_get_strings();

        if (function_exists('shock_register_polylang_strings')) {
            $strings = shock_register_polylang_strings();
        }
        foreach ($strings as $k => $v) {
            // pll_register_string($k, $v, 'shock');
            // \WP_CLI::log($k);
        }
        // $x = pll__('we_are_shock', 'shock');
        // \WP_CLI::log($x);

        global $wpdb;
        $tb = $wpdb->prefix.'wpmtr_translate';
        $sql = "SELECT t.*,m.* FROM `wp_terms` as t LEFT JOIN wp_termmeta AS m ON t.term_id = m.term_id WHERE slug IN ('en','de','sv','ru','da','fi') AND m.meta_key  ='_pll_strings_translations'; ";
        $r = $wpdb->get_results($sql);
        $count = count($r);
        $strans = [];
        foreach ($r as $k => $v) {
            $d = unserialize($v->meta_value);
            $lang = $v->slug;
            if ($lang === $slang) {
                foreach ($d as $kk => $vv) {
                    $strans[$d[$kk][0]] = $d[$kk][1];
                }
            }
        }
        foreach ($r as $k => $v) {
            $d = unserialize($v->meta_value);
            $lang = $v->slug;
            $meta_id = $v->meta_id;
            if ($lang !== $slang) {
                foreach ($d as $kk => $vv) {
                    if (isset($strans[$d[$kk][0]])) {
                        // $d[$kk][1] = $mt->translate($slang, $lang, $strans[$d[$kk][0]]);
                        if ('' === $d[$kk][1]) {
                            $stext = $strans[$d[$kk][0]];
                            $trans = $mt->m_translate($slang, $lang, $stext);
                            $d[$kk][1] = $trans;
                        }
                        // \WP_CLI::log($slang.' > '.$lang.' | '.$stext);
                    }
                }
                $meta_value = serialize($d);
                if ($meta_value != $v->meta_value) {
                    $sql2 = $wpdb->prepare('update wp_termmeta SET meta_value = %s WHERE meta_id = %s ', $meta_value, $meta_id);
                    $r = $wpdb->query($sql2);
                    \WP_CLI::log('update:'.$lang.' > '.$meta_id);
                } else {
                    \WP_CLI::log('already updated '.$lang.' > '.$meta_id);
                }
            }
        }
    }

    public function list_post($post_type)
    {
        // \WP_CLI::success('...mtranslate list');
        $ids = [];
        $support_types = ['post', 'page'];
        $slang = pll_default_language();
        if (in_array($post_type, $support_types)) {
            $parameters = [
                'post_type' => $post_type,
                'post_status' => 'publish',
                'numberposts' => -1,
            ];

            $items = get_posts($parameters);

            if (!empty($items)) {
                foreach ($items as $i) {
                    $keys = array_keys(get_object_vars($i));
                    $trans = pll_get_post_translations($i->ID);
                    if (isset($trans[$slang])) {
                        if ($trans[$slang] == $i->ID) {
                            if ('' != $i->post_title) {
                                $ids[$i->ID] = $i->post_title;
                            }
                        }
                    }
                }
            }
        }

        return $ids;
    }
}
