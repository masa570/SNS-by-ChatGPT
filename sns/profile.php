<?php
session_start();
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// 表示するプロフィールのユーザーID
if (isset($_GET["id"])) {
    $user_id = (int)$_GET["id"];
} else {
    $user_id = $_SESSION["user_id"];
}

// ユーザー情報を取得
$sql = "SELECT * FROM users WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(":id", $user_id, PDO::PARAM_INT);
$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// ユーザーが存在しない場合
if (!$user) {
    die("ユーザーが見つかりません。");
}

// このユーザーの投稿一覧を取得
$sql = "SELECT *
        FROM posts
        WHERE user_id = :id
        ORDER BY created_at DESC";

$stmtPosts = $pdo->prepare($sql);
$stmtPosts->bindValue(":id", $user_id, PDO::PARAM_INT);
$stmtPosts->execute();

$posts = $stmtPosts->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">

<head>

<meta charset="UTF-8">

<title>プロフィール</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

<h1>プロフィール</h1>

</header>

<div class="container">

<h2>

<?= htmlspecialchars($user["display_name"] ?: $user["username"]) ?>

</h2>

<p>

<strong>ユーザー名</strong><br>

<?= htmlspecialchars($user["username"]) ?>

</p>

<p>

<strong>自己紹介</strong>

</p>

<p>

<?= nl2br(htmlspecialchars($user["bio"] ?: "自己紹介はありません")) ?>

</p>

<br>

<?php if ($user["id"] == $_SESSION["user_id"]): ?>

<button onclick="location.href='edit_profile.php'">

プロフィール編集

</button>

<?php endif; ?>

<button onclick="location.href='index.php'">

ホーム

</button>

<hr>

<h2>投稿</h2>

<?php if (count($posts) == 0): ?>

<p>まだ投稿はありません。</p>

<?php else: ?>

<?php foreach ($posts as $post): ?>

<div class="post">

<p>

<?= nl2br(htmlspecialchars($post["content"])) ?>

</p>

<small>

<?= $post["created_at"] ?>

</small>

</div>

<?php endforeach; ?>

<?php endif; ?>

</div>

</body>

</html>