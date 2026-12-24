<?php
include 'db.php';
$result = $conn->query("SELECT * FROM vaccines ORDER BY age_days ASC, id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VaxCare - Vaccines</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
    <div class="page-header">
        <span class="badge-pill">IMMUNIZATION CATALOG</span>
        <h1 class="page-title">Vaccines for <span>every milestone.</span></h1>
        <p class="page-subtitle">Review the vaccines in the VaxCare schedule, what they help prevent, and their recommended age.</p>
    </div>

    <div class="grid-2">
        <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card">
            <div class="vax-top">
                <span class="vc-tag">VC</span>
                <span class="status-pill"><?= htmlspecialchars($row['availability']) ?></span>
            </div>
            <h3><?= htmlspecialchars($row['name']) ?></h3>
            <p>Helps prevent <?= htmlspecialchars($row['prevents']) ?>.</p>
            <div class="vax-footer">
                <span>Recommended age</span>
                <strong><?= htmlspecialchars($row['recommended_age']) ?></strong>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>
