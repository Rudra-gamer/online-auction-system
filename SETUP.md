# Tech Pavilion - Setup & Installation Guide

This document provides step-by-step instructions to set up and run the Tech Pavilion bidding platform.

---

## Prerequisites

Before starting, ensure you have:
- PHP 7.4 or higher
- MySQL/MariaDB server running
- XAMPP, WAMP, or similar local server (or Apache + PHP setup)
- Composer (optional, for dependency management)
- Git (for version control)

---

## Step 1: Initial Configuration

### 1.1 Configure Database Credentials

Edit the `.env` file in the project root:

```bash
# Database Configuration
DB_HOST=localhost
DB_NAME=Bidding
DB_USER=root
DB_PASS=

# Razorpay Payment Gateway
RAZORPAY_KEY_ID=your_key_id_here
RAZORPAY_KEY_SECRET=your_secret_here

# SMTP Configuration
SMTP_HOST=smtp.gmail.com
SMTP_USER=your_email@gmail.com
SMTP_PASS=your_app_password_here
SMTP_PORT=587
```

**Important**: 
- For Gmail: Use [App Passwords](https://myaccount.google.com/apppasswords), NOT your main password
- Never commit `.env` file to version control
- For production, use environment variables from your hosting provider

### 1.2 Directory Permissions

Ensure upload directories are writable:

```bash
chmod 755 uploads/
chmod 755 uploads/products/
chmod 755 uploads/users/
```

---

## Step 2: Database Setup

### 2.1 Create Initial Database Structure

Run the setup script to create the initial database and tables:

```bash
cd /path/to/project
php setup_db.php
```

Expected output:
```
Database 'Bidding' created or already exists.
```

### 2.2 Run Database Updates

Run the update script to add payment-related tables and columns:

```bash
php db_update.php
```

Expected output:
```
Connected to database.
Table 'password_resets' created or already exists.
Table 'payments' created or already exists.
Column 'PaymentStatus' added to Product table.
```

### 2.3 Verify Database Setup

Check that all tables were created:

```bash
php inspect_db.php
```

You should see output listing all tables and their structure.

---

## Step 3: Install Email Dependencies (Optional but Recommended)

### 3.1 Download PHPMailer

PHPMailer provides more reliable email delivery. Download it:

```bash
php download_phpmailer.php
```

Expected output:
```
Downloading PHPMailer...
Extracting PHPMailer...
PHPMailer installed successfully.
```

If PHPMailer is not installed, the system will fall back to PHP's native `mail()` function.

---

## Step 4: Verify Installation

### 4.1 Run Test Suite

Execute the test script to verify everything is working:

```bash
php run_tests.php
```

This will run various tests to ensure:
- Database connection works
- All required tables exist
- File upload functionality works
- Email sending is configured

### 4.2 Manual Testing

1. Open your browser and navigate to: `http://localhost/as`
2. You should see the homepage
3. Try registering a new user account
4. Test logging in
5. Try creating a product listing

---

## Step 5: Initial Admin Setup

### 5.1 Create Admin Account

Run the admin creation script:

```bash
php admin/add-admin.php
```

Follow the prompts to create the first admin account.

### 5.2 Access Admin Dashboard

1. Navigate to: `http://localhost/as/admin/admin-login.php`
2. Log in with the credentials you created
3. You should see the admin dashboard

---

## Step 6: Configuration for Production

### Production Checklist

- [ ] Change `.env` APP_ENV from `development` to `production`
- [ ] Set proper timezone in config.php
- [ ] Configure HTTPS/SSL certificates
- [ ] Set up database backups
- [ ] Configure error logging (not displaying errors to users)
- [ ] Set secure cookie parameters for HTTPS
- [ ] Use strong, unique Razorpay keys (not test keys)
- [ ] Use production SMTP credentials (not personal Gmail)
- [ ] Set proper file permissions (775 for writable dirs, 755 for others)
- [ ] Remove obvious placeholder data
- [ ] Enable CSRF token validation (already done by default)
- [ ] Test payment processing with real test transactions
- [ ] Set up automated database backups
- [ ] Monitor error logs regularly

### Security Hardening

```php
// In .env, set:
APP_ENV=production

// This will:
// - Disable error display to users
// - Enable error logging to file
// - Use secure cookie settings for HTTPS
```

---

## Troubleshooting

### Database Connection Error

```
Error: SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost'
```

**Solution**: Check `.env` file for correct DB_USER and DB_PASS values.

### Payment Status Error

```
Error: Payment is not enabled yet. Run db_update.php first.
```

**Solution**: Run `php db_update.php` to add the PaymentStatus column.

### Email Not Sending

1. Verify SMTP credentials in `.env`
2. For Gmail: Ensure you're using an [App Password](https://myaccount.google.com/apppasswords)
3. Check error logs: `tail -f /path/to/php/error.log`
4. PHPMailer will be used if installed; otherwise, native `mail()` is used

### Upload Not Working

1. Verify directory permissions: `ls -la uploads/`
2. Ensure `uploads/` and subdirectories have 755 permissions
3. Check PHP `upload_max_filesize` and `post_max_size` in php.ini

### Page Not Found (404)

Verify that your `.htaccess` file is present and mod_rewrite is enabled in Apache.

---

## File Structure

```
/opt/lampp/htdocs/as/
├── .env                    # Environment configuration (DO NOT commit)
├── .env.example           # Example .env template
├── .gitignore             # Git ignore rules
├── config/
│   ├── config.php         # Main configuration
│   ├── database.php       # Database connection
│   └── env.php            # Environment variable loader
├── includes/
│   ├── User.php           # User class
│   ├── Product.php        # Product class
│   ├── Razorpay.php       # Payment handling
│   └── Notification.php   # Notification system
├── public/                # Public pages
├── admin/                 # Admin panel
├── user/                  # User dashboard
├── uploads/               # User uploads (products, avatars)
│   ├── products/
│   └── users/
├── assets/                # CSS, JS, images
│   ├── css/
│   └── js/
├── setup_db.php          # Run once: creates initial DB structure
├── db_update.php         # Database schema updates
└── inspect_db.php        # Check database structure
```

---

## Key Files Explained

| File | Purpose |
|------|---------|
| `.env` | Environment variables (credentials, API keys) |
| `config/config.php` | Application-wide settings |
| `config/database.php` | Database connection setup |
| `setup_db.php` | Initialize database (run once) |
| `db_update.php` | Add new tables/columns (run after setup) |
| `download_phpmailer.php` | Install email library |
| `run_tests.php` | Verify installation |

---

## Common Workflows

### Reset Database

⚠️ **WARNING: This will delete all data!**

```bash
# 1. Drop the database
mysql -u root -p -e "DROP DATABASE IF EXISTS Bidding;"

# 2. Recreate it
php setup_db.php
php db_update.php
```

### Backup Database

```bash
mysqldump -u root -p Bidding > backup_$(date +%Y%m%d).sql
```

### Restore Database

```bash
mysql -u root -p Bidding < backup_20240316.sql
```

---

## Next Steps

1. **Customize Branding**: Update site name, logo, colors in config.php and CSS
2. **Configure Email Templates**: Modify welcome emails, password reset emails, etc.
3. **Set Up Categories**: Add custom product categories in config.php
4. **Import Sample Data**: Add test products for development/demo
5. **Deploy to Production**: Follow the production checklist above

---

## Support & Documentation

- **Project Report**: See `docs/UNIVERSITY_PROJECT_REPORT_DOCX_READY.md`
- **System Requirements**: See `docs/SRS.md`
- **Database Schema**: See database structure via `php inspect_db.php`

---

## Version History

- **v1.0** (March 2024): Initial release with core bidding functionality, payment integration, and admin panel

---

**Last Updated**: March 16, 2024
