<?php
require_once __DIR__ . '/header.php';
?>

<main class="thanhtoan">
    <div class="container py-4">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="giohang.php">Giỏ hàng</a></li>
                <li class="breadcrumb-item active" aria-current="page">Thanh toán</li>
            </ol>
        </nav>

        <h2 class="mb-4">Thông tin thanh toán</h2>

        <form action="#" method="post">
            <div class="row">
                <!-- Cột nhập thông tin -->
                <div class="col-md-7">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="mb-3">Thông tin khách hàng</h5>

                            <div class="mb-3">
                                <label for="fullname" class="form-label">Họ và tên</label>
                                <input type="text" class="form-control" id="fullname" name="fullname" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Số điện thoại</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required
                                    pattern="[0-9]{10}">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email (không bắt buộc)</label>
                                <input type="email" class="form-control" id="email" name="email">
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label">Địa chỉ nhận hàng</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="note" class="form-label">Ghi chú</label>
                                <textarea class="form-control" id="note" name="note" rows="2"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phương thức thanh toán</label>
                                <select class="form-select" name="payment_method" required>
                                    <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                                    <option value="bank">Chuyển khoản ngân hàng</option>
                                    <option value="momo">Ví MoMo</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cột tóm tắt đơn hàng -->
                <div class="col-md-5">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="mb-3">Đơn hàng của bạn</h5>

                            <ul class="list-group mb-3">
                                <li class="list-group-item d-flex justify-content-between">
                                    <div>
                                        <h6 class="my-0">iPhone 16 Pro Max 256GB</h6>
                                        <small class="text-muted">1 x Titan Sa Mạc</small>
                                    </div>
                                    <span class="text-danger">116.990.000₫</span>
                                </li>
                                <!-- Có thể lặp thêm nhiều sản phẩm -->
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Tạm tính</span>
                                    <strong>116.990.000₫</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Phí vận chuyển</span>
                                    <strong>Miễn phí</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Tổng cộng</span>
                                    <strong class="text-danger">116.990.000₫</strong>
                                </li>
                            </ul>

                            <button type="submit" class="btn btn-success w-100 btn-lg">
                                <i class="bi bi-check-circle"></i> Xác nhận đặt hàng
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>

<?php
require_once __DIR__ . '/footer.php';
?>