# Admin Access Credentials

## Login Credentials
- **Email**: `admin@pustaka.com`
- **Password**: `admin123`

## Admin Login URL
- **Page**: http://localhost:8000/admin-login

## Admin Dashboard
- **URL**: http://localhost:8000/admin

## Admin Features Available
1. **User Management** - Manage regular users
   - View all users
   - Add new user
   - Edit user information and role
   - Delete users

2. **Books Management** - Manage library books
   - View all books
   - Add new book
   - Update book information
   - Delete books

3. **Staff Management** - Manage staff/petugas
   - View all staff members
   - Add new staff
   - Update staff information
   - Delete staff

4. **Borrowings Management** - Manage book borrowings
   - View pending borrowing requests
   - Approve or reject borrowing requests
   - View all borrowing history

5. **Returns Management** - Manage book returns
   - View return requests
   - Approve returns
   - Track returned books

6. **Reviews Management** - Manage book reviews
   - View all reviews
   - Delete inappropriate reviews

7. **Reports & Statistics** - View library statistics
   - Total users count
   - Total books count
   - Borrowing statistics
   - Review statistics

## Access Control
- Admin panel is protected by middleware `IsAdmin` which checks:
  - User must be authenticated
  - User must have role = 'admin'
  - Non-admin users will be redirected to dashboard with error message

## Routes
- Admin login: `GET /admin-login`
- Admin dashboard: `GET /admin` (requires admin authentication)
- All admin routes are prefixed with `/admin` and protected by `auth` and `admin` middleware

