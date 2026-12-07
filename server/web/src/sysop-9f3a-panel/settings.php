<?php
require __DIR__ . '/includes/auth.php';
$page_title = 'Ops Console — Account';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_user = trim($_POST['new_username'] ?? '');
    $new_pass = $_POST['new_password'] ?? '';
    if ($new_user && $new_pass) {
        $stmt = mysqli_prepare($conn, "UPDATE hidden_admin_accounts SET username = ?, password_sha1 = SHA1(?) WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'ssi', $new_user, $new_pass, $_SESSION['sysop_id']);
        mysqli_stmt_execute($stmt);
        sysop_log($conn, $_SESSION['sysop_user'], "Rotated console credentials (new username: $new_user)");
        session_destroy();
        header('Location: /sysop-9f3a-panel/login.php?rotated=1');
        exit;
    }
    $message = 'Both fields are required.';
}
require __DIR__ . '/includes/head.php';
?>
<section class="section">
  <div class="container" style="max-width:480px;">
    <div class="section-head"><h2>Account settings</h2></div>
    <?php if ($message): ?><div class="alert alert-error"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
    <div class="form-card" style="max-width:none;">
      <p class="kv" style="color:var(--text); opacity:0.85; margin-top:0;">Current username: <strong><?php echo htmlspecialchars($_SESSION['sysop_user']); ?></strong></p>
      <form method="post">
        <div class="field"><label>New username</label><input name="new_username" required></div>
        <div class="field"><label>New password</label><input name="new_password" type="password" required></div>
        <button class="btn btn-danger btn-block" type="submit">Rotate credentials &amp; log out</button>
      </form>
    </div>
  </div>
</section>
</body>
</html>
