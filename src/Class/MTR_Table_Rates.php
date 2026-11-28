<?php

namespace MTR\Class;

if (!class_exists('\WP_List_Table')) {
    require_once ABSPATH.'wp-admin/includes/class-wp-list-table.php';
}

use WP_List_Table;

/**
 * Class MRT_Table_Rates.
 *
 * @since 1.0.0
 * Doc: https://developer.wordpress.org/reference/classes/wp_list_table/
 */
class MTR_Table_Rates extends \WP_List_Table
{
    private $mt;
    private $mr;
    public $date;
    public $id;
    public $update;
    private $base_currency;
    private $used_currencies;

    public function __construct($base_currency, $used_currencies, $update = 1)
    {
        global $status, $page, $wpdb;
        $this->mt = new MTR_Mtrans();
        $this->mr = new MTR_Mrate();
        $this->base_currency = $base_currency;
        $this->used_currencies = $used_currencies;
        $this->date = '';
        $this->id = 0;
        $this->update = $update;
        parent::__construct([
            'singular' => 'Rate', // Singular name of the listed records
            'plural' => 'Rates', // Plural name of the listed records
            'ajax' => false,        // Does this table support ajax?
        ]);
    }

    public function prepare_items()
    {
        $columns = $this->get_columns();
        $hidden = $this->get_hidden_columns();
        $sortable = $this->get_sortable_columns();
        $s = isset($_REQUEST['s']) ? sanitize_text_field($_REQUEST['s']) : '';

        $data = $this->table_data($s);
        usort($data, [&$this, 'sort_data']);

        $perPage = 250;
        $currentPage = $this->get_pagenum();
        $totalItems = count($data);

        $this->set_pagination_args([
            'total_items' => $totalItems,
            'per_page' => $perPage,
        ]);

        $data = array_slice($data, ($currentPage - 1) * $perPage, $perPage);

        $this->_column_headers = [$columns, $hidden, $sortable];
        $this->items = $data;
    }

    /**
     * Get the table data.
     *
     * @return array
     */
    private function table_data($s = '')
    {
        $data = [];

        $data[] = [
            'currency_code' => 'eur',
            'rate' => '123',
        ];

        $data[] = [
            'currency_code' => 'thb',
            'rate' => '234',
        ];
        $_data = $this->mr->table_rates($this->base_currency, $this->used_currencies, $this->update);
        $data = $_data[0];
        $this->date = $_data[1];
        $this->id = $_data[2];

        return $data;
    }

    /**
     * Override the parent columns method. Defines the columns to use in your listing table.
     *
     * @return array
     */
    public function get_columns()
    {
        $columns = [
            'currency_code' => 'Code',
            'rate' => 'Rate',
        ];

        return $columns;
    }

    /**
     * Define which columns are hidden.
     *
     * @return array
     */
    public function get_hidden_columns()
    {
        return [];
    }

    /**
     * Define the sortable columns.
     *
     * @return array
     */
    public function get_sortable_columns()
    {
        return ['currency_code' => ['currency_code', false], 'rate' => ['rate', false]];
    }

    /**
     * Define what data to show on each column of the table.
     *
     * @param array  $item        Data
     * @param string $column_name - Current column name
     */
    public function column_default($item, $column_name)
    {
        switch ($column_name) {
            case 'currency_code':
                return $item['currency_code'];
            case 'rate':
                return '<input type="text" name="'.$item['currency_code'].'"  value ="'.$item['rate'].'" style="width:100px"  />';

            default:
                return print_r($item, true);
        }
    }

    private function sort_data($a, $b)
    {
        // Set defaults
        $orderby = 'currency_code';
        $order = 'asc';

        // If orderby is set, use this as the sort column
        if (!empty($_GET['orderby'])) {
            $orderby = $_GET['orderby'];
        }

        // If order is set use this as the order
        if (!empty($_GET['order'])) {
            $order = $_GET['order'];
        }

        $result = strcmp($a[$orderby], $b[$orderby]);

        if ('asc' === $order) {
            return $result;
        }

        return -$result;
    }
}
