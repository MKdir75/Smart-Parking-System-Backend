# Smart Parking System Backend

This is the backend API for the **Smart Parking System**, built with Laravel.  
It provides authentication, role-based access, parking slot management, booking, and payment features.

---

## 🚀 Features
- **Authentication**: JWT-based login/register/logout
- **Role-based Access**:
  - Admin → Manage slots, view dashboard
  - User → Create and view bookings
  - Accountant → Manage payments
- **Parking Slots**: Create and list slots
- **Bookings**: Book slots with start/end time
- **Payments**: Record payments for bookings

---

## 📂 Project Setup

### 1. Clone the repository
```bash
git clone https://github.com/MKdir75/Smart-Parking-System-Backend.git
cd Smart-Parking-System-Backend

2. Install dependencies
composer install
npm install

3. Environment setup
APP_NAME=SmartParkingSystem
APP_ENV=local
APP_KEY=base64:GENERATED_KEY
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smart_parking_system
DB_USERNAME=root
DB_PASSWORD=

4. Run migrations
php artisan migrate

5. Start server
php artisan serve

🔑 API Routes
Authentication
POST /api/auth/register

POST /api/auth/login

GET /api/auth/me (JWT required)

POST /api/auth/logout (JWT required)

Slots (Admin only)
GET /api/slots

POST /api/slots

Bookings (User only)
GET /api/bookings

POST /api/bookings

Payments (Accountant only)
GET /api/payments

POST /api/payments

Admin Dashboard
GET /api/admin/dashboard

🛡️ Roles
Admin → Manage slots, dashboard

User → Book slots

Accountant → Manage payments

🤝 Frontend Integration
Frontend: React + TailwindCSS

API Base URL: http://127.0.0.1:8000/api

JWT token stored in localStorage and sent via Authorization: Bearer <token>
