

<?php
$this->load->view('templates/partials/page_start', array(
  'pt_eyebrow'     => 'Operations',
  'pt_title'       => 'Orders',
  'pt_small'       => 'Process',
  'pt_description' => 'Track orders from receipt to delivery.',
  'pt_breadcrumb'  => array(
    'Home'           => base_url('dashboard'),
    'Orders Process' => NULL,
  ),
));
?>
  <div class="box">
    <?php $this->load->view('templates/partials/card_head', array(
      'ct_title'    => 'Filter by date',
      'ct_subtitle' => 'Leave both dates empty to include every order',
    )); ?>
    <div class="box-body">
      <form action="<?php echo base_url('orders/process') ?>" method="POST" autocomplete="off" class="grid grid-cols-1 gap-4 md:grid-cols-12">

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
    'ct_title'    => 'Manage Process Orders',
    'ct_subtitle' => 'Use the quick buttons to move an order through processing',
  )); ?>
  <div class="box-body">
            <table id="manageTable" class="table table-bordered table-striped">
              <thead>
              <tr>
                <th>Orders Date</th>
                <th>Orders Bill No</th>
                
                <th>Processed DateTime</th>
                <th>Customer Name</th>
                <th>Total Products</th>
                <th>Payment Status</th>
                <th>Orders status</th>
                <?php if(in_array('updateOrder', $user_permission) || in_array('viewOrder', $user_permission) || in_array('deleteOrder', $user_permission)): ?>
                  <th>Action</th>
                <?php endif; ?>
              </tr>
              </thead>

            </table>
    </div>
    <!-- /.box-body -->
  </div>
  <!-- /.box -->

<?php $this->load->view('templates/partials/page_end'); ?>

<?php if(in_array('deleteOrder', $user_permission)): ?>
<!-- remove brand modal -->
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



<script type="text/javascript">
var manageTable;
var base_url = "<?php echo base_url(); ?>";

$(document).ready(function() {

  $("#processNav").addClass('active');
  $("#manageOrdersNav").addClass('active');

  // initialize the datatable 
  manageTable = $('#manageTable').DataTable({
    'ajax': base_url + 'orders/fetchOrdersProcess',
    'order': []
  });

  // quick change of status: Not Processed -> Under Process -> Processed
  $(document).on('click', '.btn-process-status', function(){
    var btn = $(this);
    var order_id = btn.data('id');
    var status = btn.data('status');

    if(!order_id) { return; }

    btn.prop('disabled', true);

    $.ajax({
      url: base_url + 'orders/updateProcessStatusAjax',
      type: 'POST',
      data: {order_id: order_id, status: status},
      dataType: 'json',
      success:function(response) {
        if(response.success === true) {
          $("#messages").html('<div class="alert alert-success alert-dismissible" role="alert">'+
            '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>'+
            '<strong> <span class="fa fa-check-circle"></span> </strong>'+response.messages+
          '</div>');
          manageTable.ajax.reload(null, false);
        } else {
          btn.prop('disabled', false);
          $("#messages").html('<div class="alert alert-warning alert-dismissible" role="alert">'+
            '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>'+
            '<strong> <span class="fa fa-exclamation-circle"></span> </strong>'+response.messages+
          '</div>');
        }
      },
      error:function() {
        btn.prop('disabled', false);
        $("#messages").html('<div class="alert alert-danger alert-dismissible" role="alert">'+
          '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>'+
          '<strong>Request error. Please try again.</strong>'+
        '</div>');
      }
    });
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
              '<strong> <span class="fa fa-exclamation-circle"></span> </strong>'+response.messages+
            '</div>'); 
          }
        }
      }); 

      return false;
    });
  }
}


</script>
