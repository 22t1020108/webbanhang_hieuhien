<?php
require_once __DIR__ . '/header.php';
?>



<!-- Main -->
<main class="pt-5 pb-5">
    <section class="pt-5 pb-5">
        <div class="container-fluid h-custom">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-md-9 col-lg-6 col-xl-5">
                    <img src="../images/logo/dangnhap.jpg" class="img-fluid" alt="Sample image">
                </div>
                <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                    <form method="post" action="controller/xacnhanmatkhauxuly.php">
                        <!-- Email input -->
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="text" name="matkhaumoi" class="form-control form-control-lg" required />
                            <label class="form-label">Nhập mật khẩu mới</label>
                        </div>

                        <!-- Password input -->
                        <div data-mdb-input-init class="form-outline mb-3">
                            <input type="password" name="nhaplaimatkhau" class="form-control form-control-lg"
                                required />
                            <label class="form-label">Nhập lại mật khẩu</label>
                        </div>
                        <?php
                        if (isset($_SESSION['success'])) {
                            echo '<div class="alert alert-success text-center">' . htmlspecialchars($_SESSION['success']) . '</div>';
                            unset($_SESSION['success']);
                        }
                        if (isset($_SESSION['error'])) {
                            echo '<div class="alert alert-danger text-center">' . htmlspecialchars($_SESSION['error']) . '</div>';
                            unset($_SESSION['error']);
                        }
                        ?>
                        <div class="text-center text-lg-start mt-4 pt-2">
                            <button type="submit" data-mdb-button-init data-mdb-ripple-init
                                class="btn btn-primary btn-lg" style="padding-left: 2.5rem; padding-right: 2.5rem;">ĐỔI
                                MẬT KHẨU</button>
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