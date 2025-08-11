<?php
include 'includes/db.php';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $profile_pic = $_FILES['profile_pic']['name'];
    $target = "assets/uploads/" . basename($profile_pic);
    move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target);

    $sql = "INSERT INTO users (name, email, contact, password, profile_pic) 
            VALUES ('$name', '$email', '$contact', '$password', '$profile_pic')";

    if (mysqli_query($conn, $sql)) {
        $success = "Registration successful! <a href='login.php' style='color: #45f3ff;'>Login Here</a>";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - SkillSwap</title>
  <link rel="stylesheet" href="assets/css/animated-login.css">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>

<div class="box">
  <div class="login">
    <form action="register.php" method="POST" enctype="multipart/form-data" class="loginBx">
      <h2>
        <i class="fa-solid fa-user-plus"></i> Register <i class="fa-solid fa-heart"></i>
      </h2>

      <?php if (isset($success)) { echo "<div style='color: #45f3ff;'>$success</div>"; } ?>
      <?php if (isset($error)) { echo "<div style='color: #ff2770;'>$error</div>"; } ?>

      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="contact" placeholder="Contact Number" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="file" name="profile_pic" required style="color: #fff; border:none;">
      <input type="submit" name="register" value="Register">

      <div class="group single-link">
        <a href="login.php">Already have an account? Login</a>
      </div>

    </form>
  </div>
</div>

</body>
</html>
