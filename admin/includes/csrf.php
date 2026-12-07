<?php

// 管理者専用セッションを読み込む
require_once __DIR__ . '/session.php';


// CSRFトークンの生成
function generate_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {

        $_SESSION['csrf_token'] =
            bin2hex(random_bytes(32));

    }

    return $_SESSION['csrf_token'];
}


// CSRFトークンの検証
function verify_csrf_token($token): bool
{
    if (
        !is_string($token) ||
        $token === '' ||
        empty($_SESSION['csrf_token'])
    ) {
        return false;
    }

    return hash_equals(
        $_SESSION['csrf_token'],
        $token
    );
}