

<?php
$this->load->view('templates/partials/page_start', array(
  'pt_eyebrow'     => 'Sales',
  'pt_title'       => 'Customers',
  'pt_small'       => 'Delete',
  'pt_description' => 'Confirm the removal of a customer record.',
  'pt_breadcrumb'  => array(
    'Home'      => base_url('dashboard'),
    'Customers' => base_url('customers/'),
    'Delete'    => NULL,
  ),
));
?>

<div class="box">
  <?php $this->load->view('templates/partials/card_head', array(
    'ct_title'    => 'Remove customer',
    'ct_subtitle' => 'This action is permanent',
  )); ?>
  <div class="box-body">
    <div class="flex items-start gap-3 rounded-xl bg-rose-50 px-4 py-3.5 ring-1 ring-rose-200">
      <i class="fa fa-exclamation-triangle mt-0.5 text-rose-500"></i>
      <div>
        <p class="text-sm font-bold text-rose-700">Do you really want to remove this customer?</p>
        <p class="mt-0.5 text-xs leading-5 text-rose-600">The record will be deleted permanently. This action cannot be undone.</p>
      </div>
    </div>

    <div class="mt-5 flex flex-wrap items-center gap-3">
      <form action="<?php echo base_url('customers/delete/'.(isset($id) ? (int) $id : '')) ?>" method="post">
        <button type="submit" name="confirm" value="Confirm" class="btn btn-danger"><i class="fa fa-trash"></i> Yes, remove</button>
      </form>
      <a href="<?php echo base_url('customers') ?>" class="btn btn-default"><i class="fa fa-times"></i> Cancel</a>
    </div>
  </div>
</div>

<?php $this->load->view('templates/partials/page_end'); ?>


<script type="text/javascript">
  $(document).ready(function() {
    $("#mainCustomerNav").addClass('active');
    $("#manageCustomerNav").addClass('active');
  });
</script>