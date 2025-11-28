<?php
/**
 * Delete Meeting Page
 * Meeting Scheduler CMS
 */

// Ensure user is logged in
if (!isLoggedIn()) {
    redirect('index.php?page=login');
}

$userId = getCurrentUserId();
$meetingId = (int)($_GET['id'] ?? 0);

if ($meetingId <= 0) {
    setFlashMessage('error', 'Invalid meeting ID.');
    redirect('index.php?page=meetings');
}

try {
    $db = getDB();
    
    // Verify meeting exists and belongs to user
    $stmt = $db->prepare("SELECT title FROM meetings WHERE id = ? AND user_id = ?");
    $stmt->execute([$meetingId, $userId]);
    $meeting = $stmt->fetch();
    
    if (!$meeting) {
        setFlashMessage('error', 'Meeting not found or you do not have permission to delete it.');
        redirect('index.php?page=meetings');
    }
    
    // Delete meeting (participants will be deleted automatically due to foreign key constraint)
    $stmt = $db->prepare("DELETE FROM meetings WHERE id = ? AND user_id = ?");
    $stmt->execute([$meetingId, $userId]);
    
    if ($stmt->rowCount() > 0) {
        setFlashMessage('success', 'Meeting "' . $meeting['title'] . '" has been deleted successfully.');
    } else {
        setFlashMessage('error', 'Failed to delete the meeting.');
    }
    
} catch (PDOException $e) {
    error_log("Delete meeting error: " . $e->getMessage());
    setFlashMessage('error', 'An error occurred while deleting the meeting.');
}

redirect('index.php?page=meetings');
?>

