<?php
session_start();
unset($_SESSION['cart']); 
header("Location: my_project3.php");
exit();
?>