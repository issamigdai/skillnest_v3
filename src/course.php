<?php $pageTitle = 'Course'; require __DIR__ . '/includes/header.php'; ?>
<h1>Initiation au HTML et CSS</h1>
<p>Construire sa premiere page web responsive de A a Z.</p>
<p class="muted">Salma Benali, debutant, French, 12 hours</p>
<form method="post" action="enroll.php">
    <input type="hidden" name="course_id" value="1">
    <button class="btn">Enroll for free</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
