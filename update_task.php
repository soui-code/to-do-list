<?php
include 'config.php';

if (isset($_GET['id']) && isset($_GET['done'])) {
    $id = (int)$_GET['id'];
    $done = (int)$_GET['done'];
    $stmt = $pdo->prepare("UPDATE tasks SET is_done = ? WHERE id = ?");
    $stmt->execute([$done, $id]);
}

header("Location: index.php");
exit;
?>