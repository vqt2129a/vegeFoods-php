<?php
// Bắt đầu bộ đệm đầu ra
ob_start();

// Kết nối đến cơ sở dữ liệu
include '../includes/db_vegefoods.inc';

// Xử lý xóa khách hàng
if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];
    
    // Xóa các bản ghi liên quan trong bảng feedback
    $sql = "DELETE FROM feedback WHERE MaNguoiDung = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();

    // Lấy danh sách mã đơn đặt hàng của khách hàng
    $sql = "SELECT MaDonDatHang FROM dondathang WHERE MaNguoiDung = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Xóa các hàng liên quan trong bảng chitietdathang
    while ($order = $result->fetch_assoc()) {
        $orderId = $order['MaDonDatHang'];
        $sql = "DELETE FROM chitietdathang WHERE MaDonDatHang = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
    }

    // Xóa các hàng trong bảng dondathang
    $sql = "DELETE FROM dondathang WHERE MaNguoiDung = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
    
    // Xóa hàng trong bảng nguoidung
    $sql = "DELETE FROM nguoidung WHERE MaNguoiDung = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
    
    header("Location: QuanLyKhachHang.php");
    exit();
}
// Thiết lập số lượng khách hàng trên mỗi trang
$customers_per_page = 5;

// Lấy trang hiện tại
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $customers_per_page;

// Lấy danh sách khách hàng từ cơ sở dữ liệu với phân trang
$sql = "SELECT * FROM nguoidung LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $customers_per_page, $offset);
$stmt->execute();
$result = $stmt->get_result();

// Lấy tổng số khách hàng để tính số trang
$total_customers_sql = "SELECT COUNT(*) AS total FROM nguoidung";
$total_customers_result = $conn->query($total_customers_sql);
$total_customers = $total_customers_result->fetch_assoc()['total'];
$total_pages = ceil($total_customers / $customers_per_page);
?>


    <style>
        .table-container {
            max-width: 900px;
            margin: 3rem auto;
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
        }

        .table-header h2 {
            color: #2c3e50;
            font-weight: 700;
        }

        .btn-primary {
            background-color: #3498db;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: #333;
        }

        .table th, .table td {
            padding: 12px;
            text-align: left;
            vertical-align: middle;
            border-bottom: 1px solid #e0e0e0;
        }

        .table thead th {
            background-color: #f9f9f9;
            font-weight: 600;
            font-size: 16px;
            color: #34495e;
        }

        .table tbody tr:nth-child(odd) {
            background-color: #f3f4f7;
        }

        .table tbody tr:hover {
            background-color: #ecf0f1;
        }

        .btn-warning, .btn-danger {
            padding: 6px 12px;
            font-size: 14px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .btn-warning {
            background-color: #f39c12;
            color: #fff;
        }

        .btn-warning:hover {
            background-color: #e67e22;
        }

        .btn-danger {
            background-color: #e74c3c;
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        .text-center {
            text-align: center;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .pagination a {
            color: #3498db;
            padding: 8px 16px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .pagination a.active {
            background-color: #3498db;
            color: white;
            border-radius: 5px;
        }

        .pagination a:hover:not(.active) {
            background-color: #ddd;
            border-radius: 5px;
        }
    </style>

<class="bg-light">
    <div class="table-container">
        <div class="table-header d-flex justify-content-between align-items-center">
            <h2 class="mb-0">Quản Lý Khách Hàng</h2>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Mã KH</th>
                    <th>Tên KH</th>
                    <th>Email</th>
                    <th>Địa chỉ</th>
                    <th>Số điện thoại</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['MaNguoiDung']); ?></td>
                        <td><?php echo htmlspecialchars($row['HoTen']); ?></td>
                        <td><?php echo htmlspecialchars($row['Email']); ?></td>
                        <td><?php echo htmlspecialchars($row['DiaChi']); ?></td>
                        <td><?php echo htmlspecialchars($row['DienThoai']); ?></td>
                        <td class="text-center">
                            <div class="action-buttons">
                                <a href="SuaKhachHang.php?id=<?php echo $row['MaNguoiDung']; ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <a href="QuanLyKhachHang.php?delete_id=<?php echo $row['MaNguoiDung']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa khách hàng này không?');">Xóa</a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="QuanLyKhachHang.php?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    </div>


<?php
// End output buffering and get the content
$content = ob_get_clean();

// Include the layout file and pass the content
include 'LayoutAdmin.php';
?>