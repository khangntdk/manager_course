<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}

function layout($layoutName, $data=[]){
    if(file_exists(_PATH_URL_TEMPLATES . '/layouts/' . $layoutName . '.php')){
        require_once _PATH_URL_TEMPLATES . '/layouts/' . $layoutName . '.php' ;

    }
}