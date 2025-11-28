/**
 * Dashboard JavaScript
 * Meeting Scheduler CMS
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Add fade-in animation to cards
    const cards = document.querySelectorAll('.card');
    cards.forEach(function(card, index) {
        card.style.animationDelay = (index * 0.1) + 's';
        card.classList.add('fade-in');
    });

    // Update time display every minute
    updateTimeDisplay();
    setInterval(updateTimeDisplay, 60000);

    // Add click handlers for meeting cards
    const meetingCards = document.querySelectorAll('.meeting-card');
    meetingCards.forEach(function(card) {
        card.style.cursor = 'pointer';
        card.addEventListener('click', function(e) {
            // Don't trigger if clicking on buttons or links
            if (e.target.tagName === 'A' || e.target.tagName === 'BUTTON' || e.target.closest('a') || e.target.closest('button')) {
                return;
            }
            
            // Find edit link and navigate
            const editLink = card.querySelector('a[href*="edit_meeting"]');
            if (editLink) {
                window.location.href = editLink.href;
            }
        });
    });
});

function updateTimeDisplay() {
    const now = new Date();
    const timeElements = document.querySelectorAll('.current-time');
    
    timeElements.forEach(function(element) {
        element.textContent = now.toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit'
        });
    });
}

// Utility function to show loading state
function showLoading(element) {
    const originalContent = element.innerHTML;
    element.innerHTML = '<span class="spinner-custom me-2"></span>Loading...';
    element.disabled = true;
    
    return function() {
        element.innerHTML = originalContent;
        element.disabled = false;
    };
}

// Utility function to show confirmation dialog
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// Export functions for use in other scripts
window.MeetingScheduler = {
    showLoading: showLoading,
    confirmAction: confirmAction,
    updateTimeDisplay: updateTimeDisplay
};

