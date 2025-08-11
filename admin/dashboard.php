<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Total users
$user_query = "SELECT COUNT(*) AS total_users FROM users";
$user_result = mysqli_query($conn, $user_query);
$user_data = mysqli_fetch_assoc($user_result);

// Total swap requests
$request_query = "SELECT COUNT(*) AS total_requests FROM swap_requests";
$request_result = mysqli_query($conn, $request_query);
$request_data = mysqli_fetch_assoc($request_result);
?>

<link rel="stylesheet" href="assets/css/chat-style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container py-5">
  <h2 class="text-center mb-5">Admin Dashboard 📊</h2>

  <div class="row text-center">
    <div class="col-md-6 mb-4">
      <div class="card shadow p-4">
        <h4>Total Users</h4>
        <h2 class="text-primary"><?php echo $user_data['total_users']; ?></h2>
      </div>
    </div>

    <div class="col-md-6 mb-4">
      <div class="card shadow p-4">
        <h4>Total Swap Requests</h4>
        <h2 class="text-success"><?php echo $request_data['total_requests']; ?></h2>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="users.php" class="btn btn-outline-primary">Manage Users</a>
    <a href="logout.php" class="btn btn-outline-danger">Logout</a>
  </div>
</div>
