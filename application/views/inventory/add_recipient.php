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
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory/recipients'); ?>">Recipients</a> <i class="fa fa-angle-right"></i> Add Recipient</li>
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
                                    <p class="box-title" style="font-weight: bold;">Add New Recipient</p><hr>
                                </div>
                                <div class="box-body">
                                    <?php if($this->session->flashdata('msg')): ?>
                                        <?php echo $this->session->flashdata('msg'); ?>
                                    <?php endif; ?>
                                    <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                                    
                                    <form id="createForm" action="<?php echo base_url('inventory/add_recipient'); ?>" method="post">
                                        <h5 style="border-bottom: 2px solid #337ab7; padding-bottom: 5px; margin-bottom: 15px;">Basic Information</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="recipient_type">Recipient Type :</label><span class="req"> *</span>
                                                    <select class="form-control" id="recipient_type" name="recipient_type" required>
                                                        <option value="">Select Type</option>
                                                        <option value="STUDENT" <?php echo set_select('recipient_type', 'STUDENT'); ?>>Student</option>
                                                        <option value="TEACHER" <?php echo set_select('recipient_type', 'TEACHER'); ?>>Teacher</option>
                                                        <option value="STAFF" <?php echo set_select('recipient_type', 'STAFF'); ?>>Staff</option>
                                                        <option value="DEPARTMENT" <?php echo set_select('recipient_type', 'DEPARTMENT'); ?>>Department</option>
                                                        <option value="OTHER" <?php echo set_select('recipient_type', 'OTHER'); ?>>Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="recipient_name">Name :</label><span class="req"> *</span>
                                                    <input type="text" class="form-control" id="recipient_name" name="recipient_name" 
                                                           value="<?php echo set_value('recipient_name'); ?>" required autocomplete="off" style="text-transform: uppercase;">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="recipient_id_number">ID Number / Roll No :</label>
                                                    <input type="text" class="form-control" id="recipient_id_number" name="recipient_id_number" 
                                                           value="<?php echo set_value('recipient_id_number'); ?>" 
                                                           placeholder="Student ID / Employee ID" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group" id="classField" style="display: none;">
                                                    <label for="class_section">Class / Section :</label>
                                                    <input type="text" class="form-control" id="class_section" name="class_section" 
                                                           value="<?php echo set_value('class_section'); ?>" 
                                                           placeholder="e.g., 10-A" autocomplete="off" style="text-transform: uppercase;">
                                                </div>
                                                <div class="form-group" id="departmentField" style="display: none;">
                                                    <label for="department">Department :</label>
                                                    <input type="text" class="form-control" id="department" name="department" 
                                                           value="<?php echo set_value('department'); ?>" 
                                                           placeholder="e.g., Science" autocomplete="off" style="text-transform: uppercase;">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <h5 style="border-bottom: 2px solid #337ab7; padding-bottom: 5px; margin-bottom: 15px; margin-top: 20px;">Contact Information</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="contact_number">Contact Number :</label>
                                                    <input type="text" class="form-control" id="contact_number" name="contact_number" 
                                                           value="<?php echo set_value('contact_number'); ?>" 
                                                           placeholder="10-digit mobile number" autocomplete="off" maxlength="10">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="email">Email :</label>
                                                    <input type="email" class="form-control" id="email" name="email" 
                                                           value="<?php echo set_value('email'); ?>" 
                                                           placeholder="example@email.com" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>
                                                <input type="checkbox" name="is_active" value="1" checked> Active
                                            </label>
                                        </div>
                                        
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-black">
                                                <i class="fa fa-save"></i> Save Recipient
                                            </button>
                                            <a href="<?php echo base_url('inventory/recipients'); ?>" class="btn btn-primary">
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
    // Show/hide fields based on recipient type
    $('#recipient_type').change(function() {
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
    $('#recipient_type').trigger('change');
    
    // Validation
    $('#createForm').validate({
        rules: {
            recipient_name: {
                required: true
            },
            recipient_type: {
                required: true
            },
            contact_number: {
                digits: true,
                minlength: 10,
                maxlength: 10
            },
            email: {
                email: true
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
