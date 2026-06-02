<?php
session_start();
require_once __DIR__ . "/../config/db.php";

$error = "";

if (isset($_SESSION["admin_id"])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid admin email.";
    } elseif ($password === "") {
        $error = "Please enter your password.";
    } else {
        $stmt = $conn->prepare("SELECT adminId, name, email, password, role FROM admin WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();

        if (!$admin) {
            $error = "Admin account not found.";
        } elseif (!password_verify($password, $admin["password"]) && $password !== $admin["password"]) {
            $error = "Incorrect admin password.";
        } else {
            $_SESSION["admin_id"] = $admin["adminId"];
            $_SESSION["admin_name"] = $admin["name"];
            $_SESSION["admin_email"] = $admin["email"];
            $_SESSION["admin_role"] = $admin["role"];

            $update = $conn->prepare("UPDATE admin SET lastLogin = NOW() WHERE adminId = ?");
            $update->bind_param("i", $admin["adminId"]);
            $update->execute();
            $update->close();

            header("Location: dashboard.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Neighbour Donation System</title>
        <link rel="stylesheet" href="../assets/css/admin-login.css">
    <link rel="stylesheet" href="../assets/css/footer.css?v=20260519">
    <link rel="stylesheet" href="../assets/css/header.css?v=20260520-responsiveaudit">
</head>
<body>
    <?php $basePath = '../'; $activePage = ''; include __DIR__ . '/../includes/header.php'; ?>

    <main class="auth-shell">
        <section class="auth-copy">
            <h1>Admin access for donation management.</h1>
            <p>Login with an admin account from the admin table to manage users, donations and requests.</p>
        </section>

        <section class="auth-card" aria-label="Admin login form">
            <h2>Admin Login</h2>
            <p class="subtext">Only SuperAdmin and Verifier accounts can access this area.</p>

            <?php if ($error !== ""): ?>
                <div class="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="admin_login.php">
                <div class="field">
                    <label for="email">Admin Email</label>
                    <input id="email" type="email" name="email" value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>" placeholder="admin@example.com" required>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="Enter admin password" required>
                </div>

                <button class="btn" type="submit">Login as Admin</button>
            </form>

            <p class="note">New admin accounts are added directly from phpMyAdmin by the SuperAdmin.</p>
        </section>
    </main>
    <?php $basePath = '../'; include __DIR__ . '/../includes/footer.php'; ?>
    <script src="../assets/js/header.js?v=20260519"></script>
</body>
</html>

