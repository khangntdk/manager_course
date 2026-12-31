<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}

$data=[
    'title'=>'Profile người dùng'
];
layout('header', $data);
layout('sidebar');

// $getData = filterData('GET');
// if(!empty($getData['id'])){
//     $user_id = $getData['id'];
//     $detailUser = getOne("SELECT * FROM users WHERE id = '$user_id'");
//     if(empty($detailUser)){
//         setSessionFlash('msg', 'Người dùng không tồn tại.');
//         setSessionFlash('msg_type', 'danger');
//         redirect('?module=users&action=list');
//     }
// }else{
//     setSessionFlash('msg', 'Vui lòng kiểm tra lại.');
//     setSessionFlash('msg_type', 'danger');
//     redirect('?module=users&action=list');
// }
//lấy thông tin user
$token = getSession('token_login');
if(!empty($token)){
    $checkTokenLogin = getOne("SELECT * FROM token_login WHERE token = '$token'");
    if(!empty($checkTokenLogin)){
        $user_id = $checkTokenLogin['user_id'];
        $detailUser = getOne("SELECT * FROM users WHERE id= '$user_id'");
    }
}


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
    if($filter['email'] != $detailUser['email']){
        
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
    if(!empty($filter['password'])){
        //maat khẩu phải lớn hơn 6 ký tự
        if(strlen(trim($filter['password']))<6){
            $errors['password']['check']='Mật khẩu phải ít nhất 6 ký tự';
        }
        
        
    }

    if(empty($errors)){
        $dataUpdate = [
            'fullname'=> $filter['fullname'],
            'email'=> $filter['email'],
            'phone'=> $filter['phone'],
            'avatar' => $detailUser['avatar'],
            'address'=> (!empty($filter['address']) ? $filter['address'] : null),
            'updated_at'=> date('Y-m-d H:i:s')
        ];

        if(!empty($_FILES['avatar']['name'])){
            $uploadDir = './templates/uploads/';
            if(!file_exists($uploadDir)){
                mkdir($uploadDir, 0777, true);//tạo mới thư mục upload nếu chưa có
            }

                $fileName = basename($_FILES['avatar']['name']);

                $targetFile = $uploadDir . time() . '-' . $fileName;

                $thumb = '';
                $checkMove = move_uploaded_file($_FILES['avatar']['tmp_name'], $targetFile);
                
                $targetFile = ltrim($targetFile, '.');
                if($checkMove){
                    $thumb = $targetFile;
                }
                $dataUpdate['avatar']= $thumb;
        }

        if(!empty($filter['password'])){
            $dataUpdate['password'] = password_hash($filter['password'], PASSWORD_DEFAULT);
        }
        $condition = "id=".$user_id;
        $updateStatus = update('users', $dataUpdate, $condition);
        if($updateStatus){
            setSessionFlash('msg', 'Cập nhật thành công.');
            setSessionFlash('msg_type', 'success');
            redirect('?module=users&action=profile');
        }else{
            setSessionFlash('msg', 'Cập nhật người dùng thất bại.');
            setSessionFlash('msg_type', 'danger');
        }
        // echo '<pre>';
        // print_r($filter);
        // echo '</pre>';

    }else{
            setSessionFlash('msg', 'Vui lòng kiểm tra dữ liệu nhập vào.');
            setSessionFlash('msg_type', 'danger');

        setSessionFlash('oldData', $filter);
        setSessionFlash('errors', $errors);
        
    }

    
    }
    $msg= getSessionFlash('msg');
    $msg_type= getSessionFlash('msg_type');
    $oldData = getSessionFlash('oldData');
    if(!empty($detailUser)){
        $oldData = $detailUser;
    }
    $errorsArr = getSessionFlash('errors');
?>

<div class="container add-user">
    <?php 
                    if(!empty($msg) && !empty($msg_type)){
                         getMsg($msg, $msg_type) ;
                    }
                ?>
    <form action="" method="POST" enctype="multipart/form-data">
        <h2>Profile người dùng</h2>
        <hr>
        <div class="row">
            <div class="col-6 pb-3">
                <label for="fullname">Họ và tên</label>
                <input name="fullname" id="fullname" type="text" class="form-control" value="<?php
                        if(!empty($oldData)){
                            echo oldData($oldData,'fullname');
                        }
                           ?>" placeholder="Họ tên">
                <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'fullname');
                        }
                        ?>
            </div>
            <div class="col-6 pb-3">
                <label for="email">Email</label>
                <input name="email" id="email" type="text" class="form-control" value="<?php
                        if(!empty($oldData)){
                            echo oldData($oldData,'email');
                        }
                           ?>" placeholder="Email">
                <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'email');
                        }
                        ?>
            </div>
            <div class="col-6 pb-3">
                <label for="phone">Số điện thoại</label>
                <input name="phone" id="phone" type="text" class="form-control" value="<?php
                        if(!empty($oldData)){
                            echo oldData($oldData,'phone');
                        }
                           ?>" placeholder="Số điện thoại">
                <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'phone');
                        }
                        ?>
            </div>
            <div class="col-6 pb-3">
                <label for="password">Mật khẩu</label>
                <input name="password" id="password" type="password" class="form-control" placeholder="Mật khẩu">
                <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'password');
                        }
                        ?>
            </div>
            <div class="col-6 pb-3">
                <label for="address">Địa chỉ</label>
                <input name="address" id="address" type="text" class="form-control" value="<?php
                        if(!empty($oldData)){
                            echo oldData($oldData,'address');
                        }
                           ?>" placeholder="Địa chỉ">
            </div>
            <!-- //avatar -->
            <div class="col-6 pb-3">
                <label for="avatar">Avatar</label>
                <input name="avatar" id="avatar" type="file" class="form-control" placeholder="Ảnh đại diện">
                <img width="200px;"
                    src="<?php echo _HOST_URL; ?><?php echo !empty($oldData['avatar']) ? $oldData['avatar'] : false; ?>"
                    id="previewImage" class="preview-image p-3" alt="">
            </div>

        </div>
        <button type="submit" class="btn btn-success">Xác nhận</button>
        <a href="?module=users&action=list" class="btn btn-primary">Quay lại</a>
    </form>
</div>
<script>
const avatarInput = document.getElementById('avatar');
const previewImg = document.getElementById('previewImage');
avatarInput.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.setAttribute('src', e.target.result);
            previewImg.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        previewImg.style.display = 'none';
    }
});
</script>

<?php
layout('footer');

?>