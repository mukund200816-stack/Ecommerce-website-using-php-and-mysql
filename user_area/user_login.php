<?php require_once __DIR__.'/../config/connect.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $pdo->prepare('SELECT * FROM users WHERE username=?'); $st->execute([trim($_POST['username'] ?? '')]);
    $u = $st->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['user_id']; $_SESSION['username'] = $u['username'];
        header('Location: '.((($_GET['redirect'] ?? '') === 'checkout' && cart_count()) ? 'payment.php' : 'profile.php')); exit;
    }
    $error = 'Invalid username or password.';
}
$pageTitle = 'User Login'; require __DIR__.'/../includes/header.php'; ?>
<div class="container my-4" style="max-width:600px"><h2 class="text-center">User Login</h2>
<?php if (isset($_GET['registered'])): ?><div class="alert alert-success">Registration successful. Please login.</div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post">
  <div class="form-group"><label>Username</label><input class="form-control" name="username" placeholder="Enter your username" required></div>
  <div class="form-group"><label>Password</label><input type="password" class="form-control" name="password" placeholder="Enter your password" required></div>
  <a href="#">Forgot password</a><br><br>
  <button class="btn btn-info">Login</button>
  <p class="small font-weight-bold mt-3">Don't have an account? <a href="user_registration.php" class="text-danger">Register</a></p>
</form></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
