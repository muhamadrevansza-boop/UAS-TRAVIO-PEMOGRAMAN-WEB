<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id          = trim($_POST['id'] ?? '');
$name        = trim($_POST['name'] ?? '');
$country     = trim($_POST['country'] ?? '');
$category    = trim($_POST['category'] ?? 'Beach');
$price       = (int)($_POST['price'] ?? 0);
$rating      = (float)($_POST['rating'] ?? 0.0);
$duration    = trim($_POST['duration'] ?? '');
$best_season = trim($_POST['best_season'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($name === '' || $country === '') {
    header('Location: ../pages/destination_form.php?error=missing');
    exit;
}

// ---------- Handle file uploads ----------
$upload_dir = __DIR__ . '/../dist/img/';

function handle_upload($file_key, $existing_val, $upload_dir) {
    if (!isset($_FILES[$file_key]) || $_FILES[$file_key]['error'] !== UPLOAD_ERR_OK) {
        // No new file — keep existing
        return $existing_val;
    }
    $tmp  = $_FILES[$file_key]['tmp_name'];
    $orig = basename($_FILES[$file_key]['name']);
    // Sanitize filename
    $safe = preg_replace('/[^a-zA-Z0-9_.\-]/', '_', $orig);
    // Avoid collision
    if (file_exists($upload_dir . $safe)) {
        $safe = time() . '_' . $safe;
    }
    if (move_uploaded_file($tmp, $upload_dir . $safe)) {
        return $safe;
    }
    return $existing_val;
}

$img_existing  = trim($_POST['img_existing'] ?? 'default.jpg');
$flag_existing = trim($_POST['flag_existing'] ?? 'default.png');

$img  = handle_upload('img_file',  $img_existing,  $upload_dir);
$flag = handle_upload('flag_file', $flag_existing, $upload_dir);
// -----------------------------------------

$name_e        = mysqli_real_escape_string($conn, $name);
$country_e     = mysqli_real_escape_string($conn, $country);
$category_e    = mysqli_real_escape_string($conn, $category);
$img_e         = mysqli_real_escape_string($conn, $img);
$flag_e        = mysqli_real_escape_string($conn, $flag);
$duration_e    = mysqli_real_escape_string($conn, $duration);
$best_season_e = mysqli_real_escape_string($conn, $best_season);
$description_e = mysqli_real_escape_string($conn, $description);

if ($id !== '') {
    $id_e  = mysqli_real_escape_string($conn, $id);
    $query = "UPDATE destinations SET name='$name_e', country='$country_e', category='$category_e', price=$price, rating=$rating, img='$img_e', flag='$flag_e', duration='$duration_e', best_season='$best_season_e', description='$description_e', updated_at = CURRENT_TIMESTAMP() WHERE id = '$id_e'";
    mysqli_query($conn, $query);
} else {
    $result    = mysqli_query($conn, "SELECT id FROM destinations");
    $maxNumber = 0;
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            if (preg_match('/(\d+)$/', $row['id'], $matches)) {
                $maxNumber = max($maxNumber, intval($matches[1]));
            }
        }
    }
    $newId   = 'D' . str_pad($maxNumber + 1, 2, '0', STR_PAD_LEFT);
    $newId_e = mysqli_real_escape_string($conn, $newId);
    $query   = "INSERT INTO destinations (id, name, img, flag, country, category, price, rating, description, duration, best_season, created_at, updated_at) VALUES ('{$newId_e}', '$name_e', '$img_e', '$flag_e', '$country_e', '$category_e', $price, $rating, '$description_e', '$duration_e', '$best_season_e', CURRENT_TIMESTAMP(), CURRENT_TIMESTAMP())";
    mysqli_query($conn, $query);
}

header('Location: ../pages/destinations_manage.php');
exit;
?>
