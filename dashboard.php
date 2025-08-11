<?php
include 'includes/session.php';
include 'includes/db.php';

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

$count_sql = "SELECT COUNT(*) AS total FROM swap_requests WHERE receiver_id = $user_id AND status = 'pending'";
$count_result = mysqli_query($conn, $count_sql);
$count_data = mysqli_fetch_assoc($count_result);
$pending_count = $count_data['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - SkillSwap</title>
  <link href="https://use.fontawesome.com/releases/v6.5.1/css/all.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/dashboard-style.css">
</head>
<body>

<div class="container">

  <div class="welcome-card">
    <h2>Welcome, <?php echo $user['name']; ?> 👋</h2>
    <?php if (!empty($user['profile_pic'])) { ?>
      <img src="<?php echo $user['profile_pic']; ?>" class="profile-pic">
    <?php } ?>
  </div>

  <div class="nav-links">
    <a href="profile.php" class="btn-card"><i class="fas fa-user-cog"></i> Set Your Skills</a>
    <a href="chat.php" class="btn-card"><i class="fas fa-comments"></i> Chat</a>
    <a href="match.php" class="btn-card"><i class="fas fa-users"></i> Find Matches</a>
    <a href="requests.php" class="btn-card"><i class="fas fa-envelope"></i> Requests (<?php echo $pending_count; ?>)</a>
    <a href="logout.php" class="btn-card logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>

</div>

</body>
</html>
