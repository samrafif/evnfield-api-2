Write-Host "Evnfield API Testing Script" -ForegroundColor Green
Write-Host "===========================" -ForegroundColor Green
Write-Host ""

$baseUrl = "http://localhost:8000/api"

Write-Host "1. Testing User Registration..." -ForegroundColor Yellow
$registerBody = @{
    name = "Test User"
    email = "test@example.com"
    password = "password123"
    password_confirmation = "password123"
    role = "attendee"
} | ConvertTo-Json

$response = Invoke-RestMethod -Uri "$baseUrl/register" -Method Post -Body $registerBody -ContentType "application/json"
Write-Host "User registered successfully!" -ForegroundColor Green
Write-Host "Token: $($response.token)" -ForegroundColor Cyan
$token = $response.token
Write-Host ""

Write-Host "2. Testing Login..." -ForegroundColor Yellow
$loginBody = @{
    email = "admin@evnfield.com"
    password = "password"
} | ConvertTo-Json

$response = Invoke-RestMethod -Uri "$baseUrl/login" -Method Post -Body $loginBody -ContentType "application/json"
Write-Host "Login successful!" -ForegroundColor Green
Write-Host "Admin Token: $($response.token)" -ForegroundColor Cyan
$adminToken = $response.token
Write-Host ""

Write-Host "3. Testing Get Events..." -ForegroundColor Yellow
$headers = @{
    "Authorization" = "Bearer $adminToken"
    "Accept" = "application/json"
}
$response = Invoke-RestMethod -Uri "$baseUrl/events" -Method Get -Headers $headers
Write-Host "Events retrieved: $($response.data.Count) events" -ForegroundColor Green
Write-Host ""

Write-Host "4. Testing Create Event..." -ForegroundColor Yellow
$eventBody = @{
    title = "Test Conference 2024"
    description = "A test event"
    capacity = 100
    start_time = (Get-Date).AddDays(7).ToString("yyyy-MM-dd HH:mm:ss")
    end_time = (Get-Date).AddDays(7).AddHours(8).ToString("yyyy-MM-dd HH:mm:ss")
    venue = @{
        name = "Test Venue"
        address = "123 Test St"
        city = "Test City"
        state = "TS"
        country = "Test Country"
        postal_code = "12345"
    }
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod -Uri "$baseUrl/events" -Method Post -Body $eventBody -Headers $headers -ContentType "application/json"
    Write-Host "Event created successfully!" -ForegroundColor Green
    Write-Host "Event ID: $($response.id)" -ForegroundColor Cyan
    $eventId = $response.id
    Write-Host ""
} catch {
    Write-Host "Note: User must be organizer or admin to create events" -ForegroundColor Yellow
    Write-Host ""
}

Write-Host "5. Testing Event Registration..." -ForegroundColor Yellow
if ($eventId) {
    $headers["Authorization"] = "Bearer $token"
    try {
        $response = Invoke-RestMethod -Uri "$baseUrl/events/$eventId/register" -Method Post -Headers $headers
        Write-Host "Registration successful!" -ForegroundColor Green
        Write-Host "QR Data: $($response.qr_data)" -ForegroundColor Cyan
        Write-Host ""
    } catch {
        Write-Host "Registration error (event may be full or user already registered)" -ForegroundColor Yellow
        Write-Host ""
    }
}

Write-Host "6. Testing My Registrations..." -ForegroundColor Yellow
try {
    $response = Invoke-RestMethod -Uri "$baseUrl/my-registrations" -Method Get -Headers $headers
    Write-Host "Retrieved $($response.Count) registrations" -ForegroundColor Green
    Write-Host ""
} catch {
    Write-Host "Error retrieving registrations" -ForegroundColor Red
    Write-Host ""
}

Write-Host "===========================" -ForegroundColor Green
Write-Host "API Testing Complete!" -ForegroundColor Green
Write-Host "===========================" -ForegroundColor Green
