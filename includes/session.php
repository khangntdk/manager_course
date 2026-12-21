<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}

// Set session
function setSession($key, $value){
    if(!empty(session_id())){
        $_SESSION[$key] = $value;
        return true;
    }
    return false;
}

// Lay data tu session
function getSession($key = ''){
    if(empty($key)){
        return $_SESSION;
    }else{
        if(isset($_SESSION[$key])){
            return $_SESSION[$key];
        }
    }
    return false;
}

// Xoa session
function removeSession($key = ''){
    if(!empty($key)){
        if(isset($_SESSION[$key])){
            unset($_SESSION[$key]);
            return true;
        }
        return false;
    }else{
        session_destroy();
        return true;
    }
}

// Tao session flash
function setSessionFlash($key, $value){
    $key = $key . 'Flash';
    return setSession($key, $value);
}

// Lay session flash
function getSessionFlash($key){
    $key = $key . 'Flash';
    $rel = getSession($key);
    removeSession($key);
    return $rel;
}