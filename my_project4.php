<?php
session_start();
include 'db.php'; 

$success_msg = "";


function transliterateToSinhala($text) {
    $url = "https://inputtools.google.com/request?text=" . urlencode($text) . "&itc=si-t-i0-und&num=1";
    $res = @file_get_contents($url);
    if ($res) {
        $resArray = json_decode($res, true);
        if (isset($resArray[1][0][1][0])) {
            return $resArray[1][0][1][0];
        }
    }
    return $text;
}
function translateToEnglish($text) {
    $url = "https://translate.googleapis.com/translate_a/single?client=gtx&sl=auto&tl=en&dt=t&q=" . urlencode($text);
    $res = @file_get_contents($url);
    if ($res) {
        $resArray = json_decode($res, true);
        return $resArray[0][0][0] ?? $text;
    }
    return $text;
}

function getSmartSentiment($message) {
    global $conn;
    $low_msg = mysqli_real_escape_string($conn, strtolower(trim($message)));

    $knowledge = mysqli_query($conn, "SELECT sentiment FROM knowledge_base WHERE phrase = '$low_msg' LIMIT 1");
    if($row = mysqli_fetch_assoc($knowledge)) {
        return $row['sentiment'];
    }

    $fuzzy_knowledge = mysqli_query($conn, "SELECT sentiment FROM knowledge_base WHERE '$low_msg' LIKE CONCAT('%', phrase, '%') LIMIT 1");
    if($row = mysqli_fetch_assoc($fuzzy_knowledge)) {
        return $row['sentiment'];
    }


    $neg_fragments = ['ganna deyak na', 'charter', 'chatar', 'wadak na', 'naa', 'epaa', 'narakai', 'waradi', 'bad'];
    foreach ($neg_fragments as $frag) {
        if (strpos(strtolower($message), $frag) !== false) return 'neg';
    }

    $pos_words = ['maru', 'patta', 'supiri', 'elakiri', 'hodayi', 'good', 'nice', 'super'];
    foreach ($pos_words as $pos) {
        if (strpos(strtolower($message), $pos) !== false) return 'pos';
    }

    $sinhalaText = transliterateToSinhala($message);
    $englishText = translateToEnglish($sinhalaText);

    $msg_encoded = urlencode("User review for a website: " . $englishText);
    $url_api = "http://text-processing.com/api/sentiment/";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url_api);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, "text=$msg_encoded");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    if ($response) {
        $json = json_decode($response, true);
        $label = $json['label'] ?? 'neutral';
        $scores = $json['probability'] ?? [];

        if ($label == 'pos' && ($scores['pos'] > 0.6)) return 'pos';
        if ($label == 'neg' && ($scores['neg'] > 0.6)) return 'neg';
    }
    return 'neutral';
}

$all_msgs = mysqli_query($conn, "SELECT id, message FROM messages");
if ($all_msgs) {
    while($row = mysqli_fetch_assoc($all_msgs)) {
        $new_sentiment = getSmartSentiment($row['message']);
        mysqli_query($conn, "UPDATE messages SET sentiment = '$new_sentiment' WHERE id = " . $row['id']);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $new_label = getSmartSentiment($message);

    $insert_sql = "INSERT INTO messages (name, email, message, sentiment) VALUES ('$name', '$email', '$message', '$new_label')";
    
    if (mysqli_query($conn, $insert_sql)) {
        $last_id = mysqli_insert_id($conn);
        $view_link = "my_messages.php?id=" . $last_id;
        $success_msg = "Message sent successfully! <a href='$view_link' style='color: #23d5ab; font-weight: bold; text-decoration: underline;'>View your message here</a>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Happy Shopping</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style4.css">
    <style>
        .info-item a { color: inherit; text-decoration: none; transition: 0.3s ease; }
        .info-item a:hover { opacity: 0.8; text-decoration: underline; }
        .success-alert {
            background: rgba(35, 213, 171, 0.2);
            border: 1px solid #23d5ab;
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            backdrop-filter: blur(10px);
        }
        #bgVideo {
            position: fixed; right: 0; bottom: 0; min-width: 100%; min-height: 100%;
            z-index: -1; object-fit: cover;
        }
        .whatsapp-float {
            position: fixed; bottom: 40px; right: 40px; background-color: #25d366;
            color: white; border-radius: 50px; text-align: center; padding: 10px 20px;
            text-decoration: none; z-index: 100; display: flex; align-items: center;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.2); transition: 0.3s;
        }
        .whatsapp-float:hover { background-color: #128c7e; transform: scale(1.05); }
        .whatsapp-float span { margin-left: 10px; font-weight: bold; }
    </style>
</head>
<body>

    <video autoplay muted loop playsinline id="bgVideo">
        <source src="bg1_video.mp4" type="video/mp4">
    </video>

    <header>
        <div class="logo">
            <a href="my_project2.php"><img src="web3.png" alt="Logo" height="50"></a>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="my_project.html">HOME</a></li>
                <li><a href="my_project3.php">SHOP</a></li>
                <li><a href="my_project4.php" style="color:#d81b60;">CONTACT</a></li>
            </ul>
        </nav>
    </header>

    <div class="contact-container">
        <?php if($success_msg != ""): ?>
            <div class="success-alert"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <div class="contact-box">
            <div class="contact-info">
                <h2>Get in Touch</h2>
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <p><a href="https://www.google.com/maps" target="_blank">No 45, Galle Road, Colombo 03</a></p>
                </div>
                <div class="info-item">
                    <div style="margin-bottom: 15px;">
                        <i class="fas fa-phone"></i>
                        <p><a href="tel:+94112345678" style="font-weight: bold;">Call: +94 11 234 5678</a></p>
                    </div>
                    <div>
                        <i class="fas fa-user-plus"></i>
                        <p><a href="#" title="Save to Contacts">Save to Google Contacts</a></p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <p><a href="mailto:support@happyshopping.com">support@happyshopping.com</a></p>
                </div>
                <div class="social-icons">
                    <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook"></i></a>
                    <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://wa.me/94700000000" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <div class="contact-form">
                <h2>Send a Message</h2>
                <form action="my_project4.php" method="POST">
                    <div class="input-group">
                        <input type="text" name="name" placeholder="Your Full Name" required>
                    </div>
                    <div class="input-group">
                        <input type="email" name="email" placeholder="Email Address" required>
                    </div>
                    <div class="input-group">
                        <textarea name="message" rows="6" placeholder="Write message..." required style="width: 100%; padding: 15px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; color: white; margin-bottom: 20px; outline: none;"></textarea>
                    </div>
                    <button type="submit" class="send-btn">
                        <i class="fas fa-paper-plane"></i> Submit Now
                    </button>
                </form>
            </div>
        </div>
    </div>

    <a href="https://wa.me/94700000000" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp" style="font-size: 24px;"></i>
        <span>Chat with us</span>
    </a>

</body>
</html>