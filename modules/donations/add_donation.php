<?php
session_start();
require_once __DIR__ . "/../../config/db.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["user_type"] ?? "") !== "donor") {
    header("Location: ../../login.php");
    exit;
}

$donorId = (int) $_SESSION["user_id"];
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $itemName = trim($_POST["itemName"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($itemName === "" || $category === "" || $description === "") {
        $error = "Please fill all required fields.";
    } elseif (!isset($_FILES["itemImage"]) || $_FILES["itemImage"]["error"] !== UPLOAD_ERR_OK) {
        $error = "Please upload a clear item image.";
    } else {
        $allowedTypes = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
        $tmpPath = $_FILES["itemImage"]["tmp_name"];
        $mimeType = mime_content_type($tmpPath);

        if (!isset($allowedTypes[$mimeType])) {
            $error = "Only JPG, PNG, or WEBP images are allowed.";
        } elseif ($_FILES["itemImage"]["size"] > 3 * 1024 * 1024) {
            $error = "Image size must be less than 3 MB.";
        } else {
            $uploadDir = __DIR__ . "/../../assets/uploads/donations";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = "donation_" . $donorId . "_" . time() . "." . $allowedTypes[$mimeType];
            $targetPath = $uploadDir . "/" . $fileName;
            $imageURL = "assets/uploads/donations/" . $fileName;

            if (!move_uploaded_file($tmpPath, $targetPath)) {
                $error = "Image upload failed. Please try again.";
            } else {
                $stmt = $conn->prepare("INSERT INTO donation (donorId, itemName, description, category, imageURL, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
                $stmt->bind_param("issss", $donorId, $itemName, $description, $category, $imageURL);

                if ($stmt->execute()) {
                    $stmt->close();
                    header("Location: view_donation.php?added=1");
                    exit;
                }

                $error = "Donation could not be saved. Please try again.";
                $stmt->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Donation | Neighbour Donation System</title>
        <link rel="stylesheet" href="../../assets/css/add-donation.css?v=20260520-mobilepolish">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="../../index.php">
            <img src="../../assets/images/logo.png" alt="Neighbour Donation System">
        </a>
        <a class="btn" href="../../pages/donor_dashboard.php">Back to Dashboard</a>
    </header>

    <main class="shell">
        <section class="card">
            <h1>Add Donation</h1>
            <p class="lead">Add item details and upload a real image. Your donation will be sent to admin for approval.</p>

            <?php if ($error !== ""): ?>
                <div class="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="add_donation.php" enctype="multipart/form-data">
                <div class="form-grid">
                    <div>
                        <label for="itemName">Item Name</label>
                        <input id="itemName" name="itemName" value="<?php echo htmlspecialchars($_POST["itemName"] ?? ""); ?>" placeholder="Books, clothes, utensils" required>
                    </div>
                    <div>
                        <label for="category">Category</label>
                        <select id="category" name="category" required>
                            <?php $selectedCategory = $_POST["category"] ?? ""; ?>
                            <option value="">Select category</option>
                            <?php foreach (["Clothes", "Books", "Food", "Furniture", "Electronics", "Toys", "Other"] as $category): ?>
                                <option value="<?php echo $category; ?>" <?php echo $selectedCategory === $category ? "selected" : ""; ?>><?php echo $category; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field-full">
                        <label for="itemImage">Item Image</label>
                        <input id="itemImage" type="file" name="itemImage" accept="image/jpeg,image/png,image/webp" required>
                    </div>
                    <div class="field-full">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" placeholder="Describe item condition, quantity and pickup details." required><?php echo htmlspecialchars($_POST["description"] ?? ""); ?></textarea>
                    </div>
                </div>
                <div class="actions">
                    <a class="btn" href="../../pages/donor_dashboard.php">Cancel</a>
                    <button class="btn btn-primary" type="submit">Submit Donation</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>


