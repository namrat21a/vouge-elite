<?php require __DIR__ . '/includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?> - Travel Agency</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="site-intro" id="siteIntro" aria-hidden="true">
    <div class="site-intro-core">
      <div class="site-intro-mark"><?php require __DIR__ . '/includes/partials/logo-image.php'; ?></div>
      <div class="site-intro-copy">Curated journeys. Timeless experiences.</div>
    </div>
  </div>
  <?php require __DIR__ . '/includes/partials/nav.php'; ?>
  <div class="page-transition" id="pageTransition" aria-hidden="true">
    <div class="page-transition-curtain"></div>
    <div class="page-transition-curtain"></div>
    <div class="page-transition-line"></div>
  </div>
  <div class="toast<?= $flash ? ' show' : '' ?>" id="toast"><?= htmlspecialchars($flash['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
  <?php require __DIR__ . '/includes/pages/home.php'; ?>
  <?php require __DIR__ . '/includes/pages/login.php'; ?>
  <?php require __DIR__ . '/includes/pages/signup.php'; ?>
  <?php require __DIR__ . '/includes/pages/destinations.php'; ?>
  <?php require __DIR__ . '/includes/pages/packages.php'; ?>
  <?php require __DIR__ . '/includes/pages/about.php'; ?>
  <?php require __DIR__ . '/includes/pages/profile.php'; ?>
  <?php require __DIR__ . '/includes/partials/site-chatbot.php'; ?>
  <?php require __DIR__ . '/includes/partials/destination-modal.php'; ?>
  <?php require __DIR__ . '/includes/partials/package-modal.php'; ?>
  <?php require __DIR__ . '/includes/app-data.php'; ?>
  <script src="assets/js/app.js"></script>
</body>
</html>



