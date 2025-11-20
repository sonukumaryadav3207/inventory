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
</style>

<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory'); ?>">Inventory Dashboard</a> <i class="fa fa-angle-right"></i> Current Stock</li>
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
                                            <p class="box-title" style="font-weight: bold;">Current Stock Levels</p>
                                        </div>
                                        <div class="col-sm-6 text-right">
                                            <a href="<?php echo base_url('inventory'); ?>" class="btn btn-success btn-sm">
                                                <i class="fa fa-home"></i> Dashboard
                                            </a>
                                            <a href="<?php echo base_url('inventory/add_transaction'); ?>" class="btn btn-black btn-sm">
                                                <i class="fa fa-plus"></i> Add Transaction
                                            </a>
                                        </div>
                                    </div>
                                    <hr>
                                </div>
                                <div class="box-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover table-bordered datatable">
                                            <thead>
                                                <tr>
                                                    <th class="thead-color">Item Code</th>
                                                    <th class="thead-color">Item Name</th>
                                                    <th class="thead-color">Category</th>
                                                    <th class="thead-color">Unit</th>
                                                    <th class="thead-color">Current Stock</th>
                                                    <th class="thead-color">Minimum Stock</th>
                                                    <th class="thead-color">Status</th>
                                                    <th class="thead-color">Last Updated</th>
                                                    <th class="thead-color">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(count($stock_items) > 0): ?>
                                                    <?php foreach($stock_items as $stock): ?>
                                                    <tr>
                                                        <td><?php echo $stock->item_code; ?></td>
                                                        <td><strong><?php echo $stock->item_name; ?></strong></td>
                                                        <td><?php echo $stock->category_name; ?></td>
                                                        <td><?php echo $stock->unit; ?></td>
                                                        <td>
                                                            <?php if($stock->quantity_in_hand <= $stock->minimum_stock): ?>
                                                                <span class="label label-danger"><?php echo $stock->quantity_in_hand; ?></span>
                                                            <?php else: ?>
                                                                <span class="label label-success"><?php echo $stock->quantity_in_hand; ?></span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?php echo $stock->minimum_stock; ?></td>
                                                        <td>
                                                            <?php if($stock->quantity_in_hand <= 0): ?>
                                                                <span class="label label-default">Out of Stock</span>
                                                            <?php elseif($stock->quantity_in_hand <= $stock->minimum_stock): ?>
                                                                <span class="label label-warning">Low Stock</span>
                                                            <?php else: ?>
                                                                <span class="label label-success">Available</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?php echo date('d-M-Y H:i', strtotime($stock->last_updated)); ?></td>
                                                        <td>
                                                            <a href="<?php echo base_url('inventory/add_transaction'); ?>" class="btn-xs btn-black">
                                                                <i class="fa fa-plus"></i> Add Stock
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="9" class="text-center">No stock data found</td>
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
        'lengthChange': false,
        'searching': true,
        'ordering': true,
        'info': true,
        'autoWidth': true,
        'order': [[ 4, 'asc' ]]  // Order by current stock (ascending)
    });
});
</script>
