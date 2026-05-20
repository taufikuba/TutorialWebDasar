<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
check_login();

$sections = [
    ['title' => 'General Settings', 'url' => 'settings.php', 'icon' => 'fa-cog'],
    ['title' => 'Hero Slides', 'url' => 'hero.php', 'icon' => 'fa-image'],
    ['title' => 'Features', 'url' => 'features.php', 'icon' => 'fa-list'],
    ['title' => 'Founder Vision', 'url' => 'vision.php', 'icon' => 'fa-quote-left'],
    ['title' => '7 Pillars', 'url' => 'pillars.php', 'icon' => 'fa-columns'],
    ['title' => 'Articles', 'url' => 'articles.php', 'icon' => 'fa-newspaper'],
    ['title' => 'Testimonials', 'url' => 'testimonials.php', 'icon' => 'fa-comment'],
    ['title' => 'CTA Section', 'url' => 'cta.php', 'icon' => 'fa-bullhorn'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">IB School Admin</a>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </nav>
    <div class="container">
        <h1>Dashboard</h1>
        <p>Welcome, <?php echo $_SESSION['username']; ?>! Select a section to manage:</p>
        <div class="row g-4 mt-2">
            <?php foreach ($sections as $section): ?>
                <div class="col-md-3">
                    <a href="<?php echo $section['url']; ?>" class="card text-center text-decoration-none h-100 py-4 shadow-sm border-0">
                        <div class="card-body">
                            <i class="fas <?php echo $section['icon']; ?> fa-3x mb-3 text-primary"></i>
                            <h5 class="card-title text-dark"><?php echo $section['title']; ?></h5>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-5">
             <a href="../index.php" target="_blank" class="btn btn-info">View Website</a>
        </div>
    </div>
</body>
</html>