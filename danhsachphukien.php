<?php
require_once __DIR__ . '/header.php';
?>


<!-- Main -->
<main>

    <div class="container py-4">
        <div class="row">

            <!-- Bộ lọc -->
            <div class="col-md-3 mb-4">
                <div class="phukien-filter p-3 bg-white shadow-sm rounded">
                    <h5 class="mb-3">Bộ lọc</h5>

                    <div class="mb-3">
                        <label class="form-label">Loại phụ kiện</label>
                        <select class="form-select">
                            <option>Tất cả</option>
                            <option>Ốp lưng</option>
                            <option>Cáp sạc</option>
                            <option>Tai nghe</option>
                            <option>Sạc dự phòng</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Giá</label>
                        <select class="form-select">
                            <option>Tất cả</option>
                            <option>Dưới 200.000đ</option>
                            <option>200.000đ - 500.000đ</option>
                            <option>Trên 500.000đ</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Đánh giá</label>
                        <select class="form-select">
                            <option>Tất cả</option>
                            <option>⭐ Trở lên</option>
                            <option>⭐⭐ Trở lên</option>
                            <option>⭐⭐⭐ Trở lên</option>
                            <option>⭐⭐⭐⭐ Trở lên</option>
                            <option>⭐⭐⭐⭐⭐</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Danh sách sản phẩm -->
            <div class="col-md-9">
                <div class="row g-4">

                    <!-- Sản phẩm 1 -->
                    <div class="col-md-4 col-sm-6">
                        <div class="phukien-card">
                            <img src="images/phukien/oplung1.png" class="phukien-img" alt="Ốp lưng iPhone">
                            <div class="phukien-body p-3">
                                <h5 class="phukien-title">Ốp lưng iPhone</h5>
                                <p class="phukien-price text-danger fw-bold">200.000₫</p><a href="giohang.php"
                                    class="phukien-btn w-100 text-center d-block text-decoration-none">
                                    Thêm vào giỏ
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Sản phẩm 2 -->
                    <div class="col-md-4 col-sm-6">
                        <div class="phukien-card">
                            <img src="images/phukien/capxac1.png" class="phukien-img" alt="Cáp sạc nhanh">
                            <div class="phukien-body p-3">
                                <h5 class="phukien-title">Cáp sạc nhanh</h5>
                                <p class="phukien-price text-danger fw-bold">150.000₫</p> <a href="giohang.php"
                                    class="phukien-btn w-100 text-center d-block text-decoration-none">
                                    Thêm vào giỏ
                                </a>

                            </div>
                        </div>
                    </div>

                    <!-- Sản phẩm 3 -->
                    <div class="col-md-4 col-sm-6">
                        <div class="phukien-card">
                            <img src="images/phukien/tainghe1.png" class="phukien-img" alt="Tai nghe Bluetooth">
                            <div class="phukien-body p-3">
                                <h5 class="phukien-title">Tai nghe Bluetooth</h5>
                                <p class="phukien-price text-danger fw-bold">350.000₫</p> <a href="giohang.php"
                                    class="phukien-btn w-100 text-center d-block text-decoration-none">
                                    Thêm vào giỏ
                                </a>

                            </div>
                        </div>
                    </div>
                    <!-- Sản phẩm 1 -->
                    <div class="col-md-4 col-sm-6">
                        <div class="phukien-card">
                            <img src="images/phukien/oplung2.png" class="phukien-img" alt="Ốp lưng iPhone">
                            <div class="phukien-body p-3">
                                <h5 class="phukien-title">Ốp lưng iPhone</h5>
                                <p class="phukien-price text-danger fw-bold">200.000₫</p> <a href="giohang.php"
                                    class="phukien-btn w-100 text-center d-block text-decoration-none">
                                    Thêm vào giỏ
                                </a>

                            </div>
                        </div>
                    </div>

                    <!-- Sản phẩm 2 -->
                    <div class="col-md-4 col-sm-6">
                        <div class="phukien-card">
                            <img src="images/phukien/capxac2.png" class="phukien-img" alt="Cáp sạc nhanh">
                            <div class="phukien-body p-3">
                                <h5 class="phukien-title">Cáp sạc nhanh</h5>
                                <p class="phukien-price text-danger fw-bold">150.000₫</p> <a href="giohang.php"
                                    class="phukien-btn w-100 text-center d-block text-decoration-none">
                                    Thêm vào giỏ
                                </a>

                            </div>
                        </div>
                    </div>

                    <!-- Sản phẩm 3 -->
                    <div class="col-md-4 col-sm-6">
                        <div class="phukien-card">
                            <img src="images/phukien/tainghe3.png" class="phukien-img" alt="Tai nghe Bluetooth">
                            <div class="phukien-body p-3">
                                <h5 class="phukien-title">Tai nghe Bluetooth</h5>
                                <p class="phukien-price text-danger fw-bold">350.000₫</p> <a href="giohang.php"
                                    class="phukien-btn w-100 text-center d-block text-decoration-none">
                                    Thêm vào giỏ
                                </a>

                            </div>
                        </div>
                    </div>
                    <!-- Sản phẩm 1 -->
                    <div class="col-md-4 col-sm-6">
                        <div class="phukien-card">
                            <img src="images/phukien/oplung3.png" class="phukien-img" alt="Ốp lưng iPhone">
                            <div class="phukien-body p-3">
                                <h5 class="phukien-title">Ốp lưng iPhone</h5>
                                <p class="phukien-price text-danger fw-bold">200.000₫</p> <a href="giohang.php"
                                    class="phukien-btn w-100 text-center d-block text-decoration-none">
                                    Thêm vào giỏ
                                </a>

                            </div>
                        </div>
                    </div>

                    <!-- Sản phẩm 2 -->
                    <div class="col-md-4 col-sm-6">
                        <div class="phukien-card">
                            <img src="images/phukien/capxac3.png" class="phukien-img" alt="Cáp sạc nhanh">
                            <div class="phukien-body p-3">
                                <h5 class="phukien-title">Cáp sạc nhanh</h5>
                                <p class="phukien-price text-danger fw-bold">150.000₫</p> <a href="giohang.php"
                                    class="phukien-btn w-100 text-center d-block text-decoration-none">
                                    Thêm vào giỏ
                                </a>

                            </div>
                        </div>
                    </div>

                    <!-- Sản phẩm 3 -->
                    <div class="col-md-4 col-sm-6">
                        <div class="phukien-card">
                            <img src="images/phukien/tainghe3.png" class="phukien-img" alt="Tai nghe Bluetooth">
                            <div class="phukien-body p-3">
                                <h5 class="phukien-title">Tai nghe Bluetooth</h5>
                                <p class="phukien-price text-danger fw-bold">350.000₫</p> <a href="giohang.php"
                                    class="phukien-btn w-100 text-center d-block text-decoration-none">
                                    Thêm vào giỏ
                                </a>

                            </div>
                        </div>
                    </div>
                    <!-- Sản phẩm 1 -->
                    <div class="col-md-4 col-sm-6">
                        <div class="phukien-card">
                            <img src="images/phukien/oplung3.png" class="phukien-img" alt="Ốp lưng iPhone">
                            <div class="phukien-body p-3">
                                <h5 class="phukien-title">Ốp lưng iPhone</h5>
                                <p class="phukien-price text-danger fw-bold">200.000₫</p> <a href="giohang.php"
                                    class="phukien-btn w-100 text-center d-block text-decoration-none">
                                    Thêm vào giỏ
                                </a>

                            </div>
                        </div>
                    </div>

                    <!-- Sản phẩm 2 -->
                    <div class="col-md-4 col-sm-6">
                        <div class="phukien-card">
                            <img src="images/phukien/capxac2.png" class="phukien-img" alt="Cáp sạc nhanh">
                            <div class="phukien-body p-3">
                                <h5 class="phukien-title">Cáp sạc nhanh</h5>
                                <p class="phukien-price text-danger fw-bold">150.000₫</p> <a href="giohang.php"
                                    class="phukien-btn w-100 text-center d-block text-decoration-none">
                                    Thêm vào giỏ
                                </a>

                            </div>
                        </div>
                    </div>

                    <!-- Sản phẩm 3 -->
                    <div class="col-md-4 col-sm-6">
                        <div class="phukien-card">
                            <img src="images/phukien/tainghe4.png" class="phukien-img" alt="Tai nghe Bluetooth">
                            <div class="phukien-body p-3">
                                <h5 class="phukien-title">Tai nghe Bluetooth</h5>
                                <p class="phukien-price text-danger fw-bold">350.000₫</p> <a href="giohang.php"
                                    class="phukien-btn w-100 text-center d-block text-decoration-none">
                                    Thêm vào giỏ
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</main>


<?php
// Footer
require_once __DIR__ . '/footer.php';
?>