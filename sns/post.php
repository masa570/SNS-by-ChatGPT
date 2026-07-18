<?php
session_start();
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $content = trim($_POST["content"]);

    if ($content != "") {

        $sql = "INSERT INTO posts(user_id, content)
                VALUES(:user_id, :content)";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(":user_id", $_SESSION["user_id"]);
        $stmt->bindValue(":content", $content);

        $stmt->execute();

        header("Location: index.php");
        exit();

    } else {

        $message = "投稿内容を入力してください。";

    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>投稿</title>
</head>

<body>

<h1>投稿する</h1>

<p style="color:red;">
<?= $message ?>
</p>

<form method="post">

<textarea
name="content"
rows="6"
cols="50"
placeholder="今何してる？"
required></textarea>

<br><br>

<button type="submit">
投稿
</button>

</form>

<br>

<a href="index.php">← ホームへ戻る</a>

</body>
</html>