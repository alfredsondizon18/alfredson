# Alfredson Dizon Personal Portfolio

## About the Website
This is a modern, responsive personal portfolio for Alfredson Dizon, an IT graduate and web developer. The website presents Alfredson's profile, education, skills, selected projects, contact information, and professional interests in a clean portfolio experience.

## Developer
**Name:** Alfredson Dizon  
**Role:** Web Developer / IT Graduate  
**Main technologies:** HTML, CSS, JavaScript, PHP, MySQL

## Website Features
- Responsive portfolio layout
- Animated page loader
- Constellation background effect
- Light and dark mode
- Typewriter hero text
- Interactive portrait reveal
- About profile image flip
- Project gallery and image preview
- Mobile navigation
- Admin login and logout system
- Environment-based database configuration

## Project Structure
- `index.php` - Main portfolio website
- `assets/css/` - Website stylesheets
- `assets/js/` - Website JavaScript
- `images/` - Portfolio and project images
- `admin/login.php` - Admin login page
- `admin/dashboard.php` - Protected admin dashboard
- `admin/logout.php` - Admin logout handler
- `admin/controllers/AuthController.php` - Login, authentication, and logout logic
- `config.php` - Database and environment configuration loader
- `.env` - Private database and admin credentials

## Run Locally
1. Place the project inside your XAMPP `htdocs` directory.
2. Start Apache and MySQL from the XAMPP control panel.
3. Open `http://localhost/alfredson/` in your browser.

## Admin Login
Open:

`http://localhost/alfredson/admin/login.php`

The default administrator credentials are loaded from the `.env` file.

## Configuration
Use the `.env` file to manage database and administrator settings for the local environment.


