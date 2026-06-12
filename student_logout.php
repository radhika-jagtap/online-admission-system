<?php

session_start();

/* REMOVE ONLY STUDENT SESSION */

unset($_SESSION['student_id']);
unset($_SESSION['user_id']);

session_destroy();

header("Location: login.html");
exit();

?>