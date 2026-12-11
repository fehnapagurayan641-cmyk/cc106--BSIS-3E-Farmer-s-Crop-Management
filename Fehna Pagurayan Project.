# Farmer's Crop Management and Market Information System

## Project Description
A Laravel CRUD web application that helps farmers in Virac, Catanduanes manage their crops and market information. It solves the problem of manual paper records by allowing farmers to record crop name, farmer name, quantity, price per kg, market location, and status. Intended users are farmers, market vendors, and agricultural officers.

## Developers
- Fehna Pagurayan — Full Stack Developer / Documentation

Course: CC106 | Program/Year/Block: BSIS 3A

## Features
- Create, read, update, and delete crop records
- Form validation for required fields and numeric values
- Market information: price per kg and market location
- Status tracking: Available, Sold Out, Harvesting
- Success messages after create, update, and delete

## Requirements
- PHP 8.3 or newer, subject to composer.json requirements
- Composer 2
- MySQL or compatible database supported by the project
- Git

## Local Installation
### 1. Clone the repository
git clone https://github.com/ey_nough/CC106-BSIS3A-FarmersCropManagement.git
cd CC106-BSIS3A-FarmersCropManagement

### 2. Install PHP dependencies
composer install

### 3. Create the environment configuration
copy .env.example .env

### 4. Generate the application key
php artisan key:generate

### 5. Configure the database
Create an empty database named project_db in phpMyAdmin. Edit .env:
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_db
DB_USERNAME=root
DB_PASSWORD=

### 6. Initialize the database
php artisan migrate

### 7. Run the application
php artisan serve
Open http://127.0.0.1:8000

## Test Accounts
No login is required. To test, open homepage and add sample: Crop Name: Rice, Farmer: Juan Dela Cruz, Quantity: 100, Price: 45.50, Market: Virac Public Market, Status: Available.

## Screenshots
- Record listing: screenshots/list.png
- Add crop form: screenshots/create.png
- Edit crop form: screenshots/edit.png

## Troubleshooting
| Problem | Solution |
| --- | --- |
| Missing vendor/autoload.php | Run composer install. |
| No application encryption key | Create .env and run php artisan key:generate. |
| Database connection refused | Start MySQL and verify host and port. |
| Unknown database | Create the database named in .env. |
| Table not found | Run php artisan migrate. |

## Verification
After installation, create a sample crop, view it, update it, delete it, and confirm validation works.

## Known Limitations
- No user authentication yet.
- No search and filter by market yet.
- No export to PDF or Excel yet.

## Acknowledgments
- Laravel Framework documentation
- CC106 Course Materials
