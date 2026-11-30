<?php
require_once "db.php";
$message = ""; $edit = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    if ($action === "save" || $action === "update") {
        $item_name = trim($_POST["item_name"] ?? ""); $description = trim($_POST["description"] ?? "");
        $location = trim($_POST["location"] ?? ""); $lost_date = $_POST["lost_date"] ?? ""; $contact = trim($_POST["contact"] ?? "");
        [$new_image, $upload_error] = save_uploaded_image('item_photo');
        if ($item_name === "" || $location === "" || $lost_date === "" || $contact === "") $message = "Please fill in all required fields.";
        elseif ($upload_error) $message = $upload_error;
        elseif ($action === "save") {
            $stmt = $conn->prepare("INSERT INTO lost_items (item_name, description, location, lost_date, contact, image_path) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $item_name, $description, $location, $lost_date, $contact, $new_image); $stmt->execute(); $message = "Lost item report added successfully.";
        } else {
            $lost_id = (int)($_POST["lost_id"] ?? 0); $stmt = $conn->prepare("SELECT image_path FROM lost_items WHERE lost_id=?"); $stmt->bind_param("i", $lost_id); $stmt->execute(); $old = $stmt->get_result()->fetch_assoc();
            if ($new_image) { $stmt = $conn->prepare("UPDATE lost_items SET item_name=?, description=?, location=?, lost_date=?, contact=?, image_path=? WHERE lost_id=?"); $stmt->bind_param("ssssssi", $item_name, $description, $location, $lost_date, $contact, $new_image, $lost_id); }
            else { $stmt = $conn->prepare("UPDATE lost_items SET item_name=?, description=?, location=?, lost_date=?, contact=? WHERE lost_id=?"); $stmt->bind_param("sssssi", $item_name, $description, $location, $lost_date, $contact, $lost_id); }
            $stmt->execute(); if ($new_image && $old) delete_uploaded_image($old['image_path']); $message = "Lost item report updated.";
        }
    } elseif ($action === "delete") {
        $lost_id = (int)($_POST["lost_id"] ?? 0); $stmt = $conn->prepare("SELECT image_path FROM lost_items WHERE lost_id=?"); $stmt->bind_param("i", $lost_id); $stmt->execute(); $old = $stmt->get_result()->fetch_assoc();
        $stmt = $conn->prepare("DELETE FROM lost_items WHERE lost_id=?"); $stmt->bind_param("i", $lost_id); $stmt->execute(); if ($old) delete_uploaded_image($old['image_path']); $message = "Lost item report deleted.";
    }
}
if (isset($_GET["edit"])) { $lost_id = (int)$_GET["edit"]; $stmt = $conn->prepare("SELECT * FROM lost_items WHERE lost_id=?"); $stmt->bind_param("i", $lost_id); $stmt->execute(); $edit = $stmt->get_result()->fetch_assoc(); }
$items = $conn->query("SELECT * FROM lost_items ORDER BY created_at DESC");
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Lost Items | Campus Lost & Found</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Lost Item Management</h1><nav><a href="index.php">Home</a><a href="lost.php">Lost Items</a><a href="found.php">Found Items</a><a href="claims.php">Claims</a></nav></header><main>
<section class="panel"><h2><?= $edit ? "Edit Lost Item" : "Report a Lost Item" ?></h2><?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="action" value="<?= $edit ? "update" : "save" ?>"><?php if ($edit): ?><input type="hidden" name="lost_id" value="<?= (int)$edit["lost_id"] ?>"><?php endif; ?>
<label>Item name *</label><input name="item_name" required maxlength="100" value="<?= e($edit["item_name"] ?? "") ?>"><label>Description</label><textarea name="description"><?= e($edit["description"] ?? "") ?></textarea>
<label>Lost location *</label><input name="location" required maxlength="150" value="<?= e($edit["location"] ?? "") ?>"><label>Lost date *</label><input type="date" name="lost_date" required value="<?= e($edit["lost_date"] ?? "") ?>"><label>Contact number *</label><input name="contact" required maxlength="30" value="<?= e($edit["contact"] ?? "") ?>">
<label>Item photo (optional)</label><input type="file" name="item_photo" accept="image/jpeg,image/png,image/webp"><p class="small">JPG, PNG or WebP · Maximum 5 MB<?= $edit ? ' · Leave empty to keep the current photo' : '' ?></p><?php if (!empty($edit['image_path'])): ?><img class="item-photo-preview" src="<?= e($edit['image_path']) ?>" alt="Current item photo"><?php endif; ?>
<button type="submit"><?= $edit ? "Update Report" : "Add Lost Report" ?></button><?php if ($edit): ?> <a class="button secondary" href="lost.php">Cancel</a><?php endif; ?></form></section>
<section class="panel"><h2>All Lost Item Reports</h2><div class="item-grid"><?php while ($row = $items->fetch_assoc()): ?><article class="item-card"><?php if ($row['image_path']): ?><img class="item-photo" src="<?= e($row['image_path']) ?>" alt="Photo of <?= e($row['item_name']) ?>"><?php else: ?><div class="photo-placeholder">No photo uploaded</div><?php endif; ?><div class="item-content"><h3><?= e($row['item_name']) ?></h3><p><?= e($row['description']) ?></p><p><strong>Location:</strong> <?= e($row['location']) ?></p><p><strong>Lost date:</strong> <?= e($row['lost_date']) ?></p><p><strong>Contact:</strong> <?= e($row['contact']) ?></p><a href="lost.php?edit=<?= (int)$row['lost_id'] ?>">Edit</a><form class="inline-form" method="post" onsubmit="return confirm('Delete this report?');"><input type="hidden" name="action" value="delete"><input type="hidden" name="lost_id" value="<?= (int)$row['lost_id'] ?>"><button class="danger" type="submit">Delete</button></form></div></article><?php endwhile; ?></div></section>
</main><footer>Campus Lost &amp; Found System</footer></body></html>
