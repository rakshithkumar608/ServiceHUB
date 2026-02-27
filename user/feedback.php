<?php
session_start();
include '../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['request_id'])) {
    header("Location: dashboard.php");
    exit();
}

$request_id = intval($_GET['request_id']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $rating = intval($_POST['rating']);
    $comment = $conn->real_escape_string($_POST['comment']);

    $check_sql = "SELECT * FROM feedback 
                  WHERE user_id = '$user_id' 
                  AND service_request_id = '$request_id'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        $error = "You already submitted feedback.";
    } else {

        $sql = "INSERT INTO feedback 
                (user_id, service_request_id, rating, comment)
                VALUES 
                ('$user_id', '$request_id', '$rating', '$comment')";

        if ($conn->query($sql)) {
            $success = "Feedback submitted successfully!";
        } else {
            $error = "Something went wrong.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Give Feedback</title>
    <link rel="stylesheet" href="../css/feedback.css">
</head>
<body>

<div class="feedback-container">
    <h2>⭐ Give Your Feedback</h2>

    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <label>Rating</label>
        <select name="rating" required>
            <option value="">Select Rating</option>
            <option value="1">1 - Very Bad</option>
            <option value="2">2 - Bad</option>
            <option value="3">3 - Average</option>
            <option value="4">4 - Good</option>
            <option value="5">5 - Excellent</option>
        </select>

        <label>Your Comment</label>
        <textarea name="comment" placeholder="Write your feedback..." required></textarea>

        <button type="submit">Submit Feedback</button>
    </form>

    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>