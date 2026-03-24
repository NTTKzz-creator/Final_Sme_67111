<?php
session_start();

// ล้าง session ทั้งหมด
session_unset();
session_destroy();

// redirect กลับหน้า login
header("Location: VerifyUser.php");
exit();
?>