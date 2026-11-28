<?php

namespace MTR\Class;

// use $_SERVER['DOCUMENT_ROOT']. "/wp-includes/html-api/class-wp-html-tag-processor.php";
// require_once $_SERVER['DOCUMENT_ROOT']. "/wp-includes/html-api/class-wp-html-tag-processor.php";
// $html = "<p>xxxxx<em>hello</em></p>";
// $tags = new WP_HTML_Tag_Processor( $html );

/**
 * Class MRT_Mtrans.
 *
 * Handle all Request to to browser Frontend
 *
 * @since 1.0.0
 */
class MTR_Mtrans
{
    private $option_name = 'wpmtr_settings';
    private $uri = 'https://mtranslate.myridia.com';
    private $uri_post = 'https://mtranslate.myridia.com';
    private $py;

    public function __construct()
    {
        $this->py = new MTR_Poly();
    }

    public function translate($scode, $tcode, $stext, $type = 'text', $product_id = 0)
    {
        $target_text = $this->get_translation($scode, $tcode, $stext);
        if ('' == $target_text) {
            if ('text' == $type) {
                $target_text = $this->mtranslate($scode, $tcode, $stext);
            } elseif ('html' == $type) {
                $target_text = $this->m_post_translate($scode, $tcode, $stext, 'html');
            }

            if ('' != $target_text) {
                $r = $this->save_translation($scode, $tcode, $stext, $target_text, $product_id);
            }
        }

        return $target_text;
    }

    public function url($scode, $tcode, $stext)
    {
        $url = $this->uri.'/?s='.$scode.'&t='.$tcode.'&v='.$stext;

        return $url;
    }

    public function translate_token($scode, $tcode, $tokens, $type = 'html')
    {
        // $content = '123456[vc_column]123[vc_column]12345[fuxxck]12345678[vc_test]123[xxxx]12';
        // $tokens = $this->tokenize($content);
        foreach ($tokens as $k => $v) {
            if (str_starts_with($v, '[') && str_ends_with($v, ']')) {
                continue;
            }
            if ('<p>' == $v) {
                continue;
            }
            $tokens[$k] = $this->translate($scode, $tcode, $v, $type);
        }

        return $tokens;
    }

    public function translate_post($post, $scode, $tcode, $retranslate = 1)
    {
        \WP_CLI::success('...translate_post: '.$post->post_title.' '.$scode.' > '.$tcode);
        $new_content = $this->get_translation($scode, $tcode, $post->post_content);
        \WP_CLI::log($post->content);
        // \WP_CLI::log($new_content);
        // \WP_CLI::log($scode);
        // \WP_CLI::log($tcode);
        if ('' == $new_content || 1 == $retranslate) {
            $tokens = $this->tokenize($post->post_content);
            // \WP_CLI::log(print_r($tokens));
            $new_tokens = $this->translate_token($scode, $tcode, $tokens);
            $new_content = implode('', $new_tokens);

            // \WP_CLI::log($new_content);
            $this->save_translation($scode, $tcode, $post->post_content, $new_content);
        // \WP_CLI::success('...new content saved | '.$scode.'>'.$tcode);
        } else {
            \WP_CLI::success('...already content translated | '.$scode.'>'.$tcode);
        }

        $new_title = $this->get_translation($scode, $tcode, $post->post_title);
        if ('' == $new_title) {
            $new_title = $this->translate($scode, $tcode, $post->post_title, 'html');
            $r = $this->save_translation($scode, $tcode, $post->post_title, $new_title);
        // \WP_CLI::success('...new title translated and saved |'.$scode.'>'.$tcode);
        } else {
            \WP_CLI::success('...already title translated | '.$scode.'>'.$tcode);
        }

        return [$new_title, $new_content];
    }

    public function m_post_translate($scode = '', $tcode = '', $source_text = '', $type = 'html')
    {
        $translated_text = '';
        if ('' != $source_text && '' != $scode && '' != $tcode) {
            $body = [
                'html' => $source_text,
                's' => $scode,
                't' => $tcode,
            ];

            $resp = wp_remote_post($this->uri_post, [
                'body' => json_encode($body),
                'headers' => ['Content-Type' => 'application/json'],
            ]);
            if (is_wp_error($resp)) {
                // error_log('aaaaaaaaaaaaaaaaaaaaaa');
                // error_log($source_text);
                // error_log('aaaaaaaaaaaaaaaaaaaaa');

                return false;
            }

            $b = wp_remote_retrieve_body($resp);
            $data = \json_decode($b, true);
            $translated_text = $data['target_value'] ?? '';

            return $translated_text;
        } else {
            return '';
        }
    }

    public function mtranslate($scode, $tcode, $stext)
    {
        $ttext = '';
        if ('' != $stext && '' != $scode && '' != $tcode) {
            $hash = bin2hex(sodium_crypto_generichash($stext, '', 16));
            $r = wp_remote_get($this->url($scode, $tcode, $stext));
            $b = wp_remote_retrieve_body($r);
            $body = \json_decode($b);
            $target_text = $body->target_value;
            if ('' != $target_text) {
                $ttext = $target_text;
            }
        }

        return $ttext;
    }

    public function mtranslate_missing($a, $b)
    {
        global $wpdb;
        $tb = $wpdb->prefix.'wpmtr_translate';
        $sql = 'SELECT id, tcode, scode, source_text FROM '.$tb." WHERE target_text = '' ";
        $r = $wpdb->get_results($sql);
        $count = count($r);
        foreach ($r as $k => $v) {
            // /$hash = bin2hex(sodium_crypto_generichash($v->source_ text, '', 16 ) );
            $r = wp_remote_get($this->url($v->scode, $v->tcode, $v->source_text));
            $b = wp_remote_retrieve_body($r);
            $body = \json_decode($b);
            $target_text = $body->target_value;
            if ('' != $target_text) {
                $s = $this->save_translation($v->tcode, $v->scode, $v->source_text, $target_text);
            } else {
                $s = $mt->save_translation($v->tcode, $v->scode, $v->source_text, $v->source_text);
            }

            // exit;
        }
    }

    public function get_translation($scode, $tcode, $source_text)
    {
        $translation = '';
        global $wpdb;
        $hash = bin2hex(sodium_crypto_generichash($source_text, '', 16));
        // \WP_CLI::log($hash);
        $tb = $wpdb->prefix.'wpmtr_translate';
        $sql = 'SELECT target_text FROM '.$tb." WHERE hash = '".$hash."' AND tcode = '".$tcode."'  AND scode = '".$scode."'  LIMIT 1";

        $r = $wpdb->get_results($sql);

        if ($r) {
            if ('' != $r[0]->target_text) {
                $translation = $r[0]->target_text;
            }
        }

        return $translation;
    }

    public function save_translation($scode, $tcode, $source_text, $target_text, $product_id = 0)
    {
        $ret = 'none';
        global $wpdb;
        if (strlen(trim($source_text)) > 1 && strlen(trim($target_text)) > 1) {
            $hash = bin2hex(sodium_crypto_generichash($source_text, '', 16));
            $tb = $wpdb->prefix.'wpmtr_translate';
            $sql = 'SELECT ID FROM '.$tb." WHERE hash = '".$hash."' AND tcode = '".$tcode."' AND scode = '".$scode."'";
            $exist = $wpdb->get_var($sql);

            if (null == $exist || '' == $exist) {
                // error_log('xxxxxxxxxxx');
                // error_log($sql);
                // error_log('save: '.$target_text);
                // error_log('xxxxxxxxxxx');

                $wpdb->insert($tb,
                    [
                        'hash' => $hash,
                        'tcode' => $tcode,
                        'scode' => $scode,
                        'source_text' => $source_text,
                        'target_text' => $target_text,
                        'product_id' => $product_id,
                    ]);

                $ret = 'insert';
            } else {
                $wpdb->update($tb,
                    [
                        'target_text' => $target_text,
                    ],
                    [
                        'hash' => $hash,
                        'tcode' => $tcode,
                        'scode' => $scode,
                        'product_id' => $product_id,
                    ]);

                $ret = 'update';
            }
        }

        return $ret;
    }

    public function update_translation($id, $target_text)
    {
        $ret = 'none';
        global $wpdb;
        $hash = bin2hex(sodium_crypto_generichash($source_text, '', 16));
        $tb = $wpdb->prefix.'wpmtr_translate';
        $wpdb->update($tb,
            [
                'target_text' => $target_text,
            ],
            [
                'id' => $id,
            ]);

        $ret = 'update';

        return $ret;
    }

    public function tokenize($c)
    {
        $len = strlen($c);
        $tokens = [];
        $shorts = [];

        $s = 0;
        $e = 0;
        for ($i = 0; $i < $len; ++$i) {
            $char = $c[$i];
            if ('[' == $char) {
                $s = $i;
                $e = 0;
            }

            if (']' == $char) {
                $e = $i;
                // \WP_CLI::log($sub = substr($c, $s, $e - $s + 1));
                $shorts[$s] = $e - $s + 1;
            }
        }

        $l = 0;
        $s = 0;
        for ($i = 0; $i < $len; ++$i) {
            if (isset($shorts[$i])) {
                if ($l) {
                    // \WP_CLI::log('start: '.$s.' len: '.$l);
                    $token_text = substr($c, $s, $l);
                    $tokens[] = $token_text;
                    // \WP_CLI::log($token_text);
                    $l = 0;
                }

                $token_code = substr($c, $i, $shorts[$i]);
                $tokens[] = $token_code;

                $i += $shorts[$i] - 1;
                $s = $i + 1;
            } else {
                ++$l;

                // \WP_CLI::log($c[$s]);
                // \WP_CLI::log($i);
            }
            if ($l > 0) {
                if ($s + $l == $len) {
                    // \WP_CLI::log('start: '.$s.' len: '.$l);
                    $token_text = substr($c, $s, $l);
                    $tokens[] = $token_text;
                    // \WP_CLI::log($token_text);
                }
            }
        }

        return $tokens;
    }

    public function mtranslate_empty()
    {
        // error_log('...mtranslate');
        if ($this->scode && $this->tcode) {
            global $wpdb;

            $tb = $wpdb->prefix.'wpmtr_translate';
            $sql = 'SELECT id, tcode, scode, source_text FROM '.$tb." WHERE target_text = '' ";
            $r = $wpdb->get_results($sql);
            $count = count($r);
            foreach ($r as $k => $v) {
                $hash = bin2hex(sodium_crypto_generichash($v->source_text, '', 16));
                $r = wp_remote_get($this->url($v->scode, $v->tcode, $v->source_text));
                $b = wp_remote_retrieve_body($r);
                $body = json_decode($b);
                $target_text = $body->target_value;
                if ('' != $target_text) {
                    $s = $this->save_translation($v->tcode, $v->scode, $v->source_text, $target_text);
                // error_log($count.'/'.$k.' translated: '.$target_text);
                } else {
                    $s = $this->save_translation($v->tcode, $v->scode, $v->source_text, $v->source_text);
                }
                // break;
            }
        }
    }

    public function get_all($s = '')
    {
        global $wpdb;

        $tb = $wpdb->prefix.'wpmtr_translate';
        $sql = 'SELECT id, hash, scode, tcode, source_text, target_text, product_id FROM '.$tb." WHERE source_text LIKE '%".$s."%' OR target_text LIKE '%".$s."%' OR product_id LIKE '%".$s."%' ORDER BY id ";

        // error_log($sql);
        $r = $wpdb->get_results($sql);
        $count = count($r);
        $data = [];
        foreach ($r as $k => $v) {
            $a = [
                'id' => $v->id,
                'scode' => $v->scode,
                'source_text' => esc_html($v->source_text),
                'tcode' => $v->tcode,
                'target_text' => esc_html($v->target_text),
                'product_id' => $v->product_id,
            ];
            $data[] = $a;
        }

        return $data;
    }

    public function get_all_products_ids($s = '')
    {
        global $wpdb;
        $tb = $wpdb->prefix.'wpmtr_translate';
        $sql = 'SELECT distinct product_id FROM '.$tb.' ORDER BY product_id ';
        $r = $wpdb->get_results($sql);
        $data = [];
        foreach ($r as $k => $v) {
            $data[] = $v->product_id;
        }

        return $data;
    }

    public function get_by_id($id)
    {
        // error_log('...get_all');
        global $wpdb;

        $tb = $wpdb->prefix.'wpmtr_translate';
        $sql = 'SELECT id, hash, scode, tcode, source_text, target_text, product_id FROM '.$tb." WHERE id =  '".$id."' LIMIT 1";

        // error_log($sql);
        $r = $wpdb->get_results($sql);
        $count = count($r);
        $data = [];
        foreach ($r as $k => $v) {
            $data = [
                'id' => $v->id,
                'scode' => $v->scode,
                'source_text' => esc_html($v->source_text),
                'tcode' => $v->tcode,
                'target_text' => esc_html($v->target_text),
                'product_id' => $v->product_id,
            ];
        }

        return $data;
    }

    public function save_target_text($id, $target_text)
    {
        // error_log('...get_all');
        global $wpdb;

        $tb = $wpdb->prefix.'wpmtr_translate';
        $wpdb->update($tb,
            [
                'target_text' => $target_text,
            ],
            [
                'id' => $id,
            ]);

        return $data;
    }

    public function re_translate_id($id)
    {
        global $wpdb;
        $product = wc_get_product($id);
        $data = $this->get_by_id($id);
        $target_text = $this->m_post_translate($data['scode'], $data['tcode'], html_entity_decode($data['source_text']), 'html');
        $this->update_translation($id, $target_text);
    }

    public function get_rendered_product_description($product_id)
    {
        if (!is_numeric($product_id) || $product_id <= 0) {
            return '';
        }
        $product_post = get_post($product_id);
        if (!$product_post || 'product' !== $product_post->post_type) {
            return '';
        }

        global $post;
        $original_post = $post;
        $post = $product_post;
        setup_postdata($post);
        ob_start();
        the_content();
        $description = ob_get_clean();
        $post = $original_post;
        wp_reset_postdata();

        return $description;
    }

    public function delete_by_id($id)
    {
        $ret = 'none';
        global $wpdb;
        $tb = $wpdb->prefix.'wpmtr_translate';
        $ret = $wpdb->delete($tb,
            [
                'id' => $id,
            ],
        );

        return $ret;
    }
}
