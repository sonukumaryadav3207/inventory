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
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory/items'); ?>">Items</a> <i class="fa fa-angle-right"></i> Edit Item</li>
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
                                    <p class="box-title" style="font-weight: bold;">Edit Item</p><hr>
                                </div>
                                <div class="box-body">
                                    <?php if($this->session->flashdata('msg')): ?>
                                        <?php echo $this->session->flashdata('msg'); ?>
                                    <?php endif; ?>
                                    <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                                    
                                    <form id="editForm" action="<?php echo base_url('inventory/edit_item/'.$item->id); ?>" method="post">
                                        <input type="hidden" name="id" value="<?php echo $item->id; ?>">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="item_name">Item Name :</label><span class="req"> *</span>
                                                    <input type="text" class="form-control" id="item_name" name="item_name" 
                                                           value="<?php echo set_value('item_name', $item->item_name); ?>" required autocomplete="off" style="text-transform: uppercase;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="item_code">Item Code :</label><span class="req"> *</span>
                                                    <input type="text" class="form-control" id="item_code" name="item_code" 
                                                           value="<?php echo set_value('item_code', $item->item_code); ?>" required autocomplete="off" style="text-transform: uppercase;">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="category_id">Category :</label><span class="req"> *</span>
                                                    <select class="form-control" id="category_id" name="category_id" required>
                                                        <option value="">Select Category</option>
                                                        <?php foreach($categories as $category): ?>
                                                            <option value="<?php echo $category->id; ?>" 
                                                                <?php echo ($item->category_id == $category->id) ? 'selected' : ''; ?>>
                                                                <?php echo $category->category_name; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="unit">Unit :</label>
                                                    <select class="form-control" id="unit" name="unit">
                                                        <option value="Pcs" <?php echo ($item->unit == 'Pcs') ? 'selected' : ''; ?>>Pieces (Pcs)</option>
                                                        <option value="Box" <?php echo ($item->unit == 'Box') ? 'selected' : ''; ?>>Box</option>
                                                        <option value="Kg" <?php echo ($item->unit == 'Kg') ? 'selected' : ''; ?>>Kilogram (Kg)</option>
                                                        <option value="Ltr" <?php echo ($item->unit == 'Ltr') ? 'selected' : ''; ?>>Liter (Ltr)</option>
                                                        <option value="Set" <?php echo ($item->unit == 'Set') ? 'selected' : ''; ?>>Set</option>
                                                        <option value="Pack" <?php echo ($item->unit == 'Pack') ? 'selected' : ''; ?>>Pack</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="description">Description :</label>
                                            <textarea class="form-control" id="description" name="description" rows="3"><?php echo set_value('description', $item->description); ?></textarea>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="unit_price">Unit Price (₹) :</label>
                                                    <input type="number" step="0.01" class="form-control" id="unit_price" name="unit_price" 
                                                           value="<?php echo set_value('unit_price', $item->unit_price); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="minimum_stock">Minimum Stock :</label>
                                                    <input type="number" class="form-control" id="minimum_stock" name="minimum_stock" 
                                                           value="<?php echo set_value('minimum_stock', $item->minimum_stock); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="reorder_level">Reorder Level :</label>
                                                    <input type="number" class="form-control" id="reorder_level" name="reorder_level" 
                                                           value="<?php echo set_value('reorder_level', $item->reorder_level); ?>">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>
                                                <input type="checkbox" name="is_active" value="1" <?php echo ($item->is_active == 1) ? 'checked' : ''; ?>> Active
                                            </label>
                                        </div>
                                        
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-black">
                                                <i class="fa fa-save"></i> Update Item
                                            </button>
                                            <a href="<?php echo base_url('inventory/items'); ?>" class="btn btn-primary">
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
            item_name: {
                required: true
            },
            item_code: {
                required: true,
                remote: {
                    url: '<?php echo base_url('inventory/checkItemCodeAtEdit'); ?>',
                    type: "post",
                    data: {
                        item_code: function() {
                            return $("#item_code").val();
                        },
                        id: function() {
                            return $("input[name='id']").val();
                        }
                    }
                }
            },
            category_id: {
                required: true
            }
        },
        messages: {
            item_code: {
                remote: "Item code already exists"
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
