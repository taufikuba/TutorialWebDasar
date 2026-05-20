<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
check_login();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $author = $_POST['author'];
    $avatar_url = $_POST['avatar_url'];
    $text = $_POST['text'];
    $stars = $_POST['stars'];
    $display_order = $_POST['display_order'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE testimonials SET author = ?, avatar_url = ?, text = ?, stars = ?, display_order = ? WHERE id = ?");
        $stmt->execute([$author, $avatar_url, $text, $stars, $display_order, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO testimonials (author, avatar_url, text, stars, display_order) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$author, $avatar_url, $text, $stars, $display_order]);
    }
    redirect('testimonials.php');
}

if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
    $stmt->execute([$id]);
    redirect('testimonials.php');
}

$testimonials = get_testimonials();
$current_testimonial = null;
if ($id && $action === 'edit') {
    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
    $stmt->execute([$id]);
    $current_testimonial = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Testimonials</title>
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
            <h1>Testimonials</h1>
            <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <?php if ($action === 'add' || $action === 'edit'): ?>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h3><?php echo $id ? 'Edit' : 'Add'; ?> Testimonial</h3>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Author Name</label>
                                <input type="text" name="author" class="form-control" value="<?php echo $current_testimonial ? sanitize($current_testimonial['author']) : ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Avatar URL</label>
                                <input type="text" name="avatar_url" class="form-control" value="<?php echo $current_testimonial ? sanitize($current_testimonial['avatar_url']) : ''; ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Testimonial Text</label>
                            <textarea name="text" class="form-control" rows="3" required><?php echo $current_testimonial ? sanitize($current_testimonial['text']) : ''; ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stars (1-5)</label>
                                <input type="number" name="stars" class="form-control" min="1" max="5" value="<?php echo $current_testimonial ? $current_testimonial['stars'] : '5'; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Display Order</label>
                                <input type="number" name="display_order" class="form-control" value="<?php echo $current_testimonial ? $current_testimonial['display_order'] : '0'; ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">Save Testimonial</button>
                        <a href="testimonials.php" class="btn btn-link text-decoration-none">Cancel</a>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>Testimonials List</h3>
                    <a href="testimonials.php?action=add" class="btn btn-primary btn-sm">Add New Testimonial</a>
                </div>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Avatar</th>
                            <th>Author</th>
                            <th>Text</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($testimonials as $t): ?>
                            <tr>
                                <td><?php echo $t['display_order']; ?></td>
                                <td><img src="../<?php echo $t['avatar_url']; ?>" alt="" style="height: 40px; border-radius: 50%;"></td>
                                <td><?php echo sanitize($t['author']); ?></td>
                                <td><small><?php echo mb_strimwidth(sanitize($t['text']), 0, 100, "..."); ?></small></td>
                                <td>
                                    <a href="testimonials.php?action=edit&id=<?php echo $t['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="testimonials.php?action=delete&id=<?php echo $t['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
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