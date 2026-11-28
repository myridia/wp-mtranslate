<?php

namespace MTR\Class;

if (!class_exists('\WP_List_Table')) {
    require_once ABSPATH.'wp-admin/includes/class-wp-list-table.php';
}

use WP_List_Table;

/**
 * Class MRT_TABLE.
 *
 * @since 1.0.0
 * Doc: https://developer.wordpress.org/reference/classes/wp_list_table/
 */
class MTR_Table extends \WP_List_Table
{
    private $mt;

    public function __construct()
    {
        global $status, $page, $wpdb;
        $this->mt = new MTR_Mtrans();
        parent::__construct([
            'singular' => 'translation', // Singular name of the listed records
            'plural' => 'translations', // Plural name of the listed records
            'ajax' => false,        // Does this table support ajax?
        ]);

        //        add_filter('bulk_actions-edit-post', [$this, 'get_bulk_actions']);
    }

    public function get_bulk_actions()
    {
        $actions = [
            'delete' => 'Delete',
        ];

        return $actions;
    }

    public function process_bulk_action()
    {
        $ids = isset($_POST['id']) ? array_map('absint', $_POST['id']) : [];
        foreach ($ids as $k => $v) {
            // error_log(print_r($v, true));
            $this->mt->delete_by_id($v);
        }
        exit;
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
     * Override the parent columns method. Defines the columns to use in your listing table.
     *
     * @return array
     */
    public function get_columns()
    {
        $columns = [
            'delete' => 'Delete',
            'id' => 'ID',
            'scode' => 'Source Code',
            'source_text' => 'Source Text',
            'tcode' => 'Target Code',
            'target_text' => 'Target Text',
            'product_id' => 'Product ID',
            'edit' => 'Edit',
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
        return [
            'scode' => ['scode', false],
            'tcode' => ['tcode', false],
            'product_id' => ['product_id', false],
        ];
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
            'id' => 1,
            'scode' => 'sk',
            'source_text' => 'bla bla bla',
            'tcode' => 'de',
            'target_text' => 'blo blo blo',
            'product_id' => '13333',
        ];

        $data[] = [
            'id' => 2,
            'scode' => 'sk',
            'source_text' => 'meh meh meh.',
            'tcode' => 'de',
            'target_text' => 'mah mah mah',
            'product_id' => '1123',
        ];
        $data = $this->mt->get_all($s);

        return $data;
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
            case 'id':
            case 'scode':
            case 'tcode':
            case 'product_id':
                return $item[$column_name];
            case 'source_text':
            case 'target_text':
                $text = $item[$column_name];
                $truncated_text = substr($text, 0, 100); // Truncate to 100 characters

                // Add ellipsis if the string was truncated
                if (strlen($text) > 100) {
                    $truncated_text .= '...';
                }

                return esc_html($truncated_text);

            case 'edit':
                $edit_url = admin_url('admin.php?page=mtranslate&tab=translations_edit&id='.$item['id']);
                $edit_link = '<a href="'.esc_url($edit_url).'">Edit</a>';

                return $edit_link;

            case 'delete':
                $delete = sprintf('<input type="checkbox" name="id[]" value="%s" />', $item['id']);

                return $delete;

            default:
                return print_r($item, true);
        }
    }

    private function sort_data($a, $b)
    {
        // Set defaults
        $orderby = 'scode';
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
