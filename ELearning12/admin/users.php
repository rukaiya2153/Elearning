<?php
require 'includes/db.php';
require 'includes/auth.php';
include 'includes/header.php';

// ------------------- DELETE USER -------------------
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
    echo "<div class='mb-3 alert alert-success'>User deleted successfully.</div>";
}

// Fetch users from DB
// $users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
 $users = $pdo->query("SELECT * FROM users_login ")->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="stats-row mb-4">
  <div class="card-panel" style="grid-column:1 / -1">
    <h4>Users</h4>
    <p class="text-muted">Manage registered users</p>
  </div>
</div>

<div class="card-panel">
  <table class="table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Photo</th>
        <th>Name</th>
        <th>Email</th>
        <th>Joined</th>
        <th>Action</th>
      </tr>
    </thead>

    <tbody>
      <?php if($users): ?>
        <?php foreach($users as $u): ?>
          <tr>
            <td><?= $u['id'] ?></td>

            <!-- Profile Image -->
            <td style="width:70px;">
              <?php if(!empty($u['profile_photo']) && file_exists(__DIR__ . '/' . $u['profile_photo'])): ?>
                <img src="<?= htmlspecialchars($u['profile_photo']) ?>" style="width:55px; height:55px; border-radius:50%; object-fit:cover;">
              <?php else: ?>
                <span class="badge bg-secondary">No Photo</span>
              <?php endif; ?>
            </td>

            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= $u['id'] ?></td>

            <td>
              <!-- View Profile -->
              <a href="user_view.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-eye-fill"></i>
              </a>

              <!-- Delete -->
              <a href="?delete=<?= $u['id'] ?>" onclick="return confirm('Delete this user?');" class="btn btn-sm btn-danger">
                <i class="bi bi-trash-fill"></i>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>

      <?php else: ?>
        <tr><td colspan="6" class="text-center">No users registered yet.</td></tr>
      <?php endif; ?>
    </tbody>

  </table>
</div>

<?php include 'includes/footer.php'; ?>
