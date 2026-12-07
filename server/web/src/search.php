<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/icons.php';
$page_title = 'Search — NexCart';
require __DIR__ . '/includes/header.php';

$q = $_GET['q'] ?? '';
$results = [];
if ($q !== '') {
    $safe_like = mysqli_real_escape_string($conn, $q);
    $res = mysqli_query($conn, "SELECT * FROM products WHERE name LIKE '%$safe_like%' OR short_desc LIKE '%$safe_like%'");
    $results = mysqli_fetch_all($res, MYSQLI_ASSOC);
}
?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2>Search the catalog</h2></div>
    <form method="get" style="margin-bottom:28px; max-width:480px; display:flex; gap:10px;">
      <input class="mono" style="flex:1; background:var(--surface); border:1px solid var(--border); color:var(--text); padding:11px 14px; border-radius:3px;"
             type="text" name="q" value="<?php echo $q; /* A03: reflected, not escaped on purpose */ ?>" placeholder="laptop, router, GPU...">
      <button class="btn btn-primary" type="submit">Search</button>
    </form>

    <?php if ($q !== ''): ?>
      <!-- A03: $q is echoed back without htmlspecialchars() - a classic reflected XSS -->
      <p style="color:var(--muted)">Showing results for "<?php echo $q; ?>" — <?php echo count($results); ?> found.</p>
    <?php endif; ?>

    <div class="grid">
      <?php foreach ($results as $p): ?>
        <a class="card" href="/product.php?id=<?php echo (int)$p['id']; ?>">
          <div class="card-media"><?php echo product_icon($p['name'], $p['accent']); ?></div>
          <div class="card-body">
            <div class="card-name"><?php echo htmlspecialchars($p['name']); ?></div>
            <div class="card-desc"><?php echo htmlspecialchars($p['short_desc']); ?></div>
            <div class="card-foot"><span class="price">$<?php echo number_format($p['price'],2); ?></span></div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
