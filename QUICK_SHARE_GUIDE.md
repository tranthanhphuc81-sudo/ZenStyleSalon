# 📝 HƯỚNG DẪN NHANH - SHARE DỰ ÁN CHO TEAM

## 🎯 TÓM TẮT 3 CÁCH ĐÓNG GÓI

### 1️⃣ CÁCH 1: GIT (KHUYẾN NGHỊ - DỄ NHẤT)
```bash
# Bước 1: Push lên GitHub
cd D:\XAMPP\htdocs\ZenStyleSalon
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/your-username/ZenStyleSalon.git
git push -u origin main

# Bước 2: Share link
# Gửi cho team: https://github.com/your-username/ZenStyleSalon

# Bước 3: Team clone về
git clone https://github.com/your-username/ZenStyleSalon.git
cd ZenStyleSalon
composer install
cd frontend && npm install
```

---

### 2️⃣ CÁCH 2: ZIP FILE (KHÔNG CẦN GIT)

#### Windows - PowerShell:
```powershell
cd D:\XAMPP\htdocs\ZenStyleSalon

# Xóa file không cần
Remove-Item -Recurse -Force vendor, node_modules, frontend\node_modules -ErrorAction SilentlyContinue
Remove-Item .env -ErrorAction SilentlyContinue

# Quay ra ngoài và nén
cd ..
Compress-Archive -Path ZenStyleSalon -DestinationPath ZenStyleSalon_v1.0.zip
```

#### macOS/Linux:
```bash
cd /path/to/htdocs
rm -rf ZenStyleSalon/vendor ZenStyleSalon/node_modules ZenStyleSalon/frontend/node_modules
rm -f ZenStyleSalon/.env
zip -r ZenStyleSalon_v1.0.zip ZenStyleSalon
```

**Share:** Upload lên Google Drive/Dropbox/OneDrive và gửi link

---

### 3️⃣ CÁCH 3: USB (OFFLINE)
```bash
# Copy toàn bộ folder (đã xóa vendor, node_modules, .env)
# Paste vào USB
# Mang đến cho team
```

---

## ⚡ CHECKLIST NHANH

### ✅ Trước khi đóng gói:
- [ ] Test code chạy được
- [ ] Xóa `vendor/` và `node_modules/`
- [ ] Xóa file `.env` (giữ `.env.example`)
- [ ] Xóa logs: `storage/logs/*.log`
- [ ] Có file `README.md`
- [ ] Có file `INSTALLATION_GUIDE.md`

### ✅ File BẮT BUỘC phải có:
- [ ] `composer.json` & `composer.lock`
- [ ] `package.json` & `package-lock.json`
- [ ] `.env.example`
- [ ] `/app/`, `/database/`, `/routes/`, `/config/`
- [ ] `/frontend/src/`
- [ ] `artisan`

### ❌ File KHÔNG share:
- [ ] `/vendor/` (cài lại bằng `composer install`)
- [ ] `/node_modules/` (cài lại bằng `npm install`)
- [ ] `.env` (chứa password)
- [ ] `/.vscode/`, `/.idea/` (IDE settings)
- [ ] `/storage/logs/*.log`

---

## 👥 HƯỚNG DẪN CHO TEAM NHẬN DỰ ÁN

### Nếu nhận từ Git:
```bash
git clone https://github.com/your-username/ZenStyleSalon.git
cd ZenStyleSalon
composer install
cd frontend && npm install && cd ..
cp .env.example .env
php artisan key:generate
# Tạo database: zenstyle_db
php artisan migrate
php artisan storage:link
php artisan serve  # Terminal 1
# cd frontend && npm run dev  # Terminal 2
```

### Nếu nhận file ZIP:
```bash
# Giải nén vào D:\XAMPP\htdocs\
cd ZenStyleSalon
composer install
cd frontend && npm install && cd ..
copy .env.example .env  # Windows
# cp .env.example .env  # macOS/Linux
php artisan key:generate
# Tạo database: zenstyle_db
php artisan migrate
php artisan storage:link
php artisan serve  # Terminal 1
# cd frontend && npm run dev  # Terminal 2
```

---

## 🔧 CÀI ĐẶT DATABASE

```sql
-- Mở phpMyAdmin hoặc MySQL CLI
CREATE DATABASE zenstyle_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Hoặc command line:
```bash
mysql -u root -e "CREATE DATABASE zenstyle_db"
```

---

## 🚀 CHẠY DỰ ÁN

```bash
# Terminal 1: Backend
cd D:\XAMPP\htdocs\ZenStyleSalon
php artisan serve
# → http://localhost:8000

# Terminal 2: Frontend
cd D:\XAMPP\htdocs\ZenStyleSalon\frontend
npm run dev
# → http://localhost:5173
```

---

## 🐛 LỖI THƯỜNG GẶP

### 1. "Class not found"
```bash
composer dump-autoload
```

### 2. "No application encryption key"
```bash
php artisan key:generate
```

### 3. "Storage not writable"
```bash
# Windows (CMD as Admin)
icacls storage /grant Users:F /t
icacls bootstrap/cache /grant Users:F /t

# macOS/Linux
chmod -R 775 storage bootstrap/cache
```

### 4. "Database connection failed"
- Kiểm tra MySQL đã chạy chưa
- Kiểm tra `.env`: DB_DATABASE, DB_USERNAME, DB_PASSWORD
- Tạo database `zenstyle_db`

### 5. Frontend không kết nối API
Kiểm tra `frontend/src/services/api.js`:
```javascript
baseURL: 'http://127.0.0.1:8000/api'
```

---

## 📱 CONTACT HỖ TRỢ

Nếu team gặp vấn đề:
1. Đọc `INSTALLATION_GUIDE.md`
2. Đọc phần Troubleshooting
3. Liên hệ project lead
4. Tạo issue trên GitHub

---

## 📄 TÀI LIỆU CHI TIẾT

- [**INSTALLATION_GUIDE.md**](INSTALLATION_GUIDE.md) - Cài đặt từng bước chi tiết
- [**DEPLOYMENT_GUIDE.md**](DEPLOYMENT_GUIDE.md) - Đóng gói và deployment đầy đủ
- [**README_PROJECT.md**](README_PROJECT.md) - Tổng quan dự án

---

**Chúc team cài đặt thành công! 🎉**
