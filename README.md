# Aunt Joy's Restaurant - Online Food Ordering System

## 📖 Quick Overview

This is an **online food ordering website** for Aunt Joy's Restaurant in Mzuzu, Malawi. It allows customers to browse meals, order food online, and have it delivered to them. The restaurant staff can manage orders, meals, and view sales reports.

Think of it like **Jumia Food** or **UberEats**, but built specifically for Aunt Joy's Restaurant.

---

## 🎯 What Can Different People Do?

The system has **4 different user types**, each with their own login and abilities:

### 1. **CUSTOMERS** (People who order food)
- Create an account and log in
- Browse the menu and see all available meals
- Search for specific meals
- Add meals to a shopping cart
- Checkout and place an order
- Provide delivery address and contact info
- See their order history
- Track their orders
- Edit their profile and preferences

**Where to find customer pages:**
- Menu browsing: `views/customer/menu.php`
- Shopping cart: `views/customer/cart.php`
- Checkout: `views/customer/checkout.php`
- Order history: `views/customer/order-history.php`
- Profile settings: `views/customer/profile.php` & `views/customer/settings.php`
- Dashboard: `views/customer/dashboard.php`

---

### 2. **ADMINISTRATORS** (Restaurant managers who control the business)
- Create, edit, and delete meals from the menu
- Upload meal pictures
- Set meal prices
- Organize meals into categories (Breakfast, Lunch, Dinner, etc.)
- Toggle meals "in stock" or "out of stock"
- Create new staff accounts (sales people, managers, other admins)
- Edit and delete staff accounts
- View all users in the system

**Where to find admin pages:**
- Manage meals: `views/admin/meals.php`
- Add new meal: `views/admin/add-meal.php`
- Edit meal: `views/admin/edit-meal.php`
- Toggle meal availability: `views/admin/toggle-availability.php`
- Manage categories: `views/admin/categories.php`
- Manage users/staff: `views/admin/users.php`
- Add new user: `views/admin/add-user.php`
- Edit user: `views/admin/edit-user.php`
- Dashboard: `views/admin/dashboard.php`

---

### 3. **SALES STAFF** (People who process orders)
- See all new orders that come in
- See customer details and delivery address
- See what items are in each order
- Update order status (Pending → Preparing → Out for Delivery → Delivered)
- View order details

**Where to find sales pages:**
- View orders: `views/sales/orders.php`
- Update order status: `views/sales/update-status.php`
- View order details: `views/sales/order-details.php`
- Dashboard: `views/sales/dashboard.php`

---

### 4. **MANAGERS** (People who look at business performance)
- View sales reports (how much money came in each day)
- See which meals are most popular (best sellers)
- Export reports as PDF (to print or save)
- Export reports as Excel (to analyze in spreadsheets)
- Filter reports by month and year
- View key metrics like total revenue and number of orders

**Where to find manager pages:**
- Monthly report: `views/manager/monthly-report.php`
- Best sellers: `views/manager/bestsellers.php`
- Export to PDF: `views/manager/export-pdf.php`
- Export to Excel: `views/manager/export-excel.php`
- Reports dashboard: `views/manager/reports.php`
- Dashboard: `views/manager/dashboard.php`

---

## 🔐 How Login Works

1. When you go to the website, you see `views/auth/login.php` (the login page)
2. You enter your email and password
3. The system checks your details in `api/auth/login.php` (the backend login file)
4. If correct, the system checks your **role** (customer, admin, sales, or manager) in the database
5. You get redirected to your dashboard based on your role:
   - Customers → `views/customer/dashboard.php`
   - Admins → `views/admin/dashboard.php`
   - Sales → `views/sales/dashboard.php`
   - Managers → `views/manager/dashboard.php`

**Key files involved in login:**
- Login page display: `views/auth/login.php`
- Registration page: `views/auth/register.php`
- Backend login logic: `api/auth/login.php`
- Backend registration: `api/auth/register.php`
- Backend logout: `api/auth/logout.php`
- Session checking: `api/auth/session.php`
- Authentication helper: `app/helpers/auth.php`

---

## 🛒 How Food Ordering Works (Customer Journey)

### Step 1: Browse Menu
- Customer goes to `views/customer/menu.php`
- The page shows all meals from the database
- Meals are organized by category (Breakfast, Lunch, Dinner, etc.)
- JavaScript file `public/assets/js/public-menu.js` handles the display

### Step 2: Search for Food
- Customer types in the search box
- JavaScript searches meals by name or keyword
- Results show up instantly
- Also handled in `public/assets/js/public-menu.js`

### Step 3: Add to Cart
- Customer clicks "Add to Cart" button
- The meal gets saved in the browser's **localStorage** (like a temporary memory in the browser)
- Cart is managed by `public/assets/js/private-customer-cart.js`
- The cart count updates in the top menu

### Step 4: Go to Cart
- Customer clicks the shopping cart icon
- Page shows `views/customer/cart.php`
- Customer can:
  - See all items in cart
  - Change quantities
  - Remove items
  - See the total price
  - Add delivery fee and discount if applicable

### Step 5: Checkout
- Customer clicks "Place Order"
- Page shows `views/customer/checkout.php`
- Customer fills in:
  - Their name
  - Email address
  - Phone number
  - Delivery address (must be in Mzuzu)
  - Special instructions/notes
  - Payment method (Cash, Mobile Money, or Card)
- Form is validated to make sure all info is correct
- Order is saved to the database
- Customer sees confirmation page `views/customer/order-success.php`

**Key files in ordering:**
- Menu display: `views/customer/menu.php`
- Menu JavaScript: `public/assets/js/public-menu.js`
- Cart page: `views/customer/cart.php`
- Cart JavaScript: `public/assets/js/private-customer-cart.js`
- Checkout page: `views/customer/checkout.php`
- Checkout JavaScript: `public/assets/js/checkout.js`
- Order confirmation: `views/customer/order-success.php`
- Get meals API: `api/meals/get.php`

---

## 🍽️ How Admin Manages Meals

### Adding a New Meal
1. Admin goes to `views/admin/meals.php`
2. Clicks "Add Meal" button
3. Fills form in `views/admin/add-meal.php`:
   - Meal name
   - Description
   - Price
   - Category (Breakfast, Lunch, etc.)
   - Preparation time (how long to cook)
   - Upload meal picture
4. Clicks "Save"
5. Meal appears in the database and customers can order it

**Files involved:**
- Meals list: `views/admin/meals.php`
- Add meal form: `views/admin/add-meal.php`
- Edit meal form: `views/admin/edit-meal.php`
- Delete meal: `public/assets/js/admin-meals.js` (handles delete button)

### Managing Meal Availability
Sometimes you run out of a meal, so you need to hide it from customers.

1. Admin goes to `views/admin/toggle-availability.php`
2. Sees all meals with a toggle button
3. Clicks toggle to mark meal as "In Stock" or "Out of Stock"
4. When out of stock, customers can't order it anymore

**Files involved:**
- Toggle page: `views/admin/toggle-availability.php`
- Toggle button handler: `public/assets/js/admin-toggle-availability.js`

### Managing Categories
Categories organize meals (like folders).

1. Admin goes to `views/admin/categories.php`
2. Can add new categories
3. Can see all meals in each category

**Files involved:**
- Categories page: `views/admin/categories.php`

---

## 👥 How Admin Manages Staff

### Adding a New Staff Member
1. Admin goes to `views/admin/users.php`
2. Clicks "Add User" button
3. Fills form in `views/admin/add-user.php`:
   - Full name
   - Email
   - Phone number
   - Password (temporary)
   - Role (Admin, Sales, or Manager)
4. Clicks "Save"
5. New staff member can now log in

### Editing Staff Details
1. Admin goes to `views/admin/users.php`
2. Clicks "Edit" on a staff member
3. Changes details in `views/admin/edit-user.php`
4. Saves changes

### Deleting a Staff Member
1. Admin goes to `views/admin/users.php`
2. Clicks "Delete" on a staff member
3. That person can no longer log in

**Files involved:**
- Users list: `views/admin/users.php`
- Add user: `views/admin/add-user.php`
- Edit user: `views/admin/edit-user.php`

---

## 📦 How Sales Staff Processes Orders

### Viewing New Orders
1. Sales person logs in
2. Goes to `views/sales/orders.php`
3. Sees all orders that came in:
   - Order number
   - Customer name
   - Total amount
   - Order date
   - Current status

### Updating Order Status
1. Sales person clicks on an order
2. Goes to `views/sales/order-details.php`
3. Can see:
   - What items customer ordered
   - Customer's delivery address
   - Phone number
   - Special instructions
4. Can update status by going to `views/sales/update-status.php`:
   - Pending → Preparing (we're starting to make the food)
   - Preparing → Out for Delivery (delivery person is bringing it)
   - Out for Delivery → Delivered (customer got it!)
   - Any status → Cancelled (if something goes wrong)

**Files involved:**
- Orders list: `views/sales/orders.php`
- Order details: `views/sales/order-details.php`
- Update status: `views/sales/update-status.php`
- Orders JavaScript: `public/assets/js/sales-orders.js`

---

## 📊 How Managers View Reports

### Monthly Sales Report
1. Manager logs in
2. Goes to `views/manager/monthly-report.php`
3. Sees:
   - Total orders this month
   - Total money earned this month
   - Daily breakdown (how much money each day)
   - Average order value

### Best Sellers Report
1. Manager goes to `views/manager/bestsellers.php`
2. Sees:
   - Which meals sold the most
   - How many times each was ordered
   - How much money each meal made

### Export Reports
Managers can save reports in two formats:

**PDF (for printing):**
- Click "Export to PDF"
- `views/manager/export-pdf.php` creates a printable document
- Can print or save as a file

**Excel (for spreadsheets):**
- Click "Export to Excel"
- `views/manager/export-excel.php` creates a CSV file
- Can open in Microsoft Excel or Google Sheets
- Can do calculations and analysis

**Files involved:**
- Monthly report: `views/manager/monthly-report.php`
- Best sellers: `views/manager/bestsellers.php`
- Export PDF: `views/manager/export-pdf.php`
- Export Excel: `views/manager/export-excel.php`
- Reports page: `views/manager/reports.php`

---

## 🗄️ The Database (Where Everything is Stored)

The database is **MySQL** named `aunt_joy_restaurant`. Think of it like a filing cabinet with labeled drawers.

### Main Tables (Drawers):

**`users`** - Stores all user accounts
- Contains: ID, name, email, phone, password, role, created date
- File that creates it: `database/schema.sql`

**`meals`** - Stores all the food items
- Contains: ID, name, description, price, category, image, availability status
- File that creates it: `database/schema.sql`

**`categories`** - Stores meal categories
- Contains: ID, name, description
- Examples: "Breakfast", "Lunch", "Dinner", "Drinks", etc.

**`orders`** - Stores all customer orders
- Contains: ID, customer ID, total amount, status, delivery address, date
- Status values: "pending", "preparing", "out_for_delivery", "delivered", "cancelled"

**`order_items`** - Stores the meals in each order
- Contains: Order ID, meal ID, quantity, price
- Example: "Order 1 has 2 Pancakes and 1 Coffee"

**`cart`** - Stores items in customer shopping carts
- Contains: User ID, meal ID, quantity, date

**`user_preferences`** - Stores customer settings
- Contains: User ID, notification preferences, payment preferences

**Database file location:**
- Schema (structure): `database/schema.sql`
- Sample data: `database/sample-data.sql`

---

## 🏗️ MVC Architecture Overview

This project uses the **Model-View-Controller (MVC)** pattern for clean code organization:

### **Models** (`app/models/`)
Database layer - handles all data operations:
- **User.php** - User authentication & profile management
- **Meal.php** - Menu items (15+ methods)
- **Order.php** - Customer orders (7+ methods)
- **Cart.php** - Shopping cart operations (7+ methods)
- **Category.php** - Meal categories (7+ methods)
- **Report.php** - Sales analytics (8+ methods)

All models use **PDO prepared statements** to prevent SQL injection.

### **Controllers** (`app/controllers/`)
Business logic layer - handles requests and responses:
- **AuthController.php** - Login, register, logout, session checking
- **MealController.php** - Get meals, search, filter, CRUD operations
- **OrderController.php** - Create, retrieve, update orders
- **CartController.php** - Add/remove items, manage cart
- **UserController.php** - Manage users and staff accounts
- **ReportController.php** - Generate sales reports and analytics

All controllers include **input validation** and **error handling**.

### **Helpers** (`app/helpers/`)
Utility functions (50+ total):
- **validation.php** - 18 validation functions (email, phone, password, etc.)
- **functions.php** - 20+ formatting functions (dates, prices, order numbers, etc.)
- **upload.php** - 7 file handling functions (meal images)
- **export.php** - 10 export functions (PDF, Excel, CSV)
- **auth.php** - Session management & role checking

### **Views** (`views/`)
The pages users see:
- `public/` - Pages anyone can see
- `customer/` - Customer dashboard, menu, cart, checkout, orders
- `admin/` - Meal management, user management, categories
- `sales/` - Order management, status updates
- `manager/` - Sales reports, bestsellers, exports
- `auth/` - Login and registration
- `partials/` - Reusable components (headers, sidebars, footers)

---

## 📚 Using Controllers & Models

### **Example: Getting Available Meals**

**Option 1: Using the Controller (Recommended)**
```php
require_once 'app/controllers/MealController.php';

$controller = new MealController();
$result = $controller->getAvailableMeals($page = 1, $limit = 9);

echo json_encode($result);
// Output: { "success": true, "meals": [...], "totalPages": 5, "code": 200 }
```

**Option 2: Using the Model directly**
```php
require_once 'app/config/database.php';
require_once 'app/models/Meal.php';

$database = new Database();
$db = $database->connect();
$meal = new Meal($db);

$meals = $meal->getAvailableMeals($page = 1, $limit = 9);
foreach ($meals as $meal) {
    echo $meal['name'] . " - " . $meal['price'];
}
```

### **Example: Creating an Order**

**Using OrderController:**
```php
require_once 'app/controllers/OrderController.php';

$controller = new OrderController();
$result = $controller->create([
    'user_id' => 5,
    'delivery_address' => '123 Main St',
    'customer_phone' => '265123456789',
    'payment_method' => 'cash',
    'total_amount' => 5000
]);

if ($result['success']) {
    echo "Order created: " . $result['order_id'];
}
```

### **All Available Methods**

**MealController methods:**
- `getAvailableMeals($page, $limit)` - Browse available meals
- `getByCategory($category_id, $page, $limit)` - Filter by category
- `search($keyword)` - Search meals by name
- `getFeatured()` - Get featured meals
- `getMealById($id)` - Get single meal details
- `create($data)` - Add new meal (admin only)
- `update($data)` - Edit meal (admin only)
- `delete($id)` - Remove meal (admin only)
- `toggleAvailability($id, $status)` - Mark in/out of stock

**OrderController methods:**
- `create($data)` - Create new order
- `getOrderById($id)` - Get order with details
- `getOrdersByUserId($user_id)` - Get user's order history
- `getAllOrders($limit)` - Get all orders (admin)
- `getOrderStats()` - Get order statistics
- `updateStatus($order_id, $status)` - Update order status
- `delete($id)` - Cancel/delete order

**CartController methods:**
- `add($user_id, $meal_id, $quantity)` - Add item to cart
- `getByUserId($user_id)` - Get user's cart
- `getItemCount($user_id)` - Count items
- `update($cart_id, $quantity)` - Change quantity
- `remove($cart_id)` - Remove item
- `clear($user_id)` - Empty cart
- `getTotal($user_id)` - Calculate total

**UserController methods:**
- `getAll($limit, $role)` - Get all users
- `getStats()` - User statistics
- `create($data)` - Create new user
- `update($id, $data)` - Edit user
- `delete($id)` - Remove user
- `getUserById($id)` - Get user details

**ReportController methods:**
- `getMonthlyReport($month, $year)` - Monthly sales
- `getBestsellers($limit)` - Top selling meals
- `getReportByMonth($month, $year)` - Detailed monthly report
- `getTotalRevenue($month, $year)` - Total earnings
- `getTopCustomers($limit)` - Best customers
- `getDailyRevenue($date)` - Single day earnings
- `getOrderStatusBreakdown($month, $year)` - Order statuses by status

---

## 🔧 How Data Flows (Technical Architecture)

### The MVC Flow:

```
1. User interacts with page (views/)
                    ↓
2. Request sent to controller (app/controllers/)
                    ↓
3. Controller validates input (app/helpers/validation.php)
                    ↓
4. Controller calls model (app/models/)
                    ↓
5. Model queries database (PDO prepared statements)
                    ↓
6. Model returns data to controller
                    ↓
7. Controller formats response (app/helpers/functions.php)
                    ↓
8. Response sent back to view
                    ↓
9. View displays information to user
```

### Key Folders:

**`views/`** - The pages users see (40+ files)
- `public/` - Pages anyone can see
- `customer/` - Pages only customers can see
- `admin/` - Pages only admins can see
- `sales/` - Pages only sales staff can see
- `manager/` - Pages only managers can see
- `auth/` - Login and registration pages
- `partials/` - Reusable pieces (headers, sidebars, footers)

**`app/`** - Core backend code
- `models/` - Database operations (6 models)
- `controllers/` - Request handling (6 controllers)
- `helpers/` - Utility functions (5 helper files, 50+ functions)
- `config/` - Database connection setup

**`api/`** - API endpoints (for future expansion)
- `auth/` - Authentication endpoints
- `meals/` - Meal endpoints
- `orders/` - Order endpoints
- `cart/` - Cart endpoints
- `reports/` - Report endpoints

**`public/`** - Frontend assets
- `assets/css/` - Styling
- `assets/js/` - JavaScript interactivity
- `uploads/` - Uploaded meal images

**`public/assets/`** - Styling and client-side code
- `css/` - All the visual styling (colors, fonts, layouts)
- `js/` - JavaScript that makes things interactive (buttons, forms, animations)
- `images/` - Pictures used on the website
- `uploads/` - Meal pictures uploaded by admins

---

## 🔒 Security (How the System Stays Safe)

### Authentication (Making sure you are who you say you are)
- File: `app/helpers/auth.php`
- Checks if user is logged in
- Checks user's role (customer, admin, etc.)
- Prevents unauthorized access

### Password Protection
- Passwords are encrypted using **bcrypt** (military-grade encryption)
- Even admins can't see user passwords
- Files involved: `api/auth/login.php`, `api/auth/register.php`

### Role-Based Access Control (RBAC)
- Different people see different things
- Customers only see customer pages
- Admins only see admin pages
- File: `app/helpers/auth.php` - `requireRole()` function

### SQL Injection Prevention
- All database queries use **prepared statements**
- Prevents hackers from injecting malicious code
- Example in `api/meals/get.php`

---

## 📱 File Organization Quick Reference

### For **Customers** wanting to order:
```
START HERE → views/auth/login.php (Login)
                    ↓
            views/customer/dashboard.php (Main menu)
                    ↓
            views/customer/menu.php (Browse meals)
                    ↓
            views/customer/cart.php (Shopping cart)
                    ↓
            views/customer/checkout.php (Place order)
                    ↓
            views/customer/order-success.php (Confirmation)
```

### For **Admins** managing the business:
```
START HERE → views/auth/login.php (Login)
                    ↓
            views/admin/dashboard.php (Main menu)
                    ↓
            views/admin/meals.php (Manage meals)
            views/admin/users.php (Manage staff)
            views/admin/categories.php (Manage categories)
            views/admin/toggle-availability.php (Control what's available)
```

### For **Sales Staff** processing orders:
```
START HERE → views/auth/login.php (Login)
                    ↓
            views/sales/dashboard.php (Main menu)
                    ↓
            views/sales/orders.php (See orders)
                    ↓
            views/sales/order-details.php (See order items)
                    ↓
            views/sales/update-status.php (Update order status)
```

### For **Managers** viewing reports:
```
START HERE → views/auth/login.php (Login)
                    ↓
            views/manager/dashboard.php (Main menu)
                    ↓
            views/manager/monthly-report.php (Sales data)
            views/manager/bestsellers.php (Popular meals)
            views/manager/export-pdf.php (Download as PDF)
            views/manager/export-excel.php (Download as Excel)
```

---

## 💾 Important Configuration & Core Files

### Configuration
- **`app/config/database.php`** - MySQL database connection settings
- **`app/config/config.php`** - Application settings
- **`app/config/constants.php`** - Global constants

### Authentication & Authorization
- **`app/helpers/auth.php`** - Session management, role checking, permission verification
- **API**: `api/auth/login.php`, `api/auth/register.php`, `api/auth/logout.php`

### Database
- **`database/schema.sql`** - Complete database structure (all tables)
- **`database/sample-data.sql`** - Test data (users, meals, categories)

### UI Components
- **`views/partials/header.php`** - Top navigation bar
- **`views/partials/admin-sidebar.php`** - Admin menu
- **`views/partials/sales-sidebar.php`** - Sales menu
- **`views/partials/manager-sidebar.php`** - Manager menu
- **`views/partials/footer.php`** - Bottom of page

### Helper Functions Reference
**Validation** (`app/helpers/validation.php`):
- `validateEmail()` - Check email format
- `validatePhone()` - Check phone format
- `validatePassword()` - Check password strength
- `validatePrice()` - Check if price is valid
- And 14 more...

**Formatting** (`app/helpers/functions.php`):
- `formatPrice()` - Format as currency (e.g., "1,500.00")
- `formatDate()` - Format date as string
- `formatDateTime()` - Format date and time
- `generateOrderNumber()` - Create unique order ID
- `calculateOrderTotal()` - Sum with delivery fee & tax
- And 15 more...

**File Upload** (`app/helpers/upload.php`):
- `uploadMealImage()` - Handle meal picture upload
- `validateUploadDirectory()` - Check upload folder
- `isImageFile()` - Verify file is image
- And 4 more...

**Export** (`app/helpers/export.php`):
- `downloadCSV()` - Create CSV file
- `downloadExcel()` - Create Excel file
- `generatePDFHeader()` - PDF formatting
- And 7 more...

---

## 🚀 How to Use the System

### First-Time Setup
1. Make sure the database exists: `database/schema.sql` creates all tables
2. Make sure PHP server is running (XAMPP, etc.)
3. Visit the homepage

### Creating Your First Admin Account
- Database sample data: `database/sample-data.sql` includes:
  - Admin account: `admin@auntjoys.com` / password: `password`
  - Sales account: `sales@auntjoys.com`
  - Manager account: `manager@auntjoys.com`

### Adding Your First Meal
1. Login as admin
2. Go to "Manage Meals"
3. Click "Add Meal"
4. Fill in details and save

### Getting Your First Order
1. Login as customer
2. Browse menu
3. Add items to cart
4. Checkout with your address
5. Order appears for sales staff to see

---

## 📋 All Important Files at a Glance

### **Core Backend Files**

| What | File Path | What it Does |
|-----|-----------|-------------|
| **Models (6 files)** | `app/models/` | Database operations |
| User Model | `app/models/User.php` | User authentication & profile |
| Meal Model | `app/models/Meal.php` | Menu items (15+ methods) |
| Order Model | `app/models/Order.php` | Customer orders (7+ methods) |
| Cart Model | `app/models/Cart.php` | Shopping cart (7+ methods) |
| Category Model | `app/models/Category.php` | Meal categories (7+ methods) |
| Report Model | `app/models/Report.php` | Sales analytics (8+ methods) |
| | | |
| **Controllers (6 files)** | `app/controllers/` | Business logic & validation |
| Auth Controller | `app/controllers/AuthController.php` | Login, register, sessions |
| Meal Controller | `app/controllers/MealController.php` | Get, search, filter meals |
| Order Controller | `app/controllers/OrderController.php` | Create, retrieve, update orders |
| Cart Controller | `app/controllers/CartController.php` | Add/remove, manage cart |
| User Controller | `app/controllers/UserController.php` | Manage users & staff |
| Report Controller | `app/controllers/ReportController.php` | Generate sales reports |
| | | |
| **Helpers (5 files)** | `app/helpers/` | 50+ utility functions |
| Validation | `app/helpers/validation.php` | 18 validation functions |
| Formatting | `app/helpers/functions.php` | 20+ formatting functions |
| File Upload | `app/helpers/upload.php` | 7 file handling functions |
| Export | `app/helpers/export.php` | 10 PDF/Excel export functions |
| Authentication | `app/helpers/auth.php` | Session & role management |

### **Database & Configuration**

| What | File Path | Purpose |
|-----|-----------|---------|
| **Database Setup** | `database/schema.sql` | Creates all tables and structure |
| **Sample Data** | `database/sample-data.sql` | Pre-loads test data (admin, meals, etc.) |
| **Database Config** | `app/config/database.php` | MySQL connection settings |
| **App Config** | `app/config/config.php` | Application settings |
| **Constants** | `app/config/constants.php` | Global constants |

### **Views (User Pages)**

| What | File Path | Purpose |
|-----|-----------|---------|
| **Login Page** | `views/auth/login.php` | Shows login form |
| **Register Page** | `views/auth/register.php` | Shows registration form |
| | | |
| **Customer Menu** | `views/customer/menu.php` | Browse meals by category |
| **Customer Cart** | `views/customer/cart.php` | Shopping cart |
| **Customer Checkout** | `views/customer/checkout.php` | Place order form |
| **Customer Orders** | `views/customer/order-history.php` | See past orders |
| **Customer Profile** | `views/customer/profile.php` | Edit personal info |
| **Customer Dashboard** | `views/customer/dashboard.php` | Main customer page |
| | | |
| **Admin Meals** | `views/admin/meals.php` | List all meals |
| **Add Meal** | `views/admin/add-meal.php` | Create new meal |
| **Edit Meal** | `views/admin/edit-meal.php` | Change meal details |
| **Manage Availability** | `views/admin/toggle-availability.php` | Mark meals in/out of stock |
| **Admin Users** | `views/admin/users.php` | Manage staff accounts |
| **Admin Categories** | `views/admin/categories.php` | Manage meal categories |
| **Admin Dashboard** | `views/admin/dashboard.php` | Main admin panel |
| | | |
| **Sales Orders List** | `views/sales/orders.php` | See all orders |
| **Order Details** | `views/sales/order-details.php` | See what's in an order |
| **Update Status** | `views/sales/update-status.php` | Change order status |
| **Sales Dashboard** | `views/sales/dashboard.php` | Main sales panel |
| | | |
| **Monthly Report** | `views/manager/monthly-report.php` | Daily sales data |
| **Best Sellers** | `views/manager/bestsellers.php` | Most popular meals |
| **Export PDF** | `views/manager/export-pdf.php` | Save report as PDF |
| **Export Excel** | `views/manager/export-excel.php` | Save report as Excel |
| **Manager Dashboard** | `views/manager/dashboard.php` | Main manager panel |

### **Frontend Assets**

| What | File Path | Purpose |
|-----|-----------|---------|
| **Styling** | `public/assets/css/` | All visual styling (20+ files) |
| **JavaScript** | `public/assets/js/` | Interactive features (30+ files) |
| **Images** | `public/assets/images/` | Logos, banners, icons |
| **Uploads** | `public/uploads/meals/` | Meal images uploaded by admin |

---

## 🎨 User Roles Summary

| Role | Can Do | Cannot Do |
|------|--------|----------|
| **Customer** | Browse, order, track orders | Manage business |
| **Admin** | Everything - manage meals, staff, categories | View financial reports |
| **Sales** | See orders, update status | Manage meals or staff |
| **Manager** | View reports, export data | Modify orders or meals |

---

## 🤔 Frequently Asked Questions

**Q: Where are the meal pictures stored?**
A: In `public/uploads/meals/` folder when admins upload them

**Q: Where is the user data (emails, passwords)?**
A: In the `users` table in the database (MySQL)

**Q: Where is the order information stored?**
A: In the `orders` and `order_items` tables in the database

**Q: Can I see what someone ordered?**
A: Yes, if you're a manager or admin, you can view orders and sales data

**Q: How are passwords kept safe?**
A: They're encrypted using bcrypt before being stored

**Q: What happens if someone tries to access a page they're not allowed to?**
A: The system redirects them to their dashboard based on their role

---

## 📞 System Support

The system includes error logging. If something goes wrong, check:
- Your browser's console (press F12)
- Server error logs (if running locally)
- Database connection in `app/config/database.php`

---

**This is a complete online food ordering system built for Aunt Joy's Restaurant. Every feature works together to manage customers, meals, orders, and sales data efficiently.**
#   a u n t - j o y - r e s t a u r a n t - w e b - a s s i g n m e n t  
 