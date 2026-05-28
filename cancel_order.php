<?php
session_start();
include 'db.php';


$sql = "DELETE FROM orders ORDER BY id DESC LIMIT 1";

if (mysqli_query($conn, $sql)) {
    echo "cancelled";
} else {
    echo "error";
}
?>