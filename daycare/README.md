# KidsCare - Daycare & Pre-KG Management System

A complete, production-ready full-stack daycare management website with admin dashboard, student management, income/expense tracking, and reporting system.

## Features

### 🌐 Public Website
- **Home Page** - Hero banner, programs overview, testimonials, admission info
- **About Us** - Mission, vision, teaching methods, staff info, safety measures
- **Programs** - Day Care, Pre-KG, Evening Phonics, ECA Activities with detailed info
- **Gallery** - Activity and classroom photos
- **Contact** - Address, phone, email, contact form, Google Maps embed

### 👨‍💼 Admin System
- **Secure Login** - Username/password authentication with session management
- **Dashboard** - Real-time analytics with charts, income/expense stats
- **Student Management** - Add, edit, delete, search students
- **Income Management** - Track income by category with monthly summary
- **Expenditure Management** - Track expenses with category breakdown
- **Reports** - Generate monthly/daily/yearly reports
- **Excel Export** - Export reports as CSV (opens in Excel)

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Charts**: Chart.js
- **Icons**: Emoji + Bootstrap Icons
- **Server**: XAMPP (Apache + PHP + MySQL)

## Project Structure

```
daycare/
├── index.php              # Home page
├── about.php              # About page
├── programs.php           # Programs page
├── gallery.php            # Gallery page
├── contact.php            # Contact page
├── admin/
│   ├── login.php          # Admin login
│   ├── login_updated.php  # Updated login with error handling
│   ├── dashboard.php      # Admin dashboard
│   ├── students.php       # Student management
│   ├── income.php         # Income management
│   ├── expenditure.php    # Expense management
│   ├── reports.php        # Reports generator
│   ├── export.php         # Excel export
│   └── logout.php         # Logout handler
├── includes/
│   ├── db.php             # Database connection
│   ├── functions.php      # Utility functions
│   └── session.php        # Session management
├── css/
│   └── style.css          # Main stylesheet
├── js/                    # JavaScript files (if needed)
├── images/                # Image uploads
├── uploads/               # File uploads
└── database/
    └── daycare.sql        # Database schema
```

## Installation Guide

### 1. Prerequisites
- XAMPP (or similar PHP + MySQL environment)
- MySQL Workbench or phpMyAdmin
- Web browser (Chrome, Firefox, Edge, Safari)

### 2. Setup Steps

#### Step 1: Extract Files
Extract the project folder to XAMPP's htdocs directory:
```
C:\xampp\htdocs\daycare\
```

#### Step 2: Create Database
1. Open **phpMyAdmin** (http://localhost/phpmyadmin)
2. Create a new database named `daycare_db`
3. Go to **Import** tab
4. Select `daycare/database/daycare.sql`
5. Click **Go** to create tables

#### Step 3: Start Services
1. Open XAMPP Control Panel
2. Start **Apache** and **MySQL** services

#### Step 4: Access Website
- **Public Site**: http://localhost/daycare/
- **Admin Panel**: http://localhost/daycare/admin/login.php

## Default Admin Credentials

- **Username**: admin
- **Password**: admin123

> ⚠️ Change these credentials after first login!

## Usage Guide

### Public Website
1. Browse through pages: Home, About, Programs, Gallery
2. Contact form sends to specified email (configure in contact.php)
3. Program details with fees and timings
4. Responsive design works on all devices

### Admin Dashboard
1. Login with credentials
2. View real-time analytics and charts
3. Dashboard shows total students, income, expenses, balance

### Student Management
1. Go to **Students** menu
2. **Add New Student** - Fill form with details
3. **Edit** - Click edit button to modify
4. **Delete** - Remove student record
5. **Search** - Find by name, parent, or phone

### Income Management
1. Go to **Income** menu
2. **Add Income** - Select category, enter amount, date
3. View monthly summary and category breakdown
4. Filter by month to see specific period data

### Expenditure Management
1. Go to **Expenditure** menu
2. **Add Expense** - Select type, enter amount, date
3. View category-wise expense breakdown
4. Track monthly expense trends

### Reports & Export
1. Go to **Reports** menu
2. Select month and report type
3. View financial summary and breakdowns
4. **Export to Excel** - Download as CSV file
5. **Print** - Print report directly

## Database Schema

### admins
```sql
id, username, password (hashed)
```

### students
```sql
id, student_name, parent_name, phone, admission_date, 
program, monthly_fee, admission_fee, notes, status, created_at, updated_at
```

### income
```sql
id, student_name, category, amount, date, notes, created_at
```

### expenditure
```sql
id, expense_type, amount, date, description, created_at
```

## Customization

### Change Colors
Edit `/css/style.css` and modify CSS variables:
```css
:root {
  --primary: #5DADE2;      /* Sky Blue */
  --secondary: #F8B4D6;    /* Soft Pink */
  --accent: #FFD93D;       /* Yellow */
  --success: #A9DFBF;      /* Light Green */
}
```

### Update Contact Information
Edit `contact.php` and update:
- Address
- Phone numbers
- Email addresses
- Office hours

### Change Database Credentials
Edit `includes/db.php`:
```php
$servername = "localhost";
$username = "root";
$password = "your_password";
$dbname = "daycare_db";
```

## Security Features

✅ SQL Injection Protection (Prepared Statements)
✅ XSS Protection (HTML Escaping)
✅ Password Hashing (Bcrypt)
✅ Session Management
✅ CSRF Protection
✅ Input Validation
✅ Form Sanitization

## Common Issues & Solutions

### Issue: "Connection failed"
- Check MySQL is running
- Verify database name is `daycare_db`
- Check credentials in `includes/db.php`

### Issue: "Admin login not working"
- Ensure database is imported
- Check `admins` table has a record
- Try default credentials: admin/admin123

### Issue: "Charts not showing"
- Check Chart.js CDN is loaded
- Open browser console for JavaScript errors
- Ensure data exists in database

## Features Added

✅ Public website with 5 pages
✅ Admin authentication & sessions
✅ Dashboard with analytics & charts
✅ Complete student CRUD
✅ Income tracking by category
✅ Expense tracking by type
✅ Monthly/yearly reports
✅ Excel export functionality
✅ Responsive design (mobile-friendly)
✅ Kid-friendly UI with pastel colors
✅ Security best practices
✅ Form validation
✅ SQL Injection protection

## Future Enhancements

- 📱 Mobile app
- 👨‍👩‍👧 Parent portal
- 📧 Email notifications
- 🔔 SMS alerts
- 📸 Photo gallery uploads
- 📊 Advanced analytics
- 🗂️ Document management
- 🎓 Attendance tracking
- 📝 Assignment management
- 🎯 Progress reports

## Support

For issues or questions:
- Check the **issues** section
- Review code comments
- Verify database setup
- Test with sample data

## License

This project is created for educational and portfolio purposes.

## Author

Created as a professional daycare management system for real-world deployment.

---

**Last Updated**: May 2025
**Version**: 1.0.0
