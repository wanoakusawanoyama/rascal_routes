
<?php
require_once __DIR__ . '/includes/db.php';

// 最新のお知らせ3件を取得
$sql = "
    SELECT id, title, published_at
    FROM news
    WHERE is_published = 1
      AND published_at <= NOW()
    ORDER BY published_at DESC, id DESC
    LIMIT 3
";

$stmt = $pdo->query($sql);
$latest_news = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RASCAL ROUTES｜妄想を、旅にしよう。</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/common/contact-cta.css">
    <link rel="stylesheet" href="css/pages/top.css">
</head>

<body>

    <?php include 'includes/header.php'; ?>


    <main>
        <section class="section main-top">
            <div class="container">
                <div class="main-top-image">
                    <img src="images/top/bamboo.webp" alt="竹林">
                </div>
                <div class="main-top-text">
                    <p class="main-top-brand">RASCAL ROUTES</p>
                    <h1>妄想を、旅にしよう。</h1>
                    <p class="main-top-subtitle">好きなものから、旅をつくる。</p>
                </div>
            </div>
        </section>


        <!-- RASCAL ROUTESについて -->
        <section class="section about">
            <div class="container">
                <h2>妄想から、旅をつくる。</h2>
                <p>「好き」や「こんなことができたら」を、あなただけの旅のカタチに。</p>
                <a href="about.php" class="more-link">RASCAL ROUTESについて詳しく →</a>
            </div>
        </section>


        <!-- サービス紹介 -->
        <section class="section service">
            <div class="container">
                <h2>あなたの「好き」から、旅をデザイン。</h2>
                <p>憧れの人、好きな映画、音楽、歴史や文化。あなたの妄想を、あなただけの旅行プランにします。</p>

                <div class="service-cards">
                    <div class="service-card">
                        <h3>01. 旅行相談サービス</h3>
                        <p>まずは、あなたの妄想を聞かせてください。</p>
                    </div>

                    <div class="service-card">
                        <h3>02. オーダーメイド旅行プラン</h3>
                        <p>あなたの希望を、具体的な旅のかたちに。</p>
                    </div>
                </div>

                <a href="service.php" class="more-link">サービス内容を詳しく見る →</a>
            </div>
        </section>


        <!-- 妄想旅行プラン -->
        <section class="section plans">
            <div class="container">
                <div class="plans-main-image">
                    <img src="images/plans/agrigento.jpg" alt="夕暮れのアグリジェント神殿群">
                    <div class="plans-main-text1">
                        <h2>LUCKY TOSHI LUCIANO とめぐるシチリア浪漫旅行</h2>
                        <p>　　ーファンの壮大な妄想が、地中海で現実となる。</p>
                    </div>
                    <div class="plans-main-text2">
                        <p>黄金色に染まる世界遺産アグリジェント</p>
                        <p>その壮大な舞台に KING OF IDOL 降臨</p>
                    </div>
                </div>

                <div class="plans-sub-images">
                    <div class="plans-sub-image">
                        <img src="images/plans/Teatro Antico di Taormina.jpg" alt="タオルミーナのギリシャ劇場">
                        <div class="plans-sub-text">
                            <h3>タオルミーナのギリシャ劇場</h3>
                            <p>古代劇場で夢のスペシャルライブ！</p>
                        </div>
                    </div>

                    <div class="plans-sub-image">
                        <img src="images/plans/vitelli.jpg" alt="ゴッドファーザーのロケ地">
                        <div class="plans-sub-text">
                            <h3>映画『ゴッドファーザー』の世界へ</h3>
                            <p>LUCKYと巡るシチリアの名ロケ地</p>
                        </div>
                    </div>
                </div>

                <div class="plans-food">
                    <h3>お食事は庶民派グルメからシチリアコース料理まで盛りだくさん！</h3>
                    <div class="plans-food-images">
                        <div class="plans-food-image">
                            <img src="images/plans/Granita.jpg" alt="グラニータとブリオッシュ">
                        </div>
                        <div class="plans-food-image">
                            <img src="images/plans/arancino.jpg" alt="アランチーニ">
                        </div>
                        <div class="plans-food-image">
                            <img src="images/plans/cannolo1.jpg" alt="カンノーロ">
                        </div>
                    </div>
                </div>

                <div class="plans-last-images">
                    <div class="plans-last-image">
                        <img src="images/plans/Isola Bella.jpg" alt="イゾラベッラの風景">
                        <div class="plans-last-text">
                            <h3>イゾラベッラで夢のツーショット散策</h3>
                            <p>　　　憧れの人と過ごす、特別なひととき</p>
                        </div>
                    </div>
                    <div class="plans-last-image">
                        <img src="images/plans/Massimo_naka.jpg" alt="パレルモのマッシモ劇場">
                        <div class="plans-last-text">
                            <h3>旅のフィナーレはマッシモ劇場で</h3>
                            <p>壮麗な劇場で、華麗なLUCKYが魅せるスペシャルライブ</p>
                        </div>
                    </div>
                </div>


                <div class="plans-more">
                    <a href="plans.php" class="more-link">妄想ツアーの全貌を見る →</a>
                    <p>8泊10日・全行程・ツアー概要はこちら</p>
                </div>

                <!-- 今後の妄想旅行企画 -->
                <section class="comingsoon">

                    <div class="comingsoon-heading">
                        <p class="comingsoon-en">NEXT IMAGINARY JOURNEYS</p>
                        <h2>次なる妄想、ただいま熟成中。</h2>
                        <p>
                            まだ旅にはなっていないけれど、<br>
                            頭の中では、もう出発しています。
                        </p>
                    </div>

                    <div class="comingsoon-slider">
                        <div class="comingsoon-track">

                            <!-- ① 大分県の温泉 -->
                            <div class="comingsoon-slide">
                                <img src="images/plans/comingsoon-beppu.webp" alt="湯けむりの温泉街">
                                <div class="comingsoon-text">
                                    <h3>♨ 大分県の温泉を<br>片っ端から巡るツアー ♨</h3>
                                    <p>お気に入りの温泉を見つけよう。</p>
                                    <span>COMING SOON</span>
                                </div>
                            </div>

                            <!-- ② チェーザレ・ボルジア -->
                            <div class="comingsoon-slide">
                                <img src="images/plans/comingsoon-borgia.webp" alt="サンタンジェロ城と謎めいた小瓶">
                                <div class="comingsoon-text">
                                    <h3>ボルジア家の毒とは？！<br>
                                        チェーザレ・ボルジアの人生を追うツアー
                                    </h3>
                                    <p>野望と陰謀、華麗なるルネサンスの闇へ。</p>
                                    <span>COMING SOON</span>
                                </div>
                            </div>

                            <!-- ③ モンゴル -->
                            <div class="comingsoon-slide">
                                <img src="images/plans/comingsoon-mongolia.webp" alt="モンゴルの大草原と満天の星空">
                                <div class="comingsoon-text">
                                    <h3>何もしないという壮大な計画。<br>
                                        モンゴルで満天の星を眺める旅
                                    </h3>
                                    <p>観光予定、ほぼゼロ。空を見上げるための旅。</p>
                                    <span>COMING SOON</span>
                                </div>
                            </div>

                            <!-- ④ アガサ・クリスティー -->
                            <div class="comingsoon-slide">
                                <img src="images/plans/comingsoon-christie.webp" alt="クラシカルな豪華列車の車内">
                                <div class="comingsoon-text">
                                    <h3>名探偵になったつもりで旅をする！<br>
                                        アガサ・クリスティーの世界を巡る旅
                                    </h3>
                                    <p>事件は起きるのか？！謎よ深まれ！</p>
                                    <span>COMING SOON</span>
                                </div>
                            </div>

                            <!-- ⑤ マクベス -->
                            <div class="comingsoon-slide">
                                <img src="images/plans/comingsoon-macbeth.webp" alt="霧に包まれたスコットランドの古城">
                                <div class="comingsoon-text">
                                    <h3>魔女の予言に導かれて？<br>
                                        マクベスの世界を巡るスコットランドの旅
                                    </h3>
                                    <p>王冠と野望と運命。物語の舞台へ。</p>
                                    <span>COMING SOON</span>
                                </div>
                            </div>

                        </div>

                        <!-- 左右の操作ボタン -->
                        <button type="button" class="comingsoon-prev" aria-label="前の企画">❮</button>
                        <button type="button" class="comingsoon-next" aria-label="次の企画">❯</button>

                    </div>

                    <!-- ドット・停止ボタン -->
                    <div class="comingsoon-controls">
                        <div class="comingsoon-dots"></div>
                        <button type="button" class="comingsoon-pause" aria-label="自動スライドを停止">Ⅱ</button>
                    </div>
                </section>
            </div>
        </section>


        <!-- お知らせ -->
        <section class="section news">
            <div class="container">
                <h2>お知らせ</h2>
                <div class="news-list">
                    <?php if (!empty($latest_news)): ?>
                        <?php foreach ($latest_news as $news): ?>
                            <a href="news_detail.php?id=<?= (int)$news['id'] ?>" class="news-item">
                                <div class="news-content">
                                    <span class="news-date">
                                        <?= date('Y.m.d', strtotime($news['published_at'])) ?>
                                    </span>
                                    <p><?= htmlspecialchars($news['title'], ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                                <span class="news-arrow">〉</span>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>現在、お知らせはありません。</p>
                    <?php endif; ?>
                </div>
                <a href="news.php" class="more-link">お知らせ一覧へ →</a>
            </div>
        </section>

        <!-- よくある質問 -->
        <section class="section faq">
            <div class="container">
                <h2>よくある質問</h2>

                <div class="faq-list">
                    <details class="faq-item">
                        <summary>
                            <span class="faq-question">
                                <span class="faq-q">Q</span>
                                まだ行き先が決まっていなくても相談できますか？
                            </span>
                            <span class="faq-icon"></span>
                        </summary>
                        <p class="faq-answer">
                            もちろん大丈夫。好きなことや憧れから一緒に考えます。
                        </p>
                    </details>

                    <details class="faq-item">
                        <summary>
                            <span class="faq-question">
                                <span class="faq-q">Q</span>
                                旅行の予約や手配もお願いできますか？
                                </span>
                            <span class="faq-icon"></span>
                        </summary>
                        <p class="faq-answer">
                            旅行プランの企画・提案が中心です。予約はお客様ご自身で行います。
                        </p>
                    </details>

                    <details class="faq-item">
                        <summary>
                            <span class="faq-question">
                                <span class="faq-q">Q</span>
                                どのくらいの予算から相談できますか？
                            </span>
                            <span class="faq-icon"></span>
                        </summary>
                        <p class="faq-answer">
                            旅の内容によって異なるため、ご希望を聞いて提案します。
                        </p>
                    </details>
                </div>

                 <a href="faq.php" class="more-link">よくある質問をもっと見る →</a>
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

    <!-- JavaScript -->
    <script src="js/common.js"></script>
    <script src="js/top.js"></script>

</body>
</html>
