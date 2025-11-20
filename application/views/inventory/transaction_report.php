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

    .filter-box {
        background: #f4f4f4;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 5px;
    }

    .summary-box {
        background: #e8f4f8;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 5px;
        border-left: 4px solid #337ab7;
    }
</style>

<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory'); ?>">Inventory Dashboard</a> <i class="fa fa-angle-right"></i></li>
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory/reports'); ?>">Reports</a> <i class="fa fa-angle-right"></i> Transaction Report</li>
</ol>

<div class="main_content">
    <div class="row">
        <div class="col-sm-12">
            <div class="" style="padding-bottom: 20px;">
                <section class="content">

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="box box-primary">
                                <div class="box-header with-border">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <p class="box-title" style="font-weight: bold;">Transaction Report</p>
                                        </div>
                                        <div class="col-sm-6 text-right">
                                            <a href="<?php echo base_url('inventory/reports'); ?>" class="btn btn-primary btn-sm">
                                                <i class="fa fa-arrow-left"></i> Back to Reports
                                            </a>
                                            <button onclick="window.print()" class="btn btn-black btn-sm">
                                                <i class="fa fa-print"></i> Print
                                            </button>
                                        </div>
                                    </div>
                                    <hr>
                                </div>
                                <div class="box-body">
                                    <!-- Filters -->
                                    <div class="filter-box">
                                        <form method="get" action="<?php echo base_url('inventory/transaction_report'); ?>">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>From Date:</label>
                                                        <input type="date" class="form-control" name="from_date" value="<?php echo $this->input->get('from_date'); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>To Date:</label>
                                                        <input type="date" class="form-control" name="to_date" value="<?php echo $this->input->get('to_date'); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>Transaction Type:</label>
                                                        <select class="form-control" name="type">
                                                            <option value="">All Types</option>
                                                            <option value="IN" <?php echo ($this->input->get('type') == 'IN') ? 'selected' : ''; ?>>Stock IN</option>
                                                            <option value="OUT" <?php echo ($this->input->get('type') == 'OUT') ? 'selected' : ''; ?>>Stock OUT</option>
                                                            <option value="ADJUSTMENT" <?php echo ($this->input->get('type') == 'ADJUSTMENT') ? 'selected' : ''; ?>>Adjustment</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>&nbsp;</label><br>
                                                        <button type="submit" class="btn btn-black">
                                                            <i class="fa fa-filter"></i> Apply Filter
                                                        </button>
                                                        <a href="<?php echo base_url('inventory/transaction_report'); ?>" class="btn btn-default">
                                                            <i class="fa fa-redo"></i> Reset
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- Summary -->
                                    <?php if (isset($summary) && count($summary) > 0): ?>
                                        <div class="summary-box">
                                            <h5 style="margin-top: 0;"><i class="fa fa-chart-bar"></i> Transaction Summary</h5>
                                            <div class="row">
                                                <?php foreach ($summary as $sum): ?>
                                                    <div class="col-md-4">
                                                        <strong><?php echo $sum->transaction_type; ?>:</strong><br>
                                                        Transactions: <?php echo $sum->count; ?><br>
                                                        Quantity: <?php echo $sum->total_quantity; ?><br>
                                                        Value: ₹<?php echo number_format($sum->total_amount, 2); ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Report Table -->
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover table-bordered datatable">
                                            <thead>
                                                <tr>
                                                    <th class="thead-color">Date</th>
                                                    <th class="thead-color">Transaction Code</th>
                                                    <th class="thead-color">Item Code</th>
                                                    <th class="thead-color">Item Name</th>
                                                    <th class="thead-color">Category</th>
                                                    <th class="thead-color">Type</th>
                                                    <th class="thead-color">Quantity</th>
                                                    <th class="thead-color">Unit Price</th>
                                                    <th class="thead-color">Total Amount</th>
                                                    <th class="thead-color">Reference</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (count($transactions) > 0): ?>
                                                    <?php foreach ($transactions as $txn): ?>
                                                        <tr>
                                                            <td><?php echo date('d-M-Y', strtotime($txn->transaction_date)); ?></td>
                                                            <td><?php echo $txn->transaction_code; ?></td>
                                                            <td><?php echo $txn->item_code; ?></td>
                                                            <td><strong><?php echo $txn->item_name; ?></strong></td>
                                                            <td><?php echo $txn->category_name; ?></td>
                                                            <td>
                                                                <?php if ($txn->transaction_type == 'IN'): ?>
                                                                    <span class="label label-success">IN</span>
                                                                <?php elseif ($txn->transaction_type == 'OUT'): ?>
                                                                    <span class="label label-danger">OUT</span>
                                                                <?php else: ?>
                                                                    <span class="label label-info">ADJUST</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td><?php echo $txn->quantity; ?></td>
                                                            <td>₹<?php echo number_format($txn->unit_price, 2); ?></td>
                                                            <td>₹<?php echo number_format($txn->total_amount, 2); ?></td>
                                                            <td><?php echo $txn->reference_no; ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="10" class="text-center">No transactions found for selected criteria</td>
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

<script type="text/javascript">
    $(function() {
        $('.datatable').DataTable({
            'paging': true,
            'lengthChange': true,
            'searching': true,
            'ordering': true,
            'info': true,
            'autoWidth': true,
            'pageLength': 25,
            'order': [
                [0, 'desc']
            ]
        });
    });
</script>