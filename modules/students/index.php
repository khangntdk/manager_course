<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}
$data =[
    'title'=> 'Học viên'
];
layout('header',$data);
layout('sidebar');

$filter = filterData();
$keyword = '';
if(isGet()){
    if(isset($filter['keyword'])){
        $keyword =$filter['keyword'];
    }
}

//lấy dữ liệu users
$permissionArr = [];
$userDetail =getAll("SELECT fullname, email, permission FROM users");
if(!empty($userDetail)){
    foreach($userDetail as $key => $item){
        $permissionJson = json_decode($item['permission'] ??'', true);
        $permissionArr[$key] = $permissionJson;
    }
}


?>
<div class="container m-5 ">
    <form action="" method="GET">
        <div class="row justify-content-center">
            <input type="hidden" name="module" value="students">
            <div class="col-7">
                <select name="keyword" id="" class="form-select form-control ">
                    <option value="">Chọn khóa học</option>
                    <?php 
                
                    $getCourseDateil = getAll("SELECT id, name FROM  course");
                    foreach($getCourseDateil as $item):
                ?>

                    <option value="<?php echo $item['id']; ?>" <?php if($keyword == $item['id']){echo 'selected';} ?>>
                        <?php echo $item['name']; ?></option>
                    <?php 
                    endforeach;
                ?>

                </select>
            </div>

            <div class="col-2">
                <button type="submit" class="btn btn-success">Duyệt</button>
            </div>
        </div>
    </form>
    <div class="row justify-content-center">
        <div class="col-9 m-3">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên học viên</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $dem= 0;
               foreach($permissionArr as $key => $item):
                if(!empty($item)):
                if(in_array($keyword,$item)):
            
            ?>
                    <tr>

                        <td><?php echo $dem; $dem++; ?></td>
                        <td><?php echo $userDetail[$key]['fullname']; ?></td>
                        <td><?php echo $userDetail[$key]['email']; ?></td>
                    </tr>
                    <?php
            endif;
        endif;
               endforeach;
            ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
layout('footer');
?>