<?php
session_start();
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $display=$_POST["display_name"];

    $bio=$_POST["bio"];

    $sql="UPDATE users
          SET display_name=:display,
              bio=:bio
          WHERE id=:id";

    $stmt=$pdo->prepare($sql);

    $stmt->bindValue(":display",$display);

    $stmt->bindValue(":bio",$bio);

    $stmt->bindValue(":id",$_SESSION["user_id"]);

    $stmt->execute();

    header("Location:profile.php");

    exit();

}

$sql="SELECT * FROM users WHERE id=:id";

$stmt=$pdo->prepare($sql);

$stmt->bindValue(":id",$_SESSION["user_id"]);

$stmt->execute();

$user=$stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="ja">

<head>

<meta charset="UTF-8">

<title>プロフィール編集</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

<h1>プロフィール編集</h1>

</header>

<div class="container">

<form method="post">

<p>表示名</p>

<input
type="text"
name="display_name"
value="<?= htmlspecialchars($user["display_name"]) ?>">

<p>自己紹介</p>

<textarea
name="bio"
rows="6"><?= htmlspecialchars($user["bio"]) ?></textarea>

<br><br>

<button>

保存

</button>

</form>

<br>

<button onclick="location.href='profile.php'">

戻る

</button>

</div>

</body>

</html>