<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}

$data=[
    'title'=>'Chỉnh sửa người dùng'
];
layout('header', $data);
layout('sidebar');

$getData = filterData('GET');
if(!empty($getData['id'])){
    $user_id = $getData['id'];
    $detailUser = getOne("SELECT * FROM users WHERE id = '$user_id'");
    if(empty($detailUser)){
        setSessionFlash('msg', 'Người dùng không tồn tại.');
        setSessionFlash('msg_type', 'danger');
        redirect('?module=users&action=list');
    }
}else{
    setSessionFlash('msg', 'Vui lòng kiểm tra lại.');
    setSessionFlash('msg_type', 'danger');
    redirect('?module=users&action=list');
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
            'group_id'=> $filter['group_id'],
            'status'=>$filter['status'],
            'avatar'=>'/templates/uploads/defaultavt.png',
            'address'=> (!empty($filter['address']) ? $filter['address'] : null),
            'updated_at'=> date('Y-m-d H:i:s')
        ];

        if(!empty($filter['password'])){
            $dataUpdate['password'] = password_hash($filter['password'], PASSWORD_DEFAULT);
        }
        $condition = "id=".$user_id;
        $updateStatus = update('users', $dataUpdate, $condition);
        if($updateStatus){
            setSessionFlash('msg', 'Cập nhật người dùng thành công.');
            setSessionFlash('msg_type', 'success');
            redirect('?module=users&action=list');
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
    <form action="" method="POST">
        <h2>Chỉnh sửa người dùng</h2>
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
            <div class="col-3 pb-3">
                <label for="group">Phân quyền người dùng</label>
                <select name="group_id" id="group" class="form-select form-control">
                    <?php
                    $getGroup = getAll("SELECT * FROM `groups`");
                    foreach($getGroup as $item):
                ?>
                    <option value="<?php echo $item['id'] ?>"
                        <?php echo ($oldData['group_id'] == $item['id']) ? 'selected' : false; ?>>
                        <?php echo $item['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-3 pb-3">
                <label for="status">Trạng thái</label>
                <select class="form-select form-control" name="status" id="status">
                    <option value="0" <?php echo ($oldData['status'] == 0) ? 'selected' : false; ?>>Chưa kích hoạt
                    </option>
                    <option value="1" <?php echo ($oldData['status'] == 1) ? 'selected' : false; ?>>Đã kích hoạt
                    </option>
                </select>
            </div>

        </div>
        <button type="submit" class="btn btn-success">Xác nhận</button>
        <a href="?module=users&action=list" class="btn btn-primary">Quay lại</a>
    </form>
</div>

<?php
layout('footer');

?>