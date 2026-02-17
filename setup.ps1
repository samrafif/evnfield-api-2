Write-Host "Evnfield Event Management API - Setup Script" -ForegroundColor Green
Write-Host "============================================" -ForegroundColor Green
Write-Host ""

Write-Host "Checking installation requirements..." -ForegroundColor Yellow

# Check if vendor directory exists
if (!(Test-Path "vendor")) {
    Write-Host "Vendor directory not found. Installing Composer dependencies..." -ForegroundColor Yellow
    Write-Host "This may take a few minutes (downloading ~90MB)..." -ForegroundColor Cyan
    Write-Host ""
    
    composer install
    if ($LASTEXITCODE -ne 0) {
        Write-Host "Error: Composer install failed" -ForegroundColor Red
        Write-Host "Make sure Composer is installed: composer --version" -ForegroundColor Yellow
        exit 1
    }
    Write-Host "Dependencies installed successfully!" -ForegroundColor Green
} else {
    Write-Host "Dependencies already installed, skipping..." -ForegroundColor Cyan
}

Write-Host ""
Write-Host "Step 2: Setting up environment file..." -ForegroundColor Yellow
if (!(Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
    Write-Host "Created .env file from .env.example" -ForegroundColor Green
} else {
    Write-Host ".env file already exists, skipping..." -ForegroundColor Cyan
}

Write-Host ""
Write-Host "Step 3: Generating application key..." -ForegroundColor Yellow
php artisan key:generate

Write-Host ""
$runMigrations = Read-Host "Do you want to run database migrations now? (y/n)"
if ($runMigrations -eq "y") {
    Write-Host ""
    Write-Host "Step 4: Running migrations..." -ForegroundColor Yellow
    php artisan migrate
    
    Write-Host ""
    $seedData = Read-Host "Do you want to seed admin user? (y/n)"
    if ($seedData -eq "y") {
        Write-Host ""
        Write-Host "Step 5: Seeding admin user..." -ForegroundColor Yellow
        php artisan db:seed --class=AdminSeeder
        Write-Host ""
        Write-Host "Admin credentials created:" -ForegroundColor Green
        Write-Host "  Admin: admin@evnfield.com / password" -ForegroundColor Cyan
        Write-Host "  Organizer: organizer@evnfield.com / password" -ForegroundColor Cyan
        Write-Host "  Attendee: attendee@evnfield.com / password" -ForegroundColor Cyan
    }
}

Write-Host ""
$installUI = Read-Host "Do you want to install Laravel UI for admin panel? (y/n)"
if ($installUI -eq "y") {
    Write-Host ""
    Write-Host "Installing Laravel UI..." -ForegroundColor Yellow
    composer require laravel/ui
    php artisan ui bootstrap --auth
    
    Write-Host ""
    Write-Host "Installing npm dependencies..." -ForegroundColor Yellow
    npm install
    npm run build
}

Write-Host ""
Write-Host "============================================" -ForegroundColor Green
Write-Host "Setup completed successfully!" -ForegroundColor Green
Write-Host "============================================" -ForegroundColor Green
Write-Host ""
Write-Host "To start the development server, run:" -ForegroundColor Yellow
Write-Host "  php artisan serve" -ForegroundColor Cyan
Write-Host ""
Write-Host "Then access:" -ForegroundColor Yellow
Write-Host "  Admin Panel: http://localhost:8000/admin/events" -ForegroundColor Cyan
Write-Host "  API Base: http://localhost:8000/api" -ForegroundColor Cyan
Write-Host ""
