# Security Incident Reporting System

A simple PHP and MySQL web application for Cyber Security and Digital Forensics Engineering students.

## Project Structure

- `db.php` - Database connection configuration.
- `register.php` - User registration form and processing.
- `login.php` - User login form and authentication.
- `logout.php` - Ends the user session.
- `add_incident.php` - Record security incidents.
- `view_incidents.php` - Display recorded incidents.
- `search.php` - Search incidents by incident ID.
- `index.php` - Home page and navigation.
- `database.sql` - SQL script to create the database and tables.

## Installation Instructions

1. Install PHP and MySQL on your system.
2. Place the project folder in your web server document root (e.g. `C:\xampp\htdocs\SecurityIncidentReportingSystem`).
3. Create the database and tables by importing `database.sql` in MySQL.
   - Use phpMyAdmin, MySQL Workbench, or the MySQL command line: `mysql -u root -p < database.sql`
4. Update `db.php` with your MySQL username and password if needed.
5. Open your browser and visit `http://localhost/SecurityIncidentReportingSystem/index.php`.

## GitHub Submission Commands

```bash
git init
git add .
git commit -m "Initial commit: Security Incident Reporting System"
git branch -M main
git remote add origin https://github.com/<your-username>/<repository-name>.git
git push -u origin main
```

Replace `<your-username>` and `<repository-name>` with your GitHub account and repository name.
