<?php $pageTitle = $pageTitle ?? 'Hidden Store'; ?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head><body>
<nav class="navbar navbar-expand-lg navbar-dark top-nav">
  <a class="navbar-brand" href="<?= BASE_URL ?>index.php"><i class="fas fa-shopping-cart fa-lg"></i></a>
  <button class="navbar-toggler" data-toggle="collapse" data-target="#nav"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="nav">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>products.php">Products</a></li>
      <?php if (!is_logged_in()): ?><li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>users_area/user_registration.php">Register</a></li><?php endif; ?>
      <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>contact.php">Contact</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>cart.php"><i class="fas fa-shopping-cart"></i><sup><?= cart_count() ?></sup></a></li>
      <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>cart.php">Total Price: <?= cart_total() ?>/-</a></li>
    </ul>
    <form class="form-inline" action="<?= BASE_URL ?>products.php" method="get">
      <input class="form-control mr-2" type="search" name="search" placeholder="Search" value="<?= e($_GET['search'] ?? '') ?>">
      <button class="btn btn-outline-light">search</button>
    </form>
  </div>
</nav>
<nav class="navbar navbar-dark sub-nav"><ul class="navbar-nav flex-row">
  <?php if (is_logged_in()): ?>
    <li class="nav-item mr-3"><a class="nav-link" href="<?= BASE_URL ?>users_area/profile.php">Welcome <?= e($_SESSION['username']) ?></a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>users_area/logout.php">Logout</a></li>
  <?php else: ?>
    <li class="nav-item mr-3"><a class="nav-link" href="#">Welcome Guest</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>users_area/user_login.php">Login</a></li>
  <?php endif; ?>
</ul></nav>
<div class="text-center bg-light py-2"><h3 class="mb-1">Hidden Store</h3><p class="mb-0">Communications is at the heart of e-commerce and community</p></div>
