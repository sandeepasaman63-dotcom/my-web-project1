<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    
    $sql = "DELETE FROM messages WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        
        if (isset($_GET['from']) && $_GET['from'] == 'admin') {
            header("Location: admin_messages.php");
        } else {
            
            $email = $_GET['email'];
            header("Location: my_messages.php?email=$email&check_msg=1");
        }
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>