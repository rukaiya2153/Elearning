<?php
require 'includes/db.php';
require 'includes/auth.php';

// Check if ID exists
if (!isset($_GET['id'])) {
  header("Location: users.php");
  exit;
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// If no user found
if (!$user) {
  echo "<div class='alert alert-danger m-4'>User not found!</div>";
  exit;
}

include 'includes/header.php';
?>

<div class="card-panel">
  <h4>User Details</h4>
  <hr>

  <div class="row">
    <div class="col-md-3 text-center">
      <?php if (!empty($user['profile_photo']) && file_exists(__DIR__ . '/' . $user['profile_photo'])): ?>
        <img src="<?= htmlspecialchars($user['profile_photo']) ?>" style="width:140px; height:140px; border-radius:50%; object-fit:cover;">
      <?php else: ?>
        <div style="width:140px;height:140px;border-radius:50%;background:#ddd;display:flex;align-items:center;justify-content:center;font-size:60px;">
          <i class="bi bi-person"></i>
        </div>
      <?php endif; ?>
    </div>

    <div class="col-md-9">
      <table class="table">
        <tr><th>Name:</th><td><?= htmlspecialchars($user['name']) ?></td></tr>
        <tr><th>Email:</th><td><?= htmlspecialchars($user['email']) ?></td></tr>
        <tr><th>Joined:</th><td><?= $user['created_at'] ?></td></tr>
      </table>
    </div>
  </div>

  <div class="d-flex justify-content-end mt-4">
    <a href="users.php" class="btn btn-secondary me-2">
      <i class="bi bi-arrow-left"></i> Back
    </a>

    <a href="users.php?delete=<?= $user['id'] ?>" 
       onclick="return confirm('Are you sure you want to delete this user?');"
       class="btn btn-danger">
      <i class="bi bi-trash"></i> Delete User
    </a>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
