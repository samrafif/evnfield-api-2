# Evnfield Event Management System - Project Summary

## Project Overview
Complete Laravel-based Event Management API with Admin Panel implementing secure QR code-based check-in/check-out system.

## What's Included

### Core Features
- User Authentication (Admin, Organizer, Attendee roles)
- Event CRUD operations
- Venue management
- Registration system with capacity tracking
- HMAC SHA-256 secured QR code generation
- Check-in/Check-out tracking with validation
- Admin panel for event management

### Files Created
1. **Migrations** (4 files)
   - Users table with role-based access
   - Venues table
   - Events table with relationships
   - Registrations table with QR security

2. **Models** (4 files)
   - User with role checks
   - Event with business logic
   - Venue
   - Registration with relationships

3. **Controllers** (5 files)
   - AuthController - User authentication
   - EventController (API) - Event CRUD
   - RegistrationController - Event registration
   - CheckInController - Check-in/out logic
   - EventController (Admin) - Admin panel

4. **Services** (2 files)
   - QRCodeService - HMAC security implementation
   - EventService - Business logic layer

5. **Views** (4 files)
   - Admin layout
   - Events list
   - Event create form
   - Event edit form

6. **Routes** (3 files)
   - API routes
   - Web routes (admin panel)
   - Console routes

7. **Configuration**
   - Environment example
   - Config file for QR secret
   - Composer dependencies
   - Bootstrap configuration

8. **Utilities**
   - PowerShell setup script
   - Windows batch start script
   - API test script
   - Postman collection
   - Admin seeder

9. **Documentation**
   - Main README
   - Windows installation guide
   - Complete API documentation

## Quick Start (Windows)

```powershell
# 1. Run setup
.\setup.ps1

# 2. Start server
.\start.bat

# 3. Access admin panel
# http://localhost:8000/admin/events
# Login: admin@evnfield.com / password
```

## Key Security Features

### QR Code Security
- HMAC SHA-256 algorithm
- Prevents ticket duplication
- Protects against stalking/targeted attacks
- Time-based nonce generation

### Access Control
- Laravel Sanctum token authentication
- Role-based permissions
- Owner verification for resources
- Protected admin panel

## Database Schema

```
users
├── id
├── name, email, password
├── role (admin, organizer, attendee)
└── timestamps

venues
├── id
├── name, address, city, state, country
└── timestamps

events
├── id
├── organizer_id → users
├── venue_id → venues
├── title, description
├── status (active, cancelled, completed)
├── capacity, current_attendees
├── start_time, end_time
└── timestamps

registrations
├── id
├── event_id → events
├── user_id → users
├── ticket_nonce (HMAC)
├── is_inside
├── last_checkin, last_checkout
└── timestamps
```

## API Endpoints Summary

### Authentication
- POST /api/register
- POST /api/login
- POST /api/logout
- GET /api/me

### Events
- GET /api/events
- POST /api/events
- GET /api/events/{id}
- PUT /api/events/{id}
- DELETE /api/events/{id}

### Registration
- POST /api/events/{id}/register
- GET /api/my-registrations
- GET /api/events/{id}/attendees
- GET /api/events/{id}/qr-code

### Check-in/Check-out
- POST /api/check-in
- POST /api/check-out

## Testing

### Option 1: PowerShell Script
```powershell
.\test-api.ps1
```

### Option 2: Postman
Import: `Evnfield-API.postman_collection.json`

### Option 3: Admin Panel
Navigate to: http://localhost:8000/admin/events

## Technology Stack

- **Framework:** Laravel 11
- **Authentication:** Laravel Sanctum
- **Database:** MySQL 8.0+
- **Frontend:** Bootstrap 5 (Admin Panel)
- **Security:** HMAC SHA-256 (QR Codes)
- **API:** RESTful JSON

## Files Structure

```
evnfield/
├── app/
│   ├── Http/Controllers/
│   ├── Models/
│   ├── Services/
│   └── Middleware/
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
├── resources/views/admin/
├── config/
├── public/
├── bootstrap/
├── setup.ps1 (Windows setup)
├── start.bat (Quick start)
├── test-api.ps1 (API testing)
├── composer.json
├── .env.example
├── README.md
├── WINDOWS-INSTALL.md
└── API-DOCUMENTATION.md
```

## Production Checklist

- [ ] Change all default passwords
- [ ] Generate secure EVNFIELD_QR_SECRET
- [ ] Set APP_ENV=production
- [ ] Set APP_DEBUG=false
- [ ] Configure email settings
- [ ] Set up SSL/HTTPS
- [ ] Configure proper database backup
- [ ] Enable rate limiting
- [ ] Set up monitoring

## Support Resources

1. **Main README.md** - Complete project documentation
2. **WINDOWS-INSTALL.md** - Step-by-step Windows setup
3. **API-DOCUMENTATION.md** - Full API reference
4. **Postman Collection** - Ready-to-use API tests

## Default Credentials

**Admin:**
- Email: admin@evnfield.com
- Password: password

**Organizer:**
- Email: organizer@evnfield.com
- Password: password

**Attendee:**
- Email: attendee@evnfield.com
- Password: password

**IMPORTANT:** Change these in production!

## License
MIT License

---
Built with Laravel 11 | Secure QR Implementation | Windows-Optimized
