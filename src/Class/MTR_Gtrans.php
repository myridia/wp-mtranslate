<?php

namespace MTR\Class;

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
class MTR_Gtrans
{
    private $option_name = 'wpmtr_settings';
    private $uri = 'https://translation.googleapis.com/language/translate/v2';
    private $key = 'AIzaSyDscqvl03UBXMFlj_k6sOXcc3uVbiDvYeE';
    private $url = '';

    public function __construct()
    {
        $this->url = $this->uri.'?key='.$this->key;
    }

    public function translate($scode = '', $tcode = '', $source_text = '', $type = 'text')
    {
        $translated_text = '';
        if ('' != $source_text && '' != $scode && '' != $tcode) {
            $body = [
                'q' => $source_text,
                'source' => $scode,
                'target' => $tcode,
                'format' => $type,
            ];
            $resp = wp_remote_post($this->url, [
                'body' => json_encode($body),
                'headers' => ['Content-Type' => 'application/json'],
            ]);
            if (is_wp_error($resp)) {
                return false;
            }
            $b = wp_remote_retrieve_body($resp);
            $data = \json_decode($b, true);
            \WP_CLI::log(print_r($data));
            $translated_text = $data['data']['translations'][0]['translatedText'] ?? '';

            return $translated_text;
        } else {
            return '';
        }
    }
}
