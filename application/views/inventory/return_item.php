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
.info-table th {
    width: 40%;
    font-weight: 600;
}
</style>

<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory'); ?>">Inventory Dashboard</a> <i class="fa fa-angle-right"></i></li>
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory/issued_items'); ?>">Issued Items</a> <i class="fa fa-angle-right"></i> Return Item</li>
</ol>

<div class="main_content">
    <div class="row">
        <div class="col-sm-12">
            <div class="" style="padding-bottom: 20px;">
                <section class="content">
                    <div class="row">
                        <!-- Issue Details -->
                        <div class="col-md-5">
                            <div class="box box-info">
                                <div class="box-header with-border" style="background: #00c0ef; color: white;">
                                    <p class="box-title" style="font-weight: bold;">Issue Details</p><hr style="border-color: white;">
                                </div>
                                <div class="box-body">
                                    <table class="table table-bordered info-table">
                                        <tr>
                                            <th>Issue Code:</th>
                                            <td><?php echo $issued_item->issue_code; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Item:</th>
                                            <td><?php echo $issued_item->item_name; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Issued To:</th>
                                            <td><?php echo $issued_item->issued_to_name; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Issued Quantity:</th>
                                            <td><strong><?php echo $issued_item->quantity . ' ' . $issued_item->unit; ?></strong></td>
                                        </tr>
                                        <tr>
                                            <th>Already Returned:</th>
                                            <td><strong style="color: green;"><?php echo $issued_item->return_quantity . ' ' . $issued_item->unit; ?></strong></td>
                                        </tr>
                                        <tr>
                                            <th>Pending:</th>
                                            <td><strong style="color: red;"><?php echo ($issued_item->quantity - $issued_item->return_quantity) . ' ' . $issued_item->unit; ?></strong></td>
                                        </tr>
                                        <tr>
                                            <th>Issue Date:</th>
                                            <td><?php echo date('d-M-Y', strtotime($issued_item->issued_date)); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Return Form -->
                        <div class="col-md-7">
                            <div class="box box-success">
                                <div class="box-header with-border" style="background: #00a65a; color: white;">
                                    <p class="box-title" style="font-weight: bold;">Return Information</p><hr style="border-color: white;">
                                </div>
                                <div class="box-body">
                                    <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                                    
                                    <?php if($this->session->flashdata('error')): ?>
                                        <div class="alert alert-danger alert-dismissible">
                                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                            <?php echo $this->session->flashdata('error'); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <form id="returnForm" method="post" action="<?php echo base_url('inventory/return_item/'.$issued_item->id); ?>">
                                        <div class="form-group">
                                            <label for="return_quantity">Return Quantity :</label><span class="req"> *</span>
                                            <input type="number" class="form-control" id="return_quantity" name="return_quantity" 
                                                   max="<?php echo ($issued_item->quantity - $issued_item->return_quantity); ?>" 
                                                   value="<?php echo set_value('return_quantity'); ?>" required>
                                            <small style="color: #666;">
                                                Maximum: <?php echo ($issued_item->quantity - $issued_item->return_quantity); ?> <?php echo $issued_item->unit; ?>
                                            </small>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="return_date">Return Date :</label><span class="req"> *</span>
                                            <input type="date" class="form-control" id="return_date" name="return_date" 
                                                   value="<?php echo set_value('return_date', date('Y-m-d')); ?>" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="return_condition">Return Condition :</label><span class="req"> *</span>
                                            <select class="form-control" id="return_condition" name="return_condition" required>
                                                <option value="">Select Condition</option>
                                                <option value="GOOD" <?php echo set_select('return_condition', 'GOOD'); ?>>Good Condition</option>
                                                <option value="DAMAGED" <?php echo set_select('return_condition', 'DAMAGED'); ?>>Damaged</option>
                                                <option value="LOST" <?php echo set_select('return_condition', 'LOST'); ?>>Lost</option>
                                            </select>
                                            <small style="color: #666;">
                                                Note: Only items in GOOD condition will be added back to stock
                                            </small>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="remarks">Remarks / Notes :</label>
                                            <textarea class="form-control" id="remarks" name="remarks" rows="3"><?php echo set_value('remarks'); ?></textarea>
                                        </div>
                                        
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-black">
                                                <i class="fa fa-check"></i> Record Return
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
$(document).ready(function () {
    $('#returnForm').validate({
        rules: {
            return_quantity: {
                required: true,
                number: true,
                min: 1,
                max: <?php echo ($issued_item->quantity - $issued_item->return_quantity); ?>
            },
            return_date: {
                required: true
            },
            return_condition: {
                required: true
            }
        },
        messages: {
            return_quantity: {
                max: "Cannot exceed pending quantity"
            }
        },
        submitHandler: function (form) {
            if ($(form).valid()) 
                form.submit(); 
            return false;
        }
    });
});
</script>
