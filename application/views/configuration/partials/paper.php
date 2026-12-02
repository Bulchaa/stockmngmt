<div class="box box-primary">
  <?php $this->load->view('templates/partials/card_head', array(
    'ct_title'    => 'Paper Size',
    'ct_subtitle' => 'Receipt and print dimensions',
  )); ?>
  <form role="form" action="<?php echo base_url('configuration/update_paper') ?>" method="post">
    <div class="box-body">
      <div class="form-group">
        <label for="cfg_paper_preset">Print Paper Preset</label>
        <select class="form-control" id="cfg_paper_preset" name="paper_preset">
          <option value="80"  <?php echo ($company_data['paper_size'] == '80mm')  ? 'selected' : ''; ?>>80mm Receipt (80 x 297 mm)</option>
          <option value="58"  <?php echo ($company_data['paper_size'] == '58mm')  ? 'selected' : ''; ?>>58mm Receipt (58 x 210 mm)</option>
          <option value="a5"  <?php echo ($company_data['paper_size'] == 'A5')    ? 'selected' : ''; ?>>A5 (148 x 210 mm)</option>
          <option value="a4"  <?php echo ($company_data['paper_size'] == 'A4')    ? 'selected' : ''; ?>>A4 (210 x 297 mm)</option>
          <option value="custom" <?php if(!in_array($company_data['paper_size'], array('80mm','58mm','A5','A4'))) echo 'selected'; ?>>Custom...</option>
        </select>
      </div>
      <div class="form-group">
        <label for="cfg_paper_size_label">Size Label</label>
        <input type="text" class="form-control" id="cfg_paper_size_label" name="paper_size" placeholder="80mm" value="<?php echo $company_data['paper_size'] ?>" autocomplete="off">
      </div>
      <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
          <div class="form-group">
            <label for="cfg_paper_width">Width (mm) *</label>
            <input type="number" class="form-control" id="cfg_paper_width" name="paper_width" placeholder="80" value="<?php echo $company_data['paper_width'] ?>" min="1" autocomplete="off">
          </div>
        </div>
        <div>
          <div class="form-group">
            <label for="cfg_paper_height">Height (mm) *</label>
            <input type="number" class="form-control" id="cfg_paper_height" name="paper_height" placeholder="297" value="<?php echo $company_data['paper_height'] ?>" min="1" autocomplete="off">
          </div>
        </div>
      </div>
    </div>
    <div class="box-footer">
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save Paper Size</button>
    </div>
  </form>
</div>
