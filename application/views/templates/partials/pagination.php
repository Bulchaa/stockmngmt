<?php
/**
 * Pagination (PARTIAL) — wraps CodeIgniter's Bootstrap-style pagination links.
 *
 * Pass the already generated HTML:
 *   <?php $this->load->view('templates/partials/pagination', array(
 *       'pg_html' => $this->pagination->create_links(),
 *   )); ?>
 *
 * The `.pagination` component in tailwind.src.css already skins the
 * `<ul class="pagination">` markup CI3 produces with Tailwind.
 *
 * @var string $pg_html  Pagination HTML (create_links())
 * @var string $pg_info  Optional "Showing x of y" text
 */

$pg_html = isset($pg_html) ? trim((string) $pg_html) : '';
$pg_info = isset($pg_info) ? $pg_info : '';
?>
<?php if ($pg_html !== '' || $pg_info !== ''): ?>
  <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-5 py-4">
    <?php if ($pg_info !== ''): ?>
      <p class="text-xs text-slate-500"><?php echo html_escape($pg_info); ?></p>
    <?php else: ?>
      <span></span>
    <?php endif; ?>
    <?php if ($pg_html !== ''): ?>
      <nav class="overflow-x-auto" aria-label="Pagination"><?php echo $pg_html; ?></nav>
    <?php endif; ?>
  </div>
<?php endif; ?>
