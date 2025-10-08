<?php
include 'includes/db_vegefoods.inc';

// Kiểm tra xem người dùng đã đăng nhập hay chưa
$is_logged_in = isset($_SESSION['user_id']);
$user_name = '';

if ($is_logged_in) {
    // Lấy thông tin người dùng từ cơ sở dữ liệu
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT HoTen FROM nguoidung WHERE MaNguoiDung = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $user_name = $row['HoTen'];
    }
    $stmt->close();
}
?>

<a href="#" class="my-auto">
    <?php if ($is_logged_in): ?>
        <div class="dropdown">
            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user fa-2x"></i> Xin chào, <?php echo htmlspecialchars($user_name); ?>
            </a>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                <li><a class="dropdown-item" href="logout.php">Đăng xuất</a></li>
                <li><a class="dropdown-item" href="donhang.php">Đơn hàng</a></li>
            </ul>
        </div>
    <?php else: ?>
        <a href="registerorlogin.php" class="my-auto">
            <i class="fas fa-user fa-2x"></i>
        </a>
    <?php endif; ?>
</a>

<?php
$conn->close();
?>