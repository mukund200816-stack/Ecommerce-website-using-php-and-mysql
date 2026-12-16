<?php require_once __DIR__.'/config/connect.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        foreach (($_POST['qty'] ?? []) as $id => $q) { $q = (int)$q; if ($q > 0) $_SESSION['cart'][(int)$id] = $q; }
    }
    if (isset($_POST['remove_item'])) {
        foreach (($_POST['remove'] ?? []) as $id) unset($_SESSION['cart'][(int)$id]);
    }
    header('Location: cart.php'); exit;
}
$items = cart_items(); $pageTitle = 'Cart'; require __DIR__.'/includes/header.php'; ?>
<div class="container mt-3"><form method="post">
<?php if ($items): ?>
<table class="table table-bordered text-center">
  <thead><tr><th>Product Title</th><th>Product Image</th><th>Quantity</th><th>Total Price</th><th>Remove</th></tr></thead><tbody>
  <?php foreach ($items as $i): ?><tr>
    <td><?= e($i['title']) ?></td>
    <td><img src="<?= product_img($i['image']) ?>" width="60" onerror="this.src='<?= BASE_URL ?>assets/images/placeholder.svg'"></td>
    <td><input type="number" min="1" name="qty[<?= $i['product_id'] ?>]" value="<?= $i['qty'] ?>" class="form-control w-50 mx-auto"></td>
    <td><?= $i['line'] ?></td>
    <td><input type="checkbox" name="remove[]" value="<?= $i['product_id'] ?>"></td>
  </tr><?php endforeach; ?></tbody></table>
<div class="d-flex align-items-center flex-wrap">
  <h4 class="mr-3 mb-0">Subtotal: <span class="text-info"><?= cart_total() ?>/-</span></h4>
  <button name="update_cart" class="btn btn-info mr-2">Update Cart</button>
  <button name="remove_item" class="btn btn-outline-danger mr-2">Remove Item</button>
  <a href="<?= BASE_URL ?>index.php" class="btn btn-info mr-2">Continue Shopping</a>
  <a href="<?= BASE_URL ?>users_area/checkout.php" class="btn btn-secondary">Checkout</a>
</div>
<?php else: ?><h3 class="text-center text-danger my-5">Your cart is empty</h3>
<div class="text-center"><a href="<?= BASE_URL ?>index.php" class="btn btn-info">Continue Shopping</a></div><?php endif; ?>
</form></div>
<?php require __DIR__.'/includes/footer.php'; ?>
