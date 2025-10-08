<?php ob_start();
session_start();
?>

<?php
$title = "Danh sách sản phẩm Vegefoods";
include "includes/db_vegefoods.inc";
?>

<!-- Single Page Header start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Sản phẩm</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
        <li class="breadcrumb-item active text-white">Sản phẩm</li>
    </ol>
</div>
<!-- Single Page Header End -->

<!-- Danh sách sản phẩm Start-->
<div class="container-fluid fruite py-5">
    <?php include "danhsachsanpham.php"; ?>
</div>
<!-- Danh sách sản phẩm End-->

<!-- Back to Top -->
<a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top"><i
        class="fa fa-arrow-up"></i></a>
<?php
$content = ob_get_clean();
include "includes/Layoutvegefoods.php";
?>