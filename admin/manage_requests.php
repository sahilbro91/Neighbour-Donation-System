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
    $requestId = (int) ($_POST["requestId"] ?? 0);
    $action = $_POST["action"] ?? "";
    $adminRemark = trim($_POST["adminRemark"] ?? "");

    if ($requestId <= 0) {
        $error = "Invalid request selected.";
    } else {
        $statusStmt = $conn->prepare("SELECT status FROM request WHERE requestId = ? LIMIT 1");
        $statusStmt->bind_param("i", $requestId);
        $statusStmt->execute();
        $currentRequest = $statusStmt->get_result()->fetch_assoc();
        $statusStmt->close();

        if (!$currentRequest) {
            $error = "Request not found.";
        } elseif ($currentRequest["status"] !== "Pending") {
            $error = "This request has already been reviewed and cannot be changed again.";
        } elseif ($action === "approve") {
            $emptyRemark = "";
            $stmt = $conn->prepare("UPDATE request SET status = 'Approved', adminRemark = ? WHERE requestId = ? AND status = 'Pending'");
            $stmt->bind_param("si", $emptyRemark, $requestId);
            $stmt->execute();
            $stmt->close();

            $donationStmt = $conn->prepare("SELECT donationId FROM request WHERE requestId = ? LIMIT 1");
            $donationStmt->bind_param("i", $requestId);
            $donationStmt->execute();
            $requestDonation = $donationStmt->get_result()->fetch_assoc();
            $donationStmt->close();

            if ($requestDonation) {
                $donationId = (int) $requestDonation["donationId"];
                $stmt = $conn->prepare("UPDATE donation SET status = 'Booked' WHERE donationId = ? AND status = 'Approved'");
                $stmt->bind_param("i", $donationId);
                $stmt->execute();
                $stmt->close();

                $autoReason = "This donation has already been booked by another approved receiver.";
                $stmt = $conn->prepare("UPDATE request SET status = 'Rejected', adminRemark = ? WHERE donationId = ? AND requestId <> ? AND status = 'Pending'");
                $stmt->bind_param("sii", $autoReason, $donationId, $requestId);
                $stmt->execute();
                $stmt->close();
            }

            $message = "Request approved successfully. Donation is now booked.";
        } elseif ($action === "reject") {
            if ($adminRemark === "") {
                $error = "Please enter a rejection reason.";
            } else {
                $stmt = $conn->prepare("UPDATE request SET status = 'Rejected', adminRemark = ? WHERE requestId = ? AND status = 'Pending'");
                $stmt->bind_param("si", $adminRemark, $requestId);
                $stmt->execute();
                $stmt->close();
                $message = "Request rejected with reason.";
            }
        }
    }
}

$statusFilter = $_GET["status"] ?? "All";
$allowedFilters = ["All", "Pending", "Approved", "Rejected"];
if (!in_array($statusFilter, $allowedFilters, true)) {
    $statusFilter = "All";
}

$baseSql = "SELECT r.requestId, r.requestDate, r.status, r.adminRemark,
                   d.donationId, d.itemName, d.description, d.category, d.imageURL,
                   receiver.name AS receiverName, receiver.email AS receiverEmail, receiver.phone AS receiverPhone,
                   donor.name AS donorName, donor.email AS donorEmail
            FROM request r
            INNER JOIN donation d ON d.donationId = r.donationId
            INNER JOIN receiver ON receiver.receiverId = r.receiverId
            INNER JOIN donor ON donor.donorId = d.donorId";

if ($statusFilter === "All") {
    $stmt = $conn->prepare($baseSql . " ORDER BY r.requestDate DESC");
} else {
    $stmt = $conn->prepare($baseSql . " WHERE r.status = ? ORDER BY r.requestDate DESC");
    $stmt->bind_param("s", $statusFilter);
}
$stmt->execute();
$requests = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Requests | Neighbour Donation System</title>
        <link rel="stylesheet" href="../assets/css/admin-manage-requests.css?v=20260520-mobilepolish">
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
            <div>
                <h1>Manage Requests</h1>
                <p class="lead">Approve receiver requests or reject them with a clear reason.</p>
            </div>
            <div class="filters">
                <?php foreach ($allowedFilters as $filter): ?>
                    <a class="filter <?php echo $statusFilter === $filter ? "active" : ""; ?>" href="manage_requests.php?status=<?php echo urlencode($filter); ?>"><?php echo htmlspecialchars($filter); ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php if ($message !== ""): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
        <?php if ($error !== ""): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <?php if ($requests->num_rows === 0): ?>
            <div class="empty">No requests found for this filter.</div>
        <?php else: ?>
            <section class="grid">
                <?php while ($request = $requests->fetch_assoc()): ?>
                    <article class="card">
                        <img src="../<?php echo htmlspecialchars($request["imageURL"]); ?>" alt="<?php echo htmlspecialchars($request["itemName"]); ?>">
                        <div class="body">
                            <div class="card-top">
                                <div>
                                    <h2><?php echo htmlspecialchars($request["itemName"]); ?></h2>
                                    <p><?php echo htmlspecialchars($request["description"]); ?></p>
                                </div>
                                <span class="status <?php echo htmlspecialchars($request["status"]); ?>"><?php echo htmlspecialchars($request["status"]); ?></span>
                            </div>
                            <div class="info">
                                <div><strong>Category</strong><?php echo htmlspecialchars($request["category"]); ?></div>
                                <div><strong>Requested</strong><?php echo htmlspecialchars(date("d M Y", strtotime($request["requestDate"]))); ?></div>
                                <div><strong>Receiver</strong><?php echo htmlspecialchars($request["receiverName"]); ?></div>
                                <div><strong>Receiver Email</strong><?php echo htmlspecialchars($request["receiverEmail"]); ?></div>
                                <div><strong>Donor</strong><?php echo htmlspecialchars($request["donorName"]); ?></div>
                                <div><strong>Donor Email</strong><?php echo htmlspecialchars($request["donorEmail"]); ?></div>
                            </div>
                            <?php if ($request["status"] === "Rejected" && trim((string) $request["adminRemark"]) !== ""): ?>
                                <div class="remark"><strong>Reject Reason:</strong> <?php echo htmlspecialchars($request["adminRemark"]); ?></div>
                            <?php endif; ?>
                            <?php if ($request["status"] === "Pending"): ?>
                                <div class="actions">
                                    <form method="POST" action="manage_requests.php?status=<?php echo urlencode($statusFilter); ?>">
                                        <input type="hidden" name="requestId" value="<?php echo (int) $request["requestId"]; ?>">
                                        <input type="hidden" name="action" value="approve">
                                        <button class="btn btn-primary" type="submit">Approve Request</button>
                                    </form>
                                    <form method="POST" action="manage_requests.php?status=<?php echo urlencode($statusFilter); ?>">
                                        <input type="hidden" name="requestId" value="<?php echo (int) $request["requestId"]; ?>">
                                        <input type="hidden" name="action" value="reject">
                                        <div class="reject-row">
                                            <textarea name="adminRemark" placeholder="Reason for rejection" required></textarea>
                                            <button class="btn btn-danger" type="submit">Reject</button>
                                        </div>
                                    </form>
                                </div>
                            <?php else: ?>
                                <div class="remark locked">This request has already been reviewed and cannot be changed again.</div>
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


