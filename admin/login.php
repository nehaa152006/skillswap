<?php
session_start();
if (isset($_POST['login'])) {
    $admin_email = "admin@swap.com";
    $admin_password = "admin123";

    if ($_POST['email'] == $admin_email && $_POST['password'] == $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid admin credentials!";
    }
}
?>
<link rel="stylesheet" href="assets/css/chat-style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container py-5">
  <div class="card mx-auto shadow" style="max-width:400px">
    <div class="card-body">
      <h3 class="text-center mb-4">Admin Login</h3>

      <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

      <form method="POST">
        <input type="email" name="email" placeholder="Admin Email" class="form-control mb-3" required>
        <input type="password" name="password" placeholder="Password" class="form-control mb-3" required>
        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
      </form>
    </div>
  </div>
</div>
