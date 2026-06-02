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
    $donationId = (int) ($_POST["donationId"] ?? 0);
    $action = $_POST["action"] ?? "";
    $adminRemark = trim($_POST["adminRemark"] ?? "");

    if ($donationId <= 0) {
        $error = "Invalid donation selected.";
    } else {
        $statusStmt = $conn->prepare("SELECT status FROM donation WHERE donationId = ? LIMIT 1");
        $statusStmt->bind_param("i", $donationId);
        $statusStmt->execute();
        $currentDonation = $statusStmt->get_result()->fetch_assoc();
        $statusStmt->close();

        if (!$currentDonation) {
            $error = "Donation not found.";
        } elseif ($currentDonation["status"] !== "Pending") {
            $error = "This donation has already been reviewed and cannot be changed again.";
        } elseif ($action === "approve") {
            $stmt = $conn->prepare("UPDATE donation SET status = 'Approved', adminRemark = NULL WHERE donationId = ? AND status = 'Pending'");
            $stmt->bind_param("i", $donationId);
            $stmt->execute();
            $message = "Donation approved successfully.";
            $stmt->close();
        } elseif ($action === "reject") {
            if ($adminRemark === "") {
                $error = "Please enter a rejection reason.";
            } else {
                $stmt = $conn->prepare("UPDATE donation SET status = 'Rejected', adminRemark = ? WHERE donationId = ? AND status = 'Pending'");
                $stmt->bind_param("si", $adminRemark, $donationId);
                $stmt->execute();
                $message = "Donation rejected with reason.";
                $stmt->close();
            }
        }
    }
}

$statusFilter = $_GET["status"] ?? "All";
$allowedFilters = ["All", "Pending", "Approved", "Rejected", "Booked"];
if (!in_array($statusFilter, $allowedFilters, true)) {
    $statusFilter = "All";
}

if ($statusFilter === "All") {
    $stmt = $conn->prepare(
        "SELECT d.donationId, d.itemName, d.description, d.category, d.imageURL, d.postDate, d.status, d.adminRemark,
                donor.name AS donorName, donor.email AS donorEmail, donor.phone AS donorPhone
         FROM donation d
         INNER JOIN donor ON donor.donorId = d.donorId
         ORDER BY d.postDate DESC"
    );
} else {
    $stmt = $conn->prepare(
        "SELECT d.donationId, d.itemName, d.description, d.category, d.imageURL, d.postDate, d.status, d.adminRemark,
                donor.name AS donorName, donor.email AS donorEmail, donor.phone AS donorPhone
         FROM donation d
         INNER JOIN donor ON donor.donorId = d.donorId
         WHERE d.status = ?
         ORDER BY d.postDate DESC"
    );
    $stmt->bind_param("s", $statusFilter);
}
$stmt->execute();
$donations = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Donations | Neighbour Donation System</title>
        <link rel="stylesheet" href="../assets/css/admin-manage-donation.css?v=20260520-mobilepolish">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="../index.php">
            <img src="../assets/images/logo.png" alt="Neighbour Donation System">
        </a>
        <div class="top-actions">
            <a class="btn" href="dashboard.php">Dashboard</a>
            <a class="btn" href="../auth/logout.php">Logout</a>
        </div>
    </header>

    <main class="shell">
        <div class="page-head">
            <div>
                <h1>Manage Donations</h1>
                <p class="lead">Review donor submissions, approve useful items, or reject with a clear reason.</p>
            </div>
            <div class="filters" aria-label="Donation filters">
                <?php foreach ($allowedFilters as $filter): ?>
                    <a class="filter <?php echo $statusFilter === $filter ? "active" : ""; ?>" href="manage_donation.php?status=<?php echo urlencode($filter); ?>"><?php echo htmlspecialchars($filter); ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($message !== ""): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
        <?php if ($error !== ""): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

        <?php if ($donations->num_rows === 0): ?>
            <div class="empty">No donations found for this filter.</div>
        <?php else: ?>
            <section class="grid" aria-label="Donation records">
                <?php while ($donation = $donations->fetch_assoc()): ?>
                    <article class="card">
                        <img src="../<?php echo htmlspecialchars($donation["imageURL"]); ?>" alt="<?php echo htmlspecialchars($donation["itemName"]); ?>">
                        <div class="body">
                            <div class="card-top">
                                <div>
                                    <h2><?php echo htmlspecialchars($donation["itemName"]); ?></h2>
                                    <p><?php echo htmlspecialchars($donation["description"]); ?></p>
                                </div>
                                <span class="status <?php echo htmlspecialchars($donation["status"]); ?>"><?php echo htmlspecialchars($donation["status"]); ?></span>
                            </div>

                            <div class="info">
                                <div><strong>Category</strong><?php echo htmlspecialchars($donation["category"]); ?></div>
                                <div><strong>Posted</strong><?php echo htmlspecialchars(date("d M Y", strtotime($donation["postDate"]))); ?></div>
                                <div><strong>Donor</strong><?php echo htmlspecialchars($donation["donorName"]); ?></div>
                                <div><strong>Email</strong><?php echo htmlspecialchars($donation["donorEmail"]); ?></div>
                            </div>

                            <?php if ($donation["status"] === "Rejected" && trim((string) $donation["adminRemark"]) !== ""): ?>
                                <div class="remark"><strong>Reject Reason:</strong> <?php echo htmlspecialchars($donation["adminRemark"]); ?></div>
                            <?php endif; ?>

                            <?php if ($donation["status"] === "Pending"): ?>
                                <div class="actions">
                                    <form method="POST" action="manage_donation.php?status=<?php echo urlencode($statusFilter); ?>">
                                        <input type="hidden" name="donationId" value="<?php echo (int) $donation["donationId"]; ?>">
                                        <input type="hidden" name="action" value="approve">
                                        <button class="btn btn-primary" type="submit">Approve Donation</button>
                                    </form>

                                    <form method="POST" action="manage_donation.php?status=<?php echo urlencode($statusFilter); ?>">
                                        <input type="hidden" name="donationId" value="<?php echo (int) $donation["donationId"]; ?>">
                                        <input type="hidden" name="action" value="reject">
                                        <div class="reject-row">
                                            <div>
                                                <textarea name="adminRemark" placeholder="Reason for rejection" required></textarea>
                                            </div>
                                            <button class="btn btn-danger" type="submit">Reject</button>
                                        </div>
                                    </form>
                                </div>
                            <?php else: ?>
                                <div class="remark">
                                    This donation has already been reviewed. Donor must add a new improved donation if changes are needed.
                                </div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
<?php $stmt->close(); ?>


