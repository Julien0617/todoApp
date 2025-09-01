<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List en PHP Natif</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="container">
        <h1>Ma Todo List</h1>

        <form action="index.php?action=add" method="POST" class="add-form">
            <input type="text" name="title" placeholder="Ajouter une nouvelle tâche..." required>
            <button type="submit">Ajouter</button>
        </form>

        <ul class="task-list">
            <?php foreach ($tasks as $task): ?>
                <li class="task-item <?= $task['is_completed'] ? 'completed' : '' ?>">
                    <span class="task-title">
                        <?= htmlspecialchars($task['title']) ?>
                    </span>
                    <div class="task-actions">
                        <a href="index.php?action=toggle&id=<?= $task['id'] ?>&completed=<?= $task['is_completed'] ? '1' : '0' ?>">
                            <?= $task['is_completed'] ? 'Invalider' : 'Valider' ?>
                        </a>
                        <a href="index.php?action=delete&id=<?= $task['id'] ?>" onclick="return confirm('Êtes-vous sûr ?');">
                            Supprimer
                        </a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

    </div>

</body>
</html>
