<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}

   try{
     if(class_exists('PDO')){
         $options = array(
         PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'
         ); 


        $dsn = _DRIVER . ':host=' . _HOST . "; dbname=" ._DB;
     
      $conn = new PDO ($dsn, _USER, _PASS, $options);
      

   }
      
   }catch(Exception $ex){
      
        require_once('modules/errors/404.php');
        die();
   }
   