<?php

// 管理者認証・アクセス制限
require_once __DIR__ . '/../includes/auth.php';

// CSRF対策
require_once __DIR__ . '/../includes/csrf.php';

// データベース接続
require_once __DIR__ . '/../../includes/db.php';

// POST送信以外は一覧画面へ戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: news.php');
    exit;
}

// CSRFトークンの検証
if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('不正なリクエストです。');
}

// IDの取得・検証
$id = filter_input(
    INPUT_POST,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if (!$id) {
    http_response_code(400);
    exit('不正なIDです。');
}

try {

    $pdo->beginTransaction();

    // 削除対象のお知らせを取得
    $stmt = $pdo->prepare("
        SELECT image_path
        FROM news
        WHERE id = :id
        FOR UPDATE
    ");

    $stmt->execute([':id' => $id]);
    $news = $stmt->fetch();

    // 対象のお知らせが存在しない場合
    if (!$news) {
        $pdo->rollBack();
        header('Location: news.php', true, 303);
        exit;
    }

    // 登録画像のパスを取得
    $image_path = $news['image_path'];

    // データベースから削除
    $stmt = $pdo->prepare("
        DELETE FROM news
        WHERE id = :id
    ");

    $stmt->execute([':id' => $id]);

    $pdo->commit();

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);
    exit('お知らせの削除に失敗しました。');
}

// DB削除成功後、登録画像を削除
if (
    !empty($image_path) &&
    preg_match(
        '#\Aimages/news/[a-f0-9]{32}\.(jpg|png|webp)\z#',
        $image_path
    )
) {

    $image_file = __DIR__ . '/../../' . $image_path;

    if (is_file($image_file)) {

        if (!unlink($image_file)) {
            error_log('画像の削除に失敗しました：' . $image_path);
        }

    }

}

// お知らせ一覧へ戻る
header('Location: news.php', true, 303);
exit;