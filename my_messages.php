<?php
include 'db.php';

$row = null;
$error_msg = "";


if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    $sql = "SELECT * FROM messages WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        die("Message not found!");
    }
} 

elseif (isset($_POST['view_msg'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
  
    $sql = "SELECT * FROM messages WHERE email = '$email' ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    
    if (!$row) {
        $error_msg = "මෙම Email ලිපිනයෙන් එවූ පණිවිඩයක් හමු නොවීය!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Message - Happy Shopping</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style4.css">
    <style>
        .message-box {
            max-width: 600px; margin: 100px auto; padding: 30px;
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(15px);
            border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.2);
            color: white; text-align: center;
        }
        .message-box h2 { color: #d81b60; margin-bottom: 20px; }
        .message-content { text-align: left; background: rgba(0, 0, 0, 0.2); padding: 20px; border-radius: 10px; margin-top: 15px; }
        .sentiment-badge { display: inline-block; padding: 5px 15px; border-radius: 50px; font-size: 14px; margin-top: 10px; text-transform: capitalize; }
        .pos { background: #23d5ab; color: black; }
        .neg { background: #d81b60; color: white; }
        .back-btn { display: inline-block; margin-top: 25px; padding: 10px 20px; background: #d81b60; color: white; text-decoration: none; border-radius: 50px; transition: 0.3s; }
        #bgVideo { position: fixed; right: 0; bottom: 0; min-width: 100%; min-height: 100%; z-index: -1; object-fit: cover; }
        
        /* Email Input එක සඳහා අමතර CSS */
        .email-field {
            width: 80%; padding: 12px; margin: 20px 0;
            background: rgba(255, 255, 255, 0.2); border: 1px solid #d81b60;
            border-radius: 50px; color: white; text-align: center; outline: none;
        }
        .search-btn {
            padding: 10px 30px; background: #23d5ab; color: black;
            border: none; border-radius: 50px; cursor: pointer; font-weight: bold;
        }
    </style>
</head>
<body>
    <video autoplay muted loop playsinline id="bgVideo">
        <source src="bg1_video.mp4" type="video/mp4">
    </video>

    <div class="message-box">
        <?php if ($row): ?>
            <i class="fas fa-envelope-open-text" style="font-size: 50px; color: #23d5ab;"></i>
            <h2>Your Submitted Message</h2>
            <div class="message-content">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($row['name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                <hr style="border: 0.5px solid rgba(255,255,255,0.1); margin: 15px 0;">
                <p><strong>Message:</strong></p>
                <p style="font-style: italic; color: #ddd;">"<?php echo htmlspecialchars($row['message']); ?>"</p>
                <div class="sentiment-badge <?php echo $row['sentiment']; ?>">
                    AI Analysis: <?php echo ($row['sentiment'] == 'pos') ? 'Positive Response' : 'Negative Response'; ?>
                </div>
            </div>
            <a href="my_project4.php" class="back-btn"><i class="fas fa-arrow-left"></i> Go Back</a>

        <?php else: ?>
            <i class="fas fa-user-shield" style="font-size: 50px; color: #d81b60;"></i>
            <h2>View Your Message</h2>
            <p>Please enter the email you used to send the message.</p>
            
            <?php if($error_msg) echo "<p style='color: #ffeb3b;'>$error_msg</p>"; ?>

            <form method="POST" action="my_messages.php">
                <input type="email" name="email" class="email-field" placeholder="Enter your email" required>
                <br>
                <button type="submit" name="view_msg" class="search-btn">View My Feedback</button>
            </form>
            <br>
            <a href="my_project4.php" style="color: #ddd; text-decoration: none;">Back to Home</a>
        <?php endif; ?>
    </div>
</body>
</html>