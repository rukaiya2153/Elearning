<?php
require 'includes/db.php';
require 'includes/auth.php';
include 'includes/header.php';

/* =========================
   DASHBOARD STATISTICS
========================= */

// Total Students
$totalUsers = $pdo->query("
    SELECT COUNT(*) 
    FROM users
")->fetchColumn();

// Total Courses
$totalCourses = $pdo->query("
    SELECT COUNT(*) 
    FROM courses
")->fetchColumn();

// Total Payments
$totalPayments = $pdo->query("
    SELECT IFNULL(SUM(amount),0) 
    FROM payments
")->fetchColumn();

// ✅ ACTIVE OFFERS (FIXED)
$activeOffers = $pdo->query("
    SELECT COUNT(*) 
    FROM offers
    WHERE 
      (start_date IS NULL OR start_date <= CURDATE())
      AND
      (end_date IS NULL OR end_date >= CURDATE())
")->fetchColumn();

// Latest Courses
$latestCourses = $pdo->query("
    SELECT title, duration, price, created_at
    FROM courses
    ORDER BY id DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- ================= DASHBOARD STATS ================= -->
<div class="stats-row mb-4">

  <div class="stat-card stat-blue">
    <h6>Total Students</h6>
    <div class="value"><?= $totalUsers ?></div>
    <div class="small muted">Active Registered Users</div>
  </div>

  <div class="stat-card stat-pink">
    <h6>Total Courses</h6>
    <div class="value"><?= $totalCourses ?></div>
    <div class="small muted">Courses Available</div>
  </div>

  <div class="stat-card stat-teal">
    <h6>Total Payments</h6>
    <div class="value">₹<?= number_format($totalPayments, 2) ?></div>
    <div class="small muted">Total Revenue</div>
  </div>

  <div class="stat-card stat-yellow">
    <h6>Active Discounts</h6>
    <div class="value"><?= $activeOffers ?></div>
    <div class="small muted">Currently Running</div>
  </div>

</div>

<!-- ================= LATEST COURSES ================= -->
<div class="card-panel">
  <h4>Latest Courses</h4>

  <table class="table table-bordered align-middle">
    <thead>
      <tr>
        <th>Course</th>
        <th>Duration</th>
        <th>Price</th>
        <th>Created</th>
      </tr>
    </thead>
    <tbody>

    <?php if ($latestCourses): foreach ($latestCourses as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['title']) ?></td>
        <td><?= htmlspecialchars($c['duration']) ?></td>
        <td>₹<?= number_format($c['price'], 2) ?></td>
        <td><?= $c['created_at'] ?></td>
      </tr>
    <?php endforeach; else: ?>
      <tr>
        <td colspan="4" class="text-center text-muted">
          No courses available.
        </td>
      </tr>
    <?php endif; ?>

    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
