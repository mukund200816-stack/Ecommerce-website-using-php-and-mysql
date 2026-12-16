<?php require_once __DIR__.'/config/connect.php';
$st = $pdo->prepare('SELECT p.*, c.title AS cat, b.title AS brand FROM products p LEFT JOIN categories c USING(category_id) LEFT JOIN brands b USING(brand_id) WHERE product_id=?');
$st->execute([(int)($_GET['id'] ?? 0)]); $p = $st->fetch();
if (!$p) { header('Location: '.BASE_URL.'products.php'); exit; }
$pageTitle = $p['title']; require __DIR__.'/includes/header.php'; ?>
<div class="container mt-4"><div class="row">
  <div class="col-md-5"><img class="img-fluid" src="<?= product_img($p['image']) ?>" onerror="this.src='<?= BASE_URL ?>assets/images/placeholder.svg'" alt=""></div>
  <div class="col-md-7"><h2><?= e($p['title']) ?></h2><p><?= e($p['description']) ?></p>
    <p><strong>Category:</strong> <?= e($p['cat']) ?> &nbsp; <strong>Delivery brand:</strong> <?= e($p['brand']) ?></p>
    <h4>Price: <?= (int)$p['price'] ?> /-</h4>
    <a href="?id=<?= $p['product_id'] ?>&add_to_cart=<?= $p['product_id'] ?>" class="btn btn-info">Add to cart</a>
    <a href="<?= BASE_URL ?>index.php" class="btn btn-secondary">Go home</a></div>
</div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
