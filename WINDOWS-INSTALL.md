# Evnfield - Windows Installation Guide

## Prerequisites

Before installing Evnfield, ensure you have:

1. **XAMPP** or **WAMP** or **Laragon** installed (includes PHP, MySQL, Apache)
   - Download from: https://www.apachefriends.org/
   - Ensure PHP 8.2 or higher

2. **Composer** installed
   - Download from: https://getcomposer.org/download/
   - Verify: `composer --version`

3. **Node.js** (optional, for admin panel UI)
   - Download from: https://nodejs.org/
   - Verify: `node --version`

## Quick Installation

### Option 1: Automated Setup (Recommended)

1. Open PowerShell in the project directory
2. Run the setup script:
   ```powershell
   .\setup.ps1
   ```
3. Follow the prompts
4. Start the server:
   ```powershell
   .\start.bat
   ```

### Option 2: Manual Setup

#### Step 1: Install Dependencies
```powershell
composer install
```

#### Step 2: Environment Configuration
```powershell
copy .env.example .env
```

Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=evnfield
DB_USERNAME=root
DB_PASSWORD=

EVNFIELD_QR_SECRET=change-this-to-random-secret
```

#### Step 3: Generate Application Key
```powershell
php artisan key:generate
```

#### Step 4: Create Database

Open phpMyAdmin (http://localhost/phpmyadmin) and create database:
```sql
CREATE DATABASE evnfield;
```

#### Step 5: Run Migrations
```powershell
php artisan migrate
```

#### Step 6: Seed Admin User
```powershell
php artisan db:seed --class=AdminSeeder
```

#### Step 7: Install UI (for Admin Panel)
```powershell
composer require laravel/ui
php artisan ui bootstrap --auth
npm install
npm run build
```

#### Step 8: Start Server
```powershell
php artisan serve
```

## Access Points

- **Admin Panel**: http://localhost:8000/admin/events
- **API Base**: http://localhost:8000/api

## Default Credentials

### Admin
- Email: admin@evnfield.com
- Password: password

### Organizer
- Email: organizer@evnfield.com
- Password: password

### Attendee
- Email: attendee@evnfield.com
- Password: password

## Testing the API

### Option 1: PowerShell Test Script
```powershell
.\test-api.ps1
```

### Option 2: Postman
1. Open Postman
2. Import `Evnfield-API.postman_collection.json`
3. Set the `baseUrl` variable to `http://localhost:8000/api`
4. Start testing endpoints

### Option 3: cURL (in PowerShell)
```powershell
# Register a user
Invoke-RestMethod -Uri "http://localhost:8000/api/register" -Method Post -Body (@{
    name = "Test User"
    email = "test@example.com"
    password = "password123"
    password_confirmation = "password123"
    role = "attendee"
} | ConvertTo-Json) -ContentType "application/json"

# Login
$response = Invoke-RestMethod -Uri "http://localhost:8000/api/login" -Method Post -Body (@{
    email = "admin@evnfield.com"
    password = "password"
} | ConvertTo-Json) -ContentType "application/json"

$token = $response.token

# Get events
Invoke-RestMethod -Uri "http://localhost:8000/api/events" -Method Get -Headers @{
    "Authorization" = "Bearer $token"
}
```

## Troubleshooting

### "Class not found" errors
```powershell
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

### Database connection errors
- Verify MySQL is running in XAMPP/WAMP/Laragon
- Check database credentials in `.env`
- Ensure database exists

### Port 8000 already in use
```powershell
php artisan serve --port=8080
```

### Permission errors
- Run PowerShell as Administrator
- Check folder permissions

## Project Structure

```
evnfield/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── API/          # API Controllers
│   │   │   └── Admin/        # Admin Panel Controllers
│   │   └── Middleware/       # Custom Middleware
│   ├── Models/               # Eloquent Models
│   └── Services/             # Business Logic
├── database/
│   ├── migrations/           # Database Migrations
│   └── seeders/              # Database Seeders
├── routes/
│   ├── api.php              # API Routes
│   └── web.php              # Web Routes (Admin)
└── resources/
    └── views/
        └── admin/           # Admin Panel Views

```

## Next Steps

1. Change default passwords
2. Update `EVNFIELD_QR_SECRET` in `.env`
3. Configure email settings (optional)
4. Read the main README.md for API documentation
5. Start creating events via Admin Panel

## Support

For issues, check:
1. Laravel logs: `storage/logs/laravel.log`
2. Apache/MySQL logs in XAMPP
3. README.md for detailed API docs
