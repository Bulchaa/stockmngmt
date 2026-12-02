<?php
$this->load->view('templates/partials/page_start', array(
	'pt_eyebrow'     => 'Insights',
	'pt_title'       => 'Sales',
	'pt_small'       => 'Report',
	'pt_description' => 'Filter sales by date range, review the totals and export the report data.',
	'pt_breadcrumb'  => array(
		'Home'         => base_url('dashboard'),
		'Sales Report' => NULL,
	),
));
?>

<div class="box">
	<?php $this->load->view('templates/partials/card_head', array(
		'ct_title'    => 'Filter by date',
		'ct_subtitle' => 'Leave both dates empty to include every sale',
	)); ?>
	<div class="box-body">
		<form action="<?php echo base_url('reports/sales') ?>" method="POST" autocomplete="off" class="grid grid-cols-1 gap-4 md:grid-cols-12">
			<div class="md:col-span-5">
				<label for="datepicker_1" class="mb-1.5 block text-sm font-semibold text-slate-700">From</label>
				<div class="input-group date">
					<div class="input-group-addon">
						<i class="fa fa-calendar"></i>
					</div>
					<input type="date" class="form-control datepicker pull-right" id="datepicker_1" name="date_from" value="<?php if(isset($_POST["date_from"])){ echo $_POST["date_from"]; }  ?>">
				</div>
			</div>
			<div class="md:col-span-5">
				<label for="datepicker_2" class="mb-1.5 block text-sm font-semibold text-slate-700">To</label>
				<div class="input-group date">
					<div class="input-group-addon">
						<i class="fa fa-calendar"></i>
					</div>
					<input type="date" class="form-control datepicker pull-right" id="datepicker_2" name="date_to" value="<?php if(isset($_POST["date_to"])){ echo $_POST["date_to"]; }  ?>">
				</div>
			</div>
			<div class="flex items-end md:col-span-2">
				<div class="w-full text-center">
					<button type="submit" class="btn btn-success" name="btnDateFilter" value="Filter By Date">Filter By Date</button>
				</div>
			</div>
		</form>
	</div>
</div>

<div class="box">
	<?php $this->load->view('templates/partials/card_head', array(
		'ct_title'    => 'Summary',
		'ct_subtitle' => 'Totals for the selected period',
	)); ?>
	<div class="box-body">
		<div class="grid grid-cols-1 gap-5 md:grid-cols-3">

			<div class="info-box">
				<span class="info-box-icon bg-red"><i class="fa fa-files-o"></i></span>

				<div class="info-box-content">
					<span class="info-box-text">የጠቅለላ ትዕዘዛ ዋጋ/Total Order Price</span>
					<span class="info-box-number">
						<?php
						$totalsum = array();
						if (is_array($total)) {
							foreach ($total as $k => $v) {
								$totalsum[] = $v['total_amount'];
							}
						}
						echo array_sum($totalsum);
						?>
						Birr</span>
				</div>
			</div>

			<div class="info-box">
				<span class="info-box-icon bg-green"><i class="fa fa-usd"></i></span>

				<div class="info-box-content">
					<span class="info-box-text">Paid Total/የተከፈለ ብር</span>
					<span class="info-box-number">
						<?php
						$totalsum2 = array();
						if (is_array($total)) {
							foreach ($total as $k => $v) {
								$totalsum2[] = $v['paid_amount'];
							}
						}
						echo array_sum($totalsum2);
						?>
						Birr</span>
				</div>
			</div>

			<div class="info-box">
				<span class="info-box-icon bg-yellow"><i class="fa fa-usd"></i></span>

				<div class="info-box-content">
					<span class="info-box-text">Due Amount/ቅሪ ብር</span>
					<span class="info-box-number">
						<?php
						$totalsum3 = array();
						if (is_array($total)) {
							foreach ($total as $k => $v) {
								$totalsum3[] = $v['due_amount'];
							}
						}
						echo array_sum($totalsum3);
						?>
						Birr
					</span>
				</div>
			</div>

		</div>
	</div>
</div>

<div class="box">
	<?php
	$pt_sales_title = isset($_POST["btnDateFilter"])
		? "From " . $_POST["date_from"] . " to " . $_POST["date_to"]
		: 'All Sales Report';
	$this->load->view('templates/partials/card_head', array(
		'ct_title'    => $pt_sales_title,
		'ct_subtitle' => 'Every sale in the selected period',
	));
	?>
	<div class="box-body">

		<table class="table table-striped">
			<thead>
			<tr>
				<th>Bill no</th>
				<th>Customer Name</th>
				<th>Customer Types</th>
				<th>Date Time</th>
				<th>Total Amount</th>
				<th>Paid Amount</th>
				<th>Due Amount</th>
				<th>Paid status</th>
				 <th>Payment Types</th>
				<?php if(in_array('updateOrder', $user_permission) || in_array('viewOrder', $user_permission) || in_array('deleteOrder', $user_permission)): ?>

				<?php endif; ?>
			</tr> </thead>

			<tbody>
				<?php
				if($user_data): ?>
					<?php foreach ($user_data as $key => $value):
						$date = date('d-m-Y', $value['payment_info']['datetime']);
						$time = date('h:i a', $value['payment_info']['datetime']);
						$date_time = $date . ' ' . $time;

						$customer = '';
						if ($value['payment_info']['customer_types'] == 2) {
							$users_data = $this->model_customers->getCustomerData($value['payment_info']['customer_name']);
							$customer = (is_array($users_data) && isset($users_data['username']))
								? $users_data['username'] . '/' . (isset($users_data['oname']) ? $users_data['oname'] : '')
								: $value['payment_info']['customer_name'];
						}
						else {
							$orders_data = $this->model_orders->getOrdersData($value['payment_info']['order_no']);
							$customer = (is_array($orders_data) && isset($orders_data['customer_name']))
								? $orders_data['customer_name']
								: $value['payment_info']['customer_name'];
						}

						$customer_type_label = '';
						if($value['payment_info']['customer_types'] == 2) {
							$customer_type_label = '<span class="label label-danger">የድርጀት ድንብኘ</span>';
						}
						else
						if($value['payment_info']['customer_types'] == 0) {
							$customer_type_label = '<span class="label label-default">የግለ ድንብኘ</span>';
						}

						$paid_types = '';
						if($value['payment_info']['payment_types'] == 3) {
							$paid_types = '<span class="labels">Telebirr</span>';
						}
						else
						if($value['payment_info']['payment_types'] == 2) {
							$paid_types = '<span class="labels">Transfer (Mobile)</span>';
						}
						else
						if($value['payment_info']['payment_types'] == 1) {
							$paid_types = '<span class="labels">Transfer</span>';
						}
						else
						if($value['payment_info']['payment_types'] == 0) {
							$paid_types = '<span class="labels">Cash</span>';
						}

						$paid_status = '';
						if($value['payment_info']['payment_status'] == 2) {
							$paid_status = '<span class="label label-warning">Advance Payment</span>';
						}
						else
						if($value['payment_info']['payment_status'] == 1) {
							$paid_status = '<span class="label label-success">Paid</span>';
						}
						else
						if($value['payment_info']['payment_status'] == 0) {
							$paid_status = '<span class="label label-danger">Loan</span>';
						}
						?>
					<tr>
						<td> <?php echo $value['payment_info']['bill_no']; ?></td>
						<td><?php echo $customer; ?></td>
						<td><?php echo $customer_type_label; ?></td>
						<td><?php echo $date_time ?></td>
						<td><?php echo $value['payment_info']['total_amount'] ?></td>
						<td><?php echo $value['payment_info']['paid_amount'] ?></td>
						<td><?php echo $value['payment_info']['due_amount']; ?></td>
						<td><?php echo $paid_types ?></td>
						<td><?php echo $paid_status ?></td>
					</tr>
					<?php endforeach; ?>

				<?php endif; ?>
			</tbody>
			<tfoot>
			<tr>
				<th>Bill no</th>
				<th>Customer Name</th>
				<th>Customer Types</th>
				<th>Date Time</th>
				<th>Total Amount</th>
				<th>Paid Amount</th>
				<th>Due Amount</th>
				<th>Paid status</th>
				 <th>Payment Types</th>
				<?php if(in_array('updateOrder', $user_permission) || in_array('viewOrder', $user_permission) || in_array('deleteOrder', $user_permission)): ?>

				<?php endif; ?>
			</tr> </tfoot>


		</table>
	</div>
</div>

<?php $this->load->view('templates/partials/page_end'); ?>

<?php if(in_array('deleteOrder', $user_permission)): ?>
<!-- remove order modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="removeModal">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Remove Order</h4>
      </div>

      <form role="form" action="<?php echo base_url('orders/remove') ?>" method="post" id="removeForm">
        <div class="modal-body">
          <p>Do you really want to remove?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>


    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<?php endif; ?>


<script>

var base_url = "<?php echo base_url(); ?>";
    $(document).ready(function () {
        var table = $('table.table').DataTable({
            responsive: true,
            //   dom: 'lfrBtip',

           
            "searchable": true,
          
            scroller: {
                loadingIndicator: true
            },
            dom: "<'row'<'col-sm-3'l><'col-sm-5 text-center'B><'col-sm-4'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            buttons: [
                'copyHtml5',
                'excelHtml5',
                'csvHtml5',
                'pdfHtml5',
                {
                    extend: 'print',
                    exportOptions: {
                        columns: [0, 1, 6],
                    }
                },
            ],
            aLengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            iDisplayLength: 100,
            "order": [[0, "desc"]],

            "language": {
                "lengthMenu": "_MENU_",
                search: "_INPUT_",
                "url": base_url + 'assets/build/DataTables/languages/english.json'  
            }
        });
        table.buttons().container().appendTo('.custom_buttons');
    });

</script>

<script type="text/javascript">
var manageTablea;
var base_url = "<?php echo base_url(); ?>";

$(document).ready(function() {

  $("#MainreportNav").addClass('active');
  $("#addReportNav").addClass('active');

  // initialize the datatable 
  manageTablea = $('#manageTablea').DataTable({
    'ajax': base_url + 'reports/fetchOrdersData2',
    'order': []
  });

});

// remove functions 
function removeFunc(id)
{
  if(id) {
    $("#removeForm").on('submit', function() {

      var form = $(this);

      // remove the text-danger
      $(".text-danger").remove();

      $.ajax({
        url: form.attr('action'),
        type: form.attr('method'),
        data: { order_id:id }, 
        dataType: 'json',
        success:function(response) {

          manageTable.ajax.reload(null, false); 

          if(response.success === true) {
            $("#messages").html('<div class="alert alert-success alert-dismissible" role="alert">'+
              '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>'+
              '<strong> <span class="fa fa-check-circle"></span> </strong>'+response.messages+
            '</div>');

            // hide the modal
            $("#removeModal").modal('hide');

          } else {

            $("#messages").html('<div class="alert alert-warning alert-dismissible" role="alert">'+
              '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>'+
              '<strong> <span class="fa fa-exclamation-triangle"></span> </strong>'+response.messages+
            '</div>'); 
          }
        }
      }); 

      return false;
    });
  }
}


</script>
