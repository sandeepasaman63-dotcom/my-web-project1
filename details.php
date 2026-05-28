<?php
session_start();
include 'db.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = "SELECT * FROM books WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $book = mysqli_fetch_assoc($result);

    if (!$book) {
        die("Book not found!");
    }
} else {
    header("Location: my_project3.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $book['title']; ?> - Details</title>
    <link rel="stylesheet" href="style3.css">
    <style>
        .details-container {
            display: flex;
            gap: 40px;
            margin-top: 50px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .details-image img {
            max-width: 350px;
            border-radius: 10px;
        }
        .details-info h1 { color: #d81b60; }
        .price-tag { font-size: 24px; color: #28a745; font-weight: bold; margin: 15px 0; }
        .back-btn { text-decoration: none; color: #555; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <a href="my_project3.php" class="back-btn">← Back to Shop</a>
        
        <div class="details-container">
            <div class="details-image">
                <img src="images/<?php echo $book['image']; ?>" alt="Book">
            </div>
            
            <div class="details-info">
                <h1><?php echo $book['title']; ?></h1>
                <p><strong>Category:</strong> <?php echo $book['category']; ?></p>
                <div class="price-tag">Rs. <?php echo number_format($book['price'], 2); ?></div>
                
                <p><strong>Description:</strong><br>
                <?php echo $book['description'] ?? 'No description available for this book.'; ?>
                </p>

                <br>
                <a href="add_to_cart.php?id=<?php echo $book['id']; ?>" class="cart-btn" style="text-decoration:none; padding: 15px 30px;">
                    🛒 Add to Cart
                </a>
            </div>
        </div>
    </div>
</body>
</html>