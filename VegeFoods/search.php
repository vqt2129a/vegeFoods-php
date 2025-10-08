<?php
ob_start();
session_start();
include "includes/db_vegefoods.inc";

// Kiểm tra xem từ khóa có được gửi không
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

// Truy vấn cơ sở dữ liệu để tìm kiếm sản phẩm theo từ khóa
$products = [];
if ($keyword) {
    $sql = "SELECT * FROM sanpham WHERE TenSanPham LIKE ?";
    $stmt = $conn->prepare($sql);
    $searchTerm = "%" . $keyword . "%";
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Lấy danh sách các loại sản phẩm
$categories = [];
$sql_categories = "SELECT * FROM loaisanpham";
$result_categories = $conn->query($sql_categories);
while ($row = $result_categories->fetch_assoc()) {
    $categories[$row['MaLoaiSanPham']] = $row['TenLoaiSanPham'];
}

?>

<style>
    .tab-class {
        margin-top: 150px;
    }

    .fruite-img {
        display: block;
        /* Đảm bảo thẻ <a> bao quanh toàn bộ hình ảnh */
        overflow: hidden;
        /* Ẩn phần hình ảnh vượt ra ngoài khung */
        text-decoration: none;
        /* Loại bỏ gạch chân của liên kết */
    }

    .fruite-img img {
        width: 100%;
        /* Đảm bảo hình ảnh chiếm toàn bộ chiều rộng của thẻ <a> */
        height: 250px;
        /* Đảm bảo tỷ lệ khung hình của hình ảnh */
        display: block;
        /* Loại bỏ khoảng trắng dưới hình ảnh */
        object-fit: cover;
        /* Đảm bảo hình ảnh không bị méo */
    }

    .product-description {
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .nav-item a {
        text-decoration: none;
    }
</style>
<div class="container py-5">
    <div class="tab-class text-center">
        <div class="row g-4">
            <div class="col-lg-4 text-start">
                <h1>Kết quả tìm kiếm cho '<?php echo htmlspecialchars($keyword); ?>'</h1>
            </div>
            <div class="col-lg-8 text-end">
                <ul class="nav nav-pills d-inline-flex text-center mb-5">
                    <li class="nav-item">
                        <a class="d-flex m-2 py-2 bg-light rounded-pill active" data-bs-toggle="pill" href="#tab-all">
                            <span class="text-dark" style="width: 130px;">Tất cả sản phẩm</span>
                        </a>
                    </li>
                    <?php foreach ($categories as $category_id => $category_name): ?>
                        <li class="nav-item">
                            <a class="d-flex py-2 m-2 bg-light rounded-pill" data-bs-toggle="pill"
                                href="#tab-<?php echo $category_id; ?>">
                                <span class="text-dark" style="width: 130px;"><?php echo $category_name; ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
    <div class="tab-content">
        <div id="tab-all" class="tab-pane fade show p-0 active">
            <div class="row g-4">
                <?php
                $total_products = count($products);
                $products_per_page = 8;
                $total_pages = ceil($total_products / $products_per_page);
                $current_page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
                $start_index = ($current_page - 1) * $products_per_page;
                $end_index = min($start_index + $products_per_page, $total_products);

                for ($i = $start_index; $i < $end_index; $i++):
                    $product = $products[$i];
                    ?>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="rounded position-relative fruite-item">
                            <a href="chitietsanpham.php?id=<?php echo $product['MaSanPham']; ?>" class="fruite-img">
                                <img src="img/<?php echo $product['hinhanh']; ?>" class="img-fluid w-100 rounded-top"
                                    alt="">
                            </a>
                            <div class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                                style="top: 10px; left: 10px;">
                                <?php echo $categories[$product['MaLoaiSanPham']]; ?>
                            </div>
                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                <a href="chitietsanpham.php?id=<?php echo $product['MaSanPham']; ?>">
                                    <h4><?php echo $product['TenSanPham']; ?></h4>
                                </a>
                                <p class="product-description"><?php echo $product['MoTa']; ?></p>
                                <div class="d-flex justify-content-between flex-lg-wrap">
                                    <p class="text-dark fs-5 fw-bold mb-0"><?php echo $product['Gia']; ?> / kg</p>
                                    <a href="themvaogiohang.php?id=<?php echo $product['MaSanPham']; ?>"
                                        class="btn border border-secondary rounded-pill px-3 text-primary">
                                        <i class="fa fa-shopping-bag me-2 text-primary"></i> Thêm vào giỏ
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
            <div class="d-flex justify-content-center mt-4">
                <div class="pagination">
                    <?php for ($page = 1; $page <= $total_pages; $page++): ?>
                        <a href="?keyword=<?php echo urlencode($keyword); ?>&page=<?php echo $page; ?>"
                            class="btn btn-secondary mx-1"><?php echo $page; ?></a>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
        <?php foreach ($categories as $category_id => $category_name): ?>
            <div id="tab-<?php echo $category_id; ?>" class="tab-pane fade p-0">
                <div class="row g-4">
                    <?php
                    $category_products = array_filter($products, function ($product) use ($category_id) {
                        return $product['MaLoaiSanPham'] == $category_id;
                    });
                    $total_category_products = count($category_products);
                    $total_category_pages = ceil($total_category_products / $products_per_page);
                    $category_start_index = ($current_page - 1) * $products_per_page;
                    $category_end_index = min($category_start_index + $products_per_page, $total_category_products);
                    $category_products = array_slice($category_products, $category_start_index, $products_per_page);

                    foreach ($category_products as $product):
                        ?>
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="rounded position-relative fruite-item">
                                <a href="chitietsanpham.php?id=<?php echo $product['MaSanPham']; ?>" class="fruite-img">
                                    <img src="img/<?php echo $product['hinhanh']; ?>" class="img-fluid w-100 rounded-top"
                                        alt="">
                                </a>
                                <div class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                                    style="top: 10px; left: 10px;">
                                    <?php echo $categories[$product['MaLoaiSanPham']]; ?>
                                </div>
                                <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                    <a href="chitietsanpham.php?id=<?php echo $product['MaSanPham']; ?>">
                                        <h4><?php echo $product['TenSanPham']; ?></h4>
                                    </a>
                                    <p class="product-description"><?php echo $product['MoTa']; ?></p>
                                    <div class="d-flex justify-content-between flex-lg-wrap">
                                        <p class="text-dark fs-5 fw-bold mb-0"><?php echo $product['Gia']; ?> / kg</p>
                                        <a href="themvaogiohang.php?id=<?php echo $product['MaSanPham']; ?>"
                                            class="btn border border-secondary rounded-pill px-3 text-primary">
                                            <i class="fa fa-shopping-bag me-2 text-primary"></i> Thêm vào giỏ
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="d-flex justify-content-center mt-4">
                    <div class="pagination">
                        <?php for ($page = 1; $page <= $total_category_pages; $page++): ?>
                            <a href="?keyword=<?php echo urlencode($keyword); ?>&page=<?php echo $page; ?>"
                                class="btn btn-secondary mx-1"><?php echo $page; ?></a>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>


<?php
$content = ob_get_clean();
include "includes/Layoutvegefoods.php";
?>