<?php
session_start();

// Xóa tất cả các biến session
$_SESSION = array();

// Nếu muốn xóa cả session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hủy session
session_destroy();

// Chuyển hướng người dùng đến trang chủ
header('Location: index.php');
exit();
?>