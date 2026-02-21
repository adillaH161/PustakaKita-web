🔍 DETAILED FORM DEBUGGING GUIDE

═══════════════════════════════════════════
STEP BY STEP INSTRUCTION
═══════════════════════════════════════════

PERSIAPAN:
──────────

1. Buka http://localhost/aplikasi-digital (atau URL app Anda)
2. Login sebagai Admin (admin@pustaka.com)
3. Buka Admin Panel → Kelola Buku

LANGKAH TEST:
──────────

1️⃣ BUKA DEVTOOLS
   Press: F12
   Lihat: Console tab (third tab)
   Pastikan: Console tab terbuka saat test

2️⃣ CLEAR BROWSER CACHE
   Di DevTools Console, paste:
   ────────────────────────────
   sessionStorage.clear();
   localStorage.clear();
   ────────────────────────────
   Tekan: Enter

3️⃣ HARD REFRESH PAGE
   Shortcut: Ctrl + Shift + R (Windows)
   Atau: Cmd + Shift + R (Mac)
   Tunggu: Page fully load

4️⃣ KLIK "TAMBAH BUKU BARU" BUTTON
   Tunggu: Modal muncul
   Check: Modal berisi form dengan input fields

5️⃣ ISI FORM DENGAN DATA:
   ─────────────────────
   Judul: "Test Upload - Tanggal Hari Ini"
   Pengarang: "Tester Aplikasi"
   Penerbit: "Aplikasi Pustaka"
   Kategori: (Pilih dropdown)
   Stok: 5

6️⃣ PERHATIKAN CONSOLE
   Saat Anda isi field, console akan show:
   "Field judul: "value" (valid: true)"
   "Field pengarang: "value" (valid: true)"
   dsb...

7️⃣ KLIK "TAMBAH BUKU" BUTTON
   Perhatikan Console akan menampilkan:

   ┌────────────────────────────────────┐
   │ Field judul: "Test Upload..." ✓    │
   │ Field pengarang: "Tester..." ✓     │
   │ Field penerbit: "Aplikasi..." ✓    │
   │ Field kategori_id: "1" ✓           │
   │ Field stok: "5" ✓                  │
   │                                    │
   │ 📤 FormData being sent:            │
   │   judul: Test Upload - ...         │
   │   pengarang: Tester Aplikasi       │
   │   penerbit: Aplikasi Pustaka       │
   │   kategori_id: 1                   │
   │   stok: 5                          │
   │   _token: eyJ0eXAi... [long]       │
   │ Total entries: 6                   │
   │                                    │
   │ 📨 Sending POST to: localhost/.../│
   │ ...                                │
   └────────────────────────────────────┘

8️⃣ TUNGGU RESPONSE
   Console akan show:
   📥 Response status: 200
   
   ATAU error:
   📥 Response status: 422
   ❌ Validation errors: {...}

RESULT EXPECTATIONS:
──────────────────

✅ SUCCESS (status 200):
   ┌────────────────────────────────────┐
   │ ✅ Buku berhasil ditambahkan       │
   │    (dialog alert muncul)           │
   │                                    │
   │ Response data: {                   │
   │   success: true,                   │
   │   message: "Buku berhasil..."      │
   │   buku_id: 17                      │
   │ }                                  │
   │                                    │
   │ Page akan reload otomatis          │
   └────────────────────────────────────┘

❌ ERROR (status 422):
   ┌────────────────────────────────────┐
   │ Console show:                      │
   │ Response status: 422               │
   │ Response data: {                   │
   │   success: false,                  │
   │   errors: {                        │
   │     judul: ["Judul wajib diisi"]   │
   │     ...                            │
   │   }                                │
   │ }                                  │
   │                                    │
   │ Dialog alert show errors:          │
   │ "Validasi gagal:                   │
   │  judul: Judul wajib diisi"         │
   └────────────────────────────────────┘

❌ ERROR (FormData empty):
   ┌────────────────────────────────────┐
   │ Console show:                      │
   │ ❌ FormData is EMPTY!              │
   │                                    │
   │ Dialog alert:                      │
   │ "Error: FormData kosong!"          │
   │                                    │
   │ Possible causes:                   │
   │ - Form elements tidak visible      │
   │ - Input tidak ter-capture          │
   │ - Javascript error                 │
   └────────────────────────────────────┘

ADVANCED DEBUGGING:
──────────────────

Jika masih error, check Network tab:

1. Di DevTools, click: Network tab
2. Refresh page (F5)
3. Klik "Tambah Buku"
4. Isi form dan submit
5. Di Network tab, cari request POST ke /admin/buku
6. Click request tersebut
7. Tab "Request":
   ✅ CHECK Header:
      Content-Type: multipart/form-data; boundary=...
      X-CSRF-TOKEN: present dapat
   
   ✅ CHECK Payload:
      form-data: 
         judul: Test Upload ...
         pengarang: Tester ...
         penerbit: Aplikasi ...
         kategori_id: 1
         stok: 5

8. Tab "Response":
   Lihat response body JSON
   Check status dan error message

CHECK LARAVEL LOGS:
──────────────────

Command ini buka tail log:
──────────────────────────
php artisan tinker

// Dalam tinker:
Illuminate\Support\Facades\Log::setDateFormat('Y-m-d H:i:s');
tail -f storage/logs/laravel.log | grep ADD

(Atau edit file manually:
 storage/logs/laravel.log
 Cari: "ADD BUKU REQUEST RECEIVED"
)

Log entry akan menampilkan:
{
  "all_inputs": {
    "judul": "Test Upload ...",
    "pengarang": "Tester Aplikasi",
    ...
  },
  "input_keys": ["judul", "pengarang", ...],
  "has_judul": true,
  "judul_value": "Test Upload ..."
}

Kalau "all_inputs": [] → Form tidak kirim data!

COMMON ISSUES & SOLUTIONS:
──────────────────────────

❌ Issue: "FormData is EMPTY"
   Reason: Form tidak bisa detect fields
   Fix:
   1. Check modal fully visible
   2. Check input fields ada di HTML
   3. Right-click form → Inspect
   4. Verify: <input name="judul" ... > ada
   5. Refresh page coba lagi

─────────────────────────────

❌ Issue: "Field judul is empty" alert
   Reason: Value tidak diisi / input tidak ditemukan
   Fix:
   1. Pastikan input field terlihat
   2. Ketik di input field (clear jika ada text)
   3. Lihat console log baik value berubah
   4. Coba ketik di field lain
   5. Submit lagi

─────────────────────────────

❌ Issue: Response 422 - Validation error
   Reason: Data dikirim tapi tidak valid
   Fix:
   1. Check error message di alert
   2. Field mana yang error? (lihat console)
   3. Perbaiki value field tersebut:
      - kategori_id: Harus valid kategori
      - stok: Harus number >= 0
      - judul/pengarang: tidak boleh kosong
   4. Submit lagi

─────────────────────────────

❌ Issue: Response 419 - Session Expired
   Reason: CSRF token expired
   Fix:
   1. Refresh page (F5)
   2. Login ulang
   3. Buka form lagi
   4. Submit ulang
   5. Jangan terlalu lama antara buka form dan submit

─────────────────────────────

❌ Issue: Error "Cannot make function call"
   Reason: Javascript syntax error di page
   Fix:
   1. Inspect page (F12 → Element)
   2. Check ada <script> error
   3. Lihat Console → Messages merah
   4. Refresh page
   5. Clear browser cache (Ctrl+Shift+Delete)

═══════════════════════════════════════════

JIKA MASIH GAGAL:

1. Share: Console screenshot/output
2. Share: Network tab screenshot
3. Share: Laravel log entry
4. Share: Exact error message

DENGAN INFO TERSEBUT BISA DEBUG LEBIH DETAILED!

═══════════════════════════════════════════
