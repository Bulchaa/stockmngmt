

<?php
$this->load->view('templates/partials/page_start', array(
  'pt_eyebrow'     => 'Sales',
  'pt_title'       => 'Customers',
  'pt_small'       => 'Profile',
  'pt_description' => 'The information the system stores for this contact.',
  'pt_breadcrumb'  => array(
    'Home'      => base_url('dashboard'),
    'Customers' => base_url('customers/'),
    'Profile'   => NULL,
  ),
));
?>

<div class="box">
  <?php $this->load->view('templates/partials/card_head', array(
    'ct_title'    => 'Profile details',
    'ct_subtitle' => 'Customer information at a glance',
  )); ?>
  <div class="box-body">
              <table class="table table-bordered table-condensed table-hovered">
                <tr>
                  <th>Username</th>
                  <td><?php echo $user_data['username']; ?></td>
                </tr>
                <tr>
                  <th>Email</th>
                  <td><?php echo $user_data['email']; ?></td>
                </tr>
                <tr>
                  <th>First Name</th>
                  <td><?php echo $user_data['firstname']; ?></td>
                </tr>
                <tr>
                  <th>Last Name</th>
                  <td><?php echo $user_data['lastname']; ?></td>
                </tr>
                <tr>
                  <th>Gender</th>
                  <td><?php echo ($user_data['gender'] == 1) ? 'Male' : 'Gender'; ?></td>
                </tr>
                <tr>
                  <th>Phone</th>
                  <td><?php echo $user_data['phone']; ?></td>
                </tr>
                <tr>
                  <th>Group</th>
                  <td><span class="label label-info"><?php echo $user_group['group_name']; ?></span></td>
                </tr>
              </table>
    </div>
    <!-- /.box-body -->
  </div>
  <!-- /.box -->

<?php $this->load->view('templates/partials/page_end'); ?>

 
