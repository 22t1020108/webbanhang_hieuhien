<?php
require_once __DIR__ . '/header.php';
?>

<div class="bg-light">
    <div class="container py-5">
        <div class="row">
            <!-- Profile Header -->
            <div class="col-12 mb-4">
                <div class="text-center">
                    <div class="position-relative d-inline-block">
                        <img style="width: 200px; height: 200px;" src="images/logo/avt.jpg"
                            class="rounded-circle profile-pic" alt="Profile Picture">
                        <button class="btn btn-primary btn-sm position-absolute bottom-0 end-0 rounded-circle">
                            <i class="fas fa-camera"></i>
                        </button>
                    </div>
                    <h3 class="mt-3 mb-1">Lê Hiếu Hiền</h3>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <!-- Sidebar -->
                            <div class="col-lg-3 border-end">
                                <div class="p-4">
                                    <div class="nav flex-column nav-pills">
                                        <a class="nav-link active" href="#"><i class="fas fa-user me-2"></i>Thông tin cá
                                            nhân</a>
                                        <a class="nav-link" href="#"><i class="fas fa-bell me-2"></i>Đơn hàng của
                                            tôi</a>
                                    </div>
                                </div>
                            </div>

                            <!-- Content Area -->
                            <div class="col-lg-9">
                                <div class="p-4">
                                    <!-- Personal Information -->
                                    <div class="mb-4">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Họ</label>
                                                <input type="text" class="form-control" value="Lê">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Tên</label>
                                                <input type="text" class="form-control" value="Hiếu Hiền">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" value="lehieuhienqh@gmail.com">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Số điện thoại</label>
                                                <input type="tel" class="form-control" value="+84 862 356 073">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Tiểu sử</label>
                                                <textarea class="form-control" rows="4">Hẹ hẹ hẹ </textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
// Footer
require_once __DIR__ . '/footer.php';
?>