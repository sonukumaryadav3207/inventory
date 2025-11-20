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
</style>

<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory'); ?>">Inventory Dashboard</a> <i class="fa fa-angle-right"></i></li>
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory/transactions'); ?>">Transactions</a> <i class="fa fa-angle-right"></i> Add Transaction</li>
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
                                    <p class="box-title" style="font-weight: bold;">Add Transaction</p><hr>
                                </div>
                                <div class="box-body">
                                    <?php if($this->session->flashdata('msg')): ?>
                                        <?php echo $this->session->flashdata('msg'); ?>
                                    <?php endif; ?>
                                    <?php if($this->session->flashdata('error')): ?>
                                        <div class="alert alert-danger alert-dismissible">
                                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                            <?php echo $this->session->flashdata('error'); ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                                    
                                    <form id="createForm" action="<?php echo base_url('inventory/add_transaction'); ?>" method="post">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="item_id">Select Item :</label><span class="req"> *</span>
                                                    <select class="form-control" id="item_id" name="item_id" required>
                                                        <option value="">Select Item</option>
                                                        <?php foreach($items as $item): ?>
                                                            <option value="<?php echo $item->id; ?>" 
                                                                    data-price="<?php echo $item->unit_price; ?>"
                                                                    <?php echo set_select('item_id', $item->id); ?>>
                                                                <?php echo $item->item_code . ' - ' . $item->item_name; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="transaction_type">Transaction Type :</label><span class="req"> *</span>
                                                    <select class="form-control" id="transaction_type" name="transaction_type" required>
                                                        <option value="">Select Type</option>
                                                        <option value="IN" <?php echo set_select('transaction_type', 'IN'); ?>>Stock IN</option>
                                                        <option value="OUT" <?php echo set_select('transaction_type', 'OUT'); ?>>Stock OUT</option>
                                                        <option value="ADJUSTMENT" <?php echo set_select('transaction_type', 'ADJUSTMENT'); ?>>Adjustment</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="quantity">Quantity :</label><span class="req"> *</span>
                                                    <input type="number" class="form-control" id="quantity" name="quantity" 
                                                           value="<?php echo set_value('quantity'); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="unit_price">Unit Price (₹) :</label>
                                                    <input type="number" step="0.01" class="form-control" id="unit_price" name="unit_price" 
                                                           value="<?php echo set_value('unit_price', '0.00'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="transaction_date">Transaction Date :</label><span class="req"> *</span>
                                                    <input type="date" class="form-control" id="transaction_date" name="transaction_date" 
                                                           value="<?php echo set_value('transaction_date', date('Y-m-d')); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="reference_no">Reference No. :</label>
                                            <input type="text" class="form-control" id="reference_no" name="reference_no" 
                                                   value="<?php echo set_value('reference_no'); ?>"
                                                   placeholder="Purchase Order No., Invoice No., etc.">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="remarks">Remarks :</label>
                                            <textarea class="form-control" id="remarks" name="remarks" rows="3"><?php echo set_value('remarks'); ?></textarea>
                                        </div>
                                        
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-black">
                                                <i class="fa fa-save"></i> Save Transaction
                                            </button>
                                            <a href="<?php echo base_url('inventory/transactions'); ?>" class="btn btn-primary">
                                                <i class="fa fa-arrow-left"></i> Back to List
                                            </a>
                                            <a href="<?php echo base_url('inventory'); ?>" class="btn btn-success">
                                                <i class="fa fa-home"></i> Dashboard
                                            </a>
                                        </div>
                                    </form>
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
$(document).ready(function() {
    // Auto-fill unit price when item is selected
    $('#item_id').change(function() {
        var price = $(this).find(':selected').data('price');
        $('#unit_price').val(price);
    });
});
</script>
