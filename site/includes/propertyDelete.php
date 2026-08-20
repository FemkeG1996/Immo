<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit();
}

require_once "../../db/db.php";

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    die("Ongeldige woning ID.");
}

$id = (int) $_POST['id'];

$query = "DELETE FROM properties
          WHERE id = :id";

$stmt = $pdo->prepare($query);

$stmt->execute([
    ':id' => $id
]);

header("Location: ../pages/index.php");
exit();