<?php
require_once __DIR__ . '/header.php';
?>


<!-- Main -->
<main>
    <div class="container my-4 pb-5">
        <!-- Bộ lọc -->
        <div class="mb-4">
            <h5>Bộ lọc sản phẩm</h5>
            <div class="row g-2">
                <div class="col-md-3">
                    <select class="form-select shop-filter-brand" id="filterBrand">
                        <option value="">-- Chọn hãng --</option>
                        <option value="Apple">Apple</option>
                        <option value="Samsung">Samsung</option>
                        <option value="Xiaomi">Xiaomi</option>
                        <option value="Oppo">Oppo</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select shop-filter-price" id="filterPrice">
                        <option value="">-- Chọn mức giá --</option>
                        <option value="1">Dưới 10 triệu</option>
                        <option value="2">10 - 20 triệu</option>
                        <option value="3">20 - 30 triệu</option>
                        <option value="4">Trên 30 triệu</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select shop-filter-rating" id="filterRating">
                        <option value="">-- Chọn đánh giá --</option>
                        <option value="5">5 sao</option>
                        <option value="4">4 sao</option>
                        <option value="3">3 sao</option>
                        <option value="2">2 sao</option>
                        <option value="1">1 sao</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Danh sách sản phẩm -->
        <div class="row g-3" id="productList">
            <!-- Sản phẩm 1 -->
            <div class="col-md-3">
                <a href="sanhamchitiet_dt.php" class="text-decoration-none text-dark">
                    <div class="shop-product-card position-relative">

                        <div class="shop-discount">-14%</div>
                        <span class="shop-installment">Trả góp 0%</span>
                        <img src="images/dienthoai/iphone16promax.png" alt="iPhone 14" class="img-fluid mb-2">
                        <h6>iPhone 16 Pro Max 256GB | Chính hãng VN/A</h6>
                        <p><strong class="text-danger">29.990.000₫</strong></p>
                        <p>RAM 6GB, 128GB</p>
                        <p>Thiết kế sang trọng, hiệu năng mạnh mẽ.</p>
                        <div class="d-flex align-items-center position-relative">
                            <span class="shop-star">★★★★☆</span>
                            <span class="ps-1">4</span>
                            <a href="giohang.php" class="position-absolute end-0 btn btn-sm btn-outline-primary">
                                <i class="bi bi-cart-fill"></i>
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Sản phẩm 2 -->
            <div class="col-md-3">
                <a href="sanhamchitiet_dt.php" class="text-decoration-none text-dark">
                    <div class="shop-product-card position-relative">

                        <div class="shop-discount">-15%</div>
                        <span class="shop-installment">Trả góp 0%</span>
                        <img src="images/dienthoai/iphone16pro.png" alt="iPhone 14" class="img-fluid mb-2">
                        <h6>iPhone 16 Pro 256GB | Chính hãng VN/A</h6>
                        <p><strong class="text-danger">25.990.000₫</strong></p>
                        <p>RAM 6GB, 128GB</p>
                        <p>Thiết kế sang trọng, hiệu năng mạnh mẽ.</p>
                        <div class="d-flex align-items-center position-relative">
                            <span class="shop-star">★★★★★</span>
                            <span class="ps-1">5</span>
                            <a href="giohang.php" class="position-absolute end-0 btn btn-sm btn-outline-primary">
                                <i class="bi bi-cart-fill"></i>
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Sản phẩm 3 -->
            <div class="col-md-3">
                <a href="sanhamchitiet_dt.php" class="text-decoration-none text-dark">
                    <div class="shop-product-card position-relative">

                        <div class="shop-discount">-14%</div>
                        <span class="shop-installment">Trả góp 0%</span>
                        <img src="images/dienthoai/iphone16.png" alt="iPhone 14" class="img-fluid mb-2">
                        <h6>iPhone 16 256GB | Chính hãng VN/A</h6>
                        <p><strong class="text-danger">27.990.000₫</strong></p>
                        <p>RAM 6GB, 128GB</p>
                        <p>Thiết kế sang trọng, hiệu năng mạnh mẽ.</p>
                        <div class="d-flex align-items-center position-relative">
                            <span class="shop-star">★★★★☆</span>
                            <span class="ps-1">4</span>
                            <a href="giohang.php" class="position-absolute end-0 btn btn-sm btn-outline-primary">
                                <i class="bi bi-cart-fill"></i>
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Sản phẩm 4 -->
            <div class="col-md-3">
                <a href="sanhamchitiet_dt.php" class="text-decoration-none text-dark">
                    <div class="shop-product-card position-relative">

                        <div class="shop-discount">-15%</div>
                        <span class="shop-installment">Trả góp 0%</span>
                        <img src="images/dienthoai/iphone16plus.png" alt="iPhone 14" class="img-fluid mb-2">
                        <h6>iPhone 16 Plus 256GB | Chính hãng VN/A</h6>
                        <p><strong class="text-danger">24.990.000₫</strong></p>
                        <p>RAM 6GB, 128GB</p>
                        <p>Thiết kế sang trọng, hiệu năng mạnh mẽ.</p>
                        <div class="d-flex align-items-center position-relative">
                            <span class="shop-star">★★★★★</span>
                            <span class="ps-1">5</span>
                            <a href="giohang.php" class="position-absolute end-0 btn btn-sm btn-outline-primary">
                                <i class="bi bi-cart-fill"></i>
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Sản phẩm 5 -->
            <div class="col-md-3">
                <a href="sanhamchitiet_dt.php" class="text-decoration-none text-dark">
                    <div class="shop-product-card position-relative">

                        <div class="shop-discount">-14%</div>
                        <span class="shop-installment">Trả góp 0%</span>
                        <img src="images/dienthoai/iphone15promax.png" alt="iPhone 14" class="img-fluid mb-2">
                        <h6>iPhone 15 Pro Max 256GB | Chính hãng VN/A</h6>
                        <p><strong class="text-danger">22.990.000₫</strong></p>
                        <p>RAM 6GB, 128GB</p>
                        <p>Thiết kế sang trọng, hiệu năng mạnh mẽ.</p>
                        <div class="d-flex align-items-center position-relative">
                            <span class="shop-star">★★★☆☆</span>
                            <span class="ps-1">3</span>
                            <a href="giohang.php" class="position-absolute end-0 btn btn-sm btn-outline-primary">
                                <i class="bi bi-cart-fill"></i>
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Sản phẩm 6 -->
            <div class="col-md-3">
                <a href="sanhamchitiet_dt.php" class="text-decoration-none text-dark">
                    <div class="shop-product-card position-relative">

                        <div class="shop-discount">-14%</div>
                        <span class="shop-installment">Trả góp 0%</span>
                        <img src="images/dienthoai/iphone15.png" alt="iPhone 14" class="img-fluid mb-2">
                        <h6>iPhone 15 | Chính hãng VN/A</h6>
                        <p><strong class="text-danger">18.990.000₫</strong></p>
                        <p>RAM 6GB, 128GB</p>
                        <p>Thiết kế sang trọng, hiệu năng mạnh mẽ.</p>
                        <div class="d-flex align-items-center position-relative">
                            <span class="shop-star">★★★★☆</span>
                            <span class="ps-1">4</span>
                            <a href="giohang.php" class="position-absolute end-0 btn btn-sm btn-outline-primary">
                                <i class="bi bi-cart-fill"></i>
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Sản phẩm 7 -->
            <div class="col-md-3">
                <a href="sanhamchitiet_dt.php" class="text-decoration-none text-dark">
                    <div class="shop-product-card position-relative">
                        <div class="shop-discount">-10%</div>
                        <span class="shop-installment">Trả góp 0%</span>
                        <img src="images/dienthoai/iphone14promax.png" alt="iPhone 14 Pro Max" class="img-fluid mb-2">
                        <h6>iPhone 14 Pro Max 256GB | Chính hãng VN/A</h6>
                        <p><strong class="text-danger">27.990.000₫</strong></p>
                        <p>RAM 6GB, 256GB</p>
                        <p>Màn hình Super Retina XDR, chip A16 Bionic mạnh mẽ.</p>
                        <div class="d-flex align-items-center position-relative">
                            <span class="shop-star">★★★★★</span>
                            <span class="ps-1">5</span>
                            <a href="giohang.php" class="position-absolute end-0 btn btn-sm btn-outline-primary">
                                <i class="bi bi-cart-fill"></i>
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Sản phẩm 8 -->
            <div class="col-md-3">
                <a href="sanhamchitiet_dt.php" class="text-decoration-none text-dark">
                    <div class="shop-product-card position-relative">
                        <div class="shop-discount">-12%</div>
                        <span class="shop-installment">Trả góp 0%</span>
                        <img src="images/dienthoai/iphone14pro.png" alt="iPhone 14 Pro" class="img-fluid mb-2">
                        <h6>iPhone 14 Pro 128GB | Chính hãng VN/A</h6>
                        <p><strong class="text-danger">24.990.000₫</strong></p>
                        <p>RAM 6GB, 128GB</p>
                        <p>Camera ProMotion, thiết kế sang trọng.</p>
                        <div class="d-flex align-items-center position-relative">
                            <span class="shop-star">★★★★☆</span>
                            <span class="ps-1">4</span>
                            <a href="giohang.php" class="position-absolute end-0 btn btn-sm btn-outline-primary">
                                <i class="bi bi-cart-fill"></i>
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Sản phẩm 9 -->
            <div class="col-md-3">
                <a href="sanhamchitiet_dt.php" class="text-decoration-none text-dark">
                    <div class="shop-product-card position-relative">
                        <div class="shop-discount">-8%</div>
                        <span class="shop-installment">Trả góp 0%</span>
                        <img src="images/dienthoai/iphone14plus.png" alt="iPhone 14 Plus" class="img-fluid mb-2">
                        <h6>iPhone 14 Plus 128GB | Chính hãng VN/A</h6>
                        <p><strong class="text-danger">22.990.000₫</strong></p>
                        <p>RAM 6GB, 128GB</p>
                        <p>Màn hình lớn 6.7 inch, pin bền bỉ.</p>
                        <div class="d-flex align-items-center position-relative">
                            <span class="shop-star">★★★★☆</span>
                            <span class="ps-1">4</span>
                            <a href="giohang.php" class="position-absolute end-0 btn btn-sm btn-outline-primary">
                                <i class="bi bi-cart-fill"></i>
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Sản phẩm 10 -->
            <div class="col-md-3">
                <a href="sanhamchitiet_dt.php" class="text-decoration-none text-dark">
                    <div class="shop-product-card position-relative">
                        <div class="shop-discount">-14%</div>
                        <span class="shop-installment">Trả góp 0%</span>
                        <img src="images/dienthoai/iphone14.png" alt="iPhone 14" class="img-fluid mb-2">
                        <h6>iPhone 14 128GB | Chính hãng VN/A</h6>
                        <p><strong class="text-danger">19.990.000₫</strong></p>
                        <p>RAM 6GB, 128GB</p>
                        <p>Thiết kế thời thượng, nhiều màu sắc.</p>
                        <div class="d-flex align-items-center position-relative">
                            <span class="shop-star">★★★★☆</span>
                            <span class="ps-1">4</span>
                            <a href="giohang.php" class="position-absolute end-0 btn btn-sm btn-outline-primary">
                                <i class="bi bi-cart-fill"></i>
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Sản phẩm 11 -->
            <div class="col-md-3">
                <a href="sanhamchitiet_dt.php" class="text-decoration-none text-dark">
                    <div class="shop-product-card position-relative">
                        <div class="shop-discount">-15%</div>
                        <span class="shop-installment">Trả góp 0%</span>
                        <img src="images/dienthoai/iphone13promax.png" alt="iPhone 13 Pro Max" class="img-fluid mb-2">
                        <h6>iPhone 13 Pro Max 256GB | Chính hãng VN/A</h6>
                        <p><strong class="text-danger">21.990.000₫</strong></p>
                        <p>RAM 6GB, 256GB</p>
                        <p>Hiệu năng A15 Bionic, pin siêu trâu.</p>
                        <div class="d-flex align-items-center position-relative">
                            <span class="shop-star">★★★★★</span>
                            <span class="ps-1">5</span>
                            <a href="giohang.php" class="position-absolute end-0 btn btn-sm btn-outline-primary">
                                <i class="bi bi-cart-fill"></i>
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Sản phẩm 12 -->
            <div class="col-md-3">
                <a href="sanhamchitiet_dt.php" class="text-decoration-none text-dark">
                    <div class="shop-product-card position-relative">
                        <div class="shop-discount">-12%</div>
                        <span class="shop-installment">Trả góp 0%</span>
                        <img src="images/dienthoai/iphone13pro.png" alt="iPhone 13 Pro" class="img-fluid mb-2">
                        <h6>iPhone 13 Pro 128GB | Chính hãng VN/A</h6>
                        <p><strong class="text-danger">19.490.000₫</strong></p>
                        <p>RAM 6GB, 128GB</p>
                        <p>Camera 3 ống kính, ProMotion 120Hz.</p>
                        <div class="d-flex align-items-center position-relative">
                            <span class="shop-star">★★★★☆</span>
                            <span class="ps-1">4</span>
                            <a href="giohang.php" class="position-absolute end-0 btn btn-sm btn-outline-primary">
                                <i class="bi bi-cart-fill"></i>
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Sản phẩm 13 -->
            <div class="col-md-3">
                <a href="sanhamchitiet_dt.php" class="text-decoration-none text-dark">
                    <div class="shop-product-card position-relative">
                        <div class="shop-discount">-18%</div>
                        <span class="shop-installment">Trả góp 0%</span>
                        <img src="images/dienthoai/iphone13.png" alt="iPhone 13" class="img-fluid mb-2">
                        <h6>iPhone 13 128GB | Chính hãng VN/A</h6>
                        <p><strong class="text-danger">15.990.000₫</strong></p>
                        <p>RAM 6GB, 128GB</p>
                        <p>Thiết kế trẻ trung, nhiều màu sắc.</p>
                        <div class="d-flex align-items-center position-relative">
                            <span class="shop-star">★★★★☆</span>
                            <span class="ps-1">4</span>
                            <a href="giohang.php" class="position-absolute end-0 btn btn-sm btn-outline-primary">
                                <i class="bi bi-cart-fill"></i>
                            </a>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Bạn có thể thêm sản phẩm khác ở đây -->
        </div>
    </div>
</main>


<?php
// Footer
require_once __DIR__ . '/footer.php';
?>