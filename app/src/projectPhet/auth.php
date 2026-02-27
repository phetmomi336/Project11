<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: /project11/app/src/projectPhet/login.php");
    exit;
}