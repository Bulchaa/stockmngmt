<aside class="main-sidebar">
  <section class="sidebar">

    <div class="mb-5 flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-3 py-3">
      <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-cyan-500 text-white shadow-lg">
        <i class="fa fa-th-large"></i>
      </span>
      <div class="min-w-0">
        <p class="truncate text-xs font-bold uppercase tracking-wider text-slate-200">Main Menu</p>
        <p class="truncate text-[11px] text-slate-500">Yeroo Printing ERP</p>
      </div>
    </div>

    <!-- sidebar menu -->
    <ul class="sidebar-menu" data-widget="tree">

      <li id="dashboardMainMenu">
        <a href="<?php echo base_url('dashboard') ?>">
          <i class="fa fa-dashboard"></i> <span>Dashboard</span>
        </a>
      </li>

      <?php if($user_permission): ?>
        <?php if(in_array('createUser', $user_permission) || in_array('updateUser', $user_permission) || in_array('viewUser', $user_permission) || in_array('deleteUser', $user_permission)): ?>
          <li class="treeview" id="mainUserNav">
            <a href="#">
              <i class="fa fa-users"></i>
              <span>Users</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <?php if(in_array('createUser', $user_permission)): ?>
                <li id="createUserNav"><a href="<?php echo base_url('users/create') ?>"><i class="fa fa-circle-o"></i> Add User</a></li>
              <?php endif; ?>

              <?php if(in_array('updateUser', $user_permission) || in_array('viewUser', $user_permission) || in_array('deleteUser', $user_permission)): ?>
                <li id="manageUserNav"><a href="<?php echo base_url('users') ?>"><i class="fa fa-circle-o"></i> Manage Users</a></li>
              <?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>

        <?php if(in_array('createCustomer', $user_permission) || in_array('updateCustomer', $user_permission) || in_array('viewCustomer', $user_permission) || in_array('deleteCustomer', $user_permission)): ?>
          <li class="treeview" id="mainCustomerNav">
            <a href="#">
              <i class="fa fa-user"></i>
              <span>Customers / ተጠቃሚዎች</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <?php if(in_array('createCustomer', $user_permission)): ?>
                <li id="createCustomerNav"><a href="<?php echo base_url('customers/create') ?>"><i class="fa fa-circle-o"></i> Add Customers</a></li>
              <?php endif; ?>

              <?php if(in_array('updateCustomer', $user_permission) || in_array('viewCustomer', $user_permission) || in_array('deleteCustomer', $user_permission)): ?>
                <li id="manageCustomerNav"><a href="<?php echo base_url('customers') ?>"><i class="fa fa-circle-o"></i> Manage Customers</a></li>
              <?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>

        <?php if(in_array('createGroup', $user_permission) || in_array('updateGroup', $user_permission) || in_array('viewGroup', $user_permission) || in_array('deleteGroup', $user_permission)): ?>
          <li class="treeview" id="mainGroupNav">
            <a href="#">
              <i class="fa fa-files-o"></i>
              <span>Groups</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <?php if(in_array('createGroup', $user_permission)): ?>
                <li id="addGroupNav"><a href="<?php echo base_url('groups/create') ?>"><i class="fa fa-circle-o"></i> Add Group</a></li>
              <?php endif; ?>
              <?php if(in_array('updateGroup', $user_permission) || in_array('viewGroup', $user_permission) || in_array('deleteGroup', $user_permission)): ?>
                <li id="manageGroupNav"><a href="<?php echo base_url('groups') ?>"><i class="fa fa-circle-o"></i> Manage Groups</a></li>
              <?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>

        <?php if(in_array('createBrand', $user_permission) || in_array('updateBrand', $user_permission) || in_array('viewBrand', $user_permission) || in_array('deleteBrand', $user_permission)): ?>
          <li id="brandNav">
            <a href="<?php echo base_url('brands/') ?>">
              <i class="glyphicon glyphicon-tags"></i> <span>Brands</span>
            </a>
          </li>
        <?php endif; ?>

        <?php if(in_array('createCategory', $user_permission) || in_array('updateCategory', $user_permission) || in_array('viewCategory', $user_permission) || in_array('deleteCategory', $user_permission)): ?>
          <li id="categoryNav">
            <a href="<?php echo base_url('category/') ?>">
              <i class="fa fa-files-o"></i> <span>Category / የምርት አይነት</span>
            </a>
          </li>
        <?php endif; ?>

        <?php if(in_array('createStore', $user_permission) || in_array('updateStore', $user_permission) || in_array('viewStore', $user_permission) || in_array('deleteStore', $user_permission)): ?>
          <li id="storeNav">
            <a href="<?php echo base_url('stores/') ?>">
              <i class="fa fa-files-o"></i> <span>Stores / የምርቶች ምድብ</span>
            </a>
          </li>
        <?php endif; ?>

        <?php if(in_array('createAttribute', $user_permission) || in_array('updateAttribute', $user_permission) || in_array('viewAttribute', $user_permission) || in_array('deleteAttribute', $user_permission)): ?>
          <li id="attributeNav">
            <a href="<?php echo base_url('attributes/') ?>">
              <i class="fa fa-files-o"></i> <span>Attributes</span>
            </a>
          </li>
        <?php endif; ?>

        <?php if(in_array('createProduct', $user_permission) || in_array('updateProduct', $user_permission) || in_array('viewProduct', $user_permission) || in_array('deleteProduct', $user_permission)): ?>
          <li class="treeview" id="mainProductNav">
            <a href="#">
              <i class="fa fa-cube"></i>
              <span>Products / ምርቶች</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <?php if(in_array('createProduct', $user_permission)): ?>
                <li id="addProductNav"><a href="<?php echo base_url('products/create') ?>"><i class="fa fa-circle-o"></i> Add Product</a></li>
              <?php endif; ?>
              <?php if(in_array('updateProduct', $user_permission) || in_array('viewProduct', $user_permission) || in_array('deleteProduct', $user_permission)): ?>
                <li id="manageProductNav"><a href="<?php echo base_url('products') ?>"><i class="fa fa-circle-o"></i> Manage Products</a></li>
              <?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>

        <?php if(in_array('createOrder', $user_permission) || in_array('updateOrder', $user_permission) || in_array('viewOrder', $user_permission) || in_array('deleteOrder', $user_permission)): ?>
          <li class="treeview" id="mainOrdersNav">
            <a href="#">
              <i class="fa fa-dollar"></i>
              <span>Orders / ትዕዛዞች</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <?php if(in_array('createOrder', $user_permission)): ?>
                <li id="addOrderNav"><a href="<?php echo base_url('orders/create') ?>"><i class="fa fa-circle-o"></i> Add Order / አዲስ ትዕዛዝ</a></li>
                <li id="addOOrderNav"><a href="<?php echo base_url('orders/create1') ?>"><i class="fa fa-circle-o"></i> Add Organization Order</a></li>
              <?php endif; ?>
              <?php if(in_array('updateOrder', $user_permission) || in_array('viewOrder', $user_permission) || in_array('deleteOrder', $user_permission)): ?>
                <li id="manageOrdersNav"><a href="<?php echo base_url('orders') ?>"><i class="fa fa-circle-o"></i> Manage Orders</a></li>
                <li id="manageOOrdersNav"><a href="<?php echo base_url('orders/in') ?>"><i class="fa fa-circle-o"></i> Organization Orders</a></li>
              <?php endif; ?>
            </ul>
          </li>
        <?php endif; ?>

        <?php if(in_array('createOrder', $user_permission)): ?>
          <li id="processNav">
            <a href="<?php echo base_url('orders/process/') ?>">
              <i class="glyphicon glyphicon-plus-sign"></i> <span>Order Process / የትዕዛዞች ሂደት</span>
            </a>
          </li>
        <?php endif; ?>

        <?php if(in_array('viewOrder', $user_permission)): ?>
          <li id="smsLogNav">
            <a href="<?php echo base_url('orders/sms_log') ?>">
              <i class="glyphicon glyphicon-envelope"></i> <span>SMS Log</span>
            </a>
          </li>
        <?php endif; ?>

        <?php if(in_array('viewReports', $user_permission)): ?>
          <li class="treeview" id="MainreportNav">
            <a href="#">
              <i class="glyphicon glyphicon-stats"></i> <span>Reports / ሪፖርቶች</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li id="addReportNav"><a href="<?php echo base_url('reports/sales/') ?>"><i class="fa fa-institution"></i> Monthly Income</a></li>
              <li id="addReportNav2"><a href="<?php echo base_url('reports/') ?>"><i class="fa fa-calendar-o"></i> Monthly Report</a></li>
            </ul>
          </li>
        <?php endif; ?>

        <?php if(in_array('updateCompany', $user_permission) || in_array('updateSetting', $user_permission)): ?>
          <li id="cfgNav"><a href="<?php echo base_url('configuration/') ?>"><i class="fa fa-cogs"></i> <span>System Configuration</span></a></li>
        <?php endif; ?>

        <?php if(in_array('viewProfile', $user_permission)): ?>
          <li><a href="<?php echo base_url('users/profile/') ?>"><i class="fa fa-user-o"></i> <span>Profile</span></a></li>
        <?php endif; ?>

      <?php endif; ?>

      <!-- user permission info -->
      <li class="mt-4 border-t border-white/10 pt-3">
        <a href="<?php echo base_url('auth/logout') ?>" class="!text-rose-300 hover:!bg-rose-500/10 hover:!text-rose-200">
          <i class="glyphicon glyphicon-log-out"></i> <span>Logout</span>
        </a>
      </li>

    </ul>
  </section>
  <!-- /.sidebar -->
</aside>
