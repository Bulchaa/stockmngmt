

<?php
$this->load->view('templates/partials/page_start', array(
  'pt_eyebrow'     => 'Access',
  'pt_title'       => 'Groups',
  'pt_small'       => 'Delete',
  'pt_description' => 'Confirm the removal of a permission group.',
  'pt_breadcrumb'  => array(
    'Home'    => base_url('dashboard'),
    'Groups'  => base_url('groups/'),
    'Delete'  => NULL,
  ),
));
?>

<div class="box">
  <?php $this->load->view('templates/partials/card_head', array(
    'ct_title'    => 'Remove group',
    'ct_subtitle' => 'This action is permanent',
  )); ?>
  <div class="box-body">
    <div class="flex items-start gap-3 rounded-xl bg-rose-50 px-4 py-3.5 ring-1 ring-rose-200">
      <i class="fa fa-exclamation-triangle mt-0.5 text-rose-500"></i>
      <div>
        <p class="text-sm font-bold text-rose-700">Do you really want to remove this group?</p>
        <p class="mt-0.5 text-xs leading-5 text-rose-600">Users assigned to this group will lose its permissions. This action cannot be undone.</p>
      </div>
    </div>

    <div class="mt-5 flex flex-wrap items-center gap-3">
      <form action="<?php echo base_url('groups/delete/'.$id) ?>" method="post">
        <button type="submit" name="confirm" value="Confirm" class="btn btn-danger"><i class="fa fa-trash"></i> Yes, remove</button>
      </form>
      <a href="<?php echo base_url('groups') ?>" class="btn btn-default"><i class="fa fa-times"></i> Cancel</a>
    </div>
  </div>
</div>

<?php $this->load->view('templates/partials/page_end'); ?>


<script type="text/javascript">
  $(document).ready(function() {
    $("#mainGroupNav").addClass('active');
    $("#manageGroupNav").addClass('active');
  });
</script>

