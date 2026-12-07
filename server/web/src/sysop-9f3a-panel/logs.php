<?php
require __DIR__ . '/includes/auth.php';
$page_title = 'Ops Console — Server Logs';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['clear_logs'])) {
        mysqli_query($conn, "DELETE FROM hidden_admin_logs");
        // logged AFTER the clear, so this one entry is the only trace left —
        // that gap is exactly the A09 lesson: nothing stopped a single
        // authenticated actor from destroying the whole audit trail.
        sysop_log($conn, $_SESSION['sysop_user'], 'Cleared all server logs');
    }
    if (isset($_POST['toggle_logging'])) {
        $new_val = $_POST['toggle_logging'] === '1' ? '1' : '0';
        mysqli_query($conn, "UPDATE app_settings SET value = '$new_val' WHERE setting_key = 'logging_enabled'");
    }
    header('Location: /sysop-9f3a-panel/logs.php');
    exit;
}

$logging_on = logging_enabled($conn);
$logs = mysqli_query($conn, "SELECT * FROM hidden_admin_logs ORDER BY ts DESC");
require __DIR__ . '/includes/head.php';
?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>Server logs</h2></div>
    <p class="kv">Logging is currently:
      <strong style="color:<?php echo $logging_on ? 'var(--accent)' : 'var(--danger)'; ?>"><?php echo $logging_on ? 'ENABLED' : 'DISABLED'; ?></strong>
    </p>
    <table class="table-simple" style="margin-bottom:28px;">
      <thead><tr><th>Time</th><th>Actor</th><th>Action</th></tr></thead>
      <tbody>
      <?php while ($l = mysqli_fetch_assoc($logs)): ?>
        <tr><td class="mono"><?php echo htmlspecialchars($l['ts']); ?></td><td><?php echo htmlspecialchars($l['actor']); ?></td><td><?php echo htmlspecialchars($l['action']); ?></td></tr>
      <?php endwhile; ?>
      </tbody>
    </table>

    <div class="danger-zone">
      <h3>Danger zone</h3>
      <p class="kv" style="color:var(--text); opacity:0.85;">A system with real log integrity would make these
      write-once, ship them off-box in real time, and never let the thing being audited turn off its own audit.
      NexCart does none of that.</p>
      <div style="display:flex; gap:12px;">
        <form method="post" onsubmit="return confirm('Permanently delete every log entry?');">
          <button class="btn btn-danger" name="clear_logs" value="1">Clear all logs</button>
        </form>
        <form method="post">
          <input type="hidden" name="toggle_logging" value="<?php echo $logging_on ? '0' : '1'; ?>">
          <button class="btn btn-outline" type="submit"><?php echo $logging_on ? 'Disable logging' : 'Re-enable logging'; ?></button>
        </form>
      </div>
    </div>
  </div>
</section>
</body>
</html>
