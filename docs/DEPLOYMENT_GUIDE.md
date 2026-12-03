# Elmwood International School Management System
# Production & Local Deployment Guide

This document provides complete, production-ready, step-by-step instructions for deploying the **Elmwood International School Management System & Parent Portal** across local development environments, cPanel / shared web hosting, and dedicated Linux VPS servers (Ubuntu / Debian).

---

## Table of Contents
1. [System Architecture & Prerequisites](#1-system-architecture--prerequisites)
2. [Local Deployment (Windows / XAMPP)](#2-local-deployment-windows--xampp)
3. [Local Deployment (macOS / Linux)](#3-local-deployment-macos--linux)
4. [Production Deployment (cPanel / Shared Hosting)](#4-production-deployment-cpanel--shared-hosting)
5. [Production Deployment (Linux VPS - Ubuntu / Nginx / Apache)](#5-production-deployment-linux-vps---ubuntu--nginx--apache)
6. [Database Setup & Migration (`database/elmwood_school.sql`)](#6-database-setup--migration-databaseelmwood_schoolsql)
7. [Environment Configuration & Security Hardening](#7-environment-configuration--security-hardening)
8. [SSL / HTTPS Configuration](#8-ssl--https-configuration)
9. [Scheduled Maintenance & Automated Backups](#9-scheduled-maintenance--automated-backups)
10. [Troubleshooting & Frequently Encountered Issues](#10-troubleshooting--frequently-encountered-issues)

---

## 1. System Architecture & Prerequisites

The Elmwood International School platform is engineered with a **pure PHP 8+ MVC architecture** and zero heavy external framework dependencies (no Laravel, Node.js, or Composer runtime required), ensuring lightning-fast load times, low RAM overhead, and seamless deployment on virtually any PHP-enabled web server.

### Server Requirements
| Component | Minimum Specification | Recommended Specification |
| :--- | :--- | :--- |
| **PHP Version** | PHP 8.1.0 | PHP 8.2 or PHP 8.3 |
| **Database Server** | MySQL 5.7+ / MariaDB 10.3+ | MySQL 8.0+ / MariaDB 10.6+ |
| **Web Server** | Apache 2.4+ (`mod_rewrite` enabled) or Nginx 1.18+ | Apache 2.4+ with HTTP/2 or Nginx |
| **RAM** | 512 MB | 1 GB or higher |
| **Disk Space** | 200 MB (app & schema) | 5 GB+ (for student photos & document storage) |

### Required PHP Extensions
Ensure the following standard PHP extensions are enabled in your `php.ini`:
- `pdo` & `pdo_mysql` (Database connectivity)
- `session` (User authentication & role-based access control)
- `fileinfo` (MIME-type validation for photo and receipt uploads)
- `mbstring` (Multibyte string handling)
- `openssl` (Secure token generation and cryptographic hashing)
- `json` (REST/JSON API responses for GPS and pickup verification)
- `gd` or `imagick` *(optional, recommended for profile photo resizing)*

---

## 2. Local Deployment (Windows / XAMPP)

XAMPP is the standard local development environment for Windows.

### Step 1: Copy Project Files
Place the project directory into the XAMPP `htdocs` root:
```text
C:\xampp\htdocs\1_ElmWood
```

### Step 2: Start Apache & MySQL Services
1. Open the **XAMPP Control Panel**.
2. Click **Start** for **Apache**.
3. Click **Start** for **MySQL**.
4. Ensure both modules turn green and show active port numbers (typically `80, 443` for Apache and `3306` for MySQL).

### Step 3: Import the Database
1. Open your web browser and navigate to **phpMyAdmin**:
   ```text
   http://localhost/phpmyadmin
   ```
2. Click the **Import** tab at the top.
3. Click **Choose File** and select:
   ```text
   C:\xampp\htdocs\1_ElmWood\database\elmwood_school.sql
   ```
4. Click **Go** (bottom of page).
5. The script automatically executes `CREATE DATABASE IF NOT EXISTS elmwood_school;` and seeds all tables, relations, and demo credentials.

*Alternative CLI Import via PowerShell:*
```powershell
C:\xampp\mysql\bin\mysql.exe -u root -p -e "source C:/xampp/htdocs/1_ElmWood/database/elmwood_school.sql;"
```
*(Press Enter when prompted for password if your local root has no password).*

### Step 4: Verify Database Configuration
Check [config/database.php](file:///c:/xampp/htdocs/1_ElmWood/config/database.php):
```php
return [
    'host'     => '127.0.0.1',
    'port'     => 3306,
    'database' => 'elmwood_school',
    'username' => 'root',
    'password' => '', // Default XAMPP password is empty
    'charset'  => 'utf8mb4'
];
```

### Step 5: Test the Application
Open your browser and navigate to:
```text
http://localhost/1_ElmWood/public/
```
You should see the Elmwood International School homepage with full brand styling (`#fafaea` background and `#5d7936` forest green navigation).

---

## 3. Local Deployment (macOS / Linux)

For developers using macOS (Homebrew / MAMP / Valet) or Linux (Ubuntu / Fedora / Arch):

### Step 1: Clone or Move Files
```bash
cd /var/www/html # or ~/Sites on macOS
git clone <repository_url> elmwood_school
cd elmwood_school
```

### Step 2: Set Directory Permissions
Ensure the web server process (`www-data`, `_www`, or `apache`) has read and write permissions to the writable storage directories:
```bash
sudo chown -R www-data:www-data /var/www/html/elmwood_school
sudo chmod -R 755 /var/www/html/elmwood_school
sudo chmod -R 775 /var/www/html/elmwood_school/storage
sudo chmod -R 775 /var/www/html/elmwood_school/public/uploads
```

### Step 3: Apache VirtualHost Setup (Recommended)
Create `/etc/apache2/sites-available/elmwood.local.conf`:
```apache
<VirtualHost *:80>
    ServerName elmwood.local
    DocumentRoot /var/www/html/elmwood_school/public

    <Directory /var/www/html/elmwood_school/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/elmwood_error.log
    CustomLog ${APACHE_LOG_DIR}/elmwood_access.log combined
</VirtualHost>
```
Enable the site and `mod_rewrite`:
```bash
sudo a2enmod rewrite
sudo a2ensite elmwood.local.conf
sudo systemctl restart apache2
```
Add to `/etc/hosts`:
```text
127.0.0.1   elmwood.local
```
Navigate to `http://elmwood.local` in your browser.

---

## 4. Production Deployment (cPanel / Shared Hosting)

Most institutional shared hosting plans utilize cPanel. Follow these instructions for a clean and secure installation.

### Method A: Subdomain or Dedicated Addon Domain (Recommended)
If deploying to a domain (e.g. `portal.elmwood.ac.ug` or `school.elmwood.ac.ug`):
1. In cPanel, navigate to **Domains** or **Subdomains**.
2. When creating the domain, set the **Document Root** directly to:
   ```text
   /home/username/elmwood_school/public
   ```
3. Upload the entire project directory to `/home/username/elmwood_school/` (outside `public_html`).
4. This ensures your application source code, configuration files, and database credentials are completely inaccessible from the public web.

### Method B: Deploying Directly in `public_html` (Standard Shared Hosting)
If your cPanel provider forces `public_html` as the root and does not allow changing document roots:
1. Upload the entire project to `/home/username/elmwood_school/`.
2. Move the contents of `public/` (index.php, `.htaccess`, assets, uploads) directly into `public_html/`.
3. In `public_html/index.php`, edit lines 8-12 to update the path references:
   ```php
   // Change:
   require_once __DIR__ . '/../config/app.php';
   // To:
   require_once __DIR__ . '/../elmwood_school/config/app.php';
   ```
4. Verify your `.htaccess` file is present in `public_html`.

### Step 2: Create Database in cPanel
1. Navigate to **cPanel > MySQL® Database Wizard**.
2. Create database: `username_elmwood`.
3. Create database user: `username_elmwooduser` with a strong random password.
4. Assign **ALL PRIVILEGES** to the user for this database.
5. Go to **phpMyAdmin** in cPanel.
6. Select `username_elmwood` on the left.
7. Click **Import**, choose `database/elmwood_school.sql`, and click **Go**.

### Step 3: Update Database Credentials
Edit `config/database.php` via cPanel File Manager:
```php
return [
    'host'     => 'localhost',
    'port'     => 3306,
    'database' => 'username_elmwood',
    'username' => 'username_elmwooduser',
    'password' => 'YourStrongProductionPasswordHere!',
    'charset'  => 'utf8mb4'
];
```

---

## 5. Production Deployment (Linux VPS - Ubuntu / Nginx / Apache)

For deployment on a dedicated Ubuntu 22.04 or 24.04 LTS server (DigitalOcean, AWS EC2, Linode, Hetzner, etc.).

### Step 1: Install Required Packages
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mariadb-server php8.2 php8.2-fpm php8.2-mysql \
    php8.2-mbstring php8.2-xml php8.2-curl php8.2-gd php8.2-zip unzip git ufw
```

### Step 2: Configure MariaDB
```bash
sudo mysql_secure_installation
```
Log in to MySQL and create the database:
```sql
CREATE DATABASE elmwood_school CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'elmwood_user'@'localhost' IDENTIFIED BY 'StrongRandomPassword2026!';
GRANT ALL PRIVILEGES ON elmwood_school.* TO 'elmwood_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```
Import the database schema:
```bash
mysql -u elmwood_user -p elmwood_school < /var/www/elmwood_school/database/elmwood_school.sql
```

### Step 3: Nginx Server Block Configuration
Create `/etc/nginx/sites-available/elmwood.conf`:
```nginx
server {
    listen 80;
    listen [::]:80;
    server_name portal.elmwood.ac.ug;
    root /var/www/elmwood_school/public;
    index index.php index.html;

    client_max_body_size 20M;

    # Gzip compression
    gzip on;
    gzip_types text/plain text/css application/json application/javascript text/xml application/xml application/xml+rss text/javascript image/svg+xml;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Deny access to hidden files and sensitive dotfiles
    location ~ /\. {
        deny all;
    }

    # Cache static assets
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf)$ {
        expires 30d;
        add_header Cache-Control "public, no-transform";
    }

    error_log /var/log/nginx/elmwood_error.log;
    access_log /var/log/nginx/elmwood_access.log;
}
```
Enable the configuration:
```bash
sudo ln -s /etc/nginx/sites-available/elmwood.conf /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## 6. Database Setup & Migration (`database/elmwood_school.sql`)

The repository includes a complete, fully seeded database backup:
`database/elmwood_school.sql`

### What is Included in the SQL Dump:
1. **Full Database Schema**:
   - `users`, `roles`, `user_roles`
   - `departments`, `classes`, `academic_years`, `academic_terms`
   - `students`, `parents`, `parent_students`, `staff`
   - `attendance_records`, `assessments`, `assessment_marks`, `report_cards`
   - `fee_structures`, `fee_notices`, `fee_payments`
   - `pickup_persons`, `pickup_requests`, `pickup_verifications`, `campus_settings`, `parent_location_sessions`
   - `messages`, `message_recipients`, `website_pages`, `website_announcements`, `school_events`, `school_activities`
2. **Pre-Seeded Master Data**:
   - 3 Academic Departments (EYFS, Primary KS1, Primary KS2) + SEND (AROA iCan Centre).
   - 11 Classes with formal names and nicknames (e.g. *Sprouts, Birch Grove, Cedar, Oak, Elm*).
   - Academic Year 2025/2026 with Term 1, Term 2 (active), and Term 3.
   - Comprehensive demo students across EYFS and Primary.
   - Default Campus Coordinates for GPS Geofencing (`0.34759600, 32.58252000`).
   - 6 Pre-configured operational user accounts (Super Admin, Head Teacher, Class Teacher, Parent, Security, Receptionist).

---

## 7. Environment Configuration & Security Hardening

Before going live on a public domain, complete these essential security steps:

### 1. Disable Error Display in Production
Ensure PHP does not print sensitive stack traces to public visitors. In your production `php.ini` or via `ini_set`:
```ini
display_errors = Off
display_startup_errors = Off
log_errors = On
error_log = /var/log/php/elmwood_errors.log
```

### 2. Protect Root Configuration Files
If using Apache, ensure the root `.htaccess` denies access to sensitive configuration files:
```apache
<FilesMatch "^(composer\.json|package\.json|\.env|\.git|database\.sql)">
    Order allow,deny
    Deny from all
</FilesMatch>
```

### 3. Change Default Administrative Passwords
Immediately log in and update the default passwords for all seeded demo accounts:
- Change `Admin@2026` via **Admin > Profile Settings**.
- Change `Head@2026`, `Teacher@2026`, and `Security@2026`.

### 4. File Upload Sanitization
The system's `Uploader` helper enforces:
- Strict extension whitelisting (`.jpg`, `.jpeg`, `.png`, `.pdf`).
- Real MIME-type checking via PHP `finfo_file()`.
- Renaming uploaded files to unique cryptographically random hashes (e.g. `p_66f2a8b9c1d2e.png`), preventing directory traversal or script execution.

---

## 8. SSL / HTTPS Configuration

A valid SSL/TLS certificate is **mandatory** for production to enable:
1. **Camera-based QR Code Scanning** (`html5-qrcode` requires HTTPS or localhost).
2. **W3C Geolocation API** (Browsers block GPS location sharing on unencrypted HTTP).
3. **Session & Password Security**.

### Free Automated SSL via Certbot (Let's Encrypt on Ubuntu / Nginx):
```bash
sudo apt install certbot python3-certbot-nginx -y
sudo certbot --nginx -d portal.elmwood.ac.ug
```
Follow the interactive prompts to automatically configure HTTPS redirection.

### Free SSL in cPanel:
1. Navigate to **cPanel > SSL/TLS Status**.
2. Select your domain.
3. Click **Run AutoSSL**. cPanel will issue and install a free Sectigo or Let's Encrypt certificate within minutes.

### Enforce HTTPS via `.htaccess` (Apache):
Add the following to the top of `public/.htaccess`:
```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

---

## 9. Scheduled Maintenance & Automated Backups

### Daily Database Backup Cron Job (Linux VPS)
Run `crontab -e` and add a nightly automated backup at 02:00 AM:
```bash
0 2 * * * mysqldump -u elmwood_user -p'StrongRandomPassword2026!' elmwood_school | gzip > /var/backups/elmwood_db_$(date +\%Y\%m\%d).sql.gz
```

### Storage Directory Sync (Uploads)
To back up student photos and documents to an off-site S3 bucket or remote storage:
```bash
0 3 * * * rsync -avz /var/www/elmwood_school/public/uploads/ /backup/elmwood_uploads/
```

---

## 10. Troubleshooting & Frequently Encountered Issues

### Issue 1: 404 Not Found on Portal Subpages
- **Symptom**: The homepage loads at `/`, but `/login`, `/admin/dashboard`, or `/parent/pickup` return a 404 error.
- **Cause**: Apache `mod_rewrite` is not enabled, or `.htaccess` is ignored.
- **Fix**:
  1. Enable rewrite engine: `sudo a2enmod rewrite && sudo systemctl restart apache2`.
  2. In your Apache configuration, ensure `AllowOverride All` is set for the document root directory.

### Issue 2: Camera Scanner Fails to Open on Security Phone
- **Symptom**: The camera scanner shows *"Camera access blocked"* or *"NotFoundError"*.
- **Cause**: The browser is accessing the site over plain HTTP. Mobile browsers strictly forbid camera access on non-secure origins.
- **Fix**: Install an SSL certificate (Let's Encrypt) and access the security portal via `https://...`. For local testing, use `http://localhost` or Chrome's `unsafely-treat-insecure-origin-as-secure` flag.

### Issue 3: GPS Geolocation Permission Denied
- **Symptom**: Clicking *"I Am On My Way"* displays *"GPS permission denied"*.
- **Cause**: The user clicked "Block" on the browser location permission prompt, or location services are turned off on their device.
- **Fix**:
  1. Instruct parent to tap the padlock icon next to the browser URL bar and set **Location** to **Allow**.
  2. For desktop testing without physical driving, parents can use the **Quick Geofence Testing Simulator** buttons on their pass page.

### Issue 4: Database Error "Access Denied for user..."
- **Symptom**: `Application Exception: SQLSTATE[HY000] [1045] Access denied`.
- **Cause**: Credentials in `config/database.php` do not match the database server.
- **Fix**: Open `config/database.php` and verify `username`, `password`, `host`, and `port`.

---
&copy; 2026 Elmwood International School. All Rights Reserved.
