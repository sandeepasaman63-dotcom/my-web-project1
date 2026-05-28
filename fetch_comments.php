<?php
include 'db.php';

$sql = "SELECT * FROM comments ORDER BY ID DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $id = $row['ID'];
        $name = htmlspecialchars($row['NAME']);
        $rating = (int)$row['RATING'];
        $comment = htmlspecialchars($row['COMMENT']);
        $date = isset($row['DATE']) ? $row['DATE'] : "";

        echo "<div class='user-comment' style='border: 1px solid rgba(255,255,255,0.2); padding: 15px; margin-bottom: 10px; border-radius: 12px; background-color: rgba(255,255,255,0.1); color: white;'>";
        echo "<strong style='color: #ffeb3b; font-size: 1.1rem;'>👤 " . $name . "</strong> ";
        echo "<span style='color: #f5b301; font-size: 18px; margin-left: 10px;'>";
        for ($i = 1; $i <= 5; $i++) {
            echo ($i <= $rating) ? "★" : "☆";
        }
        echo "</span>";
        echo "<p style='margin: 10px 0; line-height: 1.5;'>" . $comment . "</p>";
        if($date) echo "<small style='color: #ccc;'>" . $date . "</small><br><br>";
        echo "<button onclick='deleteComment(" . $id . ")' style='background-color: #ff4d4d; color: white; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; font-weight: bold;'>Delete ❌</button>";
        echo "</div>";
    }
} else {
    echo "<p style='padding:10px; color: #ccc;'>No comments yet..</p>";
}
$conn->close();
?>