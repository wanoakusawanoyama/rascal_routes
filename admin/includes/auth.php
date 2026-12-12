<?php

// 管理者専用セッション
require_once __DIR__ . '/session.php';


// 未ログインの場合はログイン画面へ
if (empty($_SESSION['admin_id'])) {

    header('Location: ' . ADMIN_BASE_PATH . 'login.php');
    exit;

}


// 管理画面のキャッシュを防止
header('Cache-Control: no-store');