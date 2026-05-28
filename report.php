<?php
 include 'db.php';

// අද දවසට අදාළ දිනය ලබා ගැනීම
$current_date = date('Y-m-d');

// අද දවසේ මුළු ඕඩර් ගණන සහ මුළු ආදායම ගණනය කිරීමේ Query එක
$query = "SELECT COUNT(order_id) AS total_orders, SUM(total_amount) AS total_revenue 
          FROM orders 
          WHERE DATE(order_date) = '$current_date'";

$result = mysqli_query($conn, $query);
$report_data = mysqli_fetch_assoc($result);

$total_orders = $report_data['total_orders'] ?? 0;
$total_revenue = $report_data['total_revenue'] ?? 0;
?>