/* =============================================================
   Yero Printing ERP — app shell behaviour
   Small vanilla-JS replacement for the AdminLTE sidebar helper.
   Modals are handled here (data-modal-open / data-modal-close);
   Bootstrap JS is still used for alerts and tabs.
   ============================================================= */
(function () {
  'use strict';

  /* ------------------------------------------------------------
     MODALS — vanilla replacement for Bootstrap's modal plugin.
     Open:  data-modal-open="#id"   Close: data-modal-close
     Scripted: AppUI.modal.open('#id') / AppUI.modal.close('#id')
     ESC and a click on the backdrop (or the modal surface outside
     the dialog) close the topmost modal, like Bootstrap did.
     ------------------------------------------------------------ */
  var modalStack = [];

  function resolveModal(target) {
    if (!target) return null;
    if (typeof target !== 'string') return target;
    var selector = target.charAt(0) === '#' || target.charAt(0) === '.' ? target : '#' + target;
    try {
      return document.querySelector(selector);
    } catch (err) {
      return null;
    }
  }

  function openModal(target) {
    var modal = resolveModal(target);
    if (!modal) return false;
    for (var i = 0; i < modalStack.length; i++) {
      if (modalStack[i].modal === modal) return false; // already open
    }

    var backdrop = document.createElement('div');
    backdrop.className = 'modal-backdrop fade';
    document.body.appendChild(backdrop);

    // Show the dialog first, then add ".in" after a reflow so the
    // fade/translate transition runs (display:none → block in a single
    // style pass would jump straight to the end state).
    modal.style.display = 'block';
    void modal.offsetWidth;
    modal.classList.add('in');
    requestAnimationFrame(function () {
      backdrop.classList.add('in');
    });

    document.body.classList.add('modal-open');
    modalStack.push({ modal: modal, backdrop: backdrop });
    modal.focus();
    return true;
  }

  function closeModal(target) {
    var modal = resolveModal(target);
    if (!modal) return false;

    var index = -1;
    for (var i = 0; i < modalStack.length; i++) {
      if (modalStack[i].modal === modal) index = i;
    }
    if (index === -1) return false;

    var entry = modalStack.splice(index, 1)[0];
    // Inline display:block is kept until the fade-out finishes so the
    // dialog/backdrop transitions stay visible.
    modal.classList.remove('in');
    entry.backdrop.classList.remove('in');
    setTimeout(function () {
      if (entry.backdrop.parentNode) entry.backdrop.parentNode.removeChild(entry.backdrop);
      var stillOpen = modalStack.some(function (open) { return open.modal === modal; });
      if (!stillOpen) modal.style.display = '';
    }, 200);

    if (!modalStack.length) document.body.classList.remove('modal-open');
    return true;
  }

  function topModal() {
    return modalStack.length ? modalStack[modalStack.length - 1].modal : null;
  }

  document.addEventListener('click', function (event) {
    var target = event.target;
    if (!target || !target.closest) return;

    var opener = target.closest('[data-modal-open]');
    if (opener) {
      event.preventDefault();
      openModal(opener.getAttribute('data-modal-open'));
      return;
    }

    var closer = target.closest('[data-modal-close]');
    if (closer) {
      event.preventDefault();
      closeModal(closer.closest('.modal'));
      return;
    }

    // Click on the backdrop, or on the modal surface outside the
    // dialog, closes it (Bootstrap's default behaviour).
    if (target.classList && (target.classList.contains('modal-backdrop') || target.classList.contains('modal'))) {
      closeModal(target.classList.contains('modal') ? target : topModal());
    }
  });

  // Expose the scripted API used by page inline JS.
  window.AppUI = window.AppUI || {};
  window.AppUI.modal = { open: openModal, close: closeModal };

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
      if (event.key !== 'Escape') return;
      // ESC closes an open modal first; the sidebar only when none is.
      if (modalStack.length) {
        closeModal(topModal());
        return;
      }
      closeSidebar();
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
