<style type="text/css">
    .table>thead>tr>th,
    .table>tbody>tr>th,
    .table>tfoot>tr>th,
    .table>thead>tr>td,
    .table>tbody>tr>td,
    .table>tfoot>tr>td {
        color: black;
        padding: 5px !important;
        font-size: 12px;
    }

    .thead-color {
        background: #337ab7 !important;
        color: white !important;
    }

    .main_content {
        padding-left: 25px !important;
        background-color: white !important;
        border-top: 3px solid #5785c3 !important;
        padding-top: 10px !important;
    }

    @media screen and (max-width: 600px) {
        .main_content {
            padding-left: 0px !important;
            background-color: white !important;
            border-top: 3px solid #5785c3 !important;
            padding-top: 10px !important;
        }
    }
</style>

<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory'); ?>">Inventory Dashboard</a> <i class="fa fa-angle-right"></i></li>
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory/items'); ?>">Items</a> <i class="fa fa-angle-right"></i> Add Item</li>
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
                                    <p class="box-title" style="font-weight: bold;">Add New Item</p>
                                    <hr>
                                </div>
                                <div class="box-body">
                                    <?php if ($this->session->flashdata('msg')): ?>
                                        <?php echo $this->session->flashdata('msg'); ?>
                                    <?php endif; ?>
                                    <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                                    <form id="createForm" action="<?php echo base_url('inventory/add_item'); ?>" method="post">
                                        <div class="row">

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="category_id">Category :</label><span class="req"> *</span>
                                                    <select class="form-control" id="category_id" name="category_id" required>
                                                        <option value="">Select Category</option>
                                                        <?php foreach ($categories as $category): ?>
                                                            <option value="<?php echo $category->id; ?>" 
                                                                    data-category-code="<?php echo $category->category_code; ?>"
                                                                    <?php echo set_select('category_id', $category->id); ?>>
                                                                <?php echo $category->category_name; ?> (<?php echo $category->category_code; ?>)
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="item_code">Item Code :</label><span class="req"> *</span>
                                                    <input type="text" class="form-control" id="item_code" name="item_code"
                                                        value="<?php echo set_value('item_code'); ?>" required autocomplete="off" 
                                                        style="text-transform: uppercase;" readonly>
                                                    <small class="text-muted">Auto-generated based on category (e.g., LAB-001)</small>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="item_name">Item Name :</label><span class="req"> *</span>
                                                    <input type="text" class="form-control" id="item_name" name="item_name"
                                                        value="<?php echo set_value('item_name'); ?>" required autocomplete="off" 
                                                        style="text-transform: uppercase;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="unit">Unit :</label>
                                                    <select class="form-control" id="unit" name="unit">
                                                        <option value="Pcs">Pieces (Pcs)</option>
                                                        <option value="Box">Box</option>
                                                        <option value="Kg">Kilogram (Kg)</option>
                                                        <option value="Ltr">Liter (Ltr)</option>
                                                        <option value="Set">Set</option>
                                                        <option value="Pack">Pack</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="description">Description :</label>
                                            <textarea class="form-control" id="description" name="description" rows="3"><?php echo set_value('description'); ?></textarea>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="unit_price">Unit Price (₹) :</label>
                                                    <input type="number" step="0.01" class="form-control" id="unit_price" name="unit_price"
                                                        value="<?php echo set_value('unit_price', '0.00'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="minimum_stock">Minimum Stock :</label>
                                                    <input type="number" class="form-control" id="minimum_stock" name="minimum_stock"
                                                        value="<?php echo set_value('minimum_stock', '10'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="reorder_level">Reorder Level :</label>
                                                    <input type="number" class="form-control" id="reorder_level" name="reorder_level"
                                                        value="<?php echo set_value('reorder_level', '20'); ?>">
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
                                                <i class="fa fa-save"></i> Save Item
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
    $(document).ready(function() {
        
        // Auto-populate item code when category is selected
        $('#category_id').on('change', function() {
            var categoryCode = $(this).find('option:selected').data('category-code');
            
            if (categoryCode) {
                // Get next item number for this category via AJAX
                $.ajax({
                    url: '<?php echo base_url('inventory/get_next_item_code'); ?>',
                    type: 'POST',
                    data: { category_code: categoryCode },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#item_code').val(response.item_code);
                            $('#item_code').prop('readonly', false);
                        }
                    },
                    error: function() {
                        // Fallback: Just set category code with -001
                        $('#item_code').val(categoryCode + '-001');
                        $('#item_code').prop('readonly', false);
                    }
                });
            } else {
                $('#item_code').val('');
                $('#item_code').prop('readonly', true);
            }
        });
        
        // Form validation
        $('#createForm').validate({
            rules: {
                item_name: {
                    required: true
                },
                item_code: {
                    required: true,
                    remote: {
                        url: '<?php echo base_url('inventory/checkItemCode'); ?>',
                        type: "post",
                        data: {
                            item_code: function() {
                                return $("#item_code").val();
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
            submitHandler: function(form) {
                if ($(form).valid())
                    form.submit();
                return false;
            }
        });
    });
</script>
