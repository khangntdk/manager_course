<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}
// 1-Lấy id trên url
// 2- kiểm tra trong db course_category có id đó không
// 3- có -> kiểm tra table course có khóa học nào mang lĩnh vực đó khôg
// 4- hủy lĩnh vực muốn xóa trong khóa học ròi mới xóa lĩnh vực được
// 5-nếu không có khoa học nào có lĩnh vực muốn xóa thì  xóa luôn
$filter = filterData('GET');
if(!empty($filter)){
    //kiểm tra 
    $cateId = $filter['id'];
    $checkCate = getOne("SELECT * FROM course_category WHERE id = '$cateId'");
    if($checkCate){
        $checkCourse = getRows("SELECT * FROM course WHERE category_id ='$cateId'");
        if($checkCourse > 0 ){
            //thông báo lỗi còn tồn tại khóa học có lĩnh vực muốn xóa
            setSessionFlash('msg', 'Lĩnh vực đang còn khóa học!.');
            setSessionFlash('msg_type', 'danger');
            redirect('?module=course_category&action=list');
        }else{
            $deleteStatus = delete('course_category', "id= '$cateId'");
            if($deleteStatus){
                setSessionFlash('msg', 'Xóa thành công.');
                setSessionFlash('msg_type', 'success');
                redirect('?module=course_category&action=list');
            }
        }
    }else{
        //thoogn báo lỗi
        setSessionFlash('msg', 'Dữ liệu không tồn tại.');
        setSessionFlash('msg_type', 'danger');
        redirect('?module=course_category&action=list');
    }
}else{
    setSessionFlash('msg', 'Dữ liệu không tồn tại.');
    setSessionFlash('msg_type', 'danger');
    //thoongn báo lỗi
}