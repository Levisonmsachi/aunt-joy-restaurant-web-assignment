# Database Setup Guide

## Quick Setup Instructions

### Step 1: Create Database
Open phpMyAdmin or your MySQL client and run the following command:

```sql
CREATE DATABASE IF NOT EXISTS aunt_joy_restaurant;
```

### Step 2: Import Schema
Copy and paste the contents of `database/schema.sql` into phpMyAdmin (SQL tab) or your MySQL client and execute it. This will create all necessary tables.

### Step 3: Verify Connection
The database configuration in `app/config/database.php` uses:
- **Host**: localhost
- **Database**: aunt_joy_restaurant
- **Username**: root
- **Password**: (empty)

If your XAMPP setup is different, update these values in `app/config/database.php`.

### Step 4: Test Authentication
1. Register a new account at `/views/auth/register.php`
2. Login at `/views/auth/login.php`
3. You should be redirected to `/views/customer/dashboard.php`

## Database Tables

### Users Table
Stores all user information with the following roles:
- **customer** - Regular users (default)
- **admin** - System administrators
- **sales** - Sales team members
- **manager** - Business managers

### Additional Tables
- **categories** - Food categories
- **meals** - Menu items
- **orders** - Customer orders
- **order_items** - Line items in orders
- **cart** - Shopping cart items

## Credentials for Testing

After registration, use any email/password combination you create. The system will:
1. Hash the password using bcrypt
2. Store it securely in the database
3. Redirect based on user role

## Troubleshooting

### Connection Errors
- Ensure MySQL is running
- Check database credentials in `app/config/database.php`
- Verify database name matches

### Schema Errors
- Make sure you're using the correct SQL file
- Check character set is utf8mb4
- Verify InnoDB is available

### Login Issues
- Check that users table exists
- Verify password hashing works
- Check session configuration in PHP
