<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// The router can raise a 404 before any helper is autoloaded, so fall back to
// the app's own directory (derived from the front controller) for the home link.
if (function_exists('base_url')) {
	$err_home       = base_url('dashboard');
	$err_home_label = 'Back to dashboard';
} else {
	$err_home       = rtrim(str_replace('\\', '/', dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/')), '/') . '/';
	$err_home_label = 'Back to home';
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo html_escape($heading); ?></title>
<style>
	* { box-sizing: border-box; }
	body {
		margin: 0;
		min-height: 100vh;
		display: flex;
		align-items: center;
		justify-content: center;
		padding: 24px;
		background:
			radial-gradient(1000px 520px at 8% -10%, #eef2ff 0%, rgba(238, 242, 255, 0) 60%),
			radial-gradient(900px 480px at 108% 110%, #f5f3ff 0%, rgba(245, 243, 255, 0) 60%),
			#f8fafc;
		color: #0f172a;
		font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
		-webkit-font-smoothing: antialiased;
	}
	.card {
		width: 100%;
		max-width: 560px;
		overflow: hidden;
		background: #fff;
		border: 1px solid #e2e8f0;
		border-radius: 1rem;
		box-shadow: 0 1px 2px 0 rgb(15 23 42 / 0.04), 0 12px 32px -12px rgb(15 23 42 / 0.18);
	}
	.bar { height: 4px; background: linear-gradient(90deg, #4f46e5, #7c3aed); }
	.inner { padding: 32px; }
	.kicker {
		margin: 0;
		font-size: 11px;
		font-weight: 700;
		letter-spacing: .22em;
		text-transform: uppercase;
		color: #6366f1;
	}
	h1 { margin: 10px 0 0; font-size: 30px; font-weight: 800; letter-spacing: -.02em; line-height: 1.15; }
	.lead {
		margin: 14px 0 0;
		font-size: 14px;
		line-height: 1.65;
		color: #475569;
		word-break: break-word;
	}
	.code {
		margin-top: 16px;
		padding: 12px 14px;
		overflow-x: auto;
		background: #0f172a;
		border-radius: .75rem;
		color: #e2e8f0;
		font-family: Consolas, Monaco, "Courier New", monospace;
		font-size: 12px;
		line-height: 1.6;
		white-space: pre-wrap;
		word-break: break-word;
	}
	.actions { margin-top: 24px; display: flex; flex-wrap: wrap; gap: 12px; }
	.btn {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		gap: 8px;
		padding: 10px 16px;
		border-radius: .75rem;
		font-size: 14px;
		font-weight: 600;
		text-decoration: none;
		transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
	}
	.btn-primary {
		background: linear-gradient(90deg, #4f46e5, #7c3aed);
		color: #fff;
		box-shadow: 0 10px 20px -12px rgb(79 70 229 / .8);
	}
	.btn-primary:hover { transform: translateY(-1px); }
	.btn-ghost { background: #fff; border: 1px solid #e2e8f0; color: #334155; }
	.btn-ghost:hover { background: #f8fafc; }
	.foot { margin-top: 20px; font-size: 12px; color: #94a3b8; }
</style>
</head>
<body>
	<main class="card">
		<div class="bar"></div>
		<div class="inner">
			<p class="kicker">Yeroo Printing ERP</p>
			<h1><?php echo html_escape($heading); ?></h1>
			<div class="lead"><?php echo $message; ?></div>

			<div class="actions">
				<a class="btn btn-primary" href="<?php echo html_escape($err_home); ?>"><?php echo html_escape($err_home_label); ?></a>
				<a class="btn btn-ghost" href="javascript:history.back()">Go back</a>
			</div>

			<p class="foot">If this keeps happening, check the application log at <code>application/logs/</code>.</p>
		</div>
	</main>
</body>
</html>
