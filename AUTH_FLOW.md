# Authentication Flow Documentation

## System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    Frontend (AuthManager)                   │
│  - Real-time validation                                     │
│  - CSRF token generation                                    │
│  - Form handling & notifications                            │
│  - Session management                                       │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│                    API Endpoints (PHP)                       │
│  - /api/auth/login.php      ✓ Login validation             │
│  - /api/auth/register.php   ✓ Registration validation       │
│  - /api/auth/logout.php     ✓ Session cleanup              │
│  - /api/auth/session.php    ✓ Session check               │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│                    Database (MySQL)                         │
│  - users table               (passwords hashed with bcrypt)│
│  - User model                (database operations)          │
└─────────────────────────────────────────────────────────────┘
```

## Registration Flow

### Step 1: Frontend Validation (auth-manager.js)
- Validates full name (min 3 chars)
- Validates email format
- Validates phone (min 10 digits)
- Validates password (min 6 chars)
- Validates confirm password match
- Validates terms acceptance
- Shows real-time error messages

### Step 2: API Request
```javascript
POST /api/auth/register.php
{
  "full_name": "User Name",
  "email": "user@example.com",
  "phone": "+265 123 456 789",
  "password": "securePassword123",
  "confirm_password": "securePassword123",
  "agree_terms": true,
  "agree_marketing": false,
  "csrf_token": "..." 
}
```

### Step 3: Backend Processing (register.php)
1. Validates all required fields
2. Checks if email already exists
3. Validates email format
4. Validates phone number format
5. Validates password length and confirmation
6. Hashes password with bcrypt
7. Creates user record in database
8. Sets user role as "customer"
9. Creates session
10. Returns user data + redirect URL

### Step 4: Frontend Handling
- Stores user data in sessionStorage & localStorage
- Shows success notification
- Redirects to `/views/customer/dashboard.php`

## Login Flow

### Step 1: Frontend Validation (auth-manager.js)
- Validates email format
- Validates password presence
- Shows real-time error feedback

### Step 2: API Request
```javascript
POST /api/auth/login.php
{
  "email": "user@example.com",
  "password": "securePassword123",
  "remember_me": true,
  "csrf_token": "..."
}
```

### Step 3: Backend Processing (login.php)
1. Validates email and password are provided
2. Validates email format
3. Queries database for user by email
4. Verifies password using password_verify()
5. If valid:
   - Creates session
   - Sets remember_me cookie (30 days) if requested
   - Looks up user's role
   - Determines redirect URL based on role
6. Returns user data + redirect URL + token

### Step 4: Frontend Handling
- Stores user data in sessionStorage & localStorage
- Stores auth token in localStorage
- Shows success notification
- Redirects based on user role:
  - **customer** → `/views/customer/dashboard.php`
  - **admin** → `/views/admin/dashboard.php`
  - **sales** → `/views/sales/dashboard.php`
  - **manager** → `/views/manager/dashboard.php`

## Logout Flow

### Step 1: User Action
- Clicks logout button/link
- AuthManager.handleLogout() triggered

### Step 2: API Request
```javascript
POST /api/auth/logout.php
```

### Step 3: Backend Processing (logout.php)
1. Destroys session
2. Clears session cookies
3. Clears all authentication cookies
4. Returns success response

### Step 4: Frontend Handling
- Clears localStorage & sessionStorage
- Clears auth token
- Clears user data
- Shows success notification
- Redirects to `/views/auth/login.php`

## Security Features

### Password Security
- Bcrypt hashing (PASSWORD_BCRYPT)
- Passwords never stored in plain text
- password_verify() for comparison

### Session Management
- Session created on successful login
- Session ID stored in cookies
- Session data stored server-side
- Remember me: Optional 30-day persistence

### CSRF Protection
- Random token generated on form load
- Token included in all API requests
- Token validated on server (ready for implementation)

### Input Validation
- Frontend: Real-time validation
- Backend: Server-side validation
- Email format validation
- Phone number validation
- Password strength requirements

### Error Handling
- User-friendly error messages
- Logging of failed attempts
- No sensitive information in errors
- HTTP status codes used appropriately

## Role-Based Redirect

After successful login/registration, users are redirected based on their role:

| Role | Redirect Path |
|------|--------------|
| customer | `/views/customer/dashboard.php` |
| admin | `/views/admin/dashboard.php` |
| sales | `/views/sales/dashboard.php` |
| manager | `/views/manager/dashboard.php` |

## Files Structure

```
app/
├── config/
│   └── database.php          (Database connection class)
├── models/
│   └── User.php              (User model with auth methods)

api/
└── auth/
    ├── login.php             (Login endpoint)
    ├── register.php          (Registration endpoint)
    ├── logout.php            (Logout endpoint)
    └── session.php           (Session check endpoint)

database/
├── schema.sql                (Database schema)
└── sample-data.sql           (Sample data)

views/
└── auth/
    ├── login.php             (Login page)
    └── register.php          (Registration page)

public/assets/js/
└── auth-manager.js           (Frontend authentication class)
```

## Response Format

### Success Response (Login/Register)
```json
{
  "success": true,
  "message": "Login successful",
  "user": {
    "id": 1,
    "full_name": "User Name",
    "email": "user@example.com",
    "phone": "+265...",
    "role": "customer"
  },
  "token": "random_hex_token",
  "redirect_to": "/views/customer/dashboard.php",
  "remember_me": false
}
```

### Error Response
```json
{
  "success": false,
  "message": "Invalid credentials"
}
```

## Testing

### Test Registration
1. Go to `http://localhost/aunt-joy-restaurant/views/auth/register.php`
2. Fill in form with valid data
3. Check database: User should be created
4. Should redirect to customer dashboard

### Test Login
1. Go to `http://localhost/aunt-joy-restaurant/views/auth/login.php`
2. Enter credentials
3. Check session: User should be authenticated
4. Should redirect to customer dashboard based on role

### Test Logout
1. While logged in, click logout
2. Check session: Should be destroyed
3. Should redirect to login page
