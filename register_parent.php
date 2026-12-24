<?php
include 'db.php';
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = trim($_POST['phone']);
    $city = trim($_POST['city']);
    $address = trim($_POST['address']);

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 4) {
        $error = "Password must be at least 4 characters.";
    } else {
        $check = $conn->prepare("SELECT id FROM parents WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "An account with this email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO parents (full_name, email, password, phone, city, address) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $full_name, $email, $hashed, $phone, $city, $address);
            if ($stmt->execute()) {
                $_SESSION['parent_id'] = $stmt->insert_id;
                $_SESSION['parent_name'] = $full_name;
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VaxCare - Parent Registration</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
    <div class="auth-card">
        <a href="index.php" class="back-btn">&larr; Back</a>
        <br>
        <span class="badge-pill">PARENT REGISTRATION</span>
        <h2 style="font-size:1.8rem;font-weight:800;margin-bottom:6px;">Create your parent account</h2>
        <p style="color:#52525b;font-size:0.9rem;">Register once to save your family profiles and vaccination records.</p>

        <?php if ($error): ?>
            <div class="alert alert-error" style="margin-top:14px;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-grid">
                <div class="form-group">
                    <label>Full name</label>
                    <input type="text" name="full_name" placeholder="Ahmed" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="ahmed@example.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrap">
                        <input type="password" name="password" id="pass1" required>
                        <button type="button" class="toggle-pass" onclick="togglePass('pass1', this)">Show</button>
                    </div>
                </div>
                <div class="form-group">
                    <label>Confirm password</label>
                    <div class="input-wrap">
                        <input type="password" name="confirm_password" id="pass2" required>
                        <button type="button" class="toggle-pass" onclick="togglePass('pass2', this)">Show</button>
                    </div>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" placeholder="+92 300 1234567" required>
                </div>
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" placeholder="Karachi" required>
                </div>
                <div class="form-group full">
                    <label>Address</label>
                    <textarea name="address" rows="2" placeholder="House #, Street, Area" required></textarea>
                </div>
                <div class="form-group full">
                    <button type="submit" class="btn btn-primary" style="width:100%;padding:13px;">Create Parent Account</button>
                </div>
            </div>
        </form>
        <p style="text-align:center;margin-top:16px;font-size:0.88rem;color:#52525b;">
            Already have an account? <a href="login.php" style="color:#dc2626;font-weight:600;text-decoration:none;">Log In</a>
        </p>
    </div>
</div>
<script>
function togglePass(id, btn) {
    const inp = document.getElementById(id);
    if (inp.type === 'password') {
        inp.type = 'text';
        btn.textContent = 'Hide';
    } else {
        inp.type = 'password';
        btn.textContent = 'Show';
    }
}
</script>
</body>
</html>
