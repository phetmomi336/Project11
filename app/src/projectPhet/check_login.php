<?php
session_start();
include "connect.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM member WHERE username = '$username'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();

    // ตอนนี้ password ยังเป็นข้อความธรรมดา
    if ($password == $row['password']) {
        $_SESSION['username'] = $row['username'];
        header("Location: home.php");
        exit;
    } else {
        echo "รหัสผ่านไม่ถูกต้อง";
    }

} else {
    echo "ไม่พบผู้ใช้นี้";
}
?>