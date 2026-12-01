

<?php
$this->load->view('templates/partials/page_start', array(
  'pt_eyebrow'     => 'Operations',
  'pt_title'       => 'Orders',
  'pt_small'       => 'Process',
  'pt_description' => 'Move this order through the processing pipeline.',
  'pt_breadcrumb'  => array(
    'Home'           => base_url('dashboard'),
    'Orders Process' => base_url('orders/process/'),
    'Edit'           => NULL,
  ),
  'pt_action'      => '<a href="' . base_url('orders/process/') . '" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to list</a>',
));
?>

<div class="box">
  <?php $this->load->view('templates/partials/card_head', array(
    'ct_title'    => 'Process Order',
    'ct_subtitle' => 'Update the processing status of this order',
  )); ?>
  <form role="form" action="<?php echo base_url('orders/process_update/'.(isset($order_data['order']['id']) ? (int) $order_data['order']['id'] : '')) ?>" method="post" class="form-horizontal">
              <div class="box-body">

                <?php if (validation_errors()): ?>
                  <div class="alert alert-error alert-dismissible" role="alert">
                    <i class="fa fa-exclamation-circle mt-0.5"></i>
                    <div class="flex-1 space-y-1"><?php echo validation_errors('<p class="text-sm font-medium text-rose-700">', '</p>'); ?></div>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                  </div>
                <?php endif; ?>

                <div class="form-group">
                  <label for="date" class="col-sm-12 control-label">Date: <?php echo date('Y-m-d') ?></label>
                </div>
                <div class="form-group">
                  <label for="time" class="col-sm-12 control-label">Date: <?php echo date('h:i a') ?></label>
                </div>

                <div class="col-md-4 col-xs-12 pull pull-left">
<?php
$users_data = $this->model_customers->getCustomerData($order_data['order']['customer_name']);
if (!is_array($users_data)) {
    // regular orders store the customer NAME (not an id) in customer_name,
    // so the lookup finds nothing — fall back to the order's own fields
    $users_data = array(
        'username' => isset($order_data['order']['customer_name']) ? $order_data['order']['customer_name'] : '',
        'oname'    => '',
        'phone'    => isset($order_data['order']['customer_phone']) ? $order_data['order']['customer_phone'] : '',
    );
}
?>
                  <div class="form-group">
                    <label for="gross_amount" class="col-sm-5 control-label" style="text-align:left;">Customer Name</label>
                    <div class="col-sm-7">
                      <input type="text" disabled class="form-control" id="customer_name" name="customer_name" placeholder="Enter Customer Name" value="<?php echo $users_data['username'] ?>" autocomplete="off"/>
                    </div>
                  </div>

                  <div class="form-group">
                    <label for="gross_amount" class="col-sm-5 control-label" style="text-align:left;">Customer Organization</label>
                    <div class="col-sm-7">
                        <input type="text" disabled="" class="form-control" id="customer_address" name="customer_address" placeholder="Enter Customer Address" value="<?php echo $users_data['oname'] ?>" autocomplete="off">
                    </div>
                  </div>

                  <div class="form-group">
                    <label for="gross_amount" class="col-sm-5 control-label" style="text-align:left;">Customer Phone</label>
                    <div class="col-sm-7">
                      <input type="text" disabled class="form-control" id="customer_phone" name="customer_phone" placeholder="Enter Customer Phone" value="<?php echo $users_data['phone'] ?>" autocomplete="off">
                    </div>
                  </div>
                     <div class="form-group">
                    <label for="gross_amount" class="col-sm-5 control-label" style="text-align:left;">Order Bill Number</label>
                    <div class="col-sm-7">
                      <input type="text"  class="form-control" id="customer_phone" name="bill_no" placeholder="Enter Customer Phone" value="<?php echo $order_data['order']['bill_no'] ?>" autocomplete="off">
                    <input type="hidden"  class="form-control" id="customer_phone" name="bill_no_value" placeholder="Enter Customer Phone" value="<?php echo $order_data['order']['bill_no'] ?>" autocomplete="off">
                    
                    </div>
                  </div>
                </div>
                
                
                <br /> <br/>
                <table class="table table-bordered" id="product_info_table">
                  <thead>
                    <tr>
                      <th style="width:50%">Product</th>
                      <th style="width:10%">Qty</th>
                      
                      </tr>
                  </thead>

                   <tbody>

                    <?php if(isset($order_data['order_item'])): ?>
                      <?php $x = 1; ?>
                      <?php foreach ($order_data['order_item'] as $key => $val): ?>
                        <?php //print_r($v); ?>
                       <tr id="row_<?php echo $x; ?>">
                         <td>
                          <select class="form-control select_group product" disabled data-row-id="row_<?php echo $x; ?>" id="product_<?php echo $x; ?>" name="product[]" style="width:70%;" onchange="getProductData(<?php echo $x; ?>)" required>
                              <option value=""></option>
                              <?php foreach ($products as $k => $v): ?>
                                <option value="<?php echo $v['id'] ?>" <?php if($val['product_id'] == $v['id']) { echo "selected='selected'"; } ?>><?php echo $v['name'] ?></option>
                              <?php endforeach ?>
                            </select>
                          </td>
                          <td><input type="text" name="qty[]" id="qty_<?php echo $x; ?>" class="form-control" required onkeyup="getTotal(<?php echo $x; ?>)" value="<?php echo $val['qty'] ?>" autocomplete="off"></td>
                         
                       </tr>
                       <?php $x++; ?>
                     <?php endforeach; ?>
                   <?php endif; ?>
                   </tbody>
                </table>

                <br /> <br/>

                <div class="col-md-6 col-xs-12 pull pull-center">
<?php $current_process_status = isset($order_data['order']['process_status']) ? $order_data['order']['process_status'] : 0; ?>
<div class="form-group">
                    <label class="col-sm-5 control-label" style="text-align:left;">Current Status</label>
                    <div class="col-sm-7">
                      <?php if($current_process_status == 2): ?>
                        <span class="label label-success">Delivered</span>
                      <?php elseif($current_process_status == 1): ?>
                        <span class="label label-warning">Under Process</span>
                      <?php else: ?>
                        <span class="label label-danger">Not Processed</span>
                      <?php endif; ?>
                    </div>
                  </div>
<div class="form-group">
                    <label class="col-sm-5 control-label" style="text-align:left;">Quick Change</label>
                    <div class="col-sm-7">
                      <?php if(in_array('updateOrder', $user_permission)): ?>
                        <?php if($current_process_status != 1): ?>
                          <button type="button" class="btn btn-warning btn-sm btn-process-status" data-id="<?php echo $order_data['order']['id']; ?>" data-status="1"><i class="fa fa-refresh"></i> Under Process</button>
                        <?php endif; ?>
                        <?php if($current_process_status != 2): ?>
                          <button type="button" class="btn btn-success btn-sm btn-process-status" data-id="<?php echo $order_data['order']['id']; ?>" data-status="2"><i class="fa fa-check"></i> Mark Processed</button>
                        <?php endif; ?>
                      <?php endif; ?>
                    </div>
                  </div>
<div class="form-group">
                    <label class="col-sm-5 control-label" style="text-align:left;">Order Process Status</label>
                    <div class="col-sm-7">
                    <select name="status" class="form-control">
                        <option  value="1" <?php if($current_process_status == 1) echo 'selected'; ?>>Under Process</option>
                        <option value="2" <?php if($current_process_status == 2) echo 'selected'; ?>>Processed</option>
                       
                    </select>
                 
                   </div>
                  </div>
      <input type="hidden"  class="form-control" id="bill_no_value" name="bill_no_value" placeholder="Enter Customer Phone" value="<?php echo $order_data['order']['bill_no'] ?>" autocomplete="off">
      <input type="hidden" id="order_id_hidden" value="<?php echo $order_data['order']['id']; ?>">
                    
                </div>
              </div>
              <!-- /.box-body -->

              <div class="box-footer">

               
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="<?php echo base_url('orders/process') ?>" class="btn btn-warning">Back</a>
              </div>
  </form>
  </div>
  <!-- /.box -->

<?php $this->load->view('templates/partials/page_end'); ?>

<script type="text/javascript">
  var base_url = "<?php echo base_url(); ?>";

  // function printOrder(id)
  // {
  //   if(id) {
  //     $.ajax({
  //       url: base_url + 'orders/printDiv/' + id,
  //       type: 'post',
  //       success:function(response) {
  //         var mywindow = window.open('', 'new div', 'height=400,width=600');
  //         // mywindow.document.write('<html><head><title></title>');
  //         // mywindow.document.write('<link rel="stylesheet" href="<?php //echo base_url('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') ?>" type="text/css" />');
  //         // mywindow.document.write('</head><body >');
  //         mywindow.document.write(response);
  //         // mywindow.document.write('</body></html>');

  //         mywindow.print();
  //         mywindow.close();

  //         return true;
  //       }
  //     });
  //   }
  // }

  $(document).ready(function() {
    $(".select_group").select2();
    // $("#description").wysihtml5();

    $("#processNav").addClass('active');
    $("#manageOrdersNav").addClass('active');
    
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
            setTimeout(function(){ window.location.reload(); }, 600);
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
    
    
    // Add new row in the table 
    $("#add_row").unbind('click').bind('click', function() {
      var table = $("#product_info_table");
      var count_table_tbody_tr = $("#product_info_table tbody tr").length;
      var row_id = count_table_tbody_tr + 1;

      $.ajax({
          url: base_url + '/orders/getTableProductRow/',
          type: 'post',
          dataType: 'json',
          success:function(response) {
            

              // console.log(reponse.x);
               var html = '<tr id="row_'+row_id+'">'+
                   '<td>'+ 
                    '<select class="form-control select_group product" data-row-id="'+row_id+'" id="product_'+row_id+'" name="product[]" style="width:100%;" onchange="getProductData('+row_id+')">'+
                        '<option value=""></option>';
                        $.each(response, function(index, value) {
                          html += '<option value="'+value.id+'">'+value.name+'</option>';             
                        });
                        
                      html += '</select>'+
                    '</td>'+ 
                    '<td><input type="number" name="qty[]" id="qty_'+row_id+'" class="form-control" onkeyup="getTotal('+row_id+')"></td>'+
                    '<td><input type="text" name="rate[]" id="rate_'+row_id+'" class="form-control" disabled><input type="hidden" name="rate_value[]" id="rate_value_'+row_id+'" class="form-control"></td>'+
                    '<td><input type="text" name="amount[]" id="amount_'+row_id+'" class="form-control" disabled><input type="hidden" name="amount_value[]" id="amount_value_'+row_id+'" class="form-control"></td>'+
                    '<td><button type="button" class="btn btn-default" onclick="removeRow(\''+row_id+'\')"><i class="fa fa-close"></i></button></td>'+
                    '</tr>';

                if(count_table_tbody_tr >= 1) {
                $("#product_info_table tbody tr:last").after(html);  
              }
              else {
                $("#product_info_table tbody").html(html);
              }

              $(".product").select2();

          }
        });

      return false;
    });

  }); // /document

  function getTotal(row = null) {
    if(row) {
      var total = Number($("#rate_value_"+row).val()) * Number($("#qty_"+row).val());
      total = total.toFixed(2);
      $("#amount_"+row).val(total);
      $("#amount_value_"+row).val(total);
      
      subAmount();

    } else {
      alert('no row !! please refresh the page');
    }
  }

  // get the product information from the server
  function getProductData(row_id)
  {
    var product_id = $("#product_"+row_id).val();    
    if(product_id == "") {
      $("#rate_"+row_id).val("");
      $("#rate_value_"+row_id).val("");

      $("#qty_"+row_id).val("");           

      $("#amount_"+row_id).val("");
      $("#amount_value_"+row_id).val("");

    } else {
      $.ajax({
        url: base_url + 'orders/getProductValueById',
        type: 'post',
        data: {product_id : product_id},
        dataType: 'json',
        success:function(response) {
          // setting the rate value into the rate input field
          
          $("#rate_"+row_id).val(response.price);
          $("#rate_value_"+row_id).val(response.price);

          $("#qty_"+row_id).val(1);
          $("#qty_value_"+row_id).val(1);

          var total = Number(response.price) * 1;
          total = total.toFixed(2);
          $("#amount_"+row_id).val(total);
          $("#amount_value_"+row_id).val(total);
          
          subAmount();
        } // /success
      }); // /ajax function to fetch the product data 
    }
  }

  // calculate the total amount of the order
  function subAmount() {
    var service_charge = <?php echo ($company_data['service_charge_value'] > 0) ? $company_data['service_charge_value']:0; ?>;
    var vat_charge = <?php echo ($company_data['vat_charge_value'] > 0) ? $company_data['vat_charge_value']:0; ?>;

    var tableProductLength = $("#product_info_table tbody tr").length;
    var totalSubAmount = 0;
    for(x = 0; x < tableProductLength; x++) {
      var tr = $("#product_info_table tbody tr")[x];
      var count = $(tr).attr('id');
      count = count.substring(4);

      totalSubAmount = Number(totalSubAmount) + Number($("#amount_"+count).val());
    } // /for

    totalSubAmount = totalSubAmount.toFixed(2);

    // sub total
    $("#gross_amount").val(totalSubAmount);
    $("#gross_amount_value").val(totalSubAmount);

    // vat
    var vat = (Number($("#gross_amount").val())/100) * vat_charge;
    vat = vat.toFixed(2);
    $("#vat_charge").val(vat);
    $("#vat_charge_value").val(vat);

    // service
    var service = (Number($("#gross_amount").val())/100) * service_charge;
    service = service.toFixed(2);
    $("#service_charge").val(service);
    $("#service_charge_value").val(service);
    
    // total amount
    var totalAmount = (Number(totalSubAmount) + Number(vat) + Number(service));
    totalAmount = totalAmount.toFixed(2);
    // $("#net_amount").val(totalAmount);
    // $("#totalAmountValue").val(totalAmount);

    var discount = $("#discount").val();
    if(discount) {
      var grandTotal = Number(totalAmount) - Number(discount);
      grandTotal = grandTotal.toFixed(2);
      $("#net_amount").val(grandTotal);
      $("#net_amount_value").val(grandTotal);
    } else {
      $("#net_amount").val(totalAmount);
      $("#net_amount_value").val(totalAmount);
      
    } // /else discount 

    var paid_amount = Number($("#paid_amount").val());
    if(paid_amount) {
      var net_amount_value = Number($("#net_amount_value").val());
      var remaning = net_amount_value - paid_amount;
      $("#remaining").val(remaning.toFixed(2));
      $("#remaining_value").val(remaning.toFixed(2));
    }

  } // /sub total amount

  function paidAmount() {
    var grandTotal = $("#net_amount_value").val();

    if(grandTotal) {
      var dueAmount = Number($("#net_amount_value").val()) - Number($("#paid_amount").val());
      dueAmount = dueAmount.toFixed(2);
      $("#remaining").val(dueAmount);
      $("#remaining_value").val(dueAmount);
    } // /if
  } // /paid amoutn function

  function removeRow(tr_id)
  {
    $("#product_info_table tbody tr#row_"+tr_id).remove();
    subAmount();
  }
</script>