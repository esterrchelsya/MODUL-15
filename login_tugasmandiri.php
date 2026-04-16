<!DOCTYPE html>
<html>
<head>
    <title>Login Tugas Mandiri</title>
</head>
<body>
    <h2>Halaman Login - Tugas Mandiri</h2>
    <?php if(isset($_GET['pesan'])) { echo "<p style='color:red'>".$_GET['pesan']."</p>"; } ?>
    
    <form method="post" action="submit_tugasmandiri.php">
        Username <input type="text" name="username" required><br><br>
        Password <input type="password" name="password" required><br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
</body>
</html>