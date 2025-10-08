<?php
ob_start();
session_start();
?>

<?php
$title = "Chi tiết Sản Phẩm Vegefoods";
include "includes/db_vegefoods.inc";
?>

<!-- Single Page Header start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Thanh toán hóa đơn</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
        <li class="breadcrumb-item">Thông tin</a></li>
        <li class="breadcrumb-item active text-white">Thanh toán hóa đơn</li>
    </ol>
</div>
<!-- Single Page Header End -->

<!-- Checkout Page Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <h1 class="mb-4">Chi tiết hóa đơn</h1>
        <form action="#" method="post">
            <div class="row g-5">
                <?php include "thongtinkhachhang.php"; ?>
                <?php include "sanphamthanhtoan.php"; ?>
            </div>
            <div class="row g-4 text-center align-items-center justify-content-center pt-4">
                <button type="submit" name="submit" class="btn border-secondary py-3 px-4 text-uppercase w-100 text-primary">Thanh toán</button>
            </div>
        </form>
    </div>
</div>
<!-- Checkout Page End -->
<?php
$content = ob_get_clean();
include "includes/Layoutvegefoods.php";

if (isset($_POST['submit'])) {
    include 'xulythanhtoan.php';
}
?>