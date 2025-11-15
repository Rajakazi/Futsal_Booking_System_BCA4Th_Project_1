<?php
session_start();
require 'includes/db.php'; 
$conn = db_connect();

// Only include header after processing login
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_type'] = $user['type'];

        if($user['type']=='admin') header('Location: admin/dashboard.php');
        elseif($user['type']=='manager') header('Location: manager/dashboard.php');
        else header('Location: user/dashboard.php');

        exit;
    } else {
        $error = "Invalid email or password!";
    }
}

// Include header AFTER processing login to prevent "headers already sent"
include 'includes/header.php'; 
?>

<h2 style="color: red; text-align: center; margin-top: 100px;">Login</h2>

<?php if($error != '') echo "<p style='color:red; text-align:center;'>$error</p>"; ?>

<form method="post" style="max-width:300px; margin:auto; border:1px solid #706060ff; padding:20px; border-radius:5px; background: #332121bb; margin-top:20px;">
    <label>Email:</label><br>
    <input type="email" name="email" required style="width:100%; padding:8px; margin:5px 0;"><br>

    <label>Password:</label><br>
    <input type="password" name="password" required style="width:100%; padding:8px; margin:5px 0;"><br>

    <input type="submit" value="Login" style="width:100%; padding:10px; background:#2563eb; color:#fff; border:none; border-radius:5px; cursor:pointer; margin-top:10px;">
</form>

<p style="text-align:center; margin-top:15px; color: #fc3807ff;">
    Don't have an account? 
    <a href="register.php" style="color: rgba(252, 7, 129, 1); text-decoration:none;">Register Here</a>
</p>

<?php include 'includes/footer.php'; ?>
