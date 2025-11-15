<?php
session_start();
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'manager'){
    header("Location: ../login.php");
    exit;
}

require '../includes/db.php';
$conn = db_connect();
include '../includes/header.php';

$manager_id = $_SESSION['user_id'];
$msg = "";

// Handle delete request
if(isset($_GET['delete'])){
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM futsals WHERE id='$delete_id' AND manager_id='$manager_id'");
    $msg = "Futsal deleted successfully!";
}

// Handle add/update
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $contact = $_POST['contact'];
    $futsal_id = $_POST['futsal_id'] ?? 0;

    // Image upload handling
    $logo = '';
    if(isset($_FILES['logo']) && $_FILES['logo']['name'] != ''){
        $target_dir = "../assets/uploads/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0755, true);

        $file_name = time() . "_" . basename($_FILES["logo"]["name"]);
        $target_file = $target_dir . $file_name;

        if(move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file)){
            $logo = "assets/uploads/" . $file_name;
        } else {
            $msg = "Error uploading file!";
        }
    }

    if($futsal_id > 0){
        // Update futsal
        $current_logo = $conn->query("SELECT logo FROM futsals WHERE id='$futsal_id'")->fetch_assoc()['logo'];
        if($logo == '') $logo = $current_logo;

        $stmt = $conn->prepare("UPDATE futsals SET name=?, address=?, city=?, contact=?, logo=? WHERE id=? AND manager_id=?");
        $stmt->bind_param("sssssis", $name, $address, $city, $contact, $logo, $futsal_id, $manager_id);
        $stmt->execute();
        $msg = "Futsal updated successfully!";
    } else {
        // Add new futsal
        $stmt = $conn->prepare("INSERT INTO futsals (name, address, city, contact, manager_id, logo) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssis", $name, $address, $city, $contact, $manager_id, $logo);
        $stmt->execute();
        $msg = "Futsal added successfully!";
    }
}

// Fetch all manager futsals
$futsal_res = $conn->query("SELECT * FROM futsals WHERE manager_id='$manager_id'");
?>

<div class="futsal-card">
    <h2>Manage Futsals</h2>

    <?php if($msg != ""): ?>
        <p class="message"><?php echo $msg; ?></p>
    <?php endif; ?>

    <!-- Add/Edit Form -->
    <form method="post" enctype="multipart/form-data" class="animated-form">
        <input type="hidden" name="futsal_id" id="futsal_id" value="">
        <label>Name:</label>
        <input type="text" name="name" id="name" required>

        <label>Address:</label>
        <input type="text" name="address" id="address" required>

        <label>City:</label>
        <input type="text" name="city" id="city" required>

        <label>Contact:</label>
        <input type="text" name="contact" id="contact">

        <label>Logo:</label>
        <input type="file" name="logo" id="logo">
        <img src="" class="logo-preview" id="logo-preview" style="display:none;"><br>

        <button type="submit" id="form-btn">Add Futsal</button>
    </form>

    <!-- Existing futsals table -->
    <h3 style="text-align:center; margin-top:30px;">Your Futsals</h3>
    <table class="futsal-table">
        <tr>
            <th>Name</th>
            <th>City</th>
            <th>Contact</th>
            <th>Logo</th>
            <th>Actions</th>
        </tr>
        <?php while($futsal = $futsal_res->fetch_assoc()): ?>
        <tr>
            <td><?php echo $futsal['name']; ?></td>
            <td><?php echo $futsal['city']; ?></td>
            <td><?php echo $futsal['contact']; ?></td>
            <td><img src="../<?php echo $futsal['logo']; ?>" style="max-width:80px; border-radius:5px;"></td>
            <td>
                <button class="edit-btn" 
                        data-id="<?php echo $futsal['id']; ?>"
                        data-name="<?php echo $futsal['name']; ?>"
                        data-address="<?php echo $futsal['address']; ?>"
                        data-city="<?php echo $futsal['city']; ?>"
                        data-contact="<?php echo $futsal['contact']; ?>"
                        data-logo="../<?php echo $futsal['logo']; ?>">Edit</button>
                <a href="?delete=<?php echo $futsal['id']; ?>" onclick="return confirm('Are you sure?')">
                    <button class="delete-btn">Delete</button>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include '../includes/footer.php'; ?>

<style>
/* Same animations and styling as before for futsal-card and form */
.futsal-card {
    max-width: 800px;
    margin: 50px auto;
    padding: 30px 25px;
    background: linear-gradient(135deg, #fff, #e0f2f1);
    border-radius: 12px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.12);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    animation: fadeIn 1s ease;
}

.futsal-card h2, .futsal-card h3 {
    text-align: center;
    color: #00796b;
    margin-bottom: 20px;
}

.message {
    text-align: center;
    color: #2e7d32;
    font-weight: bold;
    margin-bottom: 15px;
    animation: pop 0.6s ease;
}

.animated-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.animated-form label {
    font-weight: bold;
    color: #004d40;
}

.animated-form input[type="text"],
.animated-form input[type="file"] {
    padding: 12px 15px;
    border-radius: 8px;
    border: 2px solid #b2dfdb;
    font-size: 16px;
    transition: all 0.3s ease;
}

.animated-form input:focus {
    border-color: #00796b;
    box-shadow: 0 0 8px rgba(0,121,107,0.4);
    outline: none;
}

.logo-preview {
    margin-top: 10px;
    border-radius: 8px;
    max-width: 150px;
    transition: transform 0.3s ease;
}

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
}

.animated-form button:hover {
    background: #004d40;
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.futsal-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.futsal-table th, .futsal-table td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
}

.edit-btn, .delete-btn {
    padding: 6px 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin: 2px;
}

.edit-btn { background: #0288d1; color: #fff; }
.delete-btn { background: #d32f2f; color: #fff; }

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
</style>

<script>
// JS to populate edit form when clicking Edit
document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', function(){
        document.getElementById('futsal_id').value = this.dataset.id;
        document.getElementById('name').value = this.dataset.name;
        document.getElementById('address').value = this.dataset.address;
        document.getElementById('city').value = this.dataset.city;
        document.getElementById('contact').value = this.dataset.contact;
        let logoPreview = document.getElementById('logo-preview');
        logoPreview.src = this.dataset.logo;
        logoPreview.style.display = 'block';
        document.getElementById('form-btn').innerText = 'Update Futsal';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});
</script>
