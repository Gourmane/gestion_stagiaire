<?php
session_start();
session_destroy();
$pdo = null ; 
header("Location: index.php");
exit;
?>