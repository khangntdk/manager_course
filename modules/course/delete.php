<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}

$filter = filterData('GET');

if(!empty($filter)){
    $course_id = $filter['id'];
    $checkCourse = getOne("SELECT * FROM course WHERE id =  '$course_id'");
    if($checkCourse){
        delete('course',"id = '$course_id'");
        redirect('?module=course&action=list');
         setSessionFlash('msg', 'Xóa khóa học thành công.');
        setSessionFlash('msg_type', 'danger');
    }else{
        setSessionFlash('msg', 'Xóa khóa học thất bại!');
        setSessionFlash('msg_type', 'danger');
    }
}else{
    setSessionFlash('msg', 'Đã xảy ra lỗi!');
    setSessionFlash('msg_type', 'danger');
}