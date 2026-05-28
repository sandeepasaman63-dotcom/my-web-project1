<?php
session_start();

if (isset($_GET['id']) && isset($_SESSION['cart'])) {
    $id = $_GET['id'];
    
    
    $key = array_search($id, $_SESSION['cart']);
    
    
    if ($key !== false) {
        unset($_SESSION['cart'][$key]);
        
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}


header("Location: view_cart.php");
exit();
?>