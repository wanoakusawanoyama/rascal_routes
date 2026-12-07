<?php

require_once __DIR__ . '/../includes/auth.php';

require_once __DIR__ . '/../includes/csrf.php';

require_once __DIR__ . '/../../includes/db.php';

$admin_path = '../';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: contacts.php'); exit; }

if (!is_string($_POST['csrf_token'] ?? null) || !verify_csrf_token($_POST['csrf_token'])) {
    http_response_code(403); exit('不正なリクエストです。');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if (!$id) {
    http_response_code(400); exit('不正なIDです。'); }
    try {
        $stmt = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
        $stmt->execute([':id' => $id]);
}
catch (Exception $e) {
    error_log($e->getMessage()); http_response_code(500); exit('削除に失敗しました。');
}

header('Location: contacts.php', true, 303); exit;
