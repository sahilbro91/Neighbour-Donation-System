<?php
session_start();
require_once __DIR__ . "/config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accountType = $_POST["account_type"] ?? "";
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (!in_array($accountType, ["donor", "receiver"], true)) {
        $error = "Please select donor or receiver.";
    } elseif ($name === "") {
        $error = "Please enter your full name.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($phone === "" || !preg_match("/^[0-9+\\-\\s]{7,15}$/", $phone)) {
        $error = "Please enter a valid phone number.";
    } elseif ($address === "") {
        $error = "Please enter your address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirmPassword) {
        $error = "Password and confirm password do not match.";
    } else {
        $table = $accountType === "donor" ? "donor" : "receiver";
        $check = $conn->prepare("SELECT email FROM $table WHERE email = ? LIMIT 1");
        $check->bind_param("s", $email);
        $check->execute();
        $existing = $check->get_result()->fetch_assoc();
        $check->close();

        if ($existing) {
            $error = "This email is already registered as a " . $accountType . ".";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO $table (name, email, phone, address, password, status) VALUES (?, ?, ?, ?, ?, 'Active')");
            $stmt->bind_param("sssss", $name, $email, $phone, $address, $hashedPassword);

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: login.php?registered=1");
                exit;
            }

            $error = "Registration failed. Please try again.";
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Neighbour Donation System</title>
        <link rel="stylesheet" href="assets/css/register.css">
    <link rel="stylesheet" href="assets/css/footer.css?v=20260519">
    <link rel="stylesheet" href="assets/css/header.css?v=20260520-responsiveaudit">
</head>
<body>
    <?php $basePath = ''; $activePage = ''; include __DIR__ . '/includes/header.php'; ?>

    <main class="auth-shell">
        <section class="auth-copy">
            <h1>Join the neighbours who care.</h1>
            <p>Create a donor or receiver account and start sharing useful items with people nearby.</p>
        </section>

        <section class="auth-card" aria-label="Registration form">
            <h2>Create Account</h2>
            <p class="subtext">Choose your account type and complete your details.</p>

            <?php if ($error !== ""): ?>
                <div class="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="register.php">
                <div class="form-grid">
                    <div class="field field-full">
                        <label for="account_type">Account Type</label>
                        <select id="account_type" name="account_type" required>
                            <option value="">Select account type</option>
                            <option value="donor" <?php echo (($_POST["account_type"] ?? "") === "donor") ? "selected" : ""; ?>>Donor</option>
                            <option value="receiver" <?php echo (($_POST["account_type"] ?? "") === "receiver") ? "selected" : ""; ?>>Receiver</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="name">Full Name</label>
                        <input id="name" type="text" name="name" value="<?php echo htmlspecialchars($_POST["name"] ?? ""); ?>" placeholder="Your name" required>
                    </div>

                    <div class="field">
                        <label for="email">Email Address</label>
                        <input id="email" type="email" name="email" value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>" placeholder="you@example.com" required>
                    </div>

                    <div class="field">
                        <label for="phone">Phone Number</label>
                        <input id="phone" type="tel" name="phone" value="<?php echo htmlspecialchars($_POST["phone"] ?? ""); ?>" placeholder="9876543210" required>
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" placeholder="Minimum 6 characters" required>
                    </div>

                    <div class="field">
                        <label for="confirm_password">Confirm Password</label>
                        <input id="confirm_password" type="password" name="confirm_password" placeholder="Repeat password" required>
                    </div>

                    <div class="field field-full">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" placeholder="Your neighbourhood address" required><?php echo htmlspecialchars($_POST["address"] ?? ""); ?></textarea>
                    </div>
                </div>

                <button class="btn" type="submit">Register</button>
            </form>

            <p class="switch">Already have an account? <a href="login.php">Login here</a></p>
        </section>
    </main>
    <?php $basePath = ''; include __DIR__ . '/includes/footer.php'; ?>
    <script src="assets/js/header.js?v=20260519"></script>
</body>
</html>

