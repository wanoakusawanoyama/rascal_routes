<?php
session_start();

// 送信完了状態を解除
unset($_SESSION['contact_completed']);

// 入力内容の取得
$contact = $_SESSION['contact'] ?? [];

// エラーメッセージの取得
$errors = $_SESSION['contact_errors'] ?? [];

// 表示用エラーメッセージをセッションから削除
unset($_SESSION['contact_errors']);

// CSRFトークンの生成
if (empty($_SESSION['contact_token'])) {
    $_SESSION['contact_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>旅行相談室｜RASCAL ROUTES</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages/contact.css">
</head>

<body>

<?php include 'includes/header.php'; ?>

<main>
    <section class="contact-section">
        <div class="contact-inner">
            <div class="contact-intro">
                <h1>旅行相談室</h1>
                <h2>あなたの妄想、聞かせてください。</h2>
                <p>
                    まだ行き先が決まっていなくても大丈夫。<br>
                    あなたの「こんな旅ができたらいいのに」を聞かせてください。
                </p>
            </div>
            <!-- お問い合わせフォーム -->
            <div class="contact-form-box">
                <div class="contact-form-heading">
                    <h2>お問い合わせフォーム</h2>
                    <img src="images/common/mascot.webp" alt="旅するタケノコ" class="contact-character">
                </div>
                <form action="contact_confirm.php" method="post" class="contact-form" >

                    <!-- CSRF対策 -->
                    <input type="hidden"
                           name="csrf_token"
                           value="<?= htmlspecialchars($_SESSION['contact_token'], ENT_QUOTES, 'UTF-8') ?>">

                    <!-- エラーメッセージ -->
                    <?php if (!empty($errors)): ?>
                        <div class="contact-errors">
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- お名前 -->
                    <div class="contact-form-group">
                        <label for="name">
                            お名前
                            <span class="contact-required">必須</span>
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               placeholder="お名前を入力してください"
                               autocomplete="name"
                               maxlength="100"
                               value="<?= htmlspecialchars($contact['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               required>
                    </div>

                    <!-- メールアドレス -->
                    <div class="contact-form-group">
                        <label for="email">
                            メールアドレス
                            <span class="contact-required">必須</span>
                        </label>
                        <input type="email"
                               id="email"
                               name="email"
                               placeholder="メールアドレスを入力してください"
                               autocomplete="email"
                               maxlength="255"
                               value="<?= htmlspecialchars($contact['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               required>
                    </div>

                    <!-- あなたの妄想旅行 -->
                    <div class="contact-form-group">
                        <label for="message">
                            あなたの妄想旅行
                            <span class="contact-required">必須</span>
                        </label>
                        <textarea id="message"
                                  name="message"
                                  rows="8"
                                  maxlength="5000"
                                  placeholder="行ってみたい場所、好きなもの、やってみたいことなど、あなたの妄想を思いの丈自由に書いてください。"
                                  required><?= htmlspecialchars($contact['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <!-- 行き先・旅行時期・予算など -->
                    <div class="contact-form-group">
                        <label for="travel_details">
                            行き先・旅行時期・予算など
                            <span class="contact-optional">任意</span>
                        </label>
                        <textarea id="travel_details"
                                  name="travel_details"
                                  rows="5"
                                  maxlength="3000"
                                  placeholder="決まっていることがあれば教えてください。"><?= htmlspecialchars($contact['travel_details'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <!-- 個人情報の取り扱い -->
                    <p class="contact-privacy">
                        ご入力いただいた個人情報は、お問い合わせへの回答および旅行プランのご提案のために利用いたします。
                    </p>

                    <!-- 確認ボタン -->
                    <div class="contact-form-button">
                        <button type="submit">
                            送信内容を確認する
                        </button>
                    </div>
                </form>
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