<?php
session_start();
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT
            posts.id,
            posts.user_id,
            posts.content,
            posts.created_at,
            users.username
        FROM posts
        JOIN users
            ON posts.user_id = users.id
        ORDER BY posts.created_at DESC";

$stmt = $pdo->query($sql);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>My SNS</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>My SNS</h1>
</header>

<div class="container">

    <p>
        こんにちは、
        <strong><?= htmlspecialchars($_SESSION["username"]) ?></strong>
        さん
    </p>

    <button onclick="location.href='profile.php?id=<?= $_SESSION["user_id"] ?>'">
        プロフィール
    </button>

    <button onclick="location.href='post.php'">
        投稿する
    </button>

    <button onclick="location.href='logout.php'">
        ログアウト
    </button>

    <hr>

    <h2>タイムライン</h2>

    <?php foreach ($posts as $post): ?>

        <?php

        // この投稿のいいね数
        $sql = "SELECT COUNT(*) FROM likes WHERE post_id = :post_id";
        $stmtLike = $pdo->prepare($sql);
        $stmtLike->bindValue(":post_id", $post["id"], PDO::PARAM_INT);
        $stmtLike->execute();
        $likeCount = $stmtLike->fetchColumn();

        // 自分がいいね済みか
        $sql = "SELECT *
                FROM likes
                WHERE user_id = :user_id
                AND post_id = :post_id";

        $stmtLike = $pdo->prepare($sql);
        $stmtLike->bindValue(":user_id", $_SESSION["user_id"], PDO::PARAM_INT);
        $stmtLike->bindValue(":post_id", $post["id"], PDO::PARAM_INT);
        $stmtLike->execute();

        $liked = $stmtLike->rowCount() > 0;

        ?>

        <div class="post">

            <a href="profile.php?id=<?= $post["user_id"] ?>">
                <?= htmlspecialchars($post["username"]) ?>
            </a>

            <p>
                <?= nl2br(htmlspecialchars($post["content"])) ?>
            </p>

            <small>
                <?= $post["created_at"] ?>
            </small>

            <br><br>

            <a href="like.php?id=<?= $post["id"] ?>">

                <?php if ($liked): ?>

                    ❤️ いいね済み

                <?php else: ?>

                    🤍 いいね

                <?php endif; ?>

            </a>

            （<?= $likeCount ?>）

            <br><br>

            <?php if ($post["user_id"] == $_SESSION["user_id"]): ?>

                <a href="delete.php?id=<?= $post["id"] ?>"
                   onclick="return confirm('この投稿を削除しますか？');">

                    削除

                </a>

            <?php endif; ?>

        </div>

    <?php endforeach; ?>

</div>

</body>
</html>