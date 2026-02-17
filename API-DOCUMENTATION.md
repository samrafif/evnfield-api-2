# Evnfield API Documentation

## Base URL
```
http://localhost:8000/api
```

## Authentication

All protected endpoints require a Bearer token in the Authorization header:
```
Authorization: Bearer {your-token-here}
```

---

## Authentication Endpoints

### Register User
Create a new user account.

**Endpoint:** `POST /register`

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "attendee"
}
```

**Response:** `201 Created`
```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "attendee"
  },
  "token": "1|laravel_sanctum_token_here"
}
```

**Roles:** `attendee`, `organizer`

---

### Login
Authenticate and receive access token.

**Endpoint:** `POST /login`

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response:** `200 OK`
```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "attendee"
  },
  "token": "1|laravel_sanctum_token_here"
}
```

**Error Response:** `422 Unprocessable Entity`
```json
{
  "message": "The provided credentials are incorrect.",
  "errors": {
    "email": ["The provided credentials are incorrect."]
  }
}
```

---

### Logout
Revoke current access token.

**Endpoint:** `POST /logout`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
{
  "message": "Logged out successfully"
}
```

---

### Get Current User
Retrieve authenticated user information.

**Endpoint:** `GET /me`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "role": "attendee",
  "created_at": "2024-01-28T10:00:00.000000Z"
}
```

---

## Event Management Endpoints

### List Events
Retrieve all events with optional filtering.

**Endpoint:** `GET /events`

**Headers:** `Authorization: Bearer {token}`

**Query Parameters:**
- `upcoming` (boolean): Filter upcoming events only
- `search` (string): Search by event title

**Response:** `200 OK`
```json
{
  "data": [
    {
      "id": 1,
      "title": "Tech Conference 2024",
      "description": "Annual technology conference",
      "status": "active",
      "capacity": 500,
      "current_attendees": 120,
      "start_time": "2024-12-01T09:00:00.000000Z",
      "end_time": "2024-12-01T17:00:00.000000Z",
      "image_url": "https://example.com/image.jpg",
      "organizer": {
        "id": 2,
        "name": "Event Organizer",
        "email": "organizer@evnfield.com"
      },
      "venue": {
        "id": 1,
        "name": "Convention Center",
        "address": "123 Main St",
        "city": "New York",
        "country": "USA"
      }
    }
  ],
  "current_page": 1,
  "per_page": 15,
  "total": 50
}
```

---

### Create Event
Create a new event (requires organizer or admin role).

**Endpoint:** `POST /events`

**Headers:** `Authorization: Bearer {token}`

**Request Body:**
```json
{
  "title": "Tech Conference 2024",
  "description": "Annual technology conference",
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

**Response:** `201 Created`
```json
{
  "id": 1,
  "title": "Tech Conference 2024",
  "description": "Annual technology conference",
  "status": "active",
  "capacity": 500,
  "current_attendees": 0,
  "start_time": "2024-12-01T09:00:00.000000Z",
  "end_time": "2024-12-01T17:00:00.000000Z",
  "organizer": {...},
  "venue": {...}
}
```

**Error Response:** `403 Forbidden`
```json
{
  "message": "Unauthorized"
}
```

---

### Get Event Details
Retrieve detailed information about a specific event.

**Endpoint:** `GET /events/{id}`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
{
  "id": 1,
  "title": "Tech Conference 2024",
  "description": "Annual technology conference",
  "status": "active",
  "capacity": 500,
  "current_attendees": 120,
  "start_time": "2024-12-01T09:00:00.000000Z",
  "end_time": "2024-12-01T17:00:00.000000Z",
  "organizer": {...},
  "venue": {...}
}
```

**Error Response:** `404 Not Found`
```json
{
  "message": "Event not found"
}
```

---

### Update Event
Update event details (requires event owner or admin).

**Endpoint:** `PUT /events/{id}`

**Headers:** `Authorization: Bearer {token}`

**Request Body:**
```json
{
  "title": "Updated Conference Title",
  "capacity": 600,
  "status": "active"
}
```

**Response:** `200 OK`
```json
{
  "id": 1,
  "title": "Updated Conference Title",
  "capacity": 600,
  ...
}
```

**Error Response:** `403 Forbidden`
```json
{
  "message": "Forbidden"
}
```

---

### Delete Event
Delete/cancel an event (requires event owner or admin).

**Endpoint:** `DELETE /events/{id}`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
{
  "message": "Event deleted successfully"
}
```

---

## Registration Endpoints

### Register for Event
Register the authenticated user for an event.

**Endpoint:** `POST /events/{id}/register`

**Headers:** `Authorization: Bearer {token}`

**Response:** `201 Created`
```json
{
  "message": "Successfully registered",
  "registration": {
    "id": 1,
    "event_id": 1,
    "user_id": 1,
    "ticket_nonce": "abc123def456...",
    "is_inside": false,
    "created_at": "2024-01-28T10:00:00.000000Z",
    "event": {...}
  },
  "qr_data": "{\"registration_id\":1,\"event_id\":1,\"user_id\":1,\"nonce\":\"abc123def456...\"}"
}
```

**Error Responses:**

`409 Conflict` - User already registered:
```json
{
  "message": "User already registered"
}
```

`409 Conflict` - Event is full:
```json
{
  "message": "Event is full"
}
```

---

### Get My Registrations
Retrieve all events the authenticated user is registered for.

**Endpoint:** `GET /my-registrations`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
[
  {
    "id": 1,
    "event_id": 1,
    "user_id": 1,
    "ticket_nonce": "abc123def456...",
    "is_inside": false,
    "last_checkin": null,
    "last_checkout": null,
    "event": {
      "id": 1,
      "title": "Tech Conference 2024",
      "start_time": "2024-12-01T09:00:00.000000Z",
      "venue": {...}
    }
  }
]
```

---

### Get Event Attendees
Retrieve list of attendees for an event (organizer/admin only).

**Endpoint:** `GET /events/{id}/attendees`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
[
  {
    "id": 1,
    "event_id": 1,
    "is_inside": true,
    "last_checkin": "2024-01-28T09:30:00.000000Z",
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com"
    }
  }
]
```

**Error Response:** `403 Forbidden`
```json
{
  "message": "Forbidden"
}
```

---

### Get QR Code
Retrieve QR code data for a specific event registration.

**Endpoint:** `GET /events/{id}/qr-code`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
{
  "qr_data": "{\"registration_id\":1,\"event_id\":1,\"user_id\":1,\"nonce\":\"abc123def456...\"}",
  "registration": {
    "id": 1,
    "event_id": 1,
    "is_inside": false,
    "last_checkin": null
  }
}
```

**Error Response:** `404 Not Found`
```json
{
  "message": "Not registered for this event"
}
```

---

## Check-in/Check-out Endpoints

### Check-in
Check-in to an event using QR code data.

**Endpoint:** `POST /check-in`

**Headers:** `Authorization: Bearer {token}`

**Request Body:**
```json
{
  "qr_data": "{\"registration_id\":1,\"event_id\":1,\"user_id\":1,\"nonce\":\"abc123def456...\"}"
}
```

**Response:** `200 OK`
```json
{
  "message": "Checked in successfully",
  "registration": {
    "id": 1,
    "event_id": 1,
    "is_inside": true,
    "last_checkin": "2024-01-28T09:30:00.000000Z",
    "user": {...},
    "event": {...}
  }
}
```

**Error Responses:**

`400 Bad Request` - Invalid QR code:
```json
{
  "message": "Invalid QR code"
}
```

`409 Conflict` - Event not started:
```json
{
  "message": "Event not started or already ended"
}
```

`409 Conflict` - Already checked in:
```json
{
  "message": "Already checked in"
}
```

---

### Check-out
Check-out from an event using QR code data.

**Endpoint:** `POST /check-out`

**Headers:** `Authorization: Bearer {token}`

**Request Body:**
```json
{
  "qr_data": "{\"registration_id\":1,\"event_id\":1,\"user_id\":1,\"nonce\":\"abc123def456...\"}"
}
```

**Response:** `200 OK`
```json
{
  "message": "Checked out successfully",
  "registration": {
    "id": 1,
    "event_id": 1,
    "is_inside": false,
    "last_checkout": "2024-01-28T15:30:00.000000Z",
    "user": {...},
    "event": {...}
  }
}
```

**Error Response:** `409 Conflict` - Not checked in:
```json
{
  "message": "Not checked in"
}
```

---

## QR Code Security

The system uses HMAC SHA-256 for secure ticket generation:

1. **Generation:** `HMAC-SHA256(userId:eventId:timestamp, serverSecret)`
2. **Storage:** Unique nonce stored with registration
3. **Validation:** All fields must match exactly

**QR Data Format:**
```json
{
  "registration_id": 1,
  "event_id": 1,
  "user_id": 1,
  "nonce": "unique-hmac-generated-string"
}
```

This prevents:
- Ticket duplication
- Unauthorized access
- Stalking/targeted attacks

---

## Error Codes

| Code | Meaning |
|------|---------|
| 200 | OK - Success |
| 201 | Created - Resource created |
| 400 | Bad Request - Invalid input |
| 401 | Unauthorized - Authentication required |
| 403 | Forbidden - Insufficient permissions |
| 404 | Not Found - Resource not found |
| 409 | Conflict - Business logic violation |
| 422 | Unprocessable Entity - Validation failed |
| 500 | Internal Server Error |

---

## Rate Limiting

API requests are rate-limited to prevent abuse:
- 60 requests per minute per user
- Exceeding limit returns `429 Too Many Requests`

---

## Pagination

List endpoints return paginated results:

**Response Format:**
```json
{
  "data": [...],
  "current_page": 1,
  "per_page": 15,
  "total": 100,
  "last_page": 7
}
```

---

## Testing

Import `Evnfield-API.postman_collection.json` into Postman for easy testing.
