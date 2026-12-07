<?php

// ========================================
// お知らせ画像のバリデーション
// ========================================

function validate_news_image(array $file): array
{

    $errors = [];
    $extension = null;

    // アップロード情報の形式確認
    if (
        !isset($file['error'], $file['size'], $file['tmp_name']) ||
        !is_int($file['error']) ||
        !is_int($file['size']) ||
        !is_string($file['tmp_name'])
    ) {
        return [
            'errors' => ['画像のアップロード情報が正しくありません。'],
            'extension' => null
        ];
    }

    // 画像が選択されていない場合
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return [
            'errors' => [],
            'extension' => null
        ];
    }

    // PHPのアップロード容量制限
    if (
        $file['error'] === UPLOAD_ERR_INI_SIZE ||
        $file['error'] === UPLOAD_ERR_FORM_SIZE
    ) {
        $errors[] = '画像の容量がアップロード上限を超えています。';
    }

    // その他のアップロードエラー
    elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = '画像のアップロードに失敗しました。';
    }

    // 正規のアップロードファイルか確認
    elseif (!is_uploaded_file($file['tmp_name'])) {
        $errors[] = '不正な画像ファイルです。';
    }

    // ファイル容量のチェック（5MB）
    elseif ($file['size'] > 5 * 1024 * 1024) {
        $errors[] = '画像の容量は5MB以内にしてください。';
    }

    // 空のファイルを禁止
    elseif ($file['size'] <= 0) {
        $errors[] = '画像ファイルが空です。';
    }

    else {

        // 許可する画像形式と拡張子
        $allowed_types = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        // ファイルの実際のMIMEタイプを取得
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime_type = $finfo->file($file['tmp_name']);

        // 画像形式のチェック
        if (!isset($allowed_types[$mime_type])) {

            $errors[] = 'JPEG・PNG・WebP形式の画像を選択してください。';

        } else {

            // 画像として認識できるか確認
            $image_info = @getimagesize($file['tmp_name']);

            if (
                $image_info === false ||
                $image_info['mime'] !== $mime_type
            ) {

                $errors[] = '正常な画像ファイルを選択してください。';

            } else {

                $extension = $allowed_types[$mime_type];

            }

        }

    }

    return [
        'errors' => $errors,
        'extension' => $extension
    ];

}
// ========================================
// お知らせ画像の保存
// ========================================

function save_news_image(array $file, string $extension): string
{

    // 許可する拡張子
    $allowed_extensions = ['jpg', 'png', 'webp'];

    if (!in_array($extension, $allowed_extensions, true)) {
        throw new RuntimeException('画像形式が正しくありません。');
    }

    // 画像の保存先
    $upload_dir = __DIR__ . '/../../images/news/';

    // 保存先フォルダの確認
    if (!is_dir($upload_dir) || !is_writable($upload_dir)) {
        throw new RuntimeException('画像保存先を利用できません。');
    }

    // 重複しにくいファイル名を生成
    do {

        $filename = bin2hex(random_bytes(16)) . '.' . $extension;
        $destination = $upload_dir . $filename;

    } while (file_exists($destination));

    // 画像ファイルを保存
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('画像の保存に失敗しました。');
    }

    // DB登録用の相対パスを返す
    return 'images/news/' . $filename;

}