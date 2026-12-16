<?php
// expects $limit (int|null); shared by index.php and products.php
$where = []; $params = [];
if (!empty($_GET['category'])) { $where[] = 'category_id=?'; $params[] = (int)$_GET['category']; }
if (!empty($_GET['brand']))    { $where[] = 'brand_id=?';    $params[] = (int)$_GET['brand']; }
if (!empty($_GET['search']))   { $where[] = '(title LIKE ? OR keywords LIKE ?)'; $params[] = $params[] = '%'.$_GET['search'].'%'; }
$sql = 'SELECT * FROM products'.($where ? ' WHERE '.implode(' AND ', $where) : '').' ORDER BY product_id'.($limit ? ' LIMIT '.(int)$limit : '');
$st = $pdo->prepare($sql); $st->execute($params); $products = $st->fetchAll();
require __DIR__.'/header.php';
?>
<div class="container-fluid mt-2"><div class="row">
  <div class="col-md-10"><div class="row">
    <?php foreach ($products as $p) echo product_card($p); ?>
    <?php if (!$products): ?><h4 class="text-center text-danger w-100 mt-4">No products found!</h4><?php endif; ?>
  </div></div>
  <div class="col-md-2 p-0"><?php require __DIR__.'/sidebar.php'; ?></div>
</div></div>
<?php require __DIR__.'/footer.php'; ?>
