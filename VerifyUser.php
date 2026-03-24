<?php
session_start();
require('connect.php');

if(isset($_POST['email']) && isset($_POST['password'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM personal WHERE perEmail='$email' AND perMobile='$password'";
    $result = $conn->query($sql);

    // ✅ เช็คว่ามี user จริงไหม
    if($result->num_rows > 0){

        // ✅ set session
        $_SESSION['email'] = $email;

        // ✅ redirect กลับหน้าที่มาก่อนหน้า
        if(isset($_SESSION['redirect_url'])){
            $redirect = $_SESSION['redirect_url'];
            unset($_SESSION['redirect_url']);
            header("Location: $redirect");
        } else {
            header("Location: DashboardMain.php");
        }
        exit();

    } else {
        echo "<script>
            alert('Email หรือ Password ไม่ถูกต้อง');
            window.location='index.php';
        </script>";
    }

} else {
    // ❌ ถ้าเข้ามาตรง ๆ
    header("Location: index.php");
    exit();
}
?>