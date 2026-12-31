<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}



if(isPost()){
  $filter = filterData();
    $errors=[];
    //validate name
    if(empty(trim($filter['name']))){
       $errors['name']['required']='Tên lĩnh vực bắt buộc phải nhập';
    }
        //validate slug
    if(empty(trim($filter['slug']))){
           $errors['slug']['required']='Tên slug bắt buộc phải nhập';
        }
    
    if(empty($errors)){
        //insert data vào course_categotery
        $dataCate = [
            'name'=> $filter['name'],
            'slug' => $filter['slug'],
            'created_at'=> date('Y-m-d H:i:s')
        ];

        $insertStatus = insert('course_category', $dataCate);
        if($insertStatus){

         setSessionFlash('msg', 'Thêm thành công.');
            setSessionFlash('msg_type', 'success');
            redirect('?module=course_category&action=list');
        }else{
            setSessionFlash('msg', 'Thêm thất bại.');
            setSessionFlash('msg_type', 'danger');
            // redirect('?module=course_category&action=list');
        }
        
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
    $errorsArr = getSessionFlash('errors');


?>
<h2>Thêm mới</h2>
<form action="" method="POST">
    <div class="form-group">
        <label for="name">Tên lĩnh vực</label>
        <input name="name" id="name" type="text" class="form-control" placeholder="Thêm lĩnh vực" />
    </div>
    <div class="form-group">
        <label for="slug">Slug</label>
        <input name="slug" id="slug" type="text" class="form-control" placeholder="Slug" />
    </div>
    <button type="submit" class="btn btn-success m-3">Thêm</button>

</form>
<script>
//hàm giúp chuyển text thành slug
function createSlug(strig) {
    return strig.toLowerCase()
        .normalize('NFD') // chuyển ký tự có dấu thành tổ hợp: é -> e + '
        .replace(/[\u0300-\u036f]/g, '') // xóa dấu
        .replace(/đ/g, 'd') // thay đ -> d
        .replace(/[^a-z0-9\s-]/g, '') // xóa ký tự đặc biệt
        .trim() // bỏ khoảng trắng đầu/cuối
        .replace(/\s+/g, '-') // thay khoảng trắng => -
        .replace(/-+/g, '-'); // bỏ trùng dấu -
}

document.getElementById('name').addEventListener('input', function() {
    const getValue = this.value;
    document.getElementById('slug').value = createSlug(getValue);
});
</script>