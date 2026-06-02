<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["user_type"] ?? "") !== "receiver") {
    header("Location: ../login.php");
    exit;
}

$receiverId = (int) $_SESSION["user_id"];
$receiverName = $_SESSION["user_name"] ?? "Receiver";
$search = trim($_GET["search"] ?? "");
$category = trim($_GET["category"] ?? "");
$message = $_GET["message"] ?? "";
$error = $_GET["error"] ?? "";

$categories = [];
$categoryResult = $conn->query("SELECT DISTINCT category FROM donation WHERE status = 'Approved' ORDER BY category");
while ($row = $categoryResult->fetch_assoc()) {
    $categories[] = $row["category"];
}

$sql = "SELECT d.donationId, d.itemName, d.description, d.category, d.imageURL, d.postDate,
               donor.name AS donorName,
               donor.address AS donorAddress,
               r.requestId AS existingRequestId,
               r.status AS requestStatus
        FROM donation d
        INNER JOIN donor ON donor.donorId = d.donorId
        LEFT JOIN request r ON r.donationId = d.donationId AND r.receiverId = ?
        WHERE d.status = 'Approved'";
$params = [$receiverId];
$types = "i";

if ($search !== "") {
    $searchWords = preg_split("/\s+/", strtolower($search), -1, PREG_SPLIT_NO_EMPTY);
    foreach ($searchWords as $word) {
        $sql .= " AND (LOWER(d.itemName) LIKE ? OR LOWER(d.description) LIKE ? OR LOWER(d.category) LIKE ?)";
        $like = "%" . $word . "%";
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $types .= "sss";
    }
}

if ($category !== "") {
    $sql .= " AND LOWER(d.category) = ?";
    $params[] = strtolower($category);
    $types .= "s";
}

$sql .= " ORDER BY d.postDate DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$donations = $stmt->get_result();

$historyStmt = $conn->prepare(
    "SELECT r.requestId, r.requestDate, r.status, r.adminRemark,
            d.itemName, d.category, d.imageURL,
            donor.name AS donorName, donor.phone AS donorPhone, donor.address AS donorAddress
     FROM request r
     INNER JOIN donation d ON d.donationId = r.donationId
     INNER JOIN donor ON donor.donorId = d.donorId
     WHERE r.receiverId = ?
     ORDER BY r.requestDate DESC"
);
$historyStmt->bind_param("i", $receiverId);
$historyStmt->execute();
$requestHistory = $historyStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receiver Dashboard | Neighbour Donation System</title>
        <link rel="stylesheet" href="../assets/css/receiver-dashboard.css?v=20260520-mobilepolish">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="../index.php">
            <img src="../assets/images/logo.png" alt="Neighbour Donation System">
        </a>
        <div class="top-actions">
            <span class="pill">Welcome, <?php echo htmlspecialchars($receiverName); ?></span>
            <a class="btn" href="profile.php?role=receiver">Profile</a>
            <a class="btn" href="../auth/logout.php">Logout</a>
        </div>
    </header>

    <main class="shell">
        <section class="hero">
            <h1>Receiver Dashboard</h1>
            <p>Browse approved donations from your community and send requests for items you genuinely need.</p>
            <?php if ($message !== ""): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
            <?php if ($error !== ""): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        </section>

        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2>Available Donations</h2>
                    <p>Only admin-approved items appear here.</p>
                </div>
            </div>

            <form class="filters" method="GET" action="reciever_dashboard.php">
                <input type="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search items or description">
                <select name="category">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category === $cat ? "selected" : ""; ?>><?php echo htmlspecialchars($cat); ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-primary" type="submit">Search</button>
            </form>

            <?php if ($donations->num_rows === 0): ?>
                <div class="empty">No approved donations found right now.</div>
            <?php else: ?>
                <div class="grid">
                    <?php while ($donation = $donations->fetch_assoc()): ?>
                        <article class="card">
                            <img src="../<?php echo htmlspecialchars($donation["imageURL"]); ?>" alt="<?php echo htmlspecialchars($donation["itemName"]); ?>">
                            <div class="body">
                                <div class="meta">
                                    <span class="tag"><?php echo htmlspecialchars($donation["category"]); ?></span>
                                    <span><?php echo htmlspecialchars(date("d M Y", strtotime($donation["postDate"]))); ?></span>
                                </div>
                                <h3><?php echo htmlspecialchars($donation["itemName"]); ?></h3>
                                <p><?php echo htmlspecialchars($donation["description"]); ?></p>
                                <p><strong>Donor:</strong> <?php echo htmlspecialchars($donation["donorName"]); ?></p>
                                <?php if ($donation["existingRequestId"]): ?>
                                    <span class="btn btn-disabled">Requested: <?php echo htmlspecialchars($donation["requestStatus"]); ?></span>
                                <?php else: ?>
                                    <form method="POST" action="../modules/request/send_request.php">
                                        <input type="hidden" name="donationId" value="<?php echo (int) $donation["donationId"]; ?>">
                                        <button class="btn btn-primary" type="submit">Send Request</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2>My Request History</h2>
                    <p>Track status updates from the admin.</p>
                </div>
            </div>

            <?php if ($requestHistory->num_rows === 0): ?>
                <div class="empty">You have not sent any requests yet.</div>
            <?php else: ?>
                <div class="history">
                    <?php while ($request = $requestHistory->fetch_assoc()): ?>
                        <article class="history-row">
                            <img src="../<?php echo htmlspecialchars($request["imageURL"]); ?>" alt="<?php echo htmlspecialchars($request["itemName"]); ?>">
                            <div>
                                <h3><?php echo htmlspecialchars($request["itemName"]); ?></h3>
                                <p><?php echo htmlspecialchars($request["category"]); ?> - Requested on <?php echo htmlspecialchars(date("d M Y", strtotime($request["requestDate"]))); ?></p>
                                <?php if ($request["status"] === "Approved"): ?>
                                    <div class="contact-box">
                                        <strong>Donor Contact:</strong><br>
                                        <?php echo htmlspecialchars($request["donorName"]); ?><br>
                                        Phone: <?php echo htmlspecialchars($request["donorPhone"]); ?><br>
                                        Address: <?php echo htmlspecialchars($request["donorAddress"]); ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ($request["status"] === "Rejected" && trim((string) $request["adminRemark"]) !== ""): ?>
                                    <div class="remark"><strong>Reason:</strong> <?php echo htmlspecialchars($request["adminRemark"]); ?></div>
                                <?php endif; ?>
                            </div>
                            <span class="status <?php echo htmlspecialchars($request["status"]); ?>"><?php echo htmlspecialchars($request["status"]); ?></span>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
<?php
$stmt->close();
$historyStmt->close();
?>


