# 🚀 QUICK START GUIDE

## ✅ Dự án đang chạy!

### 🔧 Backend (Laravel)
- **URL:** http://127.0.0.1:8000
- **API Base:** http://127.0.0.1:8000/api
- **Status:** ✅ Running

### 🎨 Frontend (React)
- **URL:** http://localhost:3000
- **Status:** ⏳ Đang cài đặt dependencies...

---

## 📝 Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@zenstyle.com | admin123 |
| **Staff** | minh@zenstyle.com | 123456 |
| **Client** | client@example.com | 123456 |

---

## 🎯 Test ngay

### 1. Mở trình duyệt
Truy cập: **http://localhost:3000**

### 2. Xem trang chủ
- Hero section với Zen design
- Feature cards
- Service preview

### 3. Test Login
1. Click **"Đăng nhập"**
2. Nhập email: `admin@zenstyle.com`
3. Nhập password: `admin123`
4. Click **"Đăng nhập"**
5. → Redirect to Admin Dashboard

### 4. Test Booking
1. Login với Client account
2. Click **"Đặt lịch"**
3. Chọn dịch vụ
4. Chọn ngày giờ
5. Click **"Xác nhận đặt lịch"**

---

## 📊 Các trang có sẵn

### Public Pages:
- `/` - Trang chủ
- `/services` - Danh sách dịch vụ
- `/products` - Sản phẩm
- `/booking` - Đặt lịch hẹn
- `/blog` - Tin tức
- `/about` - Về chúng tôi
- `/contact` - Liên hệ

### Auth:
- `/login` - Đăng nhập
- `/register` - Đăng ký

### Dashboards (Protected):
- `/dashboard/admin` - Admin Dashboard
- `/dashboard/client` - Client Dashboard
- `/dashboard/staff` - Staff Dashboard

---

## 🛑 Dừng servers

### Dừng Backend:
```bash
# Nhấn Ctrl+C trong terminal đang chạy Laravel
```

### Dừng Frontend:
```bash
# Nhấn Ctrl+C trong terminal đang chạy React
```

---

## 🔄 Khởi động lại

### Backend:
```bash
cd D:\XAMPP\htdocs\ZenStyleSalon
php artisan serve --host=127.0.0.1 --port=8000
```

### Frontend:
```bash
cd D:\XAMPP\htdocs\ZenStyleSalon\frontend
npm run dev
```

---

## 🐛 Nếu gặp lỗi

### Backend không chạy:
```bash
# Clear cache
php artisan config:clear
php artisan route:clear

# Chạy lại
php artisan serve
```

### Frontend lỗi:
```bash
# Xóa node_modules và cài lại
cd frontend
rm -rf node_modules
npm install
npm run dev
```

### Port đã được sử dụng:
```bash
# Backend - dùng port khác
php artisan serve --port=8001

# Frontend - dùng port khác
npm run dev -- --port=3001
```

---

## ✨ Chúc bạn test vui vẻ!

**Tài liệu đầy đủ:**
- `README_ZENSTYLE.md` - Tổng quan dự án
- `INSTALLATION_GUIDE.md` - Hướng dẫn cài đặt đầy đủ
- `FRONTEND_SETUP.md` - Hướng dẫn frontend chi tiết
- `PHAN_QUYEN_HE_THONG.md` - Phân quyền hệ thống
