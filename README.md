# Vaulto - Resource Management System

A professional web-based resource management system for organizing links, attachments, and text content with category-based organization.

## Features

### 🔐 Authentication
- Secure user registration and login
- Password hashing with bcrypt
- Session management
- SQL injection protection

### 📁 Category Management
- Create custom categories
- Organize resources by category
- Visual card-based interface
- Real-time category filtering

### 💾 Storage System
- **Links** - Save and organize web URLs
- **Attachments** - Upload multiple files (images, PDFs, documents)
- **Text** - Store text content and notes
- Filter by content type within categories
- View files directly in browser
- Secure file storage per user

### 🎨 Professional UI
- Modern gradient design
- Responsive layout (mobile-friendly)
- Collapsible sidebar
- Smooth animations
- Card-based interface
- 5-column grid layout

## Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Security**: PDO prepared statements, password hashing

## Installation

### 1. Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled

### 2. Database Setup
```bash
# Import the database
mysql -u root -p < database.sql
```

Or use phpMyAdmin:
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Click "Import" tab
3. Select `database.sql`
4. Click "Go"

### 3. Configuration
Edit `config/database.php` with your credentials:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'resource_management');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 4. File Permissions
```bash
# Create uploads directory and set permissions
mkdir uploads
chmod 755 uploads
```

### 5. Access Application
- Place files in your web server directory (htdocs/www)
- Access via: `http://localhost/your-folder/`

## Default Login

**Username:** `admin`  
**Password:** `admin123`

⚠️ **Important:** Change the default password after first login!

## Project Structure

```
vaulto/
├── api/                    # API endpoints
│   ├── add_category.php   # Create categories
│   ├── add_storage.php    # Add storage items
│   └── view_file.php      # View/download files
├── config/
│   └── database.php       # Database configuration
├── css/
│   ├── dashboard.css      # Dashboard styling
│   └── style.css          # Login/register styling
├── pages/
│   ├── categories.php     # Categories page
│   └── storage.php        # Storage page
├── uploads/               # User uploaded files
├── database.sql           # Database schema
├── index.php              # Main dashboard
├── login.php              # Login page
├── register.php           # Registration page
├── logout.php             # Logout handler
├── view_text.php          # Text content viewer
└── README.md              # Documentation
```

## Usage Guide

### Creating Categories
1. Navigate to **Categories** page
2. Click **Add** button
3. Enter category name
4. Click **Submit**

### Adding Storage Items
1. Navigate to **Storage** page
2. Click **Add** button in top bar
3. Fill in the form:
   - **Title**: Item name
   - **Category**: Select from dropdown
   - **Type**: Choose Link, Attachment, or Text
   - **Content**: Enter URL, upload files, or add text
4. Click **Submit**

### Filtering Content
- Click category tabs to filter by category
- Use type filter buttons (All/Links/Attachments/Text) within categories
- View items by clicking the "View" button on each card

### Sidebar Navigation
- Click the arrow button (top-left) to collapse/expand sidebar
- Collapsed state is saved automatically

## Security Features

- ✅ Password hashing (bcrypt)
- ✅ Prepared statements (SQL injection prevention)
- ✅ Session-based authentication
- ✅ File upload validation
- ✅ User-isolated file storage
- ✅ XSS protection (htmlspecialchars)

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Deployment

### Production Checklist
1. ✅ Change default admin password
2. ✅ Update database credentials
3. ✅ Set proper file permissions (755 for folders, 644 for files)
4. ✅ Enable HTTPS
5. ✅ Configure PHP error reporting (off in production)
6. ✅ Set up regular database backups
7. ✅ Review security settings

### Recommended PHP Settings
```ini
upload_max_filesize = 50M
post_max_size = 50M
max_execution_time = 300
memory_limit = 256M
```

## Troubleshooting

### Database Connection Failed
- Check credentials in `config/database.php`
- Ensure MySQL service is running
- Verify database exists

### File Upload Issues
- Check `uploads/` folder permissions (755 or 777)
- Verify PHP upload settings
- Check available disk space

### Login Issues
- Clear browser cookies/cache
- Check session configuration in PHP
- Verify user exists in database

## License

This project is open source and available for personal and commercial use.

## Support

For issues and questions, please refer to the documentation or contact support.

---

**Version:** 1.0.0  
**Last Updated:** November 2025  
**Developed by:** Trishaki Technologies
