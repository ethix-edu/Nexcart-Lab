<?php
require __DIR__ . '/includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    if ($user && $password === $user['password_plaintext']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        header('Location: /account.php');
        exit;
    }
    $error = 'Incorrect email or password.';
}

$page_title = 'Log in — NexCart';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="form-card">
    <h2 style="margin-top:0;">Log in</h2>
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="post">
      <div class="field"><label>Email</label><input type="email" name="email" required></div>
      <div class="field"><label>Password</label><input type="password" name="password" required></div>
      <button class="btn btn-primary btn-block" type="submit">Log in</button>
    </form>
    <p class="form-note">No account? <a href="/register.php" style="color:var(--accent)">Register</a> ·
       try <span class="mono">priya.nair@example.com</span> / <span class="mono">Sunshine88</span></p>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
