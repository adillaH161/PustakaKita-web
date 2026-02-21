# 🧪 KATEGORI MANAGEMENT - TESTING & VERIFICATION GUIDE

## ✅ Checklist Sebelum Testing

**System Requirements:**
- [x] Laravel framework sudah berjalan
- [x] Database connection active
- [x] AdminController updated dengan kategori methods
- [x] Views folder kategori created
- [x] Routes kategori added
- [x] Storage symlink created
- [x] File permissions OK (755 or 777)

---

## 🚀 Quick Start - Setup Testing

### 1. Clear All Caches
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### 2. Verify Storage Symlink
```bash
# Command
php artisan storage:link

# Check output
# INFO  The [C:\xampp\htdocs\aplikasi-digital\public\storage] link has been connected to [C:\xampp\htdocs\aplikasi-digital\storage\app/public].
```

### 3. Create Storage Directories
```bash
# Should exist: C:\xampp\htdocs\aplikasi-digital\storage\app\public\kategori
# If not, create it:
mkdir storage\app\public\kategori
```

---

## 📋 Testing Scenarios

### TEST 1: Access Kategori List Page
**URL:** `http://localhost/aplikasi-digital/admin/kategori`
**Expected:**
- Page loads without error
- "Kelola Kategori" header visible
- Empty state message OR kategori table visible
- "Tambah Kategori" button present

**Debug if fail:**
```bash
# Check routes registered
php artisan route:list | grep kategori

# Check file exists
dir resources\views\admin\kategori\
```

---

### TEST 2: Add New Kategori (Without Photo)
**Steps:**
1. Click "Tambah Kategori" button
2. Enter:
   - Nama: "Fiksi"
   - Deskripsi: "Buku cerita fiksi"
   - Photo: Leave empty
3. Click "Simpan Kategori"

**Expected:**
- Redirect to kategori list
- Success message: "Kategori berhasil ditambahkan"
- New kategori appears in table
- No photo icon shows placeholder

**Debug if fail:**
```bash
# Check form errors in console (F12)
# Check Laravel logs:
tail -f storage\logs\laravel.log

# Check database
php artisan tinker
> Kategori::all()
```

---

### TEST 3: Add New Kategori (With Photo)
**Steps:**
1. Click "Tambah Kategori"
2. Enter:
   - Nama: "Pendidikan"
   - Deskripsi: "Buku-buku pendidikan"
   - Photo: Select image file (JPG/PNG/GIF, < 2MB)
3. Verify preview shows
4. Click "Simpan Kategori"

**Expected:**
- Photo preview visible before submit
- File uploaded successfully
- Photo visible in list table
- File exists in storage/app/public/kategori/

**Debug if fail:**
```bash
# Check upload directory exists
dir storage\app\public\kategori\

# Check Laravel storage access
php artisan tinker
> Storage::exists('public/kategori')
```

---

### TEST 4: Validation - Duplicate Nama
**Steps:**
1. Add kategori "Fiksi"
2. Try add another "Fiksi"
3. Click "Simpan Kategori"

**Expected:**
- Form validation error
- Error message: "nama field is already taken"
- Not saved to database

**Debug if fail:**
```bash
# Check validation rules in controller
grep -n "unique:kategori" app/Http/Controllers/AdminController.php
```

---

### TEST 5: Validation - Invalid Photo
**Steps:**
1. Click "Tambah Kategori"
2. Select file:
   - Invalid type (PDF, ZIP, etc.)
   - OR oversized (> 2MB)
3. Click "Simpan Kategori"

**Expected:**
- Validation error appears
- Error message about file type/size
- File not uploaded

---

### TEST 6: Edit Kategori (Change Name Only)
**Steps:**
1. From list, click edit button (🖊️) on a kategori
2. Change nama to: "Fiksi - Klasik"
3. Leave deskripsi & photo unchanged
4. Click "Simpan Perubahan"

**Expected:**
- Redirect to list
- Success message
- Updated nama shows in table
- Photo unchanged

---

### TEST 7: Edit Kategori (Change Photo)
**Steps:**
1. Click edit on kategori with photo
2. Upload new photo
3. Verify preview shows new photo
4. Click "Simpan Perubahan"

**Expected:**
- Old photo removed from storage
- New photo visible in list
- Only new file exists in storage folder
- No orphan files left

**Debug if fail:**
```bash
# Check files in storage
dir storage\app\public\kategori\

# Check database photo field
php artisan tinker
> Kategori::find(1)->foto
```

---

### TEST 8: Delete Kategori (No Books)
**Steps:**
1. From list, click delete button (🗑️)
2. Confirm deletion
3. Check result

**Expected:**
- Confirmation dialog appears
- Kategori deleted from list
- Photo removed from storage
- Success message shown

**Debug if fail:**
```bash
# Check kategori count
php artisan tinker
> Kategori::count()

# Check file deleted
dir storage\app\public\kategori\
```

---

### TEST 9: Delete Kategori (With Books) - SHOULD FAIL
**Steps:**
1. Assign some books to kategori
2. Try delete kategori
3. Confirm deletion

**Expected:**
- Error message: "Kategori tidak bisa dihapus karena masih memiliki buku"
- Kategori not deleted
- Still visible in list

**Debug if fail:**
```bash
# Check relationships
php artisan tinker
> $k = Kategori::find(1)
> $k->buku()->count()
```

---

### TEST 10: Pagination
**Setup:**
1. Add 20+ kategori using SQL or loop

**Steps:**
1. Go to kategori list
2. Check pagination (15 per page)
3. Click next page
4. Click previous page

**Expected:**
- Page 1 shows items 1-15
- Page 2 shows items 16-30
- Navigation buttons work
- Total count correct

**Debug if fail:**
```bash
# Check pagination in controller
grep -n "paginate" app/Http/Controllers/AdminController.php
```

---

### TEST 11: Breadcrumb Navigation
**Steps:**
1. Go to create page: `/admin/kategori/create`
2. Check breadcrumb path
3. Click "Dashboard" link in breadcrumb
4. Verify redirect works

**Expected:**
- Breadcrumb shows: Dashboard > Kategori > Tambah Baru
- Links clickable and redirect correctly

---

### TEST 12: Responsive Design
**Device Testing:**
1. Mobile (375px width) - use DevTools
2. Tablet (768px width)
3. Desktop (1024px+)

**Expected on all devices:**
- Table responsive (horizontal scroll if needed)
- Form readable and inputs usable
- Buttons not overlapping
- Images scale properly
- No layout broken

---

## 🔍 Manual Testing Commands

### Check Controller Methods Exist
```bash
php artisan tinker
> method_exists(\App\Http\Controllers\AdminController::class, 'kategoriList')
> method_exists(\App\Http\Controllers\AdminController::class, 'storeKategori')
```

### Check Routes Registered
```bash
php artisan route:list --name=admin.kategori
```

### Query Kategori Data
```bash
php artisan tinker
> \App\Models\Kategori::all()
> \App\Models\Kategori::withCount('buku')->get()
```

### Check Storage
```bash
php artisan tinker
> \Illuminate\Support\Facades\Storage::files('public/kategori')
```

---

## 📊 Database Verification

### Check Kategori Table Structure
```sql
DESCRIBE kategori;
```

**Expected columns:**
```
id          | bigint
nama        | varchar(100)
deskripsi   | text
foto        | varchar(255)
created_at  | timestamp
updated_at  | timestamp
```

### Check Buku Relationship
```sql
DESCRIBE buku;
-- Should have: kategori_id (int)
```

### Sample Queries
```sql
-- Count all kategori
SELECT COUNT(*) FROM kategori;

-- Kategori with book count
SELECT k.id, k.nama, COUNT(b.id) as jumlah_buku 
FROM kategori k 
LEFT JOIN buku b ON b.kategori_id = k.id 
GROUP BY k.id;

-- Kategori with no books (safe to delete)
SELECT k.* FROM kategori k 
WHERE k.id NOT IN (SELECT DISTINCT kategori_id FROM buku);
```

---

## 🐛 Common Issues & Solutions

### Issue 1: 404 Not Found on kategori page
**Cause:** Routes not registered or cache not cleared
**Solution:**
```bash
php artisan route:clear
php artisan cache:clear
```

### Issue 2: Photo not uploading
**Cause:** Storage folder doesn't exist or permission denied
**Solution:**
```bash
mkdir storage\app\public\kategori
icacls storage\app\public\kategori /grant Everyone:F
```

### Issue 3: Validation error "foto field" even when empty
**Cause:** File input not cleared between requests
**Solution:** Browser - Hard refresh (Ctrl+Shift+R)

### Issue 4: Photo not visible in list
**Cause:** Symlink not created or public/storage folder issue
**Solution:**
```bash
php artisan storage:link

# Or delete and recreate
rmdir /s public\storage
php artisan storage:link
```

### Issue 5: Edit form doesn't load
**Cause:** Kategori ID not found or database error
**Solution:**
```bash
# Check ID exists
php artisan tinker
> \App\Models\Kategori::find(999)
```

### Issue 6: Delete not working
**Cause:** CSRF token missing or relationship constraint
**Solution:**
- Check form has @csrf
- Verify no books assigned to kategori

---

## ✅ Final Verification Checklist

Before considering implementation complete:

- [ ] Can access kategori list page
- [ ] Can view all kategori in table
- [ ] Can add kategori without photo
- [ ] Can add kategori with photo
- [ ] Photo preview works
- [ ] Duplicate nama validation works
- [ ] Can edit kategori (name, desc, photo)
- [ ] Old photo deleted on edit
- [ ] Can delete kategori without books
- [ ] Cannot delete kategori with books
- [ ] Pagination works (if > 15 kategori)
- [ ] Responsive design OK (mobile/tablet/desktop)
- [ ] All error messages display correctly
- [ ] All success messages display correctly
- [ ] Breadcrumb navigation works
- [ ] Icons & styling consistent
- [ ] Database data matches displayed data

---

## 📞 Support Info

If any test fails:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Check browser console: F12 > Console tab
3. Run: `php artisan tinker` for debugging
4. Verify all files exist:
   - `app/Http/Controllers/AdminController.php`
   - `resources/views/admin/kategori/index.blade.php`
   - `resources/views/admin/kategori/create.blade.php`
   - `resources/views/admin/kategori/edit.blade.php`

---

## 🎉 Success!

If all tests pass, kategori management system is fully functional and ready for production use! ✨
