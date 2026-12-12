<?php

// 管理者認証・アクセス制限
require_once __DIR__ . '/includes/auth.php';

// CSRF対策
require_once __DIR__ . '/includes/csrf.php';

// CSRFトークンを生成
$csrf_token = generate_csrf_token();

// データベース接続
require_once __DIR__ . '/../includes/db.php';


// 公開中のお知らせ件数
$published_count = $pdo->query("
    SELECT COUNT(*)
    FROM news
    WHERE is_published = 1
    AND published_at <= NOW()
")->fetchColumn();


// 予約公開のお知らせ件数
$scheduled_count = $pdo->query("
    SELECT COUNT(*)
    FROM news
    WHERE is_published = 1
    AND published_at > NOW()
")->fetchColumn();


// 非公開のお知らせ件数
$unpublished_count = $pdo->query("
    SELECT COUNT(*)
    FROM news
    WHERE is_published = 0
    OR published_at IS NULL
")->fetchColumn();


// 未読のご相談・お問い合わせ件数
$unread_count = $pdo->query("
    SELECT COUNT(*)
    FROM contacts
    WHERE is_read = 0
")->fetchColumn();

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理画面 | RASCAL ROUTES</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/pages/dashboard.css">
</head>

<body class="admin-dashboard">

    <?php include __DIR__ . '/includes/header.php'; ?>

    <main class="admin-main">

        <!-- 管理画面タイトル -->
        <section class="admin-dashboard-heading">
            <h1>管理者メニュー</h1>
            <p>今日も楽しい旅をつくりましょう！</p>
        </section>

        <!-- 管理メニュー -->
       <div class="admin-menu">

            <!-- お知らせ管理 -->
            <section class="admin-menu-card admin-news-card">
                <h2>お知らせ管理</h2>
                <p>お知らせの新規登録・編集・削除</p>
                    <div class="admin-news-count">
                        <div class="admin-count-item">
                            <p><strong><?= (int)$published_count ?></strong> 件</p>
                                <span>公開中</span>
                        </div>
                        <div class="admin-count-item">
                            <p><strong><?= (int)$scheduled_count ?></strong> 件</p>
                            <span>予約公開</span>
                        </div>
                        <div class="admin-count-item">
                            <p><strong><?= (int)$unpublished_count ?></strong> 件</p>
                            <span>非公開</span>
                        </div>

                    </div>
                    <a href="news/news.php" class="admin-menu-button">
                       お知らせ一覧へ →
                    </a>

            </section>

            <!-- 旅行相談室管理 -->
            <section class="admin-menu-card admin-contacts-card">
                <h2>旅行相談室管理</h2>
                <p>旅行相談室から届いたご相談･お問い合わせを確認</p>
                <div class="admin-contacts-count">
                    <span>未読のご相談･お問い合わせ</span>
                    <p><strong><?= (int)$unread_count ?></strong> 件</p>
                </div>
                <a href="contacts/contacts.php" class="admin-menu-button">
                    ご相談･お問い合わせ一覧へ →
                </a>
            </section>
        </div>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

</body>

</html>