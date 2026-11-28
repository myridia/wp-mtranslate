<?php

namespace MTR\Class;

/**
 * Class Poly.
 *
 * @since 1.0.0
 */
class MTR_Mrate
{
    private $uri = 'https://mrate.myridia.com';
    private $table = 'wpmtr_rate';

    public function __construct()
    {
    }

    public function rate($source_currency, $target_currency, $source_value, $update = 1)
    {
        $rates = $this->rates($source_currency, $update);
        // error_log(count($rates));
        if (0 == count($rates) && 1 == $update) {
            $rates = $this->update_rates($source_currency);
        }

        if (count($rates)) {
            $target_value = $rates[$target_currency] * $source_value;
        } else {
            $target_value = $source_value;
        }

        return $target_value;

        return 1;
    }

    public function upsert_db($base_currency, $id)
    {
        global $wpdb;
        $tb = $wpdb->prefix.$this->table;
        $data = $this->get_mrates($base_currency);
        $data['base'] = $base_currency;

        $wpdb->delete($tb,
            [
                'id' => $id,
            ]);

        $this->save($data);

        return $data;
    }

    public function update_db($id, $to_update = [])
    {
        global $wpdb;
        $tb = $wpdb->prefix.$this->table;
        foreach ($to_update as $k => $i) {
            $wpdb->update($tb,
                [
                    $k => $i,
                ],
                [
                    'id' => $id,
                ]);
        }

        return 1;
    }

    public function table_rates($base_currency = 'eur', $used_currencies = [], $update = 1)
    {
        $data = [];
        $rates = $this->rates($base_currency, $update);
        $date = $rates['date'];
        $id = $rates['id'];
        foreach ($rates as $k => $v) {
            if (in_array($k, $used_currencies)) {
                $c = ['currency_code' => $k, 'rate' => $v];
                $data[] = $c;
            }
        }

        return [$data, $date, $id];
    }

    public function rates($source_currency = 'eur', $update = 1)
    {
        global $wpdb;
        $tb = $wpdb->prefix.$this->table;
        $sql = 'SELECT * FROM '.$tb.' WHERE base = %s ORDER BY date desc LIMIT 1 ';
        $query = $wpdb->prepare($sql, $source_currency);
        $data = $wpdb->get_results($query);
        $rates = [];
        if (count($data)) {
            $rates = (array) $data[0];
            if (1 == $update) {
                if ($this->passed_time($rates)) {
                    $rates = $this->update_rates($source_currency);
                }
            }
        } else {
            if (1 == $update) {
                $rates = $this->update_rates($source_currency);
            }
        }

        return (array) $rates;
    }

    public function get_mrates($currency = 'eur')
    {
        $body = false;
        $url = $this->uri.'/'.$currency;
        $r = wp_remote_get($url);
        $b = wp_remote_retrieve_body($r);
        $body = \json_decode($b);

        return (array) $body;
    }

    public function passed_time($data)
    {
        $passed = false;

        $timezone = new \DateTimeZone('Europe/Berlin');
        $date_until = new \DateTime('now', $timezone);
        $seconds_until = $date_until->getTimestamp();
        $date_from = \DateTime::createFromFormat('YmdH', $data['date']);

        if (6 != $date_until->format('N') && 7 != $date_until->format('N')) {
            $seconds_from = $date_from->getTimestamp();
            $seconds_until = $date_until->getTimestamp();
            $diff_hours = round(($seconds_until - $seconds_from) / 60 / 60);
            if ($diff_hours > 24) {
                $passed = true;
            }
        }

        return $passed;
    }

    public function update_rates($currency = 'eur')
    {
        global $wpdb;
        $data = $this->get_mrates($currency);
        $data['base'] = $currency;
        $this->save($data);

        return $data;
    }

    public function save($body)
    {
        global $wpdb;
        $tb = $wpdb->prefix.$this->table;
        $data = [
            'date' => $body['date'], // Use the sanitized date
            'base' => $body['base'], // Use the sanitized date
            'jpy' => $body['jpy'],   // Use the sanitized JPY value
            'czk' => $body['czk'],   // Use the sanitized CZK value
            'dkk' => $body['dkk'],
            'gbp' => $body['gbp'],
            'huf' => $body['huf'],
            'pln' => $body['pln'],
            'ron' => $body['ron'],
            'sek' => $body['sek'],
            'chf' => $body['chf'],
            'isk' => $body['isk'],
            'nok' => $body['nok'],
            'aud' => $body['aud'],
            'brl' => $body['brl'],
            'cad' => $body['cad'],
            'cny' => $body['cny'],
            'hkd' => $body['hkd'],
            'idr' => $body['idr'],
            'ils' => $body['ils'],
            'inr' => $body['inr'],
            'krw' => $body['krw'],
            'mxn' => $body['mxn'],
            'myr' => $body['myr'],
            'nzd' => $body['nzd'],
            'php' => $body['php'],
            'sgd' => $body['sgd'],
            'thb' => $body['thb'],
            'zar' => $body['zar'],
            'rub' => $body['rub'],
            'usd' => $body['usd'],
            'eur' => $body['eur'],
        ];

        $format = [
            '%s', // date (string)
            '%s', // base (string)
            '%f', // jpy (float)
            '%f', // czk (float)
            '%f', // dkk (float)
            '%f', // gbp (float)
            '%f', // huf (float)
            '%f', // pln (float)
            '%f', // ron (float)
            '%f', // sek (float)
            '%f', // chf (float)
            '%f', // isk (float)
            '%f', // nok (float)
            '%f', // aud (float)
            '%f', // brl (float)
            '%f', // cad (float)
            '%f', // cny (float)
            '%f', // hkd (float)
            '%f', // idr (float)
            '%f', // ils (float)
            '%f', // inr (float)
            '%f', // krw (float)
            '%f', // mxn (float)
            '%f', // myr (float)
            '%f', // nzd (float)
            '%f', // php (float)
            '%f', // sgd (float)
            '%f', // thb (float)
            '%f', // zar (float)
            '%f', // rub (float)
            '%f', // usd (float)
            '%f', // eur (float)
        ];

        $result = $wpdb->insert(
            $tb, // Table name
            $data, // Data to insert
            $format // Data types
        );
    }

    public function url($scode, $tcode, $stext)
    {
        $url = $this->uri.'/?s='.$scode.'&t='.$tcode.'&v='.$stext;

        return $url;
    }
}
