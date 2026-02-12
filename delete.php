<?php
include "components/pdo.php";

if (!isset($_GET['id'])) {
    header("Location: view.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$id]);

header("Location: view.php");
exit;
?>
