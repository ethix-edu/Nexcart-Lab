<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $page_title ?? 'NexCart Admin'; ?></title>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container topbar-inner">
    <a href="/admin/dashboard.php" class="brand"><span class="dot"></span>NexCart Admin</a>
    <nav class="nav-links">
      <a href="/admin/dashboard.php">Dashboard</a>
      <a href="/admin/products.php">Products</a>
      <a href="/admin/upload.php">Media Upload</a>
    </nav>
    <div class="topbar-actions">
      <span class="mono" style="color:var(--muted); font-size:13px;">@<?php echo htmlspecialchars($_SESSION['admin_user'] ?? ''); ?></span>
      <a href="/admin/logout.php" class="btn btn-outline btn-sm">Log out</a>
    </div>
  </div>
</header>
