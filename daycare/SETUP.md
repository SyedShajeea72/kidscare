# KidsCare - Quick Start Guide

## ⚡ 5-Minute Setup

### 1️⃣ Extract & Move Files
```
C:\xampp\htdocs\daycare\
```

### 2️⃣ Import Database
1. Open http://localhost/phpmyadmin
2. Create database: `daycare_db`
3. Import: `database/daycare.sql`

### 3️⃣ Start XAMPP
- Apache ✓
- MySQL ✓

### 4️⃣ Visit Website
```
Public:  http://localhost/daycare/
Admin:   http://localhost/daycare/admin/login.php
```

### 5️⃣ Login Credentials
```
Username: admin
Password: admin123
```

---

## 📁 Files Overview

| File | Purpose |
|------|---------|
| index.php | Home page |
| about.php | About us |
| programs.php | Programs & fees |
| gallery.php | Photo gallery |
| contact.php | Contact form |
| admin/dashboard.php | Admin dashboard |
| admin/students.php | Student management |
| admin/income.php | Income tracking |
| admin/expenditure.php | Expense tracking |
| admin/reports.php | Reports & analytics |
| admin/export.php | Excel export |
| includes/db.php | Database connection |
| includes/functions.php | Helper functions |
| includes/session.php | Session management |
| css/style.css | Main stylesheet |
| database/daycare.sql | Database schema |

---

## 🎯 Key Features

### Public Site
✅ Home page with hero banner
✅ About page with mission/vision
✅ Programs page with fees
✅ Gallery with activities
✅ Contact form

### Admin Panel
✅ Dashboard with charts
✅ Student management (Add/Edit/Delete)
✅ Income tracking
✅ Expense tracking
✅ Monthly reports
✅ Excel export

---

## 🔧 Configuration

### Database Connection
Edit: `includes/db.php`
```php
$servername = "localhost";
$username = "root";
$password = "";           // Change if needed
$dbname = "daycare_db";
```

### Contact Information
Edit: `contact.php`
- Address
- Phone
- Email

### Colors & Styling
Edit: `css/style.css`
- Modify `:root` variables for colors
- Change fonts, spacing, etc.

---

## 📊 Admin Dashboard

### Statistics Cards
- Total Students
- Monthly Income
- Monthly Expenses
- Net Balance

### Charts
- Income vs Expense Bar Chart
- Income by Category Pie Chart
- Recent Transactions

### Quick Actions
- Add Student
- Add Income
- Add Expense
- Generate Report

---

## 👨‍👩‍👧 Student Management

### Add Student
1. Click "Add New Student"
2. Fill form with details
3. Select program & fees
4. Save

### Edit Student
1. Click "Edit" button
2. Modify details
3. Save changes

### Delete Student
1. Click "Delete" button
2. Confirm deletion

### Search Student
1. Enter name, parent, or phone
2. Click Search

---

## 💰 Income Management

### Categories
- Monthly Fee
- Admission Fee
- Day Care Fee
- ECA Fee
- Phonics Fee

### Features
✅ Add income entries
✅ Filter by month
✅ Category summary
✅ Monthly summary

---

## 💸 Expenditure Management

### Categories
- Rent
- Staff Salary
- Electricity
- Water Bill
- Food/Snacks
- Toys
- Books
- Cleaning
- Transport
- Miscellaneous

### Features
✅ Track expenses
✅ Category breakdown
✅ Monthly totals
✅ Balance calculation

---

## 📄 Reports

### Report Types
1. **Monthly Report** - Current month summary
2. **Daily Report** - Day-wise breakdown
3. **Yearly Report** - Full year analytics

### Export Options
✅ Export to Excel (CSV format)
✅ Print report
✅ View on screen

---

## 🔐 Security Notes

- ✅ Passwords are hashed (Bcrypt)
- ✅ SQL injection protection
- ✅ Session validation
- ✅ Input sanitization

### Change Admin Password
1. Go to phpMyAdmin
2. Find `admins` table
3. Update password (must be bcrypt hashed)

Or use this PHP snippet:
```php
$new_password = password_hash("newpassword", PASSWORD_BCRYPT);
// Update in database
```

---

## 🎨 Color Scheme

| Color | Usage |
|-------|-------|
| Sky Blue (#5DADE2) | Primary color |
| Soft Pink (#F8B4D6) | Secondary |
| Yellow (#FFD93D) | Accent |
| Light Green (#A9DFBF) | Success |
| Light Red (#F5B7B1) | Danger/Warning |

---

## 📱 Responsive Design

Website works on:
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (< 768px)

---

## ⚠️ Important Notes

1. **Database**: Always backup `daycare_db` before updates
2. **Credentials**: Change default admin password
3. **Contact Info**: Update with actual business details
4. **Images**: Add real daycare photos to `/images/`
5. **Emails**: Configure email sending in contact.php

---

## 🚀 Deployment

### Hosting Requirements
- PHP 7.4+
- MySQL 5.7+
- Apache with mod_rewrite
- SSL certificate (HTTPS)

### Before Going Live
1. [ ] Update all contact information
2. [ ] Add real images & photos
3. [ ] Change admin credentials
4. [ ] Configure email service
5. [ ] Set up backups
6. [ ] Enable HTTPS
7. [ ] Add privacy policy
8. [ ] Test all forms
9. [ ] Optimize database

---

## 📞 Support Resources

- **PHP**: https://www.php.net/docs.php
- **MySQL**: https://dev.mysql.com/doc/
- **Bootstrap**: https://getbootstrap.com/docs/5.0/
- **Chart.js**: https://www.chartjs.org/docs/latest/

---

## ✅ Checklist Before Launch

- [ ] Database imported successfully
- [ ] All pages load without errors
- [ ] Admin login works
- [ ] Charts display correctly
- [ ] Forms save data properly
- [ ] Excel export works
- [ ] Mobile responsive
- [ ] Contact information updated
- [ ] Admin password changed
- [ ] Backup strategy in place

---

**Version**: 1.0.0
**Last Updated**: May 2025
