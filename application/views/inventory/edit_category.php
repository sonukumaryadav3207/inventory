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
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory'); ?>">Inventory Dashboard</a> <i class="fa fa-angle-right"></i></li>
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory/categories'); ?>">Categories</a> <i class="fa fa-angle-right"></i> Edit Category</li>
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
                                    <p class="box-title" style="font-weight: bold;">Edit Category</p><hr>
                                </div>
                                <div class="box-body">
                                    <?php if($this->session->flashdata('msg')): ?>
                                        <?php echo $this->session->flashdata('msg'); ?>
                                    <?php endif; ?>
                                    <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                                    
                                    <form id="editForm" action="<?php echo base_url('inventory/edit_category/'.$category->id); ?>" method="post">
                                        <input type="hidden" name="id" value="<?php echo $category->id; ?>">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="category_name">Category Name :</label><span class="req"> *</span>
                                                    <input type="text" class="form-control" id="category_name" name="category_name" 
                                                           value="<?php echo set_value('category_name', $category->category_name); ?>" required autocomplete="off" style="text-transform: uppercase;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="category_code">Category Code :</label><span class="req"> *</span>
                                                    <input type="text" class="form-control" id="category_code" name="category_code" 
                                                           value="<?php echo set_value('category_code', $category->category_code); ?>" required autocomplete="off" style="text-transform: uppercase;">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="description">Description :</label>
                                            <textarea class="form-control" id="description" name="description" rows="3"><?php echo set_value('description', $category->description); ?></textarea>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>
                                                <input type="checkbox" name="is_active" value="1" <?php echo ($category->is_active == 1) ? 'checked' : ''; ?>> Active
                                            </label>
                                        </div>
                                        
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-black">
                                                <i class="fa fa-save"></i> Update Category
                                            </button>
                                            <a href="<?php echo base_url('inventory/categories'); ?>" class="btn btn-primary">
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
    $('#editForm').validate({
        rules: {
            category_name: {
                required: true,
                remote: {
                    url: '<?php echo base_url('inventory/checkCategoryNameAtEdit'); ?>',
                    type: "post",
                    data: {
                        category_name: function() {
                            return $("#category_name").val();
                        },
                        id: function() {
                            return $("input[name='id']").val();
                        }
                    }
                }
            },
            category_code: {
                required: true,
                remote: {
                    url: '<?php echo base_url('inventory/checkCategoryCodeAtEdit'); ?>',
                    type: "post",
                    data: {
                        category_code: function() {
                            return $("#category_code").val();
                        },
                        id: function() {
                            return $("input[name='id']").val();
                        }
                    }
                }
            }
        },
        messages: {
            category_name: {
                remote: "Category name already exists"
            },
            category_code: {
                remote: "Category code already exists"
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
