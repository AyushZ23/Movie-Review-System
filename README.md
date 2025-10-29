# Movie Review System

A complete web application for managing and reviewing movies, built with PHP, MySQL, HTML, CSS (Bootstrap), and JavaScript.

## 📋 Features

### User Management
- User registration with password hashing (bcrypt)
- Secure login system with session management
- Two user roles: **Admin** and **Normal User**

### Admin Features
- Add, edit, and delete movies
- Manage movie details (title, genre, description, year, poster)
- View all reviews
- Delete inappropriate reviews
- Dashboard with statistics

### User Features
- Browse all movies on the homepage
- View detailed movie information
- See average ratings and review counts
- Post reviews with 1-5 star ratings
- Edit and delete own reviews
- User profile with review history

### Technical Features
- PDO database connection (SQL injection protection)
- Password hashing using PHP's `password_hash()`
- Session-based authentication
- Image upload for movie posters
- Responsive Bootstrap 5 design
- Interactive star rating system with JavaScript
- Clean and modern UI

## 🗂️ Project Structure

```
WP_MP/
├── config/
│   └── db.php                 # Database connection
├── includes/
│   ├── header.php             # Common header with navigation
│   └── footer.php             # Common footer
├── admin/
│   ├── dashboard.php          # Admin dashboard
│   ├── add_movie.php          # Add new movie
│   ├── edit_movie.php         # Edit existing movie
│   └── delete_movie.php       # Delete movie
├── user/
│   └── profile.php            # User profile and reviews
├── assets/
│   ├── css/
│   │   └── style.css          # Custom styling
│   ├── js/
│   │   └── script.js          # JavaScript functionality
│   └── images/                # Movie poster uploads
├── database.sql               # Database setup script
├── index.php                  # Homepage (movie listing)
├── movie.php                  # Movie details and reviews
├── login.php                  # Login page
├── register.php               # Registration page
└── logout.php                 # Logout handler
```

## 🛠️ Installation & Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server (or XAMPP/WAMP)

### Step 1: Database Setup

1. Create a new MySQL database:
   ```sql
   CREATE DATABASE movie_review_system;
   ```

2. Import the database schema:
   - Open phpMyAdmin or MySQL command line
   - Import the `database.sql` file
   - Or run: `mysql -u root -p movie_review_system < database.sql`

### Step 2: Configure Database Connection

Edit `config/db.php` if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'movie_review_system');
```

### Step 3: Set Up File Permissions

Ensure the `assets/images/` directory is writable:
```bash
chmod 755 assets/images/
```

### Step 4: Access the Application

1. Place the project in your web server's document root
2. Access via browser: `http://localhost/WP_MP/`

## 👤 Default Login Credentials

**Admin Account:**
- Username: `admin`
- Password: `admin123`

## 📊 Database Schema

### users
- `user_id` (INT, Primary Key, Auto Increment)
- `username` (VARCHAR, Unique)
- `email` (VARCHAR, Unique)
- `password` (VARCHAR, Hashed)
- `role` (ENUM: 'admin', 'user')
- `created_at` (TIMESTAMP)

### movies
- `movie_id` (INT, Primary Key, Auto Increment)
- `title` (VARCHAR)
- `genre` (VARCHAR)
- `description` (TEXT)
- `release_year` (INT)
- `poster` (VARCHAR, filename)
- `created_at` (TIMESTAMP)

### reviews
- `review_id` (INT, Primary Key, Auto Increment)
- `movie_id` (INT, Foreign Key)
- `user_id` (INT, Foreign Key)
- `rating` (INT, 1-5)
- `review_text` (TEXT)
- `status` (ENUM: 'pending', 'approved')
- `created_at` (TIMESTAMP)

## 🔒 Security Features

- **Password Hashing**: Uses PHP's `password_hash()` with bcrypt
- **SQL Injection Protection**: PDO prepared statements
- **XSS Prevention**: `htmlspecialchars()` on all output
- **Session Management**: Secure session handling
- **Access Control**: Role-based permissions
- **File Upload Validation**: Type and size checks

## 🎨 Technologies Used

- **Backend**: PHP 7.4+ with PDO
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript (ES6)
- **Framework**: Bootstrap 5.3
- **Icons**: Font Awesome 6.4

## 📝 Usage Guide

### For Regular Users:
1. Register a new account
2. Browse movies on the homepage
3. Click on a movie to see details
4. Write reviews and rate movies (1-5 stars)
5. Manage your reviews from your profile

### For Admins:
1. Login with admin credentials
2. Access the admin dashboard
3. Add new movies with posters
4. Edit or delete existing movies
5. Moderate user reviews

## 🔧 Customization

### Change Color Scheme
Edit `assets/css/style.css` and modify the CSS variables:
```css
:root {
    --primary-color: #0d6efd;
    --secondary-color: #6c757d;
    /* ... */
}
```

### Add More Features
- Email verification
- Password reset
- Advanced search/filter
- Movie categories
- User ratings for reviews
- Social sharing

## ⚠️ Notes

- Sample movies are included in `database.sql`
- Movie posters are stored in `assets/images/`
- Default poster placeholders are shown when no image is uploaded
- Reviews are automatically approved (can be modified for moderation)

## 📄 License

This project is open source and available for educational purposes.

## 🤝 Support

For issues or questions, please refer to the code comments or contact the developer.

---

**Built with ❤️ using PHP, MySQL, Bootstrap & JavaScript**
