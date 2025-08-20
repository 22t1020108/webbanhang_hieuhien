<?php
require_once __DIR__ . '/header.php';
?>

<!-- Main -->
<main class="py-5 bg-light ">
    <div class="container">
        <!-- PHẦN GIỚI THIỆU -->
        <div class=" hero-section position-relative text-center mb-5">
            <div class="bg-blur border-blur"></div>
            <div class="hero-content position-relative">
                <h1 class="fw-bold pt-5">Mua Điện Thoại - Nhận Ưu Đãi Ngay</h1>
                <p class="lead pb-5">Khám phá hàng trăm mẫu smartphone mới nhất, giá cực sốc, giao hàng nhanh
                    chóng tận nơi.</p>

            </div>
        </div>
    </div>
    <!-- Sản Phẩm Nổi Bật -->
    <section class="products py-5">
        <div class="container">
            <h2 class="text-center mb-4">Sản Phẩm Nổi Bật</h2>
            <div class="row g-4">
                <!-- Sản phẩm 1 -->
                <div class="col-md-4">
                    <div class="card product-card">
                        <img src="images/dienthoai/iphone16promax.png" class="card-img-top" alt="iPhone 16 Pro Max">
                        <div class="card-body">
                            <h5 class="card-title">iPhone 16 Pro Max</h5>
                            <p class="card-text">Giá: 36.590.000 VND</p>
                            <a href="#" class="btn btn-primary">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
                <!-- Sản phẩm 2 -->
                <div class="col-md-4">
                    <div class="card product-card ">
                        <img src="images/dienthoai/samsunggalaxys25ultra.png" class="card-img-top"
                            alt="Samsung Galaxy S25 Ultra">
                        <div class="card-body">
                            <h5 class="card-title">Samsung Galaxy S25 Ultra</h5>
                            <p class="card-text">Giá: 29.050.000 VND</p>
                            <a href="#" class="btn btn-primary">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
                <!-- Sản phẩm 3 -->
                <div class="col-md-4">
                    <div class="card product-card">
                        <img src="images/dienthoai/oppofindx8pro.png" class="card-img-top" alt="Oppo Find X8 Pro">
                        <div class="card-body">
                            <h5 class="card-title">Oppo Find X8 Pro</h5>
                            <p class="card-text">Giá: 19.590.000 VND</p>
                            <a href="#" class="btn btn-primary">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Danh mục nổi bật -->
    <div class="container my-5">
        <h3 class="text-center mb-4">Danh Mục Nổi Bật</h3>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card category-card">
                    <img src="images/logo/dienthoai.png" class="card-img-top" alt="Điện Thoại">
                    <div class="card-body text-center">
                        <h5 class="card-title">Điện Thoại</h5>
                        <a href="#" class="btn btn-outline-primary">Xem ngay</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card category-card">
                    <img src="images/logo/phukien.png" class="card-img-top" alt="Phụ Kiện">
                    <div class="card-body text-center">
                        <h5 class="card-title">Phụ Kiện</h5>
                        <a href="#" class="btn btn-outline-primary">Xem ngay</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card category-card">
                    <img src="images/logo/maytinhbang.png" class="card-img-top" alt="Máy Tính Bảng">
                    <div class="card-body text-center">
                        <h5 class="card-title">Máy Tính Bảng</h5>
                        <a href="#" class="btn btn-outline-primary">Xem ngay</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Danh Mục Sản Phẩm -->
    <section class="categories-section py-5">
        <div class="container">
            <h2 class="text-center mb-4">Danh Mục Sản Phẩm</h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="category-box">
                        <img src="images/logo/iphone.png" alt="iPhone" class="img-fluid">
                        <h5 class="text-center">iPhone</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="category-box">
                        <img src="images/logo/samsung.png" alt="Samsung" class="img-fluid">
                        <h5 class="text-center">Samsung</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="category-box">
                        <img src="images/logo/oppo.png" alt="OPPO" class="img-fluid">
                        <h5 class="text-center">OPPO</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="category-box">
                        <img src="images/logo/xiaomi.png" alt="Xiaomi" class="img-fluid">
                        <h5 class="text-center">Xiaomi</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Giới Thiệu -->
    <section class="about py-5 bg-light">
        <div class="container text-center">
            <h2>Giới Thiệu Về Hiếu Hiền Mobile</h2>
            <p>Hiếu Hiền Mobile chuyên cung cấp điện thoại chính hãng, phụ kiện chất lượng cao, giá tốt và dịch vụ
                bảo hành uy tín, phục vụ mọi nhu cầu công nghệ của bạn.</p>
            <a href="#" class="btn btn-primary">Tìm Hiểu Thêm</a>
        </div>
    </section>
</main>

<?php
// Footer
require_once __DIR__ . '/footer.php';
?>