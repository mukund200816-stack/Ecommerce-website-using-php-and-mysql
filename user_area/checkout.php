<?php require_once __DIR__.'/../config/connect.php';
header('Location: '.(is_logged_in() ? 'payment.php' : 'user_login.php?redirect=checkout'));
