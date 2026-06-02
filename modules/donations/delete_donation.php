<?php
session_start();
require_once __DIR__ . "/../../config/db.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["user_type"] ?? "") !== "donor") {
    header("Location: ../../login.php");
    exit;
}

$donorId = (int) $_SESSION["user_id"];
$donationId = (int) ($_GET["id"] ?? 0);

if ($donationId > 0) {
    $stmt = $conn->prepare("SELECT imageURL FROM donation WHERE donationId = ? AND donorId = ? LIMIT 1");
    $stmt->bind_param("ii", $donationId, $donorId);
    $stmt->execute();
    $donation = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($donation) {
        $stmt = $conn->prepare("DELETE FROM donation WHERE donationId = ? AND donorId = ?");
        $stmt->bind_param("ii", $donationId, $donorId);
        $stmt->execute();
        $stmt->close();

        $imagePath = __DIR__ . "/../../" . $donation["imageURL"];
        if (is_file($imagePath)) {
            unlink($imagePath);
        }
    }
}

header("Location: view_donation.php?deleted=1");
exit;
?>
