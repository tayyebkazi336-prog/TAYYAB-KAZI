<?php
include 'db.php';
$result = $conn->query("SELECT * FROM vaccines ORDER BY age_days ASC, id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VaxCare - Vaccination Schedule</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
    <div class="page-header">
        <span class="badge-pill">RECOMMENDED TIMING</span>
        <h1 class="page-title">Vaccination <span>schedule.</span></h1>
        <p class="page-subtitle">Use these age recommendations as a guide. A parent account shows the personalized due dates for each child.</p>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>RECOMMENDED AGE</th>
                    <th>VACCINE</th>
                    <th>PROTECTS AGAINST</th>
                    <th>AVAILABILITY</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($row['recommended_age']) ?></strong></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['prevents']) ?></td>
                    <td><span class="status-pill"><?= htmlspecialchars($row['availability']) ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="cta-banner">
        <div>
            <h4>Dates tailored to your child</h4>
            <p>Sign in or create a parent account to generate personalized due dates.</p>
        </div>
        <a href="<?= isset($_SESSION['parent_id']) ? 'dashboard.php' : 'register_parent.php' ?>" class="btn btn-primary">Create a child schedule</a>
    </div>
</div>
</body>
</html>
