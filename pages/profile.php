<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION["user_id"]) || !in_array($_SESSION["user_type"] ?? "", ["donor", "receiver"], true)) {
    header("Location: ../login.php");
    exit;
}

$userId = (int) $_SESSION["user_id"];
$userType = $_SESSION["user_type"];
$expectedRole = $_POST["expected_role"] ?? ($_GET["role"] ?? "");
if (in_array($expectedRole, ["donor", "receiver"], true) && $expectedRole !== $userType) {
    $currentDashboard = $userType === "donor" ? "donor_dashboard.php" : "reciever_dashboard.php";
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Session Switched | Neighbour Donation System</title>
            <link rel="stylesheet" href="../assets/css/profile.css?v=20260520-mobilepolish">
    </head>
    <body>
        <div class="box">
            <h1>Session switched</h1>
            <p>You opened a <?php echo htmlspecialchars($expectedRole); ?> profile link, but this browser is currently logged in as <?php echo htmlspecialchars($userType); ?>. Use a different browser/incognito window to test multiple roles at the same time.</p>
            <a class="primary" href="<?php echo htmlspecialchars($currentDashboard); ?>">Go to current dashboard</a>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}
$table = $userType === "donor" ? "donor" : "receiver";
$idColumn = $userType === "donor" ? "donorId" : "receiverId";
$dashboard = $userType === "donor" ? "donor_dashboard.php" : "reciever_dashboard.php";
$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $currentPassword = $_POST["current_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if ($name === "" || $phone === "" || $address === "") {
        $error = "Name, phone and address are required.";
    } elseif (!preg_match("/^[0-9+\\-\\s]{7,15}$/", $phone)) {
        $error = "Please enter a valid phone number.";
    } else {
        $stmt = $conn->prepare("UPDATE $table SET name = ?, phone = ?, address = ? WHERE $idColumn = ?");
        $stmt->bind_param("sssi", $name, $phone, $address, $userId);
        $stmt->execute();
        $stmt->close();

        $_SESSION["user_name"] = $name;
        $message = "Profile updated successfully.";

        if ($newPassword !== "" || $confirmPassword !== "") {
            $stmt = $conn->prepare("SELECT password FROM $table WHERE $idColumn = ? LIMIT 1");
            $stmt->bind_param("i", $userId);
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
                $stmt = $conn->prepare("UPDATE $table SET password = ? WHERE $idColumn = ?");
                $stmt->bind_param("si", $hashedPassword, $userId);
                $stmt->execute();
                $stmt->close();
                $message = "Profile and password updated successfully.";
            }
        }
    }
}

$stmt = $conn->prepare("SELECT name, email, phone, address, registerDate, status FROM $table WHERE $idColumn = ? LIMIT 1");
$stmt->bind_param("i", $userId);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$profile) {
    header("Location: ../auth/logout.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | Neighbour Donation System</title>
    <link rel="stylesheet" href="../assets/css/profile.css?v=20260520-mobilepolish">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="../index.php"><img src="../assets/images/logo.png" alt="Neighbour Donation System"></a>
        <div class="top-actions">
            <a class="btn" href="<?php echo htmlspecialchars($dashboard); ?>">Dashboard</a>
            <a class="btn" href="../auth/logout.php">Logout</a>
        </div>
    </header>
    <main class="shell">
        <section class="card">
            <h1><?php echo ucfirst(htmlspecialchars($userType)); ?> Profile</h1>
            <p class="lead">View and update your account details. Email is used for login, so it stays fixed here.</p>
            <?php if ($message !== ""): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
            <?php if ($error !== ""): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
            <form method="POST" action="profile.php?role=<?php echo urlencode($expectedRole ?: $userType); ?>">
                <input type="hidden" name="expected_role" value="<?php echo htmlspecialchars($expectedRole ?: $userType); ?>">
                <div class="grid">
                    <div>
                        <label for="name">Full Name</label>
                        <input id="name" name="name" value="<?php echo htmlspecialchars($profile["name"]); ?>" required>
                    </div>
                    <div>
                        <label for="email">Email Address</label>
                        <input id="email" value="<?php echo htmlspecialchars($profile["email"]); ?>" readonly>
                    </div>
                    <div>
                        <label for="phone">Phone Number</label>
                        <input id="phone" name="phone" value="<?php echo htmlspecialchars($profile["phone"]); ?>" required>
                    </div>
                    <div>
                        <label>Status</label>
                        <input value="<?php echo htmlspecialchars($profile["status"]); ?>" readonly>
                    </div>
                    <div class="full">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" required><?php echo htmlspecialchars($profile["address"]); ?></textarea>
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
                    <a class="btn" href="<?php echo htmlspecialchars($dashboard); ?>">Cancel</a>
                    <button class="btn btn-primary" type="submit">Save Profile</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>


