<?php
require_once __DIR__ . '/header.php';
?>

<!-- Nội dung chính -->
<main class="suachua-main">
    <div class="container py-4 pb-5">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="baohanh-breadcrumb">
            <ol class="breadcrumb suachua-breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                <li class="breadcrumb-item active" aria-current="page">Đặt lịch sửa chữa</li>
            </ol>
        </nav>

        <h2 class="text-center mb-4 suachua-title">Đặt Lịch Sửa Chữa Điện Thoại</h2>

        <div class="row">
            <!-- Cột thông tin form -->
            <div class="col-md-6">
                <div class="card suachua-card shadow">
                    <div class="card-body">
                        <h5 class="mb-3"><i class="bi bi-tools text-primary"></i> Nhập Thông Tin</h5>
                        <form action="#" method="post">
                            <div class="mb-3">
                                <label for="fullname" class="form-label">Họ và tên</label>
                                <input type="text" class="form-control suachua-input" id="fullname" name="fullname"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Số điện thoại</label>
                                <input type="tel" class="form-control suachua-input" id="phone" name="phone" required
                                    pattern="[0-9]{10}">
                            </div>

                            <div class="mb-3">
                                <label for="device" class="form-label">Loại thiết bị</label>
                                <select class="form-select suachua-input" id="device" name="device" required>
                                    <option value="">-- Chọn thiết bị --</option>
                                    <option value="iphone">iPhone</option>
                                    <option value="samsung">Samsung</option>
                                    <option value="oppo">Oppo</option>
                                    <option value="xiaomi">Xiaomi</option>
                                    <option value="khac">Khác</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="problem" class="form-label">Vấn đề gặp phải</label>
                                <textarea class="form-control suachua-input" id="problem" name="problem" rows="3"
                                    required></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="date" class="form-label">Ngày hẹn</label>
                                <input type="date" class="form-control suachua-input" id="date" name="date" required>
                            </div>

                            <div class="mb-3">
                                <label for="time" class="form-label">Giờ hẹn</label>
                                <input type="time" class="form-control suachua-input" id="time" name="time" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 suachua-btn">
                                <i class="bi bi-calendar-check"></i> Xác nhận đặt lịch
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Cột ảnh minh họa -->
            <div class="col-md-6 text-center">
                <div class="suachua-img-box">
                    <img src="images/logo/suachua.png" alt="Sửa chữa điện thoại" class="img-fluid suachua-img">
                    <h5 class="mt-3 text-success">Nhanh chóng - Uy tín - Chuyên nghiệp</h5>
                    <p class="text-muted">Chúng tôi cam kết mang lại dịch vụ sửa chữa tốt nhất cho điện thoại của bạn.
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
// Footer
require_once __DIR__ . '/footer.php';
?>