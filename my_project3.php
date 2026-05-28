<?php
session_start(); 
include 'db.php';

// Cart Logic
$cart_count = 0;
$total_amount = 0; 

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $cart_count = count($_SESSION['cart']);
    foreach ($_SESSION['cart'] as $id) {
        $id = mysqli_real_escape_string($conn, $id);
        $res = mysqli_query($conn, "SELECT price FROM books WHERE id = '$id'");
        if ($row_p = mysqli_fetch_assoc($res)) {
            // 50% Offer Calculation
            $total_amount += ($row_p['price'] * 0.5);
        }
    }
}

// Search Logic
$search_query = "";
if (isset($_GET['search'])) {
    $search_query = mysqli_real_escape_string($conn, $_GET['search']);
}

// Queries with Search Filter
function getBooksByCategory($conn, $category, $search) {
    $sql = "SELECT * FROM books WHERE category = '$category'";
    if (!empty($search)) {
        $sql .= " AND title LIKE '%$search%'";
    }
    return mysqli_query($conn, $sql);
}

$novel_result = getBooksByCategory($conn, 'Novel', $search_query);
$edu_result = getBooksByCategory($conn, 'Educational', $search_query);
$short_result = getBooksByCategory($conn, 'Short Story', $search_query);

// Render Function
function renderScrollingGrid($result) {
    global $conn;
    $books = [];
    while($row = mysqli_fetch_assoc($result)) {
        $books[] = $row;
    }

    if (empty($books)) {
        echo "<p style='text-align:center; color:#fff; background:rgba(0,0,0,0.5); padding:10px;'>No books available matching your search.</p>";
        return;
    }

    echo '<div class="marquee-container">';
    echo '<div class="scrolling-wrapper">';
    
    
    $loop_count = (count($books) > 1) ? 2 : 1;
    for ($i = 0; $i < $loop_count; $i++) {
        foreach ($books as $row) { 
            $original_price = $row['price'];
            $offer_price = $original_price * 0.5; 
            ?>
            <div class="book-card">
                <a href="details.php?id=<?php echo $row['id']; ?>">
                    <img src="images/<?php echo $row['image']; ?>" alt="Book">
                </a>
                <h3 style="font-size: 1.1rem; margin: 10px 0; color:#333;"><?php echo $row['title']; ?></h3>
                
                <p style="color: #888; text-decoration: line-through; font-size: 0.8rem; margin: 0;">Rs. <?php echo number_format($original_price, 2); ?></p>
                <p style="color: #d81b60; font-weight: bold; font-size: 1.2rem; margin: 0 0 10px 0;">Rs. <?php echo number_format($offer_price, 2); ?></p>
                
                <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="cart-btn" style="text-decoration: none; display: inline-block; background: #28a745; color: white; padding: 8px 15px; border-radius: 5px; width:80%;">
                    Add to Cart
                </a>

                <?php 
                if (isset($_SESSION['cart'])) {
                    $counts = array_count_values($_SESSION['cart']);
                    $this_item_count = $counts[$row['id']] ?? 0;
                    if ($this_item_count > 0) {
                        echo "<p style='font-size:12px; color:#555; margin:10px 0 5px 0;'><b>In Cart: $this_item_count</b></p>";
                        echo "<a href='remove_from_cart.php?id={$row['id']}' style='color: #dc3545; font-size: 11px; text-decoration: none; font-weight: bold;'>❌ Remove One</a>";
                    }
                }
                ?>
            </div>
        <?php }
    }
    echo '</div>'; 
    echo '</div>'; 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books - Online Book Shop</title>
    <link rel="stylesheet" href="style3.css">
    <style>
        /* Search Bar Styles */
        .search-container {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }
        .search-form {
            display: flex;
            width: 100%;
            max-width: 600px;
            background: white;
            padding: 5px;
            border-radius: 50px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .search-input {
            flex: 1;
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            font-size: 16px;
            outline: none;
        }
        .search-btn {
            background: #d81b60;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }
        .search-btn:hover {
            background: #ad1457;
        }
    </style>
</head>
<body>

    <video autoplay muted loop playsinline id="bgVideo">
        <source src="bg1_video.mp4" type="video/mp4">
    </video>

    <audio id="bgMusic" loop>
        <source src="bg_music.mp3" type="audio/mpeg">
    </audio>

    <button id="soundBtn" onclick="toggleMusic()">🔈 Play Music</button>

    <header>
        <div class="logo">
            <a href="my_project2.php"><img src="web3.png" alt="Logo"></a>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="index.html.html">ABOUT</a></li>
                <li><a href="#novels">NOVELS</a></li>
                <li><a href="#educational">EDUCATIONAL</a></li>
                <li><a href="#short-stories">SHORT STORIES</a></li>
                <li><a href="my_project4.php" style="color: #ffeb3b;">CONTACT</a></li> 
                <li>
                    <a href="view_cart.php" class="cart-status">
                        🛒 CART: <?php echo $cart_count; ?>
                    </a>
                </li>
            </ul>
        </nav>
    </header>

    <div class="container">
        
        <div class="search-container">
            <form action="my_project3.php" method="GET" class="search-form">
                <input type="text" name="search" class="search-input" placeholder="Type the name of the book here...." value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit" class="search-btn">🔍 Search</button>
            </form>
        </div>

        <div class="cart-summary-bar">
            <div>
                <h3 style="margin: 0; color: #333; font-size: 1.1rem;">🛒 Order Summary</h3>
                <p style="margin: 5px 0 0 0; color: #666;">
                    Items: <strong><?php echo $cart_count; ?></strong> | 
                    Total: <strong style="color: #28a745; font-size: 1.2rem;">Rs. <?php echo number_format($total_amount, 2); ?></strong>
                </p>
            </div>

            <div style="display: flex; align-items: center; gap: 15px;">
                <?php if($cart_count > 0): ?>
                    <a href="clear_cart.php" onclick="return confirm('Clear cart?')" style="color: #dc3545; text-decoration: none; font-weight: bold; font-size: 13px;">Clear All</a>
                    <a href="view_cart.php" class="view-cart-btn">View Cart</a>
                    <a href="checkout.php" class="pay-btn">💳 Pay Now</a>
                <?php else: ?>
                    <p style="color: #999; font-style: italic;">CART IS EMPTY.</p>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($search_query)): ?>
            <h2 style="text-align: center; color: #fff; margin-bottom: 20px;">Search Results for: "<?php echo htmlspecialchars($search_query); ?>"</h2>
            <div style="text-align: center; margin-bottom: 40px;">
                <a href="my_project3.php" style="color: #ffeb3b; text-decoration: none; font-weight: bold;">← Back to All Books</a>
            </div>
        <?php endif; ?>

        <h1 style="text-align: center; margin-bottom: 40px; color: #fff; font-size: 2.5rem; text-shadow: 2px 2px 10px rgba(0,0,0,0.7);">Our Book Collection</h1>

        <section id="novels" class="book-section">
            <h2 class="section-header">Novel Books</h2>
            <?php renderScrollingGrid($novel_result); ?>
        </section>

        <section id="educational" class="book-section">
            <h2 class="section-header">Educational Books</h2>
            <?php renderScrollingGrid($edu_result); ?>
        </section>

        <section id="short-stories" class="book-section">
            <h2 class="section-header">Short Stories</h2>
            <?php renderScrollingGrid($short_result); ?>
        </section>

    </div>

    <div id="offerModal" style="display:none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.8); align-items: center; justify-content: center;">
        <div style="background: white; padding: 20px; border-radius: 15px; width: 90%; max-width: 450px; text-align: center; position: relative; animation: popIn 0.5s ease;">
            <span onclick="document.getElementById('offerModal').style.display='none'" style="position: absolute; right: 15px; top: 10px; font-size: 25px; cursor: pointer; color: #333;">&times;</span>
            
            <div style="background: #d81b60; color: white; padding: 10px; border-radius: 10px; margin-bottom: 15px;">
                <h2 style="margin: 0;">FLASH SALE! ⚡</h2>
            </div>
            
            <h1 style="color: #333; font-size: 3rem; margin: 10px 0;">50% OFF</h1>
            <p style="color: #666; font-size: 1.1rem;">A special <b>50%</b> discount on all novels today only!</p>
            
            <button onclick="document.getElementById('offerModal').style.display='none'" style="background: #28a745; color: white; border: none; padding: 12px 30px; border-radius: 5px; font-size: 1.1rem; cursor: pointer; margin-top: 15px; width: 100%;">Get Offer Now</button>
        </div>
    </div>

    <style>
        @keyframes popIn {
            from { transform: scale(0.5); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
    </style>

    <script>
        // Music Control
        function toggleMusic() {
            var music = document.getElementById("bgMusic");
            var btn = document.getElementById("soundBtn");
            if (music.paused) {
                music.play();
                btn.innerHTML = "🔊 Mute Music";
            } else {
                music.pause();
                btn.innerHTML = "🔈 Play Music";
            }
        }

        
        window.onload = function() {
            // Only show modal if not searching
            if ("<?php echo $search_query; ?>" === "") {
                setTimeout(function() {
                    document.getElementById('offerModal').style.display = 'flex';
                }, 2000);
            }
        };

        function changeQty(id, delta, price) {
            let qtyElement = event.target.parentElement.querySelector('.qty-val');
            let currentQty = parseInt(qtyElement.innerText);
            let newQty = currentQty + delta;

            if (newQty < 1) return; 

            fetch(`update_cart.php?id=${id}&delta=${delta}`)
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    qtyElement.innerText = newQty;
                    let subtotalElement = event.target.closest('tr').querySelector('.subtotal-val');
                    let newSubtotal = newQty * (price * 0.5); 
                    subtotalElement.innerText = newSubtotal.toLocaleString('en-US', {minimumFractionDigits: 2});
                    updateGrandTotal();
                }
            });
        }

        function updateGrandTotal() {
            let allSubtotals = document.querySelectorAll('.subtotal-val');
            let total = 0;
            allSubtotals.forEach(sub => {
                total += parseFloat(sub.innerText.replace(/,/g, ''));
            });
            document.querySelector('.total-price').innerText = 'Rs. ' + total.toLocaleString('en-US', {minimumFractionDigits: 2});
        }
    </script>
</body>
</html>