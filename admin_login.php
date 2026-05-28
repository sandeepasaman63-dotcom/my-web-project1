<?php
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "hasindu" && $password == "hasi@123") {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_dashboard.php"); 
        exit();
    } else {
        
        $_SESSION['error_msg'] = "Wrong username or password!";
        header("Location: admin_login.php"); 
        exit();
    }
}


$error = "";
if (isset($_SESSION['error_msg'])) {
    $error = $_SESSION['error_msg'];
    unset($_SESSION['error_msg']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            background: #000;
        }

        
        #bgVideo {
            position: fixed;
            right: 0;
            bottom: 0;
            min-width: 100%;
            min-height: 100%;
            z-index: -1;
            object-fit: cover;
            filter: brightness(0.5); 
        }


        .login-box {
            position: relative;
            width: 400px;
            padding: 50px 40px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);
            border-radius: 30px; 
            
    
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 
                0 25px 45px rgba(0, 0, 0, 0.2),
                inset 0 0 15px rgba(255, 255, 255, 0.2),
                inset 0 0 30px rgba(255, 255, 255, 0.05);
            
            text-align: center;
            color: #fff;
        }

        
        .login-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 50%;
            background: linear-gradient(rgba(255,255,255, 0.1), transparent);
            border-radius: 30px 30px 0 0;
            pointer-events: none;
        }

        h2 {
            font-weight: 600;
            margin-bottom: 30px;
            letter-spacing: 2px;
            text-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        
        input {
            width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            outline: none;
            color: #fff;
            font-size: 1rem;
            transition: 0.3s;
        }

        input:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 15px;
            background: #fff; 
            color: #333;
            font-weight: bold;
            font-size: 1.1rem;
            cursor: pointer;
            transition: 0.3s ease;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .btn:hover {
            transform: translateY(-2px);
            background: #d81b60; 
            color: #fff;
        }

        .error {
            background: rgba(255, 0, 0, 0.2);
            border-left: 4px solid #ff4b2b;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 0.85rem;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #fff;
        }
    </style>
</head>
<body>

    <video autoplay muted loop playsinline id="bgVideo">
        <source src="bg5_video.mp4" type="video/mp4">
    </video>

    <div class="login-box">
        <h2>ADMIN LOGIN</h2>
        
        <?php if($error != ""): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login" class="btn">LOGIN</button>
        </form>
        
        <a href="my_project.html" class="back-link">← Return to Home</a>
    </div>

</body>
</html>