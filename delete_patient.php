<?php
require_once "config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: patients.php");
    exit;
}

$id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: patients.php");
    exit;
}

$stmt = $conn->prepare("DELETE FROM patients WHERE id = :id");
$stmt->execute([":id" => $id]);

header("Location: patients.php?deleted=1");
exit;