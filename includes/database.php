<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}

//hàm truy vấn nhiều dòng dữ liệu
function getAll($sql){
      global $conn;
      $stm = $conn ->prepare($sql);
      $stm->execute();
      $result= $stm->fetchAll(PDO::FETCH_ASSOC);
      return $result;

}

//truy vấn 1 dòng dữ liệu
function getOne($sql){
      global $conn;
      $stm = $conn ->prepare($sql);
      $stm->execute();
      $result= $stm->fetch(PDO::FETCH_ASSOC);
      return $result;

}

//hàm insert dữ liệu
function insert($table, $data){
    /*
        $data = [
            'name'=> 'khang',
            'email'=> 'duykhang2403@gmail.com',
            'phone'=> '0345625330'
        
        ];
    
    */
    global $conn;

    $keys = array_keys($data);
    $cot = implode(',', $keys);
    $place = ':' . implode(',:', $keys);

     $sql = "INSERT INTO $table($cot) VALUES($place)";//:name -> placeholder
    echo $sql;
      $stm = $conn -> prepare($sql);//sql injection
      //data cần insert
   
       $stm -> execute($data);

}