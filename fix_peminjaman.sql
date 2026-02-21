-- Fix peminjaman table
-- Check if tanggal_pinjam exists, if not add it

ALTER TABLE peminjaman ADD COLUMN IF NOT EXISTS tanggal_pinjam TIMESTAMP NULL AFTER buku_id;

-- Also update the table to have proper structure for future
ALTER TABLE peminjaman MODIFY tanggal_pinjam TIMESTAMP NULL;
ALTER TABLE peminjaman ADD COLUMN IF NOT EXISTS tanggal_kembali_direncanakan DATE NULL;
ALTER TABLE peminjaman ADD COLUMN IF NOT EXISTS tanggal_kembali_aktual DATE NULL;
ALTER TABLE peminjaman ADD COLUMN IF NOT EXISTS catatan_admin LONGTEXT NULL;

-- Show the result
DESCRIBE peminjaman;
