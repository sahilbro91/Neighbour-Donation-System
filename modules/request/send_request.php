<?php
session_start();
require_once __DIR__ . "/../../config/db.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["user_type"] ?? "") !== "receiver") {
    header("Location: ../../login.php");
    exit;
}

$receiverId = (int) $_SESSION["user_id"];
$donationId = (int) ($_POST["donationId"] ?? 0);

if ($donationId <= 0) {
    header("Location: ../../pages/reciever_dashboard.php?error=" . urlencode("Invalid donation selected."));
    exit;
}

$stmt = $conn->prepare("SELECT donationId FROM donation WHERE donationId = ? AND status = 'Approved' LIMIT 1");
$stmt->bind_param("i", $donationId);
$stmt->execute();
$donation = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$donation) {
    header("Location: ../../pages/reciever_dashboard.php?error=" . urlencode("This donation is not available for request."));
    exit;
}

$stmt = $conn->prepare("SELECT requestId FROM request WHERE donationId = ? AND receiverId = ? LIMIT 1");
$stmt->bind_param("ii", $donationId, $receiverId);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($existing) {
    header("Location: ../../pages/reciever_dashboard.php?error=" . urlencode("You have already requested this donation."));
    exit;
}

$emptyRemark = "";
$stmt = $conn->prepare("INSERT INTO request (donationId, receiverId, status, adminRemark) VALUES (?, ?, 'Pending', ?)");
$stmt->bind_param("iis", $donationId, $receiverId, $emptyRemark);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: ../../pages/reciever_dashboard.php?message=" . urlencode("Request sent successfully. Please wait for admin approval."));
    exit;
}

$stmt->close();
header("Location: ../../pages/reciever_dashboard.php?error=" . urlencode("Request could not be sent. Please try again."));
exit;
?>
