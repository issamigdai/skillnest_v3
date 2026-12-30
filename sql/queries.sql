SELECT courses.title, categories.name AS categorie
FROM courses
INNER JOIN categories ON courses.categorie_id = categories.id
WHERE courses.etat = 'publie'
ORDER BY courses.title;

SELECT position, title, duration_minutes
FROM lessons
WHERE course_id = 1
ORDER BY position;
