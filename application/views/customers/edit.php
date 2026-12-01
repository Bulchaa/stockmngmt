

<?php
$this->load->view('templates/partials/page_start', array(
  'pt_eyebrow'     => 'Sales',
  'pt_title'       => 'Customers',
  'pt_small'       => 'Edit',
  'pt_description' => 'Update the organization details or contact phone.',
  'pt_breadcrumb'  => array(
    'Home'      => base_url('dashboard'),
    'Customers' => base_url('customers/'),
    'Edit'      => NULL,
  ),
  'pt_action'      => '<a href="' . base_url('customers/') . '" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to list</a>',
));
?>

<div class="box">
  <?php $this->load->view('templates/partials/card_head', array(
    'ct_title'    => 'Edit customer',
    'ct_subtitle' => 'Changes are saved to this customer record',
  )); ?>
  <form role="form" action="<?php echo base_url('customers/edit/'.(isset($user_data['id']) ? (int) $user_data['id'] : '')) ?>" method="post">
              <div class="box-body">

                <?php if (validation_errors()): ?>
                  <div class="alert alert-error alert-dismissible" role="alert">
                    <i class="fa fa-exclamation-circle mt-0.5"></i>
                    <div class="flex-1 space-y-1"><?php echo validation_errors('<p class="text-sm font-medium text-rose-700">', '</p>'); ?></div>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                  </div>
                <?php endif; ?>

                <div class="form-group">
                  <label for="gender">Customer Type</label>
                  <div class="radio">
                    <label>
                      <input type="radio" name="gender" id="male" value="1" <?php if($user_data['ctype'] == 1) {
                        echo "checked";
                      } ?>>
                      Private Customer
                    </label>
                    <label>
                      <input type="radio" name="gender" id="female" value="2" <?php if($user_data['ctype'] == 2) {
                        echo "checked";
                      } ?>>
                      Government Office Customer
                    </label>
                  </div>
                </div>

                <div class="form-group">
                  <label for="username">Employe Name</label>
                  <input type="text" class="form-control" id="username" name="username" value="<?php echo $user_data['username'] ?>" placeholder="Employe name" autocomplete="off">
                </div>

                <div class="form-group">
                  <label for="email">Employe Position</label>
                  <input type="text" class="form-control" id="email" name="epossition" value="<?php echo $user_data['epossition'] ?>" autocomplete="off">
                </div>

               

                <div class="form-group">
                  <label for="fname">Organization Name</label>
                  <input type="text" class="form-control" id="fname" name="oname" value="<?php echo $user_data['oname'] ?>" autocomplete="off">
                </div>

                <div class="form-group">
                  <label for="lname">Organization Address</label>
                  <input type="text" class="form-control" id="lname" name="oaddress" value="<?php echo $user_data['oaddress'] ?>" autocomplete="off">
                </div>

                <div class="form-group">
                  <label for="phone">Phone</label>
                  <input type="number" class="form-control" id="phone" name="phone" value="<?php echo $user_data['phone'] ?>" autocomplete="off">
                </div>

             

              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="<?php echo base_url('customers/') ?>" class="btn btn-warning">Back</a>
              </div>
  </form>
  </div>
  <!-- /.box -->

<?php $this->load->view('templates/partials/page_end'); ?>

<script type="text/javascript">
  $(document).ready(function() {
    $("#groups").select2();

    $("#mainCustomerNav").addClass('active');
    $("#manageCustomerNav").addClass('active');
  });
</script>
