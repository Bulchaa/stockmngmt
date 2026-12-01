

<?php
$this->load->view('templates/partials/page_start', array(
  'pt_eyebrow'     => 'Access',
  'pt_title'       => 'Users',
  'pt_small'       => 'Delete',
  'pt_description' => 'Confirm the removal of a user account.',
  'pt_breadcrumb'  => array(
    'Home'    => base_url('dashboard'),
    'Users'   => base_url('users/'),
    'Delete'  => NULL,
  ),
));
?>

<div class="box">
  <?php $this->load->view('templates/partials/card_head', array(
    'ct_title'    => 'Remove user',
    'ct_subtitle' => 'This action is permanent',
  )); ?>
  <div class="box-body">
    <div class="flex items-start gap-3 rounded-xl bg-rose-50 px-4 py-3.5 ring-1 ring-rose-200">
      <i class="fa fa-exclamation-triangle mt-0.5 text-rose-500"></i>
      <div>
        <p class="text-sm font-bold text-rose-700">Do you really want to remove this user?</p>
        <p class="mt-0.5 text-xs leading-5 text-rose-600">The account will be deleted permanently. This action cannot be undone.</p>
      </div>
    </div>

    <div class="mt-5 flex flex-wrap items-center gap-3">
      <form action="<?php echo base_url('users/delete/'.$id) ?>" method="post">
        <button type="submit" name="confirm" value="Confirm" class="btn btn-danger"><i class="fa fa-trash"></i> Yes, remove</button>
      </form>
      <a href="<?php echo base_url('users') ?>" class="btn btn-default"><i class="fa fa-times"></i> Cancel</a>
    </div>
  </div>
</div>

<?php $this->load->view('templates/partials/page_end'); ?>


<script type="text/javascript">
  $(document).ready(function() {
    $("#mainUserNav").addClass('active');
    $("#manageUserNav").addClass('active');
  });
</script>