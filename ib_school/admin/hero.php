<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
check_login();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $subtitle = $_POST['subtitle'];
    $display_order = $_POST['display_order'];
    $image_url = $_POST['image_url'];

    // Handle image upload if needed, but for now we use image_url for simplicity

    if ($id) {
        $stmt = $pdo->prepare("UPDATE hero_slides SET title = ?, subtitle = ?, image_url = ?, display_order = ? WHERE id = ?");
        $stmt->execute([$title, $subtitle, $image_url, $display_order, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO hero_slides (title, subtitle, image_url, display_order) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $subtitle, $image_url, $display_order]);
    }
    redirect('hero.php');
}

if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM hero_slides WHERE id = ?");
    $stmt->execute([$id]);
    redirect('hero.php');
}

$slides = get_hero_slides();
$current_slide = null;
if ($id && $action === 'edit') {
    $stmt = $pdo->prepare("SELECT * FROM hero_slides WHERE id = ?");
    $stmt->execute([$id]);
    $current_slide = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Hero Slides</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">IB School Admin</a>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </nav>
    <div class="container pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Hero Slides</h1>
            <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <?php if ($action === 'add' || $action === 'edit'): ?>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h3><?php echo $id ? 'Edit' : 'Add'; ?> Slide</h3>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Title (HTML allowed)</label>
                            <input type="text" name="title" class="form-control" value="<?php echo $current_slide ? sanitize($current_slide['title']) : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subtitle (HTML allowed)</label>
                            <input type="text" name="subtitle" class="form-control" value="<?php echo $current_slide ? sanitize($current_slide['subtitle']) : ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image URL</label>
                            <input type="text" name="image_url" class="form-control" value="<?php echo $current_slide ? sanitize($current_slide['image_url']) : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Display Order</label>
                            <input type="number" name="display_order" class="form-control" value="<?php echo $current_slide ? $current_slide['display_order'] : '0'; ?>">
                        </div>
                        <button type="submit" class="btn btn-success">Save Slide</button>
                        <a href="hero.php" class="btn btn-link text-decoration-none">Cancel</a>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>Slides List</h3>
                    <a href="hero.php?action=add" class="btn btn-primary btn-sm">Add New Slide</a>
                </div>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($slides as $slide): ?>
                            <tr>
                                <td><?php echo $slide['display_order']; ?></td>
                                <td><img src="../<?php echo $slide['image_url']; ?>" alt="" style="height: 50px;"></td>
                                <td><?php echo strip_tags($slide['title']); ?></td>
                                <td>
                                    <a href="hero.php?action=edit&id=<?php echo $slide['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="hero.php?action=delete&id=<?php echo $slide['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>