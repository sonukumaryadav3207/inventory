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
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory'); ?>">Inventory Dashboard</a> <i class="fa fa-angle-right"></i> Items</li>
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
                                            <p class="box-title" style="font-weight: bold;">Items List</p>
                                        </div>
                                        <div class="col-sm-6 text-right">
                                            <a href="<?php echo base_url('inventory'); ?>" class="btn btn-success btn-sm">
                                                <i class="fa fa-home"></i> Dashboard
                                            </a>
                                            <a href="<?php echo base_url('inventory/add_item'); ?>" class="btn btn-black btn-sm">
                                                <i class="fa fa-plus"></i> Add Item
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
                                                    <th class="thead-color">Item Code</th>
                                                    <th class="thead-color">Item Name</th>
                                                    <th class="thead-color">Category</th>
                                                    <th class="thead-color">Unit</th>
                                                    <th class="thead-color">Unit Price</th>
                                                    <th class="thead-color">Stock</th>
                                                    <th class="thead-color">Min Stock</th>
                                                    <th class="thead-color">Status</th>
                                                    <th class="thead-color">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (count($items) > 0): ?>
                                                    <?php foreach ($items as $item): ?>
                                                        <tr>
                                                            <td><?php echo $item->item_code; ?></td>
                                                            <td><strong><?php echo $item->item_name; ?></strong></td>
                                                            <td><?php echo $item->category_name; ?></td>
                                                            <td><?php echo $item->unit; ?></td>
                                                            <td>₹<?php echo number_format($item->unit_price, 2); ?></td>
                                                            <td>
                                                                <?php
                                                                $stock = $item->quantity_in_hand ?? 0;
                                                                if ($stock <= $item->minimum_stock):
                                                                ?>
                                                                    <span class="label label-danger"><?php echo $stock; ?></span>
                                                                <?php else: ?>
                                                                    <span class="label label-success"><?php echo $stock; ?></span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td><?php echo $item->minimum_stock; ?></td>
                                                            <td>
                                                                <?php if ($item->is_active == 1): ?>
                                                                    <span class="label label-success">Active</span>
                                                                <?php else: ?>
                                                                    <span class="label label-default">Inactive</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <a href="<?php echo base_url('inventory/edit_item/' . $item->id); ?>"
                                                                    class="btn-xs btn-black">
                                                                    <i class="fa fa-edit"></i> Edit
                                                                </a>
                                                                <a href="<?php echo base_url('inventory/delete_item/' . $item->id); ?>"
                                                                    class="btn-xs btn-black"
                                                                    onclick="return confirm('Are you sure you want to delete this item?');">
                                                                    <i class="fa fa-trash"></i> Delete
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="9" class="text-center">No items found</td>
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
    $(function() {
        $('.datatable').DataTable({
            'paging': true,
            'lengthChange': false,
            'searching': true,
            'ordering': true,
            'info': true,
            'autoWidth': true,
            'order': [
                [0, 'desc']
            ]
        });
    });
</script>