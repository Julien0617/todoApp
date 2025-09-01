<?php
require 'db.php';
// Ajouter une tâche
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $stmt = $pdo->prepare('INSERT INTO tasks (title, description) VALUES (?, ?)');
    $stmt->execute([$title, $desc]);
    header('Location: index.php');
    exit;
}
// Supprimer une tâche
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}
// Récupérer toutes les tâches
$stmt = $pdo->query('SELECT * FROM tasks ORDER BY id DESC');
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Todo List PHP + PostgreSQL</title>
</head>
<body>
    <h1>Ma Todo List</h1>
    <form method="post">
        <input type="text" name="title" placeholder="Titre" required>
        <input type="text" name="description" placeholder="Description">
        <button type="submit" name="add">Ajouter</button>
    </form>
    <ul>
        <?php foreach ($tasks as $task): ?>
            <li>
                <strong><?= htmlspecialchars($task['title']) ?></strong> : <?= htmlspecialchars($task['description']) ?>
                [<a href="edit.php?id=<?= $task['id'] ?>">Modifier</a>]
                [<a href="?delete=<?= $task['id'] ?>" onclick="return confirm('Supprimer cette tâche ?');">Supprimer</a>]
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
