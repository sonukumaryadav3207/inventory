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
  .main_content{
    padding-left: 25px !important; background-color: white !important;border-top: 3px solid #5785c3 !important;padding-top: 10px !important;
  }
  @media screen and (max-width: 600px) {
   .main_content{
     padding-left: 0px !important; background-color: white !important;border-top: 3px solid #5785c3 !important;padding-top: 10px !important;
  }
}
.report-card {
    border-left: 4px solid;
    margin-bottom: 15px;
}
.report-card h3 {
    margin: 0;
    font-weight: bold;
}
</style>

<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory'); ?>">Inventory Dashboard</a> <i class="fa fa-angle-right"></i> Reports</li>
</ol>

<div class="main_content">
    <div class="row">
        <div class="col-sm-12">
            <div class="" style="padding-bottom: 20px;">
                <section class="content">
                    
                    <!-- Summary Cards -->
                    <div class="row">
                        <div class="col-sm-12">
                            <h4 style="border-bottom: 2px solid #337ab7; padding-bottom: 5px; margin-bottom: 15px;">Inventory Summary</h4>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="box report-card" style="border-left-color: #337ab7;">
                                <div class="box-body">
                                    <h3><?php echo $total_items; ?></h3>
                                    <p>Total Items</p>
                                    <small><?php echo $active_items; ?> Active</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="box report-card" style="border-left-color: #00a65a;">
                                <div class="box-body">
                                    <h3>₹<?php echo number_format($total_stock_value, 2); ?></h3>
                                    <p>Total Stock Value</p>
                                    <small><?php echo $total_categories; ?> Categories</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="box report-card" style="border-left-color: #f39c12;">
                                <div class="box-body">
                                    <h3><?php echo $low_stock_count; ?></h3>
                                    <p>Low Stock Items</p>
                                    <a href="<?php echo base_url('inventory/stock_report?status=low'); ?>" class="btn btn-xs btn-black">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="box report-card" style="border-left-color: #00c0ef;">
                                <div class="box-body">
                                    <h3><?php echo $issued_count + $partially_returned_count; ?></h3>
                                    <p>Currently Issued</p>
                                    <small><?php echo $issued_count; ?> Pending</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Report Links -->
                    <div class="row">
                        <div class="col-sm-12">
                            <h4 style="border-bottom: 2px solid #337ab7; padding-bottom: 5px; margin-bottom: 15px; margin-top: 20px;">Generate Reports</h4>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="box box-primary">
                                <div class="box-body text-center">
                                    <i class="fa fa-warehouse fa-3x" style="color: #337ab7;"></i>
                                    <h4>Stock Report</h4>
                                    <p>Current stock levels for all items</p>
                                    <a href="<?php echo base_url('inventory/stock_report'); ?>" class="btn btn-black btn-sm">
                                        <i class="fa fa-file-alt"></i> View Report
                                    </a>
                                    <a href="<?php echo base_url('inventory/export_stock_report'); ?>" class="btn btn-success btn-sm">
                                        <i class="fa fa-download"></i> Export CSV
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="box box-success">
                                <div class="box-body text-center">
                                    <i class="fa fa-exchange-alt fa-3x" style="color: #00a65a;"></i>
                                    <h4>Transaction Report</h4>
                                    <p>All inventory transactions</p>
                                    <a href="<?php echo base_url('inventory/transaction_report'); ?>" class="btn btn-black btn-sm">
                                        <i class="fa fa-file-alt"></i> View Report
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="box box-info">
                                <div class="box-body text-center">
                                    <i class="fa fa-share-square fa-3x" style="color: #00c0ef;"></i>
                                    <h4>Issued Items Report</h4>
                                    <p>Items issued to users</p>
                                    <a href="<?php echo base_url('inventory/issued_report'); ?>" class="btn btn-black btn-sm">
                                        <i class="fa fa-file-alt"></i> View Report
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Category-wise Report -->
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="box box-primary">
                                <div class="box-header with-border">
                                    <p class="box-title" style="font-weight: bold;">Category-wise Stock Summary</p><hr>
                                </div>
                                <div class="box-body">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="thead-color">Category</th>
                                                <th class="thead-color">Code</th>
                                                <th class="thead-color">Total Items</th>
                                                <th class="thead-color">Total Quantity</th>
                                                <th class="thead-color">Stock Value</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(count($category_report) > 0): ?>
                                                <?php foreach($category_report as $cat): ?>
                                                <tr>
                                                    <td><strong><?php echo $cat->category_name; ?></strong></td>
                                                    <td><?php echo $cat->category_code; ?></td>
                                                    <td><?php echo $cat->total_items; ?></td>
                                                    <td><?php echo $cat->total_quantity; ?></td>
                                                    <td>₹<?php echo number_format($cat->total_value, 2); ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="text-center">No data available</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Top Issued Items -->
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="box box-warning">
                                <div class="box-header with-border">
                                    <p class="box-title" style="font-weight: bold;">Top 10 Most Issued Items</p><hr>
                                </div>
                                <div class="box-body">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="thead-color">Item</th>
                                                <th class="thead-color">Total Issued</th>
                                                <th class="thead-color">Times Issued</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(count($top_issued_items) > 0): ?>
                                                <?php foreach($top_issued_items as $item): ?>
                                                <tr>
                                                    <td><?php echo $item->item_name; ?></td>
                                                    <td><strong><?php echo $item->total_issued; ?></strong></td>
                                                    <td><?php echo $item->issue_count; ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="3" class="text-center">No data available</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Overdue Returns -->
                        <div class="col-sm-6">
                            <div class="box box-danger">
                                <div class="box-header with-border">
                                    <p class="box-title" style="font-weight: bold;">Overdue Returns</p><hr>
                                </div>
                                <div class="box-body">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="thead-color">Item</th>
                                                <th class="thead-color">Issued To</th>
                                                <th class="thead-color">Days Overdue</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(count($overdue_returns) > 0): ?>
                                                <?php foreach($overdue_returns as $overdue): ?>
                                                <tr>
                                                    <td><?php echo $overdue->item_name; ?></td>
                                                    <td><?php echo $overdue->issued_to_name; ?></td>
                                                    <td><span class="label label-danger"><?php echo $overdue->days_overdue; ?> days</span></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="3" class="text-center">No overdue returns</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Back Button -->
                    <div class="row">
                        <div class="col-sm-12">
                            <a href="<?php echo base_url('inventory'); ?>" class="btn btn-success">
                                <i class="fa fa-home"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>

                </section>
            </div>
        </div>
    </div>
</div><br><br>
