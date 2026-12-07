<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
$page_title = $page_title ?? 'NexCart — IT Products & Services';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $page_title; ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container topbar-inner">
    <a href="/" class="brand"><span class="dot"></span>NexCart</a>
    <nav class="nav-links">
      <a href="/">Home</a>
      <a href="/products.php">Shop</a>
      <a href="/products.php?category=5">Managed Services</a>
      <a href="/search.php">Search</a>
    </nav>
    <div class="topbar-actions">
      <a href="/cart.php" class="cart-pill">Cart (<?php echo (int)$cart_count; ?>)</a>
      <?php if (!empty($_SESSION['user_name'])): ?>
        <a href="/account.php">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></a>
        <a href="/logout.php" class="btn btn-outline btn-sm">Log out</a>
      <?php else: ?>
        <a href="/login.php" class="btn btn-outline btn-sm">Log in</a>
      <?php endif; ?>
    </div>
  </div>
</header>
