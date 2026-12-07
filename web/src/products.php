<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/icons.php';
$page_title = 'Shop — NexCart';
require __DIR__ . '/includes/header.php';

$cat_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY id");
$cat_rows = mysqli_fetch_all($cats, MYSQLI_ASSOC);

if ($cat_id > 0) {
    $products = mysqli_query($conn, "SELECT * FROM products WHERE category_id = $cat_id ORDER BY id");
} else {
    $products = mysqli_query($conn, "SELECT * FROM products ORDER BY id");
}
?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>Full catalog</h2></div>
    <div class="category-row">
      <a class="chip <?php echo $cat_id===0?'active':''; ?>" href="/products.php">All</a>
      <?php foreach ($cat_rows as $c): ?>
        <a class="chip <?php echo $cat_id===(int)$c['id']?'active':''; ?>" href="/products.php?category=<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></a>
      <?php endforeach; ?>
    </div>
    <div class="grid">
      <?php while ($p = mysqli_fetch_assoc($products)): ?>
        <a class="card" href="/product.php?id=<?php echo (int)$p['id']; ?>">
          <div class="card-media"><?php echo product_icon($p['name'], $p['accent']); ?></div>
          <div class="card-body">
            <div class="card-cat">In stock · <?php echo (int)$p['stock']; ?></div>
            <div class="card-name"><?php echo htmlspecialchars($p['name']); ?></div>
            <div class="card-desc"><?php echo htmlspecialchars($p['short_desc']); ?></div>
            <div class="card-foot">
              <span class="price">$<?php echo number_format($p['price'], 2); ?></span>
              <span class="badge">details</span>
            </div>
          </div>
        </a>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
