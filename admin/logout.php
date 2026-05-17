<?php
require_once '../includes/init.php';
unset($_SESSION['admin_ok'], $_SESSION['admin_user']);
session_destroy();
header('Location: login.php');
exit;
