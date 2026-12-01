

<?php
$this->load->view('templates/partials/page_start', array(
  'pt_eyebrow'     => 'Operations',
  'pt_title'       => 'Orders',
  'pt_small'       => 'Payment',
  'pt_description' => 'Record a payment against this organization order.',
  'pt_breadcrumb'  => array(
    'Home'                => base_url('dashboard'),
    'Organization Orders' => base_url('orders/in'),
    'Payment'             => NULL,
  ),
  'pt_action'      => '<a href="' . base_url('orders/in') . '" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to list</a>',
));
?>

<div class="box">
  <?php $this->load->view('templates/partials/card_head', array(
    'ct_title'    => 'Add Payments',
    'ct_subtitle' => 'Enter the amount paid and choose the payment method',
  )); ?>
  <form role="form" action="<?php echo base_url('orders/payment1/'.(isset($order_data['order']['id']) ? (int) $order_data['order']['id'] : '')) ?>" method="post" class="form-horizontal">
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

                <div class="col-md-5 col-xs-12 pull pull-left">
<?php
$users_data = $this->model_customers->getCustomerData($order_data['order']['customer_name']);
if (!is_array($users_data)) {
    // customer_name holds a customer id; if that customer was removed the
    // lookup finds nothing — fall back to the order's own fields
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
                    <select class="col-sm-7 form-control"  id="customer" name="customer_name" style="width:100%;">
                    <option value="">Select Customer Name</option>
                    <?php foreach ($user_data as $k => $v): ?>
                      <option value="<?php echo $v['id'] ?>" <?php if($users_data['id'] == $v['id']) { echo "selected='selected'"; } ?>><?php echo $v['oname'].'@'.$v['username'] ?></option>
                    <?php endforeach ?>
                  </select>
                    
                    
                    
                   
                    </div>
                  </div>

                  <div class="form-group">
                    <label for="gross_amount" class="col-sm-5 control-label" style="text-align:left;">Customer Address</label>
                    <div class="col-sm-7">
                        <input type="text" disabled="" class="form-control" id="customer_address" name="customer_address" placeholder="Enter Customer Address" value="<?php echo $users_data['oaddress']; ?>" autocomplete="off">
                    </div>
                  </div>

                  <div class="form-group">
                    <label for="gross_amount" class="col-sm-5 control-label" style="text-align:left;">Customer Phone</label>
                    <div class="col-sm-7">
                        <input type="text" disabled="" class="form-control" id="customer_phone" name="customer_phone" placeholder="Enter Customer Phone" value="<?php echo $users_data['phone']; ?>" autocomplete="off">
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
                      <th style="width:10%">Rate</th>
                      <th style="width:20%">Amount</th>
                      <th style="width:10%"><button type="button" id="add_row" class="btn btn-default"><i class="fa fa-plus"></i></button></th>
                    </tr>
                  </thead>

                   <tbody>

                    <?php if(isset($order_data['order_item'])): ?>
                      <?php $x = 1; ?>
                      <?php foreach ($order_data['order_item'] as $key => $val): ?>
                        <?php //print_r($v); ?>
                       <tr id="row_<?php echo $x; ?>">
                         <td>
                          <select class="form-control select_group product" data-row-id="row_<?php echo $x; ?>" id="product_<?php echo $x; ?>" name="product[]" style="width:100%;" onchange="getProductData(<?php echo $x; ?>)" required>
                              <option value=""></option>
                              <?php foreach ($products as $k => $v): ?>
                                <option value="<?php echo $v['id'] ?>" <?php if($val['product_id'] == $v['id']) { echo "selected='selected'"; } ?>><?php echo $v['name'] ?></option>
                              <?php endforeach ?>
                            </select>
                          </td>
                          <td><input type="text" name="qty[]" id="qty_<?php echo $x; ?>" class="form-control" required onkeyup="getTotal(<?php echo $x; ?>)" value="<?php echo $val['qty'] ?>" autocomplete="off"></td>
                          <td>
                            <input type="text" name="rate[]" id="rate_<?php echo $x; ?>" class="form-control" disabled value="<?php echo $val['rate'] ?>" autocomplete="off">
                            <input type="hidden" name="rate_value[]" id="rate_value_<?php echo $x; ?>" class="form-control" value="<?php echo $val['rate'] ?>" autocomplete="off">
                          </td>
                          <td>
                            <input type="text" name="amount[]" id="amount_<?php echo $x; ?>" class="form-control" disabled value="<?php echo $val['amount'] ?>" autocomplete="off">
                            <input type="hidden" name="amount_value[]" id="amount_value_<?php echo $x; ?>" class="form-control" value="<?php echo $val['amount'] ?>" autocomplete="off">
                          </td>
                          <td><button type="button" class="btn btn-default" onclick="removeRow('<?php echo $x; ?>')"><i class="fa fa-close"></i></button></td>
                       </tr>
                       <?php $x++; ?>
                     <?php endforeach; ?>
                   <?php endif; ?>
                   </tbody>
                </table>

                <br /> <br/>

                <div class="col-md-6 col-xs-12 pull pull-right">

                  <div class="form-group">
                    <label for="gross_amount" class="col-sm-5 control-label">Gross Amount</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" id="gross_amount" name="gross_amount" disabled value="<?php echo $order_data['order']['gross_amount'] ?>" autocomplete="off">
                      <input type="hidden" class="form-control" id="gross_amount_value" name="gross_amount_value" value="<?php echo $order_data['order']['gross_amount'] ?>" autocomplete="off">
                    </div>
                  </div>
                  <?php if($is_service_enabled == true): ?>
                  <div class="form-group">
                    <label for="service_charge" class="col-sm-5 control-label">S-Charge <?php echo $company_data['service_charge_value'] ?> %</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" id="service_charge" name="service_charge" disabled value="<?php echo $order_data['order']['service_charge'] ?>" autocomplete="off">
                      <input type="hidden" class="form-control" id="service_charge_value" name="service_charge_value" value="<?php echo $order_data['order']['service_charge'] ?>" autocomplete="off">
                    </div>
                  </div>
                  <?php endif; ?>
                  <?php if($is_vat_enabled == true): ?>
                  <div class="form-group">
                    <label for="vat_charge" class="col-sm-5 control-label">Vat <?php echo $company_data['vat_charge_value'] ?> %</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" id="vat_charge" name="vat_charge" disabled value="<?php echo $order_data['order']['vat_charge'] ?>" autocomplete="off">
                      <input type="hidden" class="form-control" id="vat_charge_value" name="vat_charge_value" value="<?php echo $order_data['order']['vat_charge'] ?>" autocomplete="off">
                    </div>
                  </div>
                  <?php endif; ?>
                  <div class="form-group">
                    <label for="discount" class="col-sm-5 control-label">Discount</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" id="discount" name="discount" placeholder="Discount" onkeyup="subAmount()" value="<?php echo $order_data['order']['discount'] ?>" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group">
                    <label for="net_amount" class="col-sm-5 control-label">Net Amount</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" id="net_amount" name="net_amount" disabled value="<?php echo $order_data['order']['net_amount'] ?>" autocomplete="off">
                      <input type="hidden" class="form-control" id="net_amount_value" name="net_amount_value" value="<?php echo $order_data['order']['net_amount'] ?>" autocomplete="off">
                    </div>
                  </div>
 <?php $id = $order_data['order']['id']; $users_data = $this->model_orders->getPaymentData($id); ?>   
<div class="form-group">
                    <label for="net_amount" class="col-sm-5 control-label">Advanced Paid Amount in ETB</label>
                    <div class="col-sm-7">
                      <input type="number" disabled class="form-control" id="paid_amount" name="paid_amount" onkeyup="subAmount()" value="<?php echo $users_data['paid_amount'] ?>" autocomplete="off">
                      <input type="hidden" class="form-control" id="paid_value" name="paid_amount_value" value="<?php echo $users_data['paid_amount'] ?>" autocomplete="off">
                    </div>
                  </div> 
                    
                  <div class="form-group">
                    <label for="paid_status" class="col-sm-5 control-label">Paid Status</label>
                    <div class="col-sm-7">
                      <select type="text" class="form-control" id="paid_status" name="paid_status">
                        <option value="2">Advance Payment</option>
                        <option value="1">Full Payment</option>
                          <option value="0">Loan</option>
                      </select>
                    </div>
                  </div>
                    <div class="form-group">
                    <label for="net_amount" class="col-sm-5 control-label">Due Paid Amount in ETB</label>
                    <div class="col-sm-7">
                        
                        
                      <input type="number"  class="form-control" id="dues" name="remaining"  value="<?php if ($users_data['paid_amount'] > 0) { $due = $users_data['total_amount'] - $users_data['paid_amount'];  echo $due; } else  {echo $order_data['order']['net_amount']; }?>"  autocomplete="off">
                      <input type="hidden" class="form-control" id="dues_value" name="remainingt_value" value="<?php if ($users_data['paid_amount'] > 0) { $due = $users_data['total_amount'] - $users_data['paid_amount'];  echo $due; } else  {echo $order_data['order']['net_amount']; }?>" autocomplete="off">
                    </div>
                  </div> 
                 <div class="form-group">
                    <label for="paid_type" class="col-sm-5 control-label">Paid in</label>
                    <div class="col-sm-7">
                      <select type="text" class="form-control" id="paid_type" name="paid_type" onchange="onPaidTypeChange()">
                       <option value="0">Cash</option>
                        <option value="1">Transfer</option>
                          <option value="3">Telebirr</option>
                      </select>
                    </div>
                  </div>

                  <div class="form-group" id="bank_accounts_group" style="display:none;">
                    <label class="col-sm-5 control-label">Bank Account</label>
                    <div class="col-sm-7">
                      <?php if(isset($bank_accounts) && count($bank_accounts) > 0): ?>
                        <?php foreach($bank_accounts as $bank): ?>
                          <div style="border:1px solid #ddd; padding:8px; margin-bottom:8px; border-radius:4px; background:#f9f9f9;">
                            <strong><?php echo $bank['bank_name']; ?></strong>
                            <?php if($bank['is_default'] == 1): ?> <span class="label label-info">Default</span><?php endif; ?>
                            <br />
                            Account Name: <?php echo $bank['account_name']; ?><br />
                            Account No: <strong><?php echo $bank['account_number']; ?></strong>
                          </div>
                        <?php endforeach; ?>
                      <?php else: ?>
                        <p class="text-warning">No bank accounts configured. Please add them under Payment Accounts.</p>
                      <?php endif; ?>
                    </div>
                  </div>

                  <div class="form-group" id="telebirr_account_group" style="display:none;">
                    <label class="col-sm-5 control-label">Telebirr Account</label>
                    <div class="col-sm-7">
                      <?php if(isset($telebirr_accounts) && count($telebirr_accounts) > 0): ?>
                        <?php foreach($telebirr_accounts as $telebirr): ?>
                          <div style="border:1px solid #ddd; padding:8px; margin-bottom:8px; border-radius:4px; background:#f9f9f9;">
                            <strong><?php echo $telebirr['bank_name']; ?></strong>
                            <?php if($telebirr['is_default'] == 1): ?> <span class="label label-info">Default</span><?php endif; ?>
                            <br />
                            Account Name: <?php echo $telebirr['account_name']; ?><br />
                            Telebirr No: <strong><?php echo $telebirr['account_number']; ?></strong>
                          </div>
                        <?php endforeach; ?>
                      <?php else: ?>
                        <p class="text-warning">No Telebirr account configured. Please add it under Payment Accounts.</p>
                      <?php endif; ?>
                    </div>
                  </div>

                      <div class="form-group">
                    <label for="tt_number" class="col-sm-5 control-label">Transfer / Transaction Number</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" id="tt_number" name="tt_number" value=""  placeholder="Bank transfer code or Telebirr receipt number" autocomplete="off" oninput="onTtNumberInput()">
                        <div id="telebirr_verify_status" class="text-muted" style="margin-top:5px;"></div>
                    </div>
                  </div>
                    
                   
                </div>
              </div>
              <!-- /.box-body -->

              <div class="box-footer">

                <input type="hidden" name="service_charge_rate" value="<?php echo $company_data['service_charge_value'] ?>" autocomplete="off">
                <input type="hidden" name="vat_charge_rate" value="<?php echo $company_data['vat_charge_value'] ?>" autocomplete="off">

                <a target="__blank" href="<?php echo base_url() . 'orders/printDiv/'.$order_data['order']['id'] ?>" class="btn btn-default" >Print</a>
                <button type="submit" id="save_btn" class="btn btn-primary">Save Changes</button>
                <a href="<?php echo base_url('orders/') ?>" class="btn btn-warning">Back</a>
              </div>

              <!-- Telebirr Warning Modal -->
              <div class="modal fade" id="telebirrDangerModal" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header bg-red">
                      <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title"><i class="fa fa-exclamation-triangle"></i> Telebirr Payment Confirmation</h4>
                    </div>
                    <div class="modal-body">
                      <div id="tdm_details" style="margin-bottom:10px;"></div>
                      <strong>Do you want to continue and accept this transaction?</strong>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                      <button type="button" class="btn btn-danger" id="tdm_continue_btn">Continue</button>
                    </div>
                  </div>
                </div>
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

    $("#mainOrdersNav").addClass('active');
    $("#manageOOrdersNav").addClass('active');
    
    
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
  var payment = $("#paid_amount").val();
    if(payment) {
      var dueTotal = Number(grandTotal)  - Number(payment);
      dueTotal = dueTotal.toFixed(2);
      $("#dues").val(dueTotal);
      $("#dues_value").val(dueTotal);
    } else {
      $("#dues").val(grandTotal);
      $("#dues_value").val(grandTotal);
      
    } // /else discount 

    var paid_amount = Number($("#paid_amount").val());
    if(paid_amount) {
      var net_amount_value = Number($("#net_amount_value").val());
      var remaning = net_amount_value - paid_amount;
      $("#remaining").val(remaning.toFixed(2));
      $("#remaining_value").val(remaning.toFixed(2));
    }

    syncPaidStatus();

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

  // sync paid status dropdown based on paid vs net amount
  function syncPaidStatus() {
    var net = Number($("#net_amount_value").val()) || 0;
    var paid = Number($("#paid_amount").val()) || 0;
    if(net <= 0) return;
    if(paid >= net) $("#paid_status").val(1);
    else if(paid > 0) $("#paid_status").val(2);
    else $("#paid_status").val(0);
  }

  $(document).ready(function() {
    syncPaidStatus();
  });

  var telebirrVerifyTimer = null;
  var telebirrVerified = false;

  function getExpectedPaidAmount() {
    return Number($("#paid_amount").val()) || 0;
  }

  function onPaidTypeChange() {
    var paid_type = $("#paid_type").val();
    telebirrVerified = false;
    $("#telebirr_verify_status").html('');

    if(paid_type == "1") {
      $("#bank_accounts_group").show();
      $("#telebirr_account_group").hide();
      $("#save_btn").prop('disabled', false);
    } else if(paid_type == "3") {
      $("#bank_accounts_group").hide();
      $("#telebirr_account_group").show();
      checkTelebirrVerification();
    } else {
      $("#bank_accounts_group").hide();
      $("#telebirr_account_group").hide();
      $("#save_btn").prop('disabled', false);
    }
  }

  function onTtNumberInput() {
    var paid_type = $("#paid_type").val();
    if(paid_type != "3") return;
    $("#telebirr_verify_status").html('<i class="fa fa-spinner fa-spin"></i> Waiting for transaction number...').removeClass('text-danger').addClass('text-muted');
    clearTimeout(telebirrVerifyTimer);
    telebirrVerifyTimer = setTimeout(checkTelebirrVerification, 1200);
  }

  function checkTelebirrVerification() {
    var tt_number = $("#tt_number").val().trim();
    if(tt_number.length < 6) {
      telebirrVerified = false;
      $("#save_btn").prop('disabled', true);
      $("#telebirr_verify_status").html('<span class="text-danger">Enter the Telebirr transaction/receipt number to verify.</span>');
      return;
    }

    $("#telebirr_verify_status").html('<i class="fa fa-spinner fa-spin"></i> Verifying transaction...').removeClass('text-danger').addClass('text-muted');
    $("#save_btn").prop('disabled', true);

    $.ajax({
      url: base_url + 'orders/verify_telebirr',
      type: 'post',
      data: { tt_number : tt_number },
      dataType: 'json',
      success:function(response) {
        if(response.error) {
          telebirrVerified = false;
          $("#save_btn").prop('disabled', true);
          $("#telebirr_verify_status").html('<span class="text-danger">' + response.error + '</span>');
        } else if(response.found && response.status == 'Completed') {
          // gathered from receipt, decide if anything is wrong
          var issues = [];
          if(response.is_today === false) {
            issues.push('This transaction is from ' + (response.payment_date ? response.payment_date.split(' ')[0] : 'a previous date') + ', not today.');
          }
          if(response.account_matches === false) {
            issues.push('The credited account (' + response.credited_account + ') does not match your configured Telebirr accounts.');
          }
          var receiptAmount = parseFloat(String(response.amount || '').replace(/[^0-9.]/g, ''));
          var expectedPaid = getExpectedPaidAmount();
          if(receiptAmount && expectedPaid > 0 && Math.abs(receiptAmount - expectedPaid) > 0.01) {
            issues.push('The amount on the receipt (' + response.amount + ') does not match the amount being paid (' + expectedPaid.toFixed(2) + ').');
          }

          if(issues.length > 0) {
            telebirrVerified = false;
            $("#save_btn").prop('disabled', true);
            var detailsHtml = '';
            for(var i = 0; i < issues.length; i++) {
              detailsHtml += '<div class="alert alert-danger" style="margin-bottom:6px; padding:8px;"><i class="fa fa-times-circle"></i> ' + issues[i] + '</div>';
            }
            detailsHtml += '<div class="alert alert-info" style="margin-bottom:6px; padding:8px;">Transaction: ' + response.amount + ' on ' + response.payment_date.split(' ')[0] + ' by ' + response.payer_name + ' (' + response.payer_phone + ').</div>';
            $("#tdm_details").html(detailsHtml);
            $("#telebirr_verify_status").html('<span class="text-warning"><i class="fa fa-exclamation-triangle"></i> Transaction has issues. Please review.</span>');
            $("#telebirrDangerModal").modal('show');
          } else {
            telebirrVerified = true;
            var datePart = response.payment_date.split(' ')[0];
            var dateLabel = " on " + datePart;
            $("#save_btn").prop('disabled', false);
            $("#telebirr_verify_status").html('<span class="text-success"><i class="fa fa-check-circle"></i> Verified: ' + response.amount + dateLabel + ' (Completed).</span>');
          }
        } else {
          telebirrVerified = false;
          $("#save_btn").prop('disabled', true);
          var msg = 'Transaction not valid for today.';
          if(response.payment_date && !response.is_today) {
            msg = 'Transaction is from ' + response.payment_date.split(' ')[0] + ', not today.';
          } else if(response.status && response.status != 'Completed') {
            msg = 'Transaction status is "' + response.status + '", not Completed.';
          } else if(!response.found) {
            msg = 'Transaction not found.';
          }
          $("#telebirr_verify_status").html('<span class="text-danger"><i class="fa fa-times-circle"></i> ' + msg + '</span>');
        }
      },
      error:function() {
        telebirrVerified = false;
        $("#save_btn").prop('disabled', true);
        $("#telebirr_verify_status").html('<span class="text-danger"><i class="fa fa-times-circle"></i> Verification failed. Please try again.</span>');
      }
    });
  }

  // continue override from the danger modal
  $("#tdm_continue_btn").on('click', function() {
    telebirrVerified = true;
    $("#save_btn").prop('disabled', false);
    $("#telebirrDangerModal").modal('hide');
    $("#telebirr_verify_status").html('<span class="text-warning"><i class="fa fa-exclamation-triangle"></i> Transaction accepted with warnings (manual override).</span>');
  });

  // required for telebirr: only allow save when verified (double-check on submit)
  $("form[role='form']").on('submit', function() {
    var paid_type = $("#paid_type").val();
    if(paid_type == "3" && !telebirrVerified) {
      checkTelebirrVerification();
      return false;
    }
    return true;
  });
</script>