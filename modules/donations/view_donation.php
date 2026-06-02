<?php
session_start();
require_once __DIR__ . "/../../config/db.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["user_type"] ?? "") !== "donor") {
    header("Location: ../../login.php");
    exit;
}

$donorId = (int) $_SESSION["user_id"];
$message = isset($_GET["added"]) ? "Donation submitted successfully. It is now pending admin approval." : "";
$deleted = isset($_GET["deleted"]) ? "Donation deleted successfully." : "";

$stmt = $conn->prepare("SELECT donationId, itemName, description, category, imageURL, postDate, status, adminRemark FROM donation WHERE donorId = ? ORDER BY postDate DESC");
$stmt->bind_param("i", $donorId);
$stmt->execute();
$donations = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Donations | Neighbour Donation System</title>
        <link rel="stylesheet" href="../../assets/css/view-donation.css?v=20260520-mobilepolish">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="../../index.php">
            <img src="../../assets/images/logo.png" alt="Neighbour Donation System">
        </a>
        <div class="top-actions">
            <a class="btn" href="../../pages/donor_dashboard.php">Dashboard</a>
            <a class="btn btn-primary" href="add_donation.php">Add Donation</a>
        </div>
    </header>

    <main class="shell">
        <div class="page-head">
            <div>
                <h1>My Donations</h1>
                <p class="lead">Track your submitted items and their approval status.</p>
            </div>
        </div>

        <?php if ($message !== ""): ?><div class="alert"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
        <?php if ($deleted !== ""): ?><div class="alert"><?php echo htmlspecialchars($deleted); ?></div><?php endif; ?>

        <?php if ($donations->num_rows === 0): ?>
            <div class="empty">No donations found. Add a donation to begin.</div>
        <?php else: ?>
            <section class="grid" aria-label="Donation list">
                <?php while ($donation = $donations->fetch_assoc()): ?>
                    <article class="card">
                        <img src="../../<?php echo htmlspecialchars($donation["imageURL"]); ?>" alt="<?php echo htmlspecialchars($donation["itemName"]); ?>">
                        <div class="body">
                            <h2><?php echo htmlspecialchars($donation["itemName"]); ?></h2>
                            <p><?php echo htmlspecialchars($donation["description"]); ?></p>
                            <div class="meta">
                                <span><?php echo htmlspecialchars($donation["category"]); ?></span>
                                <span class="status <?php echo htmlspecialchars($donation["status"]); ?>"><?php echo htmlspecialchars($donation["status"]); ?></span>
                            </div>
                            <?php if ($donation["status"] === "Rejected" && trim((string) $donation["adminRemark"]) !== ""): ?>
                                <div class="remark"><strong>Reject Reason:</strong> <?php echo htmlspecialchars($donation["adminRemark"]); ?></div>
                            <?php endif; ?>
                            <div class="card-actions">
                                <a class="btn btn-danger js-confirm-delete" href="delete_donation.php?id=<?php echo (int) $donation["donationId"]; ?>" data-confirm-message="Delete this donation?">Delete</a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </section>
        <?php endif; ?>
    </main>
    <script src="../../assets/js/view-donation.js"></script>
</body>
</html>
<?php $stmt->close(); ?>


