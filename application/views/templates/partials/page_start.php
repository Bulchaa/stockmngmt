<?php
/**
 * Page shell (PARTIAL) — opens the content wrapper and renders the page header.
 *
 * Load it as the FIRST line of a view and close it with page_end.php:
 *
 *   <?php $this->load->view('templates/partials/page_start', array(
 *       'pt_eyebrow'     => 'Catalogue',
 *       'pt_title'       => 'Brands',
 *       'pt_small'       => 'Manage brand records',
 *       'pt_breadcrumb'  => array('Home' => base_url('dashboard'), 'Brands' => NULL),
 *       'pt_action'      => '<button class="btn btn-primary" ...>Add Brand</button>',
 *   )); ?>
 *
 * All variables are optional and prefixed with `pt_` so they never collide
 * with controller data.
 *
 * @var string $pt_eyebrow       Small uppercase kicker above the title (default 'Manage')
 * @var string $pt_title         Page heading — shown bold (required in practice)
 * @var string $pt_small         Muted text appended to the heading (legacy <small>)
 * @var string $pt_description   Paragraph rendered under the heading (plain text)
 * @var array  $pt_breadcrumb    ['Label' => url] — last entry = current page (NULL url)
 * @var string $pt_action        Raw HTML rendered on the right side (buttons etc.)
 * @var bool   $pt_show_flash    Render the flash-message partial (default TRUE)
 * @var string $pt_messages_id   id of the AJAX result slot (default 'messages')
 */

$pt_eyebrow     = isset($pt_eyebrow) ? $pt_eyebrow : 'Manage';
$pt_title       = isset($pt_title) ? $pt_title : '';
$pt_small       = isset($pt_small) ? $pt_small : '';
$pt_description = isset($pt_description) ? $pt_description : '';
$pt_breadcrumb  = isset($pt_breadcrumb) ? (array) $pt_breadcrumb : array();
$pt_action      = isset($pt_action) ? $pt_action : '';
$pt_show_flash  = isset($pt_show_flash) ? (bool) $pt_show_flash : TRUE;
$pt_messages_id = isset($pt_messages_id) ? $pt_messages_id : 'messages';
?>
<div class="content-wrapper">

  <!-- Page header -->
  <section class="content-header">
    <div class="min-w-0">
      <?php if ($pt_eyebrow !== ''): ?>
        <p class="text-[11px] font-bold uppercase tracking-[.22em] text-indigo-500"><?php echo html_escape($pt_eyebrow); ?></p>
      <?php endif; ?>

      <h1 class="mt-1">
        <?php echo html_escape($pt_title); ?>
        <?php if ($pt_small !== ''): ?>
          <small><?php echo html_escape($pt_small); ?></small>
        <?php endif; ?>
      </h1>

      <?php if ($pt_description !== ''): ?>
        <p class="mt-1 max-w-3xl text-sm leading-6 text-slate-500"><?php echo html_escape($pt_description); ?></p>
      <?php endif; ?>

      <?php if (!empty($pt_breadcrumb)): ?>
        <ol class="breadcrumb mt-3">
          <?php foreach ($pt_breadcrumb as $pt_label => $pt_url): ?>
            <li<?php echo $pt_url ? '' : ' class="active"'; ?>>
              <?php if ($pt_url): ?>
                <a href="<?php echo html_escape($pt_url); ?>"><?php echo html_escape($pt_label); ?></a>
              <?php else: ?>
                <?php echo html_escape($pt_label); ?>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    </div>

    <?php if ($pt_action !== ''): ?>
      <div class="flex flex-wrap items-center gap-2"><?php echo $pt_action; ?></div>
    <?php endif; ?>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="page-body space-y-5">
      <?php if ($pt_show_flash): ?>
        <?php $this->load->view('templates/partials/flash'); ?>
      <?php endif; ?>

      <!-- Slot filled by AJAX handlers (validation / operation messages) -->
      <div id="<?php echo html_escape($pt_messages_id); ?>"></div>
