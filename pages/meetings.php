<?php
/**
 * Meetings List Page
 * Meeting Scheduler CMS
 */

// Ensure user is logged in
if (!isLoggedIn()) {
    redirect('index.php?page=login');
}

$userId = getCurrentUserId();
$error = '';
$meetings = [];
$filter = sanitizeInput($_GET['filter'] ?? 'all');
$search = sanitizeInput($_GET['search'] ?? '');

try {
    $db = getDB();
    
    // Build query based on filter
    $whereClause = "WHERE user_id = ?";
    $params = [$userId];
    
    if ($filter === 'upcoming') {
        $whereClause .= " AND meeting_date >= CURDATE()";
    } elseif ($filter === 'past') {
        $whereClause .= " AND meeting_date < CURDATE()";
    } elseif ($filter === 'today') {
        $whereClause .= " AND meeting_date = CURDATE()";
    } elseif ($filter !== 'all') {
        $whereClause .= " AND status = ?";
        $params[] = $filter;
    }
    
    // Add search filter
    if (!empty($search)) {
        $whereClause .= " AND (title LIKE ? OR description LIKE ? OR location LIKE ?)";
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    $stmt = $db->prepare("
        SELECT * FROM meetings 
        $whereClause 
        ORDER BY meeting_date DESC, meeting_time DESC
    ");
    $stmt->execute($params);
    $meetings = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Meetings list error: " . $e->getMessage());
    $error = 'An error occurred while loading meetings.';
}

// Get flash message
$flashMessage = getFlashMessage();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Meetings - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php?page=dashboard">
                <i class="fas fa-calendar-alt me-2"></i><?php echo APP_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=dashboard">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php?page=meetings">
                            <i class="fas fa-calendar-check me-1"></i>Meetings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=add_meeting">
                            <i class="fas fa-plus me-1"></i>Add Meeting
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=calendar">
                            <i class="fas fa-calendar me-1"></i>Calendar
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['full_name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?page=profile">
                                <i class="fas fa-user-edit me-2"></i>Profile
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="index.php?page=logout">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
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

        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h4 class="mb-0"><i class="fas fa-calendar-check me-2"></i>My Meetings</h4>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <a href="index.php?page=add_meeting" class="btn btn-light btn-sm">
                                    <i class="fas fa-plus me-2"></i>Schedule Meeting
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Filters and Search -->
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <div class="btn-group" role="group">
                                    <a href="index.php?page=meetings&filter=all<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                                       class="btn btn-<?php echo $filter === 'all' ? 'primary' : 'outline-primary'; ?> btn-sm">
                                        All
                                    </a>
                                    <a href="index.php?page=meetings&filter=upcoming<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                                       class="btn btn-<?php echo $filter === 'upcoming' ? 'primary' : 'outline-primary'; ?> btn-sm">
                                        Upcoming
                                    </a>
                                    <a href="index.php?page=meetings&filter=today<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                                       class="btn btn-<?php echo $filter === 'today' ? 'primary' : 'outline-primary'; ?> btn-sm">
                                        Today
                                    </a>
                                    <a href="index.php?page=meetings&filter=past<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                                       class="btn btn-<?php echo $filter === 'past' ? 'primary' : 'outline-primary'; ?> btn-sm">
                                        Past
                                    </a>
                                    <a href="index.php?page=meetings&filter=confirmed<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                                       class="btn btn-<?php echo $filter === 'confirmed' ? 'success' : 'outline-success'; ?> btn-sm">
                                        Confirmed
                                    </a>
                                    <a href="index.php?page=meetings&filter=cancelled<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                                       class="btn btn-<?php echo $filter === 'cancelled' ? 'danger' : 'outline-danger'; ?> btn-sm">
                                        Cancelled
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <form method="GET" action="">
                                    <input type="hidden" name="page" value="meetings">
                                    <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                                    <div class="input-group">
                                        <input type="text" class="form-control form-control-sm" name="search" 
                                               value="<?php echo htmlspecialchars($search); ?>" 
                                               placeholder="Search meetings...">
                                        <button class="btn btn-outline-secondary btn-sm" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Meetings List -->
                        <?php if (empty($meetings)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">No meetings found</h5>
                                <p class="text-muted mb-4">
                                    <?php if (!empty($search)): ?>
                                        No meetings match your search criteria.
                                    <?php elseif ($filter === 'upcoming'): ?>
                                        You don't have any upcoming meetings.
                                    <?php elseif ($filter === 'today'): ?>
                                        You don't have any meetings today.
                                    <?php else: ?>
                                        You haven't scheduled any meetings yet.
                                    <?php endif; ?>
                                </p>
                                <a href="index.php?page=add_meeting" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Schedule Your First Meeting
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($meetings as $meeting): ?>
                                    <div class="col-lg-6 mb-4">
                                        <div class="meeting-card card h-100 status-<?php echo $meeting['status']; ?>">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h5 class="card-title mb-0"><?php echo htmlspecialchars($meeting['title']); ?></h5>
                                                    <span class="badge bg-<?php 
                                                        echo $meeting['status'] === 'confirmed' ? 'success' : 
                                                            ($meeting['status'] === 'cancelled' ? 'danger' : 
                                                            ($meeting['status'] === 'completed' ? 'secondary' : 'primary')); 
                                                    ?> meeting-status">
                                                        <?php echo ucfirst($meeting['status']); ?>
                                                    </span>
                                                </div>
                                                
                                                <div class="meeting-time mb-2">
                                                    <i class="fas fa-calendar me-2"></i>
                                                    <?php echo formatDate($meeting['meeting_date'], 'M j, Y'); ?>
                                                    <i class="fas fa-clock ms-3 me-2"></i>
                                                    <?php echo formatTime($meeting['meeting_time']); ?>
                                                    <span class="text-muted ms-2">(<?php echo $meeting['duration']; ?> min)</span>
                                                </div>
                                                
                                                <?php if (!empty($meeting['description'])): ?>
                                                    <p class="card-text text-muted mb-2 text-truncate-2">
                                                        <?php echo htmlspecialchars($meeting['description']); ?>
                                                    </p>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($meeting['location'])): ?>
                                                    <div class="mb-2">
                                                        <i class="fas fa-map-marker-alt me-2 text-muted"></i>
                                                        <small class="text-muted"><?php echo htmlspecialchars($meeting['location']); ?></small>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($meeting['participant_emails'])): ?>
                                                    <?php $participants = json_decode($meeting['participant_emails'], true); ?>
                                                    <?php if (!empty($participants)): ?>
                                                        <div class="mb-3">
                                                            <i class="fas fa-users me-2 text-muted"></i>
                                                            <small class="text-muted"><?php echo count($participants); ?> participant(s)</small>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                                
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="btn-group" role="group">
                                                        <a href="index.php?page=edit_meeting&id=<?php echo $meeting['id']; ?>" 
                                                           class="btn btn-outline-primary btn-sm">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </a>
                                                        <?php if (!empty($meeting['meeting_link'])): ?>
                                                            <a href="<?php echo htmlspecialchars($meeting['meeting_link']); ?>" 
                                                               target="_blank" class="btn btn-outline-info btn-sm">
                                                                <i class="fas fa-external-link-alt"></i> Join
                                                            </a>
                                                        <?php endif; ?>
                                                        <a href="index.php?page=delete_meeting&id=<?php echo $meeting['id']; ?>" 
                                                           class="btn btn-outline-danger btn-sm" 
                                                           onclick="return confirm('Are you sure you want to delete this meeting?')">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </a>
                                                    </div>
                                                    <small class="text-muted">
                                                        Created <?php echo formatDate($meeting['created_at'], 'M j'); ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add fade-in animation to meeting cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.meeting-card');
            cards.forEach(function(card, index) {
                card.style.animationDelay = (index * 0.1) + 's';
                card.classList.add('fade-in');
            });
        });
    </script>
</body>
</html>

