
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>サービス紹介｜RASCAL ROUTES</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/common/contact-cta.css">
    <link rel="stylesheet" href="css/pages/service.css">
</head>

<body>

<?php include 'includes/header.php'; ?>

<main class="service-page">

    <!-- ページタイトル・導入文 -->
    <section class="service-intro">

        <h1>サービス紹介</h1>

        <p class="service-subtitle">
            妄想をカタチにする RASCAL ROUTES のサービス
        </p>

        <h2>旅を予約するのではなく、旅を考える。</h2>

        <p class="service-description">
            好きな音楽、映画、憧れの人、歴史や文化。<br>
            あなたの心を動かすものを出発点に、あなただけの旅行プランを企画・提案します。
        </p>

    </section>

    <!-- サービスメニュー -->
    <section class="service-menu">
        <h2>サービスメニュー</h2>
        <div class="service-menu-list">

            <!-- 01. 旅行相談サービス -->
            <div class="service-card">
                <p class="service-card-label">OPEN記念</p>
                <h3>01.旅行相談サービス</h3>
                <p class="service-card-price">
                    通常 500円 →
                    <strong class="service-free">無料！</strong>
                </p>
                <p class="service-card-description">
                    60分のヒアリング。<br>
                    旅の妄想や希望をお聞きし<br>
                    企画内容を整理します。
                </p>
            </div>

            <!-- 02. オーダーメイド旅行プラン -->
            <div class="service-card">
                <p class="service-card-label">個別見積もり</p>
                <h3>02.オーダーメイド旅行プラン</h3>
                <p class="service-card-price">
                    基本料金 <strong>1,000円〜</strong>
                </p>
                <p class="service-card-description">
                    ヒアリング内容に合わせて<br>
                    調査・企画・プラン作成。<br>
                    内容に応じてお見積もりします。
                </p>
            </div>
        </div>
    </section>

    <!-- ご利用の流れ -->
    <section class="service-flow">
        <h2>ご利用の流れ</h2>

        <ol class="service-flow-list">
            <li class="service-flow-item">
                <h3>1.お問い合わせ</h3>
                <p>妄想旅行相談室から旅の希望を送信。</p>
            </li>
            <li class="service-flow-item">
                <h3>2.無料相談（60分）</h3>
                <p>旅のテーマ・希望・旅行規模などをヒアリング。</p>
            </li>
            <li class="service-flow-item">
                <h3>3.お見積もり</h3>
                <p>企画・調査に必要な作業量を確認し、料金をご提示。</p>
            </li>
            <li class="service-flow-item">
                <h3>4.正式依頼・お支払い</h3>
                <p>内容と料金に納得いただいてから正式依頼。</p>
            </li>
            <li class="service-flow-item">
                <h3>5.プラン作成・納品</h3>
                <p>オーダーメイド旅行プランを作成してお届け。</p>
            </li>
            <li class="service-flow-item">
                <h3>6.旅行の予約</h3>
                <p>航空券・ホテルなどはお客様ご自身で予約。</p>
            </li>
        </ol>
    </section>

    <!-- ご利用にあたって -->
    <section class="service-notice">
        <h2>ご利用にあたって</h2>
        <div class="service-notice-content">
            <p>
                RASCAL ROUTESでは、旅の企画・旅行プランの提案を専門としており、<br>
                航空券・ホテル・交通機関などの予約や手配は行っておりません。
            </p>
            <p>プランの内容や調査範囲によって料金が異なります。</p>
            <p>
                航空券・宿泊施設・交通機関などの予約・購入は、お客様ご自身で行っていただきますが<br>
                <strong>予約・手配をご希望のお客様には、提携旅行会社をご案内いたします。</strong><br>
                ※予約・手配に関するお問い合わせは、各旅行会社へ直接お願いいたします。
            </p>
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
