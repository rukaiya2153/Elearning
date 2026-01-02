<?php
require 'includes/db.php';
require 'includes/auth.php';
include 'includes/header.php';

// ADD COURSE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']=='add_course') {
  $title = trim($_POST['title']);
  $category = trim($_POST['category']);
  $desc = trim($_POST['description']);
  $price = trim($_POST['price']);
  $duration = trim($_POST['duration']);

  // Image
  $imagePath = null;
  if(isset($_FILES['image']) && $_FILES['image']['error']==0){
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $filename = time().rand(100,999).".".$ext;
    $imagePath = 'uploads/courses/'.$filename;
    move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
  }

  $stmt = $pdo->prepare("INSERT INTO courses (title,category,description,price,duration,image)
    VALUES (?,?,?,?,?,?)");
  $stmt->execute([$title,$category,$desc,$price,$duration,$imagePath]);

  echo "<script>alert('Course Added Successfully');location.href='courses.php';</script>";
  exit;
}

// DELETE
if(isset($_GET['delete'])){
  $pdo->prepare("DELETE FROM courses WHERE id=?")->execute([(int)$_GET['delete']]);
  echo "<script>alert('Course Deleted');location.href='courses.php';</script>";
  exit;
}

$courses = $pdo->query("SELECT * FROM courses ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="stats-row mb-3">
  <div class="card-panel" style="grid-column:1 / -1">
    <h4>Manage Courses</h4>
    <div class="d-flex justify-content-end">
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
        <i class="bi bi-plus-lg"></i> Add Course
      </button>
    </div>
  </div>
</div>

<div class="card-panel">
  <table class="table">
    <thead>
      <tr>
        <th>ID</th><th>Image</th><th>Title</th><th>Category</th><th>Price</th><th>Duration</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
<?php if($courses): foreach($courses as $c): ?>
<tr>
<td><?= $c['id'] ?></td>
<td>
<?php if($c['image']): ?>
<img src="<?= $c['image'] ?>" width="70" height="50" style="object-fit:cover;">
<?php else: ?><span class="text-muted small">No Image</span><?php endif; ?>
</td>
<td><?= htmlspecialchars($c['title']) ?></td>
<td><?= htmlspecialchars($c['category']) ?></td>
<td><?= '₹'.$c['price'] ?></td>
<td><?= htmlspecialchars($c['duration']) ?></td>
<td>
<button class="btn btn-sm btn-outline-primary btn-edit"
data-id="<?= $c['id'] ?>"
data-title="<?= htmlspecialchars($c['title'],ENT_QUOTES) ?>"
data-category="<?= htmlspecialchars($c['category'],ENT_QUOTES) ?>"
data-description="<?= htmlspecialchars($c['description'],ENT_QUOTES) ?>"
data-price="<?= $c['price'] ?>"
data-duration="<?= htmlspecialchars($c['duration'],ENT_QUOTES) ?>"
data-bs-toggle="modal" data-bs-target="#editCourseModal">Edit</button>

<a href="?delete=<?= $c['id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
</td>
</tr>
<?php endforeach; else: ?>
<tr><td colspan="7" class="text-center">No courses found</td></tr>
<?php endif; ?>
    </tbody>
  </table>
</div>

<!-- ADD COURSE MODAL -->
<div class="modal fade" id="addCourseModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" enctype="multipart/form-data" novalidate>
      <input type="hidden" name="action" value="add_course">
      <div class="modal-header"><h5>Add Course</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <label class="form-label"><span class="required-star">*</span> Title</label>
        <input name="title" class="form-control" required minlength="3">
        <span class="text-danger small"></span>

        <label class="form-label mt-2"><span class="required-star">*</span> Category</label>
        <input name="category" class="form-control" required>
        <span class="text-danger small"></span>

        <label class="form-label mt-2"><span class="required-star">*</span> Description</label>
        <textarea name="description" class="form-control" minlength="10" required></textarea>
        <span class="text-danger small"></span>

        <div class="row">
          <div class="col-md-6">
            <label class="form-label mt-2"><span class="required-star">*</span> Price (₹)</label>
            <input name="price" type="number" class="form-control" required>
            <span class="text-danger small"></span>
          </div>
          <div class="col-md-6">
            <label class="form-label mt-2"><span class="required-star">*</span> Duration</label>
            <input name="duration" class="form-control" required>
            <span class="text-danger small"></span>
          </div>
        </div>

        <label class="form-label mt-2"><span class="required-star">*</span> Course Image</label>
        <input name="image" type="file" class="form-control" accept="image/png,image/jpeg" required>
        <span class="text-danger small"></span>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editCourseModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" action="course_edit.php" enctype="multipart/form-data" novalidate>
      <div class="modal-header"><h5>Edit Course</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="id" id="edit_id">

        <label class="form-label"><span class="required-star">*</span> Title</label>
        <input id="edit_title" name="title" class="form-control" required>
        <span class="text-danger small"></span>

        <label class="form-label mt-2"><span class="required-star">*</span> Category</label>
        <input id="edit_category" name="category" class="form-control" required>
        <span class="text-danger small"></span>

        <label class="form-label mt-2"><span class="required-star">*</span> Description</label>
        <textarea id="edit_description" name="description" class="form-control" minlength="10" required></textarea>
        <span class="text-danger small"></span>

        <label class="form-label mt-2"><span class="required-star">*</span> Price (₹)</label>
        <input id="edit_price" name="price" type="number" class="form-control" required>
        <span class="text-danger small"></span>

        <label class="form-label mt-2"><span class="required-star">*</span> Duration</label>
        <input id="edit_duration" name="duration" class="form-control" required>
        <span class="text-danger small"></span>

        <label class="form-label mt-2">Replace Image</label>
        <input name="image" type="file" class="form-control" accept="image/png,image/jpeg">
        <span class="text-danger small"></span>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>

<script>
document.querySelectorAll('.btn-edit').forEach(btn=>{
  btn.addEventListener('click',()=>{
    document.getElementById('edit_id').value = btn.dataset.id;
    document.getElementById('edit_title').value = btn.dataset.title;
    document.getElementById('edit_category').value = btn.dataset.category;
    document.getElementById('edit_description').value = btn.dataset.description;
    document.getElementById('edit_price').value = btn.dataset.price;
    document.getElementById('edit_duration').value = btn.dataset.duration;
  });
});
</script>

<?php include 'includes/footer.php'; ?>
