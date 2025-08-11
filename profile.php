<?php
include 'includes/session.php';
include 'includes/db.php';

$user_id = $_SESSION['user_id'];

// Fetch current user profile first
$query = "SELECT * FROM users WHERE id=$user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Now process form submission
if (isset($_POST['update'])) {
    $bio = $_POST['bio'];
    $skill_teach = $_POST['skill_teach'];
    $skill_learn = $_POST['skill_learn'];
    $contact = $_POST['contact'];

    // Image upload handling
    if (!empty($_FILES['profile_pic']['name'])) {
        $target_dir = "assets/uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_name = time() . '_' . basename($_FILES["profile_pic"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            $profile_pic = $target_file;
        } else {
            echo "<div class='alert'>Error uploading file!</div>";
            $profile_pic = $user['profile_pic'];
        }
    } else {
        $profile_pic = $user['profile_pic'];
    }

    $sql = "UPDATE users SET bio='$bio', skill_teach='$skill_teach', skill_learn='$skill_learn', contact='$contact', profile_pic='$profile_pic' WHERE id=$user_id";

    if (mysqli_query($conn, $sql)) {
        echo "<div class='success'>Profile updated successfully!</div>";

        // Refresh user data after update
        $result = mysqli_query($conn, $query);
        $user = mysqli_fetch_assoc($result);
    } else {
        echo "<div class='alert'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/profile-style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<div class="container">

<h2>Your Profile</h2>

<form method="POST" enctype="multipart/form-data">
  <textarea name="bio" placeholder="Your Bio"><?php echo $user['bio']; ?></textarea><br>
  <input type="text" name="skill_teach" value="<?php echo $user['skill_teach']; ?>" placeholder="Skill You Can Teach" required><br>
  <input type="text" name="skill_learn" value="<?php echo $user['skill_learn']; ?>" placeholder="Skill You Want to Learn" required><br>
  <input type="text" name="contact" value="<?php echo $user['contact']; ?>" placeholder="Contact Number"><br>

  <?php if (!empty($user['profile_pic'])) { ?>
    <img src="<?php echo $user['profile_pic']; ?>" width="100" style="border-radius:50px;"><br>
  <?php } ?>

  <label>Upload Profile Picture:</label>
  <input type="file" name="profile_pic"><br>

  <button type="submit" name="update">Update Profile</button>
</form>

<p><a href="dashboard.php">Back to Dashboard</a></p>

</div>
