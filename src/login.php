<?php
session_start();
require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    $stmt = $conn->prepare(
        "SELECT id, username, password FROM users WHERE username = ?"
    );
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // 仅用于本地教学靶场：数据库内是明文测试密码
    if ($user && $password === $user["password"]) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];

        header("Location: vulnerable_profile.php?id=" . $user["id"]);
        exit;
    }

    $error = "用户名或密码错误。";
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>IDOR Lab - 登录</title>
</head>
<body>
    <h2>IDOR Lab 登录</h2>

    <?php if ($error): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="post">
        <p>
            <label>用户名：</label>
            <input type="text" name="username" required>
        </p>

        <p>
            <label>密码：</label>
            <input type="password" name="password" required>
        </p>

        <button type="submit">登录</button>
    </form>

    <p>测试账号：alice / alice123</p>
    <p>测试账号：bob / bob123</p>
</body>
</html>