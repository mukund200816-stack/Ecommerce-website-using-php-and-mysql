<?php
$brands = $pdo->query('SELECT * FROM brands ORDER BY title')->fetchAll();
$cats = $pdo->query('SELECT * FROM categories ORDER BY title')->fetchAll();
?>
<ul class="navbar-nav side-list mb-3">
  <li class="side-head"><h4>Delivery Brands</h4></li>
  <?php foreach ($brands as $b): ?><li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>products.php?brand=<?= $b['brand_id'] ?>"><?= e($b['title']) ?></a></li><?php endforeach; ?>
  <li class="side-head"><h4>Categories</h4></li>
  <?php foreach ($cats as $c): ?><li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>products.php?category=<?= $c['category_id'] ?>"><?= e($c['title']) ?></a></li><?php endforeach; ?>
</ul>
