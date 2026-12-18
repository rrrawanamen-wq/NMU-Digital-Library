<?php
require_once "db.php";

// Get all faculties
$facultyQuery = $conn->prepare("SELECT * FROM faculties");
$facultyQuery->execute();
$faculties = $facultyQuery->fetchAll(PDO::FETCH_ASSOC);

// Get all categories
$categoryQuery = $conn->prepare("SELECT * FROM categories");
$categoryQuery->execute();
$categories = $categoryQuery->fetchAll(PDO::FETCH_ASSOC);

// Get workshops with faculty and category names
$sql = "SELECT workshops.*,
        faculties.name AS faculty_name,
        categories.name AS category_name
        FROM workshops
        LEFT JOIN faculties ON workshops.faculty_id = faculties.id
        LEFT JOIN categories ON workshops.category_id = categories.id";

$stmt = $conn->prepare($sql);
$stmt->execute();
$workshops = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Workshop Booking</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header>
        <h1>Workshop Booking</h1>

        <nav>
            <a href="index.html">Home</a>
            <a href="#workshops">Workshops</a>
            <a href="#about">About Us</a>
        </nav>
    </header>

    <!-- Main Section -->
    <main>

        <section class="welcome">
            <h2>Discover New Workshops</h2>

            <p>
                Find workshops and courses that match your interests.
            </p>

            <button>Explore Workshops</button>
        </section>

        <!-- Workshops Section -->
        <section id="workshops">
            <h2>Available Workshops</h2>
<div class="filters">

    <input
        type="text"
        id="searchInput"
        placeholder="Search workshops..."
    >

    <select id="facultyFilter">
    <option value="">All Faculties</option>

    <?php foreach ($faculties as $faculty): ?>
        <option value="<?= $faculty['id'] ?>">
            <?= htmlspecialchars($faculty['name']) ?>
        </option>
    <?php endforeach; ?>
</select>

    <select id="categoryFilter">
    <option value="">All Categories</option>

    <?php foreach ($categories as $category): ?>
        <option value="<?= $category['id'] ?>">
            <?= htmlspecialchars($category['name']) ?>
        </option>
    <?php endforeach; ?>
</select>

</div>
            <div id="workshops-container">

    <?php if (count($workshops) > 0): ?>

        <?php foreach ($workshops as $workshop): ?>

            <div class="workshop-card"
     data-title="<?= htmlspecialchars($workshop['title'], ENT_QUOTES) ?>"
     data-faculty="<?= htmlspecialchars((string)($workshop['faculty_id'] ?? ''), ENT_QUOTES) ?>"
     data-category="<?= htmlspecialchars((string)($workshop['category_id'] ?? ''), ENT_QUOTES) ?>">

                <h3>
                    <?= htmlspecialchars($workshop['title']) ?>
                </h3>

                <p>
                    <?= htmlspecialchars($workshop['description'] ?? '') ?>
                </p>

                <p>
                    Date:
                    <?= htmlspecialchars($workshop['workshop_date'] ?? '') ?>
                </p>

                <p>
                    Location:
                    <?= htmlspecialchars($workshop['location'] ?? '') ?>

                </p>
<p>Faculty: <?= htmlspecialchars($workshop['faculty_name'] ?? 'Not specified') ?></p>

<p>Category: <?= htmlspecialchars($workshop['category_name'] ?? 'Not specified') ?></p>

<a href="workshop_details.php?id=<?= (int)$workshop['id'] ?>">View Details</a>
            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>No workshops available yet.</p>

    <?php endif; ?>

</div>
        </section>

        <!-- About Section -->
        <section id="about">
            <h2>About Us</h2>
            <p>
                Our platform helps students discover and book
                different workshops and courses.
            </p>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <p>© 2026 Workshop Booking</p>
    </footer>
<script src="script.js"></script>
</body>
</html>