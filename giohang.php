<?php
require_once __DIR__ . '/header.php';
?>


<main class="giohang">
    <div class="container py-4">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="danhsachdienthoai.php">Điện thoại</a></li>
                <li class="breadcrumb-item active" aria-current="page">Giỏ hàng</li>
            </ol>
        </nav>

        <h2 class="mb-4">Giỏ hàng của bạn</h2>

        <!-- Bảng giỏ hàng -->
        <form action="nhapthongtin.php" method="post">
            <div class="table-responsive">
                <table class="table align-middle table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Ảnh</th>
                            <th>Sản phẩm</th>
                            <th>Phiên bản</th>
                            <th>Màu sắc</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Tạm tính</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Ví dụ 1 sản phẩm -->
                        <tr>
                            <td style="width: 120px;">
                                <img src="images/dienthoai/iphone16promax.png" class="img-fluid"
                                    alt="iPhone 16 Pro Max">
                            </td>
                            <td>
                                <h6>iPhone 16 Pro Max 256GB | Chính hãng VN/A</h6>
                                <small class="text-muted">Mã SP: IP16PM256</small>
                            </td>
                            <td>256GB</td>
                            <td>Titan Sa Mạc</td>
                            <td><strong>29.990.000₫</strong></td>
                            <td style="width: 120px;">
                                <input type="number" name="soluong[1]" value="1" min="1" class="form-control">
                            </td>
                            <td><strong>29.990.000₫</strong></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <!-- Ví dụ 1 sản phẩm -->
                        <tr>
                            <td style="width: 120px;">
                                <img src="images/dienthoai/iphone16promax.png" class="img-fluid"
                                    alt="iPhone 16 Pro Max">
                            </td>
                            <td>
                                <h6>iPhone 16 Pro Max 256GB | Chính hãng VN/A</h6>
                                <small class="text-muted">Mã SP: IP16PM256</small>
                            </td>
                            <td>256GB</td>
                            <td>Titan Sa Mạc</td>
                            <td><strong>29.990.000₫</strong></td>
                            <td style="width: 120px;">
                                <input type="number" name="soluong[1]" value="1" min="1" class="form-control">
                            </td>
                            <td><strong>29.990.000₫</strong></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <!-- Ví dụ 1 sản phẩm -->
                        <tr>
                            <td style="width: 120px;">
                                <img src="images/dienthoai/iphone16promax.png" class="img-fluid"
                                    alt="iPhone 16 Pro Max">
                            </td>
                            <td>
                                <h6>iPhone 16 Pro Max 256GB | Chính hãng VN/A</h6>
                                <small class="text-muted">Mã SP: IP16PM256</small>
                            </td>
                            <td>256GB</td>
                            <td>Titan Sa Mạc</td>
                            <td><strong>29.990.000₫</strong></td>
                            <td style="width: 120px;">
                                <input type="number" name="soluong[1]" value="1" min="1" class="form-control">
                            </td>
                            <td><strong>29.990.000₫</strong></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <!-- Ví dụ 1 sản phẩm -->
                        <tr>
                            <td style="width: 120px;">
                                <img src="images/dienthoai/iphone16promax.png" class="img-fluid"
                                    alt="iPhone 16 Pro Max">
                            </td>
                            <td>
                                <h6>iPhone 16 Pro Max 256GB | Chính hãng VN/A</h6>
                                <small class="text-muted">Mã SP: IP16PM256</small>
                            </td>
                            <td>256GB</td>
                            <td>Titan Sa Mạc</td>
                            <td><strong>29.990.000₫</strong></td>
                            <td style="width: 120px;">
                                <input type="number" name="soluong[1]" value="1" min="1" class="form-control">
                            </td>
                            <td><strong>29.990.000₫</strong></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Tổng cộng -->
            <div class="row mt-4">
                <div class="col-md-6 pt-5">
                    <a href="danhsachdienthoai.php" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left"></i> Tiếp tục mua sắm
                    </a>
                </div>
                <div class="col-md-6 text-end">
                    <h5>Tổng tiền: <span class="text-danger">116.990.000₫</span></h5>
                    <button type="submit" class="btn btn-success btn-lg mt-2">
                        <i class="bi bi-credit-card"></i> Tiến hành thanh toán
                    </button>
                </div>
            </div>
        </form>
    </div>
</main>

<?php
require_once __DIR__ . '/footer.php';
?>