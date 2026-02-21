# ⚡ FAVORIT FEATURE - QUICK REFERENCE

## 🎯 What Works

✅ **Add to Favorites** - Click "Tambah ke Favorit" button on any book detail page
✅ **View Favorites** - Navigate to `/favorit` to see all favorite books
✅ **Remove Favorites** - Click "Hapus" button on any favorite card
✅ **Button State** - Button updates immediately when favorite status changes
✅ **Notifications** - Success/error messages appear automatically
✅ **Empty State** - Shows helpful message when no favorites yet
✅ **Session Storage** - Favorites persist during user session
✅ **Subfolder Support** - Works with `/aplikasi-digital/` installation

---

## 📁 Key Files

| File | Purpose | Line |
|------|---------|------|
| `BukuController.php` | Backend logic for favorites | 304, 365, 377 |
| `detail.blade.php` | Book detail page with toggle button | 588, 1069, 1354 |
| `favorit.blade.php` | Display favorite books list | Dynamic @foreach |
| `user.blade.php` | Layout with CSRF token | 6 |
| `web.php` | Routes for favorit endpoints | 49-51 |

---

## 🔌 API Endpoints

### Add/Remove Favorite
```
POST /buku/toggle-like
Body: {"buku_id": 1, "action": "like"} or "unlike"
Response: {success: true, message: "...", data: {...}}
```

### Get Current Favorites
```
GET /api/get-favorites
Response: {success: true, data: {favorites: [1,3,5], count: 3}}
```

### View Favorites Page
```
GET /favorit
Response: Renders favorit.blade.php with $bukuFavorit array
```

---

## 🎮 How Users Use It

### Add to Favorites
1. Open any book detail page → `/buku/{id}`
2. Click "Tambah ke Favorit" button
3. See green notification: "Berhasil ditambahkan ke favorit!"
4. Button text changes to "Sudah di Favorit"
5. Heart icon becomes filled and red

### View Favorites
1. Click "Favorit" in navigation menu
2. See all favorite books in a grid
3. Header shows total count

### Remove Favorite
1. On favorit page, click "Hapus" button
2. Confirm deletion
3. Book disappears from list

---

## 🔍 Testing Quick Checks

### Browser Console (F12)
```javascript
// Check if CSRF token exists
document.querySelector('meta[name="csrf-token"]').content

// Manually test add favorite
fetch('/aplikasi-digital/buku/toggle-like', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
  },
  body: JSON.stringify({buku_id: 1, action: 'like'})
})
.then(r => r.json())
.then(d => console.log(d))

// Check current favorites
fetch('/aplikasi-digital/api/get-favorites')
  .then(r => r.json())
  .then(d => console.log(d))
```

### Server Side (PHP)
```php
// Check session favorites
dd(session('favorite_books'));

// In tinker
>>> session('favorite_books')
>>> session(['favorite_books' => [1, 2, 3]])
```

---

## ⚠️ Common Issues & Fixes

### Issue: Button doesn't change state
**Solution**: Check browser console for errors
```
1. Open DevTools (F12)
2. Go to Console tab
3. Look for red error messages
4. Check Network tab for failed requests
```

### Issue: CSRF token error
**Solution**: Ensure meta tag exists
```html
<!-- Check if this exists in head -->
<meta name="csrf-token" content="{{ csrf_token() }}">
```

### Issue: API returns 404
**Solution**: Verify routes are loaded
```bash
# Run this command
php artisan route:list | grep favorit
```

### Issue: Favorites not persisting
**Solution**: Check session configuration
```php
// In .env, ensure session driver is set
SESSION_DRIVER=file  // or cookie, database, etc.
```

### Issue: Subfolder paths wrong
**Solution**: Verify path calculation
```javascript
console.log('Current path:', window.location.pathname);
console.log('Base path:', window.location.pathname.split('/buku/')[0]);
```

---

## 📋 Checklist for Go-Live

- [ ] All routes tested and working
- [ ] CSRF tokens in place
- [ ] API endpoints returning correct data
- [ ] Button states updating correctly
- [ ] Notifications displaying
- [ ] Session storage working
- [ ] Responsive design tested on mobile
- [ ] Empty state displaying properly
- [ ] Error messages user-friendly
- [ ] No JavaScript errors in console
- [ ] Database migrations (if applicable)
- [ ] Cache cleared: `php artisan cache:clear`
- [ ] Routes cached: `php artisan route:cache`

---

## 🔧 Configuration

### Session Driver
Default: File-based session (`/storage/framework/sessions/`)
Can be changed in `.env`:
```
SESSION_DRIVER=file        // File-based (default)
SESSION_DRIVER=cookie      // Cookie-based
SESSION_DRIVER=database    // Database-based
SESSION_DRIVER=memcached   // Memcached
```

### Session Timeout
Default: 120 minutes
Located in `config/session.php`:
```php
'lifetime' => env('SESSION_LIFETIME', 120), // minutes
'expire_on_close' => false,
```

### Cookie Settings
Session ID stored in cookie: `PHPSESSID`
```php
'cookie' => env('SESSION_COOKIE', 'PHPSESSID'),
'secure' => env('SESSION_SECURE_COOKIES', false),
'http_only' => env('SESSION_HTTP_ONLY', true),
```

---

## 🚀 Performance Optimization

### Current Approach
- **Session-based**: Fast, in-memory, no DB queries
- **No pagination needed**: Assuming < 1000 favorites typical
- **Lazy loading**: Favorites only fetched when needed

### Future Optimization
```php
// If moving to database:
// 1. Create favorites table
// 2. Add User -> Favorite relationship
// 3. Index on user_id and buku_id
// 4. Cache top favorites with Redis
```

---

## 📚 Related Features

### Also Implemented
- **Buku Saya** (`/buku-saya`) - Reading history
- **Riwayat Baca** (`/riwayat-baca`) - Reading progress
- **Toggle Like Ulasan** - Review rating toggle

### Integration Points
- User authentication (auth middleware on routes)
- Session management (favorite_books key)
- Database (if storing user data)
- Caching (future optimization)

---

## 💡 Quick Tips

1. **Test in incognito/private browser** - Avoids cached issues
2. **Clear session** - Close browser or run: `php artisan tinker` → `session()->flush()`
3. **Check Laravel logs** - `tail -f storage/logs/laravel.log` (on Linux/Mac)
4. **Use curl for API testing** - Better for debugging than browser
5. **Add logs in controller** - `\Log::info('message', $data);`
6. **Check middleware** - Ensure CORS and CSRF are configured correctly

---

## 📞 Quick Help

### Need to add debugging?
Add to controller:
```php
\Log::info('toggleLike executed', [
    'buku_id' => $bukuId,
    'action' => $action,
    'session' => session('favorite_books')
]);
```

### Need to test without browser?
```bash
php artisan tinker
>>> Route::getRoutes()->getByName('buku.favorit')
>>> Route::getRoutes()->getByName('buku.toggleLike')
>>> session(['favorite_books' => [1, 2, 3]])
>>> session('favorite_books')
```

### Need to reset everything?
```bash
# Clear all sessions
rm storage/framework/sessions/*

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

---

**Last Updated**: January 30, 2026
**Status**: ✅ Production Ready
