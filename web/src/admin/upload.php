<?php
require __DIR__ . '/includes/guard.php';
$page_title = 'Media Upload — NexCart Admin';
$message = '';
$uploaded_path = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['media'])) {
    $uploadDir = __DIR__ . '/uploads/';
    $filename = basename($_FILES['media']['name']);

    // A08: Software and Data Integrity Failures (unrestricted upload).
    // There is no allow-list on extension, no MIME re-check on the
    // actual bytes, and the file is written straight into a directory
    // that Apache both serves AND executes PHP from. Whatever gets
    // uploaded here runs, if you know (or guess) the filename.
    if (move_uploaded_file($_FILES['media']['tmp_name'], $uploadDir . $filename)) {
        $message = "Uploaded successfully.";
        $uploaded_path = '/admin/uploads/' . $filename;
    } else {
        $message = "Upload failed.";
    }
}

require __DIR__ . '/includes/adminhead.php';
?>
<section class="section">
  <div class="container" style="max-width:640px;">
    <div class="section-head"><h2>Media upload</h2></div>
    <p style="color:var(--muted); font-size:14px; margin-top:-10px;">Use this to swap a product photo or homepage banner.</p>
    <?php if ($message): ?>
      <div class="alert alert-ok">
        <?php echo htmlspecialchars($message); ?>
        <?php if ($uploaded_path): ?><br>Stored at <a class="mono" style="color:var(--accent)" href="<?php echo htmlspecialchars($uploaded_path); ?>" target="_blank"><?php echo htmlspecialchars($uploaded_path); ?></a><?php endif; ?>
      </div>
    <?php endif; ?>
    <div class="form-card" style="max-width:none;">
      <form method="post" enctype="multipart/form-data">
        <div class="field"><label>File</label><input type="file" name="media" required></div>
        <button class="btn btn-primary" type="submit">Upload</button>
      </form>
    </div>
    <p class="form-note">Recently uploaded files: <a href="/admin/uploads/" style="color:var(--accent)">browse uploads folder</a></p>
  </div>
</section>
</body>
</html>
