<?php
require __DIR__ . '/includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (isset($_POST['remove'])) {
    unset($_SESSION['cart'][(int)$_POST['remove']]);
}

$page_title = 'Your cart — NexCart';
require __DIR__ . '/includes/header.php';

$items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
    while ($row = mysqli_fetch_assoc($res)) {
        $qty = $_SESSION['cart'][$row['id']];
        $line = $qty * $row['price'];
        $total += $line;
        $items[] = ['p' => $row, 'qty' => $qty, 'line' => $line];
    }
}
?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>Your cart</h2></div>
    <?php if (!$items): ?>
      <p style="color:var(--muted)">Your cart is empty. <a href="/products.php" style="color:var(--accent)">Browse the catalog →</a></p>
    <?php else: ?>
      <table class="table-simple">
        <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><?php echo htmlspecialchars($it['p']['name']); ?></td>
            <td><?php echo (int)$it['qty']; ?></td>
            <td class="price">$<?php echo number_format($it['line'], 2); ?></td>
            <td><form method="post"><button class="btn btn-outline btn-sm" name="remove" value="<?php echo (int)$it['p']['id']; ?>">Remove</button></form></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <div style="display:flex; justify-content:flex-end; align-items:center; gap:18px; margin-top:24px;">
        <div class="price" style="font-size:22px;">Total: $<?php echo number_format($total, 2); ?></div>
        <a href="/checkout.php" class="btn btn-primary">Checkout</a>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
