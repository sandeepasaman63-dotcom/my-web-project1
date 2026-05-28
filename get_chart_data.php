<?php
include 'db.php';

// 1. Inventory දත්ත - Category අනුව පොත් ගණන ගැනීම
$inv_query = "SELECT category, COUNT(*) as total FROM books GROUP BY category";
$inv_result = mysqli_query($conn, $inv_query);

$inventory = [];
if ($inv_result) {
    while($row = mysqli_fetch_assoc($inv_result)) {
        $inventory[] = [
            'label' => $row['category'], 
            'value' => (int)$row['total']
        ];
    }
}

// 2. Total Orders ගණන ගැනීම
$orders_query = "SELECT COUNT(*) as total_orders FROM orders";
$orders_result = mysqli_query($conn, $orders_query);
$orders_data = mysqli_fetch_assoc($orders_result);

// 3. Total Sales (පොත් විකුණා ඇති ගණන) sales table එකෙන් ගැනීම
$sales_query = "SELECT COUNT(*) as total_sales FROM sales";
$sales_result = mysqli_query($conn, $sales_query);
$sales_row = mysqli_fetch_assoc($sales_result);

// අවසාන දත්ත සකස් කිරීම
$response = [
    "inventory" => $inventory,
    "stats" => [
        "orders" => (int)($orders_data['total_orders'] ?? 0),
        "sales" => (int)($sales_row['total_sales'] ?? 0) // මෙතන වැරැද්ද නිවැරදි කර ඇත
    ]
];

header('Content-Type: application/json');
echo json_encode($response);
?>