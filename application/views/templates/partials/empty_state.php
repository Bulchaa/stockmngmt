<?php
/**
 * Empty state (PARTIAL) — friendly placeholder when a list/table has no rows.
 *
 *   <?php $this->load->view('templates/partials/empty_state', array(
 *       'es_title' => 'No brands yet',
 *       'es_text'  => 'Create your first brand to start grouping products.',
 *       'es_icon'  => 'fa fa-tag',
 *       'es_action'=> '<a href="…" class="btn btn-primary">Add Brand</a>',
 *   )); ?>
 *
 * @var string $es_title   Headline (required)
 * @var string $es_text    Supporting sentence
 * @var string $es_icon    Icon classes (default 'fa fa-inbox')
 * @var string $es_action  Raw HTML for the call-to-action button
 * @var string $es_size    'full' (own card) | 'inline' (used inside a card body)
 */

$es_title   = isset($es_title) ? $es_title : 'Nothing here yet';
$es_text    = isset($es_text) ? $es_text : '';
$es_icon    = isset($es_icon) ? $es_icon : 'fa fa-inbox';
$es_action  = isset($es_action) ? $es_action : '';
$es_size    = isset($es_size) ? $es_size : 'inline';
$es_wrapper = ($es_size === 'full') ? 'rounded-2xl border border-slate-200/80 bg-white shadow-card' : '';
?>
<div class="<?php echo $es_wrapper; ?> flex flex-col items-center justify-center px-6 py-14 text-center">
  <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500/10 to-violet-500/10 text-2xl text-indigo-500 ring-1 ring-indigo-500/10">
    <i class="<?php echo html_escape($es_icon); ?>"></i>
  </span>
  <h3 class="mt-4 text-base font-bold text-slate-800"><?php echo html_escape($es_title); ?></h3>
  <?php if ($es_text !== ''): ?>
    <p class="mt-1 max-w-sm text-sm leading-6 text-slate-500"><?php echo html_escape($es_text); ?></p>
  <?php endif; ?>
  <?php if ($es_action !== ''): ?>
    <div class="mt-5"><?php echo $es_action; ?></div>
  <?php endif; ?>
</div>
