<?php require_once 'includes/functions.php'; 
audit('LOGOUT'); 
logout_user();
 redirect('login.php');
