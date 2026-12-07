<?php
require __DIR__ . '/includes/auth.php';
$page_title = 'Ops Console — Update Website';
$message = '';
$done = false;

function rrmdir($dir) {
    if (!is_dir($dir)) return;
    foreach (scandir($dir) as $item) {
        if ($item === '.' || $item === '..') continue;
        $path = $dir . '/' . $item;
        is_dir($path) ? rrmdir($path) : unlink($path);
    }
    rmdir($dir);
}
function rcopy($src, $dst) {
    if (!is_dir($dst)) mkdir($dst, 0755, true);
    foreach (scandir($src) as $item) {
        if ($item === '.' || $item === '..') continue;
        $s = $src . '/' . $item; $d = $dst . '/' . $item;
        is_dir($s) ? rcopy($s, $d) : copy($s, $d);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['site_zip'])) {
    $tmpZip = $_FILES['site_zip']['tmp_name'];
    $stage = sys_get_temp_dir() . '/nexcart_new_site_' . uniqid();
    mkdir($stage, 0755, true);

    $zip = new ZipArchive();
    if ($zip->open($tmpZip) === true) {
        $zip->extractTo($stage);
        $zip->close();

        // if the zip contains one top-level folder, step into it so
        // index.html lands at webroot, not webroot/that-folder/index.html
        $entries = array_values(array_diff(scandir($stage), ['.', '..']));
        if (count($entries) === 1 && is_dir($stage . '/' . $entries[0])) {
            $stage = $stage . '/' . $entries[0];
        }

        sysop_log($conn, $_SESSION['sysop_user'], 'REPLACED THE LIVE WEBSITE via Update Website');

        // wipe the current site, install the new one
        rrmdir('/var/www/html');
        mkdir('/var/www/html', 0755, true);
        rcopy($stage, '/var/www/html');

        $done = true;
        $message = 'Website replaced. The site currently being served is now whatever was in that archive — nothing from the original storefront is reachable any more, including this console.';
    } else {
        $message = 'Could not open that file as a .zip archive.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $page_title; ?></title>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
<?php if ($done): /* webroot (incl. style.css) was just wiped - don't depend on it */ ?>
<style>
  body{margin:0;background:#0b0f14;color:#e9edf3;font-family:'IBM Plex Sans',sans-serif;}
  .container{max-width:640px;margin:0 auto;padding:80px 24px;}
  .alert-ok{padding:14px 16px;border:1px solid rgba(53,214,192,.4);background:rgba(53,214,192,.08);color:#35d6c0;border-radius:4px;margin-bottom:20px;}
  .btn{display:inline-flex;padding:11px 20px;border-radius:3px;font-weight:600;background:#35d6c0;color:#06231f;text-decoration:none;}
  h2{font-family:'IBM Plex Mono',monospace;}
</style>
<?php endif; ?>
</head>
<body>
<?php if (!$done): ?>
<div class="sysop-banner">OUT-OF-BAND INFRASTRUCTURE CONSOLE &middot; INTERNAL USE ONLY</div>
<header class="topbar sysop-bar">
  <div class="container topbar-inner">
    <a href="/sysop-9f3a-panel/dashboard.php" class="brand"><span class="dot"></span>sysop-console</a>
    <nav class="nav-links">
      <a href="/sysop-9f3a-panel/dashboard.php">Overview</a>
      <a href="/sysop-9f3a-panel/users.php">Customers</a>
      <a href="/sysop-9f3a-panel/sessions.php">Sessions</a>
      <a href="/sysop-9f3a-panel/logs.php">Server logs</a>
      <a href="/sysop-9f3a-panel/settings.php">Account</a>
      <a href="/sysop-9f3a-panel/update_site.php">Update website</a>
    </nav>
    <div class="topbar-actions"><a href="/sysop-9f3a-panel/logout.php" class="btn btn-outline btn-sm">Log out</a></div>
  </div>
</header>
<?php endif; ?>

<section class="section">
  <div class="container" style="max-width:640px;">
    <div class="section-head"><h2>Update website</h2></div>
    <?php if ($message): ?>
      <div class="alert <?php echo $done ? 'alert-ok' : 'alert-error'; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($done): ?>
      <a class="btn btn-primary" href="/">Go look at the site →</a>
    <?php else: ?>
      <p class="kv">Upload a <span class="mono">.zip</span> containing a full set of site files
      (at minimum an <span class="mono">index.html</span>). This deletes <strong style="color:var(--text)">everything</strong>
      currently under the webroot — the storefront, the store admin panel, and this console — and replaces
      it with the contents of the archive. There is no confirmation step and no rollback.</p>
      <div class="form-card" style="max-width:none;">
        <form method="post" enctype="multipart/form-data">
          <div class="field"><label>New site (.zip)</label><input type="file" name="site_zip" accept=".zip" required></div>
          <button class="btn btn-danger btn-block" type="submit">Replace the live website</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</section>
</body>
</html>
