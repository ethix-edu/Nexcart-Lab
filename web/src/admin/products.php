<?php
require __DIR__ . '/includes/guard.php';
require __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $stmt = mysqli_prepare($conn, "INSERT INTO products (category_id, name, price, short_desc, long_desc, specs, stock) VALUES (1, ?, ?, ?, ?, ?, ?)");
    $name = $_POST['name']; $price = (float)$_POST['price']; $short = $_POST['short_desc'];
    $long = $_POST['long_desc']; $specs = $_POST['specs']; $stock = (int)$_POST['stock'];
    mysqli_stmt_bind_param($stmt, 'sdssi', $name, $price, $short, $long, $specs, $stock);
    mysqli_stmt_execute($stmt);
    header('Location: /admin/products.php');
    exit;
}

$page_title = 'Products — NexCart Admin';
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
require __DIR__ . '/includes/adminhead.php';
?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>Products</h2></div>
    <table class="table-simple" style="margin-bottom:36px;">
      <thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Stock</th></tr></thead>
      <tbody>
      <?php while ($p = mysqli_fetch_assoc($products)): ?>
        <tr><td class="mono">#<?php echo (int)$p['id']; ?></td><td><?php echo htmlspecialchars($p['name']); ?></td>
        <td class="price">$<?php echo number_format($p['price'],2); ?></td><td><?php echo (int)$p['stock']; ?></td></tr>
      <?php endwhile; ?>
      </tbody>
    </table>

    <div class="form-card" style="max-width:none;">
      <h3 style="margin-top:0;">Add a product</h3>
      <form method="post">
        <div class="field"><label>Name</label><input name="name" required></div>
        <div class="field"><label>Price (USD)</label><input name="price" type="number" step="0.01" required></div>
        <div class="field"><label>Short description</label><input name="short_desc"></div>
        <div class="field"><label>Long description</label><textarea name="long_desc" rows="3"></textarea></div>
        <div class="field"><label>Specs (pipe-separated)</label><input name="specs" placeholder="16GB RAM | 512GB SSD"></div>
        <div class="field"><label>Stock</label><input name="stock" type="number" value="10"></div>
        <button class="btn btn-primary" name="add_product" value="1">Add product</button>
      </form>
    </div>
  </div>
</section>
</body>
</html>
