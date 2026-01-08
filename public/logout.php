<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

logoutUser();
redirect('login.php');
?>
