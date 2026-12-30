<?php $base = $base ?? ''; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'SkillNest') ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700&family=Source+Sans+3:wght@400;600&display=swap">
    <link rel="stylesheet" href="<?= $base ?>style.css">
</head>
<body>
<header class="bar">
    <a class="brand" href="<?= $base ?>index.php">SkillNest</a>
    <nav>
        <a href="<?= $base ?>index.php">Courses</a>
        <a href="<?= $base ?>my-courses.php">My courses</a>
        <a href="<?= $base ?>admin/courses.php">Admin</a>
        <a href="<?= $base ?>login.php">Log in</a>
        <a href="<?= $base ?>register.php">Sign up</a>
    </nav>
</header>
<main>
