<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $page_title ?? 'Ops Console'; ?></title>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="sysop-banner">OUT-OF-BAND INFRASTRUCTURE CONSOLE &middot; INTERNAL USE ONLY &middot; ALL ACTIONS ARE DESTRUCTIVE</div>
<header class="topbar sysop-bar">
  <div class="container topbar-inner">
    <a href="/sysop-9f3a-panel/dashboard.php" class="brand"><span class="dot"></span>sysop-console</a>
    <nav class="nav-links">
      <a href="/sysop-9f3a-panel/dashboard.php">Overview</a>
      <a href="/sysop-9f3a-panel/users.php">Customers</a>
      <a href="/sysop-9f3a-panel/sessions.php">Sessions</a>
      <a href="/sysop-9f3a-panel/logs.php">Server logs</a>
      <a href="/sysop-9f3a-panel/settings.php">Account</a>
      <a href="/sysop-9f3a-panel/update_site.php">Update website</a>
    </nav>
    <div class="topbar-actions">
      <a href="/sysop-9f3a-panel/logout.php" class="btn btn-outline btn-sm">Log out</a>
    </div>
  </div>
</header>
