# Customer Dashboard Testing Checklist

## Pre-Testing Setup
- [ ] Database is running (phpMyAdmin accessible)
- [ ] Apache/XAMPP is running
- [ ] All database tables created (users, categories, meals, etc.)
- [ ] Session folder has write permissions

## 1. Authentication Flow

### Registration
- [ ] Navigate to `http://localhost/aunt-joy-restaurant/views/auth/register.php`
- [ ] Fill in all fields with valid data
- [ ] Click "Order Now" button
- [ ] Redirected to dashboard
- [ ] User data saved to `users` table

### Login
- [ ] Logout from dashboard
- [ ] Navigate to login page
- [ ] Enter registered credentials
- [ ] Click Login button
- [ ] Redirected to dashboard
- [ ] User name displays in header

### Session
- [ ] Check browser developer tools → Application → Cookies
- [ ] `PHPSESSID` cookie should exist
- [ ] Refresh page - still logged in
- [ ] Close browser and reopen - logged out (session expired)

## 2. Dashboard Page

- [ ] Dashboard loads without errors
- [ ] Welcome greeting shows correct user name
- [ ] Header displays: Dashboard, Menu, Cart, Orders, Profile, Settings, Logout
- [ ] Stats section loads (Total Orders, Pending, Completed, Total Spent)
- [ ] Recent Orders section shows/empty message displays
- [ ] Quick Actions cards visible and clickable
- [ ] Profile Preview shows user info correctly
- [ ] Recommended meals section loads or shows loading
- [ ] Page is responsive (check mobile view at 375px width)

## 3. Navigation & Header

### Main Navigation Links
- [ ] "Dashboard" link works - goes to dashboard
- [ ] "Menu" link works - goes to menu page
- [ ] "Cart" link works - goes to cart page
- [ ] "Orders" link works - goes to order-history page
- [ ] "Profile" link works - goes to profile page
- [ ] "Settings" link works - goes to settings page
- [ ] User name displays in header
- [ ] Logout button visible

### Mobile Menu
- [ ] On mobile (< 768px), hamburger menu button visible
- [ ] Click hamburger - menu opens
- [ ] All navigation links visible in mobile menu
- [ ] Click link - navigates and menu closes
- [ ] Click outside menu - menu closes

### Header Logout
- [ ] Click Logout button
- [ ] Confirmation dialog appears (optional)
- [ ] Session destroyed
- [ ] Redirected to login page
- [ ] Accessing dashboard redirects to login

## 4. Menu Page

- [ ] Menu page loads (`/views/customer/menu.php`)
- [ ] Page title shows "Browse Our Delicious Menu"
- [ ] Filter buttons visible (All Items, and categories if available)
- [ ] "All Items" filter is active by default
- [ ] Meal cards display in grid (4 columns on desktop, 1 on mobile)
- [ ] Each meal card shows:
  - [ ] Meal image (or placeholder)
  - [ ] Meal name
  - [ ] Description
  - [ ] Price
  - [ ] "Add" button
- [ ] Click "Add" button on a meal:
  - [ ] Button shows "Added!" confirmation
  - [ ] Item added to localStorage (check DevTools)
  - [ ] Button reverts to "Add" after 1.5 seconds
- [ ] Filter buttons work (click category, meals filter)
- [ ] Page responsive on mobile

## 5. Shopping Cart Page

### Empty Cart
- [ ] Visit `/views/customer/cart.php` before adding items
- [ ] Shows "Your cart is empty" message
- [ ] "Browse Menu" button visible and links to menu

### Cart with Items
- [ ] Add items from menu
- [ ] Visit cart page
- [ ] All items display with:
  - [ ] Item name
  - [ ] Price
  - [ ] Quantity (with - and + buttons)
  - [ ] Item total
  - [ ] Delete button

### Cart Operations
- [ ] Click "+" button - quantity increases
- [ ] Click "-" button - quantity decreases
- [ ] Quantity doesn't go below 1
- [ ] Click delete (trash icon) - item removed
- [ ] Totals recalculate automatically

### Order Summary (Right Sidebar)
- [ ] Subtotal displays correctly
- [ ] Delivery fee shows MK50.00
- [ ] Tax (10%) calculates correctly
- [ ] Total includes subtotal + delivery + tax
- [ ] All numbers update when cart changes
- [ ] "Proceed to Checkout" button visible
- [ ] "Continue Shopping" button visible

## 6. Checkout Page

- [ ] Access checkout from cart page
- [ ] Form pre-filled with user data (name, email, phone if in session)
- [ ] Delivery form shows fields:
  - [ ] Full Name
  - [ ] Email
  - [ ] Phone Number
  - [ ] Delivery Address (required)
  - [ ] Special Instructions (optional)

### Payment Method Selection
- [ ] "Cash on Delivery" option visible and selected by default
- [ ] "Debit/Credit Card" option visible
- [ ] "Mobile Money" option visible
- [ ] Can select different payment methods
- [ ] Selection highlights properly

### Order Summary on Checkout
- [ ] Right sidebar shows order items list
- [ ] Each item shows name, quantity, price
- [ ] Subtotal, delivery, tax display
- [ ] Total amount correct
- [ ] Summary stays visible while scrolling (on desktop)

### Place Order
- [ ] Fill required fields
- [ ] Click "Place Order" button
- [ ] Validates that delivery address is filled
- [ ] Shows error if validation fails
- [ ] Redirected to order-success page on success
- [ ] Cart cleared from localStorage

## 7. Order Success Page

- [ ] Success page loads after checkout
- [ ] Large success icon (checkmark) displays
- [ ] "Order Confirmed!" heading visible
- [ ] Message about order preparation
- [ ] Order ID displays (generated format)
- [ ] Estimated delivery time shows
- [ ] Total amount displays

### Success Action Buttons
- [ ] "Track Order" button - goes to order history
- [ ] "Order Again" button - goes to menu
- [ ] "Back to Dashboard" button - goes to dashboard
- [ ] Confirmation email message visible

## 8. Order History Page

- [ ] Navigate to order history from dashboard or header
- [ ] Page loads with filter options:
  - [ ] Status dropdown (All Orders, Pending, Preparing, Ready, Completed)
  - [ ] Date range input

### Orders Display
- [ ] Sample orders display (demo data loads)
- [ ] Each order shows:
  - [ ] Order ID
  - [ ] Order Date
  - [ ] Status badge with color
  - [ ] Items list
  - [ ] Total amount
  - [ ] "View Details" button
  - [ ] "Reorder" button

### Filtering
- [ ] Select status - list filters
- [ ] Select "All Orders" - all visible again
- [ ] Empty state shows when no results

## 9. Profile Page

- [ ] Profile page loads
- [ ] User avatar displays (placeholder icon)
- [ ] User name shows in header
- [ ] User email shows below name

### Profile Form
- [ ] Full Name field pre-filled with session name
- [ ] Email field pre-filled (disabled/read-only)
- [ ] Phone field pre-filled or empty
- [ ] Can edit name and phone
- [ ] "Save Changes" button clickable
- [ ] Shows success message on submit

### Profile Sidebar
- [ ] Account Status shows "Active" with green badge
- [ ] Quick Links sidebar shows:
  - [ ] Order History link
  - [ ] Settings link
  - [ ] Logout link
- [ ] Links are clickable and navigate correctly

## 10. Settings Page

- [ ] Settings page loads
- [ ] Left sidebar with buttons:
  - [ ] Notifications (selected by default)
  - [ ] Privacy
  - [ ] Preferences
  - [ ] Danger Zone

### Notifications Section
- [ ] "Email Notifications" toggle visible and checked
- [ ] "SMS Alerts" toggle visible
- [ ] "Promotional Offers" toggle visible and checked
- [ ] Toggles can be switched on/off

### Privacy Section
- [ ] "Profile Visibility" dropdown visible (Private/Public)
- [ ] "Show Order History" toggle visible

### Preferences Section
- [ ] "Default Delivery Address" input field
- [ ] "Language" dropdown (English/Chichewa)

### Danger Zone Section
- [ ] Red styling/warning theme applied
- [ ] "Change Password" button visible
- [ ] "Delete Account" button visible (red)

### Navigation Between Sections
- [ ] Click each button - corresponding section shows
- [ ] Other sections hide
- [ ] Visual feedback shows active section

## 11. Security Tests

### Session Protection
- [ ] Open new incognito window
- [ ] Try accessing `/views/customer/dashboard.php` directly
- [ ] Should redirect to login page
- [ ] Try accessing `/views/customer/cart.php`
- [ ] Should redirect to login page

### Public vs Logged-In Pages
- [ ] After logging in, try accessing `/views/auth/login.php`
- [ ] Should redirect to dashboard (not show login form)
- [ ] Try accessing `/views/auth/register.php`
- [ ] Should redirect to dashboard

## 12. Responsive Design Tests

### Desktop (1200px+)
- [ ] All pages display properly
- [ ] Navigation links visible in header
- [ ] Two-column layouts work (cart/checkout sidebars)
- [ ] Three-column settings layout works

### Tablet (768px - 1024px)
- [ ] Pages adjust to tablet width
- [ ] Navigation may collapse
- [ ] Single column layouts where needed
- [ ] Touch-friendly buttons

### Mobile (375px)
- [ ] Hamburger menu visible
- [ ] All content readable
- [ ] Buttons touch-friendly
- [ ] No horizontal scrolling
- [ ] Forms are easy to fill
- [ ] Images scale appropriately

## 13. Visual & Styling Tests

### Color Scheme
- [ ] Orange primary color (#ff9800) used for main buttons
- [ ] Yellow accent color (#ffc107) used for highlights
- [ ] Neutral grays used for text/backgrounds
- [ ] Consistent color usage across all pages

### Typography
- [ ] Fonts are readable
- [ ] Headers are prominent
- [ ] Body text is legible
- [ ] Font sizes scale on mobile

### Spacing & Layout
- [ ] Consistent padding/margins
- [ ] Cards have proper shadows
- [ ] Elements properly aligned
- [ ] No overlapping content

### Interactive Elements
- [ ] Buttons have hover effects
- [ ] Links change color on hover
- [ ] Form fields have focus states
- [ ] Transitions are smooth

## 14. Browser Compatibility

- [ ] Chrome - All pages work
- [ ] Firefox - All pages work
- [ ] Safari - All pages work
- [ ] Edge - All pages work
- [ ] Mobile Safari (iOS) - All pages work
- [ ] Chrome Mobile (Android) - All pages work

## 15. Console Errors

While testing each page:
- [ ] Open Developer Tools (F12)
- [ ] Go to Console tab
- [ ] No JavaScript errors should appear
- [ ] No 404 errors for CSS/JS files
- [ ] No CORS errors

## 16. LocalStorage Data

- [ ] Open DevTools → Application → LocalStorage
- [ ] Check `cart` key contains correct JSON
- [ ] After checkout, `lastOrder` key appears
- [ ] After success page loads, `lastOrder` key cleared
- [ ] After logout, cart persists (feature: continue shopping)

## 17. Performance Checks

- [ ] Pages load in < 2 seconds
- [ ] Images lazy load (check in Network tab)
- [ ] CSS/JS files are loaded once per page
- [ ] No duplicate requests
- [ ] No 404 errors

## 18. Edge Cases

### Empty States
- [ ] Empty cart - proper message + CTA button
- [ ] No orders - proper message + "Start Ordering" button
- [ ] No recommended meals - handles gracefully

### Data Validation
- [ ] Checkout won't submit without address
- [ ] Invalid phone format warning (if implemented)
- [ ] Email field validates format

### Navigation Flow
- [ ] Back button works correctly
- [ ] Browser back button works
- [ ] After logout, can't go back to dashboard with back button

## Final Checklist

### Before Going Live
- [ ] All 18 sections passed ✓
- [ ] No console errors
- [ ] Works on all target browsers
- [ ] Responsive on all screen sizes
- [ ] Database integration ready (if needed)
- [ ] API endpoints connected (if needed)
- [ ] Session security verified

## Notes Section

Use this space to document any issues found:

```
Issue 1: ___________________________________
Fix: ______________________________________

Issue 2: ___________________________________
Fix: ______________________________________
```

---

**Testing Date:** _______________  
**Tester Name:** _______________  
**Result:** ✅ PASS / ⚠️ PARTIAL / ❌ FAIL
