<?php

require "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    if ($username != "" && $_POST["password"] != "") {

        $sql = "INSERT INTO users(username,password)
                VALUES(:username,:password)";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(":username", $username);
        $stmt->bindValue(":password", $password);

        try {

            $stmt->execute();

            // 登録完了後、ログイン画面へ
            header("Location: login.php?registered=1");
            exit();

        } catch (PDOException $e) {

            $message = "このユーザー名は既に使用されています。";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="ja">

<head>
<meta charset="UTF-8">
<title>新規登録</title>
</head>

<body>

<h1>新規登録</h1>

<p style="color:red;">
<?php echo $message; ?>
</p>

<form method="post">

<p>ユーザー名</p>
<input type="text" name="username" required>

<p>パスワード</p>
<input type="password" name="password" required>

<br><br>

<button type="submit">
登録
</button>

</form>

<hr>

<p>すでにアカウントをお持ちですか？</p>

<a href="login.php">
<button type="button">
ログインはこちら
</button>
</a>

</body>
</html>