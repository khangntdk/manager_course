<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}
$data=[
  'title'=> 'Đăng nhập hệ thông'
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

    //validate password
    if(empty($filter['password'])){
        $errors['password']['required']='Mật khẩu bắt buộc phải nhập';
    }else{
        if(strlen(trim($filter['password']))<6){
            $errors['password']['check']='Mật khẩu phải ít nhất 6 ký tự';
        }
    }

    if(empty($errors)){

        //kiểm tra dl
        $email = $filter['email'];
        $password = $filter['password'];

        //kiểm tra email
        $checkEmail = getOne("SELECT * FROM users WHERE email = '$email'");

        if(!empty($checkEmail)){

            if(!empty($password)){

                $checkStatus = password_verify($password, $checkEmail['password']);

                if($checkStatus){

                    //tài khoản chỉ login một nơi
                    $user_id = $checkEmail['id'];
                    $checkAlready = getRows("SELECT * FROM token_login WHERE user_id = $user_id");

                    if($checkAlready > 0){

                        setSessionFlash('msg', 'Tài khoản đang đăng nhập nơi khác, vui lòng thử lại sau!');
                        setSessionFlash('msg_type', 'danger');
                        redirect('?module=auth&action=login');

                    }else{

                        //tạo token và insert vào bảng token_login
                        $token = sha1(uniqid() . time());

                        //gán token lên session
                        setSession('token_login', $token);

                        $data = [
                            'token'=> $token,
                            'user_id'=>$checkEmail['id'],
                            'created_at'=> date('Y-m-d H:i:s')
                        ];

                        $insertStatus = insert('token_login', $data);

                        if($insertStatus){

                            setSessionFlash('msg', 'Đăng nhập thành công!');
                            setSessionFlash('msg_type', 'success');

                            redirect('/');

                        }else{

                            setSessionFlash('msg', 'Đăng nhập không thành công!');
                            setSessionFlash('msg_type', 'danger');

                        }
                    }

                }else{

                    setSessionFlash('msg', 'Email hoặc mật khẩu không chính xác!');
                    setSessionFlash('msg_type', 'danger');

                }

            }

        }else{

            setSessionFlash('msg', 'Email hoặc mật khẩu không chính xác!');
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
                        getMsg($msg, $msg_type);
                    }
                ?>

                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
                        <h2 class="fw-normal mb-4 me-3">Đăng nhập tài khoản</h2>
                    </div>

                    <div class="divider d-flex align-items-center my-4">
                        <p class="text-center fw-bold mx-3 mb-0">Or</p>
                    </div>

                    <!-- Email input -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="email" value="<?php
                            if(!empty($oldData)){
                                echo oldData($oldData,'email');
                            }
                        ?>" type="email" id="form3Example3" class="form-control form-control-lg"
                            placeholder="Địa chỉ email" />

                        <?php  
                            if(!empty($errorsArr)){
                                echo formError($errorsArr, 'email');
                            }
                        ?>
                    </div>

                    <!-- Password input -->
                    <div data-mdb-input-init class="form-outline mb-3">
                        <input name="password" type="password" id="form3Example4" class="form-control form-control-lg"
                            placeholder="Nhập mật khẩu" />

                        <?php  
                            if(!empty($errorsArr)){
                                echo formError($errorsArr, 'password');
                            }
                        ?>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="<?php echo _HOST_URL; ?>?module=auth&action=forgot" class="text-body">
                            Quên mật khẩu?
                        </a>
                    </div>

                    <div class="text-center text-lg-start mt-4 pt-2">
                        <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg"
                            style="padding-left: 2.5rem; padding-right: 2.5rem;">
                            Đăng nhập
                        </button>

                        <p class="small fw-bold mt-2 pt-1 mb-0">
                            Bạn chưa có tài khoản?
                            <a href="<?php echo _HOST_URL; ?>?module=auth&action=register" class="link-danger">
                                Đăng ký
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
layout('footer');
?>