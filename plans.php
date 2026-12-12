
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>妄想旅行プラン｜RASCAL ROUTES</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/common/contact-cta.css">
    <link rel="stylesheet" href="css/pages/plans.css">
</head>

<body>

<?php include 'includes/header.php'; ?>

<main class="plans-page">
    <!-- ページタイトル・導入文 -->
    <section class="plans-intro">
        <h1>妄想旅行プラン</h1>

        <p class="plans-subtitle">
            「妄想」を、現実の旅に。
        </p>

        <p class="plans-description">
            RASCAL ROUTESが考える、自由でちょっぴり型破りな旅のアイデア。
        </p>
    </section>

    <!-- ツアープラン紹介 -->
    <section class="plans-tour">
        <div class="plans-tour-inner">

            <!-- メイン写真・キャッチコピー -->
            <div class="plans-tour-main">
                <h2>
                    LUCKY TOSHI LUCIANO とめぐる<br>
                    シチリア浪漫旅行8日間
                </h2>
                <img src="images/plans/agrigento.jpg" alt="アグリジェントの神殿群">
                <h3>ファンの壮大な妄想が、地中海で現実となる。</h3>
                <p>ファンクラブ企画ツアーを妄想・作成してみました！</p>
            </div>

            <!-- ツアー概要 -->
            <div class="plans-tour-info">
                <h2>ツアー概要</h2>
                <dl class="plans-tour-details">
                    <div>
                        <dt>旅行日数</dt>
                        <dd>6泊8日</dd>
                    </div>
                    <div>
                        <dt>旅行先</dt>
                        <dd>イタリア・シチリア島</dd>
                    </div>
                    <div>
                        <dt>添乗員</dt>
                        <dd>LUCKY TOSHI LUCIANO</dd>
                    </div>
                </dl>
                <h3>参加人数別・ツアー料金</h3>

                <div class="plans-price-list">
                    <div class="plans-price-card">
                        <p class="plans-price-members">30名限定</p>
                        <p class="plans-price-amount">3,000,000円</p>
                        <p class="plans-price-note">おひとり様</p>
                    </div>
                    <div class="plans-price-card">
                        <p class="plans-price-members">60名限定</p>
                        <p class="plans-price-amount">2,500,000円</p>
                        <p class="plans-price-note">おひとり様</p>
                    </div>
                    <div class="plans-price-card">
                        <p class="plans-price-members">100名限定</p>
                        <p class="plans-price-amount">1,800,000円</p>
                        <p class="plans-price-note">おひとり様</p>
                    </div>
                </div>
           </div>
        </div>
    </section>

    <!-- 8日間の旅の全行程 -->
    <section class="plans-itinerary">
        <div class="plans-itinerary-inner">
            <h2>8日間の旅の全行程</h2>
            <div class="plans-day-list">

                <!-- DAY 1 -->
                <article class="plans-day-card">
                    <div class="plans-day-header">
                        <span class="plans-day-number">DAY 1</span>
                        <span class="plans-day-stay">タオルミーナ泊</span>
                    </div>
                    <h3>日本出発・シチリア到着</h3>
                    <p class="plans-day-description">
                        羽田空港からローマ経由でシチリア島へ。カターニア空港到着後、バスでタオルミーナへ移動します。<br>
                        <span class="plans-emphasis">LUCKYはカターニア空港で旗を振ってお出迎え！</span>
                    </p>
                    <button type="button"
                        class="plans-photo-toggle"
                        aria-expanded="false"
                        aria-controls="plans-photos-day1">
                        写真を見る
                    </button>

                    <div class="plans-day-photos" id="plans-photos-day1" hidden>
                        <img src="images/plans/airpor_tCatania.png"  alt="カターニア空港">
                        <img src="images/plans/taormina-hotel-villa-carlotta2.jpg"  alt="タオルミーナホテル">
                        <img src="images/plans/kaisen.webp"  alt="海鮮">
                    </div>
                </article>

                <!-- DAY 2 -->
                <article class="plans-day-card">
                    <div class="plans-day-header">
                        <span class="plans-day-number">DAY 2</span>
                        <span class="plans-day-stay">タオルミーナ泊</span>
                    </div>
                    <h3>イゾラベッラ散歩＆スペシャルライブ Vol.1</h3>
                    <p class="plans-day-description">
                        午前はイゾラベッラを順番にLUCKYとツーショット散歩。<br>
                        午後はギリシャ劇場でスペシャルライブ！地中海を望む絶景の劇場で、夢のステージを楽しみます。
                    </p>
                    <button type="button"
                        class="plans-photo-toggle"
                        aria-expanded="false"
                        aria-controls="plans-photos-day2">
                        写真を見る
                    </button>
                    <div class="plans-day-photos" id="plans-photos-day2" hidden>
                        <img src="images/plans/Isola Bella.webp" alt="イゾラベッラ">
                        <img src="images/plans/palermo-trattoria-il-delfino6.webp" alt="ボンゴレ">
                        <img src="images/plans/girisya.webp" alt="ギリシャ劇場">
                    </div>
                </article>

                <!-- DAY 3 -->
                <article class="plans-day-card">
                    <div class="plans-day-header">
                        <span class="plans-day-number">DAY 3</span>
                        <span class="plans-day-stay">タオルミーナ泊</span>
                    </div>
                    <h3>映画『ゴッドファーザー』の舞台をめぐる旅</h3>
                    <p class="plans-day-description">
                        マイケルに扮したLUCKYと、気分はケイのファンたちで終日ゴッドファーザーツアー。<br>
                        ロケ地として知られるサヴォカとフォルツァ・ダグロなどを訪問します。
                    </p>
                    <button type="button"
                        class="plans-photo-toggle"
                        aria-expanded="false"
                        aria-controls="plans-photos-day3">
                            写真を見る
                    </button>
                    <div class="plans-day-photos" id="plans-photos-day3" hidden>
                        <img src="images/plans/wargner.jpg" alt="ワーグナー">
                        <img src="images/plans/TAORUMINA.webp" alt="タオルミーナ風景">
                        <img src="images/plans/Palermo.jpg" alt="パレルモの教会">
                    </div>
                </article>

                <!-- DAY 4 -->
                <article class="plans-day-card">
                    <div class="plans-day-header">
                        <span class="plans-day-number">DAY 4</span>
                        <span class="plans-day-stay">アグリジェント泊</span>
                    </div>
                    <h3>アグリジェント神殿群へKING降臨　スペシャルライブ Vol.2</h3>
                    <p class="plans-day-description">
                        バスでアグリジェントへ。到着後、世界遺産の神殿群を観光します。<br>
                        黄金色に染まる神殿群を舞台にスペシャルライブ！
                    </p>
                    <button type="button"
                        class="plans-photo-toggle"
                        aria-expanded="false"
                        aria-controls="plans-photos-day4">
                        写真を見る
                    </button>
                    <div class="plans-day-photos" id="plans-photos-day4" hidden>
                        <img src="images/plans/CONCORDO.webp" alt="コンコルディア神殿">
                        <img src="images/plans/siracusa-paninoteca-da-antonio-e-daniele1.webp" alt="シラクーサB級グルメ">
                        <img src="images/plans/taormina-hotel-victoria.jpg" alt="ホテル">
                    </div>
                </article>

                <!-- DAY 5 -->
                <article class="plans-day-card">
                    <div class="plans-day-header">
                        <span class="plans-day-number">DAY 5</span>
                        <span class="plans-day-stay">パレルモ泊</span>
                    </div>
                    <h3>シチリアの州都パレルモで煌めきのディナーショー</h3>
                    <p class="plans-day-description">
                        バスでパレルモへ。旧市街の世界遺産を観光します。<br>
                        夜はホテルにて豪華なシチリア料理と魅惑のディナーショー。
                    </p>
                    <button type="button"
                        class="plans-photo-toggle"
                        aria-expanded="false"
                        aria-controls="plans-photos-day5">
                        写真を見る
                    </button>
                    <div class="plans-day-photos" id="plans-photos-day5" hidden>
                        <img src="images/plans/Quattro Canti.jpg" alt="クワトロカンティ">
                        <img src="images/plans/uoichiba.jpg" alt="市場">
                        <img src="images/plans/dinnershowhotel.jpg" alt="ディナーショーホテルイメージ">
                    </div>
                </article>

                <!-- DAY 6 -->
                <article class="plans-day-card">
                    <div class="plans-day-header">
                        <span class="plans-day-number">DAY 6</span>
                        <span class="plans-day-stay">パレルモ泊</span>
                    </div>
                    <h3>マッシモ劇場でスペシャルライブ Vol.3</h3>
                    <p class="plans-day-description">
                        午前は世界遺産モンレアーレを観光します。<br>
                        午後は壮麗なマッシモ劇場で華麗なスペシャルライブ。そして大階段で参加者全員の記念撮影。
                    </p>
                    <button type="button"
                        class="plans-photo-toggle"
                        aria-expanded="false"
                        aria-controls="plans-photos-day6">
                        写真を見る
                    </button>
                    <div class="plans-day-photos" id="plans-photos-day6" hidden>
                        <img src="images/plans/monreale2.jpg" alt="モンレアーレ">
                        <img src="images/plans/Massimo_soto.jpg" alt="マッシモ劇場外観">
                        <img src="images/plans/hotel.jpg" alt="ホテル">
                    </div>
                </article>

                <!-- DAY 7 -->
                <article class="plans-day-card">
                    <div class="plans-day-header">
                        <span class="plans-day-number">DAY 7</span>
                        <span class="plans-day-stay">機内泊</span>
                    </div>
                    <h3>帰国の途へ</h3>
                    <p class="plans-day-description">
                        LUCKY TOSHI LUCIANOと過ごした特別なシチリアの旅もいよいよフィナーレ。
                        パレルモ空港から出発。ローマで乗り継ぎ、日本へ。<br>
                        <span class="plans-emphasis">LUCKYはパレルモ空港でお見送り！</span>
                    </p>
                    <button type="button"
                        class="plans-photo-toggle"
                        aria-expanded="false"
                        aria-controls="plans-photos-day7">
                        写真を見る
                    </button>
                    <div class="plans-day-photos" id="plans-photos-day7" hidden>
                        <img src="images/plans/noto.jpg" alt="ノート">
                        <img src="images/plans/pasta.webp" alt="パスタ">
                        <img src="images/plans/airport_palermo.jpg" alt="パレルモ空港">
                    </div>
                </article>

                <!-- DAY 8 -->
                <article class="plans-day-card">
                    <div class="plans-day-header">
                        <span class="plans-day-number">DAY 8</span>
                        <!-- <span class="plans-day-stay">機中泊・帰国</span> -->
                    </div>
                    <h3>羽田到着・解散</h3>
                    <p class="plans-day-description">
                        キラキラの想い出とLUCKYの妄想に浸りながら、８日間のシチリア浪漫旅行、無事終了！
                    </p>
                    <button type="button"
                        class="plans-photo-toggle"
                        aria-expanded="false"
                        aria-controls="plans-photos-day8">
                        写真を見る
                    </button>
                    <div class="plans-day-photos" id="plans-photos-day8" hidden>
                        <img src="images/plans/domo.png" alt="パレルモ大聖堂">
                        <img src="images/plans/airplane.png" alt="飛行機">
                        <img src="images/plans/idol.png" alt="idol">
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- 旅行企画の紹介 -->
    <section class="plans-story">
        <div class="plans-story-inner">
            <h2>この旅は、こうして生まれました。</h2>
            <p>RASCAL ROUTESが企画・提案したオーダーメイド旅行プランの一例です。</p>
            <h3 class="plans-story-lead">「ファンクラブ限定ツアー 大好きな推しと海外へ飛び出した！」</h3>

            <!-- 企画・提案内容 -->
            <div class="plans-story-details">
                <h3>今回の旅行企画・提案内容</h3>
                <ul>
                    <li>旅行テーマ・コンセプトの立案</li>
                    <li>観光地・宿泊地・移動ルートの選定</li>
                    <li>スペシャルイベントの企画</li>
                    <li>8日間のオリジナル旅行プランの作成</li>
                    <li>参加人数別のツアー料金の試算</li>
                </ul>
            </div>

            <!-- 企画・提案料 -->
            <div class="plans-story-price">
                <p class="plans-story-price-label">今回の旅行企画・提案料</p>
                <p class="plans-story-price-amount">150,000<span>円</span></p>
                <p class="plans-story-notice">今回の企画内容に対する料金です。</p>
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
<script src="js/plans.js"></script>
<script src="js/top.js"></script>
<script src="js/common.js"></script>

</body>
</html>
