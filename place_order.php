<?php
session_start();
include 'db.php'; 

header('Content-Type: application/json'); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $district = mysqli_real_escape_string($conn, $_POST['district']);
    $address = mysqli_real_escape_string($conn, $_POST['address']); 
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    
    $total_amount = 0;
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        // බඩු වල ගණන තීරණය කිරීම (50% discount එක ඇතුළුව)
        $counts = array_count_values($_SESSION['cart']);
        foreach ($counts as $id => $qty) {
            $id = mysqli_real_escape_string($conn, $id);
            $res = mysqli_query($conn, "SELECT price FROM books WHERE id = '$id'");
            if ($row = mysqli_fetch_assoc($res)) {
                $total_amount += ($row['price'] * 0.5 * $qty); 
            }
        }

        // Database එකට insert කිරීම
        // මෙතන table columns (customer_name, email ආදිය) නිවැරදිද බලන්න
        $sql = "INSERT INTO orders (customer_name, email, phone, district, address, total_amount, payment_method, status) 
                VALUES ('$name', '$email', '$phone', '$district', '$address', '$total_amount', '$payment_method', 'Pending')";

        if (mysqli_query($conn, $sql)) {
            $order_id = mysqli_insert_id($conn); 

            // Delivery locations table එකට insert කිරීම
            $sql_delivery = "INSERT INTO delivery_locations (customer_name, district, address, created_at) 
                             VALUES ('$name', '$district', '$address', NOW())";
            mysqli_query($conn, $sql_delivery);

            // සාර්ථක නම් Cart එක අයින් කරන්න
            unset($_SESSION['cart']); 
            
            // JavaScript එක බලාපොරොත්තු වන විදිහට order_id එක යැවීම
            echo json_encode(['order_id' => $order_id]);
        } else {
            echo json_encode(['error' => mysqli_error($conn)]);
        }
    } else {
        echo json_encode(['error' => 'Cart is empty']);
    }
}
?>