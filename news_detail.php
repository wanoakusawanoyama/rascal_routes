<?php

// データベース接続
require_once __DIR__ . '/includes/db.php';

// URLからお知らせのIDを取得
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// お知らせの初期値
$news = false;

// 正しいIDの場合のみデータベースから取得
if ($id !== null && $id !== false && $id > 0) {

    $sql = "
        SELECT id, title, content, image_path, image_alt,
                published_at, link_url, link_text
        FROM news
        WHERE id = :id
            AND is_published = 1
            AND published_at <= NOW()
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $news = $stmt->fetch();
}

// お知らせが存在しない場合
if ($news === false) {
    http_response_code(404);
}

// 関連リンクとして許可するページ
$allowed_links = [
    'index.php',
    'about.php',
    'service.php',
    'plans.php',
    'news.php',
    'faq.php',
    'contact.php'
];

// 関連リンクを表示するか判定
$has_link = false;

if ($news !== false) {
    $has_link =
        !empty($news['link_url']) &&
        !empty($news['link_text']) &&
        in_array($news['link_url'], $allowed_links, true);
}

// 画像を表示するか判定
$has_image = false;

if ($news !== false && !empty($news['image_path'])) {

    $image_path = $news['image_path'];

    $has_image =
        preg_match('/\Aimages\/(?:[a-zA-Z0-9_-]+\/)*[a-zA-Z0-9_-]+\.(?:jpg|jpeg|png|webp)\z/i', $image_path) === 1 &&
        is_file(__DIR__ . '/' . $image_path);
}
?>


<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ詳細｜RASCAL ROUTES</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/common/contact-cta.css">
    <link rel="stylesheet" href="css/pages/news_detail.css">
</head>

<body>

<?php include 'includes/header.php'; ?>

<main>
    <!-- お知らせ詳細 -->
    <section class="news-detail-section">
        <div class="news-detail-inner">
            <h1>RASCAL ROUTESからのお知らせ</h1>
            <?php if ($news !== false): ?>

                <article class="news-detail-article">

                    <!-- 日付・タイトル -->
                    <div class="news-detail-heading">
                        <time datetime="<?= date('Y-m-d', strtotime($news['published_at'])) ?>">
                            <?= date('Y.m.d', strtotime($news['published_at'])) ?>
                        </time>
                        <h2><?= htmlspecialchars($news['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                    </div>

                    <!-- お知らせ画像 -->
                    <?php if ($has_image): ?>
                        <div class="news-detail-image">
                            <img
                                src="<?= htmlspecialchars($news['image_path'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($news['image_alt'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            >
                        </div>
                    <?php endif; ?>

                    <!-- お知らせ本文 -->
                    <div class="news-detail-body">
                        <p><?= nl2br(htmlspecialchars($news['content'], ENT_QUOTES, 'UTF-8')) ?></p>
                    </div>

                    <!-- 関連ページへのリンク -->
                    <?php if ($has_link): ?>
                        <div class="news-detail-link">
                            <a href="<?= htmlspecialchars($news['link_url'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($news['link_text'], ENT_QUOTES, 'UTF-8') ?>　〉
                            </a>
                        </div>
                    <?php endif; ?>
                </article>
            <?php else: ?>

                <article class="news-detail-article">
                    <div class="news-detail-heading">
                        <h2>お知らせが見つかりませんでした。</h2>
                    </div>

                    <div class="news-detail-body">
                        <p>お探しのお知らせは存在しないか、現在公開されていません。</p>
                    </div>
                </article>
            <?php endif; ?>

            <!-- お知らせ一覧に戻る -->
            <div class="news-detail-back">
                <a href="news.php">〈　お知らせ一覧に戻る</a>
            </div>
        </div>

    </section>


    <!-- 旅行相談室 -->
    <section class="section contact">
        <div class="container">
            <h2>あなたの妄想、聞かせてください。</h2>
            <p class="contact-text">まだ行き先が決まってなくても大丈夫。<br>
                あなたの「こんな旅ができたらいいのに」を聞かせてください。
            </p>
            <div class="contact-action">
                <a href="contact.php" class="contact-button">妄想を相談する！ →</a>
                <img src="images/common/mascot.webp" alt="旅するタケノコ" class="contact-mascot">
            </div>
        </div>
    </section>




</main>

<?php include 'includes/footer.php'; ?>

<!-- 共通JavaScript -->
<script src="js/top.js"></script>
<script src="js/common.js"></script>

</body>
</html>