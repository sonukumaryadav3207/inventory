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

    button.dt-button,
    div.dt-button,
    a.dt-button {
        line-height: 0.66em;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        line-height: 0.66em;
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
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory'); ?>">Inventory</a> <i class="fa fa-angle-right"></i> Categories</li>
</ol>

<div class="main_content">
    <div class="row">
        <div class="col-sm-12">
            <div class="" style="padding-bottom: 20px;">
                <section class="content">
                    <div class="row">
                        <!-- Create Category Form -->
                        <div class="col-sm-4">
                            <div class="box box-primary">
                                <div class="box-header with-border">
                                    <p class="box-title" style="font-weight: bold;">Create Category</p>
                                    <hr>
                                </div>
                                <div class="box-body">
                                    <?php if ($this->session->flashdata('success')): ?>
                                        <div class="alert alert-success alert-dismissible">
                                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                                            <?php echo $this->session->flashdata('success'); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($this->session->flashdata('error')): ?>
                                        <div class="alert alert-warning alert-dismissible">
                                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                                            <?php echo $this->session->flashdata('error'); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                                    <form id="createForm" action="<?php echo base_url('inventory/add_category'); ?>" method="post">
                                        <div class="form-group">
                                            <label>Category Name :</label><span class="req"> *</span>
                                            <input type="text" name="category_name" id="category_name" required="" 
                                                   class="form-control" autocomplete="off" 
                                                   style="text-transform: uppercase;"
                                                   value="<?php echo set_value('category_name'); ?>">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Category Code :</label><span class="req"> *</span>
                                            <input type="text" name="category_code" id="category_code" required="" 
                                                   class="form-control" autocomplete="off" 
                                                   style="text-transform: uppercase;"
                                                   value="<?php echo set_value('category_code'); ?>">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Description :</label>
                                            <textarea name="description" class="form-control" rows="3"><?php echo set_value('description'); ?></textarea>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>
                                                <input type="checkbox" name="is_active" value="1" 
                                                       <?php echo set_checkbox('is_active', '1', TRUE); ?>> Active
                                            </label>
                                        </div>
                                        
                                        <div class="form-group">
                                            <button class="btn btn-black pull-right" type="submit">
                                                <i class="fa fa-save"></i> Save
                                            </button>
                                            <a href="<?php echo base_url('inventory'); ?>" class="btn btn-success btn-sm">
                                                <i class="fa fa-home"></i> Dashboard
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Category List -->
                        <div class="col-sm-8">
                            <div class="box box-primary">
                                <div class="box-header with-border">
                                    <p class="box-title" style="font-weight: bold;">Category List</p>
                                    <hr>
                                </div>
                                <div class="box-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover table-bordered datatable">
                                            <thead>
                                                <tr>
                                                    <th class="thead-color">Category Code</th>
                                                    <th class="thead-color">Category Name</th>
                                                    <th class="thead-color">Description</th>
                                                    <th class="thead-color">Status</th>
                                                    <th class="thead-color">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($categories) && count($categories) > 0): ?>
                                                    <?php foreach ($categories as $category): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($category->category_code); ?></td>
                                                            <td><?php echo htmlspecialchars($category->category_name); ?></td>
                                                            <td><?php echo htmlspecialchars($category->description); ?></td>
                                                            <td>
                                                                <?php if ($category->is_active == 1): ?>
                                                                    <span class="label label-success">Active</span>
                                                                <?php else: ?>
                                                                    <span class="label label-default">Inactive</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <a href="javascript:void(0);" onclick="editCategory(<?php echo $category->id; ?>)" class="btn-xs btn-black">
                                                                    <i class="fa fa-edit"></i> Edit
                                                                </a>
                                                                <a href="<?php echo base_url('inventory/delete_category/' . $category->id); ?>"
                                                                    class="btn-xs btn-black"
                                                                    onclick="return confirm('Are you sure you want to delete this category?');">
                                                                    <i class="fa fa-trash"></i> Delete
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="5" class="text-center">No categories found</td>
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

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: #205dc1;color: white;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Edit Category</h4>
            </div>
            <form id="editForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    
                    <div id="edit_error_messages"></div>
                    
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label>Category Name :</label><span class="req"> *</span>
                                <input type="text" name="category_name" id="edit_category_name" required="" 
                                       class="form-control" autocomplete="off" 
                                       style="text-transform: uppercase;">
                            </div>
                            
                            <div class="form-group">
                                <label>Category Code :</label><span class="req"> *</span>
                                <input type="text" name="category_code" id="edit_category_code" required="" 
                                       class="form-control" autocomplete="off" 
                                       style="text-transform: uppercase;">
                            </div>
                            
                            <div class="form-group">
                                <label>Description :</label>
                                <textarea name="description" id="edit_description" 
                                          class="form-control" rows="3"></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>
                                    <input type="checkbox" name="is_active" id="edit_is_active" value="1"> Active
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save"></i> Update
                    </button>
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    // Initialize DataTable
    $('.datatable').DataTable({
        'paging': true,
        'lengthChange': false,
        'searching': true,
        'ordering': false,
        'info': true,
        'autoWidth': true
    });
});

// Edit Category Function
function editCategory(id) {
    $.ajax({
        url: "<?php echo base_url('inventory/get_category_by_id'); ?>",
        type: "POST",
        data: { id: id },
        dataType: 'json',
        beforeSend: function() {
            $('body').css('opacity', '0.5');
        },
        success: function(response) {
            $('body').css('opacity', '1.0');
            
            if(response) {
                $('#edit_id').val(response.id);
                $('#edit_category_name').val(response.category_name);
                $('#edit_category_code').val(response.category_code);
                $('#edit_description').val(response.description);
                
                if (response.is_active == 1) {
                    $('#edit_is_active').prop('checked', true);
                } else {
                    $('#edit_is_active').prop('checked', false);
                }
                
                $('#edit_error_messages').html('');
                $('#editModal').modal('show');
            } else {
                alert('Failed to load category data!');
            }
        },
        error: function() {
            $('body').css('opacity', '1.0');
            alert('Error connecting to server!');
        }
    });
}

// Submit Edit Form via AJAX
$('#editForm').on('submit', function(e) {
    e.preventDefault();
    
    $.ajax({
        url: "<?php echo base_url('inventory/edit_category'); ?>",
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        beforeSend: function() {
            $('body').css('opacity', '0.5');
        },
        success: function(response) {
            $('body').css('opacity', '1.0');
            
            if (response.status == 'success') {
                $('#editModal').modal('hide');
                location.reload();
            } else {
                $('#edit_error_messages').html(
                    '<div class="alert alert-danger alert-dismissible">' +
                    '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                    response.message + '</div>'
                );
            }
        },
        error: function() {
            $('body').css('opacity', '1.0');
            alert('Error updating category!');
        }
    });
});

// Clear modal when closed
$('#editModal').on('hidden.bs.modal', function () {
    $('#edit_error_messages').html('');
    $('#editForm')[0].reset();
});
</script>
