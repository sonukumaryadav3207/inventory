<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inventory_model_new extends CI_Model
{

    // ============ CATEGORIES ============

    public function get_all_categories()
    {
        return $this->db->get('inventory_categories')->result();
    }

    public function get_active_categories()
    {
        return $this->db->where('is_active', 1)->get('inventory_categories')->result();
    }

    public function get_category_by_id($id)
    {
        return $this->db->where('id', $id)->get('inventory_categories')->row();
    }

    public function insert_category($data)
    {
        return $this->db->insert('inventory_categories', $data);
    }

    public function update_category($id, $data)
    {
        return $this->db->where('id', $id)->update('inventory_categories', $data);
    }



    public function count_categories()
    {
        return $this->db->count_all('inventory_categories');
    }

    // ============ ITEMS ============

    public function get_all_items()
    {
        $this->db->select('inventory_items.*, inventory_categories.category_name');
        $this->db->from('inventory_items');
        $this->db->join('inventory_categories', 'inventory_categories.id = inventory_items.category_id');
        $this->db->order_by('inventory_items.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_all_items_with_stock()
    {
        $this->db->select('inventory_items.*, inventory_categories.category_name, inventory_stock.quantity_in_hand');
        $this->db->from('inventory_items');
        $this->db->join('inventory_categories', 'inventory_categories.id = inventory_items.category_id');
        $this->db->join('inventory_stock', 'inventory_stock.item_id = inventory_items.id', 'left');
        $this->db->order_by('inventory_items.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_active_items()
    {
        return $this->db->where('is_active', 1)->get('inventory_items')->result();
    }

    public function get_item_by_id($id)
    {
        return $this->db->where('id', $id)->get('inventory_items')->row();
    }

    public function get_item_with_stock($id)
    {
        $this->db->select('inventory_items.*, inventory_stock.quantity_in_hand');
        $this->db->from('inventory_items');
        $this->db->join('inventory_stock', 'inventory_stock.item_id = inventory_items.id', 'left');
        $this->db->where('inventory_items.id', $id);
        return $this->db->get()->row();
    }

    public function insert_item($data)
    {
        $this->db->insert('inventory_items', $data);
        return $this->db->insert_id();
    }

    public function update_item($id, $data)
    {
        return $this->db->where('id', $id)->update('inventory_items', $data);
    }



    public function count_items()
    {
        return $this->db->count_all('inventory_items');
    }


    // ============ STOCK ============

    public function initialize_stock($item_id)
    {
        $data = array(
            'item_id' => $item_id,
            'quantity_in_hand' => 0
        );
        return $this->db->insert('inventory_stock', $data);
    }

    public function get_current_stock($item_id)
    {
        $row = $this->db->select('quantity_in_hand')
            ->where('item_id', $item_id)
            ->get('inventory_stock')
            ->row();
        return $row ? $row->quantity_in_hand : 0;
    }

    public function get_all_stock()
    {
        $this->db->select('inventory_stock.*, inventory_items.item_name, inventory_items.item_code, inventory_items.unit, inventory_items.minimum_stock, inventory_categories.category_name');
        $this->db->from('inventory_stock');
        $this->db->join('inventory_items', 'inventory_items.id = inventory_stock.item_id');
        $this->db->join('inventory_categories', 'inventory_categories.id = inventory_items.category_id');
        $this->db->order_by('inventory_stock.quantity_in_hand', 'ASC');
        return $this->db->get()->result();
    }

    public function update_stock_after_transaction($item_id, $transaction_type, $quantity)
    {
        $current_stock = $this->get_current_stock($item_id);

        if ($transaction_type == 'IN' || $transaction_type == 'ADJUSTMENT') {
            $new_stock = $current_stock + $quantity;
        } else { // OUT
            $new_stock = $current_stock - $quantity;
        }

        return $this->db->where('item_id', $item_id)
            ->update('inventory_stock', array('quantity_in_hand' => $new_stock));
    }

    // ============ TRANSACTIONS ============

    public function get_all_transactions()
    {
        $this->db->select('inventory_transactions.*, inventory_items.item_name, inventory_items.item_code');
        $this->db->from('inventory_transactions');
        $this->db->join('inventory_items', 'inventory_items.id = inventory_transactions.item_id');
        $this->db->order_by('inventory_transactions.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_recent_transactions($limit = 10)
    {
        $this->db->select('inventory_transactions.*, inventory_items.item_name');
        $this->db->from('inventory_transactions');
        $this->db->join('inventory_items', 'inventory_items.id = inventory_transactions.item_id');
        $this->db->order_by('inventory_transactions.id', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function insert_transaction($data)
    {
        return $this->db->insert('inventory_transactions', $data);
    }

    // ============ ISSUED ITEMS ============

    public function get_all_issued_items()
    {
        $this->db->select('inventory_issued_items.*, inventory_items.item_name, inventory_items.item_code');
        $this->db->from('inventory_issued_items');
        $this->db->join('inventory_items', 'inventory_items.id = inventory_issued_items.item_id');
        $this->db->order_by('inventory_issued_items.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_active_items_with_stock()
    {
        $this->db->select('inventory_items.*, inventory_stock.quantity_in_hand');
        $this->db->from('inventory_items');
        $this->db->join('inventory_stock', 'inventory_stock.item_id = inventory_items.id', 'left');
        $this->db->where('inventory_items.is_active', 1);
        $this->db->where('inventory_stock.quantity_in_hand >', 0);
        return $this->db->get()->result();
    }

    public function get_issued_item_by_id($id)
    {
        $this->db->select('inventory_issued_items.*, inventory_items.item_name, inventory_items.item_code, inventory_items.unit');
        $this->db->from('inventory_issued_items');
        $this->db->join('inventory_items', 'inventory_items.id = inventory_issued_items.item_id');
        $this->db->where('inventory_issued_items.id', $id);
        return $this->db->get()->row();
    }

    public function get_issued_item_details($id)
    {
        return $this->get_issued_item_by_id($id);
    }

    public function insert_issued_item($data)
    {
        $this->db->insert('inventory_issued_items', $data);
        return $this->db->insert_id();
    }

    public function update_issued_item($id, $data)
    {
        return $this->db->where('id', $id)->update('inventory_issued_items', $data);
    }

    // ============ RETURN MANAGEMENT ============

    public function insert_return_history($data)
    {
        return $this->db->insert('inventory_return_history', $data);
    }

    public function get_return_history($issued_item_id)
    {
        return $this->db->where('issued_item_id', $issued_item_id)
            ->order_by('id', 'DESC')
            ->get('inventory_return_history')
            ->result();
    }

    // ============ RECIPIENTS ============

    public function get_all_recipients()
    {
        return $this->db->order_by('id', 'DESC')->get('inventory_recipients')->result();
    }

    public function get_active_recipients()
    {
        return $this->db->where('is_active', 1)->get('inventory_recipients')->result();
    }

    public function insert_recipient($data)
    {
        return $this->db->insert('inventory_recipients', $data);
    }

    public function search_recipients($search, $type = null)
    {
        $this->db->like('recipient_name', $search);
        if ($type) {
            $this->db->where('recipient_type', $type);
        }
        $this->db->where('is_active', 1);
        $this->db->limit(10);
        return $this->db->get('inventory_recipients')->result();
    }

    public function get_currently_issued_items($limit = 10)
    {
        $this->db->select('inventory_issued_items.*, inventory_items.item_name, inventory_items.item_code, inventory_items.unit');
        $this->db->from('inventory_issued_items');
        $this->db->join('inventory_items', 'inventory_items.id = inventory_issued_items.item_id');
        $this->db->where_in('inventory_issued_items.issue_status', array('ISSUED', 'PARTIALLY_RETURNED'));
        $this->db->order_by('inventory_issued_items.issued_date', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    // Update existing method to include category info
    public function get_low_stock_items()
    {
        $this->db->select('inventory_items.*, inventory_stock.quantity_in_hand, inventory_categories.category_name');
        $this->db->from('inventory_items');
        $this->db->join('inventory_stock', 'inventory_stock.item_id = inventory_items.id');
        $this->db->join('inventory_categories', 'inventory_categories.id = inventory_items.category_id', 'left');
        $this->db->where('inventory_stock.quantity_in_hand <= inventory_items.minimum_stock');
        return $this->db->get()->result();
    }

    public function fetchAllData($select, $table, $where = array())
    {
        $this->db->select($select);
        $this->db->from($table);

        if (!empty($where)) {
            $this->db->where($where);
        }

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        }
        return false;
    }

    /**
     * Fetch single row data from table
     * @param string $select - columns to select
     * @param string $table - table name
     * @param array $where - where conditions
     * @return array|false
     */
    public function fetchSingleData($select, $table, $where = array())
    {
        $this->db->select($select);
        $this->db->from($table);

        if (!empty($where)) {
            $this->db->where($where);
        }

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        return false;
    }

    /**
     * Insert data into table
     * @param string $table - table name
     * @param array $data - data to insert
     * @return boolean
     */
    public function createData($table, $data)
    {
        $insert = $this->db->insert($table, $data);
        return $insert ? true : false;
    }

    /**
     * Insert data and return insert ID
     * @param string $table - table name
     * @param array $data - data to insert
     * @return int|false
     */
    public function createDataReturnID($table, $data)
    {
        $insert = $this->db->insert($table, $data);
        if ($insert) {
            return $this->db->insert_id();
        }
        return false;
    }

    /**
     * Update data in table
     * @param string $table - table name
     * @param array $data - data to update
     * @param array $where - where conditions
     * @return boolean
     */
    public function update($table, $data, $where = array())
    {
        if (!empty($where)) {
            $this->db->where($where);
        }

        $update = $this->db->update($table, $data);
        return $update ? true : false;
    }

    /**
     * Delete data from table
     * @param string $table - table name
     * @param array $where - where conditions
     * @return boolean
     */
    public function delete($table, $where = array())
    {
        if (!empty($where)) {
            $this->db->where($where);
        }

        $delete = $this->db->delete($table);
        return $delete ? true : false;
    }

    /**
     * Check if data exists in table
     * @param string $select - columns to select
     * @param string $table - table name
     * @param array $where - where conditions
     * @return boolean
     */
    public function checkData($select, $table, $where = array())
    {
        $this->db->select($select);
        $this->db->from($table);

        if (!empty($where)) {
            $this->db->where($where);
        }

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return true;
        }
        return false;
    }

    /**
     * Get single data as object
     * @param string $select - columns to select
     * @param string $table - table name
     * @param array $where - where conditions
     * @return object|false
     */
    public function getSingleDataAsObject($select, $table, $where = array())
    {
        $this->db->select($select);
        $this->db->from($table);

        if (!empty($where)) {
            $this->db->where($where);
        }

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row();
        }
        return false;
    }

    /**
     * Custom query execution
     * @param string $sql - SQL query
     * @return array|false
     */
    public function customQuery($sql)
    {
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            return $query->result();
        }
        return false;
    }

    /**
     * Get last insert ID
     * @return int
     */
    public function getLastInsertId()
    {
        return $this->db->insert_id();
    }

    /**
     * Count records
     * @param string $table - table name
     * @param array $where - where conditions
     * @return int
     */
    public function countRecords($table, $where = array())
    {
        $this->db->from($table);

        if (!empty($where)) {
            $this->db->where($where);
        }

        return $this->db->count_all_results();
    }

    // ============ CATEGORIES - UPDATED DELETE ============

    /**
     * Delete category with foreign key check
     * @param int $id - category ID
     * @return array - status and message
     */


    // ============ ITEMS - UPDATED DELETE ============

    /**
     * Delete item with foreign key check
     * @param int $id - item ID
     * @return array - status and message
     */

    // ============ CATEGORIES - UPDATED DELETE ============

    /**
     * Delete category with foreign key check
     * @param int $id - category ID
     * @return array - status and message
     */
    public function delete_category($id)
    {
        // Check if category has items
        $this->db->where('category_id', $id);
        $items_count = $this->db->count_all_results('inventory_items');

        if ($items_count > 0) {
            return array(
                'status' => false,
                'message' => "Cannot delete category! It has {$items_count} item(s) associated with it."
            );
        }

        // Safe to delete
        $deleted = $this->db->where('id', $id)->delete('inventory_categories');

        if ($deleted) {
            return array(
                'status' => true,
                'message' => 'Category deleted successfully!'
            );
        } else {
            return array(
                'status' => false,
                'message' => 'Failed to delete category!'
            );
        }
    }

// ============ ITEMS - UPDATED DELETE ============

    /**
     * Delete item with foreign key check
     * @param int $id - item ID
     * @return array - status and message
     */
    public function delete_item($id)
    {
        // Check if item has transactions
        $this->db->where('item_id', $id);
        $transaction_count = $this->db->count_all_results('inventory_transactions');

        // Check if item is issued
        $this->db->where('item_id', $id);
        $this->db->where_in('issue_status', array('ISSUED', 'PARTIALLY_RETURNED'));
        $issued_count = $this->db->count_all_results('inventory_issued_items');

        if ($transaction_count > 0) {
            return array(
                'status' => false,
                'message' => "Cannot delete item! It has {$transaction_count} transaction(s) recorded."
            );
        }

        if ($issued_count > 0) {
            return array(
                'status' => false,
                'message' => "Cannot delete item! It is currently issued to {$issued_count} recipient(s)."
            );
        }

        // Delete related stock record first
        $this->db->where('item_id', $id)->delete('inventory_stock');

        // Then delete the item
        $deleted = $this->db->where('id', $id)->delete('inventory_items');

        if ($deleted) {
            return array(
                'status' => true,
                'message' => 'Item deleted successfully!'
            );
        } else {
            return array(
                'status' => false,
                'message' => 'Failed to delete item!'
            );
        }
    }

    // Model - Soft Delete Category
    public function soft_delete_category($id)
    {
        $data = array(
            'is_active' => 0,
            'deleted_at' => date('Y-m-d H:i:s')
        );

        return $this->db->where('id', $id)->update('inventory_categories', $data);
    }

    // Model - Soft Delete Item
    public function soft_delete_item($id)
    {
        $data = array(
            'is_active' => 0,
            'deleted_at' => date('Y-m-d H:i:s')
        );

        return $this->db->where('id', $id)->update('inventory_items', $data);
    }

    // Controller - Use Soft Delete
  
}
