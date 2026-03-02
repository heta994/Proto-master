<?php
/**
 * Admin Panel - Approve/Delete Community Project
 * TinkerProto
 */

require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    redirect('index.php');
}

// Get parameters
if (!isset($_GET['id']) || !isset($_GET['action'])) {
    redirect('index.php');
}

$id = (int)$_GET['id'];
$action = $_GET['action'];

if ($action == 'approve') {
    // Approve the community project
    $stmt = $pdo->prepare("UPDATE community_projects SET approved = 1 WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success_message'] = "Community project approved!";
    
} elseif ($action == 'delete') {
    // Get project data
    $stmt = $pdo->prepare("SELECT * FROM community_projects WHERE id = ?");
    $stmt->execute([$id]);
    $project = $stmt->fetch();
    
    if ($project) {
        // Delete image if exists
        if ($project['image'] && file_exists('../uploads/images/' . $project['image'])) {
            unlink('../uploads/images/' . $project['image']);
        }
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM community_projects WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success_message'] = "Community project deleted!";
    }
}

redirect('index.php');
?>

