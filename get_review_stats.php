<?php
include 'db.php';
header('Content-Type: application/json');

// --- 1. පරණ පණිවිඩ Auto Update කරන AI කොටස ---
// මෙහිදී sentiment එක 'pos' හෝ 'neg' නොවන පණිවිඩ පමණක් තෝරා ගනී
$sql_check = "SELECT id, message FROM messages WHERE (sentiment NOT IN ('pos', 'neg') OR sentiment IS NULL OR sentiment = '') LIMIT 5";
$res_check = mysqli_query($conn, $sql_check);

if (mysqli_num_rows($res_check) > 0) {
    while ($row_msg = mysqli_fetch_assoc($res_check)) {
        $msg_id = $row_msg['id'];
        $msg_text = $row_msg['message'];

        // AI API එකට පණිවිඩය යැවීම
        $url = 'http://text-processing.com/api/sentiment/';
        $data = array('text' => $msg_text);
        $options = array(
            'http' => array(
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data),
            ),
        );
        $context  = stream_context_create($options);
        $response = @file_get_contents($url, false, $context);

        if ($response !== false) {
            $res_json = json_decode($response, true);
            $api_label = $res_json['label'] ?? 'neutral';

            // Neutral එක අයින් කරලා එකක් තෝරා ගැනීම:
            // පණිවිඩය 'neg' (නරක) නොවේ නම්, අපි එය 'pos' (හොඳ) ලෙස සලකමු.
            $final_sentiment = ($api_label == 'neg') ? 'neg' : 'pos';

            // Database එක Update කිරීම
            $update_sql = "UPDATE messages SET sentiment = '$final_sentiment' WHERE id = $msg_id";
            mysqli_query($conn, $update_sql);
        }
    }
}

// --- 2. දැන් දත්ත ගණනය කර Chart එකට යැවීම ---
$sql = "SELECT 
            SUM(CASE WHEN sentiment = 'pos' THEN 1 ELSE 0 END) as good,
            SUM(CASE WHEN sentiment = 'neg' THEN 1 ELSE 0 END) as bad
        FROM messages";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo json_encode([
    'good' => (int)($row['good'] ?? 0),
    'bad' => (int)($row['bad'] ?? 0)
]);
?>