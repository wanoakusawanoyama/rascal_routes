<?php
session_start();

// 以前の確認・送信完了状態を解除
unset($_SESSION['contact_submit_token']);
unset($_SESSION['contact_completed']);

// POST以外のアクセスを拒否
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

// CSRFトークンの確認
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['contact_token']) ||
    !is_string($token) ||
    !hash_equals($_SESSION['contact_token'], $token)
) {
    $_SESSION['contact_errors'] = [
        '不正な送信、またはセッションの有効期限切れです。もう一度お試しください。'
    ];

    header('Location: contact.php');
    exit;
}

// POSTデータを安全に取得する関数
function getPostValue($key) {
    $value = $_POST[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

// 入力内容の取得
$contact = [
    'name' => getPostValue('name'),
    'email' => getPostValue('email'),
    'message' => getPostValue('message'),
    'travel_details' => getPostValue('travel_details')
];

// 入力内容をセッションに保存
$_SESSION['contact'] = $contact;

// エラーメッセージ用の配列
$errors = [];

// お名前のチェック
if ($contact['name'] === '') {
    $errors[] = 'お名前を入力してください。';
} elseif (mb_strlen($contact['name'], 'UTF-8') > 100) {
    $errors[] = 'お名前は100文字以内で入力してください。';
}

// メールアドレスのチェック
if ($contact['email'] === '') {
    $errors[] = 'メールアドレスを入力してください。';
} elseif (mb_strlen($contact['email'], 'UTF-8') > 255) {
    $errors[] = 'メールアドレスは255文字以内で入力してください。';
} elseif (!filter_var($contact['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = '正しいメールアドレスを入力してください。';
}

// あなたの妄想旅行のチェック
if ($contact['message'] === '') {
    $errors[] = 'あなたの妄想旅行を入力してください。';
} elseif (mb_strlen($contact['message'], 'UTF-8') > 5000) {
    $errors[] = 'あなたの妄想旅行は5000文字以内で入力してください。';
}

// 旅行詳細のチェック
if (mb_strlen($contact['travel_details'], 'UTF-8') > 3000) {
    $errors[] = '行き先・旅行時期・予算などは3000文字以内で入力してください。';
}

// エラーがある場合は入力画面に戻る
if (!empty($errors)) {
    $_SESSION['contact_errors'] = $errors;

    header('Location: contact.php');
    exit;
}

// 確認画面専用の送信トークンを生成
$_SESSION['contact_submit_token'] = bin2hex(random_bytes(32));
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>旅行相談室確認画面｜RASCAL ROUTES</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages/contact.css">
</head>

<body>

<?php include 'includes/header.php'; ?>

<main>

    <section class="contact-section contact-confirm">
        <div class="contact-inner">

            <div class="contact-form-box">

                <!-- フォーム見出し -->
                <div class="contact-form-heading">
                    <h1>お問い合わせ内容の確認</h1>
                </div>

                <!-- 確認画面の説明 -->
                <p class="contact-confirm-lead">
                    以下の内容でよろしければ、<br>
                    送信ボタンを押してください。
                </p>

                <form action="contact_complete.php"
                    method="post"
                    class="contact-form">

                <!-- 最終送信用トークン -->
                <input type="hidden"
                       name="submit_token"
                       value="<?= htmlspecialchars($_SESSION['contact_submit_token'], ENT_QUOTES, 'UTF-8') ?>">

                <!-- お名前 -->
                    <div class="contact-form-group">
                        <p class="contact-confirm-label">
                            お名前
                        </p>
                        <div class="contact-confirm-value">
                            <?= htmlspecialchars($contact['name'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </div>

                    <!-- メールアドレス -->
                    <div class="contact-form-group">
                        <p class="contact-confirm-label">
                            メールアドレス
                        </p>
                        <div class="contact-confirm-value">
                            <?= htmlspecialchars($contact['email'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </div>

                    <!-- あなたの妄想旅行 -->
                    <div class="contact-form-group">
                        <p class="contact-confirm-label">
                            あなたの妄想旅行
                        </p>
                        <div class="contact-confirm-value">
                            <?= nl2br(htmlspecialchars($contact['message'], ENT_QUOTES, 'UTF-8')) ?>
                        </div>
                    </div>

                    <!-- 行き先・旅行時期・予算など -->
                    <div class="contact-form-group">
                        <p class="contact-confirm-label">
                            行き先・旅行時期・予算など
                        </p>

                        <div class="contact-confirm-value">
                            <?php if ($contact['travel_details'] !== ''): ?>
                                <?= nl2br(htmlspecialchars($contact['travel_details'], ENT_QUOTES, 'UTF-8')) ?>
                            <?php else: ?>
                                未入力
                            <?php endif; ?>
                        </div>

                    </div>

                    <!-- 送信ボタン -->
                    <div class="contact-form-button">
                        <button type="submit">
                            この内容で送信する
                        </button>
                    </div>

                    <!-- 修正する -->
                    <div class="contact-back">
                        <a href="contact.php">← 修正する</a>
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