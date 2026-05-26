# Korlege Technical Institute - Complete Website

A full-featured educational institution website with frontend and backend capabilities.

## 📦 Files Included

### Frontend Files
- **index-with-php.html** - Main website with PHP backend integration
- **index-complete.html** - Standalone version with all JavaScript features
- **script.js** - Advanced JavaScript functionality

### Backend Files
- **api.php** - Complete PHP backend API

## ✨ Features

### Frontend Features
✅ Responsive Design
✅ Dark Mode Toggle
✅ Smooth Navigation
✅ Form Validation (Real-time)
✅ Search Functionality
✅ Image Carousel
✅ Dynamic Timetable
✅ Interactive Calendar
✅ Announcement Sticker
✅ Notifications System
✅ Mobile Friendly

### Backend Features
✅ Contact Form Processing
✅ Database Storage (MySQL)
✅ Email Notifications
✅ Announcements Management
✅ Timetable Management
✅ Input Validation & Sanitization
✅ Error Handling
✅ Security Features

## 🚀 Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL/MariaDB
- Web Server (Apache/Nginx)
- Modern Web Browser

### Installation Steps

#### 1. Database Setup
```sql
CREATE DATABASE korlege_institute;
```

#### 2. Configure PHP File
Edit `api.php` and update database credentials:
```php
private $host = 'localhost';
private $db_name = 'korlege_institute';
private $db_user = 'root';
private $db_pass = '';
```

#### 3. Configure Email Notifications
Edit `api.php` and update email settings:
```php
private $from_email = 'noreply@korlege.edu';
private $admin_email = 'admin@korlege.edu';
```

#### 4. Initialize Database
Visit: `http://localhost/path/to/api.php?action=init_database`

Or use the initialization script in the HTML file (automatically runs on first load).

#### 5. File Permissions
Ensure proper permissions on the directory:
```bash
chmod 755 /path/to/website
chmod 644 /path/to/*.php
chmod 644 /path/to/*.html
chmod 644 /path/to/error.log
```

## 📝 Usage

### Contact Form Submission
The contact form automatically submits to the PHP backend:
1. User fills out the form
2. JavaScript validates the input
3. Data is sent to `api.php`
4. PHP validates and saves to database
5. Confirmation email is sent to user
6. Admin notification is sent
7. Success message is displayed

### API Endpoints

#### POST Requests
```
api.php?action=submit_inquiry
- name (string, required)
- email (string, required)
- phone (string, optional)
- course (string, required)
- message (string, required)
```

```
api.php?action=create_announcement
- title (string, required)
- content (string, required)
```

#### GET Requests
```
api.php?action=init_database
- Initializes database tables

api.php?action=get_inquiries
- Retrieves all inquiries

api.php?action=get_announcements
- Retrieves active announcements

api.php?action=get_timetable_day&day=monday
- Retrieves timetable for specific day

api.php?action=get_timetable_week
- Retrieves full week timetable
```

## 📊 Database Schema

### inquiries Table
- id (INT, PRIMARY KEY)
- name (VARCHAR 100)
- email (VARCHAR 100)
- phone (VARCHAR 20)
- course (VARCHAR 100)
- message (TEXT)
- status (ENUM: 'new', 'reviewed', 'responded')
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

### announcements Table
- id (INT, PRIMARY KEY)
- title (VARCHAR 255)
- content (TEXT)
- status (ENUM: 'active', 'inactive')
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

### timetable Table
- id (INT, PRIMARY KEY)
- day_of_week (VARCHAR 20)
- start_time (TIME)
- end_time (TIME)
- course_name (VARCHAR 100)
- room_number (VARCHAR 50)
- instructor (VARCHAR 100)
- created_at (TIMESTAMP)

### email_logs Table
- id (INT, PRIMARY KEY)
- recipient_email (VARCHAR 100)
- subject (VARCHAR 255)
- status (ENUM: 'sent', 'failed', 'pending')
- created_at (TIMESTAMP)

## 🔒 Security Features

✅ Input Sanitization (htmlspecialchars)
✅ Input Validation (Regex patterns)
✅ SQL Prepared Statements
✅ CORS Headers
✅ Error Logging
✅ Email Validation
✅ XSS Protection

## 🎨 Customization

### Change Institute Information
Edit the HTML file and update:
- Institute Name
- Phone Number
- Email Address
- Physical Address
- Course List

### Change Colors
Update CSS variables in the style section or modify the color codes:
- Primary Color: #3498db
- Secondary Color: #2c3e50
- Success Color: #2ecc71
- Error Color: #e74c3c

### Change Courses
Edit the course list in both HTML and PHP files to match your institute's offerings.

## 🐛 Troubleshooting

### Database Connection Failed
- Check MySQL is running
- Verify credentials in api.php
- Ensure database exists

### Emails Not Sending
- Check mail() is enabled in php.ini
- Verify email configuration in api.php
- Check server mail logs
- Use proper SMTP settings if available

### Form Not Submitting
- Check browser console for JavaScript errors
- Verify api.php file exists and is accessible
- Check file permissions
- Verify database tables are created

### Dark Mode Not Working
- Clear browser cache
- Check localStorage is enabled
- Verify JavaScript console for errors

## 📱 Mobile Optimization

The website is fully responsive and works on:
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (< 768px)

## 🔧 PHP Configuration

### Recommended php.ini Settings
```
upload_max_filesize = 50M
post_max_size = 50M
memory_limit = 256M
max_execution_time = 300
display_errors = Off
log_errors = On
error_log = /path/to/error.log
```

## 📄 License

© 2024 Korlege Technical Institute. All rights reserved.

## 👨‍💻 Technical Support

For technical issues, refer to:
1. error.log file for PHP errors
2. Browser console for JavaScript errors
3. MySQL error logs for database issues

## 🎓 Course Information

The website includes the following courses:
1. Building and Construction Technology (12 months)
2. Electrical Engineering Technology (12 months)
3. Fashion and Design Technology (10 months)
4. Catering and Hospitality Management (10 months)
5. Welding and Fabrication Technology (12 months)
6. Mechanical Engineering Technology (12 months)
7. Automobile Engineering Technology (12 months)

---

**Version:** 1.0.0
**Last Updated:** 2024
**Author:** KTI Development Team
