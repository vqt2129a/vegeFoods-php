<?php
include "includes/db_vegefoods.inc";

// Nhận tham số MaSanPham từ URL
$maSanPham = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Lấy thông tin người dùng từ session
$maNguoiDung = $_SESSION['user_id'] ?? 0;
$tenNguoiDung = '';
$emailNguoiDung = '';

$loggedIn = $maNguoiDung != 0;

if ($maNguoiDung > 0) {
    // Truy vấn thông tin người dùng từ cơ sở dữ liệu
    $sql_user = "SELECT HoTen, Email FROM nguoidung WHERE MaNguoiDung = ?";
    $stmt = $conn->prepare($sql_user);
    $stmt->bind_param("i", $maNguoiDung);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $tenNguoiDung = $user['HoTen'];
        $emailNguoiDung = $user['Email'];
    }
}

// Xử lý dữ liệu form khi người dùng gửi form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten = $tenNguoiDung;
    $email = $emailNguoiDung;
    $review = $_POST['review'] ?? '';
    $rate = $_POST['rate'] ?? 0;
    $maSanPham = $_POST['maSanPham'] ?? 0; // Lấy mã sản phẩm từ trường ẩn

    // Thêm đánh giá vào cơ sở dữ liệu
    $sql_insert = "INSERT INTO feedback (HoTen, Email, Review, Rate, MaSanPham, MaNguoiDung, NgayFeedback) VALUES (?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql_insert);
    $stmt->bind_param("sssiii", $ten, $email, $review, $rate, $maSanPham, $maNguoiDung);
    $stmt->execute();
    $stmt->close();
}

// Truy vấn thông tin sản phẩm hiện tại
$sql_sanpham = "SELECT * FROM sanpham WHERE MaSanPham = $maSanPham";
$result_sanpham = $conn->query($sql_sanpham);

if ($result_sanpham->num_rows > 0) {
    $row_sanpham = $result_sanpham->fetch_assoc();
    $maLoaiSanPham = $row_sanpham['MaLoaiSanPham'];
} else {
    // Nếu không tìm thấy sản phẩm, hiển thị sản phẩm mặc định từ danh sách rau củ quả
    $maLoaiSanPham = 2; // Mã loại sản phẩm rau củ quả
    $sql_sanpham = "SELECT * FROM sanpham WHERE MaLoaiSanPham = $maLoaiSanPham LIMIT 1";
    $result_sanpham = $conn->query($sql_sanpham);
    if ($result_sanpham->num_rows > 0) {
        $row_sanpham = $result_sanpham->fetch_assoc();
        $maSanPham = $row_sanpham['MaSanPham'];
    } else {
        // Xử lý khi không có sản phẩm nào trong danh sách rau củ quả
        $maSanPham = 2; // Giá trị mặc định nếu không có sản phẩm nào
    }
}

// Truy vấn tên loại sản phẩm
$sql_tenloaisanpham = "SELECT TenLoaiSanPham FROM loaisanpham WHERE MaLoaiSanPham = $maLoaiSanPham";
$result_tenloaisanpham = $conn->query($sql_tenloaisanpham);

if ($result_tenloaisanpham->num_rows > 0) {
    $row_tenloaisanpham = $result_tenloaisanpham->fetch_assoc();
    $TenLoaiSanPham = $row_tenloaisanpham['TenLoaiSanPham'];
} else {
    $TenLoaiSanPham = "Unknown"; // Giá trị mặc định nếu không tìm thấy tên loại sản phẩm
}

// Truy vấn đánh giá sản phẩm từ bảng feedback
$sql_reviews = "SELECT * FROM feedback WHERE MaSanPham = $maSanPham";
$result_reviews = $conn->query($sql_reviews);
$reviews = [];
if ($result_reviews->num_rows > 0) {
    while ($row = $result_reviews->fetch_assoc()) {
        $reviews[] = $row;
    }
}

// Lấy hình ảnh chính từ bảng sanpham
$main_image_query = "SELECT hinhanh FROM sanpham WHERE MaSanPham = '$maSanPham'";
$main_image_result = $conn->query($main_image_query);
$main_image = $main_image_result->fetch_assoc();

// Lấy các hình ảnh bổ sung từ bảng hinhanhsanpham
$additional_images_query = "SELECT HinhAnh FROM hinhanhsanpham WHERE MaSanPham = '$maSanPham'";
$additional_images_result = $conn->query($additional_images_query);

// Truy vấn đánh giá sản phẩm từ bảng feedback
$sql_reviews = "SELECT Rate FROM feedback WHERE MaSanPham = $maSanPham";
$result_reviews = mysqli_query($conn, $sql_reviews);

$total_reviews = mysqli_num_rows($result_reviews);
$total_rate = 0;

//Tính trung bình đánh giá
if ($total_reviews > 0) {
    while ($row = mysqli_fetch_assoc($result_reviews)) {
        $total_rate += $row['Rate'];
    }
    $average_rate = $total_rate / $total_reviews;
} else {
    $average_rate = 5; // Mặc định là 5 sao nếu không có đánh giá nào
}

// Làm tròn số sao trung bình
$average_rate = round($average_rate);
?>

<style>
    .img-mota img {
        display: block;
        width: 100%;
        height: 400px;
        object-fit: cover;
    }

    .rating {
        direction: rtl;
        display: inline-flex;
    }

    .rating input {
        display: none;
    }

    .rating label {
        color: #ddd;
        font-size: 24px;
        padding: 0;
        cursor: pointer;
    }

    .rating input:checked~label,
    .rating input:checked~label~label {
        color: #ffc107;
    }

    .rating label:hover,
    .rating label:hover~label {
        color: #ffc107;
    }
</style>

<div class="col-lg-6">
    <div id="carouselId" class="carousel slide position-relative" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner" role="listbox">
            <?php
            $active = true;
            // Hiển thị hình ảnh chính
            echo '<div class="carousel-item img-mota' . ($active ? ' active' : '') . ' rounded">';
            echo '<img src="img/' . $main_image["hinhanh"] . '" class="img-fluid bg-secondary rounded" alt="Slide">';
            echo '</div>';
            $active = false;

            // Hiển thị các hình ảnh bổ sung
            while ($row = $additional_images_result->fetch_assoc()) {
                echo '<div class="carousel-item img-mota' . ($active ? ' active' : '') . ' rounded">';
                echo '<img src="img/' . $row["HinhAnh"] . '" class="img-fluid bg-secondary rounded" alt="Slide">';
                echo '</div>';
            }
            ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<div class="col-lg-6">
    <h4 class="fw-bold mb-3"><?php echo $row_sanpham['TenSanPham']; ?></h4>
    <p class="mb-3">Danh mục: <?php echo $TenLoaiSanPham; ?></p>
    <h5 class="fw-bold mb-3"><?php echo number_format($row_sanpham['Gia'], 2); ?> $</h5>
    <div class="d-flex mb-4">
        <?php
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $average_rate) {
                echo '<i class="fa fa-star text-secondary"></i>';
            } else {
                echo '<i class="fa fa-star"></i>';
            }
        }
        ?>
    </div>
    <p class="mb-4"><?php echo $row_sanpham['MoTa']; ?></p>
    <p class="mb-4">Xuất xứ: <?php echo $row_sanpham['NoiXuatXu']; ?></p>
    <div class="input-group quantity mb-5" style="width: 100px;">
        <div class="input-group-btn">
            <button class="btn btn-sm btn-minus rounded-circle bg-light border">
                <i class="fa fa-minus"></i>
            </button>
        </div>
        <input type="text" class="form-control form-control-sm text-center border-0" value="1">
        <div class="input-group-btn">
            <button class="btn btn-sm btn-plus rounded-circle bg-light border">
                <i class="fa fa-plus"></i>
            </button>
        </div>
    </div>
    <a href="themvaogiohang.php?id=<?php echo $row_sanpham['MaSanPham']; ?>"
        class="btn border border-secondary rounded-pill px-4 py-2 mb-4 text-primary">
        <i class="fa fa-shopping-bag me-2 text-primary"></i> Thêm vào giỏ
    </a>
</div>

<div class="col-lg-12">
    <nav>
        <div class="nav nav-tabs mb-3">
            <button class="nav-link active border-white border-bottom-0" type="button" role="tab" id="nav-about-tab"
                data-bs-toggle="tab" data-bs-target="#nav-about" aria-controls="nav-about"
                aria-selected="true">Mô tả</button>
            <button class="nav-link border-white border-bottom-0" type="button" role="tab" id="nav-mission-tab"
                data-bs-toggle="tab" data-bs-target="#nav-mission" aria-controls="nav-mission"
                aria-selected="false">Đánh giá</button>
        </div>
    </nav>
    <div class="tab-content mb-5">
        <div class="tab-pane active" id="nav-about" role="tabpanel" aria-labelledby="nav-about-tab">
            <p><?php echo $row_sanpham['MoTa']; ?></p>
            <div class="px-2">
                <div class="row g-4">
                    <div class="col-6">
                        <div class="row bg-light align-items-center text-center justify-content-center py-2">
                            <div class="col-6">
                                <p class="mb-0">Ký</p>
                            </div>
                            <div class="col-6">
                                <p class="mb-0"><?php echo $row_sanpham['CanNang']; ?> kg</p>
                            </div>
                        </div>
                        <div class="row text-center align-items-center justify-content-center py-2">
                            <div class="col-6">
                                <p class="mb-0">Ký tối thiểu</p>
                            </div>
                            <div class="col-6">
                                <p class="mb-0"><?php echo $row_sanpham['TrongLuongToiThieu']; ?> kg</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane" id="nav-mission" role="tabpanel" aria-labelledby="nav-mission-tab">
            <?php if (count($reviews) > 0): ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="d-flex mb-4">
                        <img src="img/avatar.jpg" class="img-fluid rounded-circle p-3" style="width: 100px; height: 100px;"
                            alt="">
                        <div class="">
                            <p class="mb-2" style="font-size: 14px;">
                                <?php echo date('d/m/Y', strtotime($review['NgayFeedback'])); ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <h5><?php echo $review['HoTen']; ?></h5>
                                <div class="d-flex mb-3 ms-auto">
                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                        <?php if ($i < $review['Rate']): ?>
                                            <i class="fa fa-star text-warning"></i>
                                        <?php else: ?>
                                            <i class="fa fa-star"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p><?php echo $review['Review']; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Không có đánh giá nào.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<div class="col-lg-12">
    <form id="commentForm" action="" method="POST">
        <h4 class="mb-5 fw-bold">Nhận xét của bạn là động lực của chúng tôi</h4>
        <div class="row g-4">
            <?php if (!$loggedIn): ?>
                <div class="col-lg-6">
                    <div class="border-bottom rounded">
                        <input type="text" name="ten" class="form-control border-0 me-4" placeholder="Tên của bạn *" required>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="border-bottom rounded">
                        <input type="email" name="email" class="form-control border-0" placeholder="Email của bạn *" required>
                    </div>
                </div>
            <?php else: ?>
                <div class="col-lg-6">
                    <div class="border-bottom rounded">
                        <input type="text" name="ten" class="form-control border-0 me-4"
                            value="<?php echo htmlspecialchars($tenNguoiDung); ?>" readonly>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="border-bottom rounded">
                        <input type="email" name="email" class="form-control border-0"
                            value="<?php echo htmlspecialchars($emailNguoiDung); ?>" readonly>
                    </div>
                </div>
            <?php endif; ?>
            <div class="col-lg-12">
                <div class="border-bottom rounded my-4">
                    <textarea name="review" id="" class="form-control border-0" cols="30" rows="8"
                        placeholder="Lời đánh giá của bạn *" spellcheck="false" required></textarea>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="d-flex justify-content-between py-3 mb-5">
                    <div class="d-flex align-items-center">
                        <p class="mb-0 me-3">Đánh giá:</p>
                        <div class="rating" style="font-size: 24px;">
                            <input type="radio" name="rate" id="star5" value="5"><label for="star5"
                                class="fa fa-star"></label>
                            <input type="radio" name="rate" id="star4" value="4"><label for="star4"
                                class="fa fa-star"></label>
                            <input type="radio" name="rate" id="star3" value="3"><label for="star3"
                                class="fa fa-star"></label>
                            <input type="radio" name="rate" id="star2" value="2"><label for="star2"
                                class="fa fa-star"></label>
                            <input type="radio" name="rate" id="star1" value="1"><label for="star1"
                                class="fa fa-star"></label>
                        </div>
                    </div>
                    <button type="submit" class="btn border border-secondary text-primary rounded-pill px-4 py-3"
                        id="postCommentBtn">Đăng</button>
                </div>
            </div>
            <input type="hidden" name="maSanPham" value="<?php echo $maSanPham; ?>">
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const loggedIn = <?php echo json_encode($loggedIn); ?>;
        const postCommentBtn = document.getElementById('postCommentBtn');
        const commentForm = document.getElementById('commentForm');

        postCommentBtn.addEventListener('click', function (event) {
            if (!loggedIn) {
                event.preventDefault();
                window.location.href = 'registerorlogin.php';
            } else {
                commentForm.submit();
            }
        });
    });
</script>

<?php
// Đóng kết nối
$conn->close();
?>