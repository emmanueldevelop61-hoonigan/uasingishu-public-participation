# Uasin Gishu Public Participation Website

A complete web-based public participation platform for the County Government of Uasin Gishu, Kenya.

## Features

### For Citizens
- User Registration & Login
- Submit Feedback & Grievances (with reference tracking)
- Anonymous reporting option
- Browse & Register for Events/Forums
- Access Budget Documents
- Participate in Consultations/Surveys
- View News & Announcements
- Dashboard to track submissions

### For Administrators
- Admin Dashboard with statistics
- Manage all feedback submissions
- Create & manage events
- Upload budget documents
- Create consultations/surveys
- User management
- Response management

## Technology Stack

- **Backend:** PHP 7.4+
- **Database:** MySQL/MariaDB
- **Frontend:** HTML5, CSS3, JavaScript
- **Server:** Apache (via XAMPP)
- **Styling:** Custom CSS with CSS Variables & Gradients
- **Icons:** Font Awesome 6

## Installation Guide

### Step 1: Install XAMPP
1. Download XAMPP from https://www.apachefriends.org/
2. Install XAMPP on your computer (Windows/Mac/Linux)
3. Start **Apache** and **MySQL** services from XAMPP Control Panel

### Step 2: Setup Project Files
1. Copy all project files to: C:\xampp\htdocs\uasingishu\ (Windows) or /Applications/XAMPP/htdocs/uasingishu/ (Mac)
2. Your folder structure should look like:

   htdocs/uasingishu/
   |-- config.php
   |-- index.php
   |-- login.php
   |-- register.php
   |-- logout.php
   |-- dashboard.php
   |-- feedback.php
   |-- budget.php
   |-- events.php
   |-- participate.php
   |-- about.php
   |-- style.css
   |-- database.sql
   |-- uploads/ (create this folder)

### Step 3: Create Database
1. Open your browser and go to: http://localhost/phpmyadmin
2. Click "New" to create a database
3. Name it: uasingishu_pp
4. Click "Import" tab
5. Choose the database.sql file from your project folder
6. Click "Go" to import

### Step 4: Configure Database Connection
Open config.php and update if needed:

    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');      // Default XAMPP username
    define('DB_PASS', '');          // Default XAMPP password (empty)
    define('DB_NAME', 'uasingishu_pp');

### Step 5: Access the Website
Open your browser and go to:
    http://localhost/uasingishu/

## Default Login Credentials

**Admin Account:**
- Email: admin@uasingishu.go.ke
- Password: admin123

**IMPORTANT:** Change the default admin password immediately after first login!

## File Structure

    uasingishu/
    |-- config.php              # Database config & helper functions
    |-- index.php               # Homepage
    |-- login.php               # User login
    |-- register.php            # User registration
    |-- logout.php              # Logout handler
    |-- dashboard.php           # User/Admin dashboard
    |-- feedback.php            # Submit feedback/grievances
    |-- budget.php              # Budget transparency page
    |-- events.php              # Events & forums listing
    |-- participate.php         # Participation channels info
    |-- about.php               # About page
    |-- style.css               # Main stylesheet (colorful & modern)
    |-- database.sql            # Database schema & sample data
    |-- uploads/                # Upload directory for documents

## Color Scheme

The website uses a vibrant, modern color palette:

| Color | Hex | Usage |
|-------|-----|-------|
| Primary Blue | #1e40af | Headers, buttons, links |
| Primary Light | #3b82f6 | Hover states, accents |
| Secondary Green | #059669 | Success states, positive actions |
| Accent Orange | #f59e0b | CTAs, highlights, badges |
| Warm Red | #dc2626 | Errors, warnings, important |
| Purple | #7c3aed | Special sections, variety |
| Dark | #1f2937 | Text, footer backgrounds |

## Responsive Design

The website is fully responsive and works on:
- Desktop computers
- Mobile phones
- Tablets

## Security Features

- Password hashing (bcrypt)
- SQL injection prevention (PDO prepared statements)
- XSS protection (htmlspecialchars)
- Session management
- Input sanitization
- CSRF protection ready

## Next Steps / Enhancements

To further improve the platform, consider adding:

1. Chart.js for budget visualization charts
2. PHPMailer for email notifications
3. reCAPTCHA for form spam prevention
4. MPESA API integration for payments
5. SMS Gateway (Africa's Talking) for SMS alerts
6. File upload handling for documents
7. Search functionality across all content
8. Multi-language support (English, Kiswahili, Kalenjin)
9. Accessibility improvements (ARIA labels, keyboard nav)
10. API endpoints for mobile app integration

## Support

For technical support or questions:
- Email: publicparticipation@uasingishu.go.ke
- Phone: 053-2016000

---

**County Government of Uasin Gishu**
*Empowering Citizens, Building Together*
