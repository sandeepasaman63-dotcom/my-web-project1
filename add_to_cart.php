<?php
session_start();

if (isset($_GET['id'])) {
    $book_id = $_GET['id'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }


    
    array_push($_SESSION['cart'], $book_id);

    header("Location: my_project3.php");
    exit();
}
?>