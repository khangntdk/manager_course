<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}
$data=[
  'title'=> 'Quên mật khẩu'
];
layout('header-auth', $data);

if(isPost()){
    $filter = filterData();
    $errors=[];
//validate email
    if(empty(trim($filter['email']))){
        $errors['email']['required']='Email bắt buộc phải nhập';
    }else{
        if(!validateEmail(trim($filter['email']))){
            $errors['email']['isEmail']='Email không đúng định dạng';
        }
    }
    
    if(empty($errors)){
      //xử lý và gửi mail
      if(!empty($filter['email'])){
        $email = $filter['email'];

        $checkEmail = getOne("SELECT * FROM users WHERE email = '$email' ");
        if(!empty($checkEmail)){
            //upodate forrgot token vào bảng user
            $forgot_token = sha1(uniqid() . time());
            $data = [
                'forget_token'=> $forgot_token
            ];
            $conditon = "id=".$checkEmail['id'];
            $updateStatus = update('users',$data, $conditon);
            if($updateStatus){
                $emailTo = $email;
                $subject = 'Reset mật khẩu tài khoản hệ thống!';
                $content = 'Bạn đang yêu cầu reset mật khẩu trên KYAN';
                $content .= ' Nhấn vào link bên dưới để reset mật khẩu<br>';
                $content .= _HOST_URL . '/?module=auth&action=reset&token='.$forgot_token . '<br>';
                $content .= 'Cảm ơn các bạn đã ủng hộ KYAN!!';
                //gửi mail
                sendMail($emailTo, $subject, $content);
                
                setSessionFlash('msg', 'Gửi yêu cầu thành công, vui lòng kiểm tra email!');
                setSessionFlash('msg_type', 'success');
            }else{
                setSessionFlash('msg', 'Đã xảy ra lỗi, vui lòng kiểm tra lại!');
                setSessionFlash('msg_type', 'danger');
            }
        }
      }
    }else{
        setSessionFlash('msg', 'Dữ liệu không hợp lệ, vui lòng kiểm tra lại!');
        setSessionFlash('msg_type', 'danger');
        setSessionFlash('oldData', $filter);
        setSessionFlash('errors', $errors);
    }
}


    $msg= getSessionFlash('msg');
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
                        <h2 class=" fw-normal mb-̀ me-3">Quên mật khẩu</h2>

                    </div>

                    <div class=" d-flex align-items-center my-4">
                        <p class="text-center fw-bold mx-3 mb-0"></p>
                    </div>

                    <!-- Email input -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input value="<?php
                        if(!empty($oldData)){
                            echo oldData($oldData,'email');
                        }
                           ?>" name="email" type="email" id="form3Example3" class="form-control form-control-lg"
                            placeholder="Địa chỉ email" />
                        <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'email');
                        }
                        ?>


                    </div>

                    <div class="text-center text-lg-start mt-4 pt-2">
                        <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg"
                            style="padding-left: 2.5rem; padding-right: 2.5rem;">Gửi</button>

                    </div>

                </form>
            </div>
        </div>
    </div>

</section>


<?php

        layout('footer');
      
  ?>