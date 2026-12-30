<?php $pageTitle = 'Sign up'; require __DIR__ . '/includes/header.php'; ?>
<h1>Create your account</h1>
<form method="post">
    <label>Name <input name="name" required></label>
    <label>Email <input type="email" name="email" required></label>
    <label>Password <input type="password" name="password" minlength="8" required></label>
    <button class="btn">Sign up</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
