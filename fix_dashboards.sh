#!/bin/bash
# Quick fix script - Run this to fix all dashboard issues
# Usage: bash fix_dashboards.sh (atau php fix_dashboards.php di Windows)

echo "═══════════════════════════════════════════════════════════════════"
echo "🔧 FIXING DASHBOARDS - Clearing Cache"
echo "═══════════════════════════════════════════════════════════════════"
echo ""

cd "$(dirname "$0")"

echo "Step 1/4: Clearing application cache..."
php artisan cache:clear
echo "✅ Done"
echo ""

echo "Step 2/4: Clearing config cache..."
php artisan config:clear
echo "✅ Done"
echo ""

echo "Step 3/4: Clearing route cache..."
php artisan route:clear
echo "✅ Done"
echo ""

echo "Step 4/4: Clearing view cache..."
php artisan view:clear
echo "✅ Done"
echo ""

echo "═══════════════════════════════════════════════════════════════════"
echo "✨ ALL CACHES CLEARED"
echo "═══════════════════════════════════════════════════════════════════"
echo ""
echo "Next steps:"
echo "1. Clear your browser cache (Ctrl+Shift+Delete)"
echo "2. Reload the page (Ctrl+F5)"
echo "3. Test the login again"
echo ""
echo "Dashboard URLs:"
echo "  • User Dashboard: http://localhost/aplikasi-digital/public/index"
echo "  • Admin Dashboard: http://localhost/aplikasi-digital/public/admin"
echo "  • Petugas Dashboard: http://localhost/aplikasi-digital/public/petugas"
