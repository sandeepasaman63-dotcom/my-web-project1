<?php

require 'my_project/Exception.php';
require 'my_project/PHPMailer.php';
require 'my_project/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include 'db.php'; 

if(isset($_GET['order_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['order_id']);
    
    
    $res = mysqli_query($conn, "SELECT id, email FROM orders WHERE id = '$id'");
    $order = mysqli_fetch_assoc($res);

    if($order && !empty($order['email'])) {
        $to_email = $order['email'];
        
        $confirm_url = "http://localhost/my_project/customer_confirm.php?id=$id";

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'samankasun23@gmail.com'; 
            $mail->Password = 'rpejqahnzuqwmwjs'; 
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('samankasun23@gmail.com', 'BookShop');
            $mail->addAddress($to_email);
            $mail->isHTML(true);
            $mail->Subject = 'Your Order is on the way!';
            $mail->Body = "<h3>Hello!</h3><p>your order is coming soon.</p><a href='$confirm_url' style='background:green; color:white; padding:10px; text-decoration:none; border-radius:5px;'>I Received the Order</a>";

            if($mail->send()) {
                mysqli_query($conn, "UPDATE orders SET status = 'Shipped' WHERE id = '$id'");
                echo "<script>alert('Email Sent!'); window.location.href='view_orders.php';</script>";
            }
        } catch (Exception $e) {
            echo "Error: Email you faild sent to Email. {$mail->ErrorInfo}";
        }
    } else {
        echo "<script>alert('Error: Customer email not found!'); window.location.href='view_orders.php';</script>";
    }
}
?>