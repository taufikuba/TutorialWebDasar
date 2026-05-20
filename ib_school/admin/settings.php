<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $pdo->prepare("UPDATE settings SET value = ? WHERE key = ?");
        $stmt->execute([$value, $key]);
    }
    $message = "Settings updated successfully!";
}

$stmt = $pdo->query("SELECT * FROM settings");
$settings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>General Settings</title>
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
            <h1>General Settings</h1>
            <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <?php if (isset($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <?php foreach ($settings as $s): ?>
                <div class="mb-3">
                    <label class="form-label"><?php echo ucwords(str_replace('_', ' ', $s['key'])); ?></label>
                    <?php if (strlen($s['value']) > 100): ?>
                        <textarea name="settings[<?php echo $s['key']; ?>]" class="form-control" rows="3"><?php echo sanitize($s['value']); ?></textarea>
                    <?php else: ?>
                        <input type="text" name="settings[<?php echo $s['key']; ?>]" class="form-control" value="<?php echo sanitize($s['value']); ?>">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>
</body>
</html>