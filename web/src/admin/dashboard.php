<?php
require __DIR__ . '/includes/guard.php';
require __DIR__ . '/../includes/db.php';
$page_title = 'Dashboard — NexCart Admin';
$order_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
$user_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
$product_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products"))[0];
require __DIR__ . '/includes/adminhead.php';
?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>Store overview</h2></div>
    <div class="grid" style="grid-template-columns: repeat(3, 1fr);">
      <div class="card"><div class="card-body"><div class="card-cat">Orders</div><div style="font-size:30px; font-family:var(--mono);" class="mono"><?php echo (int)$order_count; ?></div></div></div>
      <div class="card"><div class="card-body"><div class="card-cat">Customers</div><div style="font-size:30px;" class="mono"><?php echo (int)$user_count; ?></div></div></div>
      <div class="card"><div class="card-body"><div class="card-cat">Products</div><div style="font-size:30px;" class="mono"><?php echo (int)$product_count; ?></div></div></div>
    </div>
    <p class="form-note" style="margin-top:28px;">Need to swap a product photo or banner? Head to <a href="/admin/upload.php" style="color:var(--accent)">Media Upload</a>.</p>
  </div>
</section>
</body>
</html>
