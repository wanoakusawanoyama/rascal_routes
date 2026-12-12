<?php

// 管理者認証・アクセス制限
require_once __DIR__ . '/../includes/auth.php';

// CSRF対策
require_once __DIR__ . '/../includes/csrf.php';

// データベース接続
require_once __DIR__ . '/../../includes/db.php';

require_once __DIR__ . '/../includes/news_image.php';

// CSRFトークンを生成
$csrf_token = generate_csrf_token();

// 管理画面の階層に応じたパス
$admin_path = '../';

// エラーメッセージ格納用
$errors = [];

// 入力項目の初期値
$title = '';
$content = '';
$image_alt = '';
$link_url = '';
$link_text = '';
$is_published = '0';
$published_at = '';

// POST送信された場合
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRFトークンの検証
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('不正なリクエストです。');
    }

    // 入力データの形式を確認
    $input_fields = [
        'title',
        'content',
        'image_alt',
        'link_url',
        'link_text',
        'is_published',
        'published_at'
    ];

    foreach ($input_fields as $field) {

        if (isset($_POST[$field]) && !is_string($_POST[$field])) {
            http_response_code(400);
            exit('不正な入力データです。');
        }
    }

    // 入力データを受け取る
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image_alt = trim($_POST['image_alt'] ?? '');
    $link_url = trim($_POST['link_url'] ?? '');
    $link_text = trim($_POST['link_text'] ?? '');
    $is_published = $_POST['is_published'] ?? '';
    $published_at = trim($_POST['published_at'] ?? '');

    // ========================================
    // バリデーション
    // ========================================

    // タイトル
    if ($title === '') {

        $errors[] = 'タイトルを入力してください。';

    } elseif (mb_strlen($title, 'UTF-8') > 255) {

        $errors[] = 'タイトルは255文字以内で入力してください。';

    }

    // 本文
    if ($content === '') {

        $errors[] = '本文を入力してください。';

    } elseif (strlen($content) > 65535) {

        $errors[] = '本文が長すぎます。文章を短くしてください。';

    }

    // 画像の代替テキスト
    if (mb_strlen($image_alt, 'UTF-8') > 255) {

        $errors[] = '画像の代替テキストは255文字以内で入力してください。';

    }

    // 関連リンクの許可リスト
    $allowed_links = [
        'index.php',
        'about.php',
        'service.php',
        'plans.php',
        'news.php',
        'faq.php',
        'contact.php'
    ];

    // 関連リンク
    if ($link_url !== '' && !in_array($link_url, $allowed_links, true)) {

        $errors[] = '関連リンクの指定が正しくありません。';

    }

    // リンク表示文言
    if (mb_strlen($link_text, 'UTF-8') > 100) {

        $errors[] = 'リンク表示文言は100文字以内で入力してください。';

    }

    // 関連リンクとリンク表示文言の組み合わせ
    if ($link_url !== '' && $link_text === '') {

        $errors[] = 'リンク表示文言を入力してください。';

    } elseif ($link_url === '' && $link_text !== '') {

        $errors[] = '関連リンクを選択してください。';

    }

    // 公開設定
    if (!in_array($is_published, ['0', '1'], true)) {

        $errors[] = '公開設定が正しくありません。';

    }

    // データベース登録用の公開日時
    $published_at_db = null;

    // 公開日時
    if ($published_at === '') {

        if ($is_published === '1') {

            $errors[] = '公開日時を指定してください。';

        }

    } else {

        $datetime = DateTime::createFromFormat(
           '!Y-m-d\TH:i',
            $published_at
        );

        if (
            $datetime === false ||
            $datetime->format('Y-m-d\TH:i') !== $published_at ||
            (int)$datetime->format('Y') < 1000 ||
            (int)$datetime->format('Y') > 9999
        ) {

            $errors[] = '公開日時を正しく指定してください。';

        } else {

            $published_at_db = $datetime->format('Y-m-d H:i:s');

        }

    }
// ========================================
// データベースへの新規登録
// ========================================

// ========================================
// 画像のバリデーション
// ========================================

$image_extension = null;

if (isset($_FILES['image'])) {

    $image_result = validate_news_image($_FILES['image']);

    $errors = array_merge(
        $errors,
        $image_result['errors']
    );

    $image_extension = $image_result['extension'];

}

// ========================================
// 画像保存・データベースへの新規登録
// ========================================

// エラーがなければ登録処理を実行
if (empty($errors)) {

    $image_path = null;

    try {

        // 画像が選択されている場合は保存
        if ($image_extension !== null) {

            $image_path = save_news_image(
                $_FILES['image'],
                $image_extension
            );

        }

        // データベースへの登録
        $sql = "
            INSERT INTO news (
                title,
                content,
                image_path,
                image_alt,
                published_at,
                link_url,
                link_text,
                is_published
            ) VALUES (
                :title,
                :content,
                :image_path,
                :image_alt,
                :published_at,
                :link_url,
                :link_text,
                :is_published
            )
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':title' => $title,
            ':content' => $content,
            ':image_path' => $image_path,
            ':image_alt' => $image_path !== null && $image_alt !== ''
                ? $image_alt : null,
            ':published_at' => $published_at_db,
            ':link_url' => $link_url !== '' ? $link_url : null,
            ':link_text' => $link_text !== '' ? $link_text : null,
            ':is_published' => (int)$is_published
        ]);

    } catch (Exception $e) {

        // 登録失敗時は今回保存した画像を削除
        if ($image_path !== null) {

            $saved_file = __DIR__ . '/../../' . $image_path;

            if (is_file($saved_file)) {

                if (!unlink($saved_file)) {
                    error_log('画像の削除に失敗しました：' . $image_path);
                }

            }

        }

        // エラーの詳細はログに記録
        error_log($e->getMessage());

        $errors[] = 'お知らせの登録に失敗しました。もう一度お試しください。';

    }

    // 登録成功後、お知らせ一覧画面へ移動
    if (empty($errors)) {

        header('Location: news.php', true, 303);
        exit;

    }

}
}

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ新規登録｜RASCAL ROUTES 管理画面</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/pages/news.css">
</head>

<body class="admin-news-create-page">

<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="admin-main">

    <section class="admin-news-form-section">

        <!-- お知らせ一覧へ戻る -->
        <div class="admin-back">
            <a href="news.php">← お知らせ一覧へ戻る</a>
        </div>

        <!-- ページタイトル -->
        <h1>お知らせ新規登録</h1>

        <!-- 登録フォーム -->
        <form class="admin-news-form"
            action="news_create.php"
            method="post"
            enctype="multipart/form-data">

            <!-- CSRFトークン -->
            <input type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">

            <!-- エラーメッセージ -->
            <?php if (!empty($errors)): ?>
                <div class="admin-form-errors" role="alert">
                    <p>入力内容をご確認ください。</p>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li>
                                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- タイトル -->
            <div class="admin-form-group">

                <label for="title">
                    タイトル
                    <span class="admin-required">必須</span>
                </label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    maxlength="255"
                    placeholder="お知らせのタイトルを入力"
                    value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >

            </div>

            <!-- 本文 -->
            <div class="admin-form-group">

                <label for="content">
                    本文
                    <span class="admin-required">必須</span>
                </label>

                <textarea
                    id="content"
                    name="content"
                    rows="10"
                    placeholder="お知らせの本文を入力"
                    required
                ><?= htmlspecialchars($content, ENT_QUOTES, 'UTF-8') ?></textarea>

            </div>

            <!-- 画像設定 -->
            <div class="admin-news-image-group">

                <div class="admin-form-group">

                    <label for="image">
                        画像
                        <span class="admin-optional">任意</span>
                    </label>

                    <div class="admin-image-upload">

                        <!-- 画像プレビュー -->
                        <div class="admin-image-preview"
                            id="image-preview">

                            <p>画像プレビュー</p>

                            <img id="preview-image"
                                alt="選択した画像のプレビュー"
                                hidden>

                        </div>

                        <!-- ファイル選択 -->
                        <input type="file" id="image" name="image"
                            accept="image/jpeg,image/png,image/webp">

                        <p class="admin-form-note">
                            JPEG・PNG・WebP ／ 5MBまで<br>
                            入力エラーが発生した場合は、画像を再選択してください。
                        </p>

                    </div>

                </div>

                <!-- 画像の代替テキスト -->
                <div class="admin-form-group">

                    <label for="image_alt">
                        画像の代替テキスト
                    </label>

                    <input
                        type="text"
                        id="image_alt"
                        name="image_alt"
                        maxlength="255"
                        placeholder="画像の内容を簡潔に入力"
                        value="<?= htmlspecialchars($image_alt, ENT_QUOTES, 'UTF-8') ?>"
                    >

                </div>

            </div>

            <!-- 関連リンク設定 -->
            <div class="admin-news-link-group">

                <div class="admin-form-group">

                    <label for="link_url">
                        関連リンク
                        <span class="admin-optional">任意</span>
                    </label>

                    <select id="link_url" name="link_url">

                        <option value=""
                            <?= $link_url === '' ? 'selected' : '' ?>>
                            リンクなし
                        </option>

                        <option value="index.php"
                            <?= $link_url === 'index.php' ? 'selected' : '' ?>>
                            トップページ
                        </option>

                        <option value="about.php"
                            <?= $link_url === 'about.php' ? 'selected' : '' ?>>
                            私たちについて
                        </option>

                        <option value="service.php"
                            <?= $link_url === 'service.php' ? 'selected' : '' ?>>
                        サービス
                        </option>

                        <option value="plans.php"
                            <?= $link_url === 'plans.php' ? 'selected' : '' ?>>
                            旅行プラン
                        </option>

                        <option value="news.php"
                            <?= $link_url === 'news.php' ? 'selected' : '' ?>>
                            お知らせ
                        </option>

                        <option value="faq.php"
                            <?= $link_url === 'faq.php' ? 'selected' : '' ?>>
                            よくあるご質問
                        </option>

                        <option value="contact.php"
                            <?= $link_url === 'contact.php' ? 'selected' : '' ?>>
                            旅行相談室
                        </option>

                    </select>

                </div>

                <!-- リンク表示文言 -->
                <div class="admin-form-group">

                    <label for="link_text">
                        リンク表示文言
                    </label>

                    <input
                        type="text"
                        id="link_text"
                        name="link_text"
                        maxlength="100"
                        placeholder="例：旅行プランはこちら"
                        value="<?= htmlspecialchars($link_text, ENT_QUOTES, 'UTF-8') ?>"
                    >

                </div>

            </div>

            <!-- 公開設定 -->
            <div class="admin-news-publish-group">

                <fieldset class="admin-form-group">

                    <legend>
                        公開設定
                        <span class="admin-required">必須</span>
                    </legend>

                    <div class="admin-publish-options">

                        <label>
                            <input
                                type="radio"
                                name="is_published"
                                value="0"
                                <?= $is_published === '0' ? 'checked' : '' ?>
                            >
                            非公開
                        </label>

                        <label>
                            <input
                                type="radio"
                                name="is_published"
                                value="1"
                                <?= $is_published === '1' ? 'checked' : '' ?>
                            >
                            公開する
                        </label>

                    </div>

                </fieldset>

                <!-- 公開日時 -->
                <div class="admin-form-group">

                    <label for="published_at">
                        公開日時
                    </label>

                    <input
                        type="datetime-local"
                        id="published_at"
                        name="published_at"
                        value="<?= htmlspecialchars($published_at, ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <p class="admin-form-note">
                        公開する場合は日時を指定してください。<br>
                        未来の日時を指定すると予約公開になります。
                    </p>

                </div>

            </div>

            <!-- 操作ボタン -->
            <div class="admin-news-form-actions">

                <a href="news.php"
                    class="admin-cancel-button">
                    キャンセル
                </a>

                <button type="submit" class="admin-save-button">
                    登録する
                </button>

            </div>

        </form>

    </section>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script src="../js/news.js"></script>

</body>

</html>