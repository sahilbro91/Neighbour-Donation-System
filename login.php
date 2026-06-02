<?php
session_start();
require_once __DIR__ . "/config/db.php";

$error = "";
$success = "";

if (isset($_GET["registered"])) {
    $success = "Registration successful. Please login to continue.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accountType = $_POST["account_type"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!in_array($accountType, ["donor", "receiver"], true)) {
        $error = "Please select a valid account type.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($password === "") {
        $error = "Please enter your password.";
    } else {
        $table = $accountType === "donor" ? "donor" : "receiver";
        $idColumn = $accountType === "donor" ? "donorId" : "receiverId";
        $dashboard = $accountType === "donor" ? "pages/donor_dashboard.php" : "pages/reciever_dashboard.php";

        $stmt = $conn->prepare("SELECT $idColumn, name, email, password, status FROM $table WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (!$user) {
            $error = "No account found with this email.";
        } elseif ($user["status"] !== "Active") {
            $error = "Your account is inactive. Please contact support.";
        } elseif (!password_verify($password, $user["password"]) && $password !== $user["password"]) {
            $error = "Incorrect password.";
        } else {
            $_SESSION["user_id"] = $user[$idColumn];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_email"] = $user["email"];
            $_SESSION["user_type"] = $accountType;
            header("Location: " . $dashboard);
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
    <title>Login | Neighbour Donation System</title>
        <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="assets/css/footer.css?v=20260519">
    <link rel="stylesheet" href="assets/css/header.css?v=20260520-responsiveaudit">
</head>
<body>
    <?php $basePath = ''; $activePage = ''; include __DIR__ . '/includes/header.php'; ?>

    <main class="auth-shell">
        <section class="auth-copy">
            <h1>Welcome back to your community.</h1>
            <p>Login as a donor or receiver to manage donations, requests and your neighbourhood support activity.</p>
        </section>

        <section class="auth-card" aria-label="Login form">
            <h2>Login</h2>
            <p class="subtext">Use the account type you selected during registration.</p>

            <?php if ($error !== ""): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success !== ""): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="field">
                    <label for="account_type">Account Type</label>
                    <select id="account_type" name="account_type" required>
                        <option value="">Select account type</option>
                        <option value="donor" <?php echo (($_POST["account_type"] ?? "") === "donor") ? "selected" : ""; ?>>Donor</option>
                        <option value="receiver" <?php echo (($_POST["account_type"] ?? "") === "receiver") ? "selected" : ""; ?>>Receiver</option>
                    </select>
                </div>

                <div class="field">
                    <label for="email">Email Address</label>
                    <input id="email" type="email" name="email" value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>" placeholder="you@example.com" required>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="Enter your password" required>
                </div>

                <button class="btn" type="submit">Login</button>
            </form>

            <p class="switch">New here? <a href="register.php">Create an account</a></p>
        </section>
    </main>
    <?php $basePath = ''; include __DIR__ . '/includes/footer.php'; ?>
    <script src="assets/js/header.js?v=20260519"></script>
</body>
</html>

