<?php
include 'db.php';
session_start();

// Admin ලොග් වී ඇත්දැයි පරීක්ෂා කිරීම
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - View Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
         body { margin: 0; min-height: 100vh; display: flex; flex-direction: column; align-items: center; background: #0b0b0b; font-family: 'Poppins', sans-serif; color: white; padding: 20px; }
        #bgVideo { position: fixed; right: 0; bottom: 0; min-width: 100%; min-height: 100%; z-index: -1; object-fit: cover; filter: brightness(0.3); }
       
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container { 
            width: 100%;
            max-width: 950px; 
            background: rgba(255, 255, 255, 0.1); 
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 30px; 
            border-radius: 25px; 
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        h2 { color: white; text-align: center; margin-bottom: 30px; text-transform: uppercase; letter-spacing: 2px; text-shadow: 0 2px 10px rgba(0,0,0,0.2); }

        /* Navigation Button Layout */
        .nav-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .btn-nav { 
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none; 
            color: white; 
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: bold;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Dashboard Button Hover */
        .btn-nav:hover { 
            background: #d81b60; 
            transform: translateY(-3px); 
            box-shadow: 0 5px 15px rgba(216, 27, 96, 0.4);
        }

        /* Message Button Specific Style */
        .msg-btn {
            background: rgba(35, 166, 213, 0.3); /* ලා නිල් පාට */
        }

        /* Message Button Hover (ඔබ ඇසූ පාට වෙනස් වන කොටස) */
        .msg-btn:hover {
            background: #007bff; /* Mouse එක උඩට ගිය විට තද නිල් පාට වේ */
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
        }

        /* Table Design */
        table { 
            width: 100%; 
            border-collapse: separate; 
            border-spacing: 10px; 
        }

        th { 
            background: rgba(216, 27, 96, 0.35); 
            backdrop-filter: blur(5px); 
            color: white; 
            padding: 15px; 
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: 0.3s;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        th:hover {
            background: rgba(255, 255, 255, 0.3); 
            transform: translateY(-3px);
        }

        td { 
            padding: 15px; 
            background: rgba(255, 255, 255, 0.15); 
            color: white;
            text-align: center;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: 0.3s;
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.25);
            transform: scale(1.01);
        }

        .btn-ship { 
            background: #007bff; 
            color: white; 
            padding: 8px 16px; 
            text-decoration: none; 
            border-radius: 8px; 
            font-weight: bold; 
            transition: 0.3s;
        }

        .btn-ship:hover { background: #00d4ff; transform: scale(1.1); }

        .status-shipped { color: #2eff7e; font-weight: bold; }
        .status-pending { color: #f39c12; font-weight: bold; }
    </style>
</head>
<body>
    <video autoplay muted loop playsinline id="bgVideo">
        <source src="bg10_video.mp4" type="video/mp4">
    </video>
    
<div class="container">
    <div class="nav-header">
        <a href="admin_dashboard.php" class="btn-nav"><i class="fa fa-arrow-left"></i> Dashboard</a>
        
        <a href="admin_messages.php" class="btn-nav msg-btn">
            <i class="fa fa-envelope"></i> View Messages
        </a>
    </div>

    <h2><i class="fa fa-shopping-cart"></i> Customer Orders</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $statusClass = ($row['status'] == 'Pending') ? 'status-pending' : 'status-shipped';
                    echo "<tr>
                            <td>#{$row['id']}</td>
                            <td>{$row['email']}</td>
                            <td class='$statusClass'>{$row['status']}</td>
                            <td>";
                    if($row['status'] == 'Pending') {
                        echo "<a href='admin_ship.php?order_id={$row['id']}' class='btn-ship' onclick='return confirm(\"Ship now?\")'>Ship Now</a>";
                    } else {
                        echo "<span>✅ Processed</span>";
                    }
                    echo "</td></tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='background:none; opacity:0.7;'>No orders found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>