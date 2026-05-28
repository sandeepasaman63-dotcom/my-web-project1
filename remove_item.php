<?php
session_start();

if (isset($_GET['id'])) {
    $id_to_remove = $_GET['id'];

    
    if (($key = array_search($id_to_remove, $_SESSION['cart'])) !== false) {
        unset($_SESSION['cart'][$key]);
        
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}


header("Location: checkout.php");
exit();
?>