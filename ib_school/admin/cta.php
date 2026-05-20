<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $subtitle = $_POST['subtitle'];
    $note = $_POST['note'];

    $stmt = $pdo->prepare("UPDATE cta SET title = ?, subtitle = ?, note = ? WHERE id = (SELECT id FROM cta LIMIT 1)");
    $stmt->execute([$title, $subtitle, $note]);
    $message = "CTA Section updated successfully!";
}

$cta = get_cta();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage CTA Section</title>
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
            <h1>CTA Section</h1>
            <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <?php if (isset($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Title (HTML allowed)</label>
                <input type="text" name="title" class="form-control" value="<?php echo sanitize($cta['title']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Subtitle</label>
                <input type="text" name="subtitle" class="form-control" value="<?php echo sanitize($cta['subtitle']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Note</label>
                <input type="text" name="note" class="form-control" value="<?php echo sanitize($cta['note']); ?>">
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>
</body>
</html>