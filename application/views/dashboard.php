<?php
  $company_name = $company_data['company_name'] ?? 'Yeroo Printing';
  $processed_pct = (!empty($total_orders)) ? (int) round(($total_processed_orders / $total_orders) * 100) : 0;
  $paid_pct = (!empty($total_orders)) ? (int) round(($total_paid_orders / $total_orders) * 100) : 0;
  $can = function ($permission) use ($user_permission) {
      return is_array($user_permission) && in_array($permission, $user_permission);
  };
?>
<div class="content-wrapper">
  <!-- Content Header -->
  <section class="content-header">
    <div>
      <p class="text-[11px] font-bold uppercase tracking-[.22em] text-indigo-500">Overview</p>
      <h1 class="mt-1">
        Dashboard
        <small>Control panel</small>
      </h1>
      <p class="mt-1 text-sm text-slate-500">
        Welcome back, <span class="font-semibold text-slate-700"><?php echo html_escape((string) $this->session->userdata('username')); ?></span>.
        Here is the latest snapshot of your business.
      </p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <?php if($can('createOrder')): ?>
        <a href="<?php echo base_url('orders/create') ?>" class="btn btn-primary">
          <i class="fa fa-plus"></i> New Order
        </a>
      <?php endif; ?>
      <?php if($can('viewReports')): ?>
        <a href="<?php echo base_url('reports/') ?>" class="btn btn-default">
          <i class="fa fa-bar-chart"></i> Reports
        </a>
      <?php endif; ?>
    </div>
  </section>

  <!-- Main content -->
  <section class="content">

    <!-- Hero -->
    <div class="relative mb-6 overflow-hidden rounded-3xl bg-gradient-to-r from-slate-950 via-indigo-950 to-violet-950 p-6 text-white shadow-2xl shadow-indigo-950/30 sm:p-8">
      <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-indigo-500/20 blur-3xl"></div>
      <div class="pointer-events-none absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-fuchsia-500/20 blur-3xl"></div>
      <div class="relative flex flex-wrap items-end justify-between gap-6">
        <div class="max-w-2xl">
          <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[11px] font-bold uppercase tracking-[.18em] text-indigo-200">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
            System Online
          </span>
          <h2 class="mt-4 text-2xl font-black tracking-tight sm:text-3xl">
            <?php echo html_escape($company_name); ?>
          </h2>
          <p class="mt-2 max-w-xl text-sm leading-6 text-slate-300">
            Orders, products, payments and customer records — all in one place.
            Keep the workflow moving and your print jobs on schedule.
          </p>
        </div>
        <div class="flex flex-wrap gap-3">
          <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 backdrop-blur">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Today</p>
            <p class="mt-1 text-sm font-semibold text-white"><?php echo date('D, j M Y'); ?></p>
          </div>
          <?php if($is_admin): ?>
            <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 backdrop-blur">
              <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Orders Today</p>
              <p class="mt-1 text-sm font-semibold text-white"><?php echo (int) $total_orders; ?> total</p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <?php if($is_admin == true): ?>
      <!-- Stat cards -->
      <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="<?php echo base_url('products/') ?>" class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-card-hover">
          <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-cyan-500/10"></div>
          <div class="relative flex items-start justify-between">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-400 to-sky-600 text-white shadow-lg shadow-cyan-500/25"><i class="ion ion-bag"></i></span>
            <i class="fa fa-arrow-right text-slate-300 transition group-hover:translate-x-1 group-hover:text-indigo-500"></i>
          </div>
          <p class="relative mt-4 text-3xl font-black tracking-tight text-slate-900"><?php echo (int) $total_products; ?></p>
          <p class="relative mt-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Products</p>
          <p class="relative text-[11px] text-slate-400">ጠቅለላ ምርቶች</p>
        </a>

        <a href="<?php echo base_url('orders/') ?>" class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-card-hover">
          <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-emerald-500/10"></div>
          <div class="relative flex items-start justify-between">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-green-600 text-white shadow-lg shadow-emerald-500/25"><i class="fa fa-check-circle"></i></span>
            <i class="fa fa-arrow-right text-slate-300 transition group-hover:translate-x-1 group-hover:text-indigo-500"></i>
          </div>
          <p class="relative mt-4 text-3xl font-black tracking-tight text-slate-900"><?php echo (int) $total_paid_orders; ?></p>
          <p class="relative mt-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Paid Orders</p>
          <p class="relative text-[11px] text-slate-400">የተከፈሉ ትዕዛዞች</p>
        </a>

        <a href="<?php echo base_url('orders/') ?>" class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-card-hover">
          <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-fuchsia-500/10"></div>
          <div class="relative flex items-start justify-between">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-fuchsia-500 to-purple-700 text-white shadow-lg shadow-fuchsia-500/25"><i class="fa fa-shopping-cart"></i></span>
            <i class="fa fa-arrow-right text-slate-300 transition group-hover:translate-x-1 group-hover:text-indigo-500"></i>
          </div>
          <p class="relative mt-4 text-3xl font-black tracking-tight text-slate-900"><?php echo (int) $total_orders; ?></p>
          <p class="relative mt-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Orders</p>
          <p class="relative text-[11px] text-slate-400">ትዕዛዞች</p>
        </a>

        <a href="<?php echo base_url('orders/process') ?>" class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-card-hover">
          <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-indigo-500/10"></div>
          <div class="relative flex items-start justify-between">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-700 text-white shadow-lg shadow-indigo-500/25"><i class="fa fa-tasks"></i></span>
            <i class="fa fa-arrow-right text-slate-300 transition group-hover:translate-x-1 group-hover:text-indigo-500"></i>
          </div>
          <p class="relative mt-4 text-3xl font-black tracking-tight text-slate-900"><?php echo (int) $total_processed_orders; ?></p>
          <p class="relative mt-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Processed Orders</p>
          <p class="relative text-[11px] text-slate-400">የተፈጸሙ ትዕዛዞች</p>
        </a>

        <a href="<?php echo base_url('orders/') ?>" class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-card-hover">
          <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-rose-500/10"></div>
          <div class="relative flex items-start justify-between">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-rose-500 to-red-600 text-white shadow-lg shadow-rose-500/25"><i class="fa fa-exclamation-circle"></i></span>
            <i class="fa fa-arrow-right text-slate-300 transition group-hover:translate-x-1 group-hover:text-indigo-500"></i>
          </div>
          <p class="relative mt-4 text-3xl font-black tracking-tight text-slate-900"><?php echo (int) $total_loan_orders; ?></p>
          <p class="relative mt-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Loan Orders</p>
          <p class="relative text-[11px] text-slate-400">የብድር ትዕዛዞች</p>
        </a>

        <a href="<?php echo base_url('orders/in') ?>" class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-card-hover">
          <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-sky-500/10"></div>
          <div class="relative flex items-start justify-between">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-sky-500 to-blue-600 text-white shadow-lg shadow-sky-500/25"><i class="fa fa-building"></i></span>
            <i class="fa fa-arrow-right text-slate-300 transition group-hover:translate-x-1 group-hover:text-indigo-500"></i>
          </div>
          <p class="relative mt-4 text-3xl font-black tracking-tight text-slate-900"><?php echo (int) $total_customer_orders; ?></p>
          <p class="relative mt-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Organization Orders</p>
          <p class="relative text-[11px] text-slate-400">የድንበኞች ትዕዛዞች</p>
        </a>

        <a href="<?php echo base_url('users/') ?>" class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-card-hover">
          <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-amber-500/10"></div>
          <div class="relative flex items-start justify-between">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-white shadow-lg shadow-amber-500/25"><i class="ion ion-android-people"></i></span>
            <i class="fa fa-arrow-right text-slate-300 transition group-hover:translate-x-1 group-hover:text-indigo-500"></i>
          </div>
          <p class="relative mt-4 text-3xl font-black tracking-tight text-slate-900"><?php echo (int) $total_users; ?></p>
          <p class="relative mt-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Users</p>
          <p class="relative text-[11px] text-slate-400">ተጠቃሚዎች</p>
        </a>

        <a href="<?php echo base_url('stores/') ?>" class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-card-hover">
          <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-teal-500/10"></div>
          <div class="relative flex items-start justify-between">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-teal-400 to-cyan-600 text-white shadow-lg shadow-teal-500/25"><i class="ion ion-android-home"></i></span>
            <i class="fa fa-arrow-right text-slate-300 transition group-hover:translate-x-1 group-hover:text-indigo-500"></i>
          </div>
          <p class="relative mt-4 text-3xl font-black tracking-tight text-slate-900"><?php echo (int) $total_stores; ?></p>
          <p class="relative mt-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Stores</p>
          <p class="relative text-[11px] text-slate-400">የምርቶች ምድብ</p>
        </a>
      </div>

      <!-- Pipeline + quick actions -->
      <div class="mt-6 grid gap-5 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card xl:col-span-2">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
              <h3 class="text-base font-bold text-slate-900">Order Pipeline</h3>
              <p class="text-xs text-slate-500">How your orders are progressing right now.</p>
            </div>
            <a href="<?php echo base_url('orders/') ?>" class="text-xs font-bold uppercase tracking-wider text-indigo-600 hover:text-indigo-700">View orders</a>
          </div>

          <div class="mt-6 space-y-5">
            <div>
              <div class="mb-2 flex items-center justify-between text-xs font-semibold">
                <span class="text-slate-600"><i class="fa fa-check-circle mr-1 text-emerald-500"></i> Paid orders</span>
                <span class="text-slate-900"><?php echo (int) $total_paid_orders; ?> / <?php echo (int) $total_orders; ?></span>
              </div>
              <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-green-600" style="width: <?php echo $paid_pct; ?>%"></div>
              </div>
            </div>

            <div>
              <div class="mb-2 flex items-center justify-between text-xs font-semibold">
                <span class="text-slate-600"><i class="fa fa-tasks mr-1 text-indigo-500"></i> Processed orders</span>
                <span class="text-slate-900"><?php echo (int) $total_processed_orders; ?> / <?php echo (int) $total_orders; ?></span>
              </div>
              <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-gradient-to-r from-indigo-400 to-violet-600" style="width: <?php echo $processed_pct; ?>%"></div>
              </div>
            </div>

            <?php if($total_loan_orders > 0): ?>
              <div class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                <i class="fa fa-exclamation-triangle mt-0.5 text-amber-500"></i>
                <p>
                  <span class="font-bold"><?php echo (int) $total_loan_orders; ?> loan order(s)</span>
                  need follow-up. Review outstanding balances before closing the day.
                </p>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
          <h3 class="text-base font-bold text-slate-900">Quick Actions</h3>
          <p class="text-xs text-slate-500">Jump straight to the most-used screens.</p>

          <div class="mt-4 grid gap-2">
            <?php if($can('createOrder')): ?>
              <a href="<?php echo base_url('orders/create') ?>" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600"><i class="fa fa-plus"></i></span>
                Create a new order
              </a>
            <?php endif; ?>
            <?php if($can('createCustomer')): ?>
              <a href="<?php echo base_url('customers/create') ?>" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600"><i class="fa fa-user-plus"></i></span>
                Add a customer
              </a>
            <?php endif; ?>
            <?php if($can('createProduct')): ?>
              <a href="<?php echo base_url('products/create') ?>" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-fuchsia-100 text-fuchsia-600"><i class="fa fa-cube"></i></span>
                Add a product
              </a>
            <?php endif; ?>
            <?php if($can('viewReports')): ?>
              <a href="<?php echo base_url('reports/sales/') ?>" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-100 text-amber-600"><i class="fa fa-bar-chart"></i></span>
                Open sales reports
              </a>
            <?php endif; ?>
            <a href="<?php echo base_url('users/profile/') ?>" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
              <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-100 text-sky-600"><i class="fa fa-user"></i></span>
              My profile
            </a>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="grid gap-5 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
          <h3 class="text-base font-bold text-slate-900">Quick Actions</h3>
          <p class="text-xs text-slate-500">Everything you have access to, one click away.</p>
          <div class="mt-4 grid gap-2">
            <?php if($can('createOrder')): ?>
              <a href="<?php echo base_url('orders/create') ?>" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600"><i class="fa fa-plus"></i></span>
                Create a new order
              </a>
            <?php endif; ?>
            <?php if($can('viewOrder')): ?>
              <a href="<?php echo base_url('orders/') ?>" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600"><i class="fa fa-list"></i></span>
                Manage orders
              </a>
            <?php endif; ?>
            <?php if($can('viewCustomer')): ?>
              <a href="<?php echo base_url('customers/') ?>" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-100 text-sky-600"><i class="fa fa-users"></i></span>
                Customers
              </a>
            <?php endif; ?>
            <a href="<?php echo base_url('users/profile/') ?>" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
              <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-100 text-amber-600"><i class="fa fa-user"></i></span>
              My profile
            </a>
          </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 p-6 text-white shadow-xl shadow-indigo-500/25">
          <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>
          <p class="text-[11px] font-bold uppercase tracking-[.2em] text-indigo-200">Need help?</p>
          <h3 class="mt-2 text-xl font-black">User guide & documentation</h3>
          <p class="mt-2 text-sm leading-6 text-indigo-100">
            Learn how to create orders, process payments, print receipts and manage your team.
          </p>
          <a href="<?php echo base_url('documentation/index.html') ?>" target="_blank" rel="noopener" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-indigo-700 shadow-lg transition hover:-translate-y-0.5">
            Open documentation <i class="fa fa-arrow-right"></i>
          </a>
        </div>
      </div>
    <?php endif; ?>

  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script type="text/javascript">
  $(document).ready(function() {
    $("#dashboardMainMenu").addClass('active');
  });
</script>
