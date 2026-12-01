

<?php
$this->load->view('templates/partials/page_start', array(
  'pt_eyebrow'     => 'Access',
  'pt_title'       => 'Groups',
  'pt_small'       => 'Manage',
  'pt_description' => 'Permission groups decide what each user is allowed to do in the system.',
  'pt_breadcrumb'  => array(
    'Home'   => base_url('dashboard'),
    'Groups' => NULL,
  ),
  'pt_action'      => in_array('createGroup', $user_permission)
    ? '<a href="' . base_url('groups/create') . '" class="btn btn-primary"><i class="fa fa-plus"></i> Add Group</a>'
    : '',
));
?>

<div class="box">
  <?php $this->load->view('templates/partials/card_head', array(
    'ct_title'    => 'All groups',
    'ct_count'    => is_array($groups_data) ? count($groups_data) : 0,
    'ct_subtitle' => 'Open a group to review or change its permissions',
  )); ?>
  <div class="box-body">
              <table id="groupTable" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Group Name</th>
                  <?php if(in_array('updateGroup', $user_permission) || in_array('deleteGroup', $user_permission)): ?>
                    <th>Action</th>
                  <?php endif; ?>
                </tr>
                </thead>
                <tbody>
                  <?php if($groups_data): ?>                  
                    <?php foreach ($groups_data as $k => $v): ?>
                      <tr>
                        <td><?php echo $v['group_name']; ?></td>

                        <?php if(in_array('updateGroup', $user_permission) || in_array('deleteGroup', $user_permission)): ?>
                        <td>
                          <?php if(in_array('updateGroup', $user_permission)): ?>
                          <a href="<?php echo base_url('groups/edit/'.$v['id']) ?>" class="btn btn-default"><i class="fa fa-edit"></i></a>  
                          <?php endif; ?>
                          <?php if(in_array('deleteGroup', $user_permission)): ?>
                          <a href="<?php echo base_url('groups/delete/'.$v['id']) ?>" class="btn btn-default"><i class="fa fa-trash"></i></a>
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
      $('#groupTable').DataTable();

      $("#mainGroupNav").addClass('active');
      $("#manageGroupNav").addClass('active');
    });
  </script>
