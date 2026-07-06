<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

$profile_id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
$current_user_id = intval($_SESSION["user_id"]);
$profile = null;

if ($profile_id > 0) {
    $stmt = $conn->prepare(
        "SELECT
            p.id,
            p.user_id,
            p.full_name,
            p.email,
            p.phone,
            p.address,
            p.order_no,
            u.username
        FROM profiles p
        INNER JOIN users u ON p.user_id = u.id
        WHERE p.id = ? AND p.user_id = ?"
    );

    $stmt->bind_param("ii", $profile_id, $current_user_id);
    $stmt->execute();

    $stmt->bind_result(
        $id,
        $user_id,
        $full_name,
        $email,
        $phone,
        $address,
        $order_no,
        $owner_username
    );

    if ($stmt->fetch()) {
        $profile = array(
            "id" => $id,
            "user_id" => $user_id,
            "full_name" => $full_name,
            "email" => $email,
            "phone" => $phone,
            "address" => $address,
            "order_no" => $order_no,
            "owner_username" => $owner_username
        );
    }

    $stmt->close();
}

if (!$profile) {
    header("HTTP/1.1 403 Forbidden");
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>IDOR Lab - 修复后页面</title>
</head>
<body>
    <h2>IDOR Lab：个人资料（修复后）</h2>

    <p>
        当前登录用户：
        <strong><?php echo e($_SESSION["username"]); ?></strong>
    </p>

    <?php if ($profile): ?>
        <hr>

        <p>资料所属用户：<?php echo e($profile["owner_username"]); ?></p>
        <p>姓名：<?php echo e($profile["full_name"]); ?></p>
        <p>邮箱：<?php echo e($profile["email"]); ?></p>
        <p>手机号：<?php echo e($profile["phone"]); ?></p>
        <p>地址：<?php echo e($profile["address"]); ?></p>
        <p>订单号：<?php echo e($profile["order_no"]); ?></p>

    <?php else: ?>
        <p style="color: red;">403 Forbidden：无权访问该资料。</p>
    <?php endif; ?>

    <hr>
    <p>请求资源 ID：<?php echo $profile_id; ?></p>
</body>
</html>