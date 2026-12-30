<?php $base = '../'; $pageTitle = 'Course form'; require __DIR__ . '/../includes/header.php'; ?>
<h1>Course details</h1>
<form method="post">
    <label>Title <input name="title" maxlength="150" required></label>
    <label>Short description <textarea name="description_courte" maxlength="255" required></textarea></label>
    <label>Trainer <input name="formateur" required></label>
    <label>Level <select name="niveau"><option value="debutant">Beginner</option><option value="intermediaire">Intermediate</option><option value="avance">Advanced</option></select></label>
    <label>Language <select name="langue"><option value="fr">French</option><option value="ar">Arabic</option><option value="en">English</option></select></label>
    <label>Duration in hours <input type="number" name="duree_heures" min="0.5" step="0.5" required></label>
    <label>Price in DH <input type="number" name="prix" min="0" step="0.01" value="0"></label>
    <label>Category <select name="categorie_id"><option value="1">Web Development</option><option value="2">Data</option></select></label>
    <label>Status <select name="etat"><option value="brouillon">Draft</option><option value="publie">Published</option></select></label>
    <button class="btn">Save course</button>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
