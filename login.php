<?php 
include 'includes/header.php'; 

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role']; // Role එක session එකට ගන්නවා
            
            // Role එක අනුව අදාළ Dashboard එකට redirect කිරීම
            if ($user['role'] == 'admin') {
                echo "<script>window.location.href='admin-dashboard.php';</script>";
            } else {
                echo "<script>window.location.href='customer-dashboard.php';</script>";
            }
            exit;
        } else {
            $message = "<div class='alert error'>❌ Invalid password!</div>";
        }
    } else {
        $message = "<div class='alert error'>❌ No account found with this email.</div>";
    }
}
?>

<section class="auth-section">
    <h2>🔑 Account Login</h2>
    <p>Welcome back! Login to your account.</p>
    
    <?php echo $message; ?>

    <div class="auth-form-container">
        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Email Address:</label>
                <input type="email" name="email" required placeholder="Enter your email">
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required placeholder="Enter your password">
            </div>
            <button type="submit" class="submit-btn">Login</button>
            <p class="auth-link">Don't have an account? <a href="register.php">Register here</a></p>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
