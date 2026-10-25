<?php
require_once "db.php";
$message = "";
$edit = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $item_name = trim($_POST["item_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $lost_date = $_POST["lost_date"] ?? "";
    $contact = trim($_POST["contact"] ?? "");

    if ($action === "save" || $action === "update") {
        if ($item_name === "" || $location === "" || $lost_date === "" || $contact === "") {
            $message = "Please fill in all required fields.";
        } else {
            if ($action === "save") {
                $stmt = $conn->prepare("INSERT INTO lost_items (item_name, description, location, lost_date, contact) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $item_name, $description, $location, $lost_date, $contact);
                $stmt->execute();
                $message = "Lost item report added successfully.";
            } else {
                $lost_id = (int)($_POST["lost_id"] ?? 0);
                $stmt = $conn->prepare("UPDATE lost_items SET item_name=?, description=?, location=?, lost_date=?, contact=? WHERE lost_id=?");
                $stmt->bind_param("sssssi", $item_name, $description, $location, $lost_date, $contact, $lost_id);
                $stmt->execute();
                $message = "Lost item report updated.";
            }
        }
    } elseif ($action === "delete") {
        $lost_id = (int)($_POST["lost_id"] ?? 0);
        $stmt = $conn->prepare("DELETE FROM lost_items WHERE lost_id=?");
        $stmt->bind_param("i", $lost_id);
        $stmt->execute();
        $message = "Lost item report deleted.";
    }
}

if (isset($_GET["edit"])) {
    $lost_id = (int)$_GET["edit"];
    $stmt = $conn->prepare("SELECT * FROM lost_items WHERE lost_id=?");
    $stmt->bind_param("i", $lost_id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}
$items = $conn->query("SELECT * FROM lost_items ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lost Items | Campus Lost & Found</title><link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Lost Item Management</h1><nav><a href="index.php">Home</a><a href="lost.php">Lost Items</a><a href="found.php">Found Items</a><a href="claims.php">Claims</a></nav></header>
<main>
<section class="panel">
<h2><?= $edit ? "Edit Lost Item" : "Report a Lost Item" ?></h2>
<?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="action" value="<?= $edit ? "update" : "save" ?>">
<?php if ($edit): ?><input type="hidden" name="lost_id" value="<?= (int)$edit["lost_id"] ?>"><?php endif; ?>
<label>Item name *</label><input name="item_name" required maxlength="100" value="<?= e($edit["item_name"] ?? "") ?>">
<label>Description</label><textarea name="description"><?= e($edit["description"] ?? "") ?></textarea>
<label>Lost location *</label><input name="location" required maxlength="150" value="<?= e($edit["location"] ?? "") ?>">
<label>Lost date *</label><input type="date" name="lost_date" required value="<?= e($edit["lost_date"] ?? "") ?>">
<label>Contact number *</label><input name="contact" required maxlength="30" value="<?= e($edit["contact"] ?? "") ?>">
<button type="submit"><?= $edit ? "Update Report" : "Add Lost Report" ?></button>
<?php if ($edit): ?> <a class="button secondary" href="lost.php">Cancel</a><?php endif; ?>
</form>
</section>
<section class="panel">
<h2>All Lost Item Reports</h2><div class="table-wrap"><table>
<thead><tr><th>ID</th><th>Item</th><th>Description</th><th>Location</th><th>Date</th><th>Contact</th><th>Actions</th></tr></thead><tbody>
<?php while ($row = $items->fetch_assoc()): ?>
<tr>
<td><?= (int)$row["lost_id"] ?></td><td><?= e($row["item_name"]) ?></td><td><?= e($row["description"]) ?></td><td><?= e($row["location"]) ?></td><td><?= e($row["lost_date"]) ?></td><td><?= e($row["contact"]) ?></td>
<td><a href="lost.php?edit=<?= (int)$row["lost_id"] ?>">Edit</a>
<form class="inline-form" method="post" onsubmit="return confirm('Delete this report?');"><input type="hidden" name="action" value="delete"><input type="hidden" name="lost_id" value="<?= (int)$row["lost_id"] ?>"><button class="danger" type="submit">Delete</button></form></td>
</tr>
<?php endwhile; ?>
</tbody></table></div>
</section>
</main><footer>Campus Lost &amp; Found System</footer></body></html>
