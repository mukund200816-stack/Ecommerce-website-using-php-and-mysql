<?php
// ---- Edit these for your machine (XAMPP/WAMP defaults shown) ----
const DB_HOST = 'localhost';
const DB_NAME = 'ecommerce_store';
const DB_USER = 'root';
const DB_PASS = '';
define('BASE_URL', '/HiddenStore/');   // folder name inside htdocs

session_start();
try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) { die('Database connection failed: '.htmlspecialchars($e->getMessage())); }

require_once __DIR__.'/../includes/functions.php';

// Add to cart (?add_to_cart=ID) then redirect back to the same page
if (isset($_GET['add_to_cart'])) {
    $id = (int)$_GET['add_to_cart'];
    $st = $pdo->prepare('SELECT 1 FROM products WHERE product_id=?'); $st->execute([$id]);
    if ($st->fetch()) $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    $q = $_GET; unset($q['add_to_cart']);
    header('Location: '.strtok($_SERVER['REQUEST_URI'], '?').($q ? '?'.http_build_query($q) : '')); exit;
}
