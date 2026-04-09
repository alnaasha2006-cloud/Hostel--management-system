<?php
session_start();

$admin_user = "admin";
$admin_pass = "1234";

if(isset($_POST['username']) && isset($_POST['password'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if($username === $admin_user && $password === $admin_pass){
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username; // Important!
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>FISAT Hostel Admin Login</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; }
        .login-container {
            width: 400px; margin: 60px auto;
            background: #fff; padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-align: center;
        }
        .login-container img { width: 100px; margin-bottom: 15px; border-radius: 50%; }
        .login-container h1 { margin-bottom: 20px; color: #001f4d; }
        .login-container input {
            width: 90%; padding: 10px; margin: 8px 0;
            border-radius: 6px; border: 1px solid #001f4d;
        }
        .login-container button {
            width: 95%; padding: 12px; margin-top: 12px;
            background: #001f4d; color: #fff; border: none;
            border-radius: 6px; cursor: pointer; font-size: 16px;
        }
        .login-container button:hover { background: #003366; }
        .error { color: red; margin-bottom: 10px; }
        .college-name { font-size: 20px; font-weight: bold; color: #001f4d; margin-bottom: 20px; }
        .date { margin-top: 20px; color: #555; font-size: 14px; }
    </style>
</head>
<body>

<div class="login-container">
    <img src="college_logo.png" alt="College Logo">
    <div class="college-name">FISAT Hostel Management</div>
    <h1>Admin Login</h1>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST" action="login.php">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <div class="date"><?php echo date("l, d F Y"); ?></div>
</div>

</body>
</html>