<?php
/**
 * Dashboard Page
 * Meeting Scheduler CMS
 */

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('index.php?page=login');
}

// Get current user ID
$userId = getCurrentUserId();

// Get flash message
$flashMessage = getFlashMessage();
$error = null;

try {
    $db = getDB();
    
    // Get user statistics
    $stmt = $db->prepare("SELECT COUNT(*) as total_meetings FROM meetings WHERE user_id = ?");
    $stmt->execute([$userId]);
    $stats = $stmt->fetch();
    
    // Get upcoming meetings
    $stmt = $db->prepare("
        SELECT * FROM meetings 
        WHERE user_id = ? AND meeting_date >= CURDATE() 
        ORDER BY meeting_date ASC, meeting_time ASC 
        LIMIT 5
    ");
    $stmt->execute([$userId]);
    $upcomingMeetings = $stmt->fetchAll();
    
    // Get recent meetings
    $stmt = $db->prepare("
        SELECT * FROM meetings 
        WHERE user_id = ? AND meeting_date < CURDATE() 
        ORDER BY meeting_date DESC, meeting_time DESC 
        LIMIT 5
    ");
    $stmt->execute([$userId]);
    $recentMeetings = $stmt->fetchAll();
    
} catch (Exception $e) {
    $error = "An error occurred while loading dashboard data.";
    error_log($e->getMessage());
}

// Set page variables for header
$page_title = 'Dashboard';
$page_scripts = ['assets/js/dashboard.js'];

// Include header
include 'includes/header.php';
?>

<!-- Dashboard Header -->
<div class="dashboard-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="mb-2">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
                <p class="mb-0 lead">Here's an overview of your meetings and schedule.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="index.php?page=add_meeting" class="btn btn-light btn-lg">
                    <i class="fas fa-plus me-2"></i>Schedule Meeting
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Dashboard Content -->
<div class="dashboard-content">
    <div class="container">
    <?php if ($flashMessage): ?>
        <div class="alert alert-<?php echo $flashMessage['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($flashMessage['message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="row dashboard-stats mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-calendar-alt fa-2x text-primary mb-2"></i>
                    <h3 class="display-4"><?php echo $stats['total_meetings'] ?? 0; ?></h3>
                    <p class="text-muted mb-0">Total Meetings</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-clock fa-2x text-success mb-2"></i>
                    <h3 class="display-4"><?php echo count($upcomingMeetings); ?></h3>
                    <p class="text-muted mb-0">Upcoming</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-check-circle fa-2x text-info mb-2"></i>
                    <h3 class="display-4"><?php echo count(array_filter($upcomingMeetings, function($m) { return $m['status'] === 'confirmed'; })); ?></h3>
                    <p class="text-muted mb-0">Confirmed</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-history fa-2x text-warning mb-2"></i>
                    <h3 class="display-4"><?php echo count($recentMeetings); ?></h3>
                    <p class="text-muted mb-0">Recent</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Upcoming Meetings -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Upcoming Meetings</h5>
                    <a href="index.php?page=meetings" class="btn btn-outline-primary btn-sm">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($upcomingMeetings)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">No upcoming meetings scheduled.</p>
                            <a href="index.php?page=add_meeting" class="btn btn-primary mt-2">Schedule Your First Meeting</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($upcomingMeetings as $meeting): ?>
                            <div class="meeting-card card mb-3 status-<?php echo $meeting['status']; ?>">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <h6 class="card-title mb-1"><?php echo htmlspecialchars($meeting['title']); ?></h6>
                                            <p class="card-text text-muted mb-2 text-truncate-2">
                                                <?php echo htmlspecialchars($meeting['description'] ?? 'No description'); ?>
                                            </p>
                                            <div class="meeting-time">
                                                <i class="fas fa-calendar me-1"></i>
                                                <?php echo formatDate($meeting['meeting_date'], 'M j, Y'); ?>
                                                <i class="fas fa-clock ms-3 me-1"></i>
                                                <?php echo formatTime($meeting['meeting_time']); ?>
                                                <span class="text-muted ms-2">(<?php echo $meeting['duration']; ?> min)</span>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-md-end">
                                            <span class="badge bg-<?php 
                                                echo $meeting['status'] === 'confirmed' ? 'success' : 
                                                    ($meeting['status'] === 'cancelled' ? 'danger' : 'primary'); 
                                            ?> meeting-status <?php echo $meeting['status']; ?>">
                                                <?php echo ucfirst($meeting['status']); ?>
                                            </span>
                                            <div class="mt-2">
                                                <a href="index.php?page=edit_meeting&id=<?php echo $meeting['id']; ?>" 
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Quick Actions & Recent Meetings -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="index.php?page=add_meeting" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Schedule Meeting
                        </a>
                        <a href="index.php?page=calendar" class="btn btn-outline-primary">
                            <i class="fas fa-calendar me-2"></i>View Calendar
                        </a>
                        <a href="index.php?page=meetings" class="btn btn-outline-secondary">
                            <i class="fas fa-list me-2"></i>All Meetings
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Meetings -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Meetings</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($recentMeetings)): ?>
                        <p class="text-muted text-center mb-0">No recent meetings</p>
                    <?php else: ?>
                        <?php foreach ($recentMeetings as $meeting): ?>
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h6 class="mb-1"><?php echo htmlspecialchars($meeting['title']); ?></h6>
                                    <small class="text-muted">
                                        <?php echo formatDate($meeting['meeting_date'], 'M j'); ?> at 
                                        <?php echo formatTime($meeting['meeting_time']); ?>
                                    </small>
                                </div>
                                <span class="badge bg-<?php 
                                    echo $meeting['status'] === 'completed' ? 'success' : 
                                        ($meeting['status'] === 'cancelled' ? 'danger' : 'secondary'); 
                                ?> ms-2">
                                    <?php echo ucfirst($meeting['status']); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div> <!-- Close dashboard-content -->

<?php
// Include footer
include 'includes/footer.php';
?>

