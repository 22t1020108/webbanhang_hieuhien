<?php
require_once __DIR__ . '/header.php';
?>


<main class="baohanh-main">
    <div class="container">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="baohanh-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                <li class="breadcrumb-item active" aria-current="page">Bảo hành</li>
            </ol>
        </nav>

        <!-- Hero -->
        <section class="baohanh-hero text-center text-white">
            <div class="baohanh-hero-inner">
                <h1 class="baohanh-hero-title">Bảo hành điện thoại</h1>
                <p class="baohanh-hero-sub">Tra cứu nhanh trạng thái bảo hành theo IMEI • Hỗ trợ tận tâm • Quy trình
                    minh bạch</p>
                <a href="#check-imei" class="btn baohanh-btn-cta mt-2">
                    <i class="bi bi-search"></i> Tra cứu IMEI
                </a>
            </div>
        </section>

        <!-- Tra cứu IMEI -->
        <section id="check-imei" class="baohanh-section">
            <div class="baohanh-card">
                <div class="baohanh-card-header">
                    <h4 class="mb-0"><i class="bi bi-upc-scan"></i> Tra cứu bảo hành theo IMEI</h4>
                </div>
                <div class="baohanh-card-body">
                    <form action="baohanh_ketqua.php" method="get" class="row g-3 baohanh-form">
                        <div class="col-md-8">
                            <label class="baohanh-label">Nhập IMEI (15 số)</label>
                            <input type="text" name="imei" class="baohanh-input" placeholder="Ví dụ: 356789012345678"
                                pattern="[0-9]{15}" required>
                        </div>
                        <div class="col-md-4 align-self-end">
                            <button type="submit" class="baohanh-btn w-100"><i class="bi bi-search"></i> Tra
                                cứu</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- Chính sách bảo hành -->
        <section class="baohanh-section">
            <h3 class="baohanh-title"><i class="bi bi-shield-check"></i> Chính sách bảo hành</h3>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="baohanh-policy">
                        <div class="baohanh-policy-icon"><i class="bi bi-phone"></i></div>
                        <h5>Điện thoại mới</h5>
                        <p>Bảo hành tiêu chuẩn theo hãng. Hỗ trợ đổi mới theo quy định lỗi NSX.</p>
                        <ul class="baohanh-list">
                            <li>Tem/serial/IMEI còn nguyên vẹn</li>
                            <li>Không vào nước, va đập, cháy nổ</li>
                            <li>Thời gian xử lý minh bạch</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="baohanh-policy">
                        <div class="baohanh-policy-icon"><i class="bi bi-battery-charging"></i></div>
                        <h5>Pin & sạc</h5>
                        <p>Áp dụng cho phụ kiện chính hãng theo hoá đơn mua hàng.</p>
                        <ul class="baohanh-list">
                            <li>Bảo hành lỗi kỹ thuật</li>
                            <li>Không bảo hành hao mòn tự nhiên</li>
                            <li>Đổi nhanh nếu lỗi do NSX</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="baohanh-policy">
                        <div class="baohanh-policy-icon"><i class="bi bi-tools"></i></div>
                        <h5>Sau sửa chữa</h5>
                        <p>Bảo hành phần linh kiện/chi tiết đã thay thế theo phiếu sửa chữa.</p>
                        <ul class="baohanh-list">
                            <li>Phiếu & tem bảo hành hợp lệ</li>
                            <li>Không phát sinh hư hại do người dùng</li>
                            <li>Hỗ trợ kiểm tra miễn phí</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="baohanh-note mt-3"><i class="bi bi-exclamation-triangle"></i> Nội dung trên là mẫu; vui lòng
                chỉnh theo chính sách thực tế của cửa hàng bạn.</div>
        </section>

        <!-- Quy trình bảo hành -->
        <section class="baohanh-section">
            <h3 class="baohanh-title"><i class="bi bi-diagram-3"></i> Quy trình tiếp nhận</h3>
            <div class="baohanh-steps">
                <div class="baohanh-step">
                    <div class="baohanh-step-badge">1</div>
                    <h6>Tiếp nhận</h6>
                    <p>Kiểm tra IMEI/Serial & tình trạng máy, tạo phiếu.</p>
                </div>
                <div class="baohanh-step">
                    <div class="baohanh-step-badge">2</div>
                    <h6>Chẩn đoán</h6>
                    <p>Xác định lỗi và thời gian xử lý dự kiến.</p>
                </div>
                <div class="baohanh-step">
                    <div class="baohanh-step-badge">3</div>
                    <h6>Xử lý</h6>
                    <p>Gửi hãng hoặc sửa chữa tại TTBH theo quy định.</p>
                </div>
                <div class="baohanh-step">
                    <div class="baohanh-step-badge">4</div>
                    <h6>Bàn giao</h6>
                    <p>Kiểm tra lại & bàn giao, hướng dẫn sử dụng.</p>
                </div>
            </div>
        </section>

        <!-- Câu hỏi thường gặp -->
        <section class="baohanh-section">
            <h3 class="baohanh-title"><i class="bi bi-question-circle"></i> Câu hỏi thường gặp</h3>
            <div class="accordion baohanh-accordion" id="faq">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed baohanh-accordion-btn" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faq1">
                            Làm sao biết còn hạn bảo hành?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faq">
                        <div class="accordion-body">
                            Dùng tính năng tra cứu IMEI ở trên hoặc xem trên hoá đơn/phiếu bảo hành.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed baohanh-accordion-btn" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faq2">
                            Máy rơi vỡ, vào nước có được bảo hành không?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faq">
                        <div class="accordion-body">
                            Thường không thuộc diện bảo hành hãng. Cửa hàng có thể hỗ trợ sửa chữa có tính phí.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed baohanh-accordion-btn" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faq3">
                            Thời gian xử lý bảo hành bao lâu?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faq">
                        <div class="accordion-body">
                            Tuỳ trường hợp & linh kiện. Thông thường 3–10 ngày làm việc (điều chỉnh theo thực tế của
                            bạn).
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Liên hệ bảo hành -->
        <section class="baohanh-section">
            <div class="baohanh-contact">
                <div class="baohanh-contact-left">
                    <h4><i class="bi bi-headset"></i> Trung tâm hỗ trợ bảo hành</h4>
                    <p class="mb-1"><i class="bi bi-geo-alt"></i> 123 Đường ABC, Quận XYZ, TP. HCM</p>
                    <p class="mb-1"><i class="bi bi-telephone"></i> 1900 0000</p>
                    <p class="mb-0"><i class="bi bi-envelope"></i> baohanh@yourshop.vn</p>
                </div>
                <a href="suachua.php" class="btn baohanh-btn-outline">
                    <i class="bi bi-calendar-check"></i> Đặt lịch sửa chữa
                </a>
            </div>
        </section>

    </div>
</main>

<?php
// Footer
require_once __DIR__ . '/footer.php';
?>