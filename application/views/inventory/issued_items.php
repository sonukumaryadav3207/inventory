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
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory'); ?>">Inventory Dashboard</a> <i class="fa fa-angle-right"></i> Issued Items</li>
</ol>

<div class="main_content">
    <div class="row">
        <div class="col-sm-12">
            <div class="" style="padding-bottom: 20px;">
                <section class="content">
                    
                    <?php if($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <?php echo $this->session->flashdata('success'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($this->session->flashdata('error')): ?>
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
                                            <p class="box-title" style="font-weight: bold;">Issued Items List</p>
                                        </div>
                                        <div class="col-sm-6 text-right">
                                            <a href="<?php echo base_url('inventory'); ?>" class="btn btn-success btn-sm">
                                                <i class="fa fa-home"></i> Dashboard
                                            </a>
                                            <a href="<?php echo base_url('inventory/issue_item'); ?>" class="btn btn-black btn-sm">
                                                <i class="fa fa-share-square"></i> Issue Item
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
                                                    <th class="thead-color">Issue Code</th>
                                                    <th class="thead-color">Item</th>
                                                    <th class="thead-color">Issued To</th>
                                                    <th class="thead-color">Type</th>
                                                    <th class="thead-color">Quantity</th>
                                                    <th class="thead-color">Issue Date</th>
                                                    <th class="thead-color">Return Date</th>
                                                    <th class="thead-color">Status</th>
                                                    <th class="thead-color">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(count($issued_items) > 0): ?>
                                                    <?php foreach($issued_items as $item): ?>
                                                    <tr>
                                                        <td><?php echo $item->issue_code; ?></td>
                                                        <td>
                                                            <strong><?php echo $item->item_name; ?></strong><br>
                                                            <small><?php echo $item->item_code; ?></small>
                                                        </td>
                                                        <td>
                                                            <strong><?php echo $item->issued_to_name; ?></strong><br>
                                                            <?php if($item->issued_to_class): ?>
                                                                <small>Class: <?php echo $item->issued_to_class; ?></small>
                                                            <?php endif; ?>
                                                            <?php if($item->issued_to_department): ?>
                                                                <small>Dept: <?php echo $item->issued_to_department; ?></small>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php 
                                                            $label_class = 'label-primary';
                                                            if($item->issued_to_type == 'STUDENT') $label_class = 'label-info';
                                                            elseif($item->issued_to_type == 'TEACHER') $label_class = 'label-success';
                                                            elseif($item->issued_to_type == 'STAFF') $label_class = 'label-warning';
                                                            ?>
                                                            <span class="label <?php echo $label_class; ?>"><?php echo $item->issued_to_type; ?></span>
                                                        </td>
                                                        <td>
                                                            Issued: <strong><?php echo $item->quantity; ?></strong><br>
                                                            <?php if($item->return_quantity > 0): ?>
                                                                <small style="color: green;">Returned: <?php echo $item->return_quantity; ?></small>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?php echo date('d-M-Y', strtotime($item->issued_date)); ?></td>
                                                        <td>
                                                            <?php if($item->expected_return_date): ?>
                                                                <?php echo date('d-M-Y', strtotime($item->expected_return_date)); ?>
                                                            <?php else: ?>
                                                                <span style="color: #999;">N/A</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if($item->issue_status == 'ISSUED'): ?>
                                                                <span class="label label-warning">ISSUED</span>
                                                            <?php elseif($item->issue_status == 'RETURNED'): ?>
                                                                <span class="label label-success">RETURNED</span>
                                                            <?php elseif($item->issue_status == 'PARTIALLY_RETURNED'): ?>
                                                                <span class="label label-info">PARTIAL</span>
                                                            <?php else: ?>
                                                                <span class="label label-danger">LOST</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <a href="<?php echo base_url('inventory/view_issue_details/'.$item->id); ?>" 
                                                               class="btn-xs btn-black" title="View Details">
                                                                <i class="fa fa-eye"></i> View
                                                            </a>
                                                            <?php if($item->issue_status != 'RETURNED'): ?>
                                                                <a href="<?php echo base_url('inventory/return_item/'.$item->id); ?>" 
                                                                   class="btn-xs btn-black" title="Return Item">
                                                                    <i class="fa fa-undo"></i> Return
                                                                </a>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="9" class="text-center">No issued items found</td>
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
$(function () {
    $('.datatable').DataTable({
        'paging': true,
        'lengthChange': false,
        'searching': true,
        'ordering': true,
        'info': true,
        'autoWidth': true,
        'order': [[ 0, 'desc' ]]
    });
});
</script>
