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
.filter-box {
    background: #f4f4f4;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 5px;
}
</style>

<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory'); ?>">Inventory Dashboard</a> <i class="fa fa-angle-right"></i></li>
    <li class="breadcrumb-item"><a href="<?php echo base_url('inventory/reports'); ?>">Reports</a> <i class="fa fa-angle-right"></i> Issued Items Report</li>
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
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <p class="box-title" style="font-weight: bold;">Issued Items Report</p>
                                        </div>
                                        <div class="col-sm-6 text-right">
                                            <a href="<?php echo base_url('inventory/reports'); ?>" class="btn btn-primary btn-sm">
                                                <i class="fa fa-arrow-left"></i> Back to Reports
                                            </a>
                                            <button onclick="window.print()" class="btn btn-black btn-sm">
                                                <i class="fa fa-print"></i> Print
                                            </button>
                                        </div>
                                    </div>
                                    <hr>
                                </div>
                                <div class="box-body">
                                    <!-- Filters -->
                                    <div class="filter-box">
                                        <form method="get" action="<?php echo base_url('inventory/issued_report'); ?>">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Filter by Status:</label>
                                                        <select class="form-control" name="status">
                                                            <option value="">All Status</option>
                                                            <option value="ISSUED" <?php echo ($this->input->get('status') == 'ISSUED') ? 'selected' : ''; ?>>Issued</option>
                                                            <option value="PARTIALLY_RETURNED" <?php echo ($this->input->get('status') == 'PARTIALLY_RETURNED') ? 'selected' : ''; ?>>Partially Returned</option>
                                                            <option value="RETURNED" <?php echo ($this->input->get('status') == 'RETURNED') ? 'selected' : ''; ?>>Returned</option>
                                                            <option value="LOST" <?php echo ($this->input->get('status') == 'LOST') ? 'selected' : ''; ?>>Lost</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Filter by Recipient Type:</label>
                                                        <select class="form-control" name="type">
                                                            <option value="">All Types</option>
                                                            <option value="STUDENT" <?php echo ($this->input->get('type') == 'STUDENT') ? 'selected' : ''; ?>>Student</option>
                                                            <option value="TEACHER" <?php echo ($this->input->get('type') == 'TEACHER') ? 'selected' : ''; ?>>Teacher</option>
                                                            <option value="STAFF" <?php echo ($this->input->get('type') == 'STAFF') ? 'selected' : ''; ?>>Staff</option>
                                                            <option value="DEPARTMENT" <?php echo ($this->input->get('type') == 'DEPARTMENT') ? 'selected' : ''; ?>>Department</option>
                                                            <option value="OTHER" <?php echo ($this->input->get('type') == 'OTHER') ? 'selected' : ''; ?>>Other</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>&nbsp;</label><br>
                                                        <button type="submit" class="btn btn-black">
                                                            <i class="fa fa-filter"></i> Apply Filter
                                                        </button>
                                                        <a href="<?php echo base_url('inventory/issued_report'); ?>" class="btn btn-default">
                                                            <i class="fa fa-redo"></i> Reset
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- Report Table -->
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover table-bordered datatable">
                                            <thead>
                                                <tr>
                                                    <th class="thead-color">Issue Code</th>
                                                    <th class="thead-color">Issue Date</th>
                                                    <th class="thead-color">Item Code</th>
                                                    <th class="thead-color">Item Name</th>
                                                    <th class="thead-color">Issued To</th>
                                                    <th class="thead-color">Type</th>
                                                    <th class="thead-color">Class/Dept</th>
                                                    <th class="thead-color">Qty Issued</th>
                                                    <th class="thead-color">Qty Returned</th>
                                                    <th class="thead-color">Pending</th>
                                                    <th class="thead-color">Expected Return</th>
                                                    <th class="thead-color">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(count($issued_items) > 0): ?>
                                                    <?php foreach($issued_items as $item): ?>
                                                    <tr>
                                                        <td><?php echo $item->issue_code; ?></td>
                                                        <td><?php echo date('d-M-Y', strtotime($item->issued_date)); ?></td>
                                                        <td><?php echo $item->item_code; ?></td>
                                                        <td><strong><?php echo $item->item_name; ?></strong></td>
                                                        <td><?php echo $item->issued_to_name; ?></td>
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
                                                            <?php if($item->issued_to_class): ?>
                                                                <?php echo $item->issued_to_class; ?>
                                                            <?php elseif($item->issued_to_department): ?>
                                                                <?php echo $item->issued_to_department; ?>
                                                            <?php else: ?>
                                                                -
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?php echo $item->quantity; ?></td>
                                                        <td><?php echo $item->return_quantity; ?></td>
                                                        <td>
                                                            <?php 
                                                            $pending = $item->quantity - $item->return_quantity;
                                                            if($pending > 0): ?>
                                                                <span class="label label-warning"><?php echo $pending; ?></span>
                                                            <?php else: ?>
                                                                <span class="label label-success">0</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if($item->expected_return_date): ?>
                                                                <?php 
                                                                $return_date = strtotime($item->expected_return_date);
                                                                $today = strtotime(date('Y-m-d'));
                                                                $is_overdue = ($return_date < $today && $item->issue_status != 'RETURNED');
                                                                ?>
                                                                <span style="<?php echo $is_overdue ? 'color: red; font-weight: bold;' : ''; ?>">
                                                                    <?php echo date('d-M-Y', $return_date); ?>
                                                                    <?php if($is_overdue): ?>
                                                                        <i class="fa fa-exclamation-circle"></i>
                                                                    <?php endif; ?>
                                                                </span>
                                                            <?php else: ?>
                                                                N/A
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if($item->issue_status == 'ISSUED'): ?>
                                                                <span class="label label-warning">ISSUED</span>
                                                            <?php elseif($item->issue_status == 'PARTIALLY_RETURNED'): ?>
                                                                <span class="label label-info">PARTIAL</span>
                                                            <?php elseif($item->issue_status == 'RETURNED'): ?>
                                                                <span class="label label-success">RETURNED</span>
                                                            <?php else: ?>
                                                                <span class="label label-danger">LOST</span>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="12" class="text-center">No issued items found for selected criteria</td>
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
        'lengthChange': true,
        'searching': true,
        'ordering': true,
        'info': true,
        'autoWidth': true,
        'pageLength': 25,
        'order': [[ 1, 'desc' ]]
    });
});
</script>
