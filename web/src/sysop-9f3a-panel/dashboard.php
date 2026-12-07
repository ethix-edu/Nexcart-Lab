<?php
require __DIR__ . '/includes/auth.php';
$page_title = 'Ops Console — Overview';
$session_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM hidden_admin_sessions"))[0];
$log_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM hidden_admin_logs"))[0];
$user_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
require __DIR__ . '/includes/head.php';
?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>Overview</h2></div>
    <p class="kv">Authenticated as <strong style="color:var(--text)"><?php echo htmlspecialchars($_SESSION['sysop_user']); ?></strong></p>
    <div class="grid" style="grid-template-columns: repeat(3, 1fr); margin-top:20px;">
      <a class="card" href="/sysop-9f3a-panel/sessions.php"><div class="card-body"><div class="card-cat">Active sessions</div><div style="font-size:30px;" class="mono"><?php echo (int)$session_count; ?></div></div></a>
      <a class="card" href="/sysop-9f3a-panel/logs.php"><div class="card-body"><div class="card-cat">Log entries</div><div style="font-size:30px;" class="mono"><?php echo (int)$log_count; ?></div></div></a>
      <a class="card" href="/sysop-9f3a-panel/users.php"><div class="card-body"><div class="card-cat">Customer records</div><div style="font-size:30px;" class="mono"><?php echo (int)$user_count; ?></div></div></a>
    </div>

    <div class="danger-zone" style="margin-top:36px;">
      <h3>What this console can do</h3>
      <p class="kv" style="color:var(--text); opacity:0.85;">
        This is the real power behind NexCart's infrastructure, kept deliberately
        separate from the public-facing store admin. From here you can read every
        customer record in plain text, see (and wipe) every session and log on
        the box, rotate this very account's credentials, and push a full
        replacement of the live website. None of that is behind a second
        approval step. That's the point of this lab.
      </p>
    </div>
  </div>
</section>
</body>
</html>
