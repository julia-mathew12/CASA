<?php 
// Start the session and configure cache settings
ini_set('session.cache_limiter', 'public');
session_cache_limiter(false);
session_start();

include("config.php");

// Fetch bookings from the database
$booking_query = "SELECT b.*, p.title FROM booking b JOIN property p ON b.hostelid = p.pid";
$booking_result = mysqli_query($con, $booking_query);

// Check for query execution errors
if (!$booking_result) {
    die("Database query failed: " . mysqli_error($con));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
        <title>CASA : Feels Like Home</title>
		
		<!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
		
		<!-- Bootstrap CSS -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
		
		<!-- Fontawesome CSS -->
        <link rel="stylesheet" href="assets/css/font-awesome.min.css">
		
		<!-- Feathericon CSS -->
        <link rel="stylesheet" href="assets/css/feathericon.min.css">
		
		<!-- Datatables CSS -->
		<link rel="stylesheet" href="assets/plugins/datatables/dataTables.bootstrap4.min.css">
		<link rel="stylesheet" href="assets/plugins/datatables/responsive.bootstrap4.min.css">
		<link rel="stylesheet" href="assets/plugins/datatables/select.bootstrap4.min.css">
		<link rel="stylesheet" href="assets/plugins/datatables/buttons.bootstrap4.min.css">
		
		<!-- Main CSS -->
        <link rel="stylesheet" href="assets/css/style.css">
		
		<!--[if lt IE 9]>
			<script src="assets/js/html5shiv.min.js"></script>
			<script src="assets/js/respond.min.js"></script>
		<![endif]-->
    </head>
    <body>
	
		<!-- Main Wrapper -->
		
		
			<!-- Header -->
				<?php include("header.php"); ?>
			<!-- /Sidebar -->
			
			<!-- Page Wrapper -->
            <div class="page-wrapper">
                <div class="content container-fluid"></div>
        
        <!-- Booking List -->
        <div class="full-row">
            <div class="container">
                <h2 class="text-secondary text-center">View Bookings</h2>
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
                                <th>Property</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Check if there are any bookings
                            if (mysqli_num_rows($booking_result) > 0) {
                                while ($booking = mysqli_fetch_assoc($booking_result)) : ?>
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
                                <?php endwhile; 
                            } else {
                                echo "<tr><td colspan='9' class='text-center'>No bookings found.</td></tr>";
                            } ?>
                        </tbody>
                    </table>
                </div>            
            </div>
        </div>
        
        <!-- Scroll to top --> 
        <a href="#" class="bg-secondary text-white" id="scroll"><i class="fas fa-angle-up"></i></a> 
    </div>
</div>

<!-- JavaScript Links -->
<script src="js/jquery.min.js"></script> 
<script src="js/bootstrap.min.js"></script> 
</body>
</html>
