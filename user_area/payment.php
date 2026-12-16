<?php require_once __DIR__.'/../config/connect.php';
if (!is_logged_in()) { header('Location: user_login.php?redirect=checkout'); exit; }
$items = cart_items();
if (!$items) { header('Location: '.BASE_URL.'cart.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paid = isset($_POST['pay_now']);
    $pdo->beginTransaction();
    $pdo->prepare('INSERT INTO user_orders (user_id,amount_due,invoice_number,total_products,order_date,complete_status,payment_status) VALUES (?,?,?,?,NOW(),?,?)')
        ->execute([$_SESSION['user_id'], cart_total(), mt_rand(1000000000, 1999999999), count($items), $paid ? 'Complete' : 'Incomplete', $paid ? 'Paid' : 'Unpaid']);
    $oid = $pdo->lastInsertId();
    $ins = $pdo->prepare('INSERT INTO orders_pending (order_id,product_id,quantity) VALUES (?,?,?)');
    foreach ($items as $i) $ins->execute([$oid, $i['product_id'], $i['qty']]);
    $pdo->commit(); unset($_SESSION['cart']);
    header('Location: profile.php?'.($paid ? 'my_orders' : 'pending_orders')); exit;
}
$pageTitle = 'Payment'; require __DIR__.'/../includes/header.php'; ?>
<div class="container text-center my-5"><h2>Confirm your order</h2>
<p class="lead">Items: <?= count($items) ?> &nbsp;|&nbsp; Amount due: <strong><?= cart_total() ?>/-</strong></p>
<form method="post">
  <button name="pay_now" class="btn btn-info">Pay now (demo)</button>
  <button name="pay_offline" class="btn btn-secondary">Pay offline</button>
</form></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
