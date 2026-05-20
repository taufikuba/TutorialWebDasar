<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
check_login();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $icon = $_POST['icon'];
    $color = $_POST['color'];
    $description = $_POST['description'];
    $display_order = $_POST['display_order'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE features SET title = ?, icon = ?, color = ?, description = ?, display_order = ? WHERE id = ?");
        $stmt->execute([$title, $icon, $color, $description, $display_order, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO features (title, icon, color, description, display_order) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $icon, $color, $description, $display_order]);
    }
    redirect('features.php');
}

if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM features WHERE id = ?");
    $stmt->execute([$id]);
    redirect('features.php');
}

$features = get_features();
$current_feature = null;
if ($id && $action === 'edit') {
    $stmt = $pdo->prepare("SELECT * FROM features WHERE id = ?");
    $stmt->execute([$id]);
    $current_feature = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Features</title>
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
            <h1>Features (Welcome Area)</h1>
            <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <?php if ($action === 'add' || $action === 'edit'): ?>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h3><?php echo $id ? 'Edit' : 'Add'; ?> Feature</h3>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo $current_feature ? sanitize($current_feature['title']) : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Icon URL</label>
                            <input type="text" name="icon" class="form-control" value="<?php echo $current_feature ? sanitize($current_feature['icon']) : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Color (Hex)</label>
                            <input type="color" name="color" class="form-control form-control-color" value="<?php echo $current_feature ? $current_feature['color'] : '#000000'; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"><?php echo $current_feature ? sanitize($current_feature['description']) : ''; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Display Order</label>
                            <input type="number" name="display_order" class="form-control" value="<?php echo $current_feature ? $current_feature['display_order'] : '0'; ?>">
                        </div>
                        <button type="submit" class="btn btn-success">Save Feature</button>
                        <a href="features.php" class="btn btn-link text-decoration-none">Cancel</a>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>Features List</h3>
                    <a href="features.php?action=add" class="btn btn-primary btn-sm">Add New Feature</a>
                </div>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($features as $feature): ?>
                            <tr>
                                <td><?php echo $feature['display_order']; ?></td>
                                <td><img src="../<?php echo $feature['icon']; ?>" alt="" style="height: 30px; background: <?php echo $feature['color']; ?>; padding: 2px;"></td>
                                <td><?php echo sanitize($feature['title']); ?></td>
                                <td>
                                    <a href="features.php?action=edit&id=<?php echo $feature['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="features.php?action=delete&id=<?php echo $feature['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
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