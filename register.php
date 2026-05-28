<?php 
include 'includes/header.php'; 

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $password = $_POST['password'];
    
    // Password eka encryption hash kireema (HND standard)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Email eka check kireema
    $check_email = "SELECT id FROM users WHERE email = '$email'";
    $result = $conn->query($check_email);

    if ($result->num_rows > 0) {
        $message = "<div class='alert error'>❌ Email already exists! Try another.</div>";
    } else {
        $sql = "INSERT INTO users (full_name, email, phone, password) VALUES ('$full_name', '$email', '$phone', '$hashed_password')";
        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert success'>🎉 Registration successful! <a href='login.php'>Login here</a></div>";
        } else {
            $message = "<div class='alert error'>❌ Error occurred. Please try again.</div>";
        }
    }
}
?>

<section class="auth-section">
    <h2>📝 Create an Account</h2>
    <p>Join with us to order premium coffee & shorties.</p>
    
    <?php echo $message; ?>

    <div class="auth-form-container">
        <form action="register.php" method="POST">
            <div class="form-group">
                <label>Full Name:</label>
                <input type="text" name="full_name" required placeholder="Enter your full name">
            </div>
            <div class="form-group">
                <label>Email Address:</label>
                <input type="email" name="email" required placeholder="Enter your email">
            </div>
            <div class="form-group">
                <label>Phone Number:</label>
                <input type="text" name="phone" required placeholder="Enter your phone number">
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required placeholder="Create a strong password">
            </div>
            <button type="submit" class="submit-btn">Register Now</button>
            <p class="auth-link">Already have an account? <a href="login.php">Login here</a></p>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
