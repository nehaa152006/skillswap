<?php 
include 'includes/session.php';
include 'includes/db.php';

$user_id = $_SESSION['user_id'];

$status_message = "";
$status_type = "";

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'accept') {
        $status = 'accepted';
    } elseif ($action == 'reject') {
        $status = 'rejected';
    } else {
        $status_message = "⚠️ Invalid action!";
        $status_type = "error";
    }

    if (!$status_message) {
        $sql = "UPDATE swap_requests SET status='$status' WHERE id=$id AND receiver_id=$user_id";

        if (mysqli_query($conn, $sql)) {
            $icon = $status == 'accepted' ? 'fa-check-circle' : 'fa-times-circle';
            $status_message = "<i class='fas $icon'></i> Request <strong>$status</strong> successfully!";
            $status_type = $status == 'accepted' ? 'success' : 'reject';
        } else {
            $status_message = "❌ Error: " . mysqli_error($conn);
            $status_type = "error";
        }
    }
} else {
    $status_message = "⚠️ Invalid request!";
    $status_type = "error";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Handle Request - SkillSwap</title>
  <link rel="stylesheet" href="assets/css/handle-style.css">
  <link href="https://use.fontawesome.com/releases/v6.5.1/css/all.css" rel="stylesheet">
</head>
<body>

<div class="container">
  <div class="status-box <?php echo $status_type; ?>">
    <h2><?php echo $status_message; ?></h2>
    <a href="requests.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Requests</a>
  </div>
</div>

</body>
</html>
