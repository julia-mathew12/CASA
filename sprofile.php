<?php 
session_start();
include("config.php");

// Check if student is logged in
if (!isset($_SESSION['sid'])) {
    header("Location: slogin.php");
    exit();
}

// Fetch student details
$sid = $_SESSION['sid'];
$query = "SELECT * FROM students WHERE sid=?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $sid); // Assuming sid is an integer
$stmt->execute();
$res = $stmt->get_result();
$student = $res->fetch_assoc();
$stmt->close();

if (!$student) {
    echo "<p class='alert alert-danger'>No student found.</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>student Profile</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS for Profile Design -->
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            font-family: 'Muli', sansstudentif;
            background-color: #f4f7f9;
        }
        .profile-card {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
        }
        .profile-info h2 {
            margin-top: 15px;
            font-size: 24px;
            font-weight: 600;
        }
        .profile-info .info {
            font-size: 16px;
            color: #6c757d;
        }
        .btn-block {
            background-color: #ff4d4f;
            border: none;
            padding: 10px 20px;
            color: white;
            border-radius: 5px;
        }
    </style>

</head>
<body>
<?php include("include/sheader.php");?>
<div class="container mt-5">
    <div class="row">
        <div class="col-lg-6 mx-auto">
            <div class="profile-card text-center">
                <!-- student Image -->
                <img src="images/user/<?php echo $student['image']; ?>" class="profile-img" alt="student Image">
                
                <!-- student Info -->
                <div class="profile-info mt-4">
                    <h2><?php echo $student['name']; ?></h2>
                    <p class="info"><i class="fas fa-envelope"></i> <?php echo $student['email']; ?></p>
                    <p class="info"><i class="fas fa-phone"></i> <?php echo $student['phone']; ?></p>
                </div>
                
              
            </div>
        </div>
    </div>
</div>
<?php include("include/footer.php");?>
<!-- JS files (for Bootstrap and jQuery) -->
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
