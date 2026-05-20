<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = $_POST['text'];
    $author = $_POST['author'];
    $author_role = $_POST['author_role'];

    $stmt = $pdo->prepare("UPDATE founder_vision SET text = ?, author = ?, author_role = ? WHERE id = (SELECT id FROM founder_vision LIMIT 1)");
    $stmt->execute([$text, $author, $author_role]);
    $message = "Founder Vision updated successfully!";
}

$vision = get_founder_vision();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Founder Vision</title>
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
            <h1>Founder Vision</h1>
            <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <?php if (isset($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Vision Text (HTML allowed)</label>
                <textarea name="text" class="form-control" rows="5" required><?php echo sanitize($vision['text']); ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Author Name</label>
                <input type="text" name="author" class="form-control" value="<?php echo sanitize($vision['author']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Author Role (Optional)</label>
                <input type="text" name="author_role" class="form-control" value="<?php echo sanitize($vision['author_role']); ?>">
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>
</body>
</html>