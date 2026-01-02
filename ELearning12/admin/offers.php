<?php
require 'includes/db.php';
require 'includes/auth.php';
include 'includes/header.php';

/* =========================
   FETCH COURSES
========================= */
$courses = $pdo->query(
    "SELECT id, title, price FROM courses ORDER BY title ASC"
)->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   ADD OFFER
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_offer'])) {

    $course_id = (int)$_POST['course_id'];
    $type      = $_POST['type'];
    $value     = (float)$_POST['value'];
    $start     = $_POST['start_date'] ?: null;
    $end       = $_POST['end_date'] ?: null;

    // fetch course price
    $stmt = $pdo->prepare("SELECT price FROM courses WHERE id = ?");
    $stmt->execute([$course_id]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$course) {
        echo "<div class='alert alert-danger'>Invalid course selected.</div>";
    } else {

        $price = (float)$course['price'];

        if ($type === 'percent' && ($value < 1 || $value > 100)) {
            echo "<div class='alert alert-danger'>Percentage must be between 1 and 100.</div>";
        }
        elseif ($type === 'fixed' && $value > $price) {
            echo "<div class='alert alert-danger'>Discount cannot exceed ₹{$price}.</div>";
        }
        else {

            $stmt = $pdo->prepare("
                INSERT INTO offers (course_id, type, value, start_date, end_date)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$course_id, $type, $value, $start, $end]);

            echo "<div class='alert alert-success'>Offer added successfully.</div>";
        }
    }
}

/* =========================
   DELETE OFFER
========================= */
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM offers WHERE id = ?")
        ->execute([(int)$_GET['delete']]);
    echo "<div class='alert alert-success'>Offer deleted.</div>";
}

/* =========================
   FETCH OFFERS
========================= */
$offers = $pdo->query("
    SELECT o.*, c.title 
    FROM offers o
    JOIN courses c ON c.id = o.course_id
    ORDER BY o.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
}
input[type=number] { -moz-appearance: textfield; }
.required-star { color:#dc3545;font-weight:700; }
</style>

<!-- ================= OFFERS HEADER ================= -->
<div class="stats-row mb-4">
  <div class="card-panel" style="grid-column:1 / -1">
    <h4>Offers</h4>
    <div class="d-flex justify-content-end">
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOfferModal">
        + Add Offer
      </button>
    </div>
  </div>
</div>

<!-- ================= OFFERS TABLE ================= -->
<div class="card-panel">
<table class="table table-bordered align-middle">
<thead>
<tr>
<th>ID</th>
<th>Course</th>
<th>Type</th>
<th>Value</th>
<th>Start</th>
<th>End</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php if ($offers): foreach ($offers as $o): ?>
<tr>
<td><?= $o['id'] ?></td>
<td><?= htmlspecialchars($o['title']) ?></td>
<td><?= ucfirst($o['type']) ?></td>
<td><?= $o['type']==='percent' ? $o['value'].'%' : '₹'.$o['value'] ?></td>
<td><?= $o['start_date'] ?: '-' ?></td>
<td><?= $o['end_date'] ?: '-' ?></td>
<td>
<a href="?delete=<?= $o['id'] ?>"
   class="btn btn-sm btn-danger"
   onclick="return confirm('Delete this offer?')">
   Delete
</a>
</td>
</tr>
<?php endforeach; else: ?>
<tr>
<td colspan="7" class="text-center">No offers found</td>
</tr>
<?php endif; ?>

</tbody>
</table>
</div>

<!-- ================= ADD OFFER MODAL ================= -->
<div class="modal fade" id="addOfferModal" tabindex="-1">
<div class="modal-dialog">
<form class="modal-content" method="POST">

<div class="modal-header">
<h5>Add Offer</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<label class="form-label">
<span class="required-star">*</span> Course
</label>
<select name="course_id" class="form-select" required>
<option value="">Select Course</option>
<?php foreach($courses as $c): ?>
<option value="<?= $c['id'] ?>" data-price="<?= $c['price'] ?>">
<?= htmlspecialchars($c['title']) ?> (₹<?= $c['price'] ?>)
</option>
<?php endforeach; ?>
</select>

<label class="form-label mt-2">
<span class="required-star">*</span> Type
</label>
<select name="type" class="form-select" required>
<option value="">Select Type</option>
<option value="percent">Percent</option>
<option value="fixed">Fixed</option>
</select>

<label class="form-label mt-2">
<span class="required-star">*</span> Value
</label>
<input name="value" type="number" class="form-control" required>

<div class="row mt-2">
<div class="col-md-6">
<label>Start Date</label>
<input name="start_date" type="date" class="form-control">
</div>
<div class="col-md-6">
<label>End Date</label>
<input name="end_date" type="date" class="form-control">
</div>
</div>

</div>

<div class="modal-footer">
<button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
<button name="add_offer" class="btn btn-primary">Save</button>
</div>

</form>
</div>
</div>

<?php include 'includes/footer.php'; ?>
