<?php

// アクセス元のIPアドレスを取得
function get_client_ip(): string {

    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';

}


// 回数を確認し、制限内であれば1回分を記録
function consume_rate_limit(
    PDO $pdo,
    string $action,
    int $max_attempts,
    int $window_seconds
): bool {

    $ip = get_client_ip();

    $pdo->beginTransaction();

    try {

        // 初回アクセスの場合はレコードを作成
        $stmt = $pdo->prepare("
            INSERT INTO rate_limits
                (action, ip_address, attempt_count, window_started_at)
            VALUES
                (:action, :ip, 0, NOW())
            ON DUPLICATE KEY UPDATE id = id
        ");

        $stmt->execute([
            ':action' => $action,
            ':ip' => $ip
        ]);

        // 現在の記録を取得・ロック
        $stmt = $pdo->prepare("
            SELECT id, attempt_count,
                TIMESTAMPDIFF(
                    SECOND, window_started_at, NOW()
                ) AS elapsed
            FROM rate_limits
            WHERE action = :action
              AND ip_address = :ip
            FOR UPDATE
        ");

        $stmt->execute([
            ':action' => $action,
            ':ip' => $ip
        ]);

        $record = $stmt->fetch(PDO::FETCH_ASSOC);

        // 制限時間が経過していれば回数をリセット
        if ((int)$record['elapsed'] >= $window_seconds) {

            $stmt = $pdo->prepare("
                UPDATE rate_limits
                SET attempt_count = 1,
                    window_started_at = NOW()
                WHERE id = :id
            ");

        // 上限に達している場合は拒否
        } elseif ((int)$record['attempt_count'] >= $max_attempts) {

            $pdo->commit();

            return false;

        // 制限内であれば回数を加算
        } else {

            $stmt = $pdo->prepare("
                UPDATE rate_limits
                SET attempt_count = attempt_count + 1
                WHERE id = :id
            ");

        }

        $stmt->execute([
            ':id' => $record['id']
        ]);

        $pdo->commit();

        return true;

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;

    }

}


// 回数制限の記録をリセット
function reset_rate_limit(PDO $pdo, string $action): void {

    $stmt = $pdo->prepare("
        DELETE FROM rate_limits
        WHERE action = :action
          AND ip_address = :ip
    ");

    $stmt->execute([
        ':action' => $action,
        ':ip' => get_client_ip()
    ]);

}


// 24時間以上経過した古い記録を削除
function cleanup_rate_limits(PDO $pdo): void {

    $pdo->exec("
        DELETE FROM rate_limits
        WHERE window_started_at < NOW() - INTERVAL 1 DAY
    ");

}