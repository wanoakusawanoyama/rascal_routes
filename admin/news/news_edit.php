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

// 編集対象を取得
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    http_response_code(400);
    exit('不正なお知らせIDです。');
}
$stmt = $pdo->prepare('SELECT * FROM news WHERE id = :id');
$stmt->execute([':id' => $id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$news) {
    http_response_code(404);
    exit('お知らせが見つかりません。');
}
$title = $news['title'];
$content = $news['content'];
$image_path = $news['image_path'] ?? '';
$image_alt = $news['image_alt'] ?? '';
$link_url = $news['link_url'] ?? '';
$link_text = $news['link_text'] ?? '';
$is_published = (string)$news['is_published'];
$published_at = empty($news['published_at']) ? '' : str_replace(' ', 'T', substr($news['published_at'], 0, 16));
$remove_image = false;

// アップロード専用フォルダ内の画像だけを削除する
function delete_edit_news_image($path) {
    if (!is_string($path) || !preg_match('~^images/news/[a-zA-Z0-9_.-]+\.(?:jpe?g|png|webp)$~iD', $path)) {
        return;
    }
    $file = __DIR__ . '/../../' . $path;
    if (is_file($file) && !is_link($file) && !unlink($file)) {
        error_log('画像の削除に失敗しました：' . $path);
    }
}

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
        'published_at',
        'remove_image'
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

    $remove_image = ($_POST['remove_image'] ?? '') === '1';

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
    // 画像のバリデーション
    $image_extension = null;
    if (isset($_FILES['image'])) {
        $image_result = validate_news_image($_FILES['image']);
        $errors = array_merge($errors, $image_result['errors']);
        $image_extension = $image_result['extension'];
    }

    if ($remove_image && $image_extension !== null) {
        $errors[] = '画像の削除と差し替えはどちらか一方を指定してください。';
    }

    if (empty($errors)) {
        $new_image_path = null;
        $updated_image_path = $remove_image ? null : ($image_path !== '' ? $image_path : null);

        try {
            if ($image_extension !== null) {
                $new_image_path = save_news_image($_FILES['image'], $image_extension);
                $updated_image_path = $new_image_path;
            }

            $sql = "UPDATE news SET
                title = :title,
                content = :content,
                image_path = :image_path,
                image_alt = :image_alt,
                published_at = :published_at,
                link_url = :link_url,
                link_text = :link_text,
                is_published = :is_published
                WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':title' => $title,
                ':content' => $content,
                ':image_path' => $updated_image_path,
                ':image_alt' => $updated_image_path !== null && $image_alt !== '' ? $image_alt : null,
                ':published_at' => $published_at_db,
                ':link_url' => $link_url !== '' ? $link_url : null,
                ':link_text' => $link_text !== '' ? $link_text : null,
                ':is_published' => (int)$is_published,
                ':id' => $id
            ]);
        } catch (Exception $e) {
            delete_edit_news_image($new_image_path);
            error_log($e->getMessage());
            $errors[] = 'お知らせの更新に失敗しました。もう一度お試しください。';
        }

        if (empty($errors)) {
            // 更新成功後、不要になった旧画像を削除
            if ($image_path !== '' && $image_path !== $updated_image_path) {
                try {
                    $stmt = $pdo->prepare('SELECT COUNT(*) FROM news WHERE image_path = :path');
                    $stmt->execute([':path' => $image_path]);
                    if ((int)$stmt->fetchColumn() === 0) {
                        delete_edit_news_image($image_path);
                    }
                } catch (Exception $e) {
                    error_log($e->getMessage());
                }
            }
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
    <title>お知らせ編集｜RASCAL ROUTES 管理画面</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/pages/news.css">
</head>

<body class="admin-news-create-page admin-news-edit-page">

<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="admin-main">

    <section class="admin-news-form-section">

        <!-- お知らせ一覧へ戻る -->
        <div class="admin-back">
            <a href="news.php">← お知らせ一覧へ戻る</a>
        </div>

        <!-- ページタイトル -->
        <h1>お知らせ編集</h1>

        <!-- 登録フォーム -->
        <form class="admin-news-form" action="news_edit.php?id=<?= (int)$id ?>" method="post" enctype="multipart/form-data">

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


            <!-- 画像管理 -->
            <div class="admin-news-image-group">

                <!-- 現在の登録画像 -->
                <div class="admin-form-group">

                    <p class="admin-form-label">現在の登録画像</p>

                    <div class="admin-current-image">

                        <?php if ($image_path !== ''): ?>

                            <img
                                src="../../<?= htmlspecialchars($image_path, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($image_alt, ENT_QUOTES, 'UTF-8') ?>"
                            >

                            <label class="admin-image-remove">
                                <input
                                    type="checkbox"
                                    id="remove_image"
                                    name="remove_image"
                                    value="1"
                                    <?= $remove_image ? 'checked' : '' ?>
                                >
                                現在の画像を削除する
                            </label>

                            <p class="admin-form-note">
                                画像の削除は更新ボタンを押すまで確定しません。
                            </p>

                        <?php else: ?>

                            <p class="admin-no-image">
                                現在、画像は登録されていません。
                            </p>

                        <?php endif; ?>

                    </div>

                </div>

                <!-- 新しい画像の選択 -->
                <div class="admin-form-group">

                    <label for="image">
                        画像の追加・差し替え
                        <span class="admin-optional">任意</span>
                    </label>

                    <div class="admin-image-upload">

                        <div class="admin-image-preview" id="image-preview">

                            <p>新しい画像のプレビュー</p>

                            <img
                                id="preview-image"
                                alt="選択した画像のプレビュー"
                                hidden
                            >

                        </div>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <p class="admin-form-note">
                            JPEG・PNG・WebP ／ 5MBまで<br>
                            新しい画像を選択すると、現在の画像と差し替わります。<br>
                            入力エラーが発生した場合は、画像を再選択してください。
                        </p>

                    </div>

                </div>

                <!-- 画像の代替テキスト -->
                <div class="admin-form-group">

                    <label for="image_alt">画像の代替テキスト</label>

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
                    更新する
                </button>

            </div>

        </form>

    </section>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script src="../js/news.js"></script>

</body>

</html>