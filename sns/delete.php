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

$id = (int)$_GET["id"];

$sql = "DELETE FROM posts
        WHERE id = :id
        AND user_id = :user_id";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(":id", $id, PDO::PARAM_INT);
$stmt->bindValue(":user_id", $_SESSION["user_id"], PDO::PARAM_INT);

$stmt->execute();

header("Location: index.php");
exit();