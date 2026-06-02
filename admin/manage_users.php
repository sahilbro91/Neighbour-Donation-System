<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userType = $_POST["userType"] ?? "";
    $userId = (int) ($_POST["userId"] ?? 0);
    $newStatus = $_POST["status"] ?? "";

    if (!in_array($userType, ["donor", "receiver"], true) || $userId <= 0 || !in_array($newStatus, ["Active", "Inactive"], true)) {
        $error = "Invalid user action.";
    } else {
        $table = $userType === "donor" ? "donor" : "receiver";
        $idColumn = $userType === "donor" ? "donorId" : "receiverId";
        $stmt = $conn->prepare("UPDATE $table SET status = ? WHERE $idColumn = ?");
        $stmt->bind_param("si", $newStatus, $userId);
        $stmt->execute();
        $stmt->close();
        $message = ucfirst($userType) . " status updated successfully.";
    }
}

$donors = $conn->query("SELECT donorId, name, email, phone, address, registerDate, status FROM donor ORDER BY registerDate DESC");
$receivers = $conn->query("SELECT receiverId, name, email, phone, address, registerDate, status FROM receiver ORDER BY registerDate DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | Neighbour Donation System</title>
        <link rel="stylesheet" href="../assets/css/admin-manage-users.css?v=20260520-mobilepolish">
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
        <div class="page-head">
            <h1>Manage Users</h1>
            <p class="lead">View donors and receivers, and activate or inactivate user accounts.</p>
        </div>
        <?php if ($message !== ""): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
        <?php if ($error !== ""): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

        <section class="section">
            <h2>Donors</h2>
            <?php if ($donors->num_rows === 0): ?>
                <div class="empty">No donor records found.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Registered</th><th>Status</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php while ($donor = $donors->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($donor["name"]); ?></td>
                                    <td><?php echo htmlspecialchars($donor["email"]); ?></td>
                                    <td><?php echo htmlspecialchars($donor["phone"]); ?></td>
                                    <td class="muted"><?php echo htmlspecialchars($donor["address"]); ?></td>
                                    <td><?php echo htmlspecialchars(date("d M Y", strtotime($donor["registerDate"]))); ?></td>
                                    <td><span class="status <?php echo htmlspecialchars($donor["status"]); ?>"><?php echo htmlspecialchars($donor["status"]); ?></span></td>
                                    <td>
                                        <form method="POST" class="actions" action="manage_users.php">
                                            <input type="hidden" name="userType" value="donor">
                                            <input type="hidden" name="userId" value="<?php echo (int) $donor["donorId"]; ?>">
                                            <?php if ($donor["status"] === "Active"): ?>
                                                <input type="hidden" name="status" value="Inactive">
                                                <button class="btn btn-danger" type="submit">Inactivate</button>
                                            <?php else: ?>
                                                <input type="hidden" name="status" value="Active">
                                                <button class="btn" type="submit">Activate</button>
                                            <?php endif; ?>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section class="section">
            <h2>Receivers</h2>
            <?php if ($receivers->num_rows === 0): ?>
                <div class="empty">No receiver records found.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Registered</th><th>Status</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php while ($receiver = $receivers->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($receiver["name"]); ?></td>
                                    <td><?php echo htmlspecialchars($receiver["email"]); ?></td>
                                    <td><?php echo htmlspecialchars($receiver["phone"]); ?></td>
                                    <td class="muted"><?php echo htmlspecialchars($receiver["address"]); ?></td>
                                    <td><?php echo htmlspecialchars(date("d M Y", strtotime($receiver["registerDate"]))); ?></td>
                                    <td><span class="status <?php echo htmlspecialchars($receiver["status"]); ?>"><?php echo htmlspecialchars($receiver["status"]); ?></span></td>
                                    <td>
                                        <form method="POST" class="actions" action="manage_users.php">
                                            <input type="hidden" name="userType" value="receiver">
                                            <input type="hidden" name="userId" value="<?php echo (int) $receiver["receiverId"]; ?>">
                                            <?php if ($receiver["status"] === "Active"): ?>
                                                <input type="hidden" name="status" value="Inactive">
                                                <button class="btn btn-danger" type="submit">Inactivate</button>
                                            <?php else: ?>
                                                <input type="hidden" name="status" value="Active">
                                                <button class="btn" type="submit">Activate</button>
                                            <?php endif; ?>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>


