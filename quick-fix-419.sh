#!/bin/bash
# Quick Fix Script untuk Error 419 Page Expired

echo ""
echo "╔═══════════════════════════════════════════════════════════════╗"
echo "║         🔧 QUICK FIX: 419 Page Expired Error                 ║"
echo "╚═══════════════════════════════════════════════════════════════╝"
echo ""

cd c:/xampp/htdocs/aplikasi-digital

echo "Step 1: Clear Application Cache..."
php artisan cache:clear

echo ""
echo "Step 2: Clear Configuration Cache..."
php artisan config:clear

echo ""
echo "Step 3: Clear Route Cache..."
php artisan route:clear

echo ""
echo "Step 4: Clear View Cache..."
php artisan view:clear

echo ""
echo "╔═══════════════════════════════════════════════════════════════╗"
echo "║  ✅ CACHE CLEARED SUCCESSFULLY!                              ║"
echo "║                                                               ║"
echo "║  Next Steps:                                                 ║"
echo "║  1. Logout dari admin                                        ║"
echo "║  2. Login kembali                                            ║"
echo "║  3. Akses /admin                                             ║"
echo "║                                                               ║"
echo "║  Error 419 should be GONE! ✅                                ║"
echo "╚═══════════════════════════════════════════════════════════════╝"
echo ""
