# TaskFlow - Simple Task Management App

A clean, production-ready task management application built with the LAMP stack (Linux, Apache, MySQL, PHP). TaskFlow provides a simple yet powerful interface for managing your daily tasks with a RESTful API backend.

## 📋 Table of Contents

- [Overview](#overview)
- [Tech Stack](#tech-stack)
- [Features](#features)
- [Project Structure](#project-structure)
- [Installation](#installation)
- [Database Setup](#database-setup)
- [Configuration](#configuration)
- [API Documentation](#api-documentation)
- [Usage](#usage)
- [Screenshots](#screenshots)
- [Security Features](#security-features)
- [Troubleshooting](#troubleshooting)

## 🎯 Overview

TaskFlow is a lightweight task management system that allows users to:
- Create, read, update, and delete tasks
- Organize tasks by status (pending, in progress, completed)
- Set task priorities (low, medium, high)
- Add due dates and descriptions
- Filter tasks by status
- Access tasks via a RESTful API

The application is built with pure PHP (no frameworks), uses PDO for secure database access, and features a responsive vanilla JavaScript frontend.

## 🛠 Tech Stack

- **Linux**: Unix-like operating system (Ubuntu, CentOS, etc.)
- **Apache**: Web server (2.4+)
- **MySQL**: Database server (5.7+ or MariaDB 10.2+)
- **PHP**: Server-side scripting (7.4+ or 8.0+)
- **Frontend**: HTML5, CSS3, Vanilla JavaScript (ES6+)
- **Database Access**: PDO with prepared statements

## ✨ Features

### Core Features
- ✅ Create new tasks with title, description, status, priority, and due date
- ✅ List all tasks with filtering by status
- ✅ Update existing tasks (edit any field)
- ✅ Delete tasks with confirmation
- ✅ Responsive design (mobile-friendly)
- ✅ Real-time form validation
- ✅ RESTful API for all operations

### Additional Features
- 🔒 Secure database access using PDO prepared statements
- 📱 Fully responsive UI
- 🎨 Clean, modern interface
- ⚡ Fast and lightweight
- 🔍 Input validation and error handling
- 📊 JSON API responses
- 🎯 Status-based filtering

## 📁 Project Structure

```
TaskFlow/
├── config/
│   ├── database.php          # Database connection class
│   ├── env.example           # Environment variables template
│   └── .env                  # Environment variables (create from example)
├── public/
│   ├── index.php             # Main application entry point
│   └── api/
│       └── index.php         # API endpoint handler
├── src/
│   ├── controllers/
│   │   └── ApiController.php # API request handler
│   └── models/
│       ├── Task.php          # Task model (database operations)
│       └── User.php          # User model (for future auth)
├── views/                    # HTML templates (if needed)
├── assets/
│   ├── css/
│   │   └── style.css         # Main stylesheet
│   └── js/
│       └── app.js            # Frontend JavaScript
├── database/
│   └── schema.sql            # Database schema and migrations
├── .htaccess                 # Apache rewrite rules
└── README.md                 # This file
```

## 🚀 Installation

### Prerequisites

- Linux-based server or local development environment
- Apache web server (2.4+)
- MySQL 5.7+ or MariaDB 10.2+
- PHP 7.4+ or 8.0+ with extensions:
  - `pdo`
  - `pdo_mysql`
  - `json`
  - `mbstring`

### Step 1: Clone or Download

```bash
# If using git
git clone <repository-url> TaskFlow
cd TaskFlow

# Or download and extract the project files
```

### Step 2: Set Up Web Server

#### Option A: XAMPP (Local Development)

1. Install XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Copy the TaskFlow folder to `C:\xampp\htdocs\` (Windows) or `/opt/lampp/htdocs/` (Linux)
3. Access via `http://localhost/TaskFlow/public/`

#### Option B: LAMP Stack (Linux Server)

1. Place project files in `/var/www/html/taskflow/` or your web root
2. Set proper permissions:
   ```bash
   sudo chown -R www-data:www-data /var/www/html/taskflow
   sudo chmod -R 755 /var/www/html/taskflow
   ```

#### Option C: Apache Virtual Host (Recommended for Production)

Create a virtual host configuration:

```apache
<VirtualHost *:80>
    ServerName taskflow.local
    DocumentRoot /path/to/TaskFlow/public
    
    <Directory /path/to/TaskFlow/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/taskflow_error.log
    CustomLog ${APACHE_LOG_DIR}/taskflow_access.log combined
</VirtualHost>
```

Enable the site and restart Apache:
```bash
sudo a2ensite taskflow.conf
sudo systemctl restart apache2
```

### Step 3: Configure PHP

Ensure PHP has the required extensions enabled:

```bash
# Check installed extensions
php -m | grep -E 'pdo|pdo_mysql|json|mbstring'

# Install if missing (Ubuntu/Debian)
sudo apt-get install php-mysql php-mbstring
```

## 💾 Database Setup

### Step 1: Create Database

1. Access MySQL:
   ```bash
   mysql -u root -p
   ```

2. Import the schema:
   ```bash
   mysql -u root -p < database/schema.sql
   ```

   Or manually:
   ```sql
   mysql -u root -p
   source /path/to/TaskFlow/database/schema.sql
   ```

### Step 2: Verify Database

```sql
USE taskflow;
SHOW TABLES;
SELECT * FROM tasks;
```

You should see the `users` and `tasks` tables with sample data.

## ⚙️ Configuration

### Environment Variables

1. Copy the example environment file:
   ```bash
   cp config/env.example config/.env
   ```

2. Edit `config/.env` with your database credentials:
   ```env
   DB_HOST=localhost
   DB_NAME=taskflow
   DB_USER=root
   DB_PASS=your_password_here
   APP_ENV=development
   APP_DEBUG=true
   ```

### Database Connection

The application uses the `Database` singleton class in `config/database.php`. It automatically loads environment variables from `config/.env`.

If you prefer to hardcode credentials (not recommended for production), edit `config/database.php` directly.

## 📡 API Documentation

TaskFlow provides a RESTful API for all CRUD operations. All responses are in JSON format.

### Base URL
```
http://your-domain/api
```

### Endpoints

#### 1. List All Tasks
**GET** `/api`

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "user_id": null,
            "title": "Welcome to TaskFlow",
            "description": "This is your first task.",
            "status": "pending",
            "priority": "medium",
            "due_date": null,
            "created_at": "2024-01-01 12:00:00",
            "updated_at": "2024-01-01 12:00:00"
        }
    ],
    "count": 1
}
```

#### 2. Get Single Task
**GET** `/api?id=1`

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "title": "Welcome to TaskFlow",
        "description": "This is your first task.",
        "status": "pending",
        "priority": "medium",
        "due_date": null,
        "created_at": "2024-01-01 12:00:00",
        "updated_at": "2024-01-01 12:00:00"
    }
}
```

#### 3. Create Task
**POST** `/api`

**Request Body:**
```json
{
    "title": "New Task",
    "description": "Task description",
    "status": "pending",
    "priority": "medium",
    "due_date": "2024-12-31"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Task created successfully",
    "data": {
        "id": 2,
        "title": "New Task",
        "description": "Task description",
        "status": "pending",
        "priority": "medium",
        "due_date": "2024-12-31",
        "created_at": "2024-01-01 12:00:00",
        "updated_at": "2024-01-01 12:00:00"
    }
}
```

#### 4. Update Task
**PUT** `/api?id=1`

**Request Body:**
```json
{
    "title": "Updated Task",
    "status": "completed",
    "priority": "high"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Task updated successfully",
    "data": {
        "id": 1,
        "title": "Updated Task",
        "status": "completed",
        "priority": "high",
        "updated_at": "2024-01-01 13:00:00"
    }
}
```

#### 5. Delete Task
**DELETE** `/api?id=1`

**Response:**
```json
{
    "success": true,
    "message": "Task deleted successfully"
}
```

### Error Responses

All error responses follow this format:
```json
{
    "success": false,
    "message": "Error message",
    "errors": {
        "field_name": "Validation error message"
    }
}
```

### Status Codes

- `200` - Success
- `201` - Created
- `400` - Bad Request (validation errors)
- `404` - Not Found
- `405` - Method Not Allowed
- `500` - Internal Server Error

### Example API Usage (cURL)

```bash
# List all tasks
curl http://localhost/api

# Get single task
curl http://localhost/api?id=1

# Create task
curl -X POST http://localhost/api \
  -H "Content-Type: application/json" \
  -d '{"title":"New Task","status":"pending","priority":"medium"}'

# Update task
curl -X PUT http://localhost/api?id=1 \
  -H "Content-Type: application/json" \
  -d '{"title":"Updated Task","status":"completed"}'

# Delete task
curl -X DELETE http://localhost/api?id=1
```

## 💻 Usage

### Web Interface

1. Open your browser and navigate to:
   ```
   http://localhost/TaskFlow/public/
   ```
   or
   ```
   http://taskflow.local/
   ```

2. **Create a Task:**
   - Fill in the task form
   - Click "Create Task"

3. **Edit a Task:**
   - Click "Edit" on any task card
   - Modify the fields
   - Click "Update Task"

4. **Delete a Task:**
   - Click "Delete" on any task card
   - Confirm the deletion

5. **Filter Tasks:**
   - Use the filter buttons (All, Pending, In Progress, Completed)
   - Tasks are filtered in real-time

### API Usage

The API can be consumed by any HTTP client, including:
- JavaScript fetch API (as used in the frontend)
- cURL
- Postman
- Mobile applications
- Other web services

## 📸 Screenshots

### Main Dashboard
![Main Dashboard](screenshots/dashboard.png)
*Clean interface showing all tasks with filtering options*

### Create Task Form
![Create Task](screenshots/create-task.png)
*Form for creating new tasks with all fields*

### Task Cards
![Task Cards](screenshots/task-cards.png)
*Individual task cards with status badges and action buttons*

### Mobile View
![Mobile View](screenshots/mobile.png)
*Responsive design optimized for mobile devices*

> **Note:** Screenshots are placeholders. Replace with actual screenshots after deployment.

## 🔒 Security Features

- ✅ **PDO Prepared Statements**: All database queries use prepared statements to prevent SQL injection
- ✅ **Input Validation**: Server-side and client-side validation
- ✅ **XSS Protection**: HTML escaping in JavaScript output
- ✅ **Error Handling**: Sensitive errors hidden in production mode
- ✅ **Security Headers**: X-Content-Type-Options, X-Frame-Options, X-XSS-Protection
- ✅ **Directory Listing Disabled**: Prevents directory browsing
- ✅ **Environment Variables**: Database credentials stored in `.env` file (not in version control)

## 🐛 Troubleshooting

### Database Connection Errors

**Error:** "Database connection failed"

**Solutions:**
1. Verify MySQL service is running:
   ```bash
   sudo systemctl status mysql
   ```

2. Check database credentials in `config/.env`

3. Ensure database exists:
   ```sql
   SHOW DATABASES;
   ```

4. Check user permissions:
   ```sql
   GRANT ALL PRIVILEGES ON taskflow.* TO 'your_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

### 404 Errors on API Routes

**Error:** API endpoints return 404

**Solutions:**
1. Ensure `.htaccess` is in the correct location
2. Enable Apache mod_rewrite:
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```
3. Check Apache `AllowOverride` is set to `All` in your virtual host

### PHP Errors Not Displaying

**Solution:** Enable debug mode in `config/.env`:
```env
APP_DEBUG=true
```

### CORS Issues

If accessing the API from a different domain, update CORS headers in `src/controllers/ApiController.php`.

## 📝 License

This project is open source and available for educational and commercial use.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📧 Support

For issues and questions, please open an issue on the repository or contact the development team.

---

**Built with ❤️ using the LAMP Stack**

