# Evnfield Event Management API

Comprehensive Event Management system with QR code-based secure check-in/check-out functionality.

## Features

- User authentication (Admin, Organizer, Attendee roles)
- Event CRUD operations with venue management
- Registration system with capacity limits
- Secure QR code generation using HMAC SHA-256
- Check-in/Check-out tracking
- Admin panel for event management
- RESTful API with Laravel Sanctum authentication

## Requirements

- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js & npm (optional, for frontend assets)

## Installation (Windows)

### 1. Install Dependencies

```powershell
composer install
```

### 2. Environment Setup

```powershell
copy .env.example .env
```

Edit `.env` and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=evnfield
DB_USERNAME=root
DB_PASSWORD=your_password

EVNFIELD_QR_SECRET=your-secure-random-secret-key
```

### 3. Generate Application Key

```powershell
php artisan key:generate
```

### 4. Run Migrations

```powershell
php artisan migrate
```

### 5. Seed Admin User

```powershell
php artisan db:seed --class=AdminSeeder
```

This creates:
- Admin: admin@evnfield.com / password
- Organizer: organizer@evnfield.com / password
- Attendee: attendee@evnfield.com / password

### 6. Install Laravel UI (for admin panel authentication)

```powershell
php artisan ui bootstrap --auth
npm install
npm run build
```

### 7. Start Development Server

```powershell
php artisan serve
```

Access admin panel at: http://localhost:8000

## API Documentation

### Authentication

#### Register
```http
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "attendee"
}
```

#### Login
```http
POST /api/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}

Response:
{
  "user": {...},
  "token": "bearer_token_here"
}
```

Use the token in subsequent requests:
```http
Authorization: Bearer {token}
```

### Events

#### List Events
```http
GET /api/events
Authorization: Bearer {token}

Query Parameters:
- upcoming: boolean (filter upcoming events)
- search: string (search by title)
```

#### Create Event
```http
POST /api/events
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Tech Conference 2024",
  "description": "Annual tech conference",
  "capacity": 500,
  "start_time": "2024-12-01 09:00:00",
  "end_time": "2024-12-01 17:00:00",
  "image_url": "https://example.com/image.jpg",
  "venue": {
    "name": "Convention Center",
    "address": "123 Main St",
    "city": "New York",
    "state": "NY",
    "country": "USA",
    "postal_code": "10001"
  }
}
```

#### Get Event Details
```http
GET /api/events/{id}
Authorization: Bearer {token}
```

#### Update Event
```http
PUT /api/events/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Updated Title",
  "capacity": 600,
  "status": "active"
}
```

#### Delete Event
```http
DELETE /api/events/{id}
Authorization: Bearer {token}
```

### Registration

#### Register for Event
```http
POST /api/events/{id}/register
Authorization: Bearer {token}

Response:
{
  "message": "Successfully registered",
  "registration": {...},
  "qr_data": "{\"registration_id\":1,\"event_id\":1,...}"
}
```

#### Get My Registrations
```http
GET /api/my-registrations
Authorization: Bearer {token}
```

#### Get Event Attendees (Organizer/Admin only)
```http
GET /api/events/{id}/attendees
Authorization: Bearer {token}
```

#### Get QR Code for Event
```http
GET /api/events/{id}/qr-code
Authorization: Bearer {token}

Response:
{
  "qr_data": "{...}",
  "registration": {...}
}
```

### Check-in/Check-out

#### Check-in
```http
POST /api/check-in
Authorization: Bearer {token}
Content-Type: application/json

{
  "qr_data": "{\"registration_id\":1,...}"
}

Response:
{
  "message": "Checked in successfully",
  "registration": {
    "is_inside": true,
    "last_checkin": "2024-01-28 10:30:00",
    ...
  }
}
```

#### Check-out
```http
POST /api/check-out
Authorization: Bearer {token}
Content-Type: application/json

{
  "qr_data": "{\"registration_id\":1,...}"
}

Response:
{
  "message": "Checked out successfully",
  "registration": {
    "is_inside": false,
    "last_checkout": "2024-01-28 15:30:00",
    ...
  }
}
```

## Admin Panel

Access the admin panel at `http://localhost:8000/admin/events`

Login with:
- Email: admin@evnfield.com
- Password: password

### Admin Features

- View all events
- Create new events
- Edit existing events
- Delete/Cancel events
- View event attendees
- Manage event status (Active, Cancelled, Completed)

## Security Features

### QR Code Security

The system implements HMAC SHA-256 for secure ticket nonce generation:

1. Server secret + User ID + Event ID + Timestamp → HMAC SHA-256
2. Nonce is stored with registration
3. QR data includes: registration_id, event_id, user_id, nonce
4. Validation requires exact match of all fields

This prevents:
- Ticket duplication
- Stalking/targeted attacks
- Unauthorized access

### API Security

- Laravel Sanctum token-based authentication
- Role-based access control (Admin, Organizer, Attendee)
- Owner verification for event modifications
- Capacity checks on registration
- Event time validation for check-in/check-out

## Database Schema

### Users
- id, name, email, password, role, timestamps

### Venues
- id, name, address, city, state, country, postal_code, coordinates, timestamps

### Events
- id, organizer_id, venue_id, title, description, status, capacity, current_attendees, start_time, end_time, image_url, timestamps

### Registrations (Tickets)
- id, event_id, user_id, ticket_nonce, is_inside, last_checkin, last_checkout, timestamps

## Error Codes

- 400: Bad Request (Invalid input)
- 401: Unauthorized (Authentication required)
- 403: Forbidden (Insufficient permissions)
- 404: Not Found (Resource not found)
- 409: Conflict (Already registered, event full, invalid check-in time)

## Testing

Run tests:
```powershell
php artisan test
```

## Production Deployment

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false`
3. Generate strong `EVNFIELD_QR_SECRET`
4. Configure proper database credentials
5. Run migrations: `php artisan migrate --force`
6. Optimize: `php artisan optimize`
7. Clear cache: `php artisan config:clear`

## Support

For issues or questions, please create an issue in the repository.

## License

MIT License
