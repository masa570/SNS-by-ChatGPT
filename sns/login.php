<?php
session_start();
require "config.php";

$message = "";
if (isset($_GET["registered"])) {
    $message = "登録が完了しました。ログインしてください。";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(":username", $username);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];

        header("Location: index.php");
        exit();

    } else {

        $message = "ユーザー名またはパスワードが違います。";

    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>ログイン</title>
</head>
<body>

<h1>ログイン</h1>

<p><?php echo $message; ?></p>

<form method="post">

<input
type="text"
name="username"
placeholder="ユーザー名"
required>

<br><br>

<input
type="password"
name="password"
placeholder="パスワード"
required>

<br><br>

<button type="submit">
ログイン
</button>

</form>

<p><a href="register.php">新規登録はこちら</a></p>

</body>
</html>