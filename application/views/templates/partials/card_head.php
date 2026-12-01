<?php
/**
 * Card header (PARTIAL) — renders the header of a `.box` card.
 *
 *   <div class="box">
 *     <?php $this->load->view('templates/partials/card_head', array(
 *         'ct_title'  => 'Manage Brands',
 *         'ct_count'  => 12,                                  // optional badge
 *         'ct_action' => '<button class="btn btn-sm btn-default">Export</button>',
 *     )); ?>
 *     <div class="box-body"> … </div>
 *   </div>
 *
 * @var string $ct_title    Card title (required)
 * @var string $ct_subtitle Muted helper text under the title
 * @var mixed  $ct_count    Optional count rendered as a badge
 * @var string $ct_action   Raw HTML rendered on the right of the header
 */

$ct_title    = isset($ct_title) ? $ct_title : '';
$ct_subtitle = isset($ct_subtitle) ? $ct_subtitle : '';
$ct_count    = isset($ct_count) ? $ct_count : NULL;
$ct_action   = isset($ct_action) ? $ct_action : '';
?>
<div class="box-header">
  <div class="min-w-0">
    <h3 class="box-title">
      <?php echo html_escape($ct_title); ?>
      <?php if ($ct_count !== NULL): ?>
        <span class="label label-primary ml-1"><?php echo (int) $ct_count; ?></span>
      <?php endif; ?>
    </h3>
    <?php if ($ct_subtitle !== ''): ?>
      <p class="mt-0.5 text-xs text-slate-400"><?php echo html_escape($ct_subtitle); ?></p>
    <?php endif; ?>
  </div>
  <?php if ($ct_action !== ''): ?>
    <div class="flex flex-wrap items-center gap-2"><?php echo $ct_action; ?></div>
  <?php endif; ?>
</div>
