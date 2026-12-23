<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'm.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.category_id = :filter'; // Replace FilterColumn.
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM courses m'; // Add a JOIN only if you need one.

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.course_id, m.title, m.description, m.image, m.alt, m.length_weeks'
     . $fromSql . $whereSql
     . ' ORDER BY m.course_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
$categoryStmt = $pdo->query('SELECT category_id,category_name FROM categories');
$categories = $categoryStmt->fetchAll();
?>

        

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Learnsphere</title>
	<link rel="stylesheet" href="stylesheet.css">
</head>
<body>

<section id="Course">
    <p id="he">Course</p>
    <p>Discover our most popular courses and start learning something new today.</p>
    <p><a href="add.php">Add courses</a></p>
            <section class="resource-grid">
                <?php if (!$rows): ?>
                <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($rows as $row): ?>
                        <article class="card">
                        <?php if (!empty($row['MainImage'])): ?>
                        <img src="uploads/<?= rawurlencode($row['MainImage']) ?>" alt="">
                        <?php endif; ?>
                        <p><?= htmlspecialchars($row['course_id'] ?? '') ?></p>
                        <h3><?= htmlspecialchars($row['title']) ?></h3>
                        <p><?= htmlspecialchars($row['description'] ?? '') ?></p>
                        <a href="edit.php?id=<?= (int) $row['course_id'] ?>">Edit</a>
                        <a href="delete.php?id=<?= (int) $row['course_id'] ?>">Delete</a>

                        </article>
                    <?php endforeach; ?>

            </section>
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


</section>

<form method="get" action="index.php">
    <input type="search" name="q" placeholder="Search"
           value="<?= htmlspecialchars($search) ?>">

    <select name="filter">
        <option value="">All</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['category_id'] ?>"
                <?= $filter == $cat['category_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['category_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Search</button>
    <a href="index.php">Reset</a>
</form>



</html>