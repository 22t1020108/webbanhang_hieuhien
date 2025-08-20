<?php
session_start();
$isLoggedIn = $_SESSION['isLoggedIn'] ?? false;
$name = $_SESSION['username'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hiếu Hiền Store</title>
    <link rel="icon" type="image/png" href="images/logo/logo.png" />
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!--Style CSS-->
    <link rel="stylesheet" href="css/style.css" />
</head>

<body>
    <!-- Header -->
    <header class="header-gradient-hieu-hien">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container">
                <!-- Logo và Tên Website -->
                <a class="navbar-brand d-flex align-items-center" href="index.php">
                    <img src="images/logo/logo.png" alt="Logo" class="me-2" style="height: 40px;">
                    <span class="fw-bold text-light">Hiếu Hiền Store</span>
                </a>

                <!-- Nút menu cho màn hình nhỏ -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Menu Chính -->
                <div class="collapse navbar-collapse justify-content-end" id="navbarMenu">
                    <ul class="navbar-nav me-3 mb-2 mb-lg-0" style="gap: 5px !important">
                        <!-- Trang Chủ -->
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">
                                <i class="bi bi-house-door-fill text-primary me-1"></i>Trang Chủ
                            </a>
                        </li>

                        <!-- Điện thoại -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="dienThoaiDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-phone-fill text-danger me-1"></i> Điện thoại
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="dienThoaiDropdown">
                                <li><a class="dropdown-item" href="danhsachdienthoai.php"><i
                                            class="bi bi-apple me-2 text-dark"></i>Apple</a></li>
                                <li><a class="dropdown-item" href="danhsachdienthoai.php"><i
                                            class="bi bi-phone me-2 text-primary"></i>Samsung</a></li>
                                <li><a class="dropdown-item" href="danhsachdienthoai.php"><i
                                            class="bi bi-lightning-charge-fill me-2 text-warning"></i>Xiaomi</a></li>
                                <li><a class="dropdown-item" href="danhsachdienthoai.php"><i
                                            class="bi bi-circle-fill me-2 text-success"></i>Oppo</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item fw-bold text-primary" href="danhsachdienthoai.php"><i
                                            class="bi bi-grid me-2"></i>Xem tất
                                        cả</a></li>
                            </ul>
                        </li>

                        <!-- Phụ kiện -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="phuKienDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-headphones text-success me-1"></i> Phụ kiện
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="phuKienDropdown">
                                <li><a class="dropdown-item" href="danhsachphukien.php"><i
                                            class="bi bi-phone me-2 text-secondary"></i>Ốp
                                        lưng</a></li>
                                <li><a class="dropdown-item" href="danhsachphukien.php"><i
                                            class="bi bi-usb-c me-2 text-info"></i>Sạc &
                                        Cáp</a></li>
                                <li><a class="dropdown-item" href="danhsachphukien.php"><i
                                            class="bi bi-headphones me-2 text-success"></i>Tai nghe</a></li>
                                <li><a class="dropdown-item" href="danhsachphukien.php"><i
                                            class="bi bi-battery-charging me-2 text-warning"></i>Sạc dự phòng</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item fw-bold text-primary" href="danhsachphukien.php"><i
                                            class="bi bi-grid me-2"></i>Xem tất cả</a></li>
                            </ul>
                        </li>

                        <!-- Dịch vụ -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="dichVuDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-tools text-warning me-1"></i>Dịch Vụ
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="dichVuDropdown">
                                <li><a class="dropdown-item" href="suachua.php"><i
                                            class="bi bi-wrench-adjustable-circle me-2 text-danger"></i>Sửa chữa</a>
                                </li>
                                <li><a class="dropdown-item" href="baohanh.php"><i
                                            class="bi bi-shield-check me-2 text-success"></i>Bảo hành</a></li>
                            </ul>
                        </li>


                        <!-- Tìm kiếm sản phẩm -->
                        <form class="d-flex search-form">
                            <input class="form-control search-input text-ligt" type="search"
                                placeholder="Tìm kiếm sản phẩm..." aria-label="Search">
                        </form>

                        <!-- Thanh điều hướng -->
                        <div class="d-flex align-items-center">
                            <?php if (!$isLoggedIn): ?>
                                <!-- Chưa đăng nhập -->
                                <li class="nav-item">
                                    <a class="nav-link w-200px h-200px" href="dangnhap.php">
                                        <i class="bi bi-box-arrow-in-right text-light me-1"></i>Login
                                    </a>
                                </li>
                            <?php else: ?>
                                <!-- Đã đăng nhập -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle text-light" href="#" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-person-circle me-1"></i> <?php echo htmlspecialchars($name); ?>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="thongtincanhan.php"><i
                                                    class="bi bi-info-circle me-2"></i>Thông tin cá nhân</a></li>
                                        <li><a class="dropdown-item" href="giohang.php"><i class="bi bi-cart3 me-2"></i>Giỏ
                                                hàng</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item text-danger" href="kiemtradangxuat.php"><i
                                                    class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                                    </ul>
                                </li>
                            <?php endif; ?>
                        </div>


                </div>

            </div>
        </nav>
    </header>