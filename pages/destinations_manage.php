<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$page_title = 'Manage Destinations';
$breadcrumb_parent = 'Admin';

$query = "SELECT * FROM destinations ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="../dist/img/logo.png">
    <title>Manage Destinations | Travio</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
    <link href="../dist/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../dist/css/nucleo-svg.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link id="pagestyle" href="../dist/css/material-dashboard.css" rel="stylesheet" />
    <style>
        .manage-card { max-width: 1200px; margin: 0 auto; }
        .manage-header { display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; }
        .manage-table th, .manage-table td { vertical-align: middle; }
        .action-form { display: inline-block; margin: 0; }
    </style>
</head>
<body class="g-sidenav-show bg-gray-100">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <?php include __DIR__ . '/../includes/navbar.php'; ?>
        <div class="container-fluid py-4">
            <div class="manage-card card shadow-sm p-4 mb-4">
                <div class="manage-header mb-3">
                    <div>
                        <h3 class="mb-1">Manage Destinations</h3>
                        <p class="text-secondary mb-0">Create, update, and delete destination entries from the database.</p>
                    </div>
                    <a href="destination_form.php" class="btn btn-dark btn-sm">+ Add Destination</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover manage-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Country</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Rating</th>
                                <th>Updated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['id']) ?></td>
                                        <td><?= htmlspecialchars($row['name']) ?></td>
                                        <td><?= htmlspecialchars($row['country']) ?></td>
                                        <td><?= htmlspecialchars($row['category']) ?></td>
                                        <td>$<?= number_format($row['price']) ?></td>
                                        <td><?= htmlspecialchars($row['rating']) ?></td>
                                        <td><?= htmlspecialchars($row['updated_at']) ?></td>
                                        <td>
                                            <a class="btn btn-sm btn-primary" href="destination_form.php?id=<?= urlencode($row['id']) ?>">Edit</a>
                                            <form class="action-form" method="post" action="../scripts/destination_delete.php" onsubmit="return confirm('Delete this destination?');">
                                                <input type="hidden" name="id" value="<?= htmlspecialchars($row['id']) ?>">
                                                <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="8" class="text-center text-secondary">No destinations found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php include __DIR__ . '/../includes/footer.php'; ?>
        </div>
    </main>
</body>
</html>
