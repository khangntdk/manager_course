<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}

//set session
function setSession($key, $value){
    if(!empty(session_id())){
        $_SESSION[$key] = $value;
        return true;

    }
    return false;
    
}

//lay data tu session
function getSession($key = ''){
    if(!empty($key)){
        return $_SESSION;
    }else{
        if(isset($_SESSION[$key])){
            return $_SESSION[$key];
        }
    }
    return false;

}

//xoa session
function removeSession($key = ''){
    if(!empty($key)){
        session_destroy();
        return true;
    }else{
        if(isset($_SESSION[$key])){
            unset($_SESSION[$key]);
        }
        return true;
    }
    return false;

}

//tao session flash
function setSessionFlash($key, $value){
    $key = $key . 'Flash';
    $rel = setSession($key, $value);
    return $rel;
}

//lấy session flash

function getSessionFlash($key){
    $key = $key . 'FLash';
    $rel = getSession($key);
    removeSession($key);
    return $rel;
}