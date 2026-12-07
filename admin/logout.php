<?php

// 管理者認証・アクセス制限
require_once __DIR__ . '/includes/auth.php';

// CSRF対策
require_once __DIR__ . '/includes/csrf.php';


// POST送信以外は拒否
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Allow: POST');
    http_response_code(405);
    exit('不正なリクエストです。');

}


// CSRFトークンの検証
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

    http_response_code(403);
    exit('不正なリクエストです。');

}


// セッション変数を初期化
$_SESSION = [];


// セッションCookieを削除
if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite']
    ]);

}


// セッションを破棄
session_destroy();


// ログイン画面へ移動
header('Location: login.php', true, 303);
exit;