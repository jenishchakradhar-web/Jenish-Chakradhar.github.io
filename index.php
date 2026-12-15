<?php
// Week 4: course cards now come from the database (search, filter, pagination).
require __DIR__ . '/connect.php';
require __DIR__ . '/function.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'm.CourseTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.CourseCategory = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM courses m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.CourseTitle, m.CourseDescription, m.CourseCategory, m.CourseImage'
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

$pageTitle = 'Dada Learns';
require __DIR__ . '/header.php';
?>

  <main>
    <section id="home">
      <h2>Welcome to Messi's platform</h2>
      <p>Messi's platform is a platform that teaches everyone everything.</p>

      <figure>
        <img src="download.jpg" alt="Students learning together" width="500">
        <div>Figure 1: Learning is easier when you practice every day.</div>
      </figure>
    </section>

    <section id="courses">
      <h2>Popular Courses</h2>

      <form method="get" action="index.php#courses" class="search-form">
        <input type="search" name="q" placeholder="Search courses"
               value="<?= htmlspecialchars($search) ?>">

        <select name="filter">
          <option value="">All categories</option>
          <?php foreach (courseCategories() as $option): ?>
            <option value="<?= htmlspecialchars($option) ?>"
              <?= $filter === $option ? 'selected' : '' ?>>
              <?= htmlspecialchars($option) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <button type="submit">Search</button>
        <a href="index.php#courses">Reset</a>
      </form>

      <div class="course-grid">
        <?php if (!$rows): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <?php foreach ($rows as $row): ?>
          <article class="card">
            <?php if (!empty($row['CourseImage'])): ?>
              <img src="uploads/<?= rawurlencode($row['CourseImage']) ?>"
                   alt="<?= htmlspecialchars($row['CourseTitle']) ?>">
            <?php endif; ?>
            <h3><?= htmlspecialchars($row['CourseTitle']) ?></h3>
            <p><?= htmlspecialchars($row['CourseDescription'] ?? '') ?></p>
            <?php if (!empty($row['CourseCategory'])): ?>
              <span class="tag"><?= htmlspecialchars($row['CourseCategory']) ?></span>
            <?php endif; ?>
            <div class="card-actions">
              <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
              <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?php if ($totalPages > 1): ?>
        <div class="pagination">
          <?php
          for ($i = 1; $i <= $totalPages; $i++) {
              $linkParams = ['page' => $i];
              if ($search !== '') {
                  $linkParams['q'] = $search;
              }
              if ($filter !== '') {
                  $linkParams['filter'] = $filter;
              }
              $url = 'index.php?' . http_build_query($linkParams) . '#courses';
              $class = $i === $page ? ' class="current"' : '';
              echo '<a href="' . htmlspecialchars($url) . '"' . $class . '>' . $i . '</a> ';
          }
          ?>
        </div>
      <?php endif; ?>
    </section>

    <video width="500" height="300" controls>
      <source src="tree.mp4" type="video/mp4">
    </video>

    <section id="tutorials">
      <audio controls>
        <source src="Redbone-_Come_And_Get_Your_Love_1974.mp3" type="audio/mpeg">
      </audio>
      <h2>Latest Tutorials</h2>

      <article>
        <h3>How to Create a Simple Web Page</h3>
        <p>Posted on 20 November 2026</p>
        <p>Follow these steps to write your first HTML file and open it in a browser.</p>
      </article>

      <article>
        <h3>Study Tips for Beginners</h3>
        <p>Posted on 15 November 2026</p>
        <p>Short, regular study sessions work better than long, rare ones.</p>
      </article>
    </section>

  </main>

  <aside>
    <h2>Quick Info</h2>

    <h3>Study Tips</h3>
    <ul>
      <li>Study for 25 minutes, then rest for 5.</li>
      <li>Practice what you learn.</li>
      <li>Review your notes weekly.</li>
    </ul>

    <h3>Useful Links</h3>
    <ul>
      <li><a href="#">Course Schedule</a></li>
      <li><a href="#">Student Forum</a></li>
      <li><a href="#">Help Center</a></li>
    </ul>
  </aside>

  <hr>

  <section id="resources">
    <h2>Resources</h2>
    <p>Download for free to support your learning.</p>
  </section>

  <section id="contact">
    <h2>Contact Us</h2>
    <p>Email: <a href="mailto:hello@learnhub.example">hello@learnhub.example</a></p>
  </section>

<?php require __DIR__ . '/footer.php'; ?>
