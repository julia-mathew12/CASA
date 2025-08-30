<?php
session_start();
include("config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uemail = $_POST['uemail'];

    // Validate email format
    if (!filter_var($uemail, FILTER_VALIDATE_EMAIL)) {
        echo "<div class='alert alert-danger'>Invalid email format.</div>";
        exit;
    }

    // Prepare statement to check if the email exists
    $stmt = $con->prepare("SELECT * FROM user WHERE uemail = ?");
    $stmt->bind_param("s", $uemail);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Generate a unique token
        $token = bin2hex(random_bytes(50));
        $expires = time() + 1800; // Token valid for 30 minutes

        // Store token in the database
        $stmt = $con->prepare("INSERT INTO password_resets (uemail, token, expires) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $uemail, $token, $expires);
        $stmt->execute();

        // Send email with the reset link
        $resetLink = "http://yourdomain.com/reset_password.php?token=$token";
        $subject = "Password Reset Request";
        $message = "Click the link to reset your password: $resetLink";
        
        // Use a mail library or the native mail function
        if (mail($uemail, $subject, $message)) {
            echo "<div class='alert alert-success'>An email has been sent to reset your password.</div>";
        } else {
            echo "<div class='alert alert-danger'>Failed to send the email. Please try again later.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>No user found with that email.</div>";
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
    <meta name="description" content="Real Estate PHP">
    <link rel="shortcut icon" href="images/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .password-reset-form {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .password-reset-form input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ced4da;
            border-radius: 5px;
        }
        .password-reset-form button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .password-reset-form button:hover {
            background-color: #0056b3;
        }
    </style>
    <title>CASA : Feels Like Home</title>
</head>
<body>

<div id="page-wrapper">
    <div class="row"> 
        <!-- Header -->
        <?php include("include/header.php"); ?>
        
        <div class="password-reset-form">
            <h3 class="text-center">Reset Your Password</h3>
            <form action="" method="POST">
                <input type="email" name="uemail" placeholder="Enter your email" required>
                <button type="submit">Request Password Reset</button>
            </form>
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
<script src="js/custom.js"></script>
</body>
</html>
