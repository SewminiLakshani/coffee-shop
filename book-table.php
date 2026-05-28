<?php 
// Header eka saha Database connection eka athulath kireema
include 'includes/header.php'; 

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $booking_date = $conn->real_escape_string($_POST['booking_date']);
    $booking_time = $conn->real_escape_string($_POST['booking_time']);
    $guests = intval($_POST['guests']);

    $sql = "INSERT INTO bookings (name, phone, booking_date, booking_time, guests) 
            VALUES ('$name', '$phone', '$booking_date', '$booking_time', $guests)";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert success'>🎉 Table Booked Successfully! See you soon.</div>";
    } else {
        $message = "<div class='alert error'>❌ Error: Something went wrong. Please try again.</div>";
    }
}
?>

<!-- Table Booking UI Section -->
<section class="booking-section">
    <h2>📅 Book a Table</h2>
    <p>Please fill out the form below to reserve your slot in advance.</p>

    <!-- Success or Error Message Display -->
    <?php echo $message; ?>

    <div class="form-container">
        <form action="book-table.php" method="POST" id="bookingForm">
            <div class="form-group">
                <label for="name">Your Name:</label>
                <input type="text" id="name" name="name" required placeholder="Enter full name">
            </div>

            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="text" id="phone" name="phone" required placeholder="e.g. 0771234567">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="booking_date">Choose Date:</label>
                    <input type="date" id="booking_date" name="booking_date" required min="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="form-group">
                    <label for="booking_time">Choose Time:</label>
                    <input type="time" id="booking_time" name="booking_time" required>
                </div>
            </div>

            <div class="form-group">
                <label for="guests">Number of Guests:</label>
                <select id="guests" name="guests" required>
                    <option value="1">1 Person</option>
                    <option value="2">2 Persons</option>
                    <option value="3">3 Persons</option>
                    <option value="4">4 Persons</option>
                    <option value="5">5+ Persons</option>
                </select>
            </div>

            <button type="submit" class="submit-btn">Confirm Reservation ☕</button>
        </form>
    </div>
</section>

<?php 
// Footer eka athulath kireema (Meke JavaScript tag eka thiyenawa)
include 'includes/footer.php'; 
?>
