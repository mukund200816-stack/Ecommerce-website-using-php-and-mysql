<?php require_once __DIR__.'/../config/connect.php';
if (!is_logged_in()) { header('Location: user_login.php'); exit; }
$uid = $_SESSION['user_id']; $msg = '';
$st = $pdo->prepare('SELECT * FROM users WHERE user_id=?'); $st->execute([$uid]); $user = $st->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_account'])) {
        $em = trim($_POST['email'] ?? '');
        if (filter_var($em, FILTER_VALIDATE_EMAIL)) {
            $pdo->prepare('UPDATE users SET email=?, address=?, mobile=? WHERE user_id=?')->execute([$em, trim($_POST['address']), trim($_POST['mobile']), $uid]);
            $msg = 'Account updated.';
            $st->execute([$uid]); $user = $st->fetch();
        } else $msg = 'Invalid email.';
    }
    if (isset($_POST['delete_account'])) {
        $pdo->prepare('DELETE FROM users WHERE user_id=?')->execute([$uid]);
        $_SESSION = []; session_destroy(); header('Location: '.BASE_URL.'index.php'); exit;
    }
}
$view = isset($_GET['my_orders']) ? 'my_orders' : (isset($_GET['edit_account']) ? 'edit' : (isset($_GET['delete_account']) ? 'delete' : 'pending'));
$pageTitle = 'User Profile'; require __DIR__.'/../includes/header.php';
$avatar = $user['image'] ? BASE_URL.'assets/images/users/'.e($user['image']) : BASE_URL.'assets/images/placeholder.svg';
?>
<div class="container-fluid"><div class="row">
  <div class="col-md-2 p-0">
    <ul class="navbar-nav side-list text-center">
      <li class="side-head"><h4>Your Profile</h4></li>
      <li class="bg-white p-1"><img src="<?= $avatar ?>" class="img-fluid" alt="profile"></li>
      <li class="nav-item"><a class="nav-link" href="profile.php">Pending orders</a></li>
      <li class="nav-item"><a class="nav-link" href="profile.php?edit_account">Edit Account</a></li>
      <li class="nav-item"><a class="nav-link" href="profile.php?my_orders">My Orders</a></li>
      <li class="nav-item"><a class="nav-link" href="profile.php?delete_account">Delete Account</a></li>
      <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
    </ul>
  </div>
  <div class="col-md-10 py-4">
  <?php if ($msg): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?>

  <?php if ($view === 'pending' || $view === 'my_orders'):
      $sql = 'SELECT * FROM user_orders WHERE user_id=?'.($view === 'pending' ? " AND complete_status='Incomplete'" : '').' ORDER BY order_id DESC';
      $o = $pdo->prepare($sql); $o->execute([$uid]); $orders = $o->fetchAll(); ?>
    <?php if (!$orders): ?>
      <div class="text-center mt-5"><h3 class="text-info">You have zero <?= $view === 'pending' ? 'pending ' : '' ?>orders</h3>
      <a href="<?= BASE_URL ?>products.php" class="text-dark">Explore our products</a></div>
    <?php else: ?>
      <h3 class="text-center text-success mb-4"><?= $view === 'pending' ? 'Pending orders' : 'All my orders' ?></h3>
      <table class="table table-bordered text-center"><thead class="bg-info text-white"><tr>
        <th>Sl no</th><th>Order number</th><th>Amount Due</th><th>Total products</th><th>Invoice number</th><th>Date</th><th>Complete/Incomplete</th><th>Status</th></tr></thead><tbody>
      <?php foreach ($orders as $n => $r): ?><tr>
        <td><?= $n+1 ?></td><td><?= $r['order_id'] ?></td><td><?= $r['amount_due'] ?></td><td><?= $r['total_products'] ?></td>
        <td><?= $r['invoice_number'] ?></td><td><?= e($r['order_date']) ?></td><td><?= e($r['complete_status']) ?></td><td><?= e($r['payment_status']) ?></td></tr>
      <?php endforeach; ?></tbody></table>
    <?php endif; ?>

  <?php elseif ($view === 'edit'): ?>
    <h3 class="text-center">Edit Account</h3>
    <form method="post" style="max-width:500px" class="mx-auto">
      <div class="form-group"><label>Username</label><input class="form-control" value="<?= e($user['username']) ?>" disabled></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required></div>
      <div class="form-group"><label>Address</label><input name="address" class="form-control" value="<?= e($user['address']) ?>"></div>
      <div class="form-group"><label>Mobile</label><input name="mobile" class="form-control" value="<?= e($user['mobile']) ?>"></div>
      <button name="update_account" class="btn btn-info">Update</button>
    </form>

  <?php else: ?>
    <div class="text-center mt-5"><h3 class="text-danger mb-4">Delete Account</h3>
    <form method="post" onsubmit="return confirm('Delete your account permanently?')">
      <button name="delete_account" class="btn btn-danger">Yes, delete</button>
      <a href="profile.php" class="btn btn-success">Don't delete</a></form></div>
  <?php endif; ?>
  </div>
</div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
