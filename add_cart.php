<?php
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];


    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }


    $_SESSION['cart'][] = $id;
}

if (isset($_SERVER['HTTP_REFERER'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
} else {
    header("Location: index.php");
}
exit();
?>