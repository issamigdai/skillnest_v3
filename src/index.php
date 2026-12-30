<?php
$pageTitle = 'Courses';
// Sample data: replace with your repository later
$courses = [
    ['id'=>1,'title'=>'Initiation au HTML et CSS','trainer'=>'Salma Benali','level'=>'debutant','price'=>0],
    ['id'=>2,'title'=>'React: Build Modern Interfaces','trainer'=>'Youssef El Idrissi','level'=>'intermediaire','price'=>449],
    ['id'=>3,'title'=>'Node.js and REST APIs','trainer'=>'Omar Tazi','level'=>'avance','price'=>549],
];
require __DIR__ . '/includes/header.php';
?>
<h1>Find your next course</h1>
<form class="filter" method="get">
    <label>Category
        <select name="category">
            <option value="">All categories</option>
            <option value="1">Web Development</option>
            <option value="2">Data</option>
        </select>
    </label>
    <button class="btn">Filter</button>
</form>
<div class="list">
<?php foreach ($courses as $c): ?>
    <article class="row <?= $c['level'] ?>">
        <div>
            <h2><a href="course.php?id=<?= $c['id'] ?>"><?= htmlspecialchars($c['title']) ?></a></h2>
            <p class="muted"><?= htmlspecialchars($c['trainer']) ?>, <?= $c['level'] ?></p>
        </div>
        <strong><?= $c['price'] ? $c['price'] . ' DH' : 'Free' ?></strong>
    </article>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
