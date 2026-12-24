<?php
include 'db.php';
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, full_name, password FROM parents WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['parent_id'] = $row['id'];
            $_SESSION['parent_name'] = $row['full_name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VaxCare - Parent Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
    <div class="auth-card" style="max-width:440px;">
        <a href="index.php" class="back-btn">&larr; Back</a>
        <br>
        <span class="badge-pill">PARENT LOGIN</span>
        <h2 style="font-size:1.8rem;font-weight:800;margin-bottom:6px;">Welcome back</h2>
        <p style="color:#52525b;font-size:0.9rem;">Log in to view your saved children profiles and vaccination records.</p>

        <?php if ($error): ?>
            <div class="alert alert-error" style="margin-top:14px;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="" style="margin-top:20px;">
            <div class="form-group" style="margin-bottom:16px;">
                <label>Email</label>
                <input type="email" name="email" placeholder="ahmed@example.com" required>
            </div>
            <div class="form-group" style="margin-bottom:20px;">
                <label>Password</label>
                <div class="input-wrap">
                    <input type="password" name="password" id="loginPass" required>
                    <button type="button" class="toggle-pass" onclick="togglePass('loginPass', this)">Show</button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;padding:13px;">Log In</button>
        </form>
        <p style="text-align:center;margin-top:16px;font-size:0.88rem;color:#52525b;">
            New to VaxCare? <a href="register_parent.php" style="color:#dc2626;font-weight:600;text-decoration:none;">Get Started</a>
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
