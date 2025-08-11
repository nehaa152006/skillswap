<?php
include 'includes/session.php';
include 'includes/db.php';

$user_id = $_SESSION['user_id'];

$message = "";
$message_type = "";

if (isset($_GET['receiver_id'])) {
    $receiver_id = $_GET['receiver_id'];

    $check = "SELECT * FROM swap_requests WHERE sender_id=$user_id AND receiver_id=$receiver_id";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        $message = "You already sent a request to this user!";
        $message_type = "warning";
    } else {
        $sql = "INSERT INTO swap_requests (sender_id, receiver_id) VALUES ($user_id, $receiver_id)";
        if (mysqli_query($conn, $sql)) {
            $message = "🎉 Swap request sent successfully!";
            $message_type = "success";
        } else {
            $message = "❌ Error: " . mysqli_error($conn);
            $message_type = "error";
        }
    }
} else {
    $message = "⚠️ Invalid request!";
    $message_type = "error";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Swap Request - SkillSwap</title>
  <link rel="stylesheet" href="assets/css/request-style.css">
  <link href="https://use.fontawesome.com/releases/v6.5.1/css/all.css" rel="stylesheet">
</head>
<body>

<div class="container">
  <div class="message-box <?php echo $message_type; ?>">
    <h2><?php echo $message; ?></h2>
    <a href="match.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Matches</a>
  </div>
</div>

</body>
</html>
