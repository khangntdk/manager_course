<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}
$data=[
  'title'=> 'Đăng ký tài khoản'
];
layout('header-auth', $data);


if(isPost()){
  $filter = filterData();
    $errors=[];
    //validate fullname
    if(empty($filter['fullname'])){
       $errors['fullname']['required']='Họ tên bắt buộc phải nhập';
    }else{
        if(strlen(trim($filter['fullname']))<5){
            $errors['fullname']['length']='Họ tên phải lớn hơn 5 ký tự';
    }
    }

    //validate email
    if(empty(trim($filter['email']))){
        $errors['email']['required']='Email bắt buộc phải nhập';
    }else{
        if(!validateEmail(trim($filter['email']))){
            $errors['email']['isEmail']='Email không đúng định dạng';
        }else{
            $email= trim($filter['email']);
            $checkEmail = getRows("SELECT * FROM users WHERE email = '$email'");
            if($checkEmail>0){
                $errors['email']['check']='Email đã tồn tại';
            }
        }
    }

    //validate phone
    if(empty($filter['phone'])){
        $errors['phone']['required']='Số điện thoại bắt buộc phải nhập';
    }else{
        if(!isPhone(trim($filter['phone']))){
            $errors['phone']['isPhone']='Số điện thoại không đúng định dạng';
        }
    }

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
        //không lỗi
        $activeToken = sha1(uniqid().time());
        
        $data=[
            'fullname' => $filter['fullname'],
            'email' => $filter['email'],
            'password' => password_hash($filter['password'], PASSWORD_DEFAULT),
            'address' => $filter['address'] ?? '',
            'active_token' => $activeToken,
            'created_at' => date('Y-m-d H:i:s'),
            'group_id' => 1
            
        ];
        $insertStatus = insert('users', $data);
        if($insertStatus){
            $emailTo = $filter['email'];
            $subject = 'Email kích hoạt tài khoản hệ thống!';
            $content = 'Chúc mừng bạn đã đăng ký tài khoản thành công!';
            $content .= ' Nhấn vào link bên dưới để kích hoạt tài khoản<br>';
            $content .= _HOST_URL . '/?module=auth&action=active&token='.$activeToken . '<br>';
            $content .= 'Cảm ơn các bạn đã ủng hộ KYAN!!';
            //gửi mail

            sendMail($emailTo, $subject, $content);
            
            setSessionFlash('msg', 'Đăng ký thành công, kiểm tra email để kịch hoạt tài khoản!');
            setSessionFlash('msg_type', 'success');
            
        }else{
            setSessionFlash('msg', 'Đăng ký không thành công, vui lòng kiểm tra lại sau!');
            setSessionFlash('msg_type', 'danger');
        }
    }else{
            setSessionFlash('msg', 'Dữ liệu không hợp lệ, vui lòng kiểm tra lại!');
            setSessionFlash('msg_type', 'danger');

        setSessionFlash('oldData', $filter);
        setSessionFlash('errors', $errors);
        
    }

    $msg= getSessionFlash('msg');
    $msg_type= getSessionFlash('msg_type');
    $oldData = getSessionFlash('oldData');
    $errorsArr = getSessionFlash('errors');

    
}

  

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
                        <h2 class="fw-normal mb-4 me-3">Đăng ký tài khoản</h2>

                    </div>

                    <div class="divider d-flex align-items-center my-4">
                        <p class="text-center fw-bold mx-3 mb-0">Or</p>
                    </div>

                    <!--name, Email, sst, mk, nhap lai mk input -->
                    <!-- Name -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="fullname" value="<?php
                        if(!empty($oldData)){
                            echo oldData($oldData,'fullname');
                        }
                           ?>" type="text" class="form-control form-control-lg" placeholder="Họ tên" />
                        <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'fullname');
                        }
                        ?>
                    </div>
                    <!-- emai;l -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="email" value="<?php 
                        if(!empty($oldData)){
                            echo oldData($oldData,'email');
                        }
                           ?>" type="text" class="form-control form-control-lg" placeholder="Địa chỉ email" />
                        <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'email');
                        }
                        ?>

                    </div>

                    <!-- sdt -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="phone" value="<?php 
                        if(!empty($oldData)){
                            echo oldData($oldData,'phone');
                        }
                          ?>" type="text" class="form-control form-control-lg" placeholder="Số điện thoại" />
                        <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'phone');
                        }
                        ?>
                    </div>
                    <!-- password -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="password" type="password" class="form-control form-control-lg"
                            placeholder="Nhập mật khẩu" />
                        <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'password');
                        }
                        ?>
                    </div>

                    <!-- Password again -->
                    <div data-mdb-input-init class="form-outline mb-3">
                        <input name="confirm_password" type="password" class="form-control form-control-lg"
                            placeholder="Nhập lại mật khẩu" />
                        <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'confirm_password');
                        }
                        ?>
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