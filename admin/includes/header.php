<?php

// 管理画面の階層に応じたパス
$admin_path = $admin_path ?? '';

?>

<!-- 管理画面共通ヘッダー -->
<header class="admin-header">

    <div class="admin-header-inner">

        <a href="<?= $admin_path ?>index.php"
            class="admin-header-logo">
            RASCAL ROUTES
        </a>

        <!-- ログアウトフォーム -->
        <form action="<?= $admin_path ?>logout.php"
              method="post"
              class="admin-logout-form">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars(
                       $csrf_token,
                       ENT_QUOTES,
                       'UTF-8'
                   ) ?>">

            <button type="submit" class="admin-logout-button">
                ログアウト
            </button>

        </form>

    </div>

</header>