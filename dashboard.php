<?php
include 'db.php';
if (!isset($_SESSION['parent_id'])) {
    header("Location: login.php");
    exit();
}

$parent_id = $_SESSION['parent_id'];
$msg = "";

// Add Child
if (isset($_POST['add_child'])) {
    $child_name = trim($_POST['child_name']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];

    $stmt = $conn->prepare("INSERT INTO children (parent_id, child_name, dob, gender, blood_group) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $parent_id, $child_name, $dob, $gender, $blood_group);
    if ($stmt->execute()) {
        $msg = "Child profile added successfully!";
    }
}

// Book Appointment
if (isset($_POST['book_appointment'])) {
    $child_id = intval($_POST['child_id']);
    $vaccine_id = intval($_POST['vaccine_id']);
    $hospital_name = trim($_POST['hospital_name']);
    $appointment_date = $_POST['appointment_date'];

    $stmt = $conn->prepare("INSERT INTO appointments (parent_id, child_id, vaccine_id, hospital_name, appointment_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiss", $parent_id, $child_id, $vaccine_id, $hospital_name, $appointment_date);
    if ($stmt->execute()) {
        $msg = "Appointment booked successfully!";
    }
}

// Fetch Parent Info
$p_stmt = $conn->prepare("SELECT * FROM parents WHERE id = ?");
$p_stmt->bind_param("i", $parent_id);
$p_stmt->execute();
$parent = $p_stmt->get_result()->fetch_assoc();

// Fetch Children
$c_stmt = $conn->prepare("SELECT * FROM children WHERE parent_id = ? ORDER BY id DESC");
$c_stmt->bind_param("i", $parent_id);
$c_stmt->execute();
$children = $c_stmt->get_result();

// Fetch Vaccines
$vaccines = $conn->query("SELECT * FROM vaccines ORDER BY age_days ASC");

// Fetch Appointments
$a_stmt = $conn->prepare("
    SELECT a.*, c.child_name, v.name AS vaccine_name 
    FROM appointments a 
    JOIN children c ON a.child_id = c.id 
    JOIN vaccines v ON a.vaccine_id = v.id 
    WHERE a.parent_id = ? 
    ORDER BY a.appointment_date ASC
");
$a_stmt->bind_param("i", $parent_id);
$a_stmt->execute();
$appointments = $a_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VaxCare - Parent Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
    <div class="page-header">
        <span class="badge-pill">FAMILY DASHBOARD</span>
        <h1 class="page-title">Welcome, <span><?= htmlspecialchars($parent['full_name']) ?></span></h1>
        <p class="page-subtitle">
            <?= htmlspecialchars($parent['email']) ?> &bull; <?= htmlspecialchars($parent['phone']) ?> &bull; <?= htmlspecialchars($parent['city']) ?>
        </p>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="grid-2" style="margin-bottom:28px;">
        <!-- Add Child Form -->
        <div class="card">
            <h3>01. Add Child Profile</h3>
            <p style="margin-bottom:16px;">Add your child's details to track their vaccination milestones.</p>
            <form method="POST">
                <div class="form-grid" style="margin-top:0;">
                    <div class="form-group full">
                        <label>Child's Full Name</label>
                        <input type="text" name="child_name" placeholder="e.g. Zainab Ahmed" required>
                    </div>
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" required>
                    </div>
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" required>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Blood Group</label>
                        <select name="blood_group" required>
                            <option value="A+">A+</option><option value="A-">A-</option>
                            <option value="B+">B+</option><option value="B-">B-</option>
                            <option value="O+">O+</option><option value="O-">O-</option>
                            <option value="AB+">AB+</option><option value="AB-">AB-</option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <button type="submit" name="add_child" class="btn btn-primary">Save Child Profile</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Book Appointment Form -->
        <div class="card">
            <h3>02. Book Hospital Appointment</h3>
            <p style="margin-bottom:16px;">Select a child, vaccine, and hospital to schedule a visit.</p>
            <form method="POST">
                <div class="form-grid" style="margin-top:0;">
                    <div class="form-group full">
                        <label>Select Child</label>
                        <select name="child_id" required>
                            <?php
                            $c_list = $conn->prepare("SELECT id, child_name FROM children WHERE parent_id = ?");
                            $c_list->bind_param("i", $parent_id);
                            $c_list->execute();
                            $c_res = $c_list->get_result();
                            if ($c_res->num_rows == 0) {
                                echo "<option value=''>-- Add a child first --</option>";
                            }
                            while ($c = $c_res->fetch_assoc()):
                            ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['child_name']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Select Vaccine</label>
                        <select name="vaccine_id" required>
                            <?php while ($v = $vaccines->fetch_assoc()): ?>
                                <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['name']) ?> (<?= htmlspecialchars($v['recommended_age']) ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Hospital Name</label>
                        <input type="text" name="hospital_name" placeholder="e.g. Aga Khan Hospital" required>
                    </div>
                    <div class="form-group">
                        <label>Appointment Date</label>
                        <input type="date" name="appointment_date" required>
                    </div>
                    <div class="form-group full">
                        <button type="submit" name="book_appointment" class="btn btn-black">Book Appointment</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Saved Children Table -->
    <h3 style="margin-bottom:12px;font-size:1.2rem;">My Children Profiles</h3>
    <div class="table-card" style="margin-bottom:28px;">
        <table>
            <thead>
                <tr>
                    <th>CHILD NAME</th>
                    <th>DATE OF BIRTH</th>
                    <th>GENDER</th>
                    <th>BLOOD GROUP</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($children->num_rows == 0): ?>
                    <tr><td colspan="4" style="color:#52525b;">No children added yet.</td></tr>
                <?php else: while ($c = $children->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($c['child_name']) ?></strong></td>
                        <td><?= htmlspecialchars($c['dob']) ?></td>
                        <td><?= htmlspecialchars($c['gender']) ?></td>
                        <td><span class="status-pill"><?= htmlspecialchars($c['blood_group']) ?></span></td>
                    </tr>
                <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Saved Appointments Table -->
    <h3 style="margin-bottom:12px;font-size:1.2rem;">My Vaccination Appointments</h3>
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>CHILD</th>
                    <th>VACCINE</th>
                    <th>HOSPITAL</th>
                    <th>DATE</th>
                    <th>STATUS</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($appointments->num_rows == 0): ?>
                    <tr><td colspan="5" style="color:#52525b;">No appointments booked yet.</td></tr>
                <?php else: while ($a = $appointments->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($a['child_name']) ?></strong></td>
                        <td><?= htmlspecialchars($a['vaccine_name']) ?></td>
                        <td><?= htmlspecialchars($a['hospital_name']) ?></td>
                        <td><?= htmlspecialchars($a['appointment_date']) ?></td>
                        <td><span class="status-pill"><?= htmlspecialchars($a['status']) ?></span></td>
                    </tr>
                <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
