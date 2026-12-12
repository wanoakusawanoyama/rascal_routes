<?php

// 管理者認証・アクセス制限
require_once __DIR__ . '/../includes/auth.php';

// CSRF対策
require_once __DIR__ . '/../includes/csrf.php';

// CSRFトークンを生成
$csrf_token = generate_csrf_token();

// 管理画面の階層に応じたパス
$admin_path = '../';

// データベース接続
require_once __DIR__ . '/../../includes/db.php';

// すべてのお知らせを取得
$sql = "
    SELECT
        id,
        title,
        published_at,
        is_published,
        CASE
            WHEN is_published = 0 OR published_at IS NULL
                THEN 'unpublished'
            WHEN is_published = 1 AND published_at > NOW()
                THEN 'scheduled'
            WHEN is_published = 1 AND published_at <= NOW()
                THEN 'published'
            ELSE 'unpublished'
        END AS status
    FROM news
    ORDER BY published_at DESC, id DESC
";

$stmt = $pdo->query($sql);
$news_list = $stmt->fetchAll();

// 公開ステータスの表示文言
$status_labels = [
    'published'   => '公開中',
    'scheduled'   => '予約公開',
    'unpublished' => '非公開'
];

?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ管理 | RASCAL ROUTES</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/pages/news.css">
</head>

<body class="admin-news-page">

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main class="admin-main">

        <section class="admin-news-section">

            <!-- 管理画面トップへ戻る -->
            <div class="admin-back">
                <a href="../index.php">← 管理画面トップへ戻る</a>
            </div>

            <!-- ページタイトル -->
            <h1>お知らせ管理</h1>

            <!-- 新規登録ボタン -->
            <div class="admin-news-create">
                <a href="news_create.php">
                    ＋ 新しいお知らせを登録する
                </a>
            </div>

            <!-- お知らせ一覧 -->
            <?php if (empty($news_list)): ?>
                <p class="admin-news-empty">
                    登録されているお知らせはありません。
                </p>
            <?php else: ?>
            <div class="admin-news-table-wrap">

                <table class="admin-news-table">

                    <thead>
                        <tr>
                            <th scope="col">公開日時</th>
                            <th scope="col">タイトル</th>
                            <th scope="col">状態</th>
                            <th scope="col">操作</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($news_list as $news): ?>
                            <tr>

                                <!-- 公開日時 -->
                                <td class="admin-news-date">
                                    <?php if (!empty($news['published_at'])): ?>
                                        <time datetime="<?= date(
                                            'Y-m-d\TH:i:s',
                                                strtotime($news['published_at'])
                                            ) ?>">
                                            <?= date(
                                                'Y.m.d',
                                                strtotime($news['published_at'])
                                            ) ?>
                                            <br>
                                            <?= date(
                                                'H:i',
                                                strtotime($news['published_at'])
                                            ) ?>
                                        </time>
                                    <?php else: ?>
                                        ―
                                    <?php endif; ?>
                                </td>

                                <!-- タイトル -->
                                <td class="admin-news-title">
                                    <?= htmlspecialchars(
                                        $news['title'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>

                                <!-- 公開ステータス -->
                                <td class="admin-news-state">
                                    <span class="admin-news-status status-<?= htmlspecialchars(
                                        $news['status'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>">
                                        <?= $status_labels[$news['status']] ?>
                                    </span>
                                </td>

                                <!-- 操作ボタン -->
                                <td class="admin-news-operation">
                                    <div class="admin-news-actions">
                                        <a href="news_edit.php?id=<?= (int)$news['id'] ?>"
                                           class="admin-news-edit-button">
                                           編集
                                        </a>
                                        <form
                                            class="admin-news-delete-form"
                                            action="news_delete.php"
                                            method="post"
                                            onsubmit="return confirm('このお知らせを削除しますか？\n削除すると元に戻すことはできません。');">

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int)$news['id'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="admin-news-delete-button">
                                                削除
                                            </button>

                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        
        <?php endif; ?>
        </section>
    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>

</html>