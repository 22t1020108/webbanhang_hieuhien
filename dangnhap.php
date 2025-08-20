<?php
require_once __DIR__ . '/header.php';
?>

<!-- Main -->
<main class="pt-5 pb-5">
    <section class="pt-5 pb-5">
        <div class="container-fluid h-custom">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-md-9 col-lg-6 col-xl-5">
                    <img src="images/logo/dangnhap.jpg" class="img-fluid" alt="Sample image">
                </div>
                <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                    <form method="post" action="kiemtradangnhap.php">
                        <!-- Email input -->
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="text" name="taikhoan" class="form-control form-control-lg" required />
                            <label class="form-label">Email hoặc số điện thoại</label>
                        </div>

                        <!-- Password input -->
                        <div data-mdb-input-init class="form-outline mb-3">
                            <input type="password" name="matkhau" class="form-control form-control-lg" required />
                            <label class="form-label">Mật khẩu</label>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <!-- Checkbox -->
                            <div class="form-check mb-0">
                                <input class="form-check-input me-2" type="checkbox" value="" id="form2Example3" />
                                <label class="form-check-label" for="form2Example3">
                                    Ghi nhớ tài khoản
                                </label>
                            </div>
                            <a href="quenmatkhau.php" class="text-body">Bạn quên mật khẩu?</a>
                        </div>

                        <div class="text-center text-lg-start mt-4 pt-2">
                            <button type="submit" data-mdb-button-init data-mdb-ripple-init
                                class="btn btn-primary btn-lg" style="padding-left: 2.5rem; padding-right: 2.5rem;">ĐĂNG
                                NHẬP</button>
                            <p class="small fw-bold mt-2 pt-1 mb-0">Bạn chưa có tài khoản? <a href="dangky.php"
                                    class="link-primary">ĐĂNG KÝ</a></p>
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