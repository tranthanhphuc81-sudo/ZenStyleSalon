# 📦 HƯỚNG DẪN ĐÓNG GÓI VÀ SHARE DỰ ÁN ZENSTYLE SALON

## 🎯 Mục đích
Hướng dẫn này giúp bạn đóng gói dự án ZenStyleSalon để share cho team members, đảm bảo họ có thể cài đặt và chạy dự án một cách dễ dàng.

---

## 📋 CHECKLIST TRƯỚC KHI ĐÓNG GÓI

### ✅ 1. Kiểm tra code hoạt động
```bash
# Chạy Laravel backend
php artisan serve

# Chạy React frontend (terminal khác)
cd frontend
npm run dev
```

### ✅ 2. Kiểm tra database
- Database schema đã đầy đủ (migrations)
- Có data mẫu (seeders) nếu cần
- Export database structure (optional)

### ✅ 3. Clean up không cần thiết
```bash
# Xóa cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Xóa logs cũ (optional)
rm storage/logs/*.log
```

---

## 🗂️ CÁC FILE KHÔNG NÊN SHARE

Những file này sẽ tự động bị loại trừ nếu dùng Git (theo `.gitignore`):

### ❌ KHÔNG share:
- `/vendor/` - Dependencies PHP (cài lại bằng `composer install`)
- `/node_modules/` - Dependencies JavaScript (cài lại bằng `npm install`)
- `.env` - File cấu hình cá nhân (chứa password, API keys)
- `/storage/logs/*.log` - Log files
- `/public/storage` - Symlink
- `/.vscode/`, `/.idea/` - IDE settings
- `/auth.json` - Composer credentials

### ✅ BẮT BUỘC share:
- `/app/` - Source code chính
- `/database/` - Migrations, seeders, factories
- `/routes/` - API routes
- `/config/` - Configuration files
- `/frontend/` - React frontend code
- `/public/` - Public assets (images, CSS, JS compiled)
- `composer.json` & `composer.lock` - PHP dependencies list
- `package.json` & `package-lock.json` - JavaScript dependencies list
- `.env.example` - Template cho file .env
- `artisan` - Laravel CLI tool
- `README.md` - Tài liệu dự án
- `INSTALLATION_GUIDE.md` - Hướng dẫn cài đặt

---

## 🚀 PHƯƠNG PHÁP 1: SỬ DỤNG GIT (KHUYẾN NGHỊ)

### Bước 1: Tạo Git repository
```bash
# Di chuyển vào thư mục dự án
cd D:\XAMPP\htdocs\ZenStyleSalon

# Khởi tạo Git (nếu chưa có)
git init

# Thêm tất cả file (theo .gitignore)
git add .

# Commit
git commit -m "Initial commit - ZenStyle Salon project"
```

### Bước 2: Push lên GitHub/GitLab

#### Option A: GitHub
```bash
# Tạo repository mới trên GitHub: https://github.com/new
# Sau đó:
git remote add origin https://github.com/your-username/ZenStyleSalon.git
git branch -M main
git push -u origin main
```

#### Option B: GitLab
```bash
git remote add origin https://gitlab.com/your-username/ZenStyleSalon.git
git push -u origin main
```

### Bước 3: Share link cho team
Share URL repository cho team members:
```
https://github.com/your-username/ZenStyleSalon
```

Team members clone về:
```bash
git clone https://github.com/your-username/ZenStyleSalon.git
cd ZenStyleSalon
```

---

## 📁 PHƯƠNG PHÁP 2: ĐÓN GÓI FILE ZIP (KHÔNG DÙNG GIT)

### Bước 1: Xóa các thư mục không cần thiết

**CÁCH 1: Thủ công**
1. Mở thư mục `D:\XAMPP\htdocs\ZenStyleSalon`
2. **XÓA** các thư mục sau (nếu có):
   - `vendor/`
   - `node_modules/`
   - `frontend/node_modules/`
   - `.env` (file, không phải .env.example)
   - `storage/logs/*.log`

**CÁCH 2: Script PowerShell** (Windows)
```powershell
# Chạy trong PowerShell tại thư mục dự án
Remove-Item -Recurse -Force vendor -ErrorAction SilentlyContinue
Remove-Item -Recurse -Force node_modules -ErrorAction SilentlyContinue
Remove-Item -Recurse -Force frontend\node_modules -ErrorAction SilentlyContinue
Remove-Item .env -ErrorAction SilentlyContinue
Remove-Item storage\logs\*.log -ErrorAction SilentlyContinue
```

**CÁCH 3: Script Bash** (macOS/Linux)
```bash
rm -rf vendor/
rm -rf node_modules/
rm -rf frontend/node_modules/
rm -f .env
rm -f storage/logs/*.log
```

### Bước 2: Nén dự án

#### Windows:
1. Click phải vào thư mục `ZenStyleSalon`
2. Chọn **Send to → Compressed (zipped) folder**
3. Đặt tên: `ZenStyleSalon_v1.0.zip`

Hoặc dùng **7-Zip**:
```bash
# Cài 7-Zip trước: https://www.7-zip.org/
cd D:\XAMPP\htdocs
7z a -tzip ZenStyleSalon_v1.0.zip ZenStyleSalon -xr!vendor -xr!node_modules -x!.env
```

#### macOS/Linux:
```bash
cd /Applications/XAMPP/htdocs
zip -r ZenStyleSalon_v1.0.zip ZenStyleSalon \
  -x "*/vendor/*" \
  -x "*/node_modules/*" \
  -x "*/.env" \
  -x "*/storage/logs/*"
```

### Bước 3: Upload và share

**Option A: Google Drive**
1. Upload file ZIP lên Google Drive
2. Click phải → **Share**
3. Chọn **Anyone with the link can view**
4. Copy link và gửi cho team

**Option B: Dropbox/OneDrive**
- Upload file ZIP
- Tạo share link
- Gửi cho team

**Option C: USB/Network Share**
- Copy file ZIP vào USB
- Hoặc share qua mạng nội bộ

---

## 📄 EXPORT DATABASE (OPTIONAL)

Nếu muốn share cả database có sẵn data:

### Cách 1: Export bằng phpMyAdmin
1. Mở `http://localhost/phpmyadmin`
2. Chọn database `zenstyle_db`
3. Tab **Export**
4. Chọn **Custom** method
5. Check **Add DROP TABLE** và **Add CREATE TABLE**
6. Format: **SQL**
7. Click **Export** → lưu file `zenstyle_db.sql`
8. Copy file này vào thư mục `database/backups/`

### Cách 2: Export bằng command line
```bash
# Windows (XAMPP)
cd C:\xampp\mysql\bin
mysqldump -u root zenstyle_db > D:\XAMPP\htdocs\ZenStyleSalon\database\backups\zenstyle_db.sql

# macOS/Linux
mysqldump -u root -p zenstyle_db > /path/to/ZenStyleSalon/database/backups/zenstyle_db.sql
```

Sau đó include file SQL trong package.

---

## 📝 TẠO TÀI LIỆU CHO TEAM

### File bắt buộc phải có:

#### 1. README.md (Tổng quan dự án)
Đã có sẵn - cập nhật nếu cần

#### 2. INSTALLATION_GUIDE.md (Hướng dẫn cài đặt)
Đã có sẵn - chi tiết các bước cài đặt

#### 3. .env.example (Template cấu hình)
Đã có sẵn - team copy thành `.env`

#### 4. DEPLOYMENT_GUIDE.md (File này)
Hướng dẫn đóng gói và deployment

---

## 👥 HƯỚNG DẪN CHO TEAM MEMBERS

Sau khi nhận được dự án, team members làm theo:

### 1. Giải nén (nếu nhận file ZIP)
```bash
# Windows
Unzip vào D:\XAMPP\htdocs\

# macOS/Linux
unzip ZenStyleSalon_v1.0.zip -d /Applications/XAMPP/htdocs/
```

### 2. Cài đặt Dependencies
```bash
cd ZenStyleSalon

# Backend dependencies
composer install

# Frontend dependencies
cd frontend
npm install
```

### 3. Cấu hình môi trường
```bash
# Copy .env.example thành .env
copy .env.example .env   # Windows
cp .env.example .env     # macOS/Linux

# Generate app key
php artisan key:generate
```

### 4. Tạo database
```sql
-- Mở phpMyAdmin hoặc MySQL CLI
CREATE DATABASE zenstyle_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Chạy migrations
```bash
# Tạo bảng
php artisan migrate

# Seed data mẫu (nếu có)
php artisan db:seed
```

### 6. Tạo storage link
```bash
php artisan storage:link
```

### 7. Chạy dự án
```bash
# Terminal 1: Backend
php artisan serve

# Terminal 2: Frontend
cd frontend
npm run dev
```

### 8. Truy cập ứng dụng
- Frontend: http://localhost:5173
- Backend API: http://localhost:8000/api
- Admin Dashboard: http://localhost:5173/admin

---

## 🔐 BẢO MẬT

### ⚠️ CẢNH BÁO:
- **KHÔNG BAO GIỜ** commit file `.env` lên Git
- **KHÔNG BAO GIỜ** share password database qua email/chat
- **KHÔNG BAO GIỜ** share API keys công khai

### ✅ Thực hành tốt:
- Chỉ share `.env.example` (không có thông tin nhạy cảm)
- Sử dụng Git private repository
- Hướng dẫn team tự tạo `.env` từ template
- Sử dụng `.gitignore` để loại trừ file nhạy cảm

---

## 📊 CHECKLIST HOÀN CHỈNH

Trước khi gửi cho team, đảm bảo:

- [ ] Code đã test và chạy được
- [ ] Đã xóa `vendor/` và `node_modules/`
- [ ] Đã xóa file `.env` (chỉ giữ `.env.example`)
- [ ] Đã xóa logs cũ
- [ ] Có file `README.md` rõ ràng
- [ ] Có file `INSTALLATION_GUIDE.md` chi tiết
- [ ] File `composer.json` và `package.json` đầy đủ
- [ ] Migrations đầy đủ trong `database/migrations/`
- [ ] Có seeders (nếu cần data mẫu)
- [ ] `.gitignore` đúng chuẩn
- [ ] Có file database backup (nếu cần)
- [ ] Đã test install lại trên máy sạch

---

## 🆘 TROUBLESHOOTING

### Vấn đề thường gặp khi team cài đặt:

#### 1. Lỗi "Class not found"
```bash
composer dump-autoload
```

#### 2. Lỗi "No application encryption key"
```bash
php artisan key:generate
```

#### 3. Lỗi "Storage not writable"
```bash
# Windows (chạy CMD as Administrator)
icacls storage /grant Users:F /t
icacls bootstrap/cache /grant Users:F /t

# macOS/Linux
chmod -R 775 storage bootstrap/cache
```

#### 4. Lỗi database connection
- Kiểm tra MySQL đã chạy chưa
- Kiểm tra thông tin trong `.env`
- Tạo database nếu chưa có

#### 5. Lỗi "npm install" thất bại
```bash
# Xóa cache và cài lại
rm -rf node_modules package-lock.json
npm cache clean --force
npm install
```

---

## 📞 HỖ TRỢ

Nếu team members gặp vấn đề:
1. Đọc `INSTALLATION_GUIDE.md`
2. Check `TROUBLESHOOTING` section
3. Liên hệ project lead
4. Tạo issue trên GitHub/GitLab

---

## 📌 LƯU Ý QUAN TRỌNG

1. **Luôn sử dụng Git** nếu có thể - dễ quản lý version và collaboration
2. **Compress tốt** - loại trừ vendor và node_modules để giảm dung lượng
3. **Document đầy đủ** - team sẽ cảm ơn bạn
4. **Test trước khi share** - cài lại trên máy sạch để chắc chắn
5. **Version control** - đánh số version rõ ràng (v1.0, v1.1, etc.)

---

**Chúc team cài đặt thành công! 🎉**
