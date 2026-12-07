<?php
require __DIR__ . '/includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) { header('Location: /login.php'); exit; }

// A01: Broken Access Control (IDOR) — we check that *a* user is logged
// in, but never check that THIS order belongs to THEM. Any authenticated
// shopper can read any other shopper's order just by changing ?id=.
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$res = mysqli_query($conn, "SELECT o.*, u.full_name, u.email, u.shipping_address, u.card_last_four
                             FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = $id");
$order = mysqli_fetch_assoc($res);

$page_title = 'Order detail — NexCart';
require __DIR__ . '/includes/header.php';

if (!$order) {
    echo '<div class="container section"><div class="alert alert-error">Order not found.</div></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
$items = mysqli_query($conn, "SELECT p.name, oi.quantity, p.price FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = $id");
?>
<section class="section">
  <div class="container" style="max-width:720px;">
    <div class="section-head"><h2>Order #<?php echo (int)$order['id']; ?></h2></div>
    <table class="specs-table" style="margin-bottom:24px;">
      <tr><td>Customer</td><td><?php echo htmlspecialchars($order['full_name']); ?></td></tr>
      <tr><td>Email</td><td><?php echo htmlspecialchars($order['email']); ?></td></tr>
      <tr><td>Ship to</td><td><?php echo htmlspecialchars($order['shipping_address']); ?></td></tr>
      <tr><td>Card on file</td><td>•••• <?php echo htmlspecialchars($order['card_last_four']); ?></td></tr>
      <tr><td>Status</td><td><?php echo htmlspecialchars($order['status']); ?></td></tr>
    </table>
    <table class="table-simple">
      <thead><tr><th>Item</th><th>Qty</th><th>Price</th></tr></thead>
      <tbody>
      <?php while ($i = mysqli_fetch_assoc($items)): ?>
        <tr><td><?php echo htmlspecialchars($i['name']); ?></td><td><?php echo (int)$i['quantity']; ?></td><td class="price">$<?php echo number_format($i['price'],2); ?></td></tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
