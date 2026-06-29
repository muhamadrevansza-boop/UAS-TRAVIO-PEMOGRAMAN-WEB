<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id = $_GET['id'] ?? '';
$editing = false;
$data = [
    'id' => '',
    'name' => '',
    'img' => 'default.jpg',
    'flag' => 'default.png',
    'country' => '',
    'category' => 'Beach',
    'price' => 0,
    'rating' => 0.0,
    'description' => '',
    'duration' => '',
    'best_season' => ''
];

if ($id) {
    $id_e = mysqli_real_escape_string($conn, $id);
    $query = "SELECT * FROM destinations WHERE id = '$id_e' LIMIT 1";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);
        $editing = true;
    }
}

$page_title = ($editing ? 'Edit' : 'Add') . ' Destination';
$breadcrumb_parent = 'Admin';

$categories = ['Beach', 'Nature', 'Culture', 'City'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="../dist/img/logo.png">
    <title><?= $editing ? 'Edit' : 'Add' ?> Destination | Travio</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
    <link href="../dist/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../dist/css/nucleo-svg.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link id="pagestyle" href="../dist/css/material-dashboard.css" rel="stylesheet" />
    <link rel="stylesheet" href="../dist/css/destination-form.css">
    <style>
        .upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s;
            background: #f8f9fa;
            position: relative;
        }
        .upload-area:hover { border-color: #6c757d; }
        .upload-area input[type="file"] {
            position: absolute; inset: 0; width: 100%; height: 100%;
            opacity: 0; cursor: pointer;
        }
        .upload-area .preview-img {
            max-height: 90px;
            max-width: 100%;
            border-radius: 6px;
            object-fit: cover;
            margin-bottom: 0.4rem;
        }
        .upload-area .upload-icon { font-size: 2rem; color: #adb5bd; }
        .upload-area .upload-label { font-size: 0.82rem; color: #6c757d; margin: 0; }
        .upload-area .upload-name { font-size: 0.78rem; color: #495057; margin-top: 0.2rem; font-weight: 500; }
    </style>
</head>
<body class="g-sidenav-show bg-gray-100">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <?php include __DIR__ . '/../includes/navbar.php'; ?>
        <div class="container-fluid py-4">
            <div class="destination-form-card card shadow-sm p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <div>
                        <h3 class="mb-1"><?= $editing ? 'Edit' : 'Add' ?> Destination</h3>
                        <p class="text-secondary mb-0">Use this form to save destination data into your database.</p>
                    </div>
                    <a class="btn btn-outline-secondary btn-sm" href="destinations_manage.php">Back to List</a>
                </div>
                <form class="row g-3" method="post" action="../scripts/destination_save.php" enctype="multipart/form-data">
                    <?php if ($editing): ?>
                        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']) ?>">
                        <input type="hidden" name="img_existing" value="<?= htmlspecialchars($data['img']) ?>">
                        <input type="hidden" name="flag_existing" value="<?= htmlspecialchars($data['flag']) ?>">
                    <?php endif; ?>
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" required value="<?= htmlspecialchars($data['name']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Country</label>
                        <input type="text" class="form-control" name="country" required value="<?= htmlspecialchars($data['country']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Category</label>
                        <select class="form-control" name="category">
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category ?>" <?= $data['category'] === $category ? 'selected' : '' ?>><?= $category ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Price</label>
                        <input type="number" class="form-control" name="price" value="<?= htmlspecialchars($data['price']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Rating</label>
                        <input type="number" step="0.1" min="0" max="5" class="form-control" name="rating" value="<?= htmlspecialchars($data['rating']) ?>">
                    </div>

                    <!-- Image Upload -->
                    <div class="col-md-6">
                        <label class="form-label">Destination Image</label>
                        <div class="upload-area" id="imgUploadArea">
                            <input type="file" name="img_file" accept="image/*" id="imgFileInput" onchange="previewImage(this, 'imgPreview', 'imgFileName')">
                            <?php if ($editing && $data['img'] !== 'default.jpg'): ?>
                                <img id="imgPreview" class="preview-img" src="../dist/img/<?= htmlspecialchars($data['img']) ?>" alt="Current image">
                            <?php else: ?>
                                <div class="upload-icon">🖼️</div>
                                <img id="imgPreview" class="preview-img d-none" src="#" alt="Preview">
                            <?php endif; ?>
                            <p class="upload-label">Klik atau seret foto ke sini</p>
                            <p class="upload-name" id="imgFileName"><?= $editing ? htmlspecialchars($data['img']) : 'Belum ada file dipilih' ?></p>
                        </div>
                    </div>

                    <!-- Flag Upload -->
                    <div class="col-md-6">
                        <label class="form-label">Country Flag</label>
                        <div class="upload-area" id="flagUploadArea">
                            <input type="file" name="flag_file" accept="image/*" id="flagFileInput" onchange="previewImage(this, 'flagPreview', 'flagFileName')">
                            <?php if ($editing && $data['flag'] !== 'default.png'): ?>
                                <img id="flagPreview" class="preview-img" src="../dist/img/<?= htmlspecialchars($data['flag']) ?>" alt="Current flag" style="max-height:50px;">
                            <?php else: ?>
                                <div class="upload-icon">🏳️</div>
                                <img id="flagPreview" class="preview-img d-none" src="#" alt="Preview" style="max-height:50px;">
                            <?php endif; ?>
                            <p class="upload-label">Klik atau seret bendera ke sini</p>
                            <p class="upload-name" id="flagFileName"><?= $editing ? htmlspecialchars($data['flag']) : 'Belum ada file dipilih' ?></p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Duration</label>
                        <input type="text" class="form-control" name="duration" value="<?= htmlspecialchars($data['duration']) ?>" placeholder="e.g. 4 Days">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Best Season</label>
                        <input type="text" class="form-control" name="best_season" value="<?= htmlspecialchars($data['best_season']) ?>" placeholder="e.g. Apr – Oct">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($data['description']) ?></textarea>
                    </div>
                    <div class="col-12 d-flex gap-2 justify-content-end">
                        <button type="submit" class="btn btn-dark px-4"><?= $editing ? 'Update' : 'Create' ?></button>
                        <a class="btn btn-outline-secondary px-4" href="destinations_manage.php">Cancel</a>
                    </div>
                </form>
            </div>
            <?php include __DIR__ . '/../includes/footer.php'; ?>
        </div>
    </main>
    <script src="../dist/js/core/popper.min.js"></script>
    <script src="../dist/js/core/bootstrap.min.js"></script>
    <script src="../dist/js/material-dashboard.min.js?v=3.2.0"></script>
    <script>
        function previewImage(input, previewId, nameId) {
            const preview = document.getElementById(previewId);
            const nameEl = document.getElementById(nameId);
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                    // hide emoji icon if visible
                    const icon = preview.previousElementSibling;
                    if (icon && !icon.classList.contains('preview-img')) icon.style.display = 'none';
                };
                reader.readAsDataURL(file);
                nameEl.textContent = file.name;
            }
        }
    </script>
</body>
</html>
