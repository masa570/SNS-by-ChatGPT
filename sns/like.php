<?php
session_start();
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$post_id = (int)$_GET["id"];
$user_id = $_SESSION["user_id"];

// すでにいいねしているか確認
$sql = "SELECT *
        FROM likes
        WHERE user_id = :user_id
        AND post_id = :post_id";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(":user_id", $user_id, PDO::PARAM_INT);
$stmt->bindValue(":post_id", $post_id, PDO::PARAM_INT);

$stmt->execute();

if ($stmt->rowCount() > 0) {

    // いいね解除
    $sql = "DELETE FROM likes
            WHERE user_id = :user_id
            AND post_id = :post_id";

} else {

    // いいね追加
    $sql = "INSERT INTO likes(user_id, post_id)
            VALUES(:user_id, :post_id)";
}

$stmt = $pdo->prepare($sql);

$stmt->bindValue(":user_id", $user_id, PDO::PARAM_INT);
$stmt->bindValue(":post_id", $post_id, PDO::PARAM_INT);

$stmt->execute();

header("Location: index.php");
exit();