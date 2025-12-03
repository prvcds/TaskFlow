# Quick Setup Guide

## Quick Start (5 minutes)

### 1. Database Setup
```bash
mysql -u root -p < database/schema.sql
```

### 2. Configuration
```bash
cp config/env.example config/.env
# Edit config/.env with your database credentials
```

### 3. Web Server Configuration

#### Option A: DocumentRoot = public/ (Recommended)
Point your Apache DocumentRoot to the `public/` directory:
```apache
DocumentRoot /path/to/TaskFlow/public
```

Then access: `http://localhost/`

#### Option B: DocumentRoot = project root
Keep DocumentRoot at project root and use the root `.htaccess` file.

Access: `http://localhost/TaskFlow/public/`

### 4. Apache Modules
Ensure these modules are enabled:
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### 5. Permissions (Linux)
```bash
sudo chown -R www-data:www-data /path/to/TaskFlow
sudo chmod -R 755 /path/to/TaskFlow
```

### 6. Test
Visit `http://localhost/` (or your configured URL)

## Troubleshooting

- **404 on assets**: Check that asset paths match your DocumentRoot setup
- **Database errors**: Verify credentials in `config/.env`
- **API not working**: Check `.htaccess` and mod_rewrite

See README.md for detailed documentation.

