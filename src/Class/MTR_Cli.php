<?php

namespace MTR\Class;

/**
 * Class Frontend.
 *
 * Handle all Request to to browser Frontend
 *
 * @since 1.0.0
 */
class MTR_Cli
{
    private $option_name = 'wpmtr_settings';
    private $gt;
    private $mt;
    private $py;
    private $mr;

    public function __construct()
    {
        $this->gt = new MTR_Gtrans();
        $this->mt = new MTR_Mtrans();
        $this->py = new MTR_Poly();
        $this->mr = new MTR_Mrate();
        if (defined('WP_CLI') && WP_CLI) {
            \WP_CLI::add_command('mtranslate help', [$this, 'help']);
            \WP_CLI::add_command('mtranslate update_posts', [$this, 'update_posts']);
            \WP_CLI::add_command('mtranslate update_post', [$this, 'update_post']);
            \WP_CLI::add_command('mtranslate make_posts', [$this, 'make_posts']);
            \WP_CLI::add_command('mtranslate make_menu', [$this, 'make_menu']);
            \WP_CLI::add_command('mtranslate pll_strings', [$this, 'pll_strings']);
            \WP_CLI::add_command('mtranslate gtrans', [$this, 'gtrans']); // test function
            \WP_CLI::add_command('mtranslate mtrans', [$this, 'mtrans']); // test function
            \WP_CLI::add_command('mtranslate mrates', [$this, 'mrates']); // get daily rates
            \WP_CLI::add_command('mtranslate update_mrates', [$this, 'update_mrates']); // update daily rates
            \WP_CLI::add_command('mtranslate mrate', [$this, 'mrate']); // get a rate
            \WP_CLI::add_command('mtranslate translate_products', [$this, 'translate_products']); // translate products
            // \WP_CLI::add_command('mtranslate list', [$this, 'list']);
            // \WP_CLI::add_command('mtranslate post', [$this, 'post']);
        }
    }

    /*
     wp mtranslate post2 579 ru --allow-root
    */
    public function help($args)
    {
        \WP_CLI::success('... fn help ');
        \WP_CLI::log('wp mtranslate update_post 576029 da --allow-root');
        \WP_CLI::log('wp mtranslate update_posts page --allow-root');
        \WP_CLI::log('wp mtranslate make_posts page --allow-root');
        \WP_CLI::log('wp mtranslate list post --allow-root');
        \WP_CLI::log('wp mtranslate make_menu top-menu sv de  --allow-root');
        \WP_CLI::log('wp mtranslate pll_strings --allow-root');
        \WP_CLI::log('wp mtranslate gtrans en ru hello --allow-root');
        \WP_CLI::log('wp mtranslate mtrans en ru hello --allow-root');
        \WP_CLI::log('wp mtranslate update_mrates --allow-root');
        \WP_CLI::log('wp mtranslate mrates --allow-root');
        \WP_CLI::log('wp mtranslate mrate sek eur 199.99 --allow-root');
        \WP_CLI::log('wp mtranslate translate_products de--allow-root');
    }

    public function translate_products($args)
    {
        \WP_CLI::log('...products - Cli');

        $tcode = '';
        if (1 === count($args)) {
            $tcode = $args[0];
        } else {
            return;
        }

        $scode = pll_default_language();
        $products = wc_get_products([
            'limit' => -1, // Get all products
            'status' => 'publish', // Only published products
            'return' => 'ids', // Return only IDs
        ]);

        foreach ($products as $k => $id) {
            // print_r($v);
            \WP_CLI::log('product: '.$id.' | '.$scode.' > '.$tcode);
            $product = wc_get_product($id);
            $source_text = $this->mt->get_rendered_product_description($id);
            $target_text = $this->mt->translate($scode, $tcode, $source_text, 'html', $id);
            // \WP_CLI::log($target_text);
            // break;
        }
    }

    public function pll_strings($args)
    {
        \WP_CLI::success('... pll_strings ');
        $this->py->translate_strings();
    }

    /*
      wp mtranslate update_posts page --allow-root
     */
    public function update_post($a)
    {
        \WP_CLI::success('...fn update post cli');
        $allowed_args = ['post', 'page'];
        $languages = pll_languages_list();
        $scode = pll_default_language();
        if (2 != count($a)) {
            \WP_CLI::error('...missing parameter, example: wp mtranslate posts page ');

            return;
        }
        $source_post_id = $a[0];
        $target_code = $a[1];

        $translations = pll_get_post_translations($source_post_id);
        unset($translations[$scode]);
        $post = get_post($source_post_id);
        if ('' != $post->post_title && '' != $post->post_content) {
            foreach ($translations as $tcode => $post_id) {
                if ($target_code == $tcode) {
                    \WP_CLI::success($scode.'>'.$tcode.' | '.$post->post_title.' | '.$source_post_id.' | '.$post_id);

                    $r = $this->mt->translate_post($post, $scode, $tcode, 1);

                    if (2 == count($r)) {
                        $arg = [
                            'ID' => $post_id,
                            'post_title' => $r[0],
                            'post_content' => $r[1],
                        ];
                        \WP_CLI::success('...update post id:'.$post_id.' lang:'.$tcode.' title:'.$r[0]);
                        $id = wp_update_post($arg);
                    }
                }
            }
        }
        // break;

        // \WP_CLI::log('...done');
    }

    /*
      wp mtranslate update_posts page --allow-root
     */
    public function update_posts($a)
    {
        \WP_CLI::success('...fn update_posts cli');
        $allowed_args = ['post', 'page'];
        $languages = pll_languages_list();
        $scode = pll_default_language();
        $missing = false;
        // $f = new MTR_Frontend();
        if (0 == count($a)) {
            \WP_CLI::error('...missing parameter, example: wp mtranslate posts page ');

            return;
        }
        $post_type = $a[0];
        $posts = $this->py->list_post($post_type);
        foreach ($posts as $k => $v) {
            $translations = pll_get_post_translations($k);
            unset($translations[$scode]);
            $post = get_post($k);
            if ('' != $post->post_title && '' != $post->post_content) {
                foreach ($translations as $tcode => $post_id) {
                    \WP_CLI::success($scode.'>'.$tcode.' | '.$post->post_title.' | '.$k);

                    $r = $this->mt->translate_post($post, $scode, $tcode);
                    if (2 == count($r)) {
                        $arg = [
                            'ID' => $post_id,
                            'post_title' => $r[0],
                            'post_content' => $r[1],
                        ];
                        \WP_CLI::success('...update post id:'.$post_id.' lang:'.$tcode.' title:'.$r[0]);
                        $id = wp_update_post($arg);
                    }
                }
            }
            // break;
        }
        \WP_CLI::log('...done');
    }

    /*
      wp mtranslate make_posts page --allow-root
     */
    public function make_posts($a)
    {
        \WP_CLI::success('...fn make_posts');
        if (1 != count($a)) {
            \WP_CLI::error('... missingparameter, example: wp mtranslate posts page ');

            return;
        }

        $support_args = ['post', 'page'];
        $post_type = $a[0];
        if (!in_array($post_type, $support_args)) {
            \WP_CLI::error('... parameter not supported ');

            return;
        }
        $languages = pll_languages_list();
        $scode = pll_default_language();
        $clist = array_values(pll_languages_list());

        if (($key = array_search($scode, $clist)) !== false) {
            unset($clist[$key]);
        }

        $posts = $this->py->list_post($post_type);
        foreach ($posts as $k => $v) {
            $translations = pll_get_post_translations($k);
            $trans = array_keys($translations);
            if (($key = array_search($scode, $trans)) !== false) {
                unset($trans[$key]);
            }

            $post = get_post($k);
            if ('' == $post->post_title || '' == $post->post_content) {
                continue;
            }

            foreach ($clist as $kk => $vv) {
                if (!in_array($vv, $trans)) {
                    // \WP_CLI::success('...translate: '.$post->post_title.' lang: '.$vv);

                    $r = $this->mt->translate_post($post, $scode, $vv);

                    $new_post = [
                        'post_type' => $post_type,
                        'post_title' => $r[0],
                        'post_content' => $r[1],
                        'post_status' => 'draft',
                    ];

                    $id = wp_insert_post($new_post);
                    \WP_CLI::success('...save new post: '.$id.' lang: '.$vv);

                    pll_set_post_language($id, $vv);
                    $translations[$vv] = $id;
                    pll_save_post_translations($translations);
                }
                // break;
            }
        }

        \WP_CLI::log('...done');
    }

    public function make_menu($args)
    {
        \WP_CLI::success('...make_menu fn');
        if (3 === count($args)) {
            $menu = $args[0];
            $scode = $args[1];
            $tcode = $args[2];
            $menu_exist = wp_get_nav_menu_object($menu);
            // \WP_CLI::log(print_r($args));
            if ($menu_exist) {
                $items = wp_get_nav_menu_items($menu);

                $c = count($items);
                $data = [];
                foreach ($items as $k => $v) {
                    $ttext = $this->mt->translate($scode, $tcode, $v->title);

                    \WP_CLI::log($c.'/'.$k.' id: '.$v->db_id.' title: '.$v->title.' > '.$ttext);
                    $object_id = $v->object_id;
                    if ('page' == $v->object) {
                        $t = pll_get_post_translations($v->object_id);
                        if (isset($t['ru'])) {
                            $object_id = $t['ru'];
                        }
                    }
                    $args = [
                        'menu-item-db-id' => $v->db_id,
                        'menu-item-object-id' => $object_id,
                        'menu-item-object' => $v->object,
                        'menu-item-parent-id' => $v->menu_item_parent,
                        'menu-item-position' => $v->menu_order,
                        'menu-item-type' => $v->type,
                        'menu-item-title' => $ttext,
                        'menu-item-url' => $v->url,
                        'menu-item-description' => $v->description,
                        'menu-item-attr-title' => $v->attr_title,
                        'menu-item-target' => $v->target,
                        'menu-item-classes' => implode(' ', $v->classes),
                        'menu-item-xfn' => $v->xfn,
                        'menu-item-status' => $v->post_status,
                    ];
                    $data[] = $args;
                }

                $parent_child = [];
                $new_name = $tcode.'_'.$menu;
                $new_menu_exist = wp_get_nav_menu_object($new_name);

                if ($new_menu_exist) {
                    $new_name = $tcode.'_'.$menu.'_'.rand(0, 100);
                }

                $new_menu_id = wp_create_nav_menu($new_name);
                foreach ($data as $k => $v) {
                    \WP_CLI::success($v['menu-item-parent-id'].' | '.$v['menu-item-db-id']);

                    $new_menu_item_id = wp_update_nav_menu_item($new_menu_id, 0, null);
                    $parent_child[$v['menu-item-db-id']] = $new_menu_item_id;
                    if (isset($parent_child[$v['menu-item-parent-id']])) {
                        $menu_item_parent_id = $parent_child[$v['menu-item-parent-id']];
                    } else {
                        $menu_item_parent_id = 0;
                    }
                    $v['menu-item-parent-id'] = $menu_item_parent_id;
                    wp_update_nav_menu_item($new_menu_id, $new_menu_item_id, $v);
                }
            }
        } else {
            \WP_CLI::error('...missing parameters, menu_slug, source_code, target_code');
        }
    }

    /*
     wp mtranslate post2 579 ru --allow-root
    */
    public function post($args)
    {
        \WP_CLI::success('... fn post ');
        $r = ['', ''];
        $post_title = '';
        $post_content = '';
        if (2 == count($args)) {
            $scode = pll_default_language();
            $post_id = $args[0];
            $tcode = $args[1];
            $post = get_post($post_id);
            $r = $this->mt->translate_post($post, $scode, $tcode);
        }

        return $r;
    }

    /*
     wp mtranslate list page --allow-root
    */
    public function list($args)
    {
        \WP_CLI::success('...mtranslate list');
        $support_args = ['post', 'page'];
        if (in_array($args[0], $support_args)) {
            $ids = $this->py->list_post($args[0]);
            foreach ($ids as $k => $v) {
                \WP_CLI::log($k.' | '.$v);
            }
        }
    }

    public function gtrans($args)
    {
        \WP_CLI::success('...start fn gtrans');
        if (3 == count($args)) {
            $scode = $args[0];
            $tcode = $args[1];
            $stext = $args[2];
            \WP_CLI::success('...to translate: '.$stext);
            $target_text = $this->gt->translate($scode, $tcode, $stext);
            \WP_CLI::success('...translated: '.$target_text);
        } else {
            \WP_CLI::error('...no argument');
        }
    }

    public function mtrans($args)
    {
        \WP_CLI::success('...start fn mtrans');
        if (3 == count($args)) {
            $scode = $args[0];
            $tcode = $args[1];
            $stext = $args[2];
            $p = htmlentities($stext);
            $type = 'text';
            if ($p != $stext_) {
                $type = 'html';
            }
            \WP_CLI::success('...to translate: '.$stext);
            $target_text = $this->mt->translate($scode, $tcode, $stext, $type);
            \WP_CLI::success('...translated: '.$target_text);
        } else {
            \WP_CLI::error('...no argument');
        }
    }

    public function mrates($args)
    {
        \WP_CLI::log('...mrates - Cli');
        $currency = 'eur';
        if (1 == count($args)) {
            $currency = $args[0];
        }
        $rates = $this->mr->rates($currency);
        print_r($rates);
    }

    public function update_mrates($args)
    {
        \WP_CLI::log('...update_mrates - cli fn');
        $currency = 'eur';
        if (1 == count($args)) {
            $currency = $args[0];
        }
        $rates = (array) $this->mr->update_rates($currency);
        \WP_CLI::success(' OK: '.$rates['date']);
    }

    public function mrate($args)
    {
        \WP_CLI::log('...mrate - cli ');
        $rate = '...missing parameters!';
        if (3 == count($args)) {
            $source_currency = $args[0];
            $target_currency = $args[1];
            $source_value = $args[2];
            $rate = $this->mr->rate($source_currency, $target_currency, $source_value);
            \WP_CLI::success($rate);
        } else {
            \WP_CLI::error($rate);
        }
    }
}
