<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}
$data=[
  'title'=> 'Đăng ký tài khoản'
];
layout('header-auth', $data);

if(!empty($_POST))
    $filterArr = filterData('POST');
echo '<pre>';
print_r($filterArr);
echo '</pre>';

?>

<section class="vh-100">
    <div class="container-fluid h-custom">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-md-9 col-lg-6 col-xl-5">
                <img src="<?php echo _HOST_URL_TEMPLATES; ?>/assets/image/draw2.webp" class="img-fluid"
                    alt="Sample image">
            </div>
            <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
                        <h2 class=" fw-normal mb-̀ me-3">Đăng ký tài khoản</h2>

                    </div>

                    <div class="divider d-flex align-items-center my-4">
                        <p class="text-center fw-bold mx-3 mb-0">Or</p>
                    </div>

                    <!--name, Email, sst, mk, nhap lai mk input -->
                    <!-- Name -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="fullname" type="text" class="form-control form-control-lg" placeholder="Họ tên" />
                        <!-- emai;l -->
                    </div>
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="email" type="email" class="form-control form-control-lg"
                            placeholder="Địa chỉ email" />

                    </div>

                    <!-- sdt -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="phone" type="text" class="form-control form-control-lg"
                            placeholder="Số điện thoại" />

                    </div>
                    <!-- password -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="password" type="password" class="form-control form-control-lg"
                            placeholder="Nhập mật khẩu" />

                    </div>

                    <!-- Password again -->
                    <div data-mdb-input-init class="form-outline mb-3">
                        <input name="password_confirm" type="password" class="form-control form-control-lg"
                            placeholder="Nhập lại mật khẩu" />

                    </div>



                    <div class="text-center text-lg-start mt-4 pt-2">
                        <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg"
                            style="padding-left: 2.5rem; padding-right: 2.5rem;">Đăng ký</button>
                        <p class="small fw-bold mt-2 pt-1 mb-0">Bạn đã có tài khoản? <a
                                href="<?php echo _HOST_URL; ?>?module=auth&action=login" class="link-danger">Đăng nhập
                                ngay</a></p>
                    </div>

                </form>
            </div>
        </div>
    </div>

</section>


<?php

      layout('footer');

      
      
      ?>