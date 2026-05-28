<?php
include 'db.php';

if(isset($_POST['id'])) {
    $id = $_POST['id'];
    $sentiment = $_POST['sentiment'];
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // 1. පණිවිඩයේ sentiment එක update කරනවා
    mysqli_query($conn, "UPDATE messages SET sentiment = '$sentiment' WHERE id = $id");

    // 2. Knowledge Base එකට දානවා (පද්ධතියට ඉගැන්වීමට)
    // දැනටමත් මේ වාක්‍යය තිබේදැයි බලමු
    $check = mysqli_query($conn, "SELECT * FROM knowledge_base WHERE phrase = '$message'");
    if(mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO knowledge_base (phrase, sentiment) VALUES ('$message', '$sentiment')");
    } else {
        mysqli_query($conn, "UPDATE knowledge_base SET sentiment = '$sentiment' WHERE phrase = '$message'");
    }
}
?>