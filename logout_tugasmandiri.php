<?php
session_start();
session_unset();
session_destroy();

header("Location: login_tugasmandiri.php?pesan=Berhasil Logout");
exit();
?>