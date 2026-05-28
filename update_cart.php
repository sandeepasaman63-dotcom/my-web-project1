<?php
session_start();
header('Content-Type: application/json');

if (isset($_GET['id']) && isset($_GET['delta'])) {
    $id = $_GET['id'];
    $delta = (int)$_GET['delta'];

    if ($delta == 1) {

        $_SESSION['cart'][] = $id;
    } else if ($delta == -1) {
        
        $key = array_search($id, $_SESSION['cart']);
        if ($key !== false) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); 
        }
    }
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error']);
}
?>