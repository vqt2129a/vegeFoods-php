<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản Lý VegeFoods</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --sidebar-width: 250px;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background-color: var(--primary-color);
            padding-top: 60px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link {
            color: #fff;
            padding: 15px 25px;
            margin: 5px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover {
            background-color: var(--accent-color);
            transform: translateX(5px);
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
        }

        .top-navbar {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 15px 30px;
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            z-index: 1000;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--accent-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .logout-btn {
            background-color: var(--accent-color);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #2980b9;
        }

        .dashboard-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="text-center mb-4">
            <h4 class="text-white">Quản Lý VegeFoods</h4>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="quanlysanpham.php">
                    <i class="fas fa-book"></i> Quản Lý Sản Phẩm
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="QuanLyKhachHang.php">
                    <i class="fas fa-users"></i> Quản Lý Khách Hàng
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="quanlydonhang.php">
                    <i class="fas fa-shopping-cart"></i> Quản Lý Đơn Hàng
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Dashboard</h4>
                <div class="user-profile">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="d-none d-md-block">
                        <div class="fw-bold">Admin</div>
                        <div class="small text-muted"></div>
                    </div>
                    <a href="logout.php" class="logout-btn ms-3">
    <i class="fas fa-sign-out-alt me-1"></i> Đăng xuất
</a>
                </div>
            </div>
        </nav>

        <!-- Dashboard Content -->
        <div style="margin-top: 80px;">
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="dashboard-card">
                        <h5><i class="fas fa-book text-primary me-2"></i>Tổng số sản phẩm</h5>
                        <h3 class="mb-0">1,234</h3>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="dashboard-card">
                        <h5><i class="fas fa-tags text-success me-2"></i>Doanh thu</h5>
                        <h3 class="mb-0">25</h3>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="dashboard-card">
                        <h5><i class="fas fa-building text-warning me-2"></i>Lượt đánh giá</h5>
                        <h3 class="mb-0">48</h3>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="dashboard-card">
                        <h5><i class="fas fa-users text-info me-2"></i>Khách hàng</h5>
                        <h3 class="mb-0">957</h3>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="dashboard-card mt-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">Nội dung chính</h5>
                </div>
                <div id="main-content">
                    <!-- Dynamic content will be loaded here -->
                    <?php echo $content; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>