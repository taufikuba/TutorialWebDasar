<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
check_login();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date_day = $_POST['date_day'];
    $date_month = $_POST['date_month'];
    $category = $_POST['category'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $author = $_POST['author'];
    $views = $_POST['views'];
    $image_url = $_POST['image_url'];
    $display_order = $_POST['display_order'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE articles SET date_day = ?, date_month = ?, category = ?, title = ?, description = ?, author = ?, views = ?, image_url = ?, display_order = ? WHERE id = ?");
        $stmt->execute([$date_day, $date_month, $category, $title, $description, $author, $views, $image_url, $display_order, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO articles (date_day, date_month, category, title, description, author, views, image_url, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$date_day, $date_month, $category, $title, $description, $author, $views, $image_url, $display_order]);
    }
    redirect('articles.php');
}

if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    redirect('articles.php');
}

$articles = get_articles(100);
$current_article = null;
if ($id && $action === 'edit') {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $current_article = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Articles</title>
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
            <h1>School Articles</h1>
            <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <?php if ($action === 'add' || $action === 'edit'): ?>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h3><?php echo $id ? 'Edit' : 'Add'; ?> Article</h3>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-2 mb-3">
                                <label class="form-label">Day (e.g. 15)</label>
                                <input type="text" name="date_day" class="form-control" value="<?php echo $current_article ? sanitize($current_article['date_day']) : ''; ?>" required>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label">Month (e.g. Mar)</label>
                                <input type="text" name="date_month" class="form-control" value="<?php echo $current_article ? sanitize($current_article['date_month']) : ''; ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Category</label>
                                <input type="text" name="category" class="form-control" value="<?php echo $current_article ? sanitize($current_article['category']) : ''; ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Author</label>
                                <input type="text" name="author" class="form-control" value="<?php echo $current_article ? sanitize($current_article['author']) : ''; ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo $current_article ? sanitize($current_article['title']) : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"><?php echo $current_article ? sanitize($current_article['description']) : ''; ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Image URL</label>
                                <input type="text" name="image_url" class="form-control" value="<?php echo $current_article ? sanitize($current_article['image_url']) : ''; ?>" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Views</label>
                                <input type="number" name="views" class="form-control" value="<?php echo $current_article ? $current_article['views'] : '0'; ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Display Order</label>
                                <input type="number" name="display_order" class="form-control" value="<?php echo $current_article ? $current_article['display_order'] : '0'; ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">Save Article</button>
                        <a href="articles.php" class="btn btn-link text-decoration-none">Cancel</a>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>Articles List</h3>
                    <a href="articles.php?action=add" class="btn btn-primary btn-sm">Add New Article</a>
                </div>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($articles as $article): ?>
                            <tr>
                                <td><?php echo $article['date_day'] . ' ' . $article['date_month']; ?></td>
                                <td><img src="../<?php echo $article['image_url']; ?>" alt="" style="height: 40px;"></td>
                                <td><?php echo sanitize($article['title']); ?></td>
                                <td><span class="badge bg-info"><?php echo sanitize($article['category']); ?></span></td>
                                <td>
                                    <a href="articles.php?action=edit&id=<?php echo $article['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="articles.php?action=delete&id=<?php echo $article['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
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