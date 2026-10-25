<?php
require_once "db.php";
$message = "";
$edit = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    if ($action === "save" || $action === "update") {
        $item_name = trim($_POST["item_name"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $location = trim($_POST["location"] ?? "");
        $found_date = $_POST["found_date"] ?? "";
        $contact = trim($_POST["contact"] ?? "");
        if ($item_name === "" || $location === "" || $found_date === "" || $contact === "") {
            $message = "Please fill in all required fields.";
        } elseif ($action === "save") {
            $stmt = $conn->prepare("INSERT INTO found_items (item_name, description, location, found_date, contact) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $item_name, $description, $location, $found_date, $contact);
            $stmt->execute();
            $message = "Found item added successfully.";
        } else {
            $found_id = (int)($_POST["found_id"] ?? 0);
            $stmt = $conn->prepare("UPDATE found_items SET item_name=?, description=?, location=?, found_date=?, contact=? WHERE found_id=?");
            $stmt->bind_param("sssssi", $item_name, $description, $location, $found_date, $contact, $found_id);
            $stmt->execute();
            $message = "Found item updated.";
        }
    } elseif ($action === "delete") {
        $found_id = (int)($_POST["found_id"] ?? 0);
        $stmt = $conn->prepare("DELETE FROM found_items WHERE found_id=?");
        $stmt->bind_param("i", $found_id);
        $stmt->execute();
        $message = "Found item deleted. Related claims are also removed.";
    } elseif ($action === "status") {
        $found_id = (int)($_POST["found_id"] ?? 0);
        $status = $_POST["status"] ?? "Available";
        if (!in_array($status, ["Available", "Claimed"], true)) $status = "Available";
        $stmt = $conn->prepare("UPDATE found_items SET status=? WHERE found_id=?");
        $stmt->bind_param("si", $status, $found_id);
        $stmt->execute();
        $message = "Item status updated.";
    }
}
if (isset($_GET["edit"])) {
    $found_id = (int)$_GET["edit"];
    $stmt = $conn->prepare("SELECT * FROM found_items WHERE found_id=?");
    $stmt->bind_param("i", $found_id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}
$items = $conn->query("SELECT * FROM found_items ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Found Items | Campus Lost & Found</title><link rel="stylesheet" href="style.css"></head>
<body><header><h1>Found Item Management</h1><nav><a href="index.php">Home</a><a href="lost.php">Lost Items</a><a href="found.php">Found Items</a><a href="claims.php">Claims</a></nav></header>
<main>
<section class="panel"><h2><?= $edit ? "Edit Found Item" : "Report a Found Item" ?></h2>
<?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="action" value="<?= $edit ? "update" : "save" ?>">
<?php if ($edit): ?><input type="hidden" name="found_id" value="<?= (int)$edit["found_id"] ?>"><?php endif; ?>
<label>Item name *</label><input name="item_name" required maxlength="100" value="<?= e($edit["item_name"] ?? "") ?>">
<label>Description</label><textarea name="description"><?= e($edit["description"] ?? "") ?></textarea>
<label>Found location *</label><input name="location" required maxlength="150" value="<?= e($edit["location"] ?? "") ?>">
<label>Found date *</label><input type="date" name="found_date" required value="<?= e($edit["found_date"] ?? "") ?>">
<label>Contact number *</label><input name="contact" required maxlength="30" value="<?= e($edit["contact"] ?? "") ?>">
<button type="submit"><?= $edit ? "Update Item" : "Add Found Item" ?></button>
<?php if ($edit): ?> <a class="button secondary" href="found.php">Cancel</a><?php endif; ?>
</form></section>
<section class="panel"><h2>All Found Items</h2><div class="table-wrap"><table>
<thead><tr><th>ID</th><th>Item</th><th>Description</th><th>Location</th><th>Date</th><th>Contact</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php while ($row = $items->fetch_assoc()): ?><tr>
<td><?= (int)$row["found_id"] ?></td><td><?= e($row["item_name"]) ?></td><td><?= e($row["description"]) ?></td><td><?= e($row["location"]) ?></td><td><?= e($row["found_date"]) ?></td><td><?= e($row["contact"]) ?></td><td><?= e($row["status"]) ?></td>
<td><a href="found.php?edit=<?= (int)$row["found_id"] ?>">Edit</a>
<form class="inline-form" method="post"><input type="hidden" name="action" value="status"><input type="hidden" name="found_id" value="<?= (int)$row["found_id"] ?>"><input type="hidden" name="status" value="<?= $row["status"] === "Available" ? "Claimed" : "Available" ?>"><button type="submit"><?= $row["status"] === "Available" ? "Mark Claimed" : "Mark Available" ?></button></form>
<form class="inline-form" method="post" onsubmit="return confirm('Delete this item? Related claims will also be deleted.');"><input type="hidden" name="action" value="delete"><input type="hidden" name="found_id" value="<?= (int)$row["found_id"] ?>"><button class="danger" type="submit">Delete</button></form></td>
</tr><?php endwhile; ?>
</tbody></table></div></section></main><footer>Campus Lost &amp; Found System</footer></body></html>
