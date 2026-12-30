<?php $base = '../'; $pageTitle = 'Manage courses'; require __DIR__ . '/../includes/header.php'; ?>
<h1>Manage courses</h1>
<p><a class="btn" href="course-form.php">Add course</a></p>
<div class="list">
    <article class="row debutant">
        <div><h2>Initiation au HTML et CSS</h2><p class="muted">Published</p></div>
        <a href="course-form.php?id=1">Edit course</a>
    </article>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
