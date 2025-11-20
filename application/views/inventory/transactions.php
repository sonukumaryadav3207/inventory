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
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory'); ?>">Inventory Dashboard</a> <i class="fa fa-angle-right"></i> Transactions</li>
</ol>

<div class="main_content">
    <div class="row">
        <div class="col-sm-12">
            <div class="" style="padding-bottom: 20px;">
                <section class="content">
                    
                    <?php if($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <?php echo $this->session->flashdata('success'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="box box-primary">
                                <div class="box-header with-border">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <p class="box-title" style="font-weight: bold;">Transaction History</p>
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
                                                    <th class="thead-color">Transaction Code</th>
                                                    <th class="thead-color">Date</th>
                                                    <th class="thead-color">Item Code</th>
                                                    <th class="thead-color">Item Name</th>
                                                    <th class="thead-color">Type</th>
                                                    <th class="thead-color">Quantity</th>
                                                    <th class="thead-color">Unit Price</th>
                                                    <th class="thead-color">Total Amount</th>
                                                    <th class="thead-color">Reference</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(count($transactions) > 0): ?>
                                                    <?php foreach($transactions as $txn): ?>
                                                    <tr>
                                                        <td><?php echo $txn->transaction_code; ?></td>
                                                        <td><?php echo date('d-M-Y', strtotime($txn->transaction_date)); ?></td>
                                                        <td><?php echo $txn->item_code; ?></td>
                                                        <td><strong><?php echo $txn->item_name; ?></strong></td>
                                                        <td>
                                                            <?php if($txn->transaction_type == 'IN'): ?>
                                                                <span class="label label-success">IN</span>
                                                            <?php elseif($txn->transaction_type == 'OUT'): ?>
                                                                <span class="label label-danger">OUT</span>
                                                            <?php else: ?>
                                                                <span class="label label-info">ADJUSTMENT</span>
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
                                                        <td colspan="9" class="text-center">No transactions found</td>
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
        'order': [[ 1, 'desc' ]]  // Order by date (descending)
    });
});
</script>
