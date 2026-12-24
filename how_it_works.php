<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VaxCare - Home</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
    <div class="page-header">
        <span class="badge-pill">A SIMPLER CARE JOURNEY</span>
        <h1 class="page-title">How <span>VaxCare</span> works.</h1>
        <p class="page-subtitle">From a child's profile to a completed vaccination record, keep every step connected.</p>
    </div>

    <div class="grid-2">
        <div class="card">
            <span class="step-num">01</span>
            <h3>Create a family profile</h3>
            <p>Add each child's name, date of birth, gender, and blood group. VaxCare prepares a schedule from the child's date of birth.</p>
        </div>
        <div class="card">
            <span class="step-num">02</span>
            <h3>Review due vaccines</h3>
            <p>See due dates and status in the family dashboard and schedule. Upcoming milestones stay connected to each child.</p>
        </div>
        <div class="card">
            <span class="step-num">03</span>
            <h3>Choose a hospital</h3>
            <p>Search active vaccination providers, select an available vaccine, and request an appointment that fits your family.</p>
        </div>
        <div class="card">
            <span class="step-num">04</span>
            <h3>Keep the record</h3>
            <p>Follow the appointment outcome and view or print a child-specific record of completed vaccinations.</p>
        </div>
    </div>

    <div class="cta-banner">
        <div>
            <h4>Start with your child's schedule</h4>
            <p>Create a parent account to add a profile and see recommended milestones.</p>
        </div>
        <a href="<?= isset($_SESSION['parent_id']) ? 'dashboard.php' : 'register_parent.php' ?>" class="btn btn-primary">Get started</a>
    </div>
</div>
</body>
</html>
