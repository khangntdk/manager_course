<?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}

function layout($layoutName, $data=[]){
    if(file_exists(_PATH_URL_TEMPLATES . '/layouts/' . $layoutName . '.php')){
        require_once _PATH_URL_TEMPLATES . '/layouts/' . $layoutName . '.php' ;

    }
}

//Hàm gửi mail
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendMail($emailTo, $subject, $content){

$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_OFF;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'duykhang24032007@gmail.com';                     //SMTP username
    $mail->Password   = 'ekpv ouov uypb vtks';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('duykhang24032007@gmail.com', 'Kyan Course');
    $mail->addAddress($emailTo);     //Add a recipient

    //Content
    $mail->CharSet = 'UTF-8';
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = $subject;
    $mail->Body    = $content;

    $mail->send();
} catch (Exception $e) {
    echo "Gửi thất bại!!. Mailer Error: {$mail->ErrorInfo}";
}
}


//Phương thức get
function isGet(){
    if($_SERVER['REQUEST_METHOD'] == 'GET'){
        return true;
    }
    return false;
}

//Phương thức post
function isPost(){
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        return true;
    }
    return false;
}

//Hàm lọc dữ liệu
function filterData($method =''){
    $filterArr=[];
    if(empty($method)){
        if(isGet()){
            if(!empty($_GET)){
                foreach($_GET as $key => $value){
                    $key = strip_tags($key);
                    if(is_array($value)){
                        $filterArr[$key]=filter_var($_GET[$key], FILTER_SANITIZE_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);

                    }else{
                        $filterArr[$key]=filter_var($_GET[$key], FILTER_SANITIZE_SPECIAL_CHARS);
                    }
                }
            }
        }
        if(isPost()){
             if(!empty($_POST)){
                foreach($_POST as $key => $value){
                    $key = strip_tags($key);
                    if(is_array($value)){
                        $filterArr[$key]=filter_input(INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);

                    }else{
                        $filterArr[$key]=filter_input(INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS);
                    }
                }
            }
        }

    }else{
        if($method == 'GET'){   
            if(!empty($_GET)){
                foreach($_GET as $key => $value){
                    $key = strip_tags($key);
                    if(is_array($value)){
                        $filterArr[$key]=filter_var($_GET[$key], FILTER_SANITIZE_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);

                    }else{
                        $filterArr[$key]=filter_var($_GET[$key], FILTER_SANITIZE_SPECIAL_CHARS);
                    }
                }
            }
        }else if($method == 'POST'){
            if(!empty($_POST)){
                foreach($_POST as $key => $value){
                    $key = strip_tags($key);
                    if(is_array($value)){
                        $filterArr[$key]=filter_input(INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);

                    }else{
                        $filterArr[$key]=filter_input(INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS);
                    }
                }
            }
        }
    }
    return $filterArr;
}

//validate Email
function validateEmail($email){
    if(!empty($email)){
        $checkEmail = filter_var($email, FILTER_VALIDATE_EMAIL);

    }
    return $checkEmail;
}

//validateInt
function validateInt($number){
    if(!empty($number)){
        $checkNumber = filter_var($number, FILTER_VALIDATE_INT);
    }
    return $checkNumber;
}

//validate phone
function isPhone($phone){
    $phoneFirt = false;
    if($phone[0]==0){
        $phoneFirt = true;
        $phone = substr($phone, 1);
    }

    $checkPhone = false;
    if(validateInt($phone)){
        $checkPhone = true;
    }

    if($phoneFirt & $checkPhone){
        return true;
    }
    return false;
}

//msg fuction
function getMsg($msg, $type='success'){
    echo '<div class="annouce-message alert alert-' . $type . '">';
    echo $msg;
    echo '</div>';
}

//hiển thị lỗi
function formError($error, $fieldName){
    return (!empty($error[$fieldName])) ? '<div class="error">' . reset($error[$fieldName]) . '</div>' : false;
}

//hàm hiển thị lại giá trị cũ
function oldData($oldData, $fieldName){
    return (!empty($oldData[$fieldName])) ? $oldData[$fieldName] : null;
}

//hàm chuyển hướng
function redirect($path, $pathFull = false){
    if($pathFull){
        header("Location: $path");
        exit();

    }else{
        $url = _HOST_URL . $path;
        header("Location: $url");
        exit();
    }
}

//hàm kiểm tra đăng nhập
function isLogin(){
    $checkLogin = false;
    $tokenLogin = getSession('token_login');
    $checkToken = getOne("SELECT * FROM token_login WHERE token = '$tokenLogin'");
    if(!empty($checkToken)){
        $checkLogin = true;
    }else{
        removeSession('token_login');
    }
    return $checkLogin;
}