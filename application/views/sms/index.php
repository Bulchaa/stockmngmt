<?php
$this->load->view('templates/partials/page_start', array(
  'pt_eyebrow'     => 'Messaging',
  'pt_title'       => 'SMS Log',
  'pt_small'       => 'History',
  'pt_description' => 'Every SMS the system sent, with its delivery status and timestamp.',
  'pt_breadcrumb'  => array(
    'Home'     => base_url('dashboard'),
    'SMS Log'  => NULL,
  ),
));
?>

<div class="box">
  <?php $this->load->view('templates/partials/card_head', array(
    'ct_title'    => 'SMS history',
    'ct_subtitle' => 'Filter by phone number, bill number or status',
    'ct_action'   => '<span class="hidden items-center gap-1.5 rounded-lg bg-slate-50 px-2.5 py-1.5 text-[11px] font-semibold text-slate-500 ring-1 ring-slate-200 sm:inline-flex"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Live data</span>',
  )); ?>
  <div class="box-body">
    <table id="manageTable" class="table table-bordered table-striped">
      <thead>
      <tr>
        <th>ID</th>
        <th>Bill No</th>
        <th>Phone</th>
        <th>SMS Type</th>
        <th>Message</th>
        <th>Status</th>
        <th>Date Time</th>
      </tr>
      </thead>

    </table>
  </div>
</div>

<?php $this->load->view('templates/partials/page_end'); ?>

<script type="text/javascript">
var manageTable;
var base_url = "<?php echo base_url(); ?>";

$(document).ready(function() {

  $("#smsLogNav").addClass('active');

  // initialize the datatable
  manageTable = $('#manageTable').DataTable({
    'ajax': base_url + 'orders/fetchSmsLogData',
    'order': []
  });

});
</script>