<?php

// データベース接続
require_once __DIR__ . '/includes/db.php';

// 1ページあたりの表示件数
$per_page = 6;

// 公開対象のお知らせの総件数を取得
$count_sql = "
    SELECT COUNT(*)
    FROM news
    WHERE is_published = 1
      AND published_at <= NOW()
";

$total_count = (int)$pdo->query($count_sql)->fetchColumn();

// 総ページ数を計算
$total_pages = max(1, (int)ceil($total_count / $per_page));

// 現在のページ番号を取得
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

// 不正なページ番号への対策
if ($page === null || $page === false || $page < 1) {
    $page = 1;
}

if ($page > $total_pages) {
    $page = $total_pages;
}

// データの取得開始位置を計算
$offset = ($page - 1) * $per_page;

// 公開対象のお知らせを取得
$sql = "
    SELECT id, title, published_at
    FROM news
    WHERE is_published = 1
      AND published_at <= NOW()
    ORDER BY published_at DESC, id DESC
    LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$news_list = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ｜RASCAL ROUTES</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/common/contact-cta.css">
    <link rel="stylesheet" href="css/pages/news.css">
</head>

<body>

<?php include 'includes/header.php'; ?>

<main>
    <!-- お知らせ一覧 -->
    <section class="news-section">
        <div class="news-inner">
            <h1>RASCAL ROUTESからのお知らせ</h1>

            <?php if (empty($news_list)): ?>
                <p>現在、お知らせはありません。</p>
            <?php endif; ?>

            <ul class="news-list">

                <?php foreach ($news_list as $news): ?>

                    <li>
                        <a href="news_detail.php?id=<?= (int)$news['id'] ?>">
                            <div class="news-content">
                                <time datetime="<?= date('Y-m-d', strtotime($news['published_at'])) ?>">
                                    <?= date('Y.m.d', strtotime($news['published_at'])) ?>
                                </time>
                                <p><?= htmlspecialchars($news['title'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                            <span class="news-arrow" aria-hidden="true">〉</span>
                        </a>
                    </li>

                <?php endforeach; ?>

            </ul>

            <!-- ページネーション -->
            <?php if ($total_pages > 1): ?>

                <nav class="news-pagination" aria-label="お知らせのページ切り替え">

                    <!-- 前のページ -->
                    <?php if ($page > 1): ?>

                       <a href="news.php?page=<?= $page - 1 ?>"
                        aria-label="前のページ">〈</a>

                    <?php else: ?>

                        <span class="pagination-disabled">〈</span>

                    <?php endif; ?>


                    <!-- ページ番号 -->
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>

                        <?php if ($i === $page): ?>

                            <a href="news.php?page=<?= $i ?>"
                            class="current"
                            aria-current="page"><?= $i ?></a>

                        <?php else: ?>

                            <a href="news.php?page=<?= $i ?>"><?= $i ?></a>

                        <?php endif; ?>

                    <?php endfor; ?>


                    <!-- 次のページ -->
                    <?php if ($page < $total_pages): ?>

                        <a href="news.php?page=<?= $page + 1 ?>"
                        aria-label="次のページ">〉</a>

                    <?php else: ?>

                        <span class="pagination-disabled">〉</span>

                    <?php endif; ?>

                </nav>

            <?php endif; ?>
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