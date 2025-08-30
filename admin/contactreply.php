<?php
session_start();
require("config.php");

if (!isset($_SESSION['auser'])) {
    header("location:index.php");
}

// Get the contact ID from the query parameter
$contactId = $_GET['id'] ?? '';
$contactDetails = [];

// Fetch the contact details
if ($contactId) {
    $query = mysqli_query($con, "SELECT * FROM contact WHERE cid = '$contactId'");
    $contactDetails = mysqli_fetch_assoc($query);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle the reply submission
    $replyMessage = $_POST['reply_message'] ?? '';
    $replyEmail = $contactDetails['email']; // Assuming 'email' is the correct field name

    // Send the reply email
    if (mail($replyEmail, "Reply to Your Contact Message", $replyMessage)) {
        $_SESSION['msg'] = "Reply sent successfully!";
    } else {
        $_SESSION['msg'] = "Failed to send reply. Please try again.";
    }

    // Redirect back to the contact list page
    header("location:contactview.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Reply to Contact</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h3>Reply to Contact</h3>
    
    <?php if ($contactDetails): ?>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($contactDetails['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($contactDetails['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($contactDetails['phone']); ?></p>
        <p><strong>Subject:</strong> <?php echo htmlspecialchars($contactDetails['subject']); ?></p>
        <p><strong>Message:</strong> <?php echo htmlspecialchars($contactDetails['message']); ?></p>

        <form method="POST">
            <div class="form-group">
                <label for="reply_message">Your Reply:</label>
                <textarea class="form-control" id="reply_message" name="reply_message" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Send Reply</button>
        </form>
    <?php else: ?>
        <p>No contact details found.</p>
    <?php endif; ?>
</div>

<script src="assets/js/jquery-3.2.1.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
</body>
</html>
