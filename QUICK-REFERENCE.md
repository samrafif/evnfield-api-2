# Evnfield - Quick Reference Card

## Installation (Windows)
```powershell
# Extract the zip file, then:
cd evnfield
.\setup.ps1
```

## Start Server
```powershell
.\start.bat
```
OR
```powershell
php artisan serve
```

## Access Points
- **Admin Panel:** http://localhost:8000/admin/events
- **API Base:** http://localhost:8000/api

## Default Logins

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@evnfield.com | password |
| Organizer | organizer@evnfield.com | password |
| Attendee | attendee@evnfield.com | password |

## Common Commands

### Database
```powershell
# Run migrations
php artisan migrate

# Seed admin users
php artisan db:seed --class=AdminSeeder

# Reset database
php artisan migrate:fresh --seed
```

### Cache
```powershell
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### Development
```powershell
# View routes
php artisan route:list

# Tinker (REPL)
php artisan tinker
```

## API Quick Test

### 1. Register
```powershell
Invoke-RestMethod -Uri "http://localhost:8000/api/register" -Method Post -Body (@{
    name = "Test User"
    email = "test@test.com"
    password = "password"
    password_confirmation = "password"
    role = "attendee"
} | ConvertTo-Json) -ContentType "application/json"
```

### 2. Login
```powershell
$res = Invoke-RestMethod -Uri "http://localhost:8000/api/login" -Method Post -Body (@{
    email = "admin@evnfield.com"
    password = "password"
} | ConvertTo-Json) -ContentType "application/json"

$token = $res.token
```

### 3. Get Events
```powershell
Invoke-RestMethod -Uri "http://localhost:8000/api/events" -Headers @{
    "Authorization" = "Bearer $token"
}
```

## File Structure

```
evnfield/
├── setup.ps1              # Automated setup
├── start.bat              # Quick start
├── test-api.ps1           # API testing
├── README.md              # Full documentation
├── WINDOWS-INSTALL.md     # Windows guide
├── API-DOCUMENTATION.md   # API reference
├── PROJECT-SUMMARY.md     # This project summary
├── Evnfield-API.postman_collection.json
├── app/
├── database/
├── routes/
└── resources/
```

## Troubleshooting

### Can't connect to database
1. Start MySQL in XAMPP/WAMP
2. Check `.env` database settings
3. Create database: `CREATE DATABASE evnfield;`

### Port 8000 in use
```powershell
php artisan serve --port=8080
```

### Class not found
```powershell
composer dump-autoload
```

### Permission errors
Run PowerShell as Administrator

## API Endpoints Cheat Sheet

### Auth
- POST `/api/register` - Register user
- POST `/api/login` - Login
- POST `/api/logout` - Logout
- GET `/api/me` - Get current user

### Events
- GET `/api/events` - List events
- POST `/api/events` - Create event (organizer/admin)
- GET `/api/events/{id}` - Get event
- PUT `/api/events/{id}` - Update event (owner/admin)
- DELETE `/api/events/{id}` - Delete event (owner/admin)

### Registration
- POST `/api/events/{id}/register` - Register for event
- GET `/api/my-registrations` - My registrations
- GET `/api/events/{id}/attendees` - Event attendees (owner/admin)
- GET `/api/events/{id}/qr-code` - Get QR code

### Check-in/Check-out
- POST `/api/check-in` - Check-in with QR
- POST `/api/check-out` - Check-out with QR

## Error Codes
- **200** OK
- **201** Created
- **400** Bad Request
- **401** Unauthorized
- **403** Forbidden
- **404** Not Found
- **409** Conflict (already registered, event full, etc.)
- **422** Validation Error

## Security Notes

### QR Code
- HMAC SHA-256 secured
- Unique per registration
- Prevents duplication/stalking

### API
- Token-based auth (Sanctum)
- Role-based access control
- Owner verification

## Important Files

| File | Purpose |
|------|---------|
| `.env` | Configuration |
| `composer.json` | Dependencies |
| `routes/api.php` | API routes |
| `routes/web.php` | Web routes |
| `database/migrations/` | DB schema |
| `app/Models/` | Data models |
| `app/Http/Controllers/` | Logic |

## Production TODO
- [ ] Change default passwords
- [ ] Set secure `EVNFIELD_QR_SECRET`
- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] Configure email
- [ ] Set up SSL

## Need Help?
1. Check logs: `storage/logs/laravel.log`
2. Read: `WINDOWS-INSTALL.md`
3. Read: `API-DOCUMENTATION.md`
4. Import Postman collection for testing

---
**Version:** 1.0.0 | **Framework:** Laravel 11 | **License:** MIT
