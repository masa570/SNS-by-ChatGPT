<?php
session_start();
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$post_id = (int)$_POST["post_id"];
$content = trim($_POST["content"]);

if ($content == "") {
    header("Location: index.php");
    exit();
}

$sql = "INSERT INTO comments(post_id, user_id, content)
        VALUES(:post_id, :user_id, :content)";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(":post_id", $post_id, PDO::PARAM_INT);
$stmt->bindValue(":user_id", $_SESSION["user_id"], PDO::PARAM_INT);
$stmt->bindValue(":content", $content);

$stmt->execute();

header("Location: index.php");
exit();