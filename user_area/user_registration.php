<?php require_once __DIR__.'/../config/connect.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? ''); $em = trim($_POST['email'] ?? '');
    $pw = $_POST['password'] ?? ''; $cp = $_POST['confirm_password'] ?? '';
    $addr = trim($_POST['address'] ?? ''); $mob = trim($_POST['mobile'] ?? '');
    if ($u === '' || strlen($u) > 60) $errors[] = 'Enter a valid username.';
    if (!filter_var($em, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
    if (strlen($pw) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($pw !== $cp) $errors[] = 'Passwords do not match.';
    $st = $pdo->prepare('SELECT 1 FROM users WHERE username=? OR email=?'); $st->execute([$u, $em]);
    if ($st->fetch()) $errors[] = 'Username or email already exists.';
    $imgName = null;
    if (!$errors && !empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg','jpeg','png','gif','webp']) || $_FILES['image']['size'] > 2*1024*1024) $errors[] = 'Image must be jpg/png/gif/webp under 2MB.';
        else { $imgName = bin2hex(random_bytes(8)).'.'.$ext; move_uploaded_file($_FILES['image']['tmp_name'], __DIR__.'/../assets/images/users/'.$imgName); }
    }
    if (!$errors) {
        $pdo->prepare('INSERT INTO users (username,email,password,image,address,mobile) VALUES (?,?,?,?,?,?)')
            ->execute([$u, $em, password_hash($pw, PASSWORD_DEFAULT), $imgName, $addr, $mob]);
        header('Location: user_login.php?registered=1'); exit;
    }
}
$pageTitle = 'Register'; require __DIR__.'/../includes/header.php'; ?>
<div class="container my-4" style="max-width:600px"><h2 class="text-center">New User Registration</h2>
<?php foreach ($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" enctype="multipart/form-data">
  <div class="form-group"><label>Username</label><input class="form-control" name="username" required value="<?= e($_POST['username'] ?? '') ?>"></div>
  <div class="form-group"><label>Email</label><input type="email" class="form-control" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
  <div class="form-group"><label>User Image</label><input type="file" class="form-control-file" name="image"></div>
  <div class="form-group"><label>Password</label><input type="password" class="form-control" name="password" required></div>
  <div class="form-group"><label>Confirm Password</label><input type="password" class="form-control" name="confirm_password" required></div>
  <div class="form-group"><label>Address</label><input class="form-control" name="address" value="<?= e($_POST['address'] ?? '') ?>"></div>
  <div class="form-group"><label>Mobile</label><input class="form-control" name="mobile" value="<?= e($_POST['mobile'] ?? '') ?>"></div>
  <button class="btn btn-info">Register</button>
  <p class="small font-weight-bold mt-3">Already have an account? <a href="user_login.php" class="text-danger">Login</a></p>
</form></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
