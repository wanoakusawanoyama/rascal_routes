<?php

// タイムゾーンの設定
date_default_timezone_set('Asia/Tokyo');

// データベース接続情報の読み込み
require_once __DIR__ . '/db_config.php';

// DSN（データベース接続先）
$dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";

try {
    // PDOによるデータベース接続
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);

    // MySQLのタイムゾーン設定
    $pdo->exec("SET time_zone = '+09:00'");

} catch (PDOException $e) {
    // 接続エラー時の処理
    error_log($e->getMessage());
    http_response_code(500);
    exit('データベース接続に失敗しました。');
}