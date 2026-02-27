<?php
include "connect.php";

$username = $_POST['username'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

// 1) เช็กรหัสผ่านตรงกันไหม
if ($password != $confirm) {
    echo "รหัสผ่านไม่ตรงกัน";
    exit;
}

// 2) เช็ก username ซ้ำ
$check = "SELECT * FROM member WHERE username = '$username'";
$result = $conn->query($check);

if ($result->num_rows > 0) {
    echo "Username นี้มีคนใช้แล้ว";
    exit;
}

// 3) บันทึกข้อมูล (แบบง่าย ยังไม่ hash)
$sql = "INSERT INTO member (username, password)
        VALUES ('$username', '$password')";

if ($conn->query($sql)) {
    echo "สมัครสมาชิกสำเร็จ<script>window.location='login.php';</script>";
} else {
    echo "สมัครไม่สำเร็จ";
}
?>