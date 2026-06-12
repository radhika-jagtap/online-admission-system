<?php

session_start();

/* REMOVE ONLY ADMIN SESSION */

unset($_SESSION['admin']);

session_destroy();

header("Location: admin_login.php");
exit();

?>