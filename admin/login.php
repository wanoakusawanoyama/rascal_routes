<?php

// 管理者専用セッション・CSRF対策
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/csrf.php';

// データベース接続
require_once __DIR__ . '/../includes/db.php';

// 回数制限
require_once __DIR__ . '/../includes/rate_limit.php';


// ログイン済みの場合は管理画面トップへ
if (!empty($_SESSION['admin_id'])) {

    header('Location: index.php');
    exit;

}


// 初期値
$error = '';
$username = '';

// ログイン回数制限の設定
$login_max_attempts = 5;
$login_window_seconds = 15 * 60;


// POST送信された場合
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        // 入力内容を取得
        $username = is_string($_POST['username'] ?? null)
            ? trim($_POST['username'])
            : '';

        $password = is_string($_POST['password'] ?? null)
            ? $_POST['password']
            : '';

        $csrf_token = $_POST['csrf_token'] ?? '';


        // CSRFトークンの検証
        if (!verify_csrf_token($csrf_token)) {

            $error = '不正なリクエストです。もう一度お試しください。';

        // 入力チェック
        } elseif ($username === '' || $password === '') {

            $error = 'ユーザーIDとパスワードを入力してください。';

        // ログイン回数制限
        } elseif (!consume_rate_limit(
            $pdo,
            'login',
            $login_max_attempts,
            $login_window_seconds
        )) {

            $error = 'ログイン試行回数が上限に達しました。時間をおいて、もう一度お試しください。';

        } else {

            // 古い回数制限の記録を削除
            cleanup_rate_limits($pdo);

            // 管理者情報を検索
            $sql = 'SELECT id, username, password
                    FROM admins
                    WHERE username = :username
                    LIMIT 1';

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':username' => $username
            ]);

            $admin = $stmt->fetch(PDO::FETCH_ASSOC);


            // パスワードの照合
            if (
                $admin &&
                password_verify($password, $admin['password'])
            ) {

                // ログイン試行回数をリセット
                reset_rate_limit($pdo, 'login');

                // セッションIDを再生成
                session_regenerate_id(true);

                // 管理者情報をセッションに保存
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];

                // CSRFトークンを更新
                unset($_SESSION['csrf_token']);

                // 管理画面トップへ移動
                header('Location: index.php');
                exit;

            } else {

                $error = 'ユーザーIDまたはパスワードが正しくありません。';

            }

        }

    } catch (PDOException $e) {

        // エラー内容をサーバーのログに記録
        error_log($e->getMessage());

        // ユーザー向けエラーメッセージ
        $error = 'ログイン処理に失敗しました。時間をおいて、もう一度お試しください。';

    }

}

// CSRFトークンを生成
$csrf_token = generate_csrf_token();

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理者ログイン | RASCAL ROUTES</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/pages/login.css">
</head>

<body class="admin-login-page">

    <main class="admin-login">

        <!-- ロゴ -->
        <div class="admin-login-logo">
            <img src="../images/common/logo.png"
                 alt="らすかるるーつ">
            <p>RASCAL ROUTES</p>
        </div>

        <!-- ログインフォーム -->
        <section class="admin-login-card">

            <div class="admin-login-heading">
                <h1>管理者ログイン</h1>
                <p>ADMIN LOGIN</p>
            </div>

            <!-- エラーメッセージ -->
            <?php if ($error !== ''): ?>

                <div class="admin-login-error" role="alert">
                    <p>
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>

            <?php endif; ?>

            <form action="login.php" method="post">

                <!-- CSRFトークン -->
                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">

                <!-- ユーザーID -->
                <div class="admin-form-group">
                    <label for="username">ユーザーID</label>
                    <input type="text"
                           id="username"
                           name="username"
                           value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="ユーザーIDを入力"
                           autocomplete="username"
                           maxlength="100"
                           required>
                </div>

                <!-- パスワード -->
                <div class="admin-form-group">
                    <label for="password">パスワード</label>

                    <div class="admin-password-field">
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="パスワードを入力"
                               autocomplete="current-password"
                               required>

                        <!-- パスワード表示切り替えボタン -->
                        <button type="button"
                                class="admin-password-toggle"
                                id="password-toggle"
                                aria-label="パスワードを表示"
                                aria-controls="password">

                            <!-- 目を開いたアイコン -->
                            <svg class="password-eye"
                                xmlns="http://www.w3.org/2000/svg"
                                width="20" height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7
                                        -3.5 7-10 7-10-7-10-7Z"/>
                               <circle cx="12" cy="12" r="3"/>
                            </svg>

                            <!-- 目を閉じたアイコン -->
                            <svg class="password-eye-off"
                                xmlns="http://www.w3.org/2000/svg"
                                width="20" height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M3 3l18 18"/>
                                <path d="M10.6 10.7a2 2 0 0 0 2.7 2.7"/>
                                <path d="M9.9 5.2A11 11 0 0 1 12 5
                                        c6.5 0 10 7 10 7
                                        a17 17 0 0 1-3 3.8"/>
                                <path d="M6.3 6.3C3.5 8.2 2 12 2 12
                                        s3.5 7 10 7
                                        a10 10 0 0 0 5.7-1.7"/>
                            </svg>

                        </button>
                    </div>
                </div>

                <!-- ログインボタン -->
                <button type="submit" class="admin-login-button">
                    ログイン
                </button>

            </form>

        </section>

        <!-- 旅するタケノコ -->
        <div class="admin-login-mascot">
            <img src="../images/common/mascot.webp"
                 alt="旅するタケノコ">
            <p>今日も楽しい旅をつくりましょう！</p>
        </div>

    </main>

    <!-- フッター -->
    <footer class="admin-login-footer">
        <small>&copy; RASCAL ROUTES</small>
    </footer>

    <!-- JavaScript -->
    <script src="js/login.js"></script>

</body>

</html>