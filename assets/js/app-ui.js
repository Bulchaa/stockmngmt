/* =============================================================
   Yero Printing ERP — app shell behaviour
   Small vanilla-JS replacement for the AdminLTE sidebar helper.
   Bootstrap JS is still used for modals, alerts and tabs.
   ============================================================= */
(function () {
  'use strict';

  function openActiveParents() {
    document.querySelectorAll('.sidebar-menu .treeview-menu li.active').forEach(function (item) {
      var parent = item.closest('.treeview');
      if (parent) parent.classList.add('menu-open');
    });
  }

  function closeSidebar() {
    document.body.classList.remove('sidebar-open');
  }

  document.addEventListener('DOMContentLoaded', function () {
    var body = document.body;
    var toggle = document.getElementById('sidebarToggle');
    var overlay = document.getElementById('sidebarOverlay');

    if (toggle) {
      toggle.addEventListener('click', function (event) {
        event.preventDefault();
        body.classList.toggle('sidebar-open');
        toggle.setAttribute('aria-expanded', body.classList.contains('sidebar-open') ? 'true' : 'false');
      });
    }

    if (overlay) {
      overlay.addEventListener('click', closeSidebar);
    }

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') closeSidebar();
    });

    // Expand / collapse sidebar groups.
    document.querySelectorAll('.sidebar-menu .treeview > a').forEach(function (link) {
      link.addEventListener('click', function (event) {
        var href = link.getAttribute('href');
        if (href && href !== '#') return;

        event.preventDefault();
        var parent = link.parentElement;
        if (!parent) return;

        var wasOpen = parent.classList.contains('menu-open');
        document.querySelectorAll('.sidebar-menu .treeview.menu-open').forEach(function (open) {
          if (open !== parent) open.classList.remove('menu-open');
        });
        parent.classList.toggle('menu-open', !wasOpen);
      });
    });

    // Close the off-canvas sidebar when a destination is chosen.
    document.querySelectorAll('.sidebar-menu a[href]').forEach(function (link) {
      var href = link.getAttribute('href');
      if (!href || href === '#') return;
      link.addEventListener('click', function () {
        if (window.innerWidth < 1024) closeSidebar();
      });
    });

    // Keep the layout sane when resizing from mobile to desktop.
    window.addEventListener('resize', function () {
      if (window.innerWidth >= 1024) closeSidebar();
    });

    openActiveParents();
    setTimeout(openActiveParents, 80);
    setTimeout(openActiveParents, 300);
  });

  // Page scripts add the "active" class inside jQuery ready handlers,
  // so re-run once those have finished too.
  if (window.jQuery) {
    window.jQuery(function () {
      setTimeout(openActiveParents, 0);
      setTimeout(openActiveParents, 150);
    });
  }
})();
