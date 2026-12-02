<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<div style="border:1px solid #fecaca;border-left:4px solid #e11d48;background:#fff1f2;border-radius:.75rem;padding:16px 20px;margin:0 0 10px 0;color:#0f172a;font-family:Inter, ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">

<h4 style="margin:0 0 10px;font-size:14px;font-weight:700;color:#be123c;">An uncaught Exception was encountered</h4>

<p style="margin:4px 0;font-size:13px;line-height:1.6;color:#475569;"><strong style="color:#334155;">Type:</strong> <?php echo get_class($exception); ?></p>
<p style="margin:4px 0;font-size:13px;line-height:1.6;color:#475569;"><strong style="color:#334155;">Message:</strong> <?php echo $message; ?></p>
<p style="margin:4px 0;font-size:13px;line-height:1.6;color:#475569;"><strong style="color:#334155;">Filename:</strong> <?php echo $exception->getFile(); ?></p>
<p style="margin:4px 0;font-size:13px;line-height:1.6;color:#475569;"><strong style="color:#334155;">Line Number:</strong> <?php echo $exception->getLine(); ?></p>

<?php if (defined('SHOW_DEBUG_BACKTRACE') && SHOW_DEBUG_BACKTRACE === TRUE): ?>

	<p style="margin:10px 0 4px;font-size:13px;font-weight:600;color:#334155;">Backtrace:</p>
	<?php foreach ($exception->getTrace() as $error): ?>

		<?php if (isset($error['file']) && strpos($error['file'], realpath(BASEPATH)) !== 0): ?>

			<p style="margin:4px 0 4px 16px;font-size:13px;line-height:1.6;color:#475569;">
			File: <?php echo $error['file']; ?><br />
			Line: <?php echo $error['line']; ?><br />
			Function: <?php echo $error['function']; ?>
			</p>
		<?php endif ?>

	<?php endforeach ?>

<?php endif ?>

</div>
