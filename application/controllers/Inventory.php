<?php

class Inventory extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Inventory_model_new', 'Inventory_model');
        $this->load->library('form_validation');
        $this->load->library('session');

        // Check if user is logged in (adjust based on your authentication)

    }

    // Dashboard

    public function index()
    {
        $data['title'] = 'Inventory Dashboard';
        $data['total_items'] = $this->Inventory_model->count_items();
        $data['total_categories'] = $this->Inventory_model->count_categories();
        $data['low_stock_items'] = $this->Inventory_model->get_low_stock_items();
        $data['recent_transactions'] = $this->Inventory_model->get_recent_transactions(10);

        // Get currently issued items (not returned)
        $data['currently_issued'] = $this->Inventory_model->get_currently_issued_items();
        $data['total_issued'] = count($data['currently_issued']);

        $this->render_template('inventory/dashboard', $data);
    }

    // ============ CATEGORIES ============
    public function categories()
    {
        $data['title'] = 'Manage Categories';
        $data['categories'] = $this->Inventory_model->get_all_categories();


        $this->render_template('inventory/categories', $data);
    }

    public function add_category()
    {
        $data['title'] = 'Add Category';

        if ($this->input->post()) {
            $this->form_validation->set_rules('category_name', 'Category Name', 'required|trim');
            $this->form_validation->set_rules('category_code', 'Category Code', 'required|trim|is_unique[inventory_categories.category_code]');

            if ($this->form_validation->run()) {
                $insert_data = array(
                    'category_name' => $this->input->post('category_name'),
                    'category_code' => strtoupper($this->input->post('category_code')),
                    'description' => $this->input->post('description'),
                    'is_active' => $this->input->post('is_active') ? 1 : 0
                );

                if ($this->Inventory_model->insert_category($insert_data)) {
                    $this->session->set_flashdata('success', 'Category added successfully!');
                    redirect('inventory/categories');
                } else {
                    $this->session->set_flashdata('error', 'Failed to add category!');
                }
            }
        }

        // $this->load->view('templates/header', $data);
        $this->render_template('inventory/add_category', $data);
        // $this->load->view('inventory/add_category');
    }

    public function get_category_by_id()
    {
        $id = $this->input->post('id');
        $data = $this->Inventory_model->get_category_by_id($id);
        echo json_encode($data);
    }


    public function edit_category()
    {
        $id = $this->input->post('id');

        $this->form_validation->set_rules('category_name', 'Category Name', 'required|trim');
        $this->form_validation->set_rules('category_code', 'Category Code', 'required|trim');

        if ($this->form_validation->run()) {
            $update_data = array(
                'category_name' => $this->input->post('category_name'),
                'category_code' => strtoupper($this->input->post('category_code')),
                'description' => $this->input->post('description'),
                'is_active' => $this->input->post('is_active') ? 1 : 0
            );

            if ($this->Inventory_model->update_category($id, $update_data)) {
                echo json_encode(['status' => 'success', 'message' => 'Category updated successfully!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to update category!']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => validation_errors()]);
        }
    }

    public function delete_category($id)
    {
        $result = $this->Inventory_model->delete_category($id);

        if ($result['status']) {
            $this->session->set_flashdata('success', $result['message']);
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }

        redirect('inventory/categories');
    }

    public function soft_delete_category($id)
    {
        if ($this->Inventory_model->soft_delete_category($id)) {
            $this->session->set_flashdata('success', 'Category deactivated successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to deactivate category!');
        }
        redirect('inventory/categories');
    }

    // ============ ITEMS ============

    public function items()
    {
        $data['title'] = 'Manage Items';
        $data['items'] = $this->Inventory_model->get_all_items_with_stock();

        // $this->load->view('templates/header', $data);
        $this->render_template('inventory/items', $data);
        // $this->load->view('inventory/items');
    }


    public function get_next_item_code()
    {
        $category_code = $this->input->post('category_code');

        if (!$category_code) {
            echo json_encode(['status' => 'error', 'message' => 'Category code required']);
            return;
        }

        // Get the last item code for this category
        $this->db->select('item_code');
        $this->db->from('inventory_items');
        $this->db->like('item_code', $category_code . '-', 'after');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            $last_code = $query->row()->item_code;

            // Extract number from last code (e.g., LAB-005 -> 5)
            $parts = explode('-', $last_code);
            if (count($parts) == 2) {
                $last_number = intval($parts[1]);
                $next_number = $last_number + 1;
            } else {
                $next_number = 1;
            }
        } else {
            // First item for this category
            $next_number = 1;
        }

        // Format: LAB-001, LAB-002, etc.
        $new_item_code = $category_code . '-' . str_pad($next_number, 3, '0', STR_PAD_LEFT);

        echo json_encode([
            'status' => 'success',
            'item_code' => $new_item_code
        ]);
    }


    public function add_item()
    {
        $data['title'] = 'Add Item';
        $data['categories'] = $this->Inventory_model->get_active_categories();

        if ($this->input->post()) {
            $this->form_validation->set_rules('item_name', 'Item Name', 'required|trim');
            $this->form_validation->set_rules('item_code', 'Item Code', 'required|trim|is_unique[inventory_items.item_code]');
            $this->form_validation->set_rules('category_id', 'Category', 'required');

            if ($this->form_validation->run()) {
                $insert_data = array(
                    'item_name' => $this->input->post('item_name'),
                    'item_code' => strtoupper($this->input->post('item_code')),
                    'category_id' => $this->input->post('category_id'),
                    'description' => $this->input->post('description'),
                    'unit' => $this->input->post('unit'),
                    'minimum_stock' => $this->input->post('minimum_stock'),
                    'reorder_level' => $this->input->post('reorder_level'),
                    'unit_price' => $this->input->post('unit_price'),
                    'is_active' => $this->input->post('is_active') ? 1 : 0
                );

                $item_id = $this->Inventory_model->insert_item($insert_data);

                if ($item_id) {
                    // Initialize stock
                    $this->Inventory_model->initialize_stock($item_id);
                    $this->session->set_flashdata('success', 'Item added successfully!');
                    redirect('inventory/items');
                } else {
                    $this->session->set_flashdata('error', 'Failed to add item!');
                }
            }
        }

        // $this->load->view('templates/header', $data);
        $this->render_template('inventory/add_item', $data);
        // $this->load->view('inventory/add_item');
    }

    public function edit_item($id)
    {
        $data['title'] = 'Edit Item';
        $data['item'] = $this->Inventory_model->get_item_by_id($id);
        $data['categories'] = $this->Inventory_model->get_active_categories();

        if (!$data['item']) {
            show_404();
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('item_name', 'Item Name', 'required|trim');
            $this->form_validation->set_rules('item_code', 'Item Code', 'required|trim');
            $this->form_validation->set_rules('category_id', 'Category', 'required');

            if ($this->form_validation->run()) {
                $update_data = array(
                    'item_name' => $this->input->post('item_name'),
                    'item_code' => strtoupper($this->input->post('item_code')),
                    'category_id' => $this->input->post('category_id'),
                    'description' => $this->input->post('description'),
                    'unit' => $this->input->post('unit'),
                    'minimum_stock' => $this->input->post('minimum_stock'),
                    'reorder_level' => $this->input->post('reorder_level'),
                    'unit_price' => $this->input->post('unit_price'),
                    'is_active' => $this->input->post('is_active') ? 1 : 0
                );

                if ($this->Inventory_model->update_item($id, $update_data)) {
                    $this->session->set_flashdata('success', 'Item updated successfully!');
                    redirect('inventory/items');
                } else {
                    $this->session->set_flashdata('error', 'Failed to update item!');
                }
            }
        }

        // $this->load->view('templates/header', $data);
        $this->render_template('inventory/edit_item', $data);
        // $this->load->view('templates/footer');
    }

    public function delete_item($id)
    {
        $result = $this->Inventory_model->delete_item($id);

        if ($result['status']) {
            $this->session->set_flashdata('success', $result['message']);
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }

        redirect('inventory/items');
    }


    public function checkItemCode()
    {
        $code = $this->input->post('item_code');
        $check = $this->Inventory_model->checkData('*', 'inventory_items', array('item_code' => $code));
        if ($check) {
            echo json_encode('Record already exist');
        } else {
            echo json_encode('true');
        }
    }

    public function checkItemCodeAtEdit()
    {
        $id = $this->input->post('id');
        $code = $this->input->post('item_code');
        $check = $this->Inventory_model->checkData('*', 'inventory_items', array('item_code' => $code, 'id !=' => $id));
        if ($check) {
            echo json_encode('Record already exist');
        } else {
            echo json_encode('true');
        }
    }


    // ============ TRANSACTIONS ============

    public function transactions()
    {
        $data['title'] = 'Transaction History';
        $data['transactions'] = $this->Inventory_model->get_all_transactions();

        // $this->load->view('templates/header', $data);
        $this->render_template('inventory/transactions', $data);
        // $this->load->view('inventory/transactions');
    }

    public function add_transaction()
    {
        $data['title'] = 'Add Transaction';
        $data['items'] = $this->Inventory_model->get_active_items();

        if ($this->input->post()) {
            $this->form_validation->set_rules('item_id', 'Item', 'required');
            $this->form_validation->set_rules('transaction_type', 'Transaction Type', 'required');
            $this->form_validation->set_rules('quantity', 'Quantity', 'required|numeric|greater_than[0]');
            $this->form_validation->set_rules('transaction_date', 'Transaction Date', 'required');

            if ($this->form_validation->run()) {
                $item_id = $this->input->post('item_id');
                $transaction_type = $this->input->post('transaction_type');
                $quantity = $this->input->post('quantity');
                $unit_price = $this->input->post('unit_price');

                // Check if OUT transaction has enough stock
                if ($transaction_type == 'OUT') {
                    $current_stock = $this->Inventory_model->get_current_stock($item_id);
                    if ($current_stock < $quantity) {
                        $this->session->set_flashdata('error', 'Insufficient stock! Available: ' . $current_stock);
                        redirect('inventory/add_transaction');
                        return;
                    }
                }

                $transaction_code = 'TXN' . date('Ymd') . rand(1000, 9999);

                $insert_data = array(
                    'transaction_code' => $transaction_code,
                    'item_id' => $item_id,
                    'transaction_type' => $transaction_type,
                    'quantity' => $quantity,
                    'unit_price' => $unit_price,
                    'total_amount' => $quantity * $unit_price,
                    'transaction_date' => $this->input->post('transaction_date'),
                    'reference_no' => $this->input->post('reference_no'),
                    'remarks' => $this->input->post('remarks'),
                    'created_by' => $this->session->userdata('user_id')
                );

                if ($this->Inventory_model->insert_transaction($insert_data)) {
                    // Update stock
                    $this->Inventory_model->update_stock_after_transaction($item_id, $transaction_type, $quantity);
                    $this->session->set_flashdata('success', 'Transaction added successfully!');
                    redirect('inventory/transactions');
                } else {
                    $this->session->set_flashdata('error', 'Failed to add transaction!');
                }
            }
        }

        // $this->load->view('templates/header', $data);
        $this->render_template('inventory/add_transaction', $data);
        // $this->load->view('inventory/add_transaction');
    }

    // ============ STOCK ============

    public function stock()
    {
        $data['title'] = 'Current Stock';
        $data['stock_items'] = $this->Inventory_model->get_all_stock();

        // $this->load->view('templates/header', $data);
        $this->render_template('inventory/stock', $data);
        // $this->load->view('inventory/stock');
    }

    // ============ ISSUE/ALLOCATION MANAGEMENT ============

    public function issued_items()
    {
        $data['title'] = 'Issued Items';
        $data['issued_items'] = $this->Inventory_model->get_all_issued_items();

        // $this->load->view('templates/header', $data);
        $this->render_template('inventory/issued_items', $data);
        // $this->load->view('inventory/issued_items');
    }

    public function issue_item()
    {
        $data['title'] = 'Issue Item';
        $data['items'] = $this->Inventory_model->get_active_items_with_stock();

        if ($this->input->post()) {
            $this->form_validation->set_rules('item_id', 'Item', 'required');
            $this->form_validation->set_rules('quantity', 'Quantity', 'required|numeric|greater_than[0]');
            $this->form_validation->set_rules('issued_to_type', 'Issue To Type', 'required');
            $this->form_validation->set_rules('issued_to_name', 'Name', 'required|trim');
            $this->form_validation->set_rules('issued_date', 'Issue Date', 'required');

            if ($this->form_validation->run()) {
                $item_id = $this->input->post('item_id');
                $quantity = $this->input->post('quantity');

                // Check if enough stock available
                $current_stock = $this->Inventory_model->get_current_stock($item_id);
                if ($current_stock < $quantity) {
                    $this->session->set_flashdata('error', 'Insufficient stock! Available: ' . $current_stock);
                    redirect('inventory/issue_item');
                    return;
                }

                $issue_code = 'ISS' . date('Ymd') . rand(1000, 9999);

                $insert_data = array(
                    'issue_code' => $issue_code,
                    'item_id' => $item_id,
                    'quantity' => $quantity,
                    'issued_to_type' => $this->input->post('issued_to_type'),
                    'issued_to_id' => $this->input->post('issued_to_id'),
                    'issued_to_name' => $this->input->post('issued_to_name'),
                    'issued_to_class' => $this->input->post('issued_to_class'),
                    'issued_to_department' => $this->input->post('issued_to_department'),
                    'issued_date' => $this->input->post('issued_date'),
                    'expected_return_date' => $this->input->post('expected_return_date'),
                    'purpose' => $this->input->post('purpose'),
                    'remarks' => $this->input->post('remarks'),
                    'issue_status' => 'ISSUED',
                    'issued_by' => $this->session->userdata('user_id')
                );

                $issued_id = $this->Inventory_model->insert_issued_item($insert_data);

                if ($issued_id) {
                    // Create OUT transaction
                    $item = $this->Inventory_model->get_item_by_id($item_id);
                    $transaction_data = array(
                        'transaction_code' => 'TXN' . date('Ymd') . rand(1000, 9999),
                        'item_id' => $item_id,
                        'transaction_type' => 'OUT',
                        'quantity' => $quantity,
                        'unit_price' => $item->unit_price,
                        'total_amount' => $quantity * $item->unit_price,
                        'transaction_date' => $this->input->post('issued_date'),
                        'reference_no' => $issue_code,
                        'remarks' => 'Issued to: ' . $this->input->post('issued_to_name'),
                        'created_by' => $this->session->userdata('user_id')
                    );

                    $this->Inventory_model->insert_transaction($transaction_data);

                    // Update stock
                    $this->Inventory_model->update_stock_after_transaction($item_id, 'OUT', $quantity);

                    $this->session->set_flashdata('success', 'Item issued successfully!');
                    redirect('inventory/issued_items');
                } else {
                    $this->session->set_flashdata('error', 'Failed to issue item!');
                }
            }
        }

        // $this->load->view('templates/header', $data);
        $this->render_template('inventory/issue_item', $data);
        // $this->load->view('inventory/issue_item');
    }

    public function return_item($id)
    {
        $data['title'] = 'Return Item';
        $data['issued_item'] = $this->Inventory_model->get_issued_item_by_id($id);

        if (!$data['issued_item']) {
            show_404();
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('return_quantity', 'Return Quantity', 'required|numeric|greater_than[0]');
            $this->form_validation->set_rules('return_condition', 'Return Condition', 'required');
            $this->form_validation->set_rules('return_date', 'Return Date', 'required');

            if ($this->form_validation->run()) {
                $return_quantity = $this->input->post('return_quantity');
                $issued_quantity = $data['issued_item']->quantity;
                $already_returned = $data['issued_item']->return_quantity;
                $pending_quantity = $issued_quantity - $already_returned;

                if ($return_quantity > $pending_quantity) {
                    $this->session->set_flashdata('error', 'Return quantity cannot exceed pending quantity: ' . $pending_quantity);
                    redirect('inventory/return_item/' . $id);
                    return;
                }

                // Insert return history
                $return_data = array(
                    'issued_item_id' => $id,
                    'return_quantity' => $return_quantity,
                    'return_date' => $this->input->post('return_date'),
                    'return_condition' => $this->input->post('return_condition'),
                    'remarks' => $this->input->post('remarks'),
                    'received_by' => $this->session->userdata('user_id')
                );

                $this->Inventory_model->insert_return_history($return_data);

                // Update issued item status
                $new_return_quantity = $already_returned + $return_quantity;
                $update_data = array(
                    'return_quantity' => $new_return_quantity,
                    'actual_return_date' => $this->input->post('return_date'),
                    'return_condition' => $this->input->post('return_condition')
                );

                if ($new_return_quantity >= $issued_quantity) {
                    $update_data['issue_status'] = 'RETURNED';
                } else {
                    $update_data['issue_status'] = 'PARTIALLY_RETURNED';
                }

                $this->Inventory_model->update_issued_item($id, $update_data);

                // Create IN transaction only for GOOD condition items
                if ($this->input->post('return_condition') == 'GOOD') {
                    $item = $this->Inventory_model->get_item_by_id($data['issued_item']->item_id);
                    $transaction_data = array(
                        'transaction_code' => 'TXN' . date('Ymd') . rand(1000, 9999),
                        'item_id' => $data['issued_item']->item_id,
                        'transaction_type' => 'IN',
                        'quantity' => $return_quantity,
                        'unit_price' => $item->unit_price,
                        'total_amount' => $return_quantity * $item->unit_price,
                        'transaction_date' => $this->input->post('return_date'),
                        'reference_no' => $data['issued_item']->issue_code,
                        'remarks' => 'Returned by: ' . $data['issued_item']->issued_to_name,
                        'created_by' => $this->session->userdata('user_id')
                    );

                    $this->Inventory_model->insert_transaction($transaction_data);
                    $this->Inventory_model->update_stock_after_transaction($data['issued_item']->item_id, 'IN', $return_quantity);
                }

                $this->session->set_flashdata('success', 'Item return recorded successfully!');
                redirect('inventory/issued_items');
            }
        }

        // $this->load->view('templates/header', $data);
        $this->render_template('inventory/return_item', $data);
        // $this->load->view('inventory/return_item');
    }

    public function view_issue_details($id)
    {
        $data['title'] = 'Issue Details';
        $data['issued_item'] = $this->Inventory_model->get_issued_item_details($id);
        $data['return_history'] = $this->Inventory_model->get_return_history($id);

        if (!$data['issued_item']) {
            show_404();
        }

        // $this->load->view('templates/header', $data);
        $this->render_template('inventory/view_issue_details', $data);
        // $this->load->view('inventory/view_issue_details');
    }

    // ============ RECIPIENTS MANAGEMENT ============

    public function recipients()
    {
        $data['title'] = 'Manage Recipients';
        $data['recipients'] = $this->Inventory_model->get_all_recipients();
        $this->render_template('inventory/recipients', $data);
    }

    public function add_recipient()
    {
        $data['title'] = 'Add Recipient';

        if ($this->input->post()) {
            $this->form_validation->set_rules('recipient_name', 'Name', 'required|trim');
            $this->form_validation->set_rules('recipient_type', 'Type', 'required');

            if ($this->form_validation->run()) {
                $insert_data = array(
                    'recipient_type' => $this->input->post('recipient_type'),
                    'recipient_name' => $this->input->post('recipient_name'),
                    'recipient_id_number' => $this->input->post('recipient_id_number'),
                    'class_section' => $this->input->post('class_section'),
                    'department' => $this->input->post('department'),
                    'contact_number' => $this->input->post('contact_number'),
                    'email' => $this->input->post('email'),
                    'is_active' => $this->input->post('is_active') ? 1 : 0
                );

                if ($this->Inventory_model->insert_recipient($insert_data)) {
                    $this->session->set_flashdata('success', 'Recipient added successfully!');
                    redirect('inventory/recipients');
                } else {
                    $this->session->set_flashdata('error', 'Failed to add recipient!');
                }
            }
        }


        $this->render_template('inventory/add_recipient', $data);
    }


    public function search_recipients()
    {
        $search = $this->input->get('q');
        $type = $this->input->get('type');
        $recipients = $this->Inventory_model->search_recipients($search, $type);
        echo json_encode($recipients);
    }

    // ============ RECIPIENTS - Additional Functions ============

    public function delete_recipient($id)
    {
        $deleted = $this->Inventory_model->delete('inventory_recipients', array('id' => $id));
        if ($deleted) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success">Recipient deleted successfully</div>');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-warning">Failed to delete recipient!</div>');
        }
        redirect('inventory/recipients');
    }

    public function getSingleRecipient()
    {
        $id = $this->input->post('id');
        $data = $this->Inventory_model->fetchSingleData('*', 'inventory_recipients', array('id' => $id));
        echo json_encode($data);
    }


    public function update_recipient()
    {
        $id = $this->input->post('id');
        $update_data = array(
            'recipient_type' => $this->input->post('recipient_type'),
            'recipient_name' => strtoupper($this->input->post('recipient_name')),
            'recipient_id_number' => $this->input->post('recipient_id_number'),
            'class_section' => strtoupper($this->input->post('class_section')),
            'department' => strtoupper($this->input->post('department')),
            'contact_number' => $this->input->post('contact_number'),
            'email' => $this->input->post('email'),
            'is_active' => $this->input->post('is_active') ? 1 : 0
        );

        $updated = $this->Inventory_model->update('inventory_recipients', $update_data, array('id' => $id));
        if ($updated) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success">Recipient updated successfully</div>');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-warning">Failed to update recipient!</div>');
        }
        redirect('inventory/recipients');
    }

    // ============ REPORTS ============

    public function reports()
    {
        $data['title'] = 'Inventory Reports';

        // Summary Statistics
        $data['total_items'] = $this->Inventory_model->countRecords('inventory_items');
        $data['total_categories'] = $this->Inventory_model->countRecords('inventory_categories');
        $data['active_items'] = $this->Inventory_model->countRecords('inventory_items', array('is_active' => 1));

        // Stock Value Calculation
        $stock_value_query = $this->db->query("
        SELECT SUM(i.unit_price * s.quantity_in_hand) as total_value
        FROM inventory_items i
        LEFT JOIN inventory_stock s ON s.item_id = i.id
        ");
        $data['total_stock_value'] = $stock_value_query->row()->total_value ?? 0;

        // Low Stock Items
        $data['low_stock_count'] = $this->db->query("
        SELECT COUNT(*) as count
        FROM inventory_items i
        LEFT JOIN inventory_stock s ON s.item_id = i.id
        WHERE s.quantity_in_hand <= i.minimum_stock
        ")->row()->count;

        // Currently Issued Items Count
        $data['issued_count'] = $this->Inventory_model->countRecords('inventory_issued_items', array('issue_status' => 'ISSUED'));
        $data['partially_returned_count'] = $this->Inventory_model->countRecords('inventory_issued_items', array('issue_status' => 'PARTIALLY_RETURNED'));

        // Recent Transactions (Last 30 days)
        $data['recent_transactions_count'] = $this->db->query("
        SELECT COUNT(*) as count
        FROM inventory_transactions
        WHERE transaction_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
     ")->row()->count;

        // Category-wise Stock Report
        $data['category_report'] = $this->db->query("
        SELECT 
            c.category_name,
            c.category_code,
            COUNT(DISTINCT i.id) as total_items,
            SUM(s.quantity_in_hand) as total_quantity,
            SUM(i.unit_price * s.quantity_in_hand) as total_value
        FROM inventory_categories c
        LEFT JOIN inventory_items i ON i.category_id = c.id
        LEFT JOIN inventory_stock s ON s.item_id = i.id
        WHERE c.is_active = 1
        GROUP BY c.id
        ORDER BY total_value DESC
     ")->result();

        // Month-wise Transaction Summary
        $data['monthly_transactions'] = $this->db->query("
        SELECT 
            DATE_FORMAT(transaction_date, '%Y-%m') as month,
            transaction_type,
            COUNT(*) as transaction_count,
            SUM(total_amount) as total_amount
        FROM inventory_transactions
        WHERE transaction_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        GROUP BY DATE_FORMAT(transaction_date, '%Y-%m'), transaction_type
        ORDER BY month DESC
      ")->result();

        // Top 10 Most Issued Items
        $data['top_issued_items'] = $this->db->query("
        SELECT 
            i.item_name,
            i.item_code,
            SUM(ii.quantity) as total_issued,
            COUNT(ii.id) as issue_count
        FROM inventory_issued_items ii
        LEFT JOIN inventory_items i ON i.id = ii.item_id
        GROUP BY ii.item_id
        ORDER BY total_issued DESC
        LIMIT 10
     ")->result();

        // Overdue Returns
        $data['overdue_returns'] = $this->db->query("
        SELECT 
            ii.*,
            i.item_name,
            i.item_code,
            DATEDIFF(CURDATE(), ii.expected_return_date) as days_overdue
        FROM inventory_issued_items ii
        LEFT JOIN inventory_items i ON i.id = ii.item_id
        WHERE ii.expected_return_date < CURDATE()
        AND ii.issue_status IN ('ISSUED', 'PARTIALLY_RETURNED')
        ORDER BY days_overdue DESC
        ")->result();

        $this->render_template('inventory/reports', $data);
    }

    // Generate Stock Report (Detailed)
    public function stock_report()
    {
        $data['title'] = 'Stock Report';

        $category_filter = $this->input->get('category');
        $status_filter = $this->input->get('status');

        $this->db->select('i.*, c.category_name, s.quantity_in_hand, s.last_updated');
        $this->db->from('inventory_items i');
        $this->db->join('inventory_categories c', 'c.id = i.category_id', 'left');
        $this->db->join('inventory_stock s', 's.item_id = i.id', 'left');

        if ($category_filter) {
            $this->db->where('i.category_id', $category_filter);
        }

        if ($status_filter == 'low') {
            $this->db->where('s.quantity_in_hand <= i.minimum_stock');
        } elseif ($status_filter == 'out') {
            $this->db->where('s.quantity_in_hand', 0);
        }

        $this->db->order_by('c.category_name', 'ASC');
        $this->db->order_by('i.item_name', 'ASC');

        $data['stock_items'] = $this->db->get()->result();
        $data['categories'] = $this->Inventory_model->fetchAllData('*', 'inventory_categories', array('is_active' => 1));

        $this->render_template('inventory/stock_report', $data);
    }

    // Generate Transaction Report
    public function transaction_report()
    {
        $data['title'] = 'Transaction Report';

        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        $type_filter = $this->input->get('type');

        $this->db->select('t.*, i.item_name, i.item_code, c.category_name');
        $this->db->from('inventory_transactions t');
        $this->db->join('inventory_items i', 'i.id = t.item_id', 'left');
        $this->db->join('inventory_categories c', 'c.id = i.category_id', 'left');

        if ($from_date) {
            $this->db->where('t.transaction_date >=', $from_date);
        }

        if ($to_date) {
            $this->db->where('t.transaction_date <=', $to_date);
        }

        if ($type_filter) {
            $this->db->where('t.transaction_type', $type_filter);
        }

        $this->db->order_by('t.transaction_date', 'DESC');

        $data['transactions'] = $this->db->get()->result();

        // Calculate summary
        $data['summary'] = $this->db->query("
        SELECT 
            transaction_type,
            COUNT(*) as count,
            SUM(quantity) as total_quantity,
            SUM(total_amount) as total_amount
        FROM inventory_transactions t
        WHERE 1=1
        " . ($from_date ? "AND transaction_date >= '$from_date'" : "") . "
        " . ($to_date ? "AND transaction_date <= '$to_date'" : "") . "
        " . ($type_filter ? "AND transaction_type = '$type_filter'" : "") . "
        GROUP BY transaction_type
     ")->result();

        $this->render_template('inventory/transaction_report', $data);
    }

    // Generate Issued Items Report
    public function issued_report()
    {
        $data['title'] = 'Issued Items Report';

        $status_filter = $this->input->get('status');
        $type_filter = $this->input->get('type');

        $this->db->select('ii.*, i.item_name, i.item_code, i.unit');
        $this->db->from('inventory_issued_items ii');
        $this->db->join('inventory_items i', 'i.id = ii.item_id', 'left');

        if ($status_filter) {
            $this->db->where('ii.issue_status', $status_filter);
        }

        if ($type_filter) {
            $this->db->where('ii.issued_to_type', $type_filter);
        }

        $this->db->order_by('ii.issued_date', 'DESC');

        $data['issued_items'] = $this->db->get()->result();

        $this->render_template('inventory/issued_report', $data);
    }

    // Export to Excel/CSV
    public function export_stock_report()
    {
        $this->load->dbutil();
        $this->load->helper('download');

        $query = $this->db->query("
        SELECT 
            i.item_code as 'Item Code',
            i.item_name as 'Item Name',
            c.category_name as 'Category',
            i.unit as 'Unit',
            s.quantity_in_hand as 'Current Stock',
            i.minimum_stock as 'Minimum Stock',
            i.unit_price as 'Unit Price',
            (i.unit_price * s.quantity_in_hand) as 'Stock Value'
        FROM inventory_items i
        LEFT JOIN inventory_categories c ON c.id = i.category_id
        LEFT JOIN inventory_stock s ON s.item_id = i.id
        ORDER BY c.category_name, i.item_name
        ");

        $delimiter = ",";
        $newline = "\r\n";
        $enclosure = '"';

        $data = $this->dbutil->csv_from_result($query, $delimiter, $newline, $enclosure);

        $filename = 'stock_report_' . date('Y-m-d') . '.csv';
        force_download($filename, $data);
    }

 
    // AJAX method to get item details
    public function get_item_details($id)
    {
        $item = $this->Inventory_model->get_item_with_stock($id);
        echo json_encode($item);
    }

}
