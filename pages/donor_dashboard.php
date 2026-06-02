<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["user_type"] ?? "") !== "donor") {
    header("Location: ../login.php");
    exit;
}

$donorId = (int) $_SESSION["user_id"];
$donorName = $_SESSION["user_name"] ?? "Donor";

function short_text($text, $limit = 95) {
    return strlen($text) > $limit ? substr($text, 0, $limit) . "..." : $text;
}

$stats = [
    "total" => 0,
    "pending" => 0,
    "approved" => 0,
    "rejected" => 0,
    "booked" => 0,
];

$stmt = $conn->prepare("SELECT status, COUNT(*) AS total FROM donation WHERE donorId = ? GROUP BY status");
$stmt->bind_param("i", $donorId);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $stats["total"] += (int) $row["total"];
    $stats[strtolower($row["status"])] = (int) $row["total"];
}
$stmt->close();

$stmt = $conn->prepare("SELECT donationId, itemName, description, category, imageURL, postDate, status, adminRemark FROM donation WHERE donorId = ? ORDER BY postDate DESC LIMIT 6");
$stmt->bind_param("i", $donorId);
$stmt->execute();
$donations = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard | Neighbour Donation System</title>
        <link rel="stylesheet" href="../assets/css/donor-dashboard.css?v=20260520-mobilepolish">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="../index.php">
            <img src="../assets/images/logo.png" alt="Neighbour Donation System">
        </a>
        <div class="top-actions">
            <span class="pill">Welcome, <?php echo htmlspecialchars($donorName); ?></span>
            <a class="btn" href="profile.php?role=donor">Profile</a>
            <a class="btn btn-primary" href="../modules/donations/add_donation.php">Add Donation</a>
            <a class="btn" href="../auth/logout.php">Logout</a>
        </div>
    </header>

    <main class="shell">
        <section class="hero">
            <div>
                <h1>Donor Dashboard</h1>
                <p>Manage the items you want to share with your neighbourhood. New donations stay pending until admin approval.</p>
            </div>
            <a class="btn btn-primary" href="../modules/donations/add_donation.php">Donate Item</a>
        </section>

        <section class="stats" aria-label="Donation summary">
            <article class="stat-card"><strong><?php echo $stats["total"]; ?></strong><span>Total Donations</span></article>
            <article class="stat-card"><strong><?php echo $stats["pending"]; ?></strong><span>Pending Review</span></article>
            <article class="stat-card"><strong><?php echo $stats["approved"]; ?></strong><span>Approved</span></article>
            <article class="stat-card"><strong><?php echo $stats["booked"]; ?></strong><span>Booked</span></article>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2>Recent Donations</h2>
                <a class="btn" href="../modules/donations/view_donation.php">View All</a>
            </div>

            <?php if ($donations->num_rows === 0): ?>
                <div class="empty">No donations yet. Add your first item and help someone nearby.</div>
            <?php else: ?>
                <div class="donation-grid">
                    <?php while ($donation = $donations->fetch_assoc()): ?>
                        <article class="donation-card">
                            <img src="../<?php echo htmlspecialchars($donation["imageURL"]); ?>" alt="<?php echo htmlspecialchars($donation["itemName"]); ?>">
                            <div class="donation-body">
                                <h3><?php echo htmlspecialchars($donation["itemName"]); ?></h3>
                                <p><?php echo htmlspecialchars(short_text($donation["description"])); ?></p>
                                <div class="meta">
                                    <span><?php echo htmlspecialchars($donation["category"]); ?></span>
                                    <span class="status <?php echo htmlspecialchars($donation["status"]); ?>"><?php echo htmlspecialchars($donation["status"]); ?></span>
                                </div>
                                <?php if ($donation["status"] === "Rejected" && trim((string) $donation["adminRemark"]) !== ""): ?>
                                    <div class="remark"><strong>Reason:</strong> <?php echo htmlspecialchars($donation["adminRemark"]); ?></div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
<?php $stmt->close(); ?>


