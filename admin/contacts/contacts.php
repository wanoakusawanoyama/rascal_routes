<?php

require_once __DIR__ . '/../includes/auth.php';

require_once __DIR__ . '/../includes/csrf.php';

require_once __DIR__ . '/../../includes/db.php';

$admin_path = '../';

// CSRFトークンの取得
$csrf_token = generate_csrf_token();

function contact_h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$contacts = $pdo->query("SELECT id, name, message, is_read, created_at FROM contacts ORDER BY created_at DESC, id DESC")->fetchAll();
?>


<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>旅行相談室管理｜RASCAL ROUTES 管理画面</title>
   <link rel="stylesheet" href="../css/admin.css">
   <link rel="stylesheet" href="../css/pages/contacts.css">
</head>

<body class="admin-contacts-page">

    <?php include __DIR__ . '/../includes/header.php'; ?>

        <main class="admin-main">
            <section class="admin-contacts-section">

                <div class="admin-back">
                    <a href="../index.php">← 管理画面トップへ戻る</a>
                </div>
                <h1>旅行相談室管理</h1>

                <?php if (!$contacts): ?>
                    <p class="contacts-empty">ご相談･お問い合わせはありません。</p>
                <?php else: ?>

                <div class="contacts-table-wrap">
                    <table class="contacts-table">
                        <thead>
                            <tr>
                                <th scope="col">受信日時</th>
                                <th scope="col">お名前</th>
                                <th scope="col">ご相談内容（概要）</th>
                                <th scope="col">状態</th>
                                <th scope="col">操作</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($contacts as $contact): ?>
                                <tr>
                                    <td class="contacts-date">
                                        <?= contact_h(date('Y.m.d H:i', strtotime($contact['created_at']))) ?>
                                    </td>
                                    <td class="contacts-name">
                                        <?= contact_h($contact['name']) ?>
                                    </td>
                                    <td class="contacts-summary">
                                        <?= contact_h(mb_strimwidth(preg_replace('/\s+/u', ' ', $contact['message']), 0, 80, '…', 'UTF-8')) ?>
                                    </td>
                                    <td class="contacts-state">
                                        <span class="contacts-status
                                            <?= $contact['is_read'] ? 'is-read' : 'is-unread' ?>">
                                            <?= $contact['is_read'] ? '既読' : '未読' ?>
                                        </span>
                                    </td>
                                    <td class="contacts-operation">
                                       <a class="contacts-button"
                                            href="contacts_detail.php?id=<?= (int)$contact['id'] ?>">
                                            詳細
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php endif; ?>
            </section>
        </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
