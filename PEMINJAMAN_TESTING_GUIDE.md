# 🧪 TESTING GUIDE - PEMINJAMAN BUKU FITUR

## Setup Database (Jika Belum Ada Data)

```bash
php artisan migrate
php artisan db:seed
```

Atau jalankan script setup:
```bash
php add_dummy_books.php
php add_dummy_reviews.php
```

---

## 📋 Test Cases

### 1. USER RIWAYAT PEMINJAMAN

#### Test 1.1: Load Page
- **URL**: `http://localhost/aplikasi-digital/riwayat-peminjaman`
- **Expected**: 
  - [ ] Page loads with 4 stat cards
  - [ ] Stat cards show correct counts (Menunggu, Dipinjam, Dikembalikan, Ditolak)
  - [ ] Filter buttons visible (Semua, Menunggu, Dipinjam, Dikembalikan, Ditolak)
  - [ ] Book cards display in grid layout (3 columns on desktop)

#### Test 1.2: Status Filter
- **Action**: Click "Menunggu" filter button
- **Expected**:
  - [ ] Button becomes active (orange background)
  - [ ] Only "menunggu" status books displayed
  - [ ] Other status books hidden
  
#### Test 1.3: Countdown Timer
- **Check**: Peminjaman dengan status "dipinjam"
- **Expected**:
  - [ ] Timer shows "Sisa X hari untuk dikembalikan"
  - [ ] If <= 3 days: Red warning background
  - [ ] If overdue: "Terlambat X hari" in red

#### Test 1.4: Denda Display
- **Check**: Peminjaman dengan denda > 0
- **Expected**:
  - [ ] Denda box shows: "Rp XX.XXX"
  - [ ] Red styling applied
  - [ ] Alert icon visible

#### Test 1.5: Empty State
- **Action**: Filter status dengan no results
- **Expected**:
  - [ ] Empty state displays
  - [ ] "Belum Ada Riwayat Peminjaman" message
  - [ ] "Jelajahi Koleksi Buku" button visible

#### Test 1.6: Pagination
- **Check**: If > 10 peminjaman
- **Expected**:
  - [ ] Pagination links appear
  - [ ] Can navigate to next/previous pages
  - [ ] Active page highlighted

#### Test 1.7: Responsive Design
- **Action**: Resize to mobile (480px)
- **Expected**:
  - [ ] Stat cards: 2 columns
  - [ ] Book cards: Full width single column
  - [ ] Title font size reduces to 24px
  - [ ] All elements properly spaced

---

### 2. USER PINJAM BUKU

#### Test 2.1: Load Page
- **URL**: `http://localhost/aplikasi-digital/peminjaman-buku`
- **Expected**:
  - [ ] Page loads with search box
  - [ ] Category filter buttons visible
  - [ ] Books grid displays (4 columns on desktop)
  - [ ] Each card shows: cover, title, author, category badge, action buttons

#### Test 2.2: Search Functionality
- **Action**: Type "Laskar" in search box
- **Expected**:
  - [ ] Books filtered in real-time
  - [ ] Only books with "laskar" in title/author show
  - [ ] Can clear and search again

#### Test 2.3: Category Filter
- **Action**: Click "Fiksi" category
- **Expected**:
  - [ ] Button becomes active (orange)
  - [ ] Only "Fiksi" books display
  - [ ] Count reduces correctly

#### Test 2.4: Combined Search + Filter
- **Action**: Filter "Fiksi" + search "Anak"
- **Expected**:
  - [ ] Both filters work together
  - [ ] Only Fiksi books with "Anak" in title display

#### Test 2.5: Like/Favorite
- **Action**: Click heart icon on book card
- **Expected**:
  - [ ] Heart becomes filled (orange background)
  - [ ] Status persists on page refresh
  - [ ] Only works when logged in

#### Test 2.6: Detail Link
- **Action**: Click "Lihat Detail" button
- **Expected**:
  - [ ] Navigate to book detail page
  - [ ] Book info loads correctly

#### Test 2.7: Empty Results
- **Action**: Search for non-existent book
- **Expected**:
  - [ ] Empty state displays
  - [ ] "Tidak ada buku yang ditemukan" message

#### Test 2.8: Pagination
- **Check**: If > 12 books
- **Expected**:
  - [ ] Pagination appears
  - [ ] Can navigate pages
  - [ ] Books load correctly on each page

#### Test 2.9: Responsive Design
- **Action**: Resize to mobile
- **Expected**:
  - [ ] Grid: minmax(150px, 1fr)
  - [ ] Search box full width
  - [ ] Category filters wrap properly
  - [ ] Book cover height: 180px

---

### 3. STYLING & UX

#### Test 3.1: Color Consistency
- **Check**:
  - [ ] Hijau tua (#1e5a3f) used in primary elements
  - [ ] Oren (#ff8c00) used in highlights
  - [ ] Gradients applied correctly

#### Test 3.2: Hover Effects
- **Action**: Hover over cards
- **Expected**:
  - [ ] Cards lift up (translateY(-8px))
  - [ ] Shadow enhances
  - [ ] Smooth 0.3s transition

#### Test 3.3: Icons
- **Check**:
  - [ ] All Font Awesome icons display
  - [ ] No missing icon placeholders
  - [ ] Icons properly sized

#### Test 3.4: Typography
- **Check**:
  - [ ] Headings bold (weight 700)
  - [ ] Body text readable
  - [ ] Font sizes appropriate

---

### 4. DATABASE & BACKEND

#### Test 4.1: Data Loading
- **Check**:
  - [ ] Peminjaman data loads from database
  - [ ] Book data loads correctly
  - [ ] User filtering works (only own peminjaman)

#### Test 4.2: Status Counts
- **Check**:
  - [ ] Stat cards show correct counts
  - [ ] Counts match actual data
  - [ ] Updates after new peminjaman

#### Test 4.3: Relationships
- **Check**:
  - [ ] Buku object accessible from Peminjaman
  - [ ] Pengarang displays correctly
  - [ ] Cover image path valid

#### Test 4.4: Authentication
- **Check**:
  - [ ] Unauthenticated users can't access pages
  - [ ] Redirects to login
  - [ ] Data scoped to current user

---

## 🐛 Common Issues & Solutions

### Issue: Books not displaying
- **Solution**: Check if Kategori relationship exists
- **Solution**: Verify cover image paths in database

### Issue: Search not working
- **Solution**: Check if data attributes are set correctly
- **Solution**: Verify strtolower() is working

### Issue: Like button not persisting
- **Solution**: Ensure BukuController has toggleLike method
- **Solution**: Check if favorit table exists and relationship is set

### Issue: Stat counts wrong
- **Solution**: Run migration to create/update tables
- **Solution**: Check user_id is set correctly in peminjaman

### Issue: Pagination links broken
- **Solution**: Ensure route names match: 'user.riwayat-peminjaman', 'user.peminjaman-buku'
- **Solution**: Check if blade pagination component configured correctly

---

## ✅ Production Checklist

Before going live:

- [ ] All data migrations run
- [ ] Test data seeded
- [ ] All routes registered
- [ ] Asset paths correct (CSS, images, icons)
- [ ] Responsive design tested on devices
- [ ] Search/filter functions work
- [ ] Database relationships verified
- [ ] User authentication working
- [ ] No console errors
- [ ] No 404 errors for assets
- [ ] Colors match design system
- [ ] Performance acceptable (< 2s load time)

---

## 🚀 Performance Tips

1. **Database**:
   - Add indexes on user_id, status in peminjaman table
   - Use eager loading with ->with(['buku'])

2. **Caching**:
   - Cache kategori queries
   - Cache user's stat counts

3. **Images**:
   - Compress book covers
   - Use WebP format if supported
   - Lazy load images

4. **Frontend**:
   - Minify CSS/JS in production
   - Use CDN for Font Awesome
   - Enable browser caching

---

## 📞 Support

For issues or questions:
1. Check error logs: `storage/logs/laravel.log`
2. Enable debug mode: `.env` set `APP_DEBUG=true`
3. Check database: Run migrations if needed

---

**Last Updated**: January 2025
**Status**: Ready for Testing ✅
