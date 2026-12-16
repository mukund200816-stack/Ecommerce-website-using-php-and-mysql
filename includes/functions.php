<?php
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function is_logged_in(){ return isset($_SESSION['user_id']); }
function cart_items(){
    global $pdo; $cart = $_SESSION['cart'] ?? [];
    if (!$cart) return [];
    $ids = array_map('intval', array_keys($cart));
    $st = $pdo->prepare('SELECT * FROM products WHERE product_id IN ('.implode(',', array_fill(0,count($ids),'?')).')');
    $st->execute($ids); $rows = $st->fetchAll();
    foreach ($rows as &$r) { $r['qty'] = (int)$cart[$r['product_id']]; $r['line'] = $r['qty'] * $r['price']; }
    return $rows;
}
function cart_total(){ return array_sum(array_column(cart_items(), 'line')); }
function cart_count(){ return array_sum($_SESSION['cart'] ?? []); }
function product_img($file){ return BASE_URL.'assets/images/products/'.e($file); }
function product_card($p){
    $ph = BASE_URL.'assets/images/placeholder.svg';
    return '<div class="col-md-4 mb-3"><div class="card h-100"><img src="'.product_img($p['image']).'" class="card-img-top p-img" alt="'.e($p['title']).'" onerror="this.src=\''.$ph.'\'">
    <div class="card-body"><h5 class="card-title">'.e($p['title']).'</h5><p class="card-text">'.e($p['description']).'</p>
    <p class="card-text">Price: '.(int)$p['price'].' /-</p>
    <a href="?add_to_cart='.(int)$p['product_id'].'" class="btn btn-info">Add to cart</a>
    <a href="'.BASE_URL.'product_details.php?id='.(int)$p['product_id'].'" class="btn btn-secondary">View more</a></div></div></div>';
}
