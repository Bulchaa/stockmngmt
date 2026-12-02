<?php
$this->load->view('templates/partials/page_start', array(
	'pt_eyebrow'     => 'Settings',
	'pt_title'       => 'Manage',
	'pt_small'       => 'Company',
	'pt_description' => 'Company details printed on receipts, invoices and reports.',
	'pt_breadcrumb'  => array(
		'Home'    => base_url('dashboard'),
		'Company' => NULL,
	),
));
?>

<div class="box">
	<?php $this->load->view('templates/partials/card_head', array(
		'ct_title'    => 'Manage Company Information',
		'ct_subtitle' => 'Charges, contact details, social links and SMS settings',
	)); ?>
	<form role="form" action="<?php echo base_url('company') ?>" method="post">
		<div class="box-body">

			<?php if (validation_errors()): ?>
				<div class="alert alert-error alert-dismissible" role="alert">
					<i class="fa fa-exclamation-circle mt-0.5"></i>
					<div class="flex-1 space-y-1"><?php echo validation_errors('<p class="text-sm font-medium text-rose-700">', '</p>'); ?></div>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
				</div>
			<?php endif; ?>

			<div class="form-group">
				<label for="company_name">Company Name</label>
				<input type="text" class="form-control" id="company_name" name="company_name" placeholder="Enter company name" value="<?php echo $company_data['company_name'] ?>" autocomplete="off">
			</div>
			<div class="form-group">
				<label for="service_charge_value">Charge Amount (%)</label>
				<input type="text" class="form-control" id="service_charge_value" name="service_charge_value" placeholder="Enter charge amount %" value="<?php echo $company_data['service_charge_value'] ?>" autocomplete="off">
			</div>
			<div class="form-group">
				<label for="vat_charge_value">Vat Charge (%)</label>
				<input type="text" class="form-control" id="vat_charge_value" name="vat_charge_value" placeholder="Enter vat charge %" value="<?php echo $company_data['vat_charge_value'] ?>" autocomplete="off">
			</div>
			<div class="form-group">
				<label for="address">Address</label>
				<input type="text" class="form-control" id="address" name="address" placeholder="Enter address" value="<?php echo $company_data['address'] ?>" autocomplete="off">
			</div>
			<div class="form-group">
				<label for="phone">Phone</label>
				<input type="text" class="form-control" id="phone" name="phone" placeholder="Enter phone" value="<?php echo $company_data['phone'] ?>" autocomplete="off">
			</div>
			<div class="form-group">
				<label for="country">Country</label>
				<input type="text" class="form-control" id="country" name="country" placeholder="Enter country" value="<?php echo $company_data['country'] ?>" autocomplete="off">
			</div>
			<div class="form-group">
				<label for="message">Message</label>
				<textarea class="form-control" id="message" name="message">
                     <?php echo $company_data['message'] ?>
                  </textarea>
			</div>

			<div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
				<div class="form-group">
					<label for="website"><i class="fa fa-globe fa-1x" style="color: #006a00;"></i> Website</label>
					<input type="text" class="form-control" id="website" name="website" placeholder="https://" value="<?php echo $company_data['website'] ?>" autocomplete="off">
				</div>
				<div class="form-group">
					<label for="facebook"><i class="fa fa-facebook-square fa-1x" style="color: #000080;"></i> Facebook</label>
					<input type="text" class="form-control" id="facebook" name="facebook" placeholder="Facebook URL" value="<?php echo $company_data['facebook'] ?>" autocomplete="off">
				</div>
				<div class="form-group">
					<label for="telegram"><i class="fa fa-telegram fa-1x" style="color: #007fff;"></i> Telegram</label>
					<input type="text" class="form-control" id="telegram" name="telegram" placeholder="Telegram" value="<?php echo $company_data['telegram'] ?>" autocomplete="off">
				</div>
				<div class="form-group">
					<label for="tiktok"><i class="fa fa-tiktok fa-1x" style="color: #007fff;"></i> tiktok</label>
					<input type="text" class="form-control" id="tiktok" name="tiktok" placeholder="Enter tiktok" value="<?php echo $company_data['tiktok'] ?>" autocomplete="off">
				</div>
			</div>

			<div class="form-group">
				<label for="currency">Currency</label>
				<select class="form-control" id="currency" name="currency">
					<option value="">~~SELECT~~</option>

					<?php foreach ($currency_symbols as $k => $v): ?>
						<option value="<?php echo trim($k); ?>" <?php if($company_data['currency'] == $k) {
							echo "selected";
						} ?>><?php echo $k ?></option>
					<?php endforeach ?>
				</select>
			</div>

			<hr />

			<h4>SMS Settings (GeeSMS)</h4>
			<p class="text-sm text-slate-500">Get your API token at <a href="https://geezsms.com/#/api" target="_blank">geezsms.com/#/api</a>. SMS are sent to customers automatically when orders are created, status changes, or payments are received.</p>

			<div class="form-group">
				<label for="sms_enabled">Enable SMS Notifications</label>
				<select class="form-control" id="sms_enabled" name="sms_enabled">
					<option value="0" <?php if(isset($company_data['sms_enabled']) && $company_data['sms_enabled'] == 0) echo "selected"; ?>>Disabled</option>
					<option value="1" <?php if(isset($company_data['sms_enabled']) && $company_data['sms_enabled'] == 1) echo "selected"; ?>>Enabled</option>
				</select>
			</div>
			<div class="form-group">
				<label for="sms_token">GeeSMS API Token</label>
				<input type="text" class="form-control" id="sms_token" name="sms_token" placeholder="Enter GeeSMS API token" value="<?php echo isset($company_data['sms_token']) ? $company_data['sms_token'] : '' ?>" autocomplete="off">
			</div>
			<div class="form-group">
				<label for="sms_shortcode">Shortcode ID (optional)</label>
				<input type="text" class="form-control" id="sms_shortcode" name="sms_shortcode" placeholder="Enter shortcode id" value="<?php echo isset($company_data['sms_shortcode']) ? $company_data['sms_shortcode'] : '' ?>" autocomplete="off">
			</div>
			<div class="form-group">
				<button type="button" class="btn btn-info" id="test_sms_btn">Send Test SMS</button>
				<span id="test_sms_result"></span>
			</div>
			<div class="form-group" id="test_sms_fields" style="display:none;">
				<label for="test_phone">Test Phone (0911XXXXXX)</label>
				<input type="text" class="form-control" id="test_phone" name="test_phone" placeholder="0911223344" autocomplete="off">
				<br />
				<label for="test_message">Test Message</label>
				<textarea class="form-control" id="test_message" name="test_message">Test SMS from Yeroo. This is a test message to verify the GeeSMS integration.</textarea>
				<br />
				<button type="button" class="btn btn-success" id="send_test_sms_btn">Send</button>
			</div>

		</div>
		<!-- /.box-footer -->

		<div class="box-footer">
			<button type="submit" class="btn btn-primary">Save Changes</button>
		</div>
	</form>
</div>

<?php $this->load->view('templates/partials/page_end'); ?>

<script type="text/javascript">
  $(document).ready(function() {
    $("#companyNav").addClass('active');
    $("#message").wysihtml5();

    $("#test_sms_btn").click(function() {
      $("#test_sms_fields").toggle();
    });

    $("#send_test_sms_btn").click(function() {
      var phone = $("#test_phone").val();
      var message = $("#test_message").val();

      if(phone == '') {
        alert('Please enter a phone number.');
        return;
      }
      if(message == '') {
        alert('Please enter a message.');
        return;
      }

      $("#test_sms_result").html('<i class="fa fa-spinner fa-spin"></i> Sending...');

      $.ajax({
        url: '<?php echo base_url("orders/send_test_sms") ?>',
        type: 'post',
        data: {
          phone: phone,
          message: message,
          token: $("#sms_token").val(),
          shortcode: $("#sms_shortcode").val()
        },
        dataType: 'json',
        success:function(response) {
          if(response.success === true) {
            $("#test_sms_result").html('<span class="text-success">SMS sent successfully.</span>');
          } else {
            $("#test_sms_result").html('<span class="text-danger">' + response.message + '</span>');
          }
        }
      });
    });
  });
</script>
