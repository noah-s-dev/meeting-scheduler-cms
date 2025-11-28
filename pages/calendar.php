<?php
/**
 * Calendar View Page
 * Meeting Scheduler CMS
 */

// Ensure user is logged in
if (!isLoggedIn()) {
    redirect('index.php?page=login');
}

$userId = getCurrentUserId();
$error = '';
$meetings = [];

// Get current month and year
$currentMonth = (int)($_GET['month'] ?? date('n'));
$currentYear = (int)($_GET['year'] ?? date('Y'));

// Validate month and year
if ($currentMonth < 1 || $currentMonth > 12) {
    $currentMonth = date('n');
}
if ($currentYear < 2020 || $currentYear > 2030) {
    $currentYear = date('Y');
}

try {
    $db = getDB();
    
    // Get meetings for the current month
    $firstDay = sprintf('%04d-%02d-01', $currentYear, $currentMonth);
    $lastDay = date('Y-m-t', strtotime($firstDay));
    
    $stmt = $db->prepare("
        SELECT * FROM meetings 
        WHERE user_id = ? AND meeting_date BETWEEN ? AND ?
        ORDER BY meeting_date, meeting_time
    ");
    $stmt->execute([$userId, $firstDay, $lastDay]);
    $meetings = $stmt->fetchAll();
    
    // Group meetings by date
    $meetingsByDate = [];
    foreach ($meetings as $meeting) {
        $date = $meeting['meeting_date'];
        if (!isset($meetingsByDate[$date])) {
            $meetingsByDate[$date] = [];
        }
        $meetingsByDate[$date][] = $meeting;
    }
    
} catch (PDOException $e) {
    error_log("Calendar error: " . $e->getMessage());
    $error = 'An error occurred while loading calendar data.';
}

// Calendar helper functions
function getCalendarDays($year, $month) {
    $firstDay = mktime(0, 0, 0, $month, 1, $year);
    $lastDay = mktime(0, 0, 0, $month + 1, 0, $year);
    $daysInMonth = date('t', $firstDay);
    $firstDayOfWeek = date('w', $firstDay);
    
    $days = [];
    
    // Add previous month's days
    $prevMonth = $month - 1;
    $prevYear = $year;
    if ($prevMonth < 1) {
        $prevMonth = 12;
        $prevYear--;
    }
    $daysInPrevMonth = date('t', mktime(0, 0, 0, $prevMonth, 1, $prevYear));
    
    for ($i = $firstDayOfWeek - 1; $i >= 0; $i--) {
        $days[] = [
            'day' => $daysInPrevMonth - $i,
            'date' => sprintf('%04d-%02d-%02d', $prevYear, $prevMonth, $daysInPrevMonth - $i),
            'isCurrentMonth' => false,
            'isToday' => false
        ];
    }
    
    // Add current month's days
    $today = date('Y-m-d');
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
        $days[] = [
            'day' => $day,
            'date' => $date,
            'isCurrentMonth' => true,
            'isToday' => $date === $today
        ];
    }
    
    // Add next month's days to complete the grid
    $nextMonth = $month + 1;
    $nextYear = $year;
    if ($nextMonth > 12) {
        $nextMonth = 1;
        $nextYear++;
    }
    
    $remainingDays = 42 - count($days); // 6 weeks * 7 days
    for ($day = 1; $day <= $remainingDays; $day++) {
        $days[] = [
            'day' => $day,
            'date' => sprintf('%04d-%02d-%02d', $nextYear, $nextMonth, $day),
            'isCurrentMonth' => false,
            'isToday' => false
        ];
    }
    
    return $days;
}

$calendarDays = getCalendarDays($currentYear, $currentMonth);
$monthName = date('F Y', mktime(0, 0, 0, $currentMonth, 1, $currentYear));

// Navigation URLs
$prevMonth = $currentMonth - 1;
$prevYear = $currentYear;
if ($prevMonth < 1) {
    $prevMonth = 12;
    $prevYear--;
}

$nextMonth = $currentMonth + 1;
$nextYear = $currentYear;
if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}

$prevUrl = "index.php?page=calendar&month=$prevMonth&year=$prevYear";
$nextUrl = "index.php?page=calendar&month=$nextMonth&year=$nextYear";
$todayUrl = "index.php?page=calendar&month=" . date('n') . "&year=" . date('Y');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar - <?php echo APP_NAME; ?></title>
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
                        <a class="nav-link" href="index.php?page=meetings">
                            <i class="fas fa-calendar-check me-1"></i>Meetings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=add_meeting">
                            <i class="fas fa-plus me-1"></i>Add Meeting
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php?page=calendar">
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
        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-12">
                <div class="calendar-container">
                    <!-- Calendar Header -->
                    <div class="calendar-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-0"><?php echo $monthName; ?></h2>
                            </div>
                            <div class="btn-group" role="group">
                                <a href="<?php echo $prevUrl; ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                                <a href="<?php echo $todayUrl; ?>" class="btn btn-outline-primary">
                                    Today
                                </a>
                                <a href="<?php echo $nextUrl; ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                                <a href="index.php?page=add_meeting" class="btn btn-primary ms-2">
                                    <i class="fas fa-plus me-1"></i>Add Meeting
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Calendar Grid -->
                    <div class="calendar-grid">
                        <!-- Day Headers -->
                        <div class="calendar-day text-center fw-bold bg-light">Sun</div>
                        <div class="calendar-day text-center fw-bold bg-light">Mon</div>
                        <div class="calendar-day text-center fw-bold bg-light">Tue</div>
                        <div class="calendar-day text-center fw-bold bg-light">Wed</div>
                        <div class="calendar-day text-center fw-bold bg-light">Thu</div>
                        <div class="calendar-day text-center fw-bold bg-light">Fri</div>
                        <div class="calendar-day text-center fw-bold bg-light">Sat</div>

                        <!-- Calendar Days -->
                        <?php foreach ($calendarDays as $day): ?>
                            <?php
                            $dayMeetings = $meetingsByDate[$day['date']] ?? [];
                            $hasMetings = !empty($dayMeetings);
                            $classes = ['calendar-day'];
                            
                            if (!$day['isCurrentMonth']) {
                                $classes[] = 'other-month';
                            }
                            if ($day['isToday']) {
                                $classes[] = 'today';
                            }
                            if ($hasMetings) {
                                $classes[] = 'has-meeting';
                            }
                            ?>
                            <div class="<?php echo implode(' ', $classes); ?>">
                                <div class="fw-bold"><?php echo $day['day']; ?></div>
                                
                                <?php if ($hasMetings): ?>
                                    <?php foreach (array_slice($dayMeetings, 0, 3) as $meeting): ?>
                                        <div class="calendar-meeting" 
                                             title="<?php echo htmlspecialchars($meeting['title'] . ' at ' . formatTime($meeting['meeting_time'])); ?>"
                                             onclick="window.location.href='index.php?page=edit_meeting&id=<?php echo $meeting['id']; ?>'">
                                            <?php echo formatTime($meeting['meeting_time']); ?> - <?php echo htmlspecialchars(substr($meeting['title'], 0, 15)); ?><?php echo strlen($meeting['title']) > 15 ? '...' : ''; ?>
                                        </div>
                                    <?php endforeach; ?>
                                    
                                    <?php if (count($dayMeetings) > 3): ?>
                                        <div class="calendar-meeting" style="background: #6c757d;">
                                            +<?php echo count($dayMeetings) - 3; ?> more
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Meeting Details Modal -->
        <div class="modal fade" id="meetingModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Meeting Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="meetingModalBody">
                        <!-- Meeting details will be loaded here -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Legend -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Legend</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <span class="badge bg-primary me-2">■</span>Today
                            </div>
                            <div class="col-md-3">
                                <span class="badge bg-info me-2">■</span>Has Meetings
                            </div>
                            <div class="col-md-3">
                                <span class="text-muted me-2">■</span>Other Month
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted">Click on meetings to edit</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add hover effects to calendar days
        document.addEventListener('DOMContentLoaded', function() {
            const calendarDays = document.querySelectorAll('.calendar-day');
            calendarDays.forEach(function(day) {
                if (day.classList.contains('has-meeting')) {
                    day.style.cursor = 'pointer';
                }
            });
        });
    </script>
</body>
</html>

