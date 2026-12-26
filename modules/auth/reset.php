<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}
$data=[
  'title'=> 'Đặt lại mật khẩu'
];
layout('header-auth', $data);

$filterGet = filterData('GET');
if(!empty($filterGet['token'])){
    $tokenReset = $filterGet['token'];
}

if(!empty($tokenReset)){
    //check token có chính xác hay không
    $checkToken = getOne("SELECT * FROM users WHERE forget_token = '$tokenReset'");
    if(!empty($checkToken)){
        if(isPost()){
            $filter = filterData();
            $errors=[];
        //validate password
        if(empty($filter['password'])){
        $errors['password']['required']='Mật khẩu bắt buộc phải nhập';
        }else{
        //maat khẩu phải lớn hơn 6 ký tự
        if(strlen(trim($filter['password']))<6){
            $errors['password']['check']='Mật khẩu phải ít nhất 6 ký tự';
        }
        }

        //valadate confirm password
        if(empty($filter['confirm_password'])){
            $errors['confirm_password']['required']='Vui lòng nhập lại mật khẩu';
        }else{
            //maat khẩu phải lớn hơn 6 ký tự
            if(trim($filter['password']) !== trim($filter['confirm_password'])){
                $errors['confirm_password']['check']='Mật khẩu không khớp';
            }
        }

    if(empty($errors)){
        $password = password_hash($filter['password'], PASSWORD_DEFAULT);
        $data = [
            'password'=> $password,
            'forget_token'=> null,
            'updated_at'=> date('Y-m-d H:i:s')
        ];
        $condition = "id= ". $checkToken['id'];
        $updateStatus = update('users', $data, $condition);
        if($updateStatus){
                $emailTo = $checkToken['email'];
                $subject = 'Đổi mật khẩu tài khoản thành công hệ thống!';
                $content = 'Chúc mừng bạn đã đổi mật khẩu thành công';
                $content .= 'Nếu không phải bạn đổi mật khẩu, hãy liên hệ với admin!<br>';
                $content .= 'Cảm ơn các bạn đã ủng hộ KYAN!!';
                //gửi mail
                sendMail($emailTo, $subject, $content);
                
                setSessionFlash('msg', 'Gửi yêu cầu thành công, vui lòng kiểm tra email!');
                setSessionFlash('msg_type', 'success');
        }else{
            setSessionFlash('msg', 'Đã có lỗi xảy ra, vui  thử lại sau!');
            setSessionFlash('msg_type', 'danger');
        }
    }else{
        setSessionFlash('msg', 'Dữ liệu không hợp lệ, vui lòng kiểm tra lại!');
        setSessionFlash('msg_type', 'danger');
        setSessionFlash('oldData', $filter);
        setSessionFlash('errors', $errors);
    }


    }
    }else{
        getMsg('Liên kết đã hết hạn hoặc không tồn tại!', 'danger');

    }
}else{

        getMsg('Liên kết đã hết hạn hoặc không tồn tại!', 'danger');
}



    $msg = getSessionFlash('msg');
    $msg_type= getSessionFlash('msg_type');
    $oldData = getSessionFlash('oldData');
    $errorsArr = getSessionFlash('errors');


?>

<section class="vh-100">
    <div class="container-fluid h-custom">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-md-9 col-lg-6 col-xl-5">
                <img src="<?php echo _HOST_URL_TEMPLATES; ?>/assets/image/draw2.webp" class="img-fluid"
                    alt="Sample image">
            </div>
            <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                <?php 
                    if(!empty($msg) && !empty($msg_type)){
                        getMsg($msg, $msg_type) ;
                    }
                ?>
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
                        <h2 class=" fw-normal mb-̀ me-3">Đặt lại mật khẩu</h2>

                    </div>

                    <div class=" d-flex align-items-center my-4">
                        <p class="text-center fw-bold mx-3 mb-0"></p>
                    </div>

                    <!-- password mới -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="password" type="password" class="form-control form-control-lg"
                            placeholder="Nhập mật khẩu mới" />
                        <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'password');
                        }
                        ?>
                    </div>
                    <!-- nhập lại mk mới -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="confirm_password" type="password" class="form-control form-control-lg"
                            placeholder="Nhập lại mật khẩu mới" />
                        <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'confirm_password');
                        }
                        ?>
                    </div>

                    <div class="text-center text-lg-start mt-4 pt-2">
                        <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg"
                            style="padding-left: 2.5rem; padding-right: 2.5rem;">Gửi</button>
                        <p> <a href="<?php echo _HOST_URL; ?>?module=auth&action=login" class="link-danger">Đăng
                                nhập</a></p>
                    </div>

                </form>
            </div>
        </div>
    </div>

</section>


<?php

layout('footer');
      
      
      ?>