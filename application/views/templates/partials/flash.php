<?php
/**
 * Flash messages (PARTIAL) — renders session flashdata as Tailwind alerts.
 *
 * Shows `success` (emerald) or `error` (rose) flashdata if present.
 * The footer auto-fades `.alert-dismissible` after a few seconds.
 *
 * Optional override variables:
 * @var string $fl_success   override the success flashdata text
 * @var string $fl_error     override the error flashdata text
 * @var string $fl_warning   render a warning banner instead
 * @var string $fl_info      render an info banner instead
 */

$fl_success = isset($fl_success) ? $fl_success : $this->session->flashdata('success');
$fl_error   = isset($fl_error) ? $fl_error : $this->session->flashdata('error');
$fl_warning = isset($fl_warning) ? $fl_warning : $this->session->flashdata('warning');
$fl_info    = isset($fl_info) ? $fl_info : $this->session->flashdata('info');
?>
<?php if ($fl_success): ?>
  <div class="alert alert-success alert-dismissible" role="alert">
    <i class="fa fa-check-circle mt-0.5"></i>
    <span class="flex-1"><?php echo $fl_success; ?></span>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>
<?php elseif ($fl_error): ?>
  <div class="alert alert-error alert-dismissible" role="alert">
    <i class="fa fa-exclamation-circle mt-0.5"></i>
    <span class="flex-1"><?php echo $fl_error; ?></span>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>
<?php elseif ($fl_warning): ?>
  <div class="alert alert-warning alert-dismissible" role="alert">
    <i class="fa fa-exclamation-triangle mt-0.5"></i>
    <span class="flex-1"><?php echo $fl_warning; ?></span>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>
<?php elseif ($fl_info): ?>
  <div class="alert alert-info alert-dismissible" role="alert">
    <i class="fa fa-info-circle mt-0.5"></i>
    <span class="flex-1"><?php echo $fl_info; ?></span>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>
<?php endif; ?>
