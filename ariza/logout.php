<?php
session_start(); //mevcut veya varolan oturuma girer 
session_destroy(); //geçmiş oturumları siler
header("Location: admin_login.php"); 
exit;
?>