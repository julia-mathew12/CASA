<?php 
// Start the session and configure cache settings
ini_set('session.cache_limiter', 'public');
session_cache_limiter(false);
session_start();
include("config.php");

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("location:slogin.php");
    exit; // Ensure script stops after redirection
}

$email = $_SESSION['email'];

// Use a prepared statement to avoid SQL injection
$stmt = $con->prepare("
    SELECT b.*, p.title 
    FROM booking b
    JOIN property p ON b.hostelid = p.pid
    WHERE b.email = ?
");
$stmt->bind_param("s", $email); // Bind the email as a string parameter

// Execute the query and handle errors
if ($stmt->execute()) {
    $result = $stmt->get_result();
} else {
    die("Error fetching bookings: " . $stmt->error); // Exit on SQL query failure with error message
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="images/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <title>CASA : Feels Like Home</title>
</head>
<body>

<div id="page-wrapper">
    <div class="row"> 
        <!-- Header -->
        <?php include("include/sheader.php"); ?>
        
        <!-- Bookings Table -->
        <div class="full-row">
            <div class="container">
                <h2 class="text-secondary text-center">My Bookings</h2>
                <div class="row p-5 bg-white">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student Name</th>
                                <th>Contact Info</th>
                                <th>Guardian Name</th>
                                <th>Guardian Contact</th>
                                <th>Stay From</th>
                                <th>Stay Duration</th>
                                <th>Email</th>
                                <th>Property Title</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($booking = $result->fetch_assoc()) : ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($booking['id']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['sname']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['contactinfo']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['guardianname']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['guardiancontact']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['stayfrom']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['stayduration']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['email']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['title']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center">No bookings found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>            
            </div>
        </div>
        
        <!-- Footer -->
        <?php include("include/footer.php"); ?>
        
        <!-- Scroll to top --> 
        <a href="#" class="bg-secondary text-white" id="scroll"><i class="fas fa-angle-up"></i></a> 
    </div>
</div>

<!-- JavaScript Links -->
<script src="js/jquery.min.js"></script> 
<script src="js/bootstrap.min.js"></script> 
</body>
</html>
