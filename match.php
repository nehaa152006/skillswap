<?php
include 'includes/session.php';
include 'includes/db.php';

$user_id = $_SESSION['user_id'];

$query = "SELECT skill_teach, skill_learn FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

$skill_teach = $user['skill_teach'];
$skill_learn = $user['skill_learn'];

$sql = "SELECT * FROM users 
        WHERE skill_teach = '$skill_learn'
        AND skill_learn = '$skill_teach'
        AND id != $user_id";

$matches = mysqli_query($conn, $sql);
if (!$matches) {
    die("Error fetching matches: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Matches - SkillSwap</title>
  <link rel="stylesheet" href="assets/css/match-style.css">
  <link href="https://use.fontawesome.com/releases/v6.5.1/css/all.css" rel="stylesheet">
</head>
<body>

<div class="container">

  <h2 class="title">🔄 Matched Skill Swap Partners</h2>

  <?php if (mysqli_num_rows($matches) > 0) { ?>
    <div class="match-list">
      <?php while ($match = mysqli_fetch_assoc($matches)) { ?>
        <div class="match-card">
          <h3><?php echo $match['name']; ?></h3>
          <p><i class="fas fa-book-reader"></i> Wants to Learn: <span><?php echo $match['skill_learn']; ?></span></p>
          <p><i class="fas fa-chalkboard-teacher"></i> Can Teach: <span><?php echo $match['skill_teach']; ?></span></p>
          <a href="request_swap.php?receiver_id=<?php echo $match['id']; ?>" class="btn-swap">Send Swap Request</a>
        </div>
      <?php } ?>
    </div>
  <?php } else { ?>
    <p class="no-match">😢 No matches found yet. Try updating your skills.</p>
  <?php } ?>

  <div class="back-btn">
    <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
  </div>

</div>

</body>
</html>
