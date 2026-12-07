<?php
require __DIR__ . '/includes/auth.php';
$page_title = 'Ops Console — Sessions';
$my_row = $_SESSION['sysop_session_row_id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['terminate_id'])) {
        $tid = (int)$_POST['terminate_id'];
        mysqli_query($conn, "DELETE FROM hidden_admin_sessions WHERE id = $tid");
        sysop_log($conn, $_SESSION['sysop_user'], "Terminated session #$tid");
    }
    if (isset($_POST['wipe_all_sessions'])) {
        mysqli_query($conn, "DELETE FROM hidden_admin_sessions");
        sysop_log($conn, $_SESSION['sysop_user'], "Wiped ALL session records (including their own)");
    }
    header('Location: /sysop-9f3a-panel/sessions.php');
    exit;
}

$sessions = mysqli_query($conn, "SELECT * FROM hidden_admin_sessions ORDER BY last_seen DESC");
require __DIR__ . '/includes/head.php';
?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>Active sessions</h2></div>
    <p class="kv">Every device currently (or recently) signed in to this console.</p>
    <table class="table-simple" style="margin-bottom:28px;">
      <thead><tr><th>Device</th><th>IP</th><th>User agent</th><th>Logged in</th><th>Last seen</th><th></th></tr></thead>
      <tbody>
      <?php while ($s = mysqli_fetch_assoc($sessions)): $is_me = ((int)$s['id'] === (int)$my_row); ?>
        <tr class="session-row <?php echo $is_me ? 'current' : ''; ?>">
          <td><?php echo htmlspecialchars($s['device_label']); ?> <?php if ($is_me): ?><span class="badge" style="border-color:var(--accent); color:var(--accent);">this session</span><?php endif; ?></td>
          <td class="mono"><?php echo htmlspecialchars($s['ip_address']); ?></td>
          <td class="mono" style="font-size:12px; color:var(--muted);"><?php echo htmlspecialchars($s['user_agent']); ?></td>
          <td><?php echo htmlspecialchars($s['login_time']); ?></td>
          <td><?php echo htmlspecialchars($s['last_seen']); ?></td>
          <td><form method="post"><button class="btn btn-outline btn-sm" name="terminate_id" value="<?php echo (int)$s['id']; ?>">Terminate</button></form></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>

    <div class="danger-zone">
      <h3>Danger zone</h3>
      <p class="kv" style="color:var(--text); opacity:0.85;">This deletes every session record, including the one you're
      using right now, with no second factor and no "are you sure this won't lock out the real team" check.</p>
      <form method="post" onsubmit="return confirm('Wipe every session record, including your own?');">
        <button class="btn btn-danger" name="wipe_all_sessions" value="1">Wipe all session records</button>
      </form>
    </div>
  </div>
</section>
</body>
</html>
