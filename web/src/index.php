<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/icons.php';
$page_title = 'NexCart — IT Products & Managed Services';
require __DIR__ . '/includes/header.php';

$featured = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 8");
?>
<section class="hero">
  <div class="container hero-grid">
    <div>
      <h1>Hardware and managed IT,<br>stocked for people who ship.</h1>
      <p class="lede">Workstations, components, networking gear, and the support
      retainers to keep them running — all from one checkout, no procurement portal required.</p>
      <div style="display:flex; gap:12px;">
        <a href="/products.php" class="btn btn-primary">Browse catalog</a>
        <a href="/products.php?category=5" class="btn btn-outline">Managed services</a>
      </div>
      <div class="hero-stats">
        <div><div class="num">1,200+</div><div class="lbl">SKUs in stock</div></div>
        <div><div class="num">24/7</div><div class="lbl">support retainer SLA</div></div>
        <div><div class="num">6</div><div class="lbl">warehouses</div></div>
      </div>
    </div>
    <div class="terminal">
      <div class="terminal-bar"><span></span><span></span><span></span></div>
      <pre>$ nexcart status --fleet

<span class="ok">✓</span> order-service        <span class="ok">healthy</span>
<span class="ok">✓</span> inventory-sync        <span class="ok">healthy</span>
<span class="ok">✓</span> payments-gateway      <span class="ok">healthy</span>
<span class="k">></span> shipping ETA (Colombo)  2–4 business days
<span class="k">></span> next restock           Thu 04:00 UTC</pre>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <h2>Featured this week</h2>
      <a href="/products.php">View full catalog →</a>
    </div>
    <div class="grid">
      <?php while ($p = mysqli_fetch_assoc($featured)): ?>
        <a class="card" href="/product.php?id=<?php echo (int)$p['id']; ?>">
          <div class="card-media"><?php echo product_icon($p['name'], $p['accent']); ?></div>
          <div class="card-body">
            <div class="card-cat">In stock · <?php echo (int)$p['stock']; ?></div>
            <div class="card-name"><?php echo htmlspecialchars($p['name']); ?></div>
            <div class="card-desc"><?php echo htmlspecialchars($p['short_desc']); ?></div>
            <div class="card-foot">
              <span class="price">$<?php echo number_format($p['price'], 2); ?></span>
              <span class="badge">add to cart</span>
            </div>
          </div>
        </a>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
