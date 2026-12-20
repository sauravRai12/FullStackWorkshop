<?php
require __DIR__ . '/connect.php';

$levels = ['Beginner', 'Intermediate', 'Advanced'];
$errors = [];
$name = '';
$description = '';
$level = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = trim($_POST['level'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Subject name is required (maximum 100 characters).';
    }
    if ($description === '' || mb_strlen($description) > 255) {
        $errors[] = 'Description is required (maximum 255 characters).';
    }

    if (!in_array($level, $levels, true)) {
        $errors[] = 'Choose a level from the list.';
    }

    // ---- Secure image upload (optional image) ----
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // ---- Save to the database ----
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Subjects (SubjectName, Description, SubjectLevel, SubjectsImage)
                 VALUES (:name, :description, :level, :image)'
            );
            $stmt->execute([
                'name' => $name,
                'description' => $description,
                'level' => $level,
                'image' => $imageFile, // NULL when no file was chosen
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The subject could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Subject | ParikshyaAdda</title>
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
        <h2>Add Subject</h2>

        <?php if ($errors): ?>
          <ul class="errors">
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="form">
          <label for="name">Subject name</label>
          <input type="text" id="name" name="name"
                 value="<?= htmlspecialchars($name) ?>">

          <label for="description">Description</label>
          <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>

          <label for="level">Level</label>
          <select id="level" name="level">
            <option value="">Choose a level</option>
            <?php foreach ($levels as $option): ?>
              <option value="<?= htmlspecialchars($option) ?>"<?= $level === $option ? ' selected' : '' ?>><?= htmlspecialchars($option) ?></option>
            <?php endforeach; ?>
          </select>

          <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
          <input type="file" id="file" name="file"
                 accept="image/jpeg,image/png,image/webp">

          <button type="submit" class="button">Add</button>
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