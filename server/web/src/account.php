<?php
require __DIR__ . '/includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) { header('Location: /login.php'); exit; }

$uid = (int)$_SESSION['user_id'];
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $uid ORDER BY id DESC");

$page_title = 'My account — NexCart';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <?php if (isset($_GET['order_placed'])): ?>
      <div class="alert alert-ok">Order #<?php echo (int)$_GET['order_placed']; ?> placed — thanks!</div>
    <?php endif; ?>
    <div class="section-head"><h2>My orders</h2></div>
    <table class="table-simple">
      <thead><tr><th>Order #</th><th>Total</th><th>Status</th><th>Placed</th><th></th></tr></thead>
      <tbody>
      <?php while ($o = mysqli_fetch_assoc($orders)): ?>
        <tr>
          <td class="mono">#<?php echo (int)$o['id']; ?></td>
          <td class="price">$<?php echo number_format($o['total'], 2); ?></td>
          <td><span class="badge"><?php echo htmlspecialchars($o['status']); ?></span></td>
          <td><?php echo htmlspecialchars($o['placed_at']); ?></td>
          <td><a class="btn btn-outline btn-sm" href="/order.php?id=<?php echo (int)$o['id']; ?>">View</a></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
