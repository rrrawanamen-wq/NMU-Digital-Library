<?php
require_once "db.php";

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    exit("Invalid workshop ID");
}

$id = (int) $_GET['id'];

$sql = "SELECT workshops.*,
        faculties.name AS faculty_name,
        categories.name AS category_name
        FROM workshops
        LEFT JOIN faculties ON workshops.faculty_id = faculties.id
        LEFT JOIN categories ON workshops.category_id = categories.id
        WHERE workshops.id = :id";

$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);

$workshop = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$workshop) {
    exit("Workshop not found");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Workshop Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Workshop Details</h1>

<h2><?= htmlspecialchars($workshop['title']) ?></h2>

<p><?= htmlspecialchars($workshop['description'] ?? '') ?></p>

<p>Date: <?= htmlspecialchars($workshop['workshop_date'] ?? '') ?></p>

<p>Location: <?= htmlspecialchars($workshop['location'] ?? '') ?></p>

<p>Faculty: <?= htmlspecialchars($workshop['faculty_name'] ?? 'Not specified') ?></p>

<p>Category: <?= htmlspecialchars($workshop['category_name'] ?? 'Not specified') ?></p>

<p>Capacity: <?= htmlspecialchars((string)($workshop['capacity'] ?? '')) ?></p>

<a href="index.php">Back to Home</a>

</body>
</html>