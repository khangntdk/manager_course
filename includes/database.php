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
function getRows($sql){
      global $conn;
      $stm = $conn ->prepare($sql);
      $stm->execute();
      $rel = $stm->rowCount();
      return $rel;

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

    global $conn;

    $keys = array_keys($data);
    $cot = implode(',', $keys);
    $place = ':' . implode(',:', $keys);

     $sql = "INSERT INTO $table($cot) VALUES($place)";//:name -> placeholder
   
      $stm = $conn -> prepare($sql);//sql injection
    
      //thuc thi cau lenh
   
      $rel = $stm -> execute($data);
      return $rel;

}

//update du lieu
function update($table, $data, $condition = ''){
    global $conn;
    $update = '';
    foreach($data as $key => $value){
        $update .= $key . '=:' . $key . ',';
    }
    $update = trim($update, ',');
   

    if(!empty($condition)){
        $sql= "UPDATE $table SET $update WHERE $condition ";
        
    }else{
        $sql= "UPDATE $table SET $update ";
    }

      //chuẩn bị câu lệnh
      $stm = $conn ->prepare($sql);
   
      //thực thi câu lệnh
    
        $rel = $stm -> execute($data);
        return $rel;
          
     
}

//ham xoa du lieu
function delete($table, $condition){
    global $conn;
    
    if(!empty($condition)){
        $sql = "DELETE FROM $table WHERE $condition";
    }else{
        $sql = "DELETE FROM $table";
    }
    
    $stm = $conn -> prepare($sql);

    $rel = $stm ->execute();
    return $rel;
    }

//hàm lấy id dữ liệu mới insert
function lastID(){
    global $conn;

    return $conn-> lastInsertID();
}