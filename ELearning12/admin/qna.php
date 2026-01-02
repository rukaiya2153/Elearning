<?php
require 'includes/db.php';
require 'includes/auth.php';
include 'includes/header.php';

/* =========================
   HANDLE ANSWER SUBMIT
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['qid'], $_POST['answer_text'])) {
    $qid = (int)$_POST['qid'];
    $answer = trim($_POST['answer_text']);

    if ($answer !== '') {
        $stmt = $pdo->prepare(
            "UPDATE qna SET answer = ?, answered_at = NOW() WHERE id = ?"
        );
        $stmt->execute([$answer, $qid]);

        echo "<div class='alert alert-success mb-3'>Answer submitted successfully.</div>";
    } else {
        echo "<div class='alert alert-danger mb-3'>Answer cannot be empty.</div>";
    }
}

/* =========================
   FETCH QUESTIONS
========================= */
$rows = $pdo->query("SELECT * FROM qna ORDER BY id DESC")
            ->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card-panel mb-3">
  <h4>Q & A</h4>
  <p class="text-muted">View student questions and reply directly.</p>
</div>

<div class="card-panel">
  <table class="table table-bordered align-middle">
    <thead>
      <tr>
        <th>ID</th>
        <th>Course ID</th>
        <th>Question</th>
        <th>Answer</th>
        <th>Reply</th>
      </tr>
    </thead>
    <tbody>

<?php if ($rows): foreach ($rows as $r): ?>
<tr>
  <td><?= $r['id'] ?></td>
  <td><?= htmlspecialchars($r['course_id']) ?></td>
  <td><?= htmlspecialchars($r['question']) ?></td>

  <td>
    <?php if (!empty($r['answer'])): ?>
      <?= nl2br(htmlspecialchars($r['answer'])) ?>
    <?php else: ?>
      <span class="text-muted">Not answered</span>
    <?php endif; ?>
  </td>

  <td>
    <form method="POST" class="d-flex gap-2">
      <input type="hidden" name="qid" value="<?= $r['id'] ?>">
      <input type="text"
             name="answer_text"
             class="form-control form-control-sm"
             placeholder="Type answer..."
             required>
      <button type="submit" class="btn btn-sm btn-primary">Send</button>
    </form>
  </td>
</tr>
<?php endforeach; else: ?>
<tr>
  <td colspan="5" class="text-center text-muted">No questions found.</td>
</tr>
<?php endif; ?>

    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
