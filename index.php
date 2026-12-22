<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'm.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.Level = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.Title, m.Description, m.Image, m.AltText, m.Level, m.LengthWeeks, m.MainImage'
    . $fromSql . $whereSql
    . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<?php require __DIR__ . '/header.php'; ?>

  <section class="banner">
    <h2>Simple Study Materials in One Place</h2>
    <p>Organized notes, practice guides, and media lessons for everyday revision.</p>
    <a href="#lessons" class="btn">Start Learning</a>
  </section>


  <section class="layout">

    <main class="main">


      <section id="lessons">
        <h2>Study Topics</h2>

        <form method="get" action="index.php">
          <input type="search" name="q" placeholder="Search by title" value="<?= htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All levels</option>
            <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $level): ?>
              <option value="<?= $level ?>" <?= $filter === $level ? 'selected' : '' ?>><?= $level ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <section class="cards-grid">
          <?php if (!$rows): ?>
            <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($rows as $row): ?>
            <article class="card">
              <?php if (!empty($row['MainImage'])): ?>
                <img src="uploads/<?= rawurlencode($row['MainImage']) ?>" alt="<?= htmlspecialchars($row['Title']) ?>">
              <?php elseif (!empty($row['Image'])): ?>
                <img src="<?= htmlspecialchars($row['Image']) ?>" alt="<?= htmlspecialchars($row['AltText']) ?>">
              <?php endif; ?>
              <h3><?= htmlspecialchars($row['Title']) ?></h3>
              <p><?= htmlspecialchars($row['Description']) ?></p>
              <p><?= htmlspecialchars($row['Level']) ?>, <?= (int) $row['LengthWeeks'] ?> weeks</p>
              <p class="actions">
                <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
              </p>
            </article>
          <?php endforeach; ?>
        </section>

        <p class="pages">
          <?php
          for ($i = 1; $i <= $totalPages; $i++) {
              $linkParams = ['page' => $i];
              if ($search !== '') {
                  $linkParams['q'] = $search;
              }
              if ($filter !== '') {
                  $linkParams['filter'] = $filter;
              }
              $url = 'index.php?' . http_build_query($linkParams);
              echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
          }
          ?>
        </p>
      </section>


      <section id="media">
        <h2>Audio & Video</h2>
        <section class="media-flex">
          <article class="card">
            <h3>Audio Guide</h3>
            <audio controls>
              <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
              Audio not supported.
            </audio>
          </article>

          <article class="card">
            <h3>Video Guide</h3>
            <video controls>
              <source src="video1.mp4" type="video/mp4">
              Video not supported.
            </video>
          </article>
        </section>

        <figure class="card">
          <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=80" alt="Desk with laptop and study notes">
          <figcaption>A quiet workspace makes focusing easier.</figcaption>
        </figure>
      </section>


      <section id="resources">
        <h2>Helpful Links</h2>
        <ul>
          <li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a></li>
          <li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a></li>
          <li><a href="https://github.com/" target="_blank">GitHub</a></li>
        </ul>
      </section>

    </main>

    <aside class="sidebar">
      <h3>Quick Notices</h3>
      <ul>
        <li>Week 1 Workshop due</li>
        <li>Push to week1 branch</li>
        <li>Upload via SCP</li>
      </ul>

      <h3>Study Steps</h3>
      <ol>
        <li>Read the topic summary</li>
        <li>Watch or listen to media</li>
        <li>Practice in your editor</li>
      </ol>
    </aside>
  </section>


  <footer id="footer" class="footer">
    <section class="footer-grid">
      <p><strong>Jagrit School</strong></p>
      <p>Student Resource Portal</p>
      <p><a href="#lessons">Top of Page</a></p>
    </section>
    <p class="small">&copy; 2026 Campus Notes Hub</p>
  </footer>

</body>
</html>