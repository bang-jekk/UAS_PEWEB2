<?php
session_start();
session_destroy();
header("Location: login_admin.php"); // Arahkan kembali ke login
exit();
?>