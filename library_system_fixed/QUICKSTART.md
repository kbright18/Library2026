# 🚀 QUICK START GUIDE - Library Management System v2.0

## Installation in 5 Minutes ⏱️

### Step 1: Extract Files
1. Download the ZIP file
2. Extract to: `C:\xampp\htdocs\library`

### Step 2: Start XAMPP
1. Open XAMPP Control Panel
2. Start Apache
3. Start MySQL

### Step 3: Access System
Open browser and go to: `http://localhost/library`

### Step 4: Login
Use your existing login credentials from the users table

**That's it!** ✅ The system is ready to use.

---

## ✨ What Changed?

### 1. ❌ Students Module Removed
- No more "Manage Students" option
- Orders now accept borrower names directly

### 2. 🔗 Orders & Returns Linked
- See return status directly in orders
- Click to process returns from orders page
- Returns show complete order information

### 3. 🎨 Modern Beautiful UI
- Gradient cards on dashboard
- Color-coded status badges
- Better tables and forms
- Mobile responsive

---

## 📊 Key Features Overview

### Dashboard
Four main cards:
1. **📖 Manage Books** - Add/edit/delete books
2. **📋 Manage Orders** - Track borrowing
3. **🔄 Manage Returns** - Process returns
4. **🚪 Logout** - Sign out

### Order Status
- ⏳ **Pending** (Yellow) - Book not returned
- ✓ **Returned** (Green) - Book returned

### Book Status
- 🟢 **In Stock** - Quantity > 5
- 🟡 **Low Stock** - Quantity 1-5
- 🔴 **Out of Stock** - Quantity = 0

### Return Tracking
- Shows days borrowed
- 🔴 Red if > 14 days (overdue)
- 🟢 Green if <= 14 days

---

## 🎯 Common Tasks

### Add a Book
Dashboard → Manage Books → ➕ Add New Book

### Borrow a Book
Dashboard → Manage Orders → ➕ New Order
- Enter borrower name
- Select book
- Select librarian
- Submit

### Return a Book
**Method 1:** Dashboard → Manage Orders → Click "Process Return"
**Method 2:** Dashboard → Manage Returns → ➕ Process Return

---

## ⚠️ Important Notes

1. **Database**: Uses your existing `new_library_management` database
2. **Data Safe**: All your existing data is preserved
3. **No Changes**: Don't need to modify anything in phpMyAdmin
4. **Compatibility**: Works with your current XAMPP setup

---

## 🆘 Need Help?

### Can't login?
- Check users table in phpMyAdmin
- Make sure user exists

### Database error?
- Verify MySQL is running in XAMPP
- Check config/db.php settings

### Styles not working?
- Clear browser cache (Ctrl + F5)
- Check if assets folder exists

---

## 📁 Folder Structure
```
library/
├── assets/          (CSS & JavaScript)
├── auth/            (Login/Logout)
├── books/           (Book management)
├── config/          (Database config)
├── orders/          (Order management)
├── returns/         (Return management)
├── dashboard.php    (Main page)
└── index.php        (Entry point)
```

---

## 🎉 Enjoy!

Your improved library management system is ready to use!

**Version:** 2.0  
**Compatibility:** PHP 7.4+, MySQL 5.7+  
**Status:** Production Ready ✅

For detailed documentation, see README.md
For complete change list, see CHANGES.md
