

<?php
$this->load->view('templates/partials/page_start', array(
  'pt_eyebrow'     => 'Sales',
  'pt_title'       => 'Customers',
  'pt_small'       => 'Manage',
  'pt_description' => 'Client organizations and the employees who place printing orders.',
  'pt_breadcrumb'  => array(
    'Home'      => base_url('dashboard'),
    'Customers' => NULL,
  ),
  'pt_action'      => in_array('createCustomer', $user_permission)
    ? '<a href="' . base_url('customers/create') . '" class="btn btn-primary"><i class="fa fa-plus"></i> Add Customer</a>'
    : '',
));
?>

<div class="box">
  <?php $this->load->view('templates/partials/card_head', array(
    'ct_title'    => 'All customers',
    'ct_count'    => is_array($user_data) ? count($user_data) : 0,
    'ct_subtitle' => 'Search, edit or remove customer records',
  )); ?>
  <div class="box-body">
              <table id="userTable" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Employe Name</th>
                  <th>Organization name</th>
                  <th>Organization Address</th>
                  <th>Phone</th>
                 

                  <?php if(in_array('updateCustomer', $user_permission) || in_array('deleteCustomer', $user_permission)): ?>
                  <th>Action</th>
                  <?php endif; ?>
                </tr>
                </thead>
                <tbody>
                  <?php if($user_data): ?>                  
                    <?php foreach ($user_data as $k => $v): ?>
                      <tr>
                        <td><?php echo $v['user_info']['username']; ?></td>
                        <td><?php echo $v['user_info']['oname']; ?></td>
                        <td><?php echo $v['user_info']['oaddress'] ?></td>
                        <td><?php echo $v['user_info']['phone']; ?></td>
                       

                        <?php if(in_array('updateCustomer', $user_permission) || in_array('deleteCustomer', $user_permission)): ?>

                        <td>
                          <?php if(in_array('updateCustomer', $user_permission)): ?>
                            <a href="<?php echo base_url('customers/edit/'.$v['user_info']['id']) ?>" class="btn btn-default"><i class="fa fa-edit"></i></a>
                          <?php endif; ?>
                          <?php if(in_array('deleteCustomer', $user_permission)): ?>
                            <a href="<?php echo base_url('customers/delete/'.$v['user_info']['id']) ?>" class="btn btn-default"><i class="fa fa-trash"></i></a>
                          <?php endif; ?>
                        </td>
                      <?php endif; ?>
                      </tr>
                    <?php endforeach ?>
                  <?php endif; ?>
                </tbody>
              </table>
    </div>
    <!-- /.box-body -->
  </div>
  <!-- /.box -->

<?php $this->load->view('templates/partials/page_end'); ?>

  <script type="text/javascript">
    $(document).ready(function() {
      $('#userTable').DataTable();

      $("#mainCustomerNav").addClass('active');
      $("#manageCustomerNav").addClass('active');
    });
  </script>
