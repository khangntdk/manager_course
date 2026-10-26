<?php
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    session_start();//tạo mới một phiên làm việc
    ob_start();

    require_once('config.php');
    require_once('./includes/connect.php');
    require_once('./includes/database.php');
$data = [
            'name'=> 'khang',
            'slug'=> 'khang-nhu',
            
        
        ];

    //$rel = getOne("SELECT * FROM course");
    insert('course_category', $data);
    // echo '<pre>';
    // print_r ($rel);
    // echo '</pre>';
    die();


    $module = _MODULES;
    $action = _ACTION;

    // require_once('./modules/auth/login.php');
    if(!empty($_GET['module'])){
        $module = $_GET['module'];
        
    }

    if(!empty($_GET['action'])){
        $action = $_GET['action'];

    }

    $path = 'modules/'.$module.'/'.$action.'.php';


    if(!empty($path)){
        if(file_exists($path)){
           
            require_once $path;

        }else {
            require_once './modules/errors/404.php';
        }

    }else {
        require_once './modules/errors/500.php';
    }
    
    
    
  