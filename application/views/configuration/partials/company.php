<div class="box box-primary">
  <?php $this->load->view('templates/partials/card_head', array(
    'ct_title'    => 'Company Information',
    'ct_subtitle' => 'Profile shown on receipts, invoices and reports',
  )); ?>
  <form role="form" action="<?php echo base_url('configuration/update_company') ?>" method="post">
    <div class="box-body">

      <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
          <div class="form-group">
            <label>Company Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="company_name" placeholder="Company name" value="<?php echo $company_data['company_name'] ?>" autocomplete="off" required>
          </div>
          <div class="form-group">
            <label>Service Charge (%)</label>
            <input type="number" class="form-control" name="service_charge_value" placeholder="0" value="<?php echo $company_data['service_charge_value'] ?>" autocomplete="off" step="0.01" min="0">
          </div>
          <div class="form-group">
            <label>VAT (%)</label>
            <input type="number" class="form-control" name="vat_charge_value" placeholder="0" value="<?php echo $company_data['vat_charge_value'] ?>" autocomplete="off" step="0.01" min="0">
          </div>
          <div class="form-group">
            <label>Address <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="address" placeholder="Address" value="<?php echo $company_data['address'] ?>" autocomplete="off" required>
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="text" class="form-control" name="phone" placeholder="Phone" value="<?php echo $company_data['phone'] ?>" autocomplete="off">
          </div>
          <div class="form-group">
            <label>Country</label>
            <input type="text" class="form-control" name="country" placeholder="Country" value="<?php echo $company_data['country'] ?>" autocomplete="off">
          </div>
        </div>
        <div>
          <div class="form-group">
            <label>Message <span class="text-danger">*</span></label>
            <textarea class="form-control" id="cfg_message" name="message" rows="3" required><?php echo $company_data['message'] ?></textarea>
          </div>
          <div class="form-group">
            <label for="cfg_website"><i class="fa fa-globe" style="color:#006a00;"></i> Website</label>
            <input type="text" class="form-control" id="cfg_website" name="website" placeholder="https://" value="<?php echo $company_data['website'] ?>" autocomplete="off">
          </div>
          <div class="form-group">
            <label for="cfg_facebook"><i class="fa fa-facebook-square" style="color:#3b5998;"></i> Facebook</label>
            <input type="text" class="form-control" id="cfg_facebook" name="facebook" placeholder="Facebook URL" value="<?php echo $company_data['facebook'] ?>" autocomplete="off">
          </div>
          <div class="form-group">
            <label for="cfg_telegram"><i class="fa fa-telegram" style="color:#0088cc;"></i> Telegram</label>
            <input type="text" class="form-control" id="cfg_telegram" name="telegram" placeholder="Telegram" value="<?php echo $company_data['telegram'] ?>" autocomplete="off">
          </div>
          <div class="form-group">
            <label for="cfg_tiktok"><i class="fa fa-tiktok"></i> TikTok</label>
            <input type="text" class="form-control" id="cfg_tiktok" name="tiktok" placeholder="TikTok" value="<?php echo $company_data['tiktok'] ?>" autocomplete="off">
          </div>
          <div class="form-group">
            <label>Currency</label>
            <select class="form-control" name="currency">
              <option value="">~~SELECT~~</option>
              <?php foreach($currency_symbols as $k => $v): ?>
                <option value="<?php echo trim($k); ?>" <?php if($company_data['currency'] == $k) echo "selected"; ?>><?php echo $k ?> (<?php echo $v ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>

      <hr />
      <h4><i class="fa fa-print"></i> Receipt & Printing</h4>
      <p class="text-sm text-slate-500">Configure receipt printer and paper size in the <a href="#tab-printer" data-toggle="tab">Printer</a> and <a href="#tab-paper" data-toggle="tab">Paper Size</a> tabs.</p>

      <div class="alert alert-info">
        <i class="fa fa-info-circle"></i>
        <strong>SMS Configuration:</strong> SMS settings (GeeSMS API token, shortcode) are now managed via <strong>backend configuration only</strong> for security.
        <br>Set the following environment variables on your server:
        <ul class="mb-0 mt-2">
          <li><code>GEEZSMS_ENABLED=1</code></li>
          <li><code>GEEZSMS_TOKEN=your_api_token_here</code></li>
          <li><code>GEEZSMS_SHORTCODE=Soora</code> (optional)</li>
          <li><code>GEEZSMS_API_URL=https://api.geezsms.com/api/v1/sms/send</code> (optional)</li>
          <li><code>GEEZSMS_SENDER=YerooPrint</code> (optional)</li>
        </ul>
        Or configure via <code>system_settings</code> table (admin only, not in UI).
      </div>

    </div>
    <div class="box-footer">
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save Company</button>
    </div>
  </form>
</div>