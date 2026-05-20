<?php

function get_setting($key, $default = '') {
    global $pdo;
    $stmt = $pdo->prepare("SELECT value FROM settings WHERE key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    return $result ? $result['value'] : $default;
}

function get_hero_slides() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM hero_slides ORDER BY display_order ASC");
    return $stmt->fetchAll();
}

function get_features() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM features ORDER BY display_order ASC");
    return $stmt->fetchAll();
}

function get_founder_vision() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM founder_vision LIMIT 1");
    return $stmt->fetch();
}

function get_pillars() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM pillars ORDER BY display_order ASC");
    return $stmt->fetchAll();
}

function get_articles($limit = 6) {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM articles ORDER BY display_order ASC LIMIT $limit");
    return $stmt->fetchAll();
}

function get_testimonials() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY display_order ASC");
    return $stmt->fetchAll();
}

function get_cta() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM cta LIMIT 1");
    return $stmt->fetch();
}

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function check_login() {
    if (!is_logged_in()) {
        redirect('login.php');
    }
}
?>