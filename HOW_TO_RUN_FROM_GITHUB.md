# 🚀 HƯỚNG DẪN CHẠY DỰ ÁN TỪ GITHUB

## 📌 Repository URL
```
https://github.com/tranthanhphuc81-sudo/ZenStyleSalon.git
```

---

## 🎯 HƯỚNG DẪN CHO NGƯỜI MỚI CLONE DỰ ÁN

### **Yêu cầu hệ thống:**
- ✅ PHP >= 8.2
- ✅ MySQL >= 8.0
- ✅ Composer
- ✅ Node.js >= 18.x
- ✅ XAMPP/WAMP hoặc tương đương
- ✅ Git

---

## 📥 BƯỚC 1: CLONE REPOSITORY

### **Cách 1: Clone qua HTTPS**
```powershell
# Mở PowerShell hoặc CMD
cd D:\XAMPP\htdocs

# Clone repository
git clone https://github.com/tranthanhphuc81-sudo/ZenStyleSalon.git

# Di chuyển vào thư mục dự án
cd ZenStyleSalon
```

### **Cách 2: Clone qua GitHub Desktop**
1. Mở GitHub Desktop
2. File → Clone Repository
3. Chọn tab "URL"
4. Nhập: `https://github.com/tranthanhphuc81-sudo/ZenStyleSalon.git`
5. Chọn đường dẫn: `D:\XAMPP\htdocs\ZenStyleSalon`
6. Click "Clone"

---

## ⚙️ BƯỚC 2: CÀI ĐẶT BACKEND (LARAVEL)

### **2.1. Cài đặt PHP Dependencies**
```powershell
cd D:\XAMPP\htdocs\ZenStyleSalon

# Cài đặt Composer dependencies
composer install
```

### **2.2. Cấu hình Environment**
```powershell
# Copy file .env.example thành .env
copy .env.example .env

# Generate application key
php artisan key:generate
```

### **2.3. Cấu hình Database**
Mở file `.env` và chỉnh sửa các dòng sau:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zenstyle_db
DB_USERNAME=root
DB_PASSWORD=
```

### **2.4. Tạo Database**
**Cách 1: Qua phpMyAdmin**
1. Mở trình duyệt: `http://localhost/phpmyadmin`
2. Click tab "Databases"
3. Tạo database mới tên: `zenstyle_db`
4. Charset: `utf8mb4_unicode_ci`

**Cách 2: Qua Command Line**
```powershell
# Tạo database bằng MySQL CLI
mysql -u root -e "CREATE DATABASE zenstyle_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### **2.5. Chạy Migrations**
```powershell
# Tạo bảng trong database
php artisan migrate

# Nếu muốn reset và migrate lại
php artisan migrate:fresh
```

### **2.6. Seed Data (Optional)**
```powershell
# Import dữ liệu mẫu
php artisan db:seed

# Hoặc chạy từng seeder cụ thể
php artisan db:seed --class=DatabaseSeeder
```

### **2.7. Tạo Storage Link**
```powershell
# Tạo symbolic link cho storage
php artisan storage:link
```

---

## 🎨 BƯỚC 3: CÀI ĐẶT FRONTEND (REACT)

### **3.1. Cài đặt Node.js Dependencies (Root Level)**
```powershell
# Tại thư mục gốc dự án
npm install
```

### **3.2. Cài đặt Frontend Dependencies**
```powershell
# Di chuyển vào thư mục frontend
cd frontend

# Cài đặt dependencies
npm install

# Quay lại thư mục gốc
cd ..
```

---

## 🏃 BƯỚC 4: CHẠY DỰ ÁN

### **4.1. Khởi động Backend (Laravel API)**
Mở **Terminal 1** (PowerShell hoặc CMD):
```powershell
cd D:\XAMPP\htdocs\ZenStyleSalon

# Chạy Laravel development server
php artisan serve
```
✅ Backend chạy tại: **http://localhost:8000**

### **4.2. Khởi động Frontend (React + Vite)**
Mở **Terminal 2** (PowerShell hoặc CMD mới):
```powershell
cd D:\XAMPP\htdocs\ZenStyleSalon\frontend

# Chạy React development server
npm run dev
```
✅ Frontend chạy tại: **http://localhost:3000**

---

## 🌐 TRUY CẬP ỨNG DỤNG

### **Frontend (Giao diện người dùng)**
```
http://localhost:3000
```

### **Backend API**
```
http://localhost:8000/api
```

### **API Documentation**
- Xem file: `POSTMAN_API_TESTS.md`
- Import collection: `ZenStyle_Salon_RolesBased.postman_collection.json`

---

## 👥 TÀI KHOẢN MẪU

Sau khi seed database, bạn có thể đăng nhập với các tài khoản sau:

### **Admin**
```
Email: admin@zenstyle.com
Password: password
```

### **Staff**
```
Email: staff@zenstyle.com
Password: password
```

### **Client**
```
Email: client@zenstyle.com
Password: password
```

---

## 🛠️ CÁC LỆNH HỮU ÍCH

### **Laravel Commands**
```powershell
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Kiểm tra routes
php artisan route:list

# Chạy migrations
php artisan migrate

# Reset database và seed lại
php artisan migrate:fresh --seed

# Tạo storage link
php artisan storage:link

# Kiểm tra cấu hình
php artisan config:show

# Debug database connection
php artisan tinker
>>> DB::connection()->getPdo();
```

### **NPM Commands**
```powershell
# Cài đặt dependencies
npm install

# Chạy development server
npm run dev

# Build production
npm run build

# Preview production build
npm run preview
```

---

## 🐛 TROUBLESHOOTING

### **1. Lỗi: "composer: command not found"**
**Giải pháp:**
- Tải Composer: https://getcomposer.org/download/
- Cài đặt và thêm vào PATH

### **2. Lỗi: "SQLSTATE[HY000] [1045] Access denied"**
**Giải pháp:**
- Kiểm tra lại thông tin database trong `.env`
- Đảm bảo MySQL đang chạy
- Kiểm tra username/password đúng

### **3. Lỗi: "npm: command not found"**
**Giải pháp:**
- Tải Node.js: https://nodejs.org/
- Cài đặt phiên bản LTS (Long Term Support)

### **4. Lỗi: "php artisan serve" không chạy**
**Giải pháp:**
```powershell
# Kiểm tra PHP version
php -v

# Kiểm tra port 8000 có bị chiếm không
netstat -ano | findstr :8000

# Chạy trên port khác
php artisan serve --port=8080
```

### **5. Lỗi: Frontend không kết nối được Backend**
**Giải pháp:**
- Kiểm tra file `frontend/vite.config.js`:
```javascript
server: {
  port: 3000,
  proxy: {
    '/api': {
      target: 'http://localhost:8000',
      changeOrigin: true,
    }
  }
}
```
- Đảm bảo backend đang chạy ở port 8000

### **6. Lỗi: "CORS policy" khi gọi API**
**Giải pháp:**
- Kiểm tra file `config/cors.php`
- Đảm bảo `FRONTEND_URL` trong `.env`:
```env
FRONTEND_URL=http://localhost:3000
```

### **7. Lỗi: "Class 'X' not found"**
**Giải pháp:**
```powershell
# Rebuild autoload files
composer dump-autoload
```

### **8. Lỗi: Permission denied (Linux/Mac)**
**Giải pháp:**
```bash
# Cấp quyền cho storage và cache
chmod -R 775 storage bootstrap/cache
```

---

## 📂 CẤU TRÚC DỰ ÁN

```
ZenStyleSalon/
├── app/                    # Laravel application code
│   ├── Http/
│   │   ├── Controllers/   # API Controllers
│   │   └── Middleware/    # Middleware
│   ├── Models/            # Eloquent Models
│   └── Services/          # Business Logic
├── config/                # Laravel config files
├── database/
│   ├── migrations/        # Database migrations
│   └── seeders/          # Database seeders
├── frontend/              # React Frontend
│   ├── src/
│   │   ├── components/   # React Components
│   │   ├── pages/        # Page Components
│   │   ├── services/     # API Services
│   │   └── contexts/     # React Contexts
│   └── vite.config.js    # Vite configuration
├── public/               # Public assets
├── routes/
│   └── api.php          # API routes
├── storage/             # File storage
├── .env                 # Environment config
└── composer.json        # PHP dependencies
```

---

## 🔄 CẬP NHẬT CODE MỚI NHẤT

Khi có cập nhật mới từ GitHub:

```powershell
# Pull code mới nhất
git pull origin main

# Cài đặt dependencies mới (nếu có)
composer install
cd frontend
npm install
cd ..

# Chạy migrations mới (nếu có)
php artisan migrate

# Clear cache
php artisan cache:clear
php artisan config:clear
```

---

## 📚 TÀI LIỆU THAM KHẢO

- [INSTALLATION_GUIDE.md](INSTALLATION_GUIDE.md) - Hướng dẫn cài đặt chi tiết
- [QUICK_START.md](QUICK_START.md) - Bắt đầu nhanh
- [POSTMAN_API_TESTS.md](POSTMAN_API_TESTS.md) - Test API
- [PHAN_QUYEN_HE_THONG.md](PHAN_QUYEN_HE_THONG.md) - Hệ thống phân quyền
- [DATABASE_SCHEMA_ERD.md](DATABASE_SCHEMA_ERD.md) - Database schema

---

## 🆘 HỖ TRỢ

Nếu gặp vấn đề:
1. Kiểm tra phần Troubleshooting ở trên
2. Xem các file documentation trong dự án
3. Kiểm tra logs:
   - Laravel: `storage/logs/laravel.log`
   - Browser Console: F12 → Console tab

---

## 📝 GHI CHÚ

- ⚠️ **KHÔNG** commit file `.env` (chứa thông tin nhạy cảm)
- ⚠️ Thư mục `vendor/` và `node_modules/` sẽ tự động tạo khi chạy install
- ✅ Luôn chạy `composer install` và `npm install` sau khi clone
- ✅ Đảm bảo XAMPP/MySQL đang chạy trước khi start backend

---

**Chúc bạn phát triển thành công! 🎉**

---

## 🔗 LINKS HỮU ÍCH

- **GitHub Repository**: https://github.com/tranthanhphuc81-sudo/ZenStyleSalon
- **Laravel Docs**: https://laravel.com/docs
- **React Docs**: https://react.dev
- **Vite Docs**: https://vitejs.dev
