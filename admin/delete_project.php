<?php
/**
 * Admin Panel - Delete Project
 * TinkerProto
 */

require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    redirect('index.php');
}

// Get project ID
if (!isset($_GET['id'])) {
    redirect('index.php');
}

$id = (int)$_GET['id'];

// Get project data
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch();

if ($project) {
    // Delete image if exists
    if ($project['image'] && file_exists('../uploads/images/' . $project['image'])) {
        unlink('../uploads/images/' . $project['image']);
    }
    
    // Delete from database
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    
    $_SESSION['success_message'] = "Project deleted successfully!";
}

redirect('index.php');
?>

