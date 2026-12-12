<?php

// 管理画面の共通設定
require_once __DIR__ . '/config.php';

// 管理者専用セッションの開始

if (session_status() === PHP_SESSION_NONE) {

    // セッション名を指定
    session_name('RASCAL_ADMIN_SESSION');

    // セッションのセキュリティ設定
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    // HTTPS接続かどうかを確認
    $is_https = !empty($_SERVER['HTTPS'])
                && $_SERVER['HTTPS'] !== 'off';

    // セッションCookieの設定
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => ADMIN_BASE_PATH,
        'secure' => $is_https,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);

    // セッション開始
    session_start();

}