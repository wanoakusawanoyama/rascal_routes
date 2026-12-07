document.addEventListener('DOMContentLoaded', () => {

    // 画像関連の要素を取得
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');
    const previewImage = document.getElementById('preview-image');

    // 対象の要素がなければ処理を終了
    if (!imageInput || !imagePreview || !previewImage) {
        return;
    }

    // プレビューの案内文
    const previewText = imagePreview.querySelector('p');

    // 許可する画像形式
    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    // 最大ファイル容量（5MB）
    const maxSize = 5 * 1024 * 1024;

    // プレビュー用URL
    let previewUrl = null;

    // プレビューを初期状態に戻す
    function resetPreview() {

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        previewImage.removeAttribute('src');
        previewImage.hidden = true;
        previewText.hidden = false;

    }

    // 画像ファイルが選択されたとき
    imageInput.addEventListener('change', () => {

        resetPreview();

        const file = imageInput.files[0];

        // ファイルが選択されていない場合
        if (!file) {
            return;
        }

        // ファイル形式のチェック
        if (!allowedTypes.includes(file.type)) {

            alert('JPEG・PNG・WebP形式の画像を選択してください。');
            imageInput.value = '';
            return;

        }

        // ファイル容量のチェック
        if (file.size > maxSize) {

            alert('画像の容量は5MB以内にしてください。');
            imageInput.value = '';
            return;

        }

        // プレビュー用URLを生成
        previewUrl = URL.createObjectURL(file);

        // 画像を表示
        previewImage.src = previewUrl;
        previewImage.hidden = false;
        previewText.hidden = true;

    });

    // 画像を読み込めなかった場合
    previewImage.addEventListener('error', () => {

        resetPreview();
        imageInput.value = '';

        alert('画像を読み込めませんでした。');

    });

});