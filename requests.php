<?php
include 'includes/session.php';
include 'includes/db.php';

$user_id = $_SESSION['user_id'];

// Sent requests
$sent_sql = "SELECT swap_requests.*, users.name FROM swap_requests 
             JOIN users ON swap_requests.receiver_id = users.id
             WHERE swap_requests.sender_id = $user_id";
$sent_result = mysqli_query($conn, $sent_sql);

// Received requests
$received_sql = "SELECT swap_requests.*, users.name FROM swap_requests 
                 JOIN users ON swap_requests.sender_id = users.id
                 WHERE swap_requests.receiver_id = $user_id";
$received_result = mysqli_query($conn, $received_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Swap Requests - SkillSwap</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/requests-style.css">
  <link href="https://use.fontawesome.com/releases/v6.5.1/css/all.css" rel="stylesheet">
</head>
<body>

<div class="page-container">
  <div class="card-container">
    <h2><i class="fas fa-exchange-alt"></i> Your Swap Requests</h2>

    <h4>📤 Requests You Sent:</h4>
    <ul class="list-group mb-4">
      <?php while ($sent = mysqli_fetch_assoc($sent_result)) { ?>
        <li class="list-group-item">
          To: <strong><?php echo $sent['name']; ?></strong> 
          <span class="status-badge <?php echo $sent['status']; ?>"><?php echo ucfirst($sent['status']); ?></span>
        </li>
      <?php } ?>
    </ul>

    <h4>📥 Requests You Received:</h4>
    <ul class="list-group mb-4">
      <?php while ($received = mysqli_fetch_assoc($received_result)) { ?>
        <li class="list-group-item">
          From: <strong><?php echo $received['name']; ?></strong> 
          <span class="status-badge <?php echo $received['status']; ?>"><?php echo ucfirst($received['status']); ?></span>
          <?php if (strtolower($received['status']) == 'pending') { ?>
            <a href="handle_request.php?id=<?php echo $received['id']; ?>&action=accept" class="btn neon-btn accept-btn">Accept</a>
            <a href="handle_request.php?id=<?php echo $received['id']; ?>&action=reject" class="btn neon-btn reject-btn">Reject</a>
          <?php } ?>
        </li>
      <?php } ?>
    </ul>

    <a href="dashboard.php" class="btn neon-btn back-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
  </div>
</div>

</body>
</html>
