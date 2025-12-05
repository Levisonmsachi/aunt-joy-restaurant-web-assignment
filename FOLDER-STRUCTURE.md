# Aunt Joy's Restaurant - Complete Folder Structure

## 📁 Project Directory Map

This document shows where every file is located and what it does.

---

```
aunt-joy-restaurant/
│
├── 📁 public/                          # 👀 WHAT USERS SEE (Frontend)
│   │
│   ├── 📁 assets/                      # 🎨 ALL STYLING & JAVASCRIPT
│   │   │
│   │   ├── 📁 css/                     # 🎨 STYLING (Colors, Fonts, Layout)
│   │   │   ├── public-style.css              # 🌍 Global styles (buttons, forms, colors)
│   │   │   ├── auth-files.css               # 🔑 Login/Register page styling
│   │   │   ├── admin-dashboard.css          # 👑 Admin page styling
│   │   │   ├── admin-sidebar.css            # 📋 Admin sidebar styling
│   │   │   ├── admin-meals.css              # 🍔 Meal management styling
│   │   │   ├── admin-users.css              # 👥 User management styling
│   │   │   ├── admin-toggle-availability.css # 🔄 Toggle availability styling
│   │   │   ├── sales-dashboard.css          # 📱 Sales panel styling
│   │   │   ├── sales-orders.css             # 📋 Sales orders styling
│   │   │   ├── sales-update-status.css      # 🔄 Status update styling
│   │   │   ├── manager-dashboard.css        # 💼 Manager panel styling
│   │   │   ├── manager-monthly-report.css   # 📅 Report styling
│   │   │   ├── manager-bestsellers.css      # 🏆 Bestsellers styling
│   │   │   ├── private-customer-header.css  # 👨‍🍳 Customer header styling
│   │   │   ├── private-customer-pages.css   # 👨‍🍳 Customer pages styling
│   │   │   ├── private-customer-cart-enhanced.css # 🛒 Cart styling
│   │   │   ├── customer-menu-enhanced.css   # 📜 Menu styling
│   │   │   ├── responsive.css               # 📱 Mobile & tablet styles
│   │   │   └── ... (other CSS files)        # More styling
│   │   │
│   │   ├── 📁 js/                      # 💻 JAVASCRIPT (Interactivity)
│   │   │   ├── auth-manager.js              # 🔐 Login/Register logic
│   │   │   ├── public-header.js             # 🌐 Public page header
│   │   │   ├── public-menu.js               # 📜 Menu browsing & search
│   │   │   ├── public-contact.js            # 📞 Contact form handling
│   │   │   ├── admin-sidebar.js             # 📋 Admin sidebar menu
│   │   │   ├── admin-meals.js               # 🍔 Delete meal functionality
│   │   │   ├── admin-toggle-availability.js # 🔄 Toggle meal status
│   │   │   ├── admin-users.js               # 👥 User management actions
│   │   │   ├── admin-add-user.js            # ➕ Add user form
│   │   │   ├── admin-edit-user.js           # ✏️ Edit user form
│   │   │   ├── admin-edit-meal.js           # ✏️ Edit meal form
│   │   │   ├── checkout.js                  # 💰 Checkout form logic
│   │   │   ├── private-customer-cart.js     # 🛒 Shopping cart management
│   │   │   ├── private-customer-order-history.js # 📜 Order history
│   │   │   ├── private-customer-order-success.js # ✅ Order confirmation
│   │   │   ├── private-customer-profile.js  # 👤 Profile page
│   │   │   ├── private-customer-settings.js # ⚙️ Customer settings
│   │   │   ├── private-header.js            # 🔝 Private pages header
│   │   │   ├── sales-orders.js              # 📋 Sales order listing
│   │   │   ├── sales-order-details.js       # 🔍 Order details
│   │   │   ├── sales-update-status.js       # 🔄 Update order status
│   │   │   ├── manager-reports.js           # 📊 Report functionality
│   │   │   ├── manager-monthly-report.js    # 📅 Monthly report
│   │   │   ├── manager-bestsellers.js       # 🏆 Bestsellers report
│   │   │   ├── manager-export-pdf.js        # 📄 PDF export
│   │   │   ├── manager-export-excel.js      # 📊 Excel export
│   │   │   ├── customer-header.js           # 👨‍🍳 Customer header
│   │   │   ├── validation.js                # ✅ Form validation (currently empty)
│   │   │   ├── main.js                      # ⚡ Global functions (currently empty)
│   │   │   ├── customer.js                  # 👨‍🍳 Customer functions (currently empty)
│   │   │   ├── admin.js                     # 👑 Admin functions (currently empty)
│   │   │   ├── sales.js                     # 📱 Sales functions (currently empty)
│   │   │   ├── manager.js                   # 💼 Manager functions (currently empty)
│   │   │   └── public.js                    # 🌐 Public functions (currently empty)
│   │   │
│   │   ├── 📁 images/                  # 🖼️ IMAGES & ICONS
│   │   │   ├── (category images)            # Images for meal categories
│   │   │   ├── (banner images)              # Homepage banners
│   │   │   └── logo.png                     # 🏷️ Restaurant logo
│   │   │
│   │   └── 📁 ... (other assets)        # Additional styling/scripts
│   │
│   ├── 📁 uploads/                     # 📤 UPLOADED FILES (Dynamic)
│   │   └── meals/                           # 🍔 Meal images uploaded by admin
│   │
│   └── 📄 index.php                    # 🏠 MAIN ENTRY POINT
│       └── Redirects to public homepage or customer dashboard
│
│
├── 📁 app/                             # 🧠 BACKEND LOGIC (PHP Core)
│   │
│   ├── 📁 config/                      # ⚙️ CONFIGURATION
│   │   ├── database.php                     # 🗄️ Database connection setup
│   │   │   └── Connects to MySQL database
│   │   ├── config.php                       # ⚙️ Application settings
│   │   └── constants.php                    # 📋 Global constants
│   │
│   ├── 📁 controllers/                 # 🎯 CONTROLLERS (MVC - Request Handlers)
│   │   ├── PublicController.php             # 🌐 Handles public pages (empty)
│   │   ├── AuthController.php               # 🔐 Handles login/register
│   │   │   ├── login($email, $password) - Validates and authenticates user
│   │   │   ├── register($name, $email, $phone, $pass) - Creates new account
│   │   │   ├── logout() - Destroys session
│   │   │   └── checkSession() - Verifies user session
│   │   ├── MealController.php               # 🍔 Handles meal operations
│   │   │   ├── getAvailableMeals($page, $limit) - Get paginated meals
│   │   │   ├── getByCategory($category_id, $page, $limit) - Filter by category
│   │   │   ├── search($keyword) - Search meals
│   │   │   ├── getFeatured() - Get featured meals
│   │   │   ├── getMealById($id) - Get single meal
│   │   │   ├── create() - Add new meal
│   │   │   ├── update() - Edit meal
│   │   │   ├── delete($id) - Remove meal
│   │   │   └── toggleAvailability($id, $status) - In/out of stock
│   │   ├── OrderController.php              # 📦 Handles orders
│   │   │   ├── create($data) - Create new order
│   │   │   ├── getOrderById($id) - Get order details
│   │   │   ├── getOrdersByUserId($user_id) - Get user's orders
│   │   │   ├── getAllOrders($limit) - Get all orders (admin)
│   │   │   ├── getOrderStats() - Get order statistics
│   │   │   ├── updateStatus($order_id, $status) - Change order status
│   │   │   └── delete($id) - Cancel/remove order
│   │   ├── CartController.php               # 🛒 Handles cart
│   │   │   ├── add($user_id, $meal_id, $quantity) - Add to cart
│   │   │   ├── getByUserId($user_id) - Get user's cart
│   │   │   ├── getItemCount($user_id) - Count items in cart
│   │   │   ├── update($cart_id, $quantity) - Update quantity
│   │   │   ├── remove($cart_id) - Remove item
│   │   │   ├── clear($user_id) - Clear entire cart
│   │   │   └── getTotal($user_id) - Calculate cart total
│   │   ├── UserController.php               # 👤 Handles users
│   │   │   ├── getAll($limit, $role) - Get all users
│   │   │   ├── getStats() - Get user statistics
│   │   │   ├── create($data) - Create new user
│   │   │   ├── update($id, $data) - Edit user
│   │   │   ├── delete($id) - Remove user
│   │   │   └── getUserById($id) - Get user details
│   │   └── ReportController.php             # 📊 Handles reports
│   │       ├── getMonthlyReport($month, $year) - Monthly sales
│   │       ├── getBestsellers($limit) - Top selling meals
│   │       ├── getReportByMonth($month, $year) - Detailed monthly report
│   │       ├── getTotalRevenue($month, $year) - Total earnings
│   │       ├── getTopCustomers($limit) - Best customers
│   │       ├── getDailyRevenue($date) - Single day earnings
│   │       └── getOrderStatusBreakdown($month, $year) - Order statuses
│   │
│   ├── 📁 models/                      # 💾 MODELS (MVC - Data Handling)
│   │   ├── User.php                         # 👤 User data operations
│   │   │   ├── login($email, $password) - Authenticate user
│   │   │   ├── register($data) - Create new account
│   │   │   ├── emailExists($email) - Check email availability
│   │   │   └── getUserById($id) - Fetch user record
│   │   ├── Meal.php                         # 🍔 Meal operations
│   │   │   ├── getAll() - All meals with join to category
│   │   │   ├── getTotalCount() - Total meal count
│   │   │   ├── getAvailableMeals($page, $limit) - Available only
│   │   │   ├── getAvailableCount() - Count available meals
│   │   │   ├── getByCategory($category_id) - Filter by category
│   │   │   ├── getCategoryCount($category_id) - Count in category
│   │   │   ├── search($keyword) - Search by name/description
│   │   │   ├── getFeatured() - Get featured meals only
│   │   │   ├── getMealById($id) - Single meal details
│   │   │   ├── create($data) - Add new meal
│   │   │   ├── update($data) - Edit meal
│   │   │   ├── delete($id) - Remove meal
│   │   │   ├── toggleAvailability($id, $status) - Toggle in/out stock
│   │   │   └── setFeatured($id, $status) - Mark as featured
│   │   ├── Order.php                        # 📦 Order operations
│   │   │   ├── create() - Insert new order
│   │   │   ├── getOrderById($id) - Order with user details
│   │   │   ├── getOrdersByUserId($user_id) - User's order history
│   │   │   ├── getAllOrders($limit) - All orders paginated
│   │   │   ├── getOrderStats() - Count by status
│   │   │   ├── updateStatus($id, $status) - Change status
│   │   │   └── delete($id) - Remove order
│   │   ├── Cart.php                         # 🛒 Cart operations
│   │   │   ├── add($data) - Add item to cart
│   │   │   ├── getByUserId($user_id) - User's cart items
│   │   │   ├── update($cart_id, $quantity) - Change quantity
│   │   │   ├── remove($cart_id) - Remove item
│   │   │   ├── clear($user_id) - Empty cart
│   │   │   └── getTotal($user_id) - Sum of cart value
│   │   ├── Category.php                     # 📂 Category operations
│   │   │   ├── getAll() - All categories
│   │   │   ├── getCategoryById($id) - Single category
│   │   │   ├── getTotalCount() - Category count
│   │   │   ├── create($data) - Add category
│   │   │   ├── update($data) - Edit category
│   │   │   ├── delete($id) - Remove category
│   │   │   └── getCategoriesWithMealCount() - Categories with meal totals
│   │   └── Report.php                       # 📊 Report operations
│   │       ├── getMonthlyReport($month, $year) - Monthly sales data
│   │       ├── getMonthlyStats($month, $year) - Monthly statistics
│   │       ├── getBestsellers($limit) - Top selling meals
│   │       ├── getReportByMonth($month, $year) - Detailed monthly report
│   │       ├── getTotalRevenue($month, $year) - Total earnings
│   │       ├── getTopCustomers($limit) - Customer rankings
│   │       ├── getDailyRevenue($date) - Single day earnings
│   │       └── getOrderStatusBreakdown($month, $year) - Order statuses
│   │
│   └── 📁 helpers/                     # 🛠️ HELPER FUNCTIONS
│       ├── auth.php                         # 🔐 Authentication helpers
│       │   ├── startSessionSafely() - Start session safely
│       │   ├── requireRole() - Check user role
│       │   ├── isLoggedIn() - Check if user logged in
│       │   ├── logout() - Log user out
│       │   ├── getCurrentUserId() - Get current user ID
│       │   ├── getUserRole() - Get current user role
│       │   └── getRoleDashboardPath() - Get dashboard path by role
│       ├── validation.php                   # ✅ Form validation (18 functions)
│       │   ├── validateEmail() - Email format check
│       │   ├── validatePhone() - Phone validation
│       │   ├── validatePassword() - Password strength
│       │   ├── validateName() - Name validation
│       │   ├── validatePrice() - Price validation
│       │   ├── validateQuantity() - Quantity check
│       │   ├── validateURL() - URL validation
│       │   ├── validateDeliveryAddress() - Address validation
│       │   ├── sanitizeString() - XSS prevention
│       │   ├── sanitizeEmail() - Email sanitization
│       │   └── More validation functions...
│       ├── functions.php                    # 🛠️ General helpers (20+ functions)
│       │   ├── formatPrice() - Currency formatting
│       │   ├── formatCurrency() - Add currency symbol
│       │   ├── formatDate() - Date formatting
│       │   ├── formatDateTime() - DateTime formatting
│       │   ├── timeAgo() - Relative time display
│       │   ├── generateOrderNumber() - Create order ID
│       │   ├── calculateDeliveryFee() - Compute delivery cost
│       │   ├── calculateTax() - Calculate tax amount
│       │   ├── calculateOrderTotal() - Total with fees
│       │   ├── getOrderStatusColor() - Status color mapping
│       │   ├── getOrderStatusBadge() - HTML badge for status
│       │   └── More utility functions...
│       ├── upload.php                       # 📤 File upload (6 functions)
│       │   ├── uploadMealImage() - Handle meal image upload
│       │   ├── deleteFile() - Remove uploaded file
│       │   ├── getFileSize() - Get file size
│       │   ├── getFileExtension() - Extract extension
│       │   ├── isImageFile() - Check if valid image
│       │   ├── sanitizeFilename() - Safe filename
│       │   └── validateUploadDirectory() - Check upload path
│       └── export.php                       # 📄 PDF/Excel export (10 functions)
│           ├── generateCSVContent() - Create CSV data
│           ├── escapeCsvField() - Escape CSV values
│           ├── downloadCSV() - Download CSV file
│           ├── downloadExcel() - Download Excel file
│           ├── formatDataForExport() - Prepare export data
│           └── More export functions...
│
│
├── 📁 api/                             # 🔌 API ENDPOINTS (Backend Routes)
│   │
│   ├── 📁 auth/                        # 🔐 AUTHENTICATION API
│   │   ├── login.php                        # 🔑 Login endpoint
│   │   │   └── Validates email/password and creates session
│   │   ├── register.php                     # ✍️ Registration endpoint
│   │   │   └── Creates new user account
│   │   ├── logout.php                       # 👋 Logout endpoint
│   │   │   └── Destroys user session
│   │   └── session.php                      # 🔐 Session checking
│   │
│   ├── 📁 meals/                       # 🍽️ MEALS API
│   │   ├── get.php                          # 📥 Get all/filtered meals
│   │   │   └── Returns meals by category with pagination
│   │   ├── search.php                       # 🔍 Search meals (currently empty)
│   │   ├── get-by-category.php              # 📂 Get meals by category (currently empty)
│   │   └── featured.php                     # ⭐ Get featured meals (currently empty)
│   │
│   ├── 📁 cart/                        # 🛒 CART API
│   │   ├── get.php                          # 📥 Get cart items (currently empty)
│   │   ├── add.php                          # ➕ Add to cart (currently empty)
│   │   ├── update.php                       # ✏️ Update quantity (currently empty)
│   │   ├── remove.php                       # ❌ Remove from cart (currently empty)
│   │   └── clear.php                        # 🧹 Clear cart (currently empty)
│   │   └── Note: Cart uses browser localStorage instead
│   │
│   ├── 📁 orders/                      # 📦 ORDERS API
│   │   ├── create.php                       # 🆕 Create order (currently empty)
│   │   ├── get.php                          # 📥 Get customer's orders
│   │   │   └── Returns user's past 5 orders
│   │   ├── status.php                       # 🔄 Update order status (currently empty)
│   │   └── track.php                        # 🚚 Track order (currently empty)
│   │
│   └── 📁 reports/                     # 📊 REPORTS API
│       ├── generate.php                     # 📄 Generate report (currently empty)
│       ├── monthly.php                      # 📅 Monthly sales (currently empty)
│       └── bestsellers.php                  # 🏆 Best selling items (currently empty)
│
│
├── 📁 views/                           # 👀 HTML TEMPLATES (MVC - Views)
│   │
│   ├── 📁 public/                      # 🌐 PUBLIC PAGES (No login required)
│   │   ├── homepage.php                     # 🏠 Homepage
│   │   │   └── Landing page with restaurant info
│   │   ├── menu.php                         # 📜 Browse all meals
│   │   │   └── Public menu browsing (no login needed)
│   │   ├── about.php                        # 👥 About restaurant
│   │   ├── contact.php                      # 📞 Contact form
│   │   └── privacy.php                      # 🔒 Privacy policy
│   │
│   ├── 📁 auth/                        # 🔐 AUTHENTICATION PAGES
│   │   ├── login.php                        # 🔑 Login page
│   │   │   └── Email/password login form
│   │   ├── register.php                     # ✍️ Registration page
│   │   │   └── Create new customer account
│   │   └── forgot-password.php              # 🔓 Password reset (currently empty)
│   │
│   ├── 📁 customer/                    # 👨‍🍳 CUSTOMER PAGES (Login required)
│   │   ├── dashboard.php                    # 🏠 Customer dashboard
│   │   │   └── Main page for logged-in customers
│   │   ├── menu.php                         # 📜 Browse menu
│   │   │   └── Browse meals, search, filter by category
│   │   ├── cart.php                         # 🛒 Shopping cart
│   │   │   └── View cart, change quantities, remove items
│   │   ├── checkout.php                     # 💰 Checkout form
│   │   │   └── Enter delivery address, place order
│   │   ├── order-success.php                # ✅ Order confirmation
│   │   │   └── Shows order details after purchase
│   │   ├── order-history.php                # 📜 See past orders
│   │   │   └── View all previous orders with details
│   │   ├── profile.php                      # 👤 Customer profile
│   │   │   └── View/edit personal information
│   │   └── settings.php                     # ⚙️ Customer settings
│   │       └── Notification & payment preferences
│   │
│   ├── 📁 admin/                       # 👑 ADMIN PAGES (Admin only)
│   │   ├── dashboard.php                    # 📊 Admin dashboard
│   │   │   └── Main admin panel
│   │   ├── meals.php                        # 🍔 List all meals
│   │   │   └── View all meals with CRUD options
│   │   ├── add-meal.php                     # ➕ Add new meal
│   │   │   └── Form to create meal
│   │   ├── edit-meal.php                    # ✏️ Edit meal details
│   │   │   └── Modify existing meal
│   │   ├── categories.php                   # 📂 Manage categories
│   │   │   └── Add/view meal categories
│   │   ├── users.php                        # 👥 Manage staff/users
│   │   │   └── View all users (customers, staff)
│   │   ├── add-user.php                     # ➕ Add new user
│   │   │   └── Create new admin/sales/manager account
│   │   ├── edit-user.php                    # ✏️ Edit user details
│   │   │   └── Modify user information
│   │   └── toggle-availability.php          # 🔄 Toggle meal status
│   │       └── Mark meals as in-stock or out-of-stock
│   │
│   ├── 📁 sales/                       # 📱 SALES PAGES (Sales staff only)
│   │   ├── dashboard.php                    # 🎯 Sales dashboard
│   │   │   └── Main panel for sales staff
│   │   ├── orders.php                       # 📋 View all orders
│   │   │   └── List of all customer orders
│   │   ├── order-details.php                # 🔍 See order details
│   │   │   └── View items, address, phone for one order
│   │   └── update-status.php                # 🔄 Update order status
│   │       └── Change order from Pending → Preparing → Delivered
│   │
│   ├── 📁 manager/                     # 💼 MANAGER PAGES (Manager only)
│   │   ├── dashboard.php                    # 📈 Manager dashboard
│   │   │   └── Main panel for managers
│   │   ├── reports.php                      # 📊 Reports main page
│   │   │   └── Access all reports
│   │   ├── monthly-report.php               # 📅 Monthly sales
│   │   │   └── Daily sales data for current month
│   │   ├── bestsellers.php                  # 🏆 Top selling meals
│   │   │   └── Most ordered items with revenue
│   │   ├── export-pdf.php                   # 📄 Export as PDF
│   │   │   └── Generate printable PDF report
│   │   └── export-excel.php                 # 📊 Export as CSV/Excel
│   │       └── Generate Excel-compatible file
│   │
│   └── 📁 partials/                    # 🧩 REUSABLE COMPONENTS
│       ├── header.php                       # 🔝 Top navigation bar
│       │   └── Navigation and user menu
│       ├── header_customer.php              # 👨‍🍳 Customer header
│       │   └── Customer-specific header
│       ├── footer.php                       # 🔚 Bottom section
│       │   └── Footer with links, copyright
│       ├── navbar.php                       # 🧭 Navigation menu (currently empty)
│       ├── admin-sidebar.php                # 📋 Admin left menu
│       │   └── Navigation for admin pages
│       ├── sales-sidebar.php                # 📱 Sales left menu
│       │   └── Navigation for sales pages
│       ├── manager-sidebar.php              # 💼 Manager left menu
│       │   └── Navigation for manager pages
│       └── messages.php                     # 💬 Alert messages (currently empty)
│           └── Success/error/info alerts
│
│
├── 📁 database/                        # 🗃️ DATABASE (MySQL)
│   │
│   ├── schema.sql                           # 🏗️ Complete database structure
│   │   ├── users table                      # 👤 Store user accounts
│   │   ├── meals table                      # 🍔 Store food items
│   │   ├── categories table                 # 📂 Store meal categories
│   │   ├── orders table                     # 📦 Store customer orders
│   │   ├── order_items table                # 📋 Store items in each order
│   │   ├── cart table                       # 🛒 Store shopping carts
│   │   ├── user_preferences table           # ⚙️ Store user settings
│   │   ├── reviews table                    # ⭐ Store meal reviews
│   │   ├── notifications table              # 🔔 Store notifications
│   │   ├── user_sessions table              # 🔐 Store login sessions
│   │   └── security_events table            # 🔒 Store security logs
│   │
│   ├── sample-data.sql                      # 🧪 Test/demo data
│   │   ├── Sample admin account: admin@auntjoys.com / password
│   │   ├── Sample sales account: sales@auntjoys.com / password
│   │   ├── Sample manager account: manager@auntjoys.com / password
│   │   ├── 18 sample meals with details
│   │   ├── 6 categories (Breakfast, Lunch, Dinner, etc.)
│   │   └── Sample customers and orders
│   │
│   ├── 📁 migrations/                  # 🚚 Database version control
│   │   ├── 001_initial.sql                 # 🏗️ Initial table creation
│   │   ├── 002_meals.sql                   # 🍔 Meal-related tables
│   │   └── 003_orders.sql                  # 📦 Order-related tables
│   │
│   └── 📁 backup/                      # 💾 Database backups
│       └── backup.php                       # 🤖 Auto backup script
│
│
├── 📁 .htaccess                        # 🔒 URL rewriting & security rules
│
├── 📄 index.php                        # 🚀 Main entry point
│   └── Redirects to appropriate page based on role
│
├── 📄 logout.php                       # 👋 Logout script
│   └── Logs user out and redirects to login
│
├── 📄 README.md                        # 📖 Complete documentation
│   └── Explains entire system in simple English
│
└── 📄 FOLDER-STRUCTURE.md              # 📁 This file
    └── Shows where everything is located
```

---

## 📊 Files by Function

### 🔐 **Authentication Files** (Login/Register)
```
views/auth/login.php                    → Login page UI
views/auth/register.php                 → Registration page UI
api/auth/login.php                      → Login processing
api/auth/register.php                   → Registration processing
api/auth/logout.php                     → Logout processing
app/helpers/auth.php                    → Role checking & permissions
```

### 👨‍🍳 **Customer Ordering Files**
```
views/customer/menu.php                 → Browse & search meals
views/customer/cart.php                 → Shopping cart
views/customer/checkout.php             → Place order form
views/customer/order-success.php        → Order confirmation
views/customer/order-history.php        → See past orders
public/assets/js/public-menu.js         → Menu search/filter
public/assets/js/private-customer-cart.js → Cart operations
public/assets/js/checkout.js            → Checkout form
```

### 🍔 **Admin Meal Management Files**
```
views/admin/meals.php                   → List meals
views/admin/add-meal.php                → Add new meal
views/admin/edit-meal.php               → Edit meal
views/admin/toggle-availability.php     → Mark in/out of stock
views/admin/categories.php              → Manage categories
public/assets/js/admin-meals.js         → Delete meal
```

### 👥 **Admin Staff Management Files**
```
views/admin/users.php                   → List all staff
views/admin/add-user.php                → Add new user
views/admin/edit-user.php               → Edit user
app/models/User.php                     → User data operations
```

### 📦 **Sales Order Processing Files**
```
views/sales/orders.php                  → View all orders
views/sales/order-details.php           → See order contents
views/sales/update-status.php           → Change order status
public/assets/js/sales-update-status.js → Update status handling
```

### 📊 **Manager Reporting Files**
```
views/manager/monthly-report.php        → Daily sales data
views/manager/bestsellers.php           → Most popular meals
views/manager/export-pdf.php            → Download as PDF
views/manager/export-excel.php          → Download as Excel
```

### 🛠️ **Core System Files**
```
app/config/database.php                 → Database connection
app/helpers/auth.php                    → Authentication logic
database/schema.sql                     → Database structure
database/sample-data.sql                → Test data
```

---

## 🎯 Quick Navigation

### If you want to change **Customer**:
- UI Design → Look in `public/assets/css/` for customer CSS files
- Functionality → Check `public/assets/js/private-customer-*.js`
- Pages → Edit `views/customer/*.php`

### If you want to change **Admin**:
- UI Design → Look in `public/assets/css/admin-*.css`
- Functionality → Check `public/assets/js/admin-*.js`
- Pages → Edit `views/admin/*.php`

### If you want to change **Sales**:
- UI Design → Look in `public/assets/css/sales-*.css`
- Functionality → Check `public/assets/js/sales-*.js`
- Pages → Edit `views/sales/*.php`

### If you want to change **Manager**:
- UI Design → Look in `public/assets/css/manager-*.css`
- Functionality → Check `public/assets/js/manager-*.js`
- Pages → Edit `views/manager/*.php`

### If you want to change **Database**:
- Table structure → Edit `database/schema.sql`
- Add test data → Edit `database/sample-data.sql`
- Database queries → Look in `app/models/*.php`

### If you want to change **Security/Login**:
- Authentication logic → `app/helpers/auth.php`
- Login processing → `api/auth/login.php`
- Registration → `api/auth/register.php`

---

## 🔤 File Naming Convention

| File Type | Naming Pattern | Example |
|-----------|----------------|---------|
| **Pages** | `page-name.php` | `login.php`, `dashboard.php` |
| **Styles** | `section-name.css` | `admin-dashboard.css`, `responsive.css` |
| **Scripts** | `section-name.js` | `admin-meals.js`, `checkout.js` |
| **Backend logic** | `action-name.php` | `login.php`, `register.php` |
| **Data models** | `Entity.php` | `User.php`, `Meal.php` |
| **Helpers** | `purpose.php` | `auth.php`, `validation.php` |

---

## 📈 Folder Size Summary

| Folder | Purpose | Files Count | Size |
|--------|---------|-------------|------|
| `public/assets/css/` | Styling | 20+ | Colors, layouts, responsive |
| `public/assets/js/` | Interactivity | 30+ | Forms, menus, animations |
| `views/` | User interfaces | 40+ | Pages users see |
| `api/` | Backend endpoints | 20+ | Data processing |
| `app/` | Core logic | 15+ | Models, helpers, config |
| `database/` | Data storage | 3 | Schema, samples, migrations |

---

## 🚀 Common Tasks - Where to Find Files

### **"I need to add a new page"**
1. Create file in `views/` (public/ or customer/ or admin/ etc.)
2. Add CSS in `public/assets/css/`
3. Add JavaScript in `public/assets/js/`
4. Create route/link in nav/sidebar

### **"I need to change colors/styling"**
1. Open relevant CSS file in `public/assets/css/`
2. Modify color values
3. Test in browser (reload page)

### **"I need to add a new meal field"**
1. Update `database/schema.sql` (add column to meals table)
2. Update `views/admin/add-meal.php` (add form field)
3. Update `views/admin/edit-meal.php` (add form field)
4. Update meal display pages to show new field

### **"I need to change the logo"**
1. Replace file in `public/assets/images/`
2. Update image path in header files:
   - `views/partials/header.php`
   - `views/partials/admin-sidebar.php`

### **"I need to add validation to a form"**
1. Check `public/assets/js/` for the relevant JS file
2. Add validation logic
3. Or use `app/helpers/validation.php` helpers

---

## 📋 Database Tables Structure

### `users` table - Stores login accounts
- id, full_name, email, phone, password, role, address, is_active, created_at

### `meals` table - Stores food items
- id, category_id, name, description, price, image_url, is_available, created_at

### `categories` table - Stores meal categories
- id, name, description, image_url, is_active

### `orders` table - Stores customer orders
- id, user_id, order_number, total_amount, status, delivery_address, customer_phone, created_at

### `order_items` table - Stores items in each order
- id, order_id, meal_id, quantity, unit_price, total_price

### `cart` table - Stores shopping carts
- id, user_id, meal_id, quantity, created_at

### `user_preferences` table - Stores user settings
- id, user_id, email_notifications, sms_notifications, preferred_payment_method

---

## 🔧 Special Notes

### ✅ Fully Implemented & Working
**Controllers (7 files):**
- `AuthController.php` - Complete login/register handling
- `MealController.php` - Full meal CRUD operations with filtering
- `OrderController.php` - Order management and statistics
- `CartController.php` - Shopping cart operations
- `UserController.php` - User/staff management
- `ReportController.php` - Sales reporting and analytics
- `PublicController.php` - Empty (for future use)

**Models (6 files):**
- `Meal.php` - 15+ database methods for meals
- `Order.php` - 7+ order handling methods
- `Cart.php` - 7+ cart management methods
- `Category.php` - 7+ category operations
- `Report.php` - 8+ reporting methods
- `User.php` - User authentication and management

**Helpers (5 files with 50+ functions total):**
- `validation.php` - 18 validation & sanitization functions
- `functions.php` - 20+ formatting & utility functions
- `upload.php` - 7 file handling functions
- `export.php` - 10 PDF/Excel export functions
- `auth.php` - Session & role management

**API Endpoints:**
- `api/auth/login.php` - Login
- `api/auth/register.php` - Registration
- `api/meals/get.php` - Fetch meals

**View Files:**
- All `views/` files working (40+ pages)
- All CSS files in `public/assets/css/`
- JavaScript files in `public/assets/js/`

### 📋 Partially Implemented (API endpoints)
These API files are empty and can use the controllers instead:
- `api/meals/search.php` - Use MealController->search()
- `api/cart/*.php` - Use CartController methods
- `api/orders/create.php` - Use OrderController->create()
- `api/reports/*.php` - Use ReportController methods

---

## 💾 How to Backup

**Backup database:**
```
Run: database/backup/backup.php
Or export from phpMyAdmin
```

**Backup entire project:**
```
Copy entire aunt-joy-restaurant/ folder
Save to another location or cloud storage
```

---

**End of Folder Structure Documentation**

This guide helps anyone (technical or non-technical) understand where every file is and what it does.
