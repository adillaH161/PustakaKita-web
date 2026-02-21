# Admin Login Issue - SOLVED ✅

## Problem Found
User tried to log in with `admin@example.com` but the actual admin account in the database is:
- **Email**: `admin@pustaka.com`
- **Password**: `admin123`

## Root Cause
The admin user in the database was created with email `admin@pustaka.com`, not `admin@example.com`. When the user tried logging in with the wrong email, the authentication failed silently and they weren't recognized as admin, causing the middleware to redirect them to the user dashboard instead of the admin dashboard.

## Solution Applied
Added a credentials hint box to the login page showing the correct credentials for testing.

## Database Users
Current admin user:
```
Name: Admin
Email: admin@pustaka.com
Role: admin
```

All other test users have the role `user` or `petugas`.

## How to Test Admin Features
1. Go to `/admin-login`
2. Enter email: `admin@pustaka.com`
3. Enter password: `admin123`
4. Click "Masuk ke Dashboard"
5. You should be redirected to `/admin` (admin dashboard)
6. Navigate to Admin → Reviews (`/admin/ulasan`) to manage reviews
