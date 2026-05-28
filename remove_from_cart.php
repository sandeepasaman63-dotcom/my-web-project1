<?php
session_start();

if (isset($_GET['id'])) {
    $book_id = $_GET['id'];

    if (isset($_SESSION['cart'])) {
    
        $key = array_search($book_id, $_SESSION['cart']);
        
    
        if ($key !== false) {
            unset($_SESSION['cart'][$key]);
            
            
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }
    }
}


header("Location: my_project3.php");
exit();
?>