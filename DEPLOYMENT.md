# 🚀 Deployment Guide - TinkerProto

## Quick Deployment Steps

### 1. Upload Files to Server

Upload all project files to your web hosting server via:
- **FTP/SFTP** (FileZilla, WinSCP, etc.)
- **cPanel File Manager**
- **Git** (if your hosting supports it)

**Required files:**
- All PHP files
- `database.sql` (SQLite schema)
- `setup_sqlite.php` (database setup script)
- `uploads/` directory (with proper permissions)

**Do NOT upload:**
- `tinkerproto_db.sqlite` (will be created on server)
- `.git/` directory (if using Git)

### 2. Set Up Database on Server

**Via SSH (Recommended):**
```bash
cd /path/to/your/website
php setup_sqlite.php
```

**Via cPanel Terminal:**
```bash
php setup_sqlite.php
```

**Via Browser:**
1. Visit: `https://yourdomain.com/setup_sqlite.php`
2. Database will be created automatically
3. Delete `setup_sqlite.php` after setup for security

### 3. Set File Permissions

**Via SSH:**
```bash
chmod 755 uploads/
chmod 755 uploads/images/
chmod 755 uploads/pdfs/
chmod 666 tinkerproto_db.sqlite  # After database is created
```

**Via cPanel:**
- Set `uploads/` folder permissions to `755`
- Set `tinkerproto_db.sqlite` file permissions to `666` (read/write)

### 4. Verify Installation

Visit: `https://yourdomain.com/verify_db.php`

You should see:
- ✅ Tables found
- 📊 Projects: 6
- 📦 Kit items: 35
- 👥 Community projects: 3
- 🔐 Admins: 1

### 5. Access Your Website

**Public Website:**
- `https://yourdomain.com/`

**Admin Panel:**
- `https://yourdomain.com/admin/`
- Username: `admin`
- Password: `proto123`
- ⚠️ **Change password immediately after first login!**

---

## Hosting Requirements

### Minimum Requirements:
- **PHP 7.4+** (PHP 8.x recommended)
- **SQLite extension** (usually enabled by default)
- **Apache/Nginx** web server
- **Write permissions** for database file and uploads directory

### Recommended Hosting Providers:

1. **Shared Hosting:**
   - cPanel-based hosts (most support SQLite)
   - Examples: Bluehost, SiteGround, HostGator

2. **VPS/Cloud:**
   - DigitalOcean, Linode, AWS EC2
   - Full control over server configuration

3. **Free Hosting:**
   - 000webhost, InfinityFree (check SQLite support)
   - Some may have limitations

---

## Security Checklist

After deployment:

- [ ] Delete `setup_sqlite.php` from server
- [ ] Delete `verify_db.php` from server (optional)
- [ ] Change admin password
- [ ] Set proper file permissions (755 for folders, 644 for files)
- [ ] Enable HTTPS/SSL certificate
- [ ] Update `includes/db.php` if database path needs adjustment
- [ ] Configure `.htaccess` for security (if using Apache)

---

## Troubleshooting

### Database Connection Error
- Ensure `tinkerproto_db.sqlite` file exists
- Check file permissions (should be writable)
- Verify SQLite extension is enabled: `php -m | grep sqlite`

### Upload Errors
- Check `uploads/` folder permissions (755)
- Verify PHP `upload_max_filesize` and `post_max_size` settings
- Check disk space on server

### 500 Internal Server Error
- Check PHP error logs
- Verify PHP version (7.4+)
- Check file permissions

### Admin Login Not Working
- Verify database was created correctly
- Check if `admins` table has data
- Clear browser cookies/cache

---

## Post-Deployment

1. **Test all features:**
   - Browse projects
   - View project details
   - Submit community project
   - Admin login
   - Add/edit/delete projects
   - Upload images

2. **Backup regularly:**
   - Download `tinkerproto_db.sqlite` file
   - Backup `uploads/` directory

3. **Monitor:**
   - Check error logs regularly
   - Monitor disk space
   - Review security logs

---

## Git Deployment (Advanced)

If your hosting supports Git:

```bash
# On server
git clone git@github.com:dhruvsaidava/Proto.git
cd Proto
php setup_sqlite.php
# Configure web server to point to this directory
```

For updates:
```bash
git pull origin master
```

---

## Need Help?

- **Email:** info@tinkering.in
- **GitHub Issues:** https://github.com/dhruvsaidava/Proto/issues

---

**Happy Deploying! 🚀**

