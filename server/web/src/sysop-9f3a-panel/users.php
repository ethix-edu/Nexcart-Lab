<?php
require __DIR__ . '/includes/auth.php';
$page_title = 'Ops Console — Customers';
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id");
sysop_log($conn, $_SESSION['sysop_user'], 'Viewed full customer table (plaintext)');
require __DIR__ . '/includes/head.php';
?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>Customers — raw table</h2></div>
    <p class="kv">Everything NexCart stores on a customer, unmasked. In a real system this view
    should not exist, or at minimum should never show <code>password_plaintext</code> or a full card number. — A02</p>
    <div style="overflow-x:auto;">
    <table class="table-simple">
      <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Password</th><th>Phone</th><th>Address</th><th>Card</th></tr></thead>
      <tbody>
      <?php while ($u = mysqli_fetch_assoc($users)): ?>
        <tr>
          <td class="mono">#<?php echo (int)$u['id']; ?></td>
          <td><?php echo htmlspecialchars($u['full_name']); ?></td>
          <td><?php echo htmlspecialchars($u['email']); ?></td>
          <td class="mono" style="color:var(--danger)"><?php echo htmlspecialchars($u['password_plaintext']); ?></td>
          <td><?php echo htmlspecialchars($u['phone']); ?></td>
          <td><?php echo htmlspecialchars($u['shipping_address']); ?></td>
          <td class="mono">•••• <?php echo htmlspecialchars($u['card_last_four']); ?></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
    </div>
  </div>
</section>
</body>
</html>
