<?php
session_start();


if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';


$sql = "SELECT * FROM messages ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Messages & Analysis</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background: #0b0b0b; 
            color: white;
            padding: 40px; 
            margin: 0;
        }
        
        .admin-container { 
            max-width: 1200px; 
            margin: auto; 
            background: rgba(255, 255, 255, 0.05); 
            backdrop-filter: blur(20px);
            padding: 30px; 
            border-radius: 25px; 
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5); 
        }

        h2 { color: white; text-align: center; margin-bottom: 30px; text-transform: uppercase; }

        .nav-header { display: flex; justify-content: space-between; margin-bottom: 25px; }
        .btn-nav { 
            display: inline-flex; align-items: center; gap: 8px;
            text-decoration: none; color: white; background: #d81b60;
            padding: 10px 20px; border-radius: 12px; transition: 0.3s; font-weight: bold;
        }
        .btn-nav:hover { background: #ad1457; transform: translateY(-2px); }

        .table-container { overflow-x: auto; margin-bottom: 50px; }
        table { width: 100%; border-collapse: collapse; background: rgba(255, 255, 255, 0.02); border-radius: 15px; }
        th, td { padding: 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); text-align: left; }
        th { background-color: #d81b60; color: white; }
        tr:hover { background-color: rgba(255, 255, 255, 0.05); }

        .delete-link { color: #ff4d4d; text-decoration: none; font-weight: bold; margin-left: 10px; }

        /* Sentiment Dropdown Styling */
        .sentiment-select {
            padding: 8px;
            border-radius: 8px;
            background: #222;
            color: white;
            border: 1px solid #444;
            cursor: pointer;
            outline: none;
        }

        .chart-section {
            display: flex;
            justify-content: center;
            margin-top: 40px;
        }
        .chart-card { 
            background: rgba(255, 255, 255, 0.05); 
            padding: 30px; 
            border-radius: 25px; 
            width: 100%;
            max-width: 500px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body>

    <div class="admin-container">
        <div class="nav-header">
            <a href="view_orders.php" class="btn-nav"><i class="fas fa-arrow-left"></i> Back to Orders</a>
            <a href="admin_dashboard.php" class="btn-nav"><i class="fas fa-home"></i> Dashboard</a>
        </div>

        <h2><i class="fas fa-envelope-open-text"></i> Customer Messages & Learning Center</h2>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Message</th>
                        <th>Update Sentiment (AI Learn)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $msg_id = $row['id'];
                            $current_sentiment = strtolower(trim($row['sentiment'] ?? 'neutral'));
                            $msg_plain = $row['message'];

                            echo "<tr>
                                    <td>#{$msg_id}</td>
                                    <td><strong>" . htmlspecialchars($row['name']) . "</strong><br><small>{$row['email']}</small></td>
                                    <td>" . htmlspecialchars($msg_plain) . "</td>
                                    <td>
                                        <select class='sentiment-select' onchange='updateSentiment({$msg_id}, this.value, \"" . addslashes($msg_plain) . "\")'>
                                            <option value='pos' " . ($current_sentiment == 'pos' ? 'selected' : '') . ">Positive</option>
                                            <option value='neg' " . ($current_sentiment == 'neg' ? 'selected' : '') . ">Negative</option>
                                            <option value='neutral' " . ($current_sentiment == 'neutral' ? 'selected' : '') . ">Neutral</option>
                                        </select>
                                    </td>
                                    <td>
                                        <a href='delete_message.php?id={$msg_id}&from=admin' 
                                           onclick='return confirm(\"Delete this message?\")' 
                                           class='delete-link'>
                                           <i class='fas fa-trash-alt'></i>
                                        </a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>No messages found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="chart-section">
            <div class="chart-card">
                <h2><i class="fas fa-chart-pie"></i> Review Analysis</h2>
                <canvas id="reviewChart"></canvas>
            </div>
        </div>
    </div>

    <script>
    // පද්ධතියට ඉගැන්වීමේ (Learning) ක්‍රියාවලිය
    function updateSentiment(id, newLabel, messageText) {
        fetch('update_logic.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `id=${id}&sentiment=${newLabel}&message=${encodeURIComponent(messageText)}`
        })
        .then(response => response.text())
        .then(data => {
            // Alert එක වෙනුවට chart එක reload කිරීම හෝ notification එකක් පෙන්විය හැක
            console.log('System Learned:', data);
            alert('System Learned! Context Updated for: ' + newLabel);
            location.reload(); // Chart එක update වීමට page එක reload කරයි
        })
        .catch(error => console.error('Error:', error));
    }

    async function loadReviewChart() {
        try {
            const response = await fetch('get_review_stats.php');
            const stats = await response.json();
            
            const total = stats.good + stats.bad;
            const goodPercent = total > 0 ? ((stats.good / total) * 100).toFixed(1) : 0;
            const badPercent = total > 0 ? ((stats.bad / total) * 100).toFixed(1) : 0;

            const ctx = document.getElementById('reviewChart').getContext('2d');
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Positive (' + goodPercent + '%)', 'Negative (' + badPercent + '%)'],
                    datasets: [{
                        data: [stats.good, stats.bad],
                        backgroundColor: ['#23d5ab', '#e73c7e'], 
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: '#fff', padding: 20, font: { size: 14 } }
                        }
                    }
                }
            });
        } catch (error) {
            console.error("Chart loading failed:", error);
        }
    }

    window.onload = loadReviewChart;
    </script>
</body>
</html>