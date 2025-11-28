# 📅 Meeting Scheduler CMS

A comprehensive web-based meeting management system built with PHP and MySQL, featuring user authentication, meeting scheduling, calendar views, and participant management.

## 🚀 Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **CSS Framework**: Bootstrap 5.3.0
- **Icons**: Font Awesome 6.4.0
- **Web Server**: Apache (XAMPP/WAMP/LAMP)
- **Password Security**: Bcrypt hashing

## 📋 Project Overview

The Meeting Scheduler CMS is a robust web application designed to streamline meeting management for teams and organizations. It provides an intuitive interface for scheduling meetings, managing participants, and tracking meeting history. The system supports both physical and virtual meetings with comprehensive user role management.

## ✨ Key Features

### 🔐 Authentication & Security
- Secure user registration and login system
- Password hashing using bcrypt algorithm
- Session management with security configurations
- Role-based access control

### 📅 Meeting Management
- Create, edit, and delete meetings
- Schedule meetings with date, time, and duration
- Support for both physical and virtual meeting locations
- Meeting status tracking (scheduled, confirmed, completed, cancelled)
- Participant management with email notifications

### 👥 User Management
- User registration and profile management
- Role-based permissions (Admin, Regular User)
- User dashboard with personalized meeting views
- Profile editing and password updates

### 📊 Dashboard & Analytics
- Comprehensive dashboard with meeting statistics
- Upcoming and past meetings overview
- Meeting count by status
- Quick access to recent activities

### 📱 Responsive Design
- Mobile-friendly responsive interface
- Modern UI with Bootstrap components
- Intuitive navigation and user experience
- Professional color scheme and typography

## 👤 User Roles

### 🔑 Administrator
- Full access to all system features
- User management capabilities
- System configuration access
- Meeting oversight and management

### 👤 Regular User
- Create and manage personal meetings
- View and join meetings as participants
- Profile management
- Dashboard access with personal meeting data

## 📁 Project Structure

```
meeting-scheduler-cms/
├── assets/                 # Static assets
│   ├── css/               # Stylesheets
│   │   └── style.css      # Custom CSS styles
│   └── js/                # JavaScript files
│       └── dashboard.js   # Dashboard functionality
├── config/                 # Configuration files
│   └── database.php       # Database connection & settings
├── includes/               # Reusable components
│   ├── header.php         # Common header template
│   └── footer.php         # Common footer template
├── pages/                  # Application pages
│   ├── 404.php            # Error page
│   ├── add_meeting.php    # Meeting creation
│   ├── calendar.php        # Calendar view
│   ├── dashboard.php       # User dashboard
│   ├── delete_meeting.php  # Meeting deletion
│   ├── edit_meeting.php    # Meeting editing
│   ├── login.php           # User authentication
│   ├── meetings.php        # Meetings listing
│   ├── profile.php         # User profile management
│   └── register.php        # User registration
├── sql/                    # Database files
│   ├── database_setup.sql  # Database schema
│   └── demo_data.sql       # Sample data
└── index.php               # Main application entry point
```

## 🛠️ Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server
- XAMPP/WAMP/LAMP stack recommended

### Installation Steps

1. **Clone or Download the Project**
   ```bash
   # Place the project in your web server directory
   # e.g., C:\xampp\htdocs\ for XAMPP
   ```

2. **Database Setup**
   ```bash
   # Import the database schema
   mysql -u root -p < sql/database_setup.sql
   
   # Import demo data (optional)
   mysql -u root -p < sql/demo_data.sql
   ```

3. **Configuration**
   - Edit `config/database.php` with your database credentials
   - Ensure proper database connection settings

4. **Web Server Configuration**
   - Ensure Apache is running on the default port (80)
   - Navigate to the project URL in your browser: `http://localhost/project_name`
     - Replace `project_name` with your actual project folder name
     - Example: If your folder is `meeting-scheduler-cms`, access it at `http://localhost/meeting-scheduler-cms`
   - **Note**: The application is configured to work with `http://localhost` (no port number). If you need to use a different port, update the BASE_URL in `config/database.php`
   - Default admin credentials: `admin` / `admin123`

### Default Login Credentials
- **Admin User**: `admin` / `admin123`
- **Demo Users**: `john.doe` / `password123` (and others)

## 📖 Usage

### Getting Started
1. Access the application through your web browser at `http://localhost/project_name` (replace `project_name` with your actual folder name)
2. Login with existing credentials or register a new account
3. Navigate to the dashboard to view your meetings
4. Use the navigation menu to access different features

### Creating Meetings
1. Click "Add Meeting" from the navigation
2. Fill in meeting details (title, date, time, location)
3. Add participant emails
4. Set meeting status and save

### Managing Meetings
- View all meetings in the "Meetings" section
- Edit meeting details using the edit button
- Delete meetings as needed
- Track meeting status changes

### Calendar View
- Access the calendar to see meetings in a monthly view
- Navigate between months
- Click on meetings for quick details

## 🎯 Intended Use

This Meeting Scheduler CMS is designed for:

- **Small to Medium Businesses**: Team meeting coordination
- **Educational Institutions**: Class scheduling and meetings
- **Non-profit Organizations**: Volunteer and staff meetings
- **Development Teams**: Project planning and standup meetings
- **Event Management**: Conference and workshop scheduling

### Use Cases
- Daily standup meetings
- Project planning sessions
- Client meetings
- Team training sessions
- Board meetings
- Conference calls

## 🔒 Security Features

- Password hashing with bcrypt
- SQL injection prevention
- XSS protection
- Session security
- Input validation and sanitization


## 📞 Support

For technical support, feature requests, or bug reports, please contact the development team.

---

# 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---

