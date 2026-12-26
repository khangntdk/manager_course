<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}
$data=[
  'title'=> 'Đăng nhập hệ thông'
];
layout('header-auth', $data);
if(isLogin()){

    $token = getSession('token_login');
    $removeToken = delete('token_login',"token = '$token'");
    if($removeToken){
        removeSession('token_login');
        redirect('?module=auth&action=login');
    }else{
        setSessionFlash('msg', 'Lỗi hệ thống, vui lòng thử lại sau!');
        setSessionFlash('msg_type', 'danger');
    }
}else{
    setSessionFlash('msg', 'Lỗi hệ thống, vui lòng thử lại sau!');
    setSessionFlash('msg_type', 'danger');
}