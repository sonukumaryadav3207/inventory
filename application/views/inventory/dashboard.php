<style type="text/css">
    .table>thead>tr>th,
    .table>tbody>tr>th,
    .table>tfoot>tr>th,
    .table>thead>tr>td,
    .table>tbody>tr>td,
    .table>tfoot>tr>td {
        color: black;
        padding: 5px !important;
        font-size: 12px;
    }

    .thead-color {
        background: #337ab7 !important;
        color: white !important;
    }

    button.dt-button,
    div.dt-button,
    a.dt-button {
        line-height: 0.66em;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        line-height: 0.66em;
    }

    .main_content {
        padding-left: 25px !important;
        background-color: white !important;
        border-top: 3px solid #5785c3 !important;
        padding-top: 10px !important;
    }

    @media screen and (max-width: 600px) {
        .main_content {
            padding-left: 0px !important;
            background-color: white !important;
            border-top: 3px solid #5785c3 !important;
            padding-top: 10px !important;
        }
    }

    .summary-card {
        border-left: 4px solid;
        margin-bottom: 15px;
    }

    .summary-card .box-body {
        padding: 15px;
    }

    .summary-card h3 {
        margin: 0;
        font-weight: bold;
    }

    .summary-card p {
        margin: 5px 0 0 0;
        color: #666;
    }
</style>

<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">Inventory</a> <i class="fa fa-angle-right"></i> Dashboard</li>
</ol>

<div class="main_content">
    <div class="row">
        <div class="col-sm-12">
            <div class="" style="padding-bottom: 20px;">
                <section class="content">

                    <!-- Summary Cards -->
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="box box-primary summary-card" style="border-left-color: #337ab7;">
                                <div class="box-body">
                                    <h3><?php echo $total_items; ?></h3>
                                    <p>Total Items</p>
                                    <a href="<?php echo base_url('inventory/items'); ?>" class="btn btn-xs btn-black">
                                        View Details <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="box box-success summary-card" style="border-left-color: #00a65a;">
                                <div class="box-body">
                                    <h3><?php echo $total_categories; ?></h3>
                                    <p>Categories</p>
                                    <a href="<?php echo base_url('inventory/categories'); ?>" class="btn btn-xs btn-black">
                                        View Details <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="box box-warning summary-card" style="border-left-color: #f39c12;">
                                <div class="box-body">
                                    <h3><?php echo count($low_stock_items); ?></h3>
                                    <p>Low Stock Items</p>
                                    <a href="<?php echo base_url('inventory/stock'); ?>" class="btn btn-xs btn-black">
                                        View Details <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="box box-info summary-card" style="border-left-color: #00c0ef;">
                                <div class="box-body">
                                    <h3><?php echo isset($total_issued) ? $total_issued : 0; ?></h3>
                                    <p>Issued Items</p>
                                    <a href="<?php echo base_url('inventory/issued_items'); ?>" class="btn btn-xs btn-black">
                                        View Details <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Module Cards -->
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="box box-primary">
                                <div class="box-body text-center">
                                    <i class="fa fa-folder fa-3x" style="color: #337ab7;"></i>
                                    <h4>Categories</h4>
                                    <p>Manage item categories</p>
                                    <a href="<?php echo base_url('inventory/categories'); ?>" class="btn btn-black btn-sm">
                                        <i class="fa fa-eye"></i> View All
                                    </a>
                                    <a href="<?php echo base_url('inventory/categories'); ?>" class="btn btn-black btn-sm">
                                        <i class="fa fa-plus"></i> Add New
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="box box-success">
                                <div class="box-body text-center">
                                    <i class="fa fa-cubes fa-3x" style="color: #00a65a;"></i>
                                    <h4>Items</h4>
                                    <p>Manage inventory items</p>
                                    <a href="<?php echo base_url('inventory/items'); ?>" class="btn btn-black btn-sm">
                                        <i class="fa fa-eye"></i> View All
                                    </a>
                                    <a href="<?php echo base_url('inventory/add_item'); ?>" class="btn btn-black btn-sm">
                                        <i class="fa fa-plus"></i> Add New
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="box box-info">
                                <div class="box-body text-center">
                                    <i class="fa fa-cubes fa-3x" style="color: #00c0ef;"></i>
                                    <h4>Current Stock</h4>
                                    <p>View stock levels</p>
                                    <a href="<?php echo base_url('inventory/stock'); ?>" class="btn btn-black btn-sm">
                                        <i class="fa fa-eye"></i> View Stock
                                    </a>
                                    <a href="<?php echo base_url('inventory/add_transaction'); ?>" class="btn btn-black btn-sm">
                                        <i class="fa fa-plus"></i> Update
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="box box-warning">
                                <div class="box-body text-center">
                                    <i class="fa fa-share-square fa-3x" style="color: #f39c12;"></i>
                                    <h4>Issued Items</h4>
                                    <p>Track issued items</p>
                                    <a href="<?php echo base_url('inventory/issued_items'); ?>" class="btn btn-black btn-sm">
                                        <i class="fa fa-eye"></i> View All
                                    </a>
                                    <a href="<?php echo base_url('inventory/issue_item'); ?>" class="btn btn-black btn-sm">
                                        <i class="fa fa-plus"></i> Issue
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Currently Issued Items -->
                    <?php if (isset($currently_issued) && count($currently_issued) > 0): ?>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="box box-primary">
                                    <div class="box-header with-border">
                                        <p class="box-title" style="font-weight: bold;">Currently Issued Items</p>
                                        <hr>
                                    </div>
                                    <div class="box-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th class="thead-color">Issue Code</th>
                                                        <th class="thead-color">Item Name</th>
                                                        <th class="thead-color">Issued To</th>
                                                        <th class="thead-color">Type</th>
                                                        <th class="thead-color">Class/Dept</th>
                                                        <th class="thead-color">Quantity</th>
                                                        <th class="thead-color">Issue Date</th>
                                                        <th class="thead-color">Expected Return</th>
                                                        <th class="thead-color">Status</th>
                                                        <th class="thead-color">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($currently_issued as $issued): ?>
                                                        <tr>
                                                            <td><?php echo $issued->issue_code; ?></td>
                                                            <td>
                                                                <strong><?php echo $issued->item_name; ?></strong><br>
                                                                <small><?php echo $issued->item_code; ?></small>
                                                            </td>
                                                            <td><strong><?php echo $issued->issued_to_name; ?></strong></td>
                                                            <td>
                                                                <?php
                                                                $label_class = 'label-primary';
                                                                if ($issued->issued_to_type == 'STUDENT') $label_class = 'label-info';
                                                                elseif ($issued->issued_to_type == 'TEACHER') $label_class = 'label-success';
                                                                elseif ($issued->issued_to_type == 'STAFF') $label_class = 'label-warning';
                                                                ?>
                                                                <span class="label <?php echo $label_class; ?>">
                                                                    <?php echo $issued->issued_to_type; ?>
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <?php if ($issued->issued_to_class): ?>
                                                                    <?php echo $issued->issued_to_class; ?>
                                                                <?php elseif ($issued->issued_to_department): ?>
                                                                    <?php echo $issued->issued_to_department; ?>
                                                                <?php else: ?>
                                                                    -
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <strong><?php echo $issued->quantity; ?></strong>
                                                                <?php if ($issued->return_quantity > 0): ?>
                                                                    <br><small style="color: green;">Returned: <?php echo $issued->return_quantity; ?></small>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td><?php echo date('d-M-Y', strtotime($issued->issued_date)); ?></td>
                                                            <td>
                                                                <?php if ($issued->expected_return_date): ?>
                                                                    <?php
                                                                    $return_date = strtotime($issued->expected_return_date);
                                                                    $today = strtotime(date('Y-m-d'));
                                                                    $is_overdue = $return_date < $today;
                                                                    ?>
                                                                    <span style="<?php echo $is_overdue ? 'color: red; font-weight: bold;' : ''; ?>">
                                                                        <?php echo date('d-M-Y', $return_date); ?>
                                                                        <?php if ($is_overdue): ?>
                                                                            <i class="fa fa-exclamation-circle"></i>
                                                                        <?php endif; ?>
                                                                    </span>
                                                                <?php else: ?>
                                                                    N/A
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <?php if ($issued->issue_status == 'ISSUED'): ?>
                                                                    <span class="label label-warning">ISSUED</span>
                                                                <?php elseif ($issued->issue_status == 'PARTIALLY_RETURNED'): ?>
                                                                    <span class="label label-info">PARTIAL</span>
                                                                <?php elseif ($issued->issue_status == 'RETURNED'): ?>
                                                                    <span class="label label-success">RETURNED</span>
                                                                <?php else: ?>
                                                                    <span class="label label-danger">LOST</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <a href="<?php echo base_url('inventory/view_issue_details/' . $issued->id); ?>"
                                                                    class="btn-xs btn-black">
                                                                    <i class="fa fa-eye"></i> View
                                                                </a>
                                                                <?php if ($issued->issue_status != 'RETURNED'): ?>
                                                                    <a href="<?php echo base_url('inventory/return_item/' . $issued->id); ?>"
                                                                        class="btn-xs btn-black">
                                                                        <i class="fa fa-undo"></i> Return
                                                                    </a>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Low Stock Alert -->
                    <?php if (count($low_stock_items) > 0): ?>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="box box-warning">
                                    <div class="box-header with-border" style="background: #f39c12; color: white;">
                                        <p class="box-title" style="font-weight: bold;">
                                            <i class="fa fa-exclamation-triangle"></i> Low Stock Alert
                                        </p>
                                        <hr style="border-color: white;">
                                    </div>
                                    <div class="box-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th class="thead-color">Item Code</th>
                                                        <th class="thead-color">Item Name</th>
                                                        <th class="thead-color">Category</th>
                                                        <th class="thead-color">Current Stock</th>
                                                        <th class="thead-color">Minimum Stock</th>
                                                        <th class="thead-color">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($low_stock_items as $item): ?>
                                                        <tr>
                                                            <td><?php echo $item->item_code; ?></td>
                                                            <td><strong><?php echo $item->item_name; ?></strong></td>
                                                            <td><?php echo isset($item->category_name) ? $item->category_name : 'N/A'; ?></td>
                                                            <td>
                                                                <span class="label label-danger">
                                                                    <?php echo $item->quantity_in_hand; ?>
                                                                </span>
                                                            </td>
                                                            <td><?php echo $item->minimum_stock; ?></td>
                                                            <td>
                                                                <a href="<?php echo base_url('inventory/add_transaction'); ?>"
                                                                    class="btn-xs btn-black">
                                                                    <i class="fa fa-plus"></i> Add Stock
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Recent Transactions -->
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="box box-primary">
                                <div class="box-header with-border">
                                    <p class="box-title" style="font-weight: bold;">Recent Transactions</p>
                                    <hr>
                                </div>
                                <div class="box-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="thead-color">Transaction Code</th>
                                                    <th class="thead-color">Item</th>
                                                    <th class="thead-color">Type</th>
                                                    <th class="thead-color">Quantity</th>
                                                    <th class="thead-color">Amount</th>
                                                    <th class="thead-color">Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (count($recent_transactions) > 0): ?>
                                                    <?php foreach ($recent_transactions as $txn): ?>
                                                        <tr>
                                                            <td><?php echo $txn->transaction_code; ?></td>
                                                            <td><strong><?php echo $txn->item_name; ?></strong></td>
                                                            <td>
                                                                <?php if ($txn->transaction_type == 'IN'): ?>
                                                                    <span class="label label-success">IN</span>
                                                                <?php elseif ($txn->transaction_type == 'OUT'): ?>
                                                                    <span class="label label-danger">OUT</span>
                                                                <?php else: ?>
                                                                    <span class="label label-info">ADJUST</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td><strong><?php echo $txn->quantity; ?></strong></td>
                                                            <td>₹<?php echo number_format($txn->total_amount, 2); ?></td>
                                                            <td><?php echo date('d-M-Y', strtotime($txn->transaction_date)); ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="6" class="text-center">No transactions found</td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </section>
            </div>
        </div>
    </div>
</div><br><br>