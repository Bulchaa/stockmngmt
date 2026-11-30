
  <footer class="main-footer">
    <strong class="font-semibold text-slate-700">&copy; <?php echo $company_data['company_name'] ?? 'Yeroo Printing' ?> <?php echo date('Y') ?>.</strong>
    <span class="text-slate-400">All rights reserved.</span>
    <div class="pull-right">
      <a href="<?php echo base_url('documentation/index.html') ?>" target="_blank" rel="noopener"><i class="fa fa-book"></i> Documentation</a>
      <span class="text-slate-300">|</span>
      <span><b>Version</b> 0.1.0</span>
    </div>
  </footer>

  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<script>
  // Smoothly close flash messages that were not dismissed manually.
  setTimeout(function () {
    if (window.jQuery) {
      jQuery('.alert-dismissible').fadeOut(600);
    }
  }, 9000);
</script>
</body>
</html>
