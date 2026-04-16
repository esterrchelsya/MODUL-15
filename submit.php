<?php
session_start();
$username_db="admin";
$password_db="123";

$username = $_POST['username'];
$password = $_POST['password'];

if ($username==$username_db AND $password==$password_db) {
    $_SESSION['username'] = $username;
    echo "USERNAME : ".$username."<br>";

    echo "<p>Selamat datang <b>".$_SESSION['username']."</b></p>";
    echo "<p>Berikut ini menu navigasi Anda</p>";
    echo "<p><a href='hal1.php'>Menu 1</a><br>";
    echo "<a href='hal2.php'>Menu 2</a><br>";
    echo "<a href='hal3.php'>Menu 3</a></p>";
} else {
    echo "USERNAME ATAU PASSWORD SALAH";
}
?>