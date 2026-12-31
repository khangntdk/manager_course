<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}

$data=[
    'title'=>'Sửa khóa học'
];
layout('header', $data);
layout('sidebar');

$getData = filterData('GET');
$course_id = $getData['id'];
$courseData = getOne("SELECT * FROM course WHERE id='$course_id'");



if(isPost()){
  $filter = filterData();
    $errors=[];
    //validate name
    if(empty(trim($filter['name']))){
       $errors['name']['required']='Tên khóa học bắt buộc phải nhập';
    }else{
        if(strlen(trim($filter['name']))<5){
            $errors['name']['length']='Tên khóa học phải lớn hơn 5 ký tự';
    }
    }
    //validate slug
    if(empty(trim($filter['slug']))){
       $errors['slug']['required']='Slug bắt buộc phải nhập';
    }

    //validate description
    if(empty(trim($filter['description']))){
       $errors['description']['required']='Description bắt buộc phải nhập';
    }

    //validate price
    if(empty(trim($filter['price']))){
        $errors['price']['required']='Giá bắt buộc phải nhập';
    }


    if(empty($errors)){

    //xử lý thumbnail



        $dataUpdate = [
            'name'=> $filter['name'],
            'slug'=> $filter['slug'],
            'description'=> $filter['description'],
            'price'=> $filter['price'],
            'category_id'=>$filter['category_id'],
            'updated_at'=> date('Y-m-d H:i:s')
        ];
        if(!empty($_FILES['thumbnail']['name'])){
            $uploadDir = './templates/uploads/';
            if(!file_exists($uploadDir)){
                mkdir($uploadDir, 0777, true);//tạo mới thư mục upload nếu chưa có
            }

                $fileName = basename($_FILES['thumbnail']['name']);

                $targetFile = $uploadDir . time() . '-' . $fileName;

                $thumb = '';
                $checkMove = move_uploaded_file($_FILES['thumbnail']['tmp_name'], $targetFile);
                $targetFile = ltrim($targetFile, '.');
                if($checkMove){
                    $thumb = $targetFile;
                }
                $dataUpdate['thumbnail']= $thumb;
        }
        $condition = "id=". $course_id;
        $updataStatus = update('course', $dataUpdate, $condition);
        if($updataStatus){
            setSessionFlash('msg', 'Thêm khóa học thành công.');
            setSessionFlash('msg_type', 'success');
            redirect('?module=course&action=list');
        }else{
            setSessionFlash('msg', 'Thêm khóa học thất bại.');
            setSessionFlash('msg_type', 'danger');
        }
        // echo '<pre>';
        // print_r($filter);
        // echo '</pre>';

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

    if(!empty($courseData)){
        $oldData = $courseData;
    }
    $errorsArr = getSessionFlash('errors');
?>

<div class="container add-user">
    <?php 
                    if(!empty($msg) && !empty($msg_type)){
                         getMsg($msg, $msg_type) ;
                    }
                ?>
    <form action="" method="POST" enctype="multipart/form-data">
        <h2>Thêm khóa học</h2>
        <hr>
        <div class="row">
            <div class="col-6 pb-3">
                <label for="name">Tên khóa học</label>
                <input name="name" id="name" type="text" class="form-control" value="<?php
                        if(!empty($oldData)){
                            echo oldData($oldData,'name');
                        }
                           ?>" placeholder="Tên khóa học">
                <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'name');
                        }
                        ?>
            </div>
            <div class="col-6 pb-3">
                <label for="slug">Slug</label>
                <input name="slug" id="slug" type="text" class="form-control" value="<?php
                        if(!empty($oldData)){
                            echo oldData($oldData,'slug');
                        }
                           ?>" placeholder="Đường dẫn">
                <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'slug');
                        }
                        ?>
            </div>
            <div class="col-6 pb-3">
                <label for="description">Mô tả khóa học</label>
                <input name="description" id="description" type="text" class="form-control" value="<?php
                        if(!empty($oldData)){
                            echo oldData($oldData,'description');
                        }
                           ?>" placeholder="Description">
                <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'description');
                        }
                        ?>
            </div>
            <div class="col-6 pb-3">
                <label for="price">Giá</label>
                <input name="price" id="price" type="text" class="form-control" value="<?php
                        if(!empty($oldData)){
                            echo oldData($oldData,'price');
                        }
                           ?>" placeholder="Price">
                <?php  
                        if(!empty($errorsArr)){
                            echo formError($errorsArr, 'price');
                        }
                        ?>
            </div>
            <div class="col-6 pb-3">
                <label for="thumbnail">Thumbnail</label>
                <input name="thumbnail" id="thumbnail" type="file" class="form-control" placeholder="Địa chỉ">
                <img width="200px;"
                    src="<?php echo _HOST_URL; ?><?php echo !empty($oldData['thumbnail']) ? $oldData['thumbnail'] : false; ?>"
                    id="previewImage" class="preview-image p-3" alt="">
            </div>
            <div class="col-3 pb-3">
                <label for="course">Lĩnh vực</label>
                <select name="category_id" id="course" class="form-select form-control">
                    <?php
                    $getCate = getAll("SELECT * FROM course_category");
                    foreach($getCate as $item):
                ?>
                    <option value="<?php echo $item['id'] ?>"
                        <?php echo ($oldData['category_id'] == $item['id']) ? 'selected' :false; ?>>
                        <?php echo $item['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div>
        <button type="submit" class="btn btn-success">Xác nhận</button>
    </form>
</div>
<script>
const thumbInput = document.getElementById('thumbnail');
const previewImg = document.getElementById('previewImage');
thumbInput.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.setAttribute('src', e.target.result);
            previewImg.style.display = 'block!impotant';
        }
        reader.readAsDataURL(file);
    } else {
        previewImg.style.display = 'none';
    }
});
</script>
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

<?php
layout('footer');

?>