<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
check_login();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $number = $_POST['number'];
    $title = $_POST['title'];
    $subtitle = $_POST['subtitle'];
    $description = $_POST['description'];
    $color = $_POST['color'];
    $display_order = $_POST['display_order'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE pillars SET number = ?, title = ?, subtitle = ?, description = ?, color = ?, display_order = ? WHERE id = ?");
        $stmt->execute([$number, $title, $subtitle, $description, $color, $display_order, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO pillars (number, title, subtitle, description, color, display_order) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$number, $title, $subtitle, $description, $color, $display_order]);
    }
    redirect('pillars.php');
}

if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM pillars WHERE id = ?");
    $stmt->execute([$id]);
    redirect('pillars.php');
}

$pillars = get_pillars();
$current_pillar = null;
if ($id && $action === 'edit') {
    $stmt = $pdo->prepare("SELECT * FROM pillars WHERE id = ?");
    $stmt->execute([$id]);
    $current_pillar = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage 7 Pillars</title>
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
            <h1>7 Pillars of Integrity</h1>
            <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <?php if ($action === 'add' || $action === 'edit'): ?>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h3><?php echo $id ? 'Edit' : 'Add'; ?> Pillar</h3>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-2 mb-3">
                                <label class="form-label">Number</label>
                                <input type="number" name="number" class="form-control" value="<?php echo $current_pillar ? $current_pillar['number'] : ''; ?>" required>
                            </div>
                            <div class="col-md-7 mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" value="<?php echo $current_pillar ? sanitize($current_pillar['title']) : ''; ?>" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Color (Hex)</label>
                                <input type="color" name="color" class="form-control form-control-color w-100" value="<?php echo $current_pillar ? $current_pillar['color'] : '#000000'; ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subtitle (Equivalence)</label>
                            <input type="text" name="subtitle" class="form-control" value="<?php echo $current_pillar ? sanitize($current_pillar['subtitle']) : ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"><?php echo $current_pillar ? sanitize($current_pillar['description']) : ''; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Display Order</label>
                            <input type="number" name="display_order" class="form-control" value="<?php echo $current_pillar ? $current_pillar['display_order'] : '0'; ?>">
                        </div>
                        <button type="submit" class="btn btn-success">Save Pillar</button>
                        <a href="pillars.php" class="btn btn-link text-decoration-none">Cancel</a>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>Pillars List</h3>
                    <a href="pillars.php?action=add" class="btn btn-primary btn-sm">Add New Pillar</a>
                </div>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Color</th>
                            <th>Title</th>
                            <th>Subtitle</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pillars as $pillar): ?>
                            <tr>
                                <td><?php echo $pillar['number']; ?></td>
                                <td><div style="width: 20px; height: 20px; background: <?php echo $pillar['color']; ?>; border-radius: 50%;"></div></td>
                                <td><?php echo sanitize($pillar['title']); ?></td>
                                <td><small><?php echo sanitize($pillar['subtitle']); ?></small></td>
                                <td>
                                    <a href="pillars.php?action=edit&id=<?php echo $pillar['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="pillars.php?action=delete&id=<?php echo $pillar['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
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