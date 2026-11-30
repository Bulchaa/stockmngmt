<header class="main-header">
  <!-- Brand -->
  <a href="<?php echo base_url('dashboard') ?>" class="logo">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-fuchsia-500 text-white shadow-lg shadow-indigo-950/50">
      <i class="fa fa-print"></i>
    </span>
    <span class="hidden min-w-0 leading-tight sm:block">
      <span class="logo-lg block truncate">Yeroo Printing</span>
      <span class="block text-[10px] font-semibold uppercase tracking-[.22em] text-slate-400">ERP &middot; OMS</span>
    </span>
  </a>

  <!-- Sidebar toggle (mobile / tablet) -->
  <button type="button" id="sidebarToggle" class="sidebar-toggle" aria-label="Toggle navigation">
    <i class="fa fa-bars"></i>
  </button>

  <!-- Page title -->
  <div class="hidden min-w-0 flex-1 px-4 lg:block">
    <p class="truncate text-sm font-semibold text-slate-200"><?php echo isset($page_title) ? html_escape($page_title) : ''; ?></p>
    <p class="text-[11px] font-medium text-slate-500"><?php echo date('l, j F Y'); ?></p>
  </div>

  <!-- Right side -->
  <div class="navbar-custom-menu">
    <ul class="navbar-nav">
      <?php if(isset($user_permission) && is_array($user_permission) && in_array('createOrder', $user_permission)): ?>
        <li class="hidden md:block">
          <a href="<?php echo base_url('orders/create') ?>" class="!bg-gradient-to-r !from-indigo-600 !to-violet-600 !text-white shadow-lg shadow-indigo-950/40 hover:!text-white">
            <i class="fa fa-plus"></i>
            <span class="hidden xl:inline">New Order</span>
          </a>
        </li>
      <?php endif; ?>

      <li class="hidden md:block">
        <a href="<?php echo base_url('documentation/index.html') ?>" target="_blank" rel="noopener" title="User Guide &amp; Documentation">
          <i class="fa fa-book"></i>
          <span class="hidden xl:inline">Docs</span>
        </a>
      </li>

      <?php if(isset($user_permission) && is_array($user_permission) && in_array('viewProfile', $user_permission)): ?>
        <li class="hidden sm:block">
          <a href="<?php echo base_url('users/profile/') ?>" title="My profile">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-xs font-bold text-white">
              <?php echo strtoupper(substr((string) $this->session->userdata('username'), 0, 1)); ?>
            </span>
            <span class="hidden max-w-[9rem] truncate xl:inline"><?php echo html_escape((string) $this->session->userdata('username')); ?></span>
          </a>
        </li>
      <?php endif; ?>

      <li>
        <a href="<?php echo base_url('auth/logout') ?>" title="Logout" class="hover:!bg-rose-500/20 hover:!text-rose-200">
          <i class="fa fa-sign-out"></i>
          <span class="hidden xl:inline">Logout</span>
        </a>
      </li>
    </ul>
  </div>
</header>
