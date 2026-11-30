<?php
require_once "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    if ($action === "save") {
        $found_id = (int)($_POST["found_id"] ?? 0);
        $claimant_name = trim($_POST["claimant_name"] ?? "");
        $contact = trim($_POST["contact"] ?? "");
        $explanation = trim($_POST["explanation"] ?? "");
        [$claim_photo, $upload_error] = save_uploaded_image("claim_photo");
        $stmt = $conn->prepare("SELECT status FROM found_items WHERE found_id=?");
        $stmt->bind_param("i", $found_id);
        $stmt->execute();
        $item = $stmt->get_result()->fetch_assoc();
        if ($upload_error) {
            $message = $upload_error;
        } elseif (!$item || $item["status"] !== "Available") {
            $message = "That item is not available for a new claim.";
        } elseif ($claimant_name === "" || $contact === "" || $explanation === "") {
            $message = "Please fill in all required fields.";
        } else {
            $stmt = $conn->prepare("INSERT INTO claims (found_id, claimant_name, contact, explanation, image_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issss", $found_id, $claimant_name, $contact, $explanation, $claim_photo);
            $stmt->execute();
            $message = "Claim submitted. Its status is Pending.";
        }
    } elseif ($action === "status") {
        $claim_id = (int)($_POST["claim_id"] ?? 0);
        $status = $_POST["status"] ?? "Pending";
        if (!in_array($status, ["Pending", "Approved", "Rejected"], true)) $status = "Pending";
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("SELECT found_id FROM claims WHERE claim_id=?");
            $stmt->bind_param("i", $claim_id);
            $stmt->execute();
            $claim = $stmt->get_result()->fetch_assoc();
            if ($claim) {
                $stmt = $conn->prepare("UPDATE claims SET status=? WHERE claim_id=?");
                $stmt->bind_param("si", $status, $claim_id);
                $stmt->execute();
                if ($status === "Approved") {
                    $stmt = $conn->prepare("UPDATE found_items SET status='Claimed' WHERE found_id=?");
                    $stmt->bind_param("i", $claim["found_id"]);
                    $stmt->execute();
                    $stmt = $conn->prepare("UPDATE claims SET status='Rejected' WHERE found_id=? AND claim_id<>? AND status='Pending'");
                    $stmt->bind_param("ii", $claim["found_id"], $claim_id);
                    $stmt->execute();
                } elseif ($status === "Rejected") {
                    $stmt = $conn->prepare("UPDATE found_items SET status='Available' WHERE found_id=? AND NOT EXISTS (SELECT 1 FROM claims WHERE found_id=? AND status='Approved')");
                    $stmt->bind_param("ii", $claim["found_id"], $claim["found_id"]);
                    $stmt->execute();
                }
            }
            $conn->commit();
            $message = "Claim status updated.";
        } catch (Throwable $e) {
            $conn->rollback();
            $message = "Could not update claim status. Please check the database.";
        }
    } elseif ($action === "delete") {
        $claim_id = (int)($_POST["claim_id"] ?? 0);
        $stmt = $conn->prepare("DELETE FROM claims WHERE claim_id=?");
        $stmt->bind_param("i", $claim_id);
        $stmt->execute();
        $message = "Claim deleted.";
    }
}
$found_items = $conn->query("SELECT found_id, item_name, location, status FROM found_items WHERE status='Available' ORDER BY created_at DESC");
$selected_found_id = (int)($_GET["found_id"] ?? 0);
$claims = $conn->query("SELECT c.*, f.item_name FROM claims c JOIN found_items f ON c.found_id=f.found_id ORDER BY c.claim_date DESC");
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Claims | Campus Lost & Found</title><link rel="stylesheet" href="style.css"></head>
<body><header><h1>Claim Management</h1><nav><a href="index.php">Home</a><a href="lost.php">Lost Items</a><a href="found.php">Found Items</a><a href="claims.php">Claims</a></nav></header>
<main>
<section class="panel"><h2>Submit a Claim</h2>
<?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="action" value="save">
<label>Found item *</label><select name="found_id" required><option value="">-- Select an available item --</option>
<?php while ($item = $found_items->fetch_assoc()): ?><option value="<?= (int)$item["found_id"] ?>" <?= $selected_found_id === (int)$item["found_id"] ? "selected" : "" ?>><?= e($item["item_name"]) ?> — <?= e($item["location"]) ?></option><?php endwhile; ?>
</select>
<label>Your name *</label><input name="claimant_name" required maxlength="100">
<label>Contact number *</label><input name="contact" required maxlength="30">
<label>Explain why the item belongs to you *</label><textarea name="explanation" required></textarea>
<label>Supporting photo (optional)</label><input type="file" name="claim_photo" accept="image/jpeg,image/png,image/webp"><p class="small">Upload a photo that helps verify ownership (JPG, PNG or WebP, maximum 5 MB).</p>
<button type="submit">Submit Claim</button></form>
<p class="small">This lab version does not verify identity automatically. Admin should check ownership before approving a claim.</p>
</section>
<section class="panel"><h2>All Claims</h2><div class="table-wrap"><table>
<thead><tr><th>Claim ID</th><th>Item</th><th>Claimant</th><th>Contact</th><th>Explanation</th><th>Proof Photo</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php while ($row = $claims->fetch_assoc()): ?><tr>
<td><?= (int)$row["claim_id"] ?></td><td><?= e($row["item_name"]) ?></td><td><?= e($row["claimant_name"]) ?></td><td><?= e($row["contact"]) ?></td><td><?= e($row["explanation"]) ?></td><td><?php if (!empty($row["image_path"])): ?><a href="<?= e($row["image_path"]) ?>" target="_blank" rel="noopener"><img class="claim-photo" src="<?= e($row["image_path"]) ?>" alt="Claim supporting photo"></a><?php else: ?>—<?php endif; ?></td><td><?= e($row["claim_date"]) ?></td><td><?= e($row["status"]) ?></td>
<td><form method="post"><input type="hidden" name="action" value="status"><input type="hidden" name="claim_id" value="<?= (int)$row["claim_id"] ?>"><select name="status"><option <?= $row["status"]==="Pending"?"selected":"" ?>>Pending</option><option <?= $row["status"]==="Approved"?"selected":"" ?>>Approved</option><option <?= $row["status"]==="Rejected"?"selected":"" ?>>Rejected</option></select><button type="submit">Update Status</button></form>
<form method="post" onsubmit="return confirm('Delete this claim?');"><input type="hidden" name="action" value="delete"><input type="hidden" name="claim_id" value="<?= (int)$row["claim_id"] ?>"><button class="danger" type="submit">Delete</button></form></td>
</tr><?php endwhile; ?>
</tbody></table></div></section>
</main><footer>Campus Lost &amp; Found System</footer></body></html>
