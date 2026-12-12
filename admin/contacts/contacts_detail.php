<?php
require_once __DIR__ . '/../includes/auth.php';

require_once __DIR__ . '/../includes/csrf.php';

require_once __DIR__ . '/../../includes/db.php';

$admin_path = '../';

function contact_h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if (!$id) { http_response_code(400); exit('不正なIDです。'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!is_string($_POST['csrf_token'] ?? null) || !verify_csrf_token($_POST['csrf_token'])) {
    http_response_code(403); exit('不正なリクエストです。');
    }

    if (($_POST['action'] ?? '') !== 'unread') { http_response_code(400); exit('不正な操作です。'); }

    $stmt = $pdo->prepare('UPDATE contacts SET is_read = 0 WHERE id = :id');
    $stmt->execute([':id' => $id]);
    header('Location: contacts.php', true, 303); exit;
}

$stmt = $pdo->prepare('SELECT id, name, email, message, travel_details, is_read, created_at FROM contacts WHERE id = :id');

$stmt->execute([':id' => $id]);

$contact = $stmt->fetch();

if (!$contact) { http_response_code(404); exit('お問い合わせが見つかりません。'); }

if (!$contact['is_read']) {
    $stmt = $pdo->prepare('UPDATE contacts SET is_read = 1 WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

$csrf_token = generate_csrf_token();

?>


<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ご相談･お問い合わせ詳細｜RASCAL ROUTES 管理画面</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/pages/contacts.css">
</head>

<body class="admin-contacts-page">

    <?php include __DIR__ . '/../includes/header.php'; ?>

        <main class="admin-main">
            <section class="admin-contacts-section">
                <div class="admin-back">
                    <a href="contacts.php">← ご相談･お問い合わせ一覧へ戻る</a>
                </div>

                <h1>ご相談･お問い合わせ詳細</h1>

                <div class="contacts-detail-card">
                    <table class="contacts-detail-table">
                        <tbody>
                            <tr>
                                <th scope="row">受信日時</th>
                                <td><?= contact_h(date('Y.m.d H:i', strtotime($contact['created_at']))) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">お名前</th>
                                <td><?= contact_h($contact['name']) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">メールアドレス</th>
                                <td><?= contact_h($contact['email']) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">ご相談･お問い合わせ内容</th>
                                <td class="contacts-message"><?= contact_h($contact['message']) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">旅行に関する詳細</th>
                                <td class="contacts-message"><?= contact_h($contact['travel_details'] ?: '―') ?></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="contacts-detail-actions">
                        <a class="contacts-button" href="contacts.php">一覧へ戻る</a>

                        <form action="contacts_detail.php?id=<?= $id ?>" method="post">
                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= contact_h($csrf_token) ?>"
                            >
                            <input
                                type="hidden"
                                name="action"
                                value="unread"
                            >
                            <button class="contacts-button contacts-secondary" type="submit">未読に戻す</button>
                        </form>

                        <form
                            action="contacts_delete.php"
                            method="post"
                            onsubmit="return confirm('このお問い合わせを削除しますか？\n削除すると元に戻せません。');">
                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= contact_h($csrf_token) ?>"
                            >
                            <input
                                type="hidden"
                                name="id"
                                value="<?= $id ?>"
                            >
                            <button class="contacts-button contacts-danger" type="submit">削除する</button>
                        </form>
                    </div>
                </div>
            </section>
        </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
