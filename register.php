<?php
session_start();
require 'includes/db.php';
$conn = db_connect();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $contact = trim($_POST['contact']);
    $type = $_POST['type'];

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        $error_msg = "This email is already registered. Try another one.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name,email,password,contact,type) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $name, $email, $password, $contact, $type);

        if($stmt->execute()){
            // Automatically log in
            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['user_type'] = $type;

            // Redirect immediately based on type
            if($type == 'admin') {
                header("Location: admin/dashboard.php");
                exit;
            } elseif($type == 'manager') {
                header("Location: manager/dashboard.php");
                exit;
            } else {
                header("Location: user/dashboard.php");
                exit;
            }
        } else {
            $error_msg = "Error: ".$conn->error;
        }
    }
}

// Include header AFTER redirect logic to avoid "headers already sent"
include 'includes/header.php';
?>

<?php if(isset($error_msg)) echo "<p class='error-msg'>$error_msg</p>"; ?>

<form method="post" class="register-form">
    <h2>Register</h2>

    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <label>Contact:</label>
    <input type="text" name="contact">

    <label>Select Type:</label>
    <div class="type-selection">
        <input type="radio" id="user" name="type" value="user" checked>
        <label for="user" class="type-card">User</label>

        <input type="radio" id="manager" name="type" value="manager">
        <label for="manager" class="type-card">Manager</label>

        <input type="radio" id="admin" name="type" value="admin">
        <label for="admin" class="type-card">Admin</label>
    </div>

    <input type="submit" value="Register" class="submit-btn">

    <p class="login-link">
        Already have an account? 
        <a href="login.php">Login Here</a>
    </p>
</form>

<?php include 'includes/footer.php'; ?>

<style>
/* Keep your previous CSS exactly as it was */
body { font-family: "Poppins", sans-serif; background: linear-gradient(135deg, #a7e4ecff, #81f3edff, #0ea5e9); background-size: 400% 400%; animation: bgMove 18s ease infinite; min-height: 100vh; color: #fff;}
@keyframes bgMove {0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; }}
.register-form { margin: 60px auto; max-width: 400px; width: 100%; background: rgba(88, 85, 85, 0.95); padding: 30px; border-radius: 18px; backdrop-filter: blur(10px); box-shadow: 0 0 25px rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.15); animation: floatCard 4s ease-in-out infinite; }
@keyframes floatCard { 0% { transform: translateY(0); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0); } }
.register-form h2 { text-align: center; margin-bottom: 20px; font-size: 24px; font-weight: 600; }
.register-form input[type="text"], .register-form input[type="email"], .register-form input[type="password"] { width: 100%; padding: 12px; margin-top: 6px; margin-bottom: 16px; border-radius: 8px; border: none; outline: none; background: rgba(245, 241, 241, 0.96); color: #fff; font-size: 15px; transition: 0.3s ease; }
.register-form input:focus { background: rgba(255,255,255,0.25); box-shadow: 0 0 12px #38bdf8; }
.type-selection { display: flex; gap: 10px; margin-top: 8px; }
.type-selection input[type="radio"] { display: none; }
.type-card { flex: 1; padding: 10px 0; text-align: center; border-radius: 10px; cursor: pointer; background: rgba(255,255,255,0.15); transition: all 0.3s ease; font-weight: 600; }
.type-selection input[type="radio"]:checked + .type-card { background: #2563eb; color: #fff; box-shadow: 0 0 10px #2563eb; }
.submit-btn { width: 100%; padding: 14px; margin-top: 20px; background: #2563eb; color: #fff; font-size: 16px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer; position: relative; overflow: hidden; transition: background 0.3s ease, transform 0.2s ease; }
.submit-btn:hover { background: #1d4ed8; transform: scale(1.05); }
.login-link { text-align: center; margin-top: 18px; font-size: 14px; }
.login-link a { color: #06d6a0; font-weight: 500; text-decoration: none; }
.login-link a:hover { color: #2afadf; text-shadow: 0 0 6px #2afadf; }
.success-msg { text-align: center; color: #4ade80; margin-bottom: 12px; }
.error-msg { text-align: center; color: #ff6b6b; margin-bottom: 12px; }
@media(max-width: 500px) { .register-form { padding: 20px; } .type-selection { flex-direction: column; } }
</style>
