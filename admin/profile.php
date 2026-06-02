<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

$adminId = (int) $_SESSION["admin_id"];
$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $currentPassword = $_POST["current_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if ($name === "") {
        $error = "Admin name is required.";
    } else {
        $stmt = $conn->prepare("UPDATE admin SET name = ? WHERE adminId = ?");
        $stmt->bind_param("si", $name, $adminId);
        $stmt->execute();
        $stmt->close();
        $_SESSION["admin_name"] = $name;
        $message = "Admin profile updated successfully.";

        if ($newPassword !== "" || $confirmPassword !== "") {
            $stmt = $conn->prepare("SELECT password FROM admin WHERE adminId = ? LIMIT 1");
            $stmt->bind_param("i", $adminId);
            $stmt->execute();
            $stored = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$stored || (!password_verify($currentPassword, $stored["password"]) && $currentPassword !== $stored["password"])) {
                $error = "Current password is incorrect.";
                $message = "";
            } elseif (strlen($newPassword) < 6) {
                $error = "New password must be at least 6 characters.";
                $message = "";
            } elseif ($newPassword !== $confirmPassword) {
                $error = "New password and confirm password do not match.";
                $message = "";
            } else {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE adminId = ?");
                $stmt->bind_param("si", $hashedPassword, $adminId);
                $stmt->execute();
                $stmt->close();
                $message = "Admin profile and password updated successfully.";
            }
        }
    }
}

$stmt = $conn->prepare("SELECT name, email, role, lastLogin FROM admin WHERE adminId = ? LIMIT 1");
$stmt->bind_param("i", $adminId);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile | Neighbour Donation System</title>
        <link rel="stylesheet" href="../assets/css/admin-profile.css?v=20260520-mobilepolish">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="../index.php"><img src="../assets/images/logo.png" alt="Neighbour Donation System"></a>
        <div class="top-actions">
            <a class="btn" href="dashboard.php">Dashboard</a>
            <a class="btn" href="../auth/logout.php">Logout</a>
        </div>
    </header>
    <main class="shell">
        <section class="card">
            <h1>Admin Profile</h1>
            <p class="lead">Manage your admin account name and password.</p>
            <?php if ($message !== ""): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
            <?php if ($error !== ""): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
            <form method="POST" action="profile.php">
                <div class="grid">
                    <div>
                        <label for="name">Admin Name</label>
                        <input id="name" name="name" value="<?php echo htmlspecialchars($profile["name"] ?? ""); ?>" required>
                    </div>
                    <div>
                        <label>Email Address</label>
                        <input value="<?php echo htmlspecialchars($profile["email"] ?? ""); ?>" readonly>
                    </div>
                    <div>
                        <label>Role</label>
                        <input value="<?php echo htmlspecialchars($profile["role"] ?? ""); ?>" readonly>
                    </div>
                    <div>
                        <label>Last Login</label>
                        <input value="<?php echo htmlspecialchars($profile["lastLogin"] ?? ""); ?>" readonly>
                    </div>
                </div>
                <h2 class="section-title">Change Password</h2>
                <div class="grid">
                    <div>
                        <label for="current_password">Current Password</label>
                        <input id="current_password" type="password" name="current_password" placeholder="Only if changing password">
                    </div>
                    <div>
                        <label for="new_password">New Password</label>
                        <input id="new_password" type="password" name="new_password" placeholder="Minimum 6 characters">
                    </div>
                    <div>
                        <label for="confirm_password">Confirm New Password</label>
                        <input id="confirm_password" type="password" name="confirm_password" placeholder="Repeat new password">
                    </div>
                </div>
                <div class="actions">
                    <a class="btn" href="dashboard.php">Cancel</a>
                    <button class="btn btn-primary" type="submit">Save Profile</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>


