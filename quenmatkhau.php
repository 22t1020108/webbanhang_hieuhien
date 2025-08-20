<?php
// Header
require_once __DIR__ . '/header.php';
?>


<!-- Main -->
<main class="pt-5 pb-5">
    <section class="pt-5 pb-5">
        <div class="container-fluid h-custom">
            <div class="row d-flex justify-content-center align-items-center h-100">

                <!-- Ảnh minh họa -->
                <div class="col-md-9 col-lg-6 col-xl-5">
                    <img src="images/logo/dangnhap.jpg" class="img-fluid" alt="Quên mật khẩu">
                </div>

                <!-- Form quên mật khẩu -->
                <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                    <form action="controller/quenmatkhauxuly.php" method="POST">

                        <h4 class="mb-4">Quên mật khẩu</h4>

                        <!-- Email input -->
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="email" name="taikhoan" class="form-control form-control-lg" required />
                            <label class="form-label">Nhập email của bạn</label>
                        </div>
                        <?php
                        if (isset($_SESSION['error'])) {
                            echo '<div class="alert alert-danger text-center">' . htmlspecialchars($_SESSION['error']) . '</div>';
                            unset($_SESSION['error']);
                        }
                        ?>
                        <!-- Nút gửi yêu cầu -->
                        <div class="text-center text-lg-start mt-4 pt-2">
                            <button type="submit" data-mdb-button-init data-mdb-ripple-init
                                class="btn btn-primary btn-lg" style="padding-left: 2.5rem; padding-right: 2.5rem;">GỬI
                                YÊU CẦU</button>
                            <p class="small fw-bold mt-2 pt-1 mb-0">
                                <a href="dangnhap.php" class="link-primary">Quay lại đăng nhập</a>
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