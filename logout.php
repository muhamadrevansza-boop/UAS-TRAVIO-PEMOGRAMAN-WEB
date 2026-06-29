<?php
session_start();
setcookie('username', '', time() - 86400, "/");
setcookie('remember', '', time() - 86400, "/");

session_destroy();

header("Location: login.php?logout=success");
exit();
?>
