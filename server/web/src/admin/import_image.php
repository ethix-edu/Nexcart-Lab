<?php
require __DIR__ . '/includes/guard.php';
$page_title = 'Import Image From URL — NexCart Admin';
$result = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['image_url'])) {
    $url = $_POST['image_url'];
    // A10: Server-Side Request Forgery. The app fetches whatever URL the
    // admin pastes in, server-side, with no allow-list and no check for
    // loopback / internal / link-local addresses. If something on this
    // box (or this network) only trusts requests that "come from the
    // server itself", this is how you get it to talk to you anyway.
    $context = stream_context_create(['http' => ['timeout' => 4]]);
    $data = @file_get_contents($url, false, $context);
    if ($data === false) {
        $error = 'Could not fetch that URL.';
    } else {
        $result = $data;
    }
}
require __DIR__ . '/includes/adminhead.php';
?>
<section class="section">
  <div class="container" style="max-width:720px;">
    <div class="section-head"><h2>Import image from URL</h2></div>
    <p style="color:var(--muted); font-size:14px; margin-top:-10px;">Paste a URL and NexCart will fetch it
    server-side so you don't need to download-then-upload.</p>
    <div class="form-card" style="max-width:none;">
      <form method="post">
        <div class="field"><label>Image URL</label><input name="image_url" placeholder="https://..." value="<?php echo htmlspecialchars($_POST['image_url'] ?? ''); ?>"></div>
        <button class="btn btn-primary" type="submit">Fetch</button>
      </form>
    </div>
    <?php if ($error): ?><div class="alert alert-error" style="margin-top:18px;"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($result): ?>
      <p class="form-note">Raw response:</p>
      <pre class="mono" style="background:var(--surface); border:1px solid var(--border); padding:16px; border-radius:6px; white-space:pre-wrap; word-break:break-all; font-size:12px;"><?php echo htmlspecialchars($result); ?></pre>
    <?php endif; ?>
  </div>
</section>
</body>
</html>
