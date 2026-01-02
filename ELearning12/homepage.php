<?php
session_start();

/* ================= GUEST SESSION ================= */
if (!isset($_SESSION['guest_id'])) {
    $_SESSION['guest_id'] = uniqid('guest_', true);
}

/* ================= DATABASE ================= */
include("config.php");

/* ================= SEARCH & SORT ================= */
$search = trim($_GET['search'] ?? '');
$sort   = $_GET['sort'] ?? '';

/* ================= BUILD COURSE QUERY ================= */
$sql = "SELECT * FROM courses WHERE 1";

if ($search !== '') {
    $sql .= " AND title LIKE ?";
}

switch ($sort) {
    case 'price_asc':  $sql .= " ORDER BY price ASC"; break;
    case 'price_desc': $sql .= " ORDER BY price DESC"; break;
    case 'az':         $sql .= " ORDER BY title ASC"; break;
    case 'za':         $sql .= " ORDER BY title DESC"; break;
    default:           $sql .= " ORDER BY id DESC";
}

/* ================= FETCH COURSES ================= */
$courses = [];

if ($search !== '') {
    $stmt = $conn->prepare($sql);
    $like = "%$search%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}

while ($row = $result->fetch_assoc()) {
    $courses[] = $row;
}

/* ================= FETCH ACTIVE OFFERS ================= */
$today = date('Y-m-d');

$offerSql = "
SELECT * FROM offers
WHERE (start_date IS NULL OR start_date <= ?)
  AND (end_date IS NULL OR end_date >= ?)
";

$offerStmt = $conn->prepare($offerSql);
$offerStmt->bind_param("ss", $today, $today);
$offerStmt->execute();
$offerResult = $offerStmt->get_result();

/* ================= MAP OFFERS BY COURSE_ID ================= */
$offersByCourse = [];
while ($offer = $offerResult->fetch_assoc()) {
    $offersByCourse[$offer['course_id']] = $offer;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>E-Learn Platform</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="main.css">
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm fixed-top">
<div class="container">
<a class="navbar-brand fw-bold" href="homepage.php">E-Learn</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarNav">
<ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link active" href="homepage.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="#courses">Courses</a></li>
<li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
<li class="nav-item"><a class="nav-link" href="guest_index.php">Logout</a></li>
</ul>
</div>
</div>
</nav>

<div style="height:80px"></div>

<!-- ================= CAROUSEL ================= -->
<section class="banner">
<div id="bannerCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
<div class="carousel-inner">
<div class="carousel-item active">
<img src="images/images/carousel-1.jpg" class="d-block w-100">
</div>
<div class="carousel-item">
<img src="images/images/carousel-2.jpg" class="d-block w-100">
</div>
<div class="carousel-item">
<img src="images/images/carousel-3.jpg" class="d-block w-100">
</div>
</div>

<button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>

<button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>
</div>
</section>


<!-- ================= SEARCH ================= -->
<div class="container my-4">
<form method="GET" class="row g-2">
<div class="col-md-7">
<input type="text" name="search" class="form-control"
placeholder="Search courses..." value="<?= htmlspecialchars($search) ?>">
</div>

<div class="col-md-3">
<select name="sort" class="form-select">
<option value="">Sort By</option>
<option value="az" <?= $sort==='az'?'selected':'' ?>>A → Z</option>
<option value="za" <?= $sort==='za'?'selected':'' ?>>Z → A</option>
<option value="price_asc" <?= $sort==='price_asc'?'selected':'' ?>>Price Low → High</option>
<option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price High → Low</option>
</select>
</div>

<div class="col-md-2">
<button class="btn btn-success w-100">Search</button>
</div>
</form>
</div>

<!-- ================= COURSES ================= -->
<section class="container my-5" id="courses">
<h2 class="text-center mb-4">
<?= $search ? "Search Results" : "Featured Courses" ?>
</h2>

<div class="row">
<?php if ($courses): foreach ($courses as $course):

$price = (float)$course['price'];
$finalPrice = $price;
$offerText = null;

$courseId = $course['id'];

/* ===== APPLY OFFER IF EXISTS ===== */
if (isset($offersByCourse[$courseId])) {
    $offer = $offersByCourse[$courseId];

    if ($offer['type'] === 'percent') {
        $finalPrice -= ($price * $offer['value']) / 100;
        $offerText = $offer['value'] . '% OFF';
    }

    if ($offer['type'] === 'fixed') {
        $finalPrice -= $offer['value'];
        $offerText = '₹' . $offer['value'] . ' OFF';
    }

    $finalPrice = max(0, $finalPrice); // safety
}
?>

<div class="col-md-4 mb-4">
<div class="card h-100 shadow-sm position-relative">

<?php if ($offerText): ?>
<span class="badge bg-danger position-absolute top-0 end-0 m-2">
<?= $offerText ?>
</span>
<?php endif; ?>

<?php if (!empty($course['image'])): ?>
<img src="admin/<?= htmlspecialchars($course['image']) ?>" class="card-img-top">
<?php endif; ?>

<div class="card-body">
<h5><?= htmlspecialchars($course['title']) ?></h5>
<p><?= htmlspecialchars($course['description']) ?></p>

<?php if ($finalPrice < $price): ?>
<p class="text-muted text-decoration-line-through">₹<?= number_format($price,2) ?></p>
<?php endif; ?>

<p class="fw-bold text-success">₹<?= number_format($finalPrice,2) ?></p>

<form method="GET" action="course.php">
<input type="hidden" name="course_id" value="<?= $courseId ?>">
<input type="hidden" name="amount" value="<?= $finalPrice ?>">
<button class="btn btn-primary w-100">Buy Now</button>
</form>

</div>
</div>
</div>

<?php endforeach; else: ?>
<div class="alert alert-warning text-center">No courses found</div>
<?php endif; ?>
</div>
</section>

<footer class="bg-dark text-light text-center py-3">
&copy; 2025 E-Learn
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
