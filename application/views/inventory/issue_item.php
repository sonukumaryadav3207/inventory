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
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory/issued_items'); ?>">Issued Items</a> <i class="fa fa-angle-right"></i> Issue Item</li>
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
                                    <p class="box-title" style="font-weight: bold;">Issue Item Information</p><hr>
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
                                    
                                    <form id="createForm" action="<?php echo base_url('inventory/issue_item'); ?>" method="post">
                                        <!-- Item Selection -->
                                        <h5 style="border-bottom: 2px solid #337ab7; padding-bottom: 5px; margin-bottom: 15px;">Item Selection</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="item_id">Select Item :</label><span class="req"> *</span>
                                                    <select class="form-control" id="item_id" name="item_id" required>
                                                        <option value="">Select Item</option>
                                                        <?php foreach($items as $item): ?>
                                                            <option value="<?php echo $item->id; ?>" 
                                                                    data-stock="<?php echo $item->quantity_in_hand; ?>"
                                                                    data-unit="<?php echo $item->unit; ?>"
                                                                    <?php echo set_select('item_id', $item->id); ?>>
                                                                <?php echo $item->item_code . ' - ' . $item->item_name . ' (Stock: ' . $item->quantity_in_hand . ')'; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="quantity">Quantity :</label><span class="req"> *</span>
                                                    <input type="number" class="form-control" id="quantity" name="quantity" 
                                                           value="<?php echo set_value('quantity'); ?>" required>
                                                    <small id="stockInfo" style="color: #666;"></small>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="issued_date">Issue Date :</label><span class="req"> *</span>
                                                    <input type="date" class="form-control" id="issued_date" name="issued_date" 
                                                           value="<?php echo set_value('issued_date', date('Y-m-d')); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Recipient Information -->
                                        <h5 style="border-bottom: 2px solid #337ab7; padding-bottom: 5px; margin-bottom: 15px; margin-top: 20px;">Recipient Information</h5>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="issued_to_type">Issue To :</label><span class="req"> *</span>
                                                    <select class="form-control" id="issued_to_type" name="issued_to_type" required>
                                                        <option value="">Select Type</option>
                                                        <option value="STUDENT" <?php echo set_select('issued_to_type', 'STUDENT'); ?>>Student</option>
                                                        <option value="TEACHER" <?php echo set_select('issued_to_type', 'TEACHER'); ?>>Teacher</option>
                                                        <option value="STAFF" <?php echo set_select('issued_to_type', 'STAFF'); ?>>Staff</option>
                                                        <option value="DEPARTMENT" <?php echo set_select('issued_to_type', 'DEPARTMENT'); ?>>Department</option>
                                                        <option value="OTHER" <?php echo set_select('issued_to_type', 'OTHER'); ?>>Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="issued_to_name">Name :</label><span class="req"> *</span>
                                                    <input type="text" class="form-control" id="issued_to_name" name="issued_to_name" 
                                                           value="<?php echo set_value('issued_to_name'); ?>" required autocomplete="off" style="text-transform: uppercase;">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="issued_to_id">ID Number / Roll No :</label>
                                                    <input type="text" class="form-control" id="issued_to_id" name="issued_to_id" 
                                                           value="<?php echo set_value('issued_to_id'); ?>" 
                                                           placeholder="Student ID / Employee ID">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group" id="classField" style="display: none;">
                                                    <label for="issued_to_class">Class / Section :</label>
                                                    <input type="text" class="form-control" id="issued_to_class" name="issued_to_class" 
                                                           value="<?php echo set_value('issued_to_class'); ?>" placeholder="e.g., 10-A" style="text-transform: uppercase;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group" id="departmentField" style="display: none;">
                                                    <label for="issued_to_department">Department :</label>
                                                    <input type="text" class="form-control" id="issued_to_department" name="issued_to_department" 
                                                           value="<?php echo set_value('issued_to_department'); ?>" placeholder="e.g., Science" style="text-transform: uppercase;">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Return and Purpose -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="expected_return_date">Expected Return Date :</label>
                                                    <input type="date" class="form-control" id="expected_return_date" name="expected_return_date" 
                                                           value="<?php echo set_value('expected_return_date'); ?>">
                                                    <small style="color: #666;">Leave blank if not returnable</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="purpose">Purpose :</label>
                                                    <input type="text" class="form-control" id="purpose" name="purpose" 
                                                           value="<?php echo set_value('purpose'); ?>" 
                                                           placeholder="e.g., Sports Day, Lab Practical, Class Activity">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="remarks">Remarks / Notes :</label>
                                            <textarea class="form-control" id="remarks" name="remarks" rows="2"><?php echo set_value('remarks'); ?></textarea>
                                        </div>
                                        
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-black">
                                                <i class="fa fa-share-square"></i> Issue Item
                                            </button>
                                            <a href="<?php echo base_url('inventory/issued_items'); ?>" class="btn btn-primary">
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
    // Show stock info when item is selected
    $('#item_id').change(function() {
        var stock = $(this).find(':selected').data('stock');
        var unit = $(this).find(':selected').data('unit');
        $('#stockInfo').text('Available: ' + stock + ' ' + unit);
    });
    
    // Show/hide fields based on recipient type
    $('#issued_to_type').change(function() {
        var type = $(this).val();
        
        $('#classField').hide();
        $('#departmentField').hide();
        
        if (type == 'STUDENT') {
            $('#classField').show();
        } else if (type == 'TEACHER' || type == 'STAFF' || type == 'DEPARTMENT') {
            $('#departmentField').show();
        }
    });
    
    // Trigger change on page load if value exists
    $('#issued_to_type').trigger('change');
});
</script>
