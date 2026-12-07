<?php
require __DIR__ . '/includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: /login.php?next=checkout');
    exit;
}
if (empty($_SESSION['cart'])) {
    header('Location: /cart.php');
    exit;
}

$ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
$res = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
$total = 0; $lines = [];
while ($row = mysqli_fetch_assoc($res)) {
    $qty = $_SESSION['cart'][$row['id']];
    $total += $qty * $row['price'];
    $lines[] = [$row['id'], $qty];
}

if (isset($_POST['place_order'])) {
    // prepared statements here - not every page in NexCart is broken,
    // which is exactly why finding the ones that are matters.
    $stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id, total, status) VALUES (?, ?, 'Processing')");
    mysqli_stmt_bind_param($stmt, 'id', $_SESSION['user_id'], $total);
    mysqli_stmt_execute($stmt);
    $order_id = mysqli_insert_id($conn);
    $item_stmt = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
    foreach ($lines as [$pid, $qty]) {
        mysqli_stmt_bind_param($item_stmt, 'iii', $order_id, $pid, $qty);
        mysqli_stmt_execute($item_stmt);
    }
    unset($_SESSION['cart']);
    header('Location: /account.php?order_placed=' . $order_id);
    exit;
}

$page_title = 'Checkout — NexCart';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container" style="max-width:640px;">
    <div class="section-head"><h2>Checkout</h2></div>
    <div class="form-card" style="max-width:none;">
      <p style="color:var(--muted); font-size:14px;">Shipping to the address on your account. Card ending in the one on file.</p>
      <div class="price" style="font-size:24px; margin:18px 0;">Total due: $<?php echo number_format($total, 2); ?></div>
      <form method="post">
        <button class="btn btn-primary btn-block" name="place_order" value="1">Place order</button>
      </form>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
