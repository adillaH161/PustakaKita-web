# Admin Panel Testing Guide

## Login Credentials
- **Email:** admin@pustakakita.com
- **Password:** password123
- **URL:** http://localhost:8000/admin-login

## Available Admin Pages

### 1. Dashboard
- **URL:** http://localhost:8000/admin
- **Features:** Statistics overview, recent borrowing activities

### 2. Kelola User
- **URL:** http://localhost:8000/admin/users
- **Features:** 
  - View all registered users
  - Add new user
  - Edit user
  - Delete user
  - Search/filter users
  - Auto-populated from user registrations

### 3. Kelola Buku
- **URL:** http://localhost:8000/admin/buku
- **Features:**
  - View all books
  - Stock status (Good/Low/Out of Stock)
  - Add, edit, delete books
  - Search books

### 4. Kelola Petugas (Staff)
- **URL:** http://localhost:8000/admin/petugas
- **Features:**
  - Manage library staff
  - Add, edit, delete staff
  - View staff status

### 5. Approval Peminjaman
- **URL:** http://localhost:8000/admin/peminjaman
- **Features:**
  - View pending borrowing requests
  - Approve/Reject requests
  - Status tracking
  - Integrated with Peminjaman model

### 6. Pengembalian Buku
- **URL:** http://localhost:8000/admin/pengembalian
- **Features:**
  - Track book returns
  - Calculate late fees
  - Approve returns
  - Integrated with Peminjaman model

### 7. Kelola Ulasan (Reviews)
- **URL:** http://localhost:8000/admin/ulasan
- **Features:**
  - View all book reviews
  - Star ratings display
  - Delete inappropriate reviews
  - Integrated with Ulasan model

### 8. Laporan & Statistik
- **URL:** http://localhost:8000/admin/laporan
- **Features:**
  - Total statistics (Users, Books, Borrowings, Returns)
  - Recent activity table
  - Print & Export buttons (in development)

## Sidebar Navigation
All pages are accessible via the fixed left sidebar with:
- Dashboard
- Kelola User
- Kelola Buku
- Kelola Petugas
- Approval Peminjaman
- Pengembalian Buku
- Kelola Ulasan
- Laporan & Statistik
- Logout button

## Data Integration
✓ All pages pull real data from MySQL database
✓ User registrations auto-appear in "Kelola User"
✓ Book data synced with database
✓ Borrowing/Return data integrated
✓ Reviews/Ulasan from database

## Features Included
- Professional sidebar navigation
- Responsive design (mobile/tablet/desktop)
- Data tables with search/filter
- Action buttons (Edit/Delete/Approve/Reject)
- Status badges with color coding
- Modal forms for CRUD operations
- CSRF protection on all forms
- Empty state handling
- Smooth animations

## Notes
- All tables handle empty data gracefully
- Null values display as "-"
- Date formatting: DD MMM YYYY
- Currency formatting: Rupiah (Rp)
- Font Awesome 6.5.0 icons throughout
- Color scheme: Forest Green (#1a3a3a), Gold (#d4af37), Light Teal (#a8d5ba)
