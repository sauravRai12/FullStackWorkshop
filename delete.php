<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT SubjectID, SubjectName, SubjectsImage
     FROM Subjects WHERE SubjectID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Subjects WHERE SubjectID = :id');
        $del->execute(['id' => $id]);

        // The row is gone: remove its image file too
        if (!empty($record['SubjectsImage'])) {
            $path = __DIR__ . '/uploads/'
                . basename($record['SubjectsImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This subject could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Subject | ParikshyaAdda</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <nav>
      <a href="index.php" class="logo">Parikshya<span>Adda</span></a>
      <ul class="nav-links">
        <li><a href="index.php#subjects">Subjects</a></li>
        <li><a href="index.php#lessons">Lessons</a></li>
        <li><a href="add.php">Add Subject</a></li>
        <li><a href="index.php#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">
      <section>
        <h2>Delete Subject</h2>

        <?php if ($error): ?>
          <p class="errors"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete
           <strong><?= htmlspecialchars($record['SubjectName']) ?></strong>?</p>

        <form method="post" class="form">
          <button type="submit" class="button">Yes, delete</button>
          <a href="index.php">Cancel</a>
        </form>
      </section>
    </div>
  </main>

  <footer id="contact">
    <p>ParikshyaAdda, Naxal, Kathmandu</p>
    <p class="footer-mail"><a href="mailto:hello@parikshyaadda.example">hello@parikshyaadda.example</a></p>
    <small>Built for 5CS045 Full Stack Web Development, Week 4.</small>
  </footer>
</body>
</html>