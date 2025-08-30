<?php 
// Start the session and configure cache settings
ini_set('session.cache_limiter', 'public');
session_cache_limiter(false);
session_start();
include("config.php");

// Redirect if not logged in
if (!isset($_SESSION['uemail'])) {
    header("location:login.php");
    exit;
}

// Function to fetch bookings for the logged-in user
function fetchBookings($con, $uemail) {
    // Prepare SQL query using prepared statements to prevent SQL injection
    $sql = "
        SELECT b.*, p.title 
        FROM booking b
        JOIN property p ON b.hostelid = p.pid
        WHERE p.pemail = ?";

    $stmt = $con->prepare($sql);
    if (!$stmt) {
        throw new Exception("SQL preparation error: " . $con->error);
    }

    // Bind the email to the query
    $stmt->bind_param("s", $uemail);

    // Execute the query
    if (!$stmt->execute()) {
        throw new Exception("SQL execution error: " . $stmt->error);
    }

    // Fetch the results
    return $stmt->get_result();
}

// Fetch the logged-in user's email
$uemail = $_SESSION['uemail'];
$result = null;

try {
    $result = fetchBookings($con, $uemail);
} catch (Exception $e) {
    $error_message = "An error occurred while fetching bookings. Please try again later.";
    error_log($e->getMessage()); // Log the detailed error for debugging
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
        <?php include("include/header.php"); ?>
        
        <!-- Bookings Table -->
        <div class="full-row">
            <div class="container">
                <h2 class="text-secondary text-center">Bookings for Your Properties</h2>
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
                            <?php if ($result && $result->num_rows > 0): ?>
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
                                    <td colspan="9" class="text-center">No bookings found for your properties.</td>
                                </tr>
                                <?php
                                // Debugging: Display the user's email and SQL query if no results
                                echo "<tr><td colspan='9' class='text-center text-danger'>Debug Info: User Email: " . htmlspecialchars($uemail) . "</td></tr>";
                                error_log("Debug Info: User Email: " . $uemail); // Log for debugging
                                ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>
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

<?php
// Close the statement
if (isset($stmt)) {
    $stmt->close();
}

// Close the database connection
$con->close();
?>

