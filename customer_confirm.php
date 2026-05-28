<?php
include 'db.php';

if(isset($_GET['id'])) {
    $order_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // 1. orders table එකෙන් දත්ත ලබා ගැනීම
    $query = "SELECT * FROM orders WHERE id = '$order_id'";
    $result = mysqli_query($conn, $query);
    $order = mysqli_fetch_assoc($result);

    if($order) {
        if($order['status'] == 'Received') {
            echo "<script>alert('Already Confirmed!'); window.close();</script>";
            exit();
        }

        $order_id_val = $order['id'];
        $total = $order['total_amount'];
        
        // 2. sales table එකට data insert කිරීම
        $insert = "INSERT INTO sales (order_id, book_name, category, quantity, price, total_amount) 
                   VALUES ('$order_id_val', 'Book Order', 'General', '1', '$total', '$total')";
        
        if(mysqli_query($conn, $insert)) {
            // 3. Status එක update කිරීම
            mysqli_query($conn, "UPDATE orders SET status = 'Received' WHERE id = '$order_id'");
            
            // ලස්සනට පෙන්වීමට HTML සහ JavaScript කොටස
            ?>
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <title>Confirming...</title>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <style>
                    body { font-family: 'Poppins', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background-color: #f8f9fa; }
                </style>
            </head>
            <body>
                <script>
                    // SweetAlert ලෝඩ් වී ඇත්දැයි පරීක්ෂා කිරීම (අන්තර්ජාලය නොමැති නම් සාමාන්‍ය alert එකක් පෙන්වයි)
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Confirmed!',
                            text: 'Delivery confirmed successfully. This window will close.',
                            icon: 'success',
                            timer: 2500,
                            showConfirmButton: false,
                            willClose: () => {
                                window.close();
                            }
                        }).then(() => {
                            // සමහර Browser වල window.close වැඩ නොකරන නිසා redirect එකක් තැබීම වඩාත් සුදුසුයි
                            window.location.href = "https://mail.google.com"; 
                        });
                    } else {
                        // Internet නොමැති විට ක්‍රියාත්මක වන කොටස
                        alert('✅ Delivery Confirmed Successfully!');
                        window.close();
                        window.location.href = "https://mail.google.com";
                    }
                </script>
            </body>
            </html>
            <?php
            exit();
        } else {
            echo "Database Error: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Invalid Order ID'); window.close();</script>";
    }
} else {
    echo "Access Denied.";
}
?>