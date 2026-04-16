<?php
session_start();
$username_db = "admin";
$password_db = "123";

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == $username_db AND $password == $password_db) {
        $_SESSION['username'] = $username;
        
        header("Location: ../../../modul_14/tampil.php");
        exit();
    } else {
        header("Location: login_tugasmandiri.php?pesan=Username atau Password Salah");
        exit();
    }
}
?>