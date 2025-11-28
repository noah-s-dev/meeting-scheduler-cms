<?php
/**
 * Add Meeting Page
 * Meeting Scheduler CMS
 */

// Ensure user is logged in
if (!isLoggedIn()) {
    redirect('index.php?page=login');
}

$userId = getCurrentUserId();
$error = '';
$success = '';
$formData = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [
        'title' => sanitizeInput($_POST['title'] ?? ''),
        'description' => sanitizeInput($_POST['description'] ?? ''),
        'meeting_date' => sanitizeInput($_POST['meeting_date'] ?? ''),
        'meeting_time' => sanitizeInput($_POST['meeting_time'] ?? ''),
        'duration' => (int)($_POST['duration'] ?? 60),
        'location' => sanitizeInput($_POST['location'] ?? ''),
        'meeting_link' => sanitizeInput($_POST['meeting_link'] ?? ''),
        'participant_emails' => sanitizeInput($_POST['participant_emails'] ?? ''),
        'status' => sanitizeInput($_POST['status'] ?? 'scheduled')
    ];
    
    // Validate input
    if (empty($formData['title'])) {
        $error = 'Meeting title is required.';
    } elseif (empty($formData['meeting_date'])) {
        $error = 'Meeting date is required.';
    } elseif (empty($formData['meeting_time'])) {
        $error = 'Meeting time is required.';
    } elseif ($formData['duration'] < 15 || $formData['duration'] > 480) {
        $error = 'Duration must be between 15 and 480 minutes.';
    } elseif (strtotime($formData['meeting_date'] . ' ' . $formData['meeting_time']) < time()) {
        $error = 'Meeting date and time must be in the future.';
    } else {
        // Validate participant emails if provided
        $participantEmails = [];
        if (!empty($formData['participant_emails'])) {
            $emails = array_map('trim', explode(',', $formData['participant_emails']));
            foreach ($emails as $email) {
                if (!empty($email)) {
                    if (!validateEmail($email)) {
                        $error = "Invalid email address: $email";
                        break;
                    }
                    $participantEmails[] = $email;
                }
            }
        }
        
        if (empty($error)) {
            try {
                $db = getDB();
                
                // Insert meeting
                $stmt = $db->prepare("
                    INSERT INTO meetings (user_id, title, description, meeting_date, meeting_time, duration, 
                                        participant_emails, status, location, meeting_link) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                
                $participantEmailsJson = !empty($participantEmails) ? json_encode($participantEmails) : null;
                
                $stmt->execute([
                    $userId,
                    $formData['title'],
                    $formData['description'],
                    $formData['meeting_date'],
                    $formData['meeting_time'],
                    $formData['duration'],
                    $participantEmailsJson,
                    $formData['status'],
                    $formData['location'],
                    $formData['meeting_link']
                ]);
                
                $meetingId = $db->lastInsertId();
                
                // Insert participants into separate table
                if (!empty($participantEmails)) {
                    $stmt = $db->prepare("INSERT INTO meeting_participants (meeting_id, email) VALUES (?, ?)");
                    foreach ($participantEmails as $email) {
                        $stmt->execute([$meetingId, $email]);
                    }
                }
                
                setFlashMessage('success', 'Meeting scheduled successfully!');
                redirect('index.php?page=dashboard');
                
            } catch (PDOException $e) {
                error_log("Add meeting error: " . $e->getMessage());
                $error = 'An error occurred while scheduling the meeting. Please try again.';
            }
        }
    }
}

// Set default values
if (empty($formData)) {
    $formData = [
        'meeting_date' => date('Y-m-d'),
        'meeting_time' => date('H:i', strtotime('+1 hour')),
        'duration' => 60,
        'status' => 'scheduled'
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Meeting - <?php echo APP_NAME; ?></title>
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
                        <a class="nav-link active" href="index.php?page=add_meeting">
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
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-plus me-2"></i>Schedule New Meeting</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="title" class="form-label">
                                        <i class="fas fa-heading me-2"></i>Meeting Title *
                                    </label>
                                    <input type="text" class="form-control" id="title" name="title" 
                                           value="<?php echo htmlspecialchars($formData['title'] ?? ''); ?>" 
                                           placeholder="e.g., Weekly Team Standup" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="meeting_date" class="form-label">
                                        <i class="fas fa-calendar me-2"></i>Date *
                                    </label>
                                    <input type="date" class="form-control" id="meeting_date" name="meeting_date" 
                                           value="<?php echo htmlspecialchars($formData['meeting_date'] ?? ''); ?>" 
                                           min="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="meeting_time" class="form-label">
                                        <i class="fas fa-clock me-2"></i>Time *
                                    </label>
                                    <input type="time" class="form-control" id="meeting_time" name="meeting_time" 
                                           value="<?php echo htmlspecialchars($formData['meeting_time'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="duration" class="form-label">
                                        <i class="fas fa-hourglass-half me-2"></i>Duration (min)
                                    </label>
                                    <select class="form-control" id="duration" name="duration">
                                        <option value="15" <?php echo ($formData['duration'] ?? 60) == 15 ? 'selected' : ''; ?>>15 minutes</option>
                                        <option value="30" <?php echo ($formData['duration'] ?? 60) == 30 ? 'selected' : ''; ?>>30 minutes</option>
                                        <option value="45" <?php echo ($formData['duration'] ?? 60) == 45 ? 'selected' : ''; ?>>45 minutes</option>
                                        <option value="60" <?php echo ($formData['duration'] ?? 60) == 60 ? 'selected' : ''; ?>>1 hour</option>
                                        <option value="90" <?php echo ($formData['duration'] ?? 60) == 90 ? 'selected' : ''; ?>>1.5 hours</option>
                                        <option value="120" <?php echo ($formData['duration'] ?? 60) == 120 ? 'selected' : ''; ?>>2 hours</option>
                                        <option value="180" <?php echo ($formData['duration'] ?? 60) == 180 ? 'selected' : ''; ?>>3 hours</option>
                                        <option value="240" <?php echo ($formData['duration'] ?? 60) == 240 ? 'selected' : ''; ?>>4 hours</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    <i class="fas fa-align-left me-2"></i>Description
                                </label>
                                <textarea class="form-control" id="description" name="description" rows="3" 
                                          placeholder="Meeting agenda, objectives, or additional details..."><?php echo htmlspecialchars($formData['description'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="location" class="form-label">
                                        <i class="fas fa-map-marker-alt me-2"></i>Location
                                    </label>
                                    <input type="text" class="form-control" id="location" name="location" 
                                           value="<?php echo htmlspecialchars($formData['location'] ?? ''); ?>" 
                                           placeholder="e.g., Conference Room A, Virtual">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="meeting_link" class="form-label">
                                        <i class="fas fa-link me-2"></i>Meeting Link
                                    </label>
                                    <input type="url" class="form-control" id="meeting_link" name="meeting_link" 
                                           value="<?php echo htmlspecialchars($formData['meeting_link'] ?? ''); ?>" 
                                           placeholder="https://zoom.us/j/123456789">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label for="participant_emails" class="form-label">
                                        <i class="fas fa-users me-2"></i>Participant Emails
                                    </label>
                                    <input type="text" class="form-control" id="participant_emails" name="participant_emails" 
                                           value="<?php echo htmlspecialchars($formData['participant_emails'] ?? ''); ?>" 
                                           placeholder="email1@example.com, email2@example.com">
                                    <div class="form-text">Separate multiple emails with commas</div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="status" class="form-label">
                                        <i class="fas fa-flag me-2"></i>Status
                                    </label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="scheduled" <?php echo ($formData['status'] ?? 'scheduled') == 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                                        <option value="confirmed" <?php echo ($formData['status'] ?? 'scheduled') == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="index.php?page=dashboard" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Schedule Meeting
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set minimum date to today
        document.getElementById('meeting_date').min = new Date().toISOString().split('T')[0];
        
        // Validate form before submission
        document.querySelector('form').addEventListener('submit', function(e) {
            const date = document.getElementById('meeting_date').value;
            const time = document.getElementById('meeting_time').value;
            const now = new Date();
            const meetingDateTime = new Date(date + 'T' + time);
            
            if (meetingDateTime <= now) {
                e.preventDefault();
                alert('Meeting date and time must be in the future.');
                return false;
            }
        });
    </script>
</body>
</html>

