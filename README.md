# 🚀 TinkerProto - Arduino & Electronics Learning Platform

Complete educational website for learning Arduino and electronics prototyping built with Core PHP, SQLite, and Bootstrap 5.

## 📋 Features

- ✅ **Public Website**
  - Homepage with featured projects
  - Browse all projects with difficulty filters
  - Detailed project pages with steps, components, and videos
  - Learning resources and tutorials
  - Community project submissions
  - TinkerProto Starter Kit details
  - Contact form
  - About page

- ✅ **Admin Panel**
  - Secure login system (username: `admin`, password: `proto123`)
  - Full CRUD for projects
  - Image and PDF uploads
  - Community project approval system
  - Dashboard with statistics

- ✅ **Database**
  - Projects management
  - TinkerProto kit items
  - Community submissions
  - Admin authentication

## 🛠️ Installation Instructions

### Step 1: Database Setup

**SQLite Database (No MySQL required!):**

1. Run the setup script:
   ```bash
   php setup_sqlite.php
   ```
2. The database file `tinkerproto_db.sqlite` will be created automatically with all tables and sample data
3. No MySQL server needed - SQLite is file-based and much easier!

### Step 2: Database Connection

The database connection is already configured in `includes/db.php` for SQLite. No configuration needed!

### Step 3: Set Permissions

Ensure the `uploads` directory is writable:
- `uploads/images/` - for project and community images
- `uploads/pdfs/` - for project PDF guides

### Step 4: Access the Website

**Public Website:**
- URL: `http://localhost/proto/`
- Browse projects, learn, community, etc.

**Admin Panel:**
- URL: `http://localhost/proto/admin/`
- Username: `admin`
- Password: `proto123`

## 📁 Project Structure

```
/proto
│
├── /admin/                 # Admin panel
│   ├── index.php          # Login & Dashboard
│   ├── add_project.php    # Add new project
│   ├── edit_project.php   # Edit project
│   ├── delete_project.php # Delete project
│   └── approve_community.php # Approve community projects
│
├── /includes/             # Reusable components
│   ├── db.php            # Database connection
│   ├── header.php        # Site header/navigation
│   └── footer.php        # Site footer
│
├── /uploads/              # Upload directories
│   ├── /images/          # Project images
│   └── /pdfs/            # PDF guides
│
├── index.php              # Homepage
├── projects.php           # All projects listing
├── project.php            # Single project detail
├── learn.php              # Learning resources
├── community.php          # Community submissions
├── buy.php                # TinkerProto Starter Kit
├── contact.php            # Contact form
├── about.php              # About page
├── style.css              # Custom styles
├── database.sql           # Database schema & data
└── README.md              # This file
```

## 🎨 Design Specifications

- **Font:** Poppins (400, 600, 700)
- **Primary Color:** #0072ff (Blue)
- **Accent Color:** #ffcc00 (Yellow)
- **Background:** #f8f9fa (Light Gray)
- **Framework:** Bootstrap 5.3.0
- **Icons:** Bootstrap Icons 1.10.5

## 🔐 Admin Features

### Default Admin Credentials
- **Username:** admin
- **Password:** proto123

**Note:** Change the password in production! Use PHP's `password_hash()` function.

### Admin Capabilities
- Add/Edit/Delete projects
- Upload project images and PDFs
- Rich text editor for project steps (TinyMCE)
- Approve or reject community submissions
- View statistics dashboard

## 🗄️ Database Tables

1. **projects** - Arduino/electronics projects
2. **tinkerproto_kit** - Starter kit components list
3. **community_projects** - User-submitted projects
4. **admins** - Admin authentication

## 📦 Sample Data Included

- 6 sample projects (Beginner to Advanced)
- 35 TinkerProto Starter Kit components
- 3 approved community projects
- 1 admin user

## 🚀 Quick Start Commands

```bash
# Navigate to project directory
cd C:\xampp\htdocs\proto

# Create SQLite database (one command!)
php setup_sqlite.php

# That's it! No MySQL server needed.
```

## 🔧 Configuration

### Change Database Location (if needed)
Edit `includes/db.php`:
```php
define('DB_PATH', __DIR__ . '/../tinkerproto_db.sqlite');
```

### Email Configuration (Contact Form)
Edit `contact.php` - uncomment the `mail()` function and configure your SMTP server.

### File Upload Limits
Check `.htaccess` or `php.ini` for:
- `upload_max_filesize`
- `post_max_size`

## 🛡️ Security Features

- PDO prepared statements (SQL injection protection)
- Password hashing (bcrypt via `password_hash()`)
- XSS protection via `htmlspecialchars()`
- CSRF protection recommended for production
- PHP execution disabled in uploads directory
- Session-based admin authentication

## 📱 Responsive Design

Fully responsive and mobile-friendly using Bootstrap 5 grid system:
- Mobile: < 768px
- Tablet: 768px - 991px
- Desktop: ≥ 992px

## 🎯 Target Audience

- DIY Electronics Enthusiasts
- College Engineering Students
- School STEM Clubs
- Arduino Beginners
- Makers and Hobbyists

## 🔗 Related Projects

**TinkerElectro** (https://tinkering.in)
- Focuses on basic electronics theory
- Circuit fundamentals and components
- Complements TinkerProto perfectly

## 📄 License

Educational project for TinkerProto platform.

## 🤝 Support

- **Email:** info@tinkering.in
- **WhatsApp:** +91 98765 43210
- **Telegram:** @tinkerproto

## 🎓 Credits

Built with ❤️ for makers and learners by the TinkerProto team.

---

**Note:** This is a complete, production-ready educational website. Make sure to:
1. Change admin password before deploying
2. Configure email settings for contact form
3. Update social media links in footer
4. Add real payment gateway integration for kit sales
5. Set up proper SSL certificate (HTTPS)

