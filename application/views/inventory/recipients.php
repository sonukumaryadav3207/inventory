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
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory'); ?>">Inventory Dashboard</a> <i class="fa fa-angle-right"></i> Recipients</li>
</ol>

<div class="main_content">
    <div class="row">
        <div class="col-sm-12">
            <div class="" style="padding-bottom: 20px;">
                <section class="content">

                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <?php echo $this->session->flashdata('success'); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <?php echo $this->session->flashdata('error'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="box box-primary">
                                <div class="box-header with-border">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <p class="box-title" style="font-weight: bold;">Recipients List</p>
                                        </div>
                                        <div class="col-sm-6 text-right">
                                            <a href="<?php echo base_url('inventory'); ?>" class="btn btn-success btn-sm">
                                                <i class="fa fa-home"></i> Dashboard
                                            </a>
                                            <a href="<?php echo base_url('inventory/add_recipient'); ?>" class="btn btn-black btn-sm">
                                                <i class="fa fa-plus"></i> Add Recipient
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
                                                    <th class="thead-color">Name</th>
                                                    <th class="thead-color">Type</th>
                                                    <th class="thead-color">ID Number</th>
                                                    <th class="thead-color">Class/Dept</th>
                                                    <th class="thead-color">Contact</th>
                                                    <th class="thead-color">Email</th>
                                                    <th class="thead-color">Status</th>
                                                    <th class="thead-color">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (count($recipients) > 0): ?>
                                                    <?php foreach ($recipients as $recipient): ?>
                                                        <tr>
                                                            <td><strong><?php echo $recipient->recipient_name; ?></strong></td>
                                                            <td>
                                                                <?php
                                                                $label_class = 'label-primary';
                                                                if ($recipient->recipient_type == 'STUDENT') $label_class = 'label-info';
                                                                elseif ($recipient->recipient_type == 'TEACHER') $label_class = 'label-success';
                                                                elseif ($recipient->recipient_type == 'STAFF') $label_class = 'label-warning';
                                                                ?>
                                                                <span class="label <?php echo $label_class; ?>"><?php echo $recipient->recipient_type; ?></span>
                                                            </td>
                                                            <td><?php echo $recipient->recipient_id_number; ?></td>
                                                            <td>
                                                                <?php if ($recipient->class_section): ?>
                                                                    <?php echo $recipient->class_section; ?>
                                                                <?php elseif ($recipient->department): ?>
                                                                    <?php echo $recipient->department; ?>
                                                                <?php else: ?>
                                                                    -
                                                                <?php endif; ?>
                                                            </td>
                                                            <td><?php echo $recipient->contact_number; ?></td>
                                                            <td><?php echo $recipient->email; ?></td>
                                                            <td>
                                                                <?php if ($recipient->is_active == 1): ?>
                                                                    <span class="label label-success">Active</span>
                                                                <?php else: ?>
                                                                    <span class="label label-default">Inactive</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <a href="#" onclick="editFun(<?php echo $recipient->id; ?>)" class="btn-xs btn-black">
                                                                    <i class="fa fa-edit"></i> Edit
                                                                </a>
                                                                <a href="<?php echo base_url('inventory/delete_recipient/' . $recipient->id); ?>"
                                                                    class="btn-xs btn-black"
                                                                    onclick="return confirm('Are you sure you want to delete this recipient?');">
                                                                    <i class="fa fa-trash"></i> Delete
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="8" class="text-center">No recipients found</td>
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
<div class="modal fade" id="editModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: #205dc1;color: white;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Edit Recipient</h4>
            </div>
            <form id="editForm" method="post" action="<?php echo base_url('inventory/update_recipient'); ?>">
                <div class="modal-body">
                    <div class="row">
                        <input type="hidden" name="id" id="editID">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Recipient Type :</label><span class="req"> *</span>
                                <select class="form-control" id="edit_recipient_type" name="recipient_type" required>
                                    <option value="">Select Type</option>
                                    <option value="STUDENT">Student</option>
                                    <option value="TEACHER">Teacher</option>
                                    <option value="STAFF">Staff</option>
                                    <option value="DEPARTMENT">Department</option>
                                    <option value="OTHER">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Name :</label><span class="req"> *</span>
                                <input type="text" name="recipient_name" id="edit_recipient_name" required class="form-control" autocomplete="off" style="text-transform: uppercase;">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>ID Number / Roll No :</label>
                                <input type="text" name="recipient_id_number" id="edit_recipient_id_number" class="form-control" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group" id="edit_classField" style="display: none;">
                                <label>Class / Section :</label>
                                <input type="text" name="class_section" id="edit_class_section" class="form-control" autocomplete="off" style="text-transform: uppercase;">
                            </div>
                            <div class="form-group" id="edit_departmentField" style="display: none;">
                                <label>Department :</label>
                                <input type="text" name="department" id="edit_department" class="form-control" autocomplete="off" style="text-transform: uppercase;">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Contact Number :</label>
                                <input type="text" name="contact_number" id="edit_contact_number" class="form-control" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Email :</label>
                                <input type="email" name="email" id="edit_email" class="form-control" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label>
                                    <input type="checkbox" name="is_active" id="edit_is_active" value="1"> Active
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save</button>
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(function() {
        $('.datatable').DataTable({
            'paging': true,
            'lengthChange': false,
            'searching': true,
            'ordering': true,
            'info': true,
            'autoWidth': true
        });
    });

    // Show/hide fields based on recipient type in edit modal
    $('#edit_recipient_type').change(function() {
        var type = $(this).val();

        $('#edit_classField').hide();
        $('#edit_departmentField').hide();

        if (type == 'STUDENT') {
            $('#edit_classField').show();
        } else if (type == 'TEACHER' || type == 'STAFF' || type == 'DEPARTMENT') {
            $('#edit_departmentField').show();
        }
    });

    function editFun(id) {
        $('#editID').val(id);
        $.ajax({
            url: "<?php echo base_url('inventory/getSingleRecipient'); ?>",
            type: "POST",
            data: {
                id: id
            },
            dataType: 'json',
            beforeSend: function() {
                $('.loader').show();
                $('body').css('opacity', '0.5');
            },
            success: function(response) {
                $('.loader').hide();
                $('body').css('opacity', '1.0');
                $('#editModal').modal({
                    backdrop: 'static',
                    keyboard: false
                });
                $('#edit_recipient_type').val(response.recipient_type);
                $('#edit_recipient_name').val(response.recipient_name);
                $('#edit_recipient_id_number').val(response.recipient_id_number);
                $('#edit_class_section').val(response.class_section);
                $('#edit_department').val(response.department);
                $('#edit_contact_number').val(response.contact_number);
                $('#edit_email').val(response.email);

                if (response.is_active == 1) {
                    $('#edit_is_active').prop('checked', true);
                } else {
                    $('#edit_is_active').prop('checked', false);
                }

                // Trigger change to show/hide fields
                $('#edit_recipient_type').trigger('change');
            }
        });
    }
</script>