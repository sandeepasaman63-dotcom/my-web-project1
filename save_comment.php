<?php
include 'db.php';

if(isset($_POST['name']) && isset($_POST['comment']) && isset($_POST['rating'])) {
    $name = $_POST['name'];
    $comment = $_POST['comment'];
    $rating = (int)$_POST['rating'];

    
    
    $sql = "INSERT INTO comments (NAME, COMMENT, RATING, DATE) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    
    
    $stmt->bind_param("ssi", $name, $comment, $rating);

    if($stmt->execute()) {
        echo "Success";
    } else {
        echo "Error";
    }
    $stmt->close();
}
$conn->close();
?>