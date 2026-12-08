# MessageDesk — InfinityFree Deployment Guide

## Files in this package
```
index.php    ← Login & Register page
chat.php     ← Chat page (clients + admin)
api.php      ← AJAX endpoint (send/receive messages)
admin.php    ← Admin panel: see all clients + emails
logout.php   ← Clears session
config.php   ← YOUR database settings (edit this!)
setup.sql    ← Run once in phpMyAdmin to create tables
```

---

## Step-by-Step Setup on InfinityFree

### 1. Create a Free Account
- Go to https://infinityfree.com and sign up
- Create a new hosting account (free)

### 2. Create a MySQL Database
- In your InfinityFree control panel → **MySQL Databases**
- Create a new database — note the:
  - Host (e.g. `sql200.infinityfree.com`)
  - Database name (e.g. `if123456_chatdb`)
  - Username (e.g. `if123456_user`)
  - Password (you set this)

### 3. Run the SQL Setup
- Go to **phpMyAdmin** in your control panel
- Select your database
- Click the **SQL** tab
- Paste the contents of `setup.sql` and click **Go**
- This creates the `users` and `messages` tables

### 4. Edit config.php
Open `config.php` and fill in:
```php
define('DB_HOST', 'sql200.infinityfree.com'); // your actual host
define('DB_USER', 'if123456_user');           // your db username
define('DB_PASS', 'YourDbPassword');          // your db password
define('DB_NAME', 'if123456_chatdb');         // your db name

define('ADMIN_EMAIL',    'you@email.com');    // YOUR login email
define('ADMIN_PASSWORD', 'StrongPassword!'); // YOUR login password
define('ADMIN_NAME',     'Admin');
```

### 5. Upload Files
- In InfinityFree control panel → **File Manager** (or use FTP)
- Navigate to `htdocs` folder
- Upload ALL 7 files there

### 6. Done! Visit your site
- Go to `https://yoursite.infinityfreeapp.com`
- You'll see the login page

---

## How It Works

### As Admin (you):
1. Go to your site, sign in with the email/password you set in `config.php`
2. You'll see the chat page with a sidebar listing all clients
3. Click any client to open their conversation
4. Go to `/admin.php` to see all registered client emails and details

### As a Client:
1. Visit the site, click **Register**, fill in name/email/password
2. Sign in — they land directly in the chat with you (Admin)
3. They can type messages or paste links

### Chat Features:
- Messages auto-refresh every 2 seconds (no page reload needed)
- Links are auto-detected and become clickable
- All messages stored permanently in MySQL
- Admin can chat with each client separately

---

## Security Notes
- Passwords are stored **hashed** (bcrypt) — never plain text
- Sessions protect all pages — can't access chat without login
- Admin credentials are in `config.php` only (not in the database)
- Consider adding HTTPS (InfinityFree supports free SSL)
