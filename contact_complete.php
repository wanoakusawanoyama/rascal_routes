<?php
session_start();

// POST送信の場合
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 最終送信トークンの取得
    $token = $_POST['submit_token'] ?? '';

    // 最終送信トークンと入力内容の確認
    if (
        empty($_SESSION['contact_submit_token']) ||
        !is_string($token) ||
        !hash_equals($_SESSION['contact_submit_token'], $token) ||
        empty($_SESSION['contact'])
    ) {
        $_SESSION['contact_errors'] = [
            '送信内容を確認できませんでした。もう一度お試しください。'
        ];

        header('Location: contact.php', true, 303);
        exit;
    }

    // セッションから入力内容を取得
    $contact = $_SESSION['contact'];

    // データベース接続
    require_once __DIR__ . '/includes/db.php';

    // 回数制限
    require_once __DIR__ . '/includes/rate_limit.php';

    try {

        // お問い合わせ回数制限の設定
        $contact_max_attempts = 3;
        $contact_window_seconds = 10 * 60;

        // お問い合わせ回数制限
        if (!consume_rate_limit(
            $pdo,
            'contact',
            $contact_max_attempts,
            $contact_window_seconds
        )) {

            // 最終送信トークンを削除
            unset($_SESSION['contact_submit_token']);

            // ユーザー向けエラーメッセージ
            $_SESSION['contact_errors'] = [
                '短時間に複数のお問い合わせが送信されました。時間をおいて、もう一度お試しください。'
            ];

            header('Location: contact.php', true, 303);
            exit;
        }

        // 古い回数制限の記録を削除
        cleanup_rate_limits($pdo);

        // お問い合わせ内容を保存
        $sql = "
            INSERT INTO contacts (
                name,
                email,
                message,
                travel_details
            ) VALUES (
                :name,
                :email,
                :message,
                :travel_details
            )
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':name' => $contact['name'],
            ':email' => $contact['email'],
            ':message' => $contact['message'],
            ':travel_details' => $contact['travel_details'] !== ''
                ? $contact['travel_details']
                : null
        ]);

    } catch (PDOException $e) {

        // エラー内容をサーバーのログに記録
        error_log($e->getMessage());

        // 最終送信トークンを削除
        unset($_SESSION['contact_submit_token']);

        // ユーザー向けエラーメッセージ
        $_SESSION['contact_errors'] = [
            'お問い合わせの送信に失敗しました。時間をおいて、もう一度お試しください。'
        ];

        header('Location: contact.php', true, 303);
        exit;
    }

    // 保存成功後、不要なセッションデータを削除
    unset($_SESSION['contact']);
    unset($_SESSION['contact_errors']);
    unset($_SESSION['contact_token']);
    unset($_SESSION['contact_submit_token']);

    // 送信完了フラグを設定
    $_SESSION['contact_completed'] = true;

    // GETで送信完了画面を表示
    header('Location: contact_complete.php', true, 303);
    exit;
}

// 正常な送信完了後のGETアクセスだけ許可
if (
    $_SERVER['REQUEST_METHOD'] !== 'GET' ||
    empty($_SESSION['contact_completed'])
) {
    header('Location: contact.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>旅行相談室送信完了画面｜RASCAL ROUTES</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages/contact.css">
</head>

<body>

<?php include 'includes/header.php'; ?>

<main>

    <!-- 送信完了画面 -->
    <section class="contact-complete-section">
        <div class="contact-complete-inner">

            <!-- 竹林・メッセージエリア -->
            <div class="contact-complete-visual">

                <!-- メッセージボックス -->
                <div class="contact-complete-message">

                    <h1>お問い合わせを受け付けました！</h1>

                    <p>
                        このたびは、RASCAL ROUTES「妄想旅行相談室」へお問い合わせいただき、誠にありがとうございます。
                    </p>

                    <p>
                        <strong>3営業日以内</strong>を目安に、担当者よりメールにてご連絡いたします。<br>
                        しばらくお待ちくださいませ。
                    </p>

                    <p>
                        なお、数日経っても返信が届かない場合は、迷惑メールフォルダをご確認ください。<br>
                        また、メールアドレスの入力間違いや受信設定により、メールが届かない場合もございます。
                    </p>

                    <p>
                        あなたの妄想が、素敵な旅のはじまりになりますように。
                    </p>

                    <p class="contact-complete-signature">
                        RASCAL ROUTES
                    </p>

                </div>

            </div>

            <!-- トップページへ戻る -->
            <div class="contact-complete-button">
                <a href="index.php">トップページへ戻る →</a>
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