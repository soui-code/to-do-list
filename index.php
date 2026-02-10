<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion de Tâches Fun - Youssouf</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&family=Inter&display=swap" rel="stylesheet">
</head>
<body>
  <div class="container">
    <h1>Ma To-Do List Fun 🚀</h1>
    <p class="subtitle">Ajoute tes tâches, coche-les, et supprime ce qui est fait ! 😄</p>

    <!-- Formulaire ajout -->
    <form action="add_task.php" method="POST" class="add-form">
      <input type="text" name="task" placeholder="Nouvelle tâche... (ex: Finir le portfolio)" required autofocus>
      <button type="submit" class="btn primary">Ajouter</button>
    </form>

    <!-- Liste des tâches -->
    <ul class="task-list">
      <?php
      $stmt = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $done = $row['is_done'] ? 'done' : '';
        $checked = $row['is_done'] ? 'checked' : '';
        echo '<li class="' . $done . '">';
        echo '<input type="checkbox" ' . $checked . ' onchange="location.href=\'update_task.php?id=' . $row['id'] . '&done=' . ($row['is_done'] ? 0 : 1) . '\'">';
        echo '<span>' . htmlspecialchars($row['task']) . '</span>';
        echo '<a href="delete_task.php?id=' . $row['id'] . '" class="delete" onclick="return confirm(\'Supprimer cette tâche ?\')">×</a>';
        echo '</li>';
      }
      ?>
    </ul>

    <?php
    $count = $pdo->query("SELECT COUNT(*) FROM tasks WHERE is_done = 0")->fetchColumn();
    echo '<p class="counter">Tâches restantes : <strong>' . $count . '</strong></p>';
    ?>
  </div>

  <script src="script.js"></script>
</body>
</html>