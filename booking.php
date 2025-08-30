<?php 
// Start the session and configure cache settings
ini_set('session.cache_limiter', 'public');
session_cache_limiter(false);
session_start();
include("config.php");

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("location:slogin.php");
    exit;
}

$error = "";
$msg = "";

// Get the hostelid from the URL
$hostelid = isset($_GET['hostelid']) ? intval($_GET['hostelid']) : null;

if (!$hostelid) {
    $error = "<p class='alert alert-warning'>Invalid hostel ID</p>";
}

// Handle form submission
if (isset($_POST['add'])) {
    // Fetch and sanitize form data
    $sname = filter_input(INPUT_POST, 'sname', FILTER_SANITIZE_STRING);
    $contactinfo = filter_input(INPUT_POST, 'contactinfo', FILTER_SANITIZE_STRING);
    $guardianname = filter_input(INPUT_POST, 'guardianname', FILTER_SANITIZE_STRING);
    $guardiancontact = filter_input(INPUT_POST, 'guardiancontact', FILTER_SANITIZE_STRING);
    $stayfrom = $_POST['stayfrom']; 
    $stayduration = $_POST['stayduration'];
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

    // Validate email input
    if (!$email) {
        $error = "<p class='alert alert-warning'>Invalid email address</p>";
    } else if ($hostelid) {
        // Prepare SQL statement
        $stmt = $con->prepare("INSERT INTO booking (sname, contactinfo, guardianname, guardiancontact, stayfrom, stayduration, email, hostelid) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssi", $sname, $contactinfo, $guardianname, $guardiancontact, $stayfrom, $stayduration, $email, $hostelid);

        // Execute the query and handle errors
        if ($stmt->execute()) {
            $msg = "<p class='alert alert-success'>Booking Inserted Successfully</p>";
        } else {
            $error = "<p class='alert alert-warning'>Booking Not Inserted: Some Error</p>";
        }
        
        $stmt->close();
    } else {
        $error = "<p class='alert alert-warning'>Hostel ID not found.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="images/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <title>CASA : Student Booking</title>
</head>
<body>

<div id="page-wrapper">
    <div class="row"> 
        <!-- Header -->
        <?php include("include/sheader.php"); ?>
        
        <!-- Booking Form -->
        <div class="full-row">
            <div class="container">
                <h2 class="text-secondary text-center">Submit Booking</h2>
                <div class="row p-5 bg-white">
                    <form method="post" enctype="multipart/form-data">
                        <div class="description">
                            <h5 class="text-secondary">Basic Information</h5><hr>
                            <?php echo $error; ?>
                            <?php echo $msg; ?>
                            
                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label">Student Name</label>
                                <div class="col-lg-9">
                                    <input type="text" class="form-control" name="sname" required placeholder="Enter Student Name">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label">Contact Info</label>
                                <div class="col-lg-9">
                                    <input type="text" class="form-control" name="contactinfo" required placeholder="Enter Contact Info">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label">Guardian Name</label>
                                <div class="col-lg-9">
                                    <input type="text" class="form-control" name="guardianname" required placeholder="Enter Guardian Name">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label">Guardian Contact</label>
                                <div class="col-lg-9">
                                    <input type="text" class="form-control" name="guardiancontact" required placeholder="Enter Guardian Contact">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label">Stay From</label>
                                <div class="col-lg-9">
                                    <input type="date" class="form-control" name="stayfrom" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label">Stay Duration</label>
                                <div class="col-lg-9">
                                    <input type="date" class="form-control" name="stayduration" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label">Email</label>
                                <div class="col-lg-9">
                                    <input type="email" class="form-control" name="email" required placeholder="Enter Email">
                                </div>
                            </div>

                            <!-- Hidden input for hostel ID -->
                            <input type="hidden" name="hostelid" value="<?php echo htmlspecialchars($hostelid); ?>">

                            <input type="submit" value="Submit Booking" class="btn btn-info" name="add" style="margin-left:200px;">
                        </div>
                    </form>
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
<script src="js/validation.js"></script> 
</body>
</html>

