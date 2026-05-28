<?php
session_start();
include 'db.php';


if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    if ($_GET['action'] == 'add') {
        $_SESSION['cart'][] = $id; 
    } elseif ($_GET['action'] == 'remove') {
        foreach ($_SESSION['cart'] as $key => $val) {
            if ($val == $id) {
                unset($_SESSION['cart'][$key]);
                break;
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']); 
    }
    header("Location: view_cart.php"); 
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart Details</title>
    <link rel="stylesheet" href="style3.css"> 
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; }
        .cart-container { max-width: 900px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .cart-header { color: #d81b60; text-align: center; font-size: 2rem; margin-bottom: 30px; }
        .cart-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .cart-table th { background: #d81b60; color: white; padding: 15px; text-align: center; }
        .cart-table td { padding: 15px; text-align: center; border-bottom: 1px solid #eee; }
        
        .qty-controls { display: flex; align-items: center; justify-content: center; gap: 10px; }
        .qty-btn { 
            text-decoration: none; background: #eee; color: #333; 
            width: 30px; height: 30px; display: inline-flex; 
            align-items: center; justify-content: center; 
            border-radius: 5px; font-weight: bold; border: 1px solid #ccc;
        }
        .qty-btn:hover { background: #ddd; color: #d81b60; }
        
        .grand-total { text-align: right; font-size: 1.8rem; font-weight: bold; margin: 20px 0; color: #333; }
        .total-price { color: #28a745; }
        
        .btn-group { display: flex; gap: 15px; }
        .btn-back { background: #6c757d; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-pay { background: #d81b60; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; flex-grow: 1; text-align: center; }
        .btn-pay:hover { background: #ad1457; }
    </style>
</head>
<body>

<div class="cart-container">
    <h1 class="cart-header">🛒 Shopping Cart Details</h1>

    <?php
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        $cart_ids = $_SESSION['cart'];
        $unique_ids = array_unique($cart_ids);
        $ids_string = implode(',', array_map('intval', $unique_ids));
        $grand_total = 0;

        $sql = "SELECT * FROM books WHERE id IN ($ids_string)";
        $result = mysqli_query($conn, $sql);

        echo "<table class='cart-table'>";
        echo "<thead><tr><th>Image</th><th>Book Title</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead><tbody>";
        
        while ($row = mysqli_fetch_assoc($result)) {
            $qty = array_count_values($cart_ids)[$row['id']];
            $subtotal = $row['price'] * $qty;
            $grand_total += $subtotal;
            ?>
            <tr>
                <td><img src="images/<?php echo $row['image']; ?>" width="60" style="border-radius: 5px;"></td>
                <td style="font-weight: 500;"><?php echo $row['title']; ?></td>
                <td>Rs. <?php echo number_format($row['price'], 2); ?></td>
                <td>
                    <div class="qty-controls">
                        <a href="view_cart.php?action=remove&id=<?php echo $row['id']; ?>" class="qty-btn">-</a>
                        <span style="font-weight: bold; min-width: 20px;"><?php echo $qty; ?></span>
                        <a href="view_cart.php?action=add&id=<?php echo $row['id']; ?>" class="qty-btn">+</a>
                    </div>
                </td>
                <td style="font-weight: bold;">Rs. <?php echo number_format($subtotal, 2); ?></td>
            </tr>
            <?php
        }
        echo "</tbody></table>";
        ?>

        <div class="grand-total">
            Grand Total: <span class="total-price">Rs. <?php echo number_format($grand_total, 2); ?></span>
        </div>

        <div class="btn-group">
            <a href="my_project3.php" class="btn-back">⬅️ Select Other Books</a>
            <a href="checkout.php" class="btn-pay">💳 Proceed to Checkout</a>
        </div>

    <?php
    } else {
        echo "<div style='text-align:center; padding: 50px;'>
                <h3>Your cart is currently empty.</h3><br>
                <a href='my_project3.php' class='btn-back'>⬅️ Go to Shop</a>
              </div>";
    }
    ?>
</div>

</body>
</html>