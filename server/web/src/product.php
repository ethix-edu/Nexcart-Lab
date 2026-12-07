<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/icons.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$p = mysqli_fetch_assoc($res);

if (isset($_POST['add_to_cart']) && $p) {
    $_SESSION['cart'][$p['id']] = ($_SESSION['cart'][$p['id']] ?? 0) + 1;
    header('Location: /cart.php');
    exit;
}

$page_title = $p ? htmlspecialchars($p['name']) . ' — NexCart' : 'Not found — NexCart';
require __DIR__ . '/includes/header.php';

if (!$p) {
    echo '<div class="container section"><div class="alert alert-error">Product not found.</div></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
$specs = array_map('trim', explode('|', $p['specs']));
?>
<section class="section">
  <div class="container pd-grid">
    <div class="pd-media"><?php echo product_icon($p['name'], $p['accent']); ?></div>
    <div>
      <div class="card-cat">In stock · <?php echo (int)$p['stock']; ?> units</div>
      <h1 style="font-size:28px; margin:8px 0 10px;"><?php echo htmlspecialchars($p['name']); ?></h1>
      <p style="color:var(--muted)"><?php echo htmlspecialchars($p['long_desc']); ?></p>
      <div class="price" style="font-size:26px; margin:18px 0;">$<?php echo number_format($p['price'], 2); ?></div>
      <form method="post">
        <button class="btn btn-primary" type="submit" name="add_to_cart" value="1">Add to cart</button>
      </form>
      <table class="specs-table">
        <?php foreach ($specs as $s): if (!$s) continue; ?>
          <tr><td colspan="2"><?php echo htmlspecialchars($s); ?></td></tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
