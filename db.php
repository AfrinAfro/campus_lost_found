<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = "localhost";
$username = "root";
$password = "";
$database = "campus_lost_found";
try {
    $conn = new mysqli($host, $username, $password, $database);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    exit("Database connection failed. Check XAMPP and database.sql setup.");
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

// Accept only real JPEG, PNG, or WebP images up to 5 MB.
function save_uploaded_image($field) {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return [null, null];
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK) return [null, 'Image upload failed. Please try again.'];
    if ($file['size'] > 5 * 1024 * 1024) return [null, 'Image must be 5 MB or smaller.'];
    $info = @getimagesize($file['tmp_name']);
    if (!$info) return [null, 'Please select a valid image file.'];
    $allowed = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!isset($allowed[$info[2]])) return [null, 'Only JPG, PNG, and WebP images are allowed.'];
    $directory = __DIR__ . '/uploads';
    if (!is_dir($directory) && !mkdir($directory, 0755, true)) return [null, 'Could not create the uploads folder.'];
    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$info[2]];
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) return [null, 'Could not save the uploaded image.'];
    return ['uploads/' . $filename, null];
}
function delete_uploaded_image($path) {
    if ($path && strpos($path, 'uploads/') === 0) {
        $full = __DIR__ . '/' . $path;
        if (is_file($full)) @unlink($full);
    }
}
?>
