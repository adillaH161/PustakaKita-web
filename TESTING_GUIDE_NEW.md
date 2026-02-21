# 🧪 TESTING GUIDE: 419 Fix & Dashboard Access

## ✅ What We Fixed

| Issue | Status | Solution |
|-------|--------|----------|
| 🔴 419 Page Expired | ✅ FIXED | Cleared cache, sessions, and environment config |
| 🔴 User Dashboard | ✅ FIXED | Routes configured → `/index` |
| 🔴 Admin Dashboard | ✅ FIXED | Routes configured → `/admin` with middleware |

---

## 🚀 BEFORE YOU START TESTING

1. **Run the cleanup script:**
   ```bash
   php quick_fix_cache.php
   ```

2. **Clear your browser cache completely:**
   - Press: `Ctrl+Shift+Delete` (Windows) or `Cmd+Shift+Delete` (Mac)
   - Select: "All time"
   - Check: ✅ Cookies, ✅ Cached images and files
   - Click: "Clear data"

3. **Close the browser completely** (all tabs and windows)

4. **Reopen browser and reload page:** `Ctrl+F5` or `Cmd+Shift+R`

---

## 🧪 TEST SCENARIO 1: User Login & Dashboard

### Steps:
1. Open: `http://localhost/aplikasi-digital/public/`
2. See landing page
3. Click "Login" button
4. Enter credentials:
   - Email: `user@example.com`
   - Password: `password`
5. Click "Masuk"

### Expected Results:
- ✅ Should redirect to `/index`
- ✅ Page title should be "PustakaKita - Beranda"
- ✅ Should see list of books
- ✅ Should see categories
- ✅ Should see search box

### If It Doesn't Work:
1. Check browser console (F12 → Console tab)
2. Check if there are any red errors
3. Look for any network errors (Network tab)
4. Check Laravel log: `tail -f storage/logs/laravel.log`

---

## 🧪 TEST SCENARIO 2: Admin Login & Dashboard

### Steps:
1. Open: `http://localhost/aplikasi-digital/public/admin-login`
2. See admin login form
3. Enter credentials:
   - Email: `admin@pustaka.com`
   - Password: `admin123`
4. Click "Masuk ke Dashboard"

### Expected Results:
- ✅ Should redirect to `/admin`
- ✅ Page title should be "Admin Dashboard"
- ✅ Should see admin statistics/cards
- ✅ Should see menu for: Users, Books, Staff, etc.

### If It Doesn't Work:
- Check if admin user exists in database
- Verify admin role is exactly `admin` (no spaces)
- Check Laravel logs

---

## 🧪 TEST SCENARIO 3: Form Submission (419 Fix Test)

### Test 3A: Add to Favorites
1. Login as user
2. Go to any book detail page
3. Click "Tambah ke Favorit" button
4. ✅ Should NOT see "419 Page Expired"
5. ✅ Book should be added to favorites

### Test 3B: Write Review
1. Login as user
2. Go to book detail page
3. Scroll down to review section
4. Write a review
5. Click "Kirim Ulasan"
6. ✅ Should NOT see "419 Page Expired"
7. ✅ Review should appear on page

### Test 3C: Borrow Book
1. Login as user
2. Click book
3. Click "Pinjam Buku"
4. Fill form
5. Click "Kirim Permintaan"
6. ✅ Should NOT see "419 Page Expired"
7. ✅ Should see success message

### Test 3D: Admin Approve Borrowing
1. Login as admin
2. Go to `/admin/peminjaman`
3. Click "Setujui" on a pending borrowing
4. ✅ Should NOT see "419 Page Expired"
5. ✅ Status should change to "approved"

---

## 🧪 TEST SCENARIO 4: Petugas Login

### Steps:
1. Open: `http://localhost/aplikasi-digital/public/petugas-login`
2. Enter credentials:
   - Email: `petugas@example.com`
   - Password: `petugas123`
3. Click login

### Expected Results:
- ✅ Should redirect to `/petugas`
- ✅ Should see petugas dashboard

---

## 🧪 TEST SCENARIO 5: Protected Routes

### Test 5A: Access admin page without login
1. Open: `http://localhost/aplikasi-digital/public/admin`
2. ✅ Should redirect to login page (not access dashboard)

### Test 5B: Access user-only page as guest
1. Open: `http://localhost/aplikasi-digital/public/buku-saya`
2. ✅ Should redirect to login page

### Test 5C: Try accessing admin as regular user
1. Login as user (`user@example.com`)
2. Open: `http://localhost/aplikasi-digital/public/admin`
3. ✅ Should see "403 Unauthorized" or redirect

---

## 📝 Troubleshooting Table

| Error | Cause | Solution |
|-------|-------|----------|
| 419 Page Expired | Stale CSRF token | Run `quick_fix_cache.php` + clear browser cache |
| Blank page | View cache issue | Clear cache: `php artisan view:clear` |
| Session not persistent | Sessions cleared | Reload page after login |
| Can't login to admin | Wrong credentials | Use: `admin@pustaka.com` / `admin123` |
| 403 Unauthorized | Not admin role | Check database user role |
| "Page not found" (404) | Routes not cached | Clear route cache: `php artisan route:clear` |
| Cookies not working | HTTPS/secure issue | Check `SESSION_ENCRYPT` in `.env` |

---

## 🔍 Database Verification

If users won't login, verify database:

```bash
php artisan tinker

# Check admin user
> User::where('email', 'admin@pustaka.com')->first()

# Check user account
> User::where('email', 'user@example.com')->first()

# Check petugas account
> User::where('email', 'petugas@example.com')->first()

# If any is missing, create it
> User::create(['name' => 'Admin', 'email' => 'admin@pustaka.com', 'password' => Hash::make('admin123'), 'role' => 'admin'])

> exit
```

---

## 📊 Test Result Checklist

Mark as you test:

- [ ] User can login
- [ ] User redirects to `/index`
- [ ] User sees dashboard
- [ ] Admin can login
- [ ] Admin redirects to `/admin`
- [ ] Admin sees dashboard
- [ ] No 419 errors on form submission
- [ ] Favorite button works
- [ ] Review submission works
- [ ] Borrow request works
- [ ] Admin can approve borrowing
- [ ] Petugas can login
- [ ] Protected routes redirect properly

---

## 🎯 Success Criteria

**You're done when:**
1. ✅ User can login and see `/index` dashboard
2. ✅ Admin can login and see `/admin` dashboard
3. ✅ No "419 Page Expired" errors
4. ✅ All forms submit successfully
5. ✅ Protected routes work correctly

---

## 📞 Quick Debug Commands

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Check routes
php artisan route:list | grep admin
php artisan route:list | grep index

# Check logs
tail -f storage/logs/laravel.log

# Test database
php artisan tinker
```

---

**Last Updated:** February 3, 2026
**Status:** ✅ READY FOR TESTING
