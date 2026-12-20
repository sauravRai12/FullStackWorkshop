<?php
require __DIR__ . '/connect.php';

$levels = ['Beginner', 'Intermediate', 'Advanced'];

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
if (!in_array($filter, $levels, true)) {
    $filter = '';
}
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 3; // small on purpose, so page 2 appears with few rows

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'm.SubjectName LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.SubjectLevel = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Subjects m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.SubjectID, m.SubjectName, m.Description, m.SubjectsImage, m.SubjectLevel'
     . $fromSql . $whereSql
     . ' ORDER BY m.SubjectID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ParikshyaAdda</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <nav>
      <a href="#" class="logo">Parikshya<span>Adda</span></a>
      <ul class="nav-links">
        <li><a href="#subjects">Subjects</a></li>
        <li><a href="#lessons">Lessons</a></li>
        <li><a href="add.php">Add Subject</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">
      <section class="hero">
        <div class="hero-text">
          <h1>ParikshyaAdda</h1>
          <p>Revise smarter before your exams. Find your subjects and
             revision lessons in one place, so you spend your time
             studying instead of searching.</p>
          <a href="#subjects" class="button">Browse subjects</a>
        </div>
      </section>

      <section class="gallery-section" id="subjects">
        <h2>Subjects</h2>

        <form method="get" action="index.php#subjects" class="search-form">
          <input type="search" name="q" placeholder="Search subjects"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All levels</option>
            <?php foreach ($levels as $option): ?>
              <option value="<?= htmlspecialchars($option) ?>"<?= $filter === $option ? ' selected' : '' ?>><?= htmlspecialchars($option) ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="button">Search</button>
          <a href="index.php#subjects">Reset</a>
        </form>

        <div class="gallery">
          <?php if (!$rows): ?>
            <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($rows as $row): ?>
          <article class="card">
            <?php if (!empty($row['SubjectsImage'])): ?>
              <img src="uploads/<?= rawurlencode($row['SubjectsImage']) ?>"
                   alt="<?= htmlspecialchars($row['SubjectName']) ?>">
            <?php endif; ?>
            <div class="card-body">
              <?php if (!empty($row['SubjectLevel'])): ?>
                <p class="card-meta"><span><?= htmlspecialchars($row['SubjectLevel']) ?></span></p>
              <?php endif; ?>
              <h3><?= htmlspecialchars($row['SubjectName']) ?></h3>
              <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>
              <div class="card-actions">
                <a href="edit.php?id=<?= (int) $row['SubjectID'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $row['SubjectID'] ?>">Delete</a>
              </div>
            </div>
          </article>
          <?php endforeach; ?>
        </div>

        <div class="pagination">
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php
              $linkParams = ['page' => $i];
              if ($search !== '') {
                  $linkParams['q'] = $search;
              }
              if ($filter !== '') {
                  $linkParams['filter'] = $filter;
              }
              $url = 'index.php?' . http_build_query($linkParams) . '#subjects';
            ?>
            <a href="<?= htmlspecialchars($url) ?>"<?= $i === $page ? ' class="current"' : '' ?>><?= $i ?></a>
          <?php endfor; ?>
        </div>
      </section>

      <section id="lessons">
        <h2>Video and Audio Lessons</h2>
        <article>
          <h3>Video Lesson: HTML Revision</h3>
          <figure>
            <video controls>
              <source src="video/revision_lesson.mp4" type="video/mp4">
            </video>
            <figcaption>A short lesson on HTML.</figcaption>
          </figure>
          <p>This lesson recaps the basics of HTML and helps you revise for your exam.</p>
        </article>

        <article>
          <h3>Audio Recap: Revision Summary</h3>
          <audio controls>
            <source src="audio/revision_recap.mp3" type="audio/mpeg">
          </audio>
          <p>A four-minute spoken summary of the HTML quick crash course.</p>
        </article>
      </section>
    </div>
    <aside>
      <h2>Useful Links</h2>
      <ul>
        <li><a href="#subjects">All subjects</a></li>
        <li><a href="#lessons">Video and audio lessons</a></li>
      </ul>
    </aside>
  </main>

  <footer id="contact">
    <p>ParikshyaAdda, Naxal, Kathmandu</p>
    <p class="footer-mail"><a href="mailto:hello@parikshyaadda.example">hello@parikshyaadda.example</a></p>
    <small>Built for 5CS045 Full Stack Web Development, Week 4.</small>
  </footer>
</body>
</html>