<?php
include 'db.php';
if(isset($_POST['id'])) {
    $id = $_POST['id'];
    $sql = "DELETE FROM comments WHERE ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    if($stmt->execute()) { echo "Success"; }
    $stmt->close();
}
$conn->close();
?>