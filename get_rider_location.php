<?php
include 'db.php'; 

if (isset($_GET['order_id'])) {
    $order_id = mysqli_real_escape_string($conn, $_GET['order_id']);


    $sql = "SELECT lat, lng FROM delivery_locations WHERE order_id = '$order_id'";
    $res = mysqli_query($conn, $sql);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        
        
        header('Content-Type: application/json');
        echo json_encode([
            'lat' => (float)$row['lat'],
            'lng' => (float)$row['lng']
        ]);
    } else {
        
        header('Content-Type: application/json');
        echo json_encode(['lat' => null, 'lng' => null]);
    }
} else {

    header('Content-Type: application/json');
    echo json_encode(['error' => 'No Order ID provided']);
}
?>