<?php
session_start();
require '../includes/db.php';
$conn = db_connect();

// Assume manager logged in
$manager_id = $_SESSION['user_id'];

// Fetch manager's futsal
$futsal_res = $conn->query("SELECT * FROM futsals WHERE manager_id='$manager_id'");
$futsal = $futsal_res->fetch_assoc();

$message = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $date = $_POST['slot_date'];
    $start = $_POST['start_time'];
    $end = $_POST['end_time'];

    $stmt = $conn->prepare("INSERT INTO slots (futsal_id, slot_date, start_time, end_time) VALUES (?,?,?,?)");
    $stmt->bind_param("isss", $futsal['id'], $date, $start, $end);
    if($stmt->execute()){
        $message = "Slot added successfully!";
    } else {
        $message = $conn->error;
    }
}
?>

<div class="slot-form-container">
    <h2>Add New Slot</h2>
    <?php if($message): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>
    <form method="post" class="animated-form">
        <label>Date</label>
        <input type="date" name="slot_date" required>
        
        <label>Start Time</label>
        <input type="time" name="start_time" required>
        
        <label>End Time</label>
        <input type="time" name="end_time" required>
        
        <button type="submit">Add Slot</button>
    </form>
</div>

<style>
/* Container */
.slot-form-container {
    max-width: 500px;
    margin: 50px auto;
    padding: 30px 25px;
    background: linear-gradient(135deg, #e0f7fa, #fff9c4);
    border-radius: 12px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    animation: fadeIn 1s ease;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Heading */
.slot-form-container h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #006064;
    font-size: 28px;
    letter-spacing: 1px;
}

/* Message */
.message {
    text-align: center;
    color: #00796b;
    font-weight: bold;
    margin-bottom: 15px;
    animation: pop 0.6s ease;
}

/* Form styling */
.animated-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.animated-form label {
    font-weight: bold;
    color: #004d40;
    margin-bottom: 5px;
    transition: color 0.3s ease;
}

.animated-form input {
    padding: 12px 15px;
    border-radius: 8px;
    border: 2px solid #b2dfdb;
    font-size: 16px;
    transition: all 0.3s ease;
}

.animated-form input:focus {
    border-color: #00796b;
    box-shadow: 0 0 8px rgba(0, 121, 107, 0.4);
    outline: none;
}

/* Button */
.animated-form button {
    padding: 12px;
    font-size: 18px;
    background: #00796b;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s ease;
    transform: translateY(0);
}

.animated-form button:hover {
    background: #004d40;
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Animations */
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(-20px);}
    to {opacity: 1; transform: translateY(0);}
}

@keyframes pop {
    0% {transform: scale(0);}
    70% {transform: scale(1.1);}
    100% {transform: scale(1);}
}

/* Responsive */
@media(max-width: 480px){
    .slot-form-container {
        padding: 25px 15px;
    }
    .animated-form button {
        font-size: 16px;
    }
}
</style>
