<?php
// Start output buffering
ob_start();

// Kết nối đến cơ sở dữ liệu
include '../includes/db_vegefoods.inc';

// Lấy thông tin khách hàng từ cơ sở dữ liệu
$customerId = $_GET['id'] ?? null;
if ($customerId) {
    $sql = "SELECT * FROM nguoidung WHERE MaNguoiDung = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $customerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $customer = $result->fetch_assoc();
}

// Xử lý cập nhật khách hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errors = [];
    $HoTen = $_POST['HoTen'] ?? '';
    $Email = $_POST['Email'] ?? '';
    $DiaChi = $_POST['DiaChi'] ?? '';
    $DienThoai = $_POST['DienThoai'] ?? '';

    // Kiểm tra lỗi
    if (empty($HoTen)) {
        $errors['HoTen'] = "Họ tên không được để trống.";
    }

    if (empty($Email)) {
        $errors['Email'] = "Email không được để trống.";
    } elseif (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        $errors['Email'] = "Email không hợp lệ.";
    }

    if (empty($DiaChi)) {
        $errors['DiaChi'] = "Địa chỉ không được để trống.";
    }

    if (empty($DienThoai)) {
        $errors['DienThoai'] = "Số điện thoại không được để trống.";
    }

    // Cập nhật khách hàng nếu không có lỗi
    if (empty($errors)) {
        $sql = "UPDATE KhachHang SET HoTen = ?, Email = ?, DiaChi = ?, DienThoai = ? WHERE MaNguoiDung = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $HoTen, $Email, $DiaChi, $DienThoai, $customerId);
        if ($stmt->execute()) {
            header("Location: QuanLyKhachHang.php");
            exit();
        } else {
            $errors['database'] = "Có lỗi xảy ra khi cập nhật khách hàng.";
        }
    }
}
?>

    <style>
        .form-container {
            max-width: 600px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        .form-header {
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 1px solid #e0e0e0;
            padding: 0.75rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52,152,219,0.25);
        }

        .btn-primary {
            background-color: #3498db;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
        }

        .error-message {
            color: #e74c3c;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .go-back {
            display: inline-flex;
            align-items: center;
            color: #3498db;
            text-decoration: none;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }

        .go-back:hover {
            color: #2980b9;
            transform: translateX(-5px);
        }
    </style>
</head>
<body class="bg-light">
    <div class="form-container">
        <div class="form-header">
            <h2 class="text-center mb-0">
                <i class="fas fa-edit me-2"></i>Sửa Khách Hàng
            </h2>
        </div>

        <form method="POST" action="SuaKhachHang.php?id=<?= $customerId ?>">
            <!-- Họ Tên -->
            <div class="form-group">
                <label class="form-label" for="HoTen">
                    <i class="fas fa-user me-2"></i>Họ tên
                </label>
                <input type="text" 
                       id="HoTen"
                       name="HoTen" 
                       class="form-control" 
                       value="<?= htmlspecialchars($customer['HoTen'] ?? '') ?>"
                       placeholder="Nhập họ tên">
                <?php if (isset($errors['HoTen'])): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle me-1"></i><?= $errors['HoTen'] ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label class="form-label" for="Email">
                    <i class="fas fa-envelope me-2"></i>Email
                </label>
                <input type="email" 
                       id="Email"
                       name="Email" 
                       class="form-control" 
                       value="<?= htmlspecialchars($customer['Email'] ?? '') ?>"
                       placeholder="Nhập email">
                <?php if (isset($errors['Email'])): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle me-1"></i><?= $errors['Email'] ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Địa Chỉ -->
            <div class="form-group">
                <label class="form-label" for="DiaChi">
                    <i class="fas fa-map-marker-alt me-2"></i>Địa chỉ
                </label>
                <input type="text" 
                       id="DiaChi"
                       name="DiaChi" 
                       class="form-control" 
                       value="<?= htmlspecialchars($customer['DiaChi'] ?? '') ?>"
                       placeholder="Nhập địa chỉ">
                <?php if (isset($errors['DiaChi'])): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle me-1"></i><?= $errors['DiaChi'] ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Số Điện Thoại -->
            <div class="form-group">
                <label class="form-label" for="DienThoai">
                    <i class="fas fa-phone me-2"></i>Số điện thoại
                </label>
                <input type="text" 
                       id="DienThoai"
                       name="DienThoai" 
                       class="form-control" 
                       value="<?= htmlspecialchars($customer['DienThoai'] ?? '') ?>"
                       placeholder="Nhập số điện thoại">
                <?php if (isset($errors['DienThoai'])): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle me-1"></i><?= $errors['DienThoai'] ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="QuanLyKhachHang.php" class="go-back">
                    <i class="fas fa-arrow-left me-2"></i>Trở về
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Lưu thay đổi
                </button>
            </div>
        </form>
    </div>



<?php
// End output buffering and get the content
$content = ob_get_clean();

// Include the layout file and pass the content
include 'LayoutAdmin.php';
?>