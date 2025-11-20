<style type="text/css">
 .table > thead > tr > th, .table > tbody > tr > th, .table > tfoot > tr > th, .table > thead > tr > td, .table > tbody > tr > td, .table > tfoot > tr > td 
  {
    color: black;
    padding: 5px !important;
    font-size: 12px;
  }
   .thead-color{
    background: #337ab7 !important;
    color: white !important;
  }
  button.dt-button, div.dt-button, a.dt-button {
    line-height:0.66em;
  }
  .dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    line-height:0.66em;
  }
  .main_content{
    padding-left: 25px !important; background-color: white !important;border-top: 3px solid #5785c3 !important;padding-top: 10px !important;
  }
  @media screen and (max-width: 600px) {
   .main_content{
     padding-left: 0px !important; background-color: white !important;border-top: 3px solid #5785c3 !important;padding-top: 10px !important;
  }
}
.filter-box {
    background: #f4f4f4;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 5px;
}
</style>

<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory'); ?>">Inventory Dashboard</a> <i class="fa fa-angle-right"></i></li>
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory/reports'); ?>">Reports</a> <i class="fa fa-angle-right"></i> Stock Report</li>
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
                                            <p class="box-title" style="font-weight: bold;">Stock Report</p>
                                        </div>
                                        <div class="col-sm-6 text-right">
                                            <a href="<?php echo base_url('inventory/reports'); ?>" class="btn btn-primary btn-sm">
                                                <i class="fa fa-arrow-left"></i> Back to Reports
                                            </a>
                                            <a href="<?php echo base_url('inventory/export_stock_report'); ?>" class="btn btn-success btn-sm">
                                                <i class="fa fa-download"></i> Export CSV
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
                                        <form method="get" action="<?php echo base_url('inventory/stock_report'); ?>">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Filter by Category:</label>
                                                        <select class="form-control" name="category">
                                                            <option value="">All Categories</option>
                                                            <?php foreach($categories as $cat): ?>
                                                                <option value="<?php echo $cat->id; ?>" <?php echo ($this->input->get('category') == $cat->id) ? 'selected' : ''; ?>>
                                                                    <?php echo $cat->category_name; ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Filter by Stock Status:</label>
                                                        <select class="form-control" name="status">
                                                            <option value="">All Items</option>
                                                            <option value="low" <?php echo ($this->input->get('status') == 'low') ? 'selected' : ''; ?>>Low Stock Only</option>
                                                            <option value="out" <?php echo ($this->input->get('status') == 'out') ? 'selected' : ''; ?>>Out of Stock</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>&nbsp;</label><br>
                                                        <button type="submit" class="btn btn-black">
                                                            <i class="fa fa-filter"></i> Apply Filter
                                                        </button>
                                                        <a href="<?php echo base_url('inventory/stock_report'); ?>" class="btn btn-default">
                                                            <i class="fa fa-redo"></i> Reset
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- Report Table -->
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover table-bordered datatable">
                                            <thead>
                                                <tr>
                                                    <th class="thead-color">Item Code</th>
                                                    <th class="thead-color">Item Name</th>
                                                    <th class="thead-color">Category</th>
                                                    <th class="thead-color">Unit</th>
                                                    <th class="thead-color">Current Stock</th>
                                                    <th class="thead-color">Min Stock</th>
                                                    <th class="thead-color">Unit Price</th>
                                                    <th class="thead-color">Stock Value</th>
                                                    <th class="thead-color">Status</th>
                                                    <th class="thead-color">Last Updated</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(count($stock_items) > 0): ?>
                                                    <?php 
                                                    $total_value = 0;
                                                    foreach($stock_items as $item): 
                                                        $stock_value = $item->quantity_in_hand * $item->unit_price;
                                                        $total_value += $stock_value;
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $item->item_code; ?></td>
                                                        <td><strong><?php echo $item->item_name; ?></strong></td>
                                                        <td><?php echo $item->category_name; ?></td>
                                                        <td><?php echo $item->unit; ?></td>
                                                        <td>
                                                            <?php if($item->quantity_in_hand <= $item->minimum_stock): ?>
                                                                <span class="label label-danger"><?php echo $item->quantity_in_hand; ?></span>
                                                            <?php else: ?>
                                                                <span class="label label-success"><?php echo $item->quantity_in_hand; ?></span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?php echo $item->minimum_stock; ?></td>
                                                        <td>₹<?php echo number_format($item->unit_price, 2); ?></td>
                                                        <td>₹<?php echo number_format($stock_value, 2); ?></td>
                                                        <td>
                                                            <?php if($item->quantity_in_hand <= 0): ?>
                                                                <span class="label label-default">Out of Stock</span>
                                                            <?php elseif($item->quantity_in_hand <= $item->minimum_stock): ?>
                                                                <span class="label label-warning">Low Stock</span>
                                                            <?php else: ?>
                                                                <span class="label label-success">Available</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?php echo $item->last_updated ? date('d-M-Y', strtotime($item->last_updated)) : 'N/A'; ?></td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                    <tr style="background: #f4f4f4; font-weight: bold;">
                                                        <td colspan="7" class="text-right">TOTAL STOCK VALUE:</td>
                                                        <td colspan="3">₹<?php echo number_format($total_value, 2); ?></td>
                                                    </tr>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="10" class="text-center">No stock data found</td>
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
$(function () {
    $('.datatable').DataTable({
        'paging': true,
        'lengthChange': true,
        'searching': true,
        'ordering': true,
        'info': true,
        'autoWidth': true,
        'pageLength': 25
    });
});

// Print styling
window.onbeforeprint = function() {
    $('.box-header .btn').hide();
    $('.filter-box').hide();
    $('.breadcrumb').hide();
}
window.onafterprint = function() {
    $('.box-header .btn').show();
    $('.filter-box').show();
    $('.breadcrumb').show();
}
</script>
