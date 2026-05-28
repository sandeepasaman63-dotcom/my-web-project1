<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: admin_login.php"); 
    exit(); 
}

include 'db.php'; // ඔයාගේ Database connection එක

// --- Delete Book Logic ---
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    // Delete image file if exists
    $img_query = "SELECT image FROM books WHERE id = $delete_id";
    $img_result = mysqli_query($conn, $img_query);
    if ($img_row = mysqli_fetch_assoc($img_result)) {
        $image_path = "images/" . $img_row['image'];
        if (!empty($img_row['image']) && file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    // Delete record from database
    $delete_query = "DELETE FROM books WHERE id = $delete_id";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Book deleted successfully!'); window.location.href='admin_add_book.php';</script>";
    } else {
        echo "<script>alert('Error: Could not delete book.'); window.location.href='admin_add_book.php';</script>";
    }
}

// --- Form එක Submit කළාම දත්ත Database එකට දාන කොටස ---
if (isset($_POST['add_book'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    
    // Image Upload Logic
    $image_name = $_FILES['book_image']['name'];
    $image_tmp = $_FILES['book_image']['tmp_name'];
    
    $unique_image_name = time() . '_' . $image_name;
    
    // 💡 මෙන්න මෙතන අපි 'uploads/' වෙනුවට 'images/' කියලා වෙනස් කළා
    $target_dir = "images/";

    if (!empty($image_name) && file_exists($image_path)) {
            unlink($image_path);
        }
    
   
    
    $target_file = $target_dir . $unique_image_name;

    if (move_uploaded_file($image_tmp, $target_file)) {
        // SQL Query 
        $query = "INSERT INTO books (title, author, category, price, image) VALUES ('$title', '$author', '$category', '$price', '$unique_image_name')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Book and Image Added Successfully!'); window.location.href='admin_add_book.php';</script>";
        } else {
            echo "<script>alert('Error: Could not add book to database.');</script>";
        }
    } else {
        echo "<script>alert('Error: Failed to upload image.');</script>";
    }
}

// --- පොත් ලිස්ට් එක Database එකෙන් ලබා ගැනීම ---
$books_query = "SELECT * FROM books ORDER BY id DESC";
$books_result = mysqli_query($conn, $books_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Add & Manage Books</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { margin: 0; min-height: 100vh; display: flex; flex-direction: column; align-items: center; background: #0b0b0b; font-family: 'Poppins', sans-serif; color: white; padding: 20px; }
        #bgVideo { position: fixed; right: 0; bottom: 0; min-width: 100%; min-height: 100%; z-index: -1; object-fit: cover; filter: brightness(0.3); }
        
        .main-container { display: flex; flex-direction: column; gap: 30px; width: 100%; max-width: 1000px; margin-top: 30px; }
        
        .form-container { 
            width: 100%;
            background: rgba(255, 255, 255, 0.05); 
            backdrop-filter: blur(20px);
            padding: 40px; 
            border-radius: 25px; 
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5); 
            box-sizing: border-box;
        }

        h2 { text-align: center; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 30px; }
        
        .input-group { margin-bottom: 20px; text-align: left; }
        .input-group label { display: flex; margin-bottom: 8px; color: #10f651; font-size: 14px; }
        
        input, select {
            width: 100%; padding: 12px 15px; background: rgba(255, 255, 255, 0.1); 
            border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 12px; 
            outline: none; color: #fff; font-size: 1rem; transition: 0.3s; box-sizing: border-box;
        }
        input:focus, select:focus { background: rgba(128, 14, 235, 0.2); border-color: #d81b60; }
        
        input[type="file"] { padding: 10px; cursor: pointer; }

        .btn-submit { 
            width: 100%; padding: 15px; border: none; border-radius: 12px; 
            background: #d81b60; color: white; font-weight: bold; font-size: 1.1rem; 
            cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-submit:hover { background: #ad1457; transform: translateY(-2px); }
        
        .nav-btn { display: inline-flex; align-items: center; gap: 8px; margin-top: 20px; color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.9rem; transition: 0.3s; }
        .nav-btn:hover { color: #fff; }

        /* Table Styling for Book List */
        .table-container {
            width: 100%; background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px);
            padding: 30px; border-radius: 25px; border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5); box-sizing: border-box; overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 12px 15px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { color: #10f651; text-transform: uppercase; font-size: 14px; }
        .book-img { width: 50px; height: 65px; object-fit: cover; border-radius: 5px; }
        .btn-delete { background: #ff4d4d; color: white; padding: 6px 12px; text-decoration: none; border-radius: 8px; font-size: 13px; font-weight: bold; transition: 0.3s; display: inline-block;}
        .btn-delete:hover { background: #cc3333; transform: scale(1.05); }
    </style>
</head>
<body>
    <video autoplay muted loop playsinline id="bgVideo">
        <source src="bg5_video.mp4" type="video/mp4">
    </video>

    <div class="main-container">
        <div class="form-container">
            <h2><i class="fas fa-book-medical"></i> Add New Book</h2>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="input-group">
                    <label>Book Title</label>
                    <input type="text" name="title" placeholder="Enter book title" required>
                </div>
                
                <div class="input-group">
                    <label>Author Name</label>
                    <input type="text" name="author" placeholder="Enter author name" required>
                </div>
                
                <div class="input-group">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="" disabled selected>Select Category</option>
                        <option value="Short Story">Short Story</option>
                        <option value="Novel">Novel</option>
                        <option value="Education">Education</option>
                    </select>
                </div>
                
                <div class="input-group">
                    <label>Price (Rs.)</label>
                    <input type="number" step="0.01" name="price" placeholder="0.00" required>
                </div>

                <div class="input-group">
                    <label>Book Cover Image</label>
                    <input type="file" name="book_image" accept="image/*" required>
                </div>
                
                <button type="submit" name="add_book" class="btn-submit">ADD BOOK</button>
            </form>
            <center><a href="admin_dashboard.php" class="nav-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a></center>
        </div>

        <div class="table-container">
            <h2><i class="fas fa-tasks"></i> Manage Existing Books</h2>
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($books_result)): ?>
                    <tr>
                        <td><img src="images/<?php echo $row['image']; ?>" class="book-img" alt="cover"></td>
                        <td><?php echo $row['title']; ?></td>
                        <td><?php echo $row['author']; ?></td>
                        <td><?php echo $row['category']; ?></td>
                        <td>Rs. <?php echo number_format($row['price'], 2); ?></td>
                        <td>
                            <a href="admin_add_book.php?delete_id=<?php echo $row['id']; ?>" 
                               class="btn-delete" 
                               onclick="return confirm('Are you sure you want to delete \'<?php echo $row['title']; ?>\'?');">
                               <i class="fas fa-trash-alt"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>