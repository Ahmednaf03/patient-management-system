<?php
require_once "../config/db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    die("Invalid ID");
}

$stmt = $pdo->prepare(
    "DELETE FROM patients WHERE id = :id"
);
$stmt->execute([':id' => $id]);

header("Location: list.php");
exit;
?>