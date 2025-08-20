<?php
require_once __DIR__ . '/header.php';
?>



<!-- Main -->
<main class="pt-5 pb-5">
    <section class="pt-5 pb-5">
        <div class="container-fluid h-custom">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <!-- Ảnh minh họa -->
                <div class="col-md-9 col-lg-6 col-xl-5">
                    <img src="images/logo/dangnhap.jpg" class="img-fluid" alt="Đăng ký tài khoản">
                </div>

                <!-- Form đăng ký -->
                <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                    <form action="#" method="POST">
                        <!-- Họ tên -->
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="text" name="ho_ten" class="form-control form-control-lg" required />
                            <label class="form-label">Họ và tên</label>
                        </div>

                        <!-- Gmail -->
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="email" name="email" class="form-control form-control-lg" required />
                            <label class="form-label">Gmail</label>
                        </div>

                        <!-- Số điện thoại -->
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="tel" name="so_dien_thoai" class="form-control form-control-lg"
                                pattern="[0-9]{10,11}" required />
                            <label class="form-label">Số điện thoại</label>
                        </div>

                        <!-- Mật khẩu -->
                        <div data-mdb-input-init class="form-outline mb-3">
                            <input type="password" name="mat_khau" class="form-control form-control-lg" required />
                            <label class="form-label">Mật khẩu</label>
                        </div>

                        <!-- Xác nhận mật khẩu -->
                        <div data-mdb-input-init class="form-outline mb-3">
                            <input type="password" name="xac_nhan_mat_khau" class="form-control form-control-lg"
                                required />
                            <label class="form-label">Xác nhận mật khẩu</label>
                        </div>

                        <!-- Nút đăng ký -->
                        <div class="text-center text-lg-start mt-4 pt-2">
                            <button type="submit" data-mdb-button-init data-mdb-ripple-init
                                class="btn btn-primary btn-lg" style="padding-left: 2.5rem; padding-right: 2.5rem;">ĐĂNG
                                KÝ</button>
                            <p class="small fw-bold mt-2 pt-1 mb-0">
                                Bạn đã có tài khoản?
                                <a href="dangnhap.php" class="link-primary">ĐĂNG NHẬP</a>
                            </p>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </section>
</main>


<?php
// Footer
require_once __DIR__ . '/footer.php';
?>