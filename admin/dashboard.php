<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

function count_rows($conn, $sql) {
    $result = $conn->query($sql);
    if (!$result) {
        return 0;
    }
    $row = $result->fetch_assoc();
    return (int) array_values($row)[0];
}

$stats = [
    "donors" => count_rows($conn, "SELECT COUNT(*) FROM donor"),
    "receivers" => count_rows($conn, "SELECT COUNT(*) FROM receiver"),
    "pendingDonations" => count_rows($conn, "SELECT COUNT(*) FROM donation WHERE status = 'Pending'"),
    "approvedDonations" => count_rows($conn, "SELECT COUNT(*) FROM donation WHERE status = 'Approved'"),
    "bookedDonations" => count_rows($conn, "SELECT COUNT(*) FROM donation WHERE status = 'Booked'"),
    "rejectedDonations" => count_rows($conn, "SELECT COUNT(*) FROM donation WHERE status = 'Rejected'"),
    "pendingRequests" => count_rows($conn, "SELECT COUNT(*) FROM request WHERE status = 'Pending'"),
    "approvedRequests" => count_rows($conn, "SELECT COUNT(*) FROM request WHERE status = 'Approved'"),
    "rejectedRequests" => count_rows($conn, "SELECT COUNT(*) FROM request WHERE status = 'Rejected'"),
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Neighbour Donation System</title>
        <link rel="stylesheet" href="../assets/css/admin-dashboard.css?v=20260520-mobilepolish">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="../index.php">
            <img src="../assets/images/logo.png" alt="Neighbour Donation System">
        </a>
        <div class="admin-meta">
            <span><?php echo htmlspecialchars($_SESSION["admin_name"]); ?> - <?php echo htmlspecialchars($_SESSION["admin_role"]); ?></span>
            <a class="btn" href="profile.php">Profile</a>
            <a class="btn" href="../auth/logout.php">Logout</a>
        </div>
    </header>

    <main class="shell">
        <section class="hero">
            <div>
                <h1>Admin Dashboard</h1>
                <p>Monitor users, donation approvals and receiver requests from one place.</p>
            </div>
            <div class="badge">
                <strong><?php echo $stats["pendingDonations"] + $stats["pendingRequests"]; ?></strong>
                Pending Tasks
            </div>
        </section>

        <section class="stats" aria-label="System summary">
            <article class="stat-card"><strong><?php echo $stats["donors"]; ?></strong><span>Total Donors</span></article>
            <article class="stat-card"><strong><?php echo $stats["receivers"]; ?></strong><span>Total Receivers</span></article>
            <article class="stat-card warning"><strong><?php echo $stats["pendingDonations"]; ?></strong><span>Pending Donations</span></article>
            <article class="stat-card warning"><strong><?php echo $stats["pendingRequests"]; ?></strong><span>Pending Requests</span></article>
            <article class="stat-card"><strong><?php echo $stats["approvedDonations"]; ?></strong><span>Approved Donations</span></article>
            <article class="stat-card"><strong><?php echo $stats["approvedRequests"]; ?></strong><span>Approved Requests</span></article>
            <article class="stat-card"><strong><?php echo $stats["bookedDonations"]; ?></strong><span>Booked Donations</span></article>
            <article class="stat-card danger"><strong><?php echo $stats["rejectedRequests"]; ?></strong><span>Rejected Requests</span></article>
        </section>

        <div class="section-head">
            <div>
                <h2>Quick Actions</h2>
                <p>Open the main admin modules directly.</p>
            </div>
        </div>

        <section class="actions" aria-label="Admin actions">
            <article class="action-card">
                <h3>Manage Users</h3>
                <p>View donors and receivers, activate or inactivate accounts.</p>
                <a href="manage_users.php">Open users</a>
            </article>
            <article class="action-card">
                <h3>Manage Donations</h3>
                <p>Approve useful donations or reject submissions with a reason.</p>
                <a href="manage_donation.php">Open donations</a>
            </article>
            <article class="action-card">
                <h3>Manage Requests</h3>
                <p>Approve receiver requests or reject them with a clear reason.</p>
                <a href="manage_requests.php">Open requests</a>
            </article>
            <article class="action-card">
                <h3>Admin Profile</h3>
                <p>Update admin name and password from the profile page.</p>
                <a href="profile.php">Open profile</a>
            </article>
        </section>
    </main>
</body>
</html>


