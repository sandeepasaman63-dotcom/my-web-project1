<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';


$current_date = date('Y-m-d');


$query = "SELECT COUNT(id) AS total_orders, SUM(total_amount) AS total_revenue 
          FROM orders 
          WHERE DATE(order_date) = '$current_date'";

$result = mysqli_query($conn, $query);
$report_data = mysqli_fetch_assoc($result);

$total_orders = $report_data['total_orders'] ?? 0;
$total_revenue = $report_data['total_revenue'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Daily Report</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            background: #0b0b0b;
            font-family: 'Poppins', sans-serif;
            color: white;
            padding: 20px;
        }

        #bgVideo {
            position: fixed;
            right: 0;
            bottom: 0;
            min-width: 100%;
            min-height: 100%;
            z-index: -1;
            object-fit: cover;
            filter: brightness(0.3);
        }

        .report-container {
            max-width: 800px;
            width: 90%;
            margin: auto;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            padding: 40px;
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            text-align: center;
            margin-top: 50px;
        }

        h1 {
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 30px;
        }

        h2 {
            color: #d81b60;
            font-size: 18px;
            margin-bottom: 25px;
        }

        .grid-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background: rgba(255, 255, 255, 0.03);
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.07);
        }

        .card i {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .card.orders i {
            color: #1e88e5;
        }

        .card.revenue i {
            color: #4caf50;
        }

        .card h3 {
            margin: 0;
            font-size: 16px;
            color: #aaa;
        }

        .card p {
            font-size: 32px;
            font-weight: bold;
            margin: 15px 0 0 0;
        }

        .nav-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 30px;
            background: #d81b60;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            transition: 0.3s;
        }

        .nav-btn:hover {
            background: #ad1457;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>
    <video autoplay muted loop playsinline id="bgVideo">
        <source src="bg7_vedio.mp4" type="video/mp4">
    </video>

    <div class="report-container">
        <h1>Daily Sales Report</h1>
        <h2><i class="fas fa-calendar-day"></i> Date: <?php echo $current_date; ?></h2>

        <div class="grid-cards">
            <div class="card orders">
                <i class="fas fa-shopping-bag"></i>
                <h3>Today's Orders</h3>
                <p><?php echo $total_orders; ?></p>
            </div>

            <div class="card revenue">
                <i class="fas fa-wallet"></i>
                <h3>Today's Revenue</h3>
                <p>Rs. <?php echo number_format($total_revenue, 2); ?></p>
            </div>
        </div>

        <a href="admin_dashboard.php" class="nav-btn"><i class="fas fa-home"></i> Back to Dashboard</a>
    </div>
</body>

</html>