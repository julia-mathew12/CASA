<?php
session_start();
include("config.php");

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Check if token exists and is valid
    $sql = "SELECT * FROM password_resets WHERE token = '$token' AND expires >= " . date("U");
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) == 1) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $new_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $email = mysqli_fetch_assoc($result)['uemail'];

            // Update the user's password
            $sql = "UPDATE user SET password = '$new_password' WHERE uemail = '$email'";
            mysqli_query($con, $sql);

            // Remove the reset token
            $sql = "DELETE FROM password_resets WHERE token = '$token'";
            mysqli_query($con, $sql);

            $message = "Your password has been reset successfully.";
        }
    } else {
        $message = "This token is invalid or has expired.";
    }
} else {
    $message = "No token provided.";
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
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .password-reset-form h2 {
            margin-bottom: 20px;
            color: #333;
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
            transition: background-color 0.3s, transform 0.3s;
        }
        .password-reset-form button:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
        .alert {
            margin-top: 20px;
        }
    </style>
    <title>CASA : Password Reset</title>
</head>
<body>

<div id="page-wrapper">
    <div class="row"> 
        <!-- Header -->
        <?php include("include/header.php"); ?>

        <div class="password-reset-form">
            <h2>Reset Your Password</h2>
            <form action="" method="POST">
                <?php if (isset($message)): ?>
                    <div class="alert alert-info"><?php echo $message; ?></div>
                <?php endif; ?>
                <input type="password" name="password" placeholder="Enter new password" required>
                <button type="submit">Reset Password</button>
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
