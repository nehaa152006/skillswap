<?php
include 'includes/session.php';
include 'includes/db.php';

$user_id = $_SESSION['user_id'];

// Fetch matched users
$matches_sql = "SELECT * FROM users 
                WHERE skill_teach = (SELECT skill_learn FROM users WHERE id=$user_id)
                AND skill_learn = (SELECT skill_teach FROM users WHERE id=$user_id)
                AND id != $user_id";

$matches_result = mysqli_query($conn, $matches_sql);

// Selected user for chat
$selected_user_id = isset($_GET['user']) ? $_GET['user'] : null;

// Send message
if (isset($_POST['send'])) {
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $receiver_id = $_POST['receiver_id'];

    $sql = "INSERT INTO messages (sender_id, receiver_id, message) VALUES ($user_id, $receiver_id, '$message')";
    mysqli_query($conn, $sql);

    // Redirect to avoid form resubmission
    header("Location: chat.php?user=$receiver_id");
    exit();
}
?>

<link rel="stylesheet" href="assets/css/skillchat.css">

<div class="wrapper">
  <div class="card">

    <!-- Matched Users List -->
    <div class="user-list">
      <h5>Matched Users</h5>
      <ul class="list-group">
        <?php
        if (mysqli_num_rows($matches_result) > 0) {
          while ($u = mysqli_fetch_assoc($matches_result)) { ?>
            <li class="list-group-item <?php if ($selected_user_id == $u['id']) echo 'active'; ?>">
              <a href="chat.php?user=<?php echo $u['id']; ?>" style="text-decoration:none; color:inherit;"><?php echo $u['name']; ?></a>
            </li>
        <?php } } else {
          echo "<li class='list-group-item'>No matched users.</li>";
        } ?>
      </ul>
    </div>

    <!-- Chat Messages -->
    <div class="chat-box">
      <div class="chat-messages">
        <?php if ($selected_user_id) {
          $messages_result = mysqli_query($conn, "SELECT * FROM messages 
            WHERE (sender_id=$user_id AND receiver_id=$selected_user_id) 
               OR (sender_id=$selected_user_id AND receiver_id=$user_id)
            ORDER BY created_at ASC");

          if (mysqli_num_rows($messages_result) > 0) {
            while ($msg = mysqli_fetch_assoc($messages_result)) {
              $from = ($msg['sender_id'] == $user_id) ? "from-you" : "from-them";
              echo "<p class='$from'>" . htmlspecialchars($msg['message']) . "</p>";
            }
          } else {
            echo "<p style='color: #ccc;'>No messages yet.</p>";
          }
        } else {
          echo "<p style='color: #ccc;'>Select a user to chat.</p>";
        } ?>
      </div>

      <!-- Input -->
      <?php if ($selected_user_id) { ?>
        <form method="POST" class="chat-input">
          <input type="hidden" name="receiver_id" value="<?php echo $selected_user_id; ?>">
          <input type="text" name="message" placeholder="Type your message..." required>
          <button type="submit" name="send">Send</button>
        </form>
      <?php } ?>
    </div>

  </div>
</div>
