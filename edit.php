<?php
require 'db.php';
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$id = $_GET['id'];
// Récupérer la tâche
$stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ?');
$stmt->execute([$id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$task) {
    header('Location: index.php');
    exit;
}
// Mettre à jour la tâche
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $stmt = $pdo->prepare('UPDATE tasks SET title = ?, description = ? WHERE id = ?');
    $stmt->execute([$title, $desc, $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la tâche</title>
</head>
<body>
    <h1>Modifier la tâche</h1>
    <form method="post">
        <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required>
        <input type="text" name="description" value="<?= htmlspecialchars($task['description']) ?>">
        <button type="submit" name="update">Enregistrer</button>
    </form>
    <a href="index.php">Retour à la liste</a>
</body>
</html>
