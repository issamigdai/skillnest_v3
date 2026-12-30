<?php $pageTitle = 'Log in'; require __DIR__ . '/includes/header.php'; ?>
<h1>Log in</h1>
<form method="post">
    <label>Email <input type="email" name="email" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button class="btn">Log in</button>
</form>
<p>No account yet? <a href="register.php">Sign up</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>
