# 🚀 HƯỚNG DẪN ĐÓNG GÓI & SHARE DỰ ÁN CHO TEAM

> **Dành cho:** Team Lead muốn chia sẻ dự án ZenStyle Salon cho thành viên khác

---

## ⚡ ĐÓNG GÓI NHANH - 1 LỆNH

### **Windows (Khuyến nghị):**
```powershell
# Cách 1: Double-click file
package_project.bat

# Cách 2: PowerShell
cd D:\XAMPP\htdocs\ZenStyleSalon
.\package_project.bat
```

### **macOS/Linux:**
```bash
cd /path/to/ZenStyleSalon
chmod +x package_project.sh
./package_project.sh
```

**Kết quả:** File ZIP sẽ được tạo tại thư mục cha
```
D:\XAMPP\htdocs\ZenStyleSalon_v1.0_YYYYMMDD.zip
```

---

## 📤 CÁCH SHARE CHO TEAM (Chọn 1 trong 3)

### 🌟 **CÁCH 1: GitHub (Khuyến nghị - Dễ cập nhật)**

```bash
# Bước 1: Tạo repository trên GitHub
# - Vào https://github.com/new
# - Đặt tên: ZenStyleSalon
# - Chọn Private hoặc Public

# Bước 2: Push code lên GitHub
cd D:\XAMPP\htdocs\ZenStyleSalon
git init
git add .
git commit -m "Initial commit - ZenStyle Salon"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/ZenStyleSalon.git
git push -u origin main

# Bước 3: Thêm team members
# - Settings → Collaborators → Add people

# Bước 4: Gửi link cho team
# https://github.com/YOUR_USERNAME/ZenStyleSalon
```

**Ưu điểm:** Dễ cập nhật, theo dõi thay đổi, làm việc nhóm

---

### 💾 **CÁCH 2: Google Drive/OneDrive**

```
1. Upload file ZenStyleSalon_v1.0_YYYYMMDD.zip lên Google Drive
2. Click chuột phải → Share → Get link
3. Chọn: "Anyone with the link can view"
4. Copy link và gửi cho team qua email/chat
```

**Link mẫu:**
```
https://drive.google.com/file/d/xxxxx/view?usp=sharing
```

---

### 📀 **CÁCH 3: USB/Network (Offline)**

```
1. Copy file ZIP vào USB
2. Mang đến văn phòng
3. Team copy vào máy của họ
```

---

## 📧 EMAIL/MESSAGE MẪU GỬI CHO TEAM

```
Hi Team,

Mình đã đóng gói dự án ZenStyle Salon để các bạn cài đặt.

📦 Download: [Link GitHub/Google Drive/USB]

📖 Hướng dẫn cài đặt:
1. Download/Clone dự án về
2. Làm theo file INSTALLATION_GUIDE.md trong dự án
3. Hoặc xem hướng dẫn nhanh bên dưới

⚙️ Yêu cầu hệ thống:
- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL/MariaDB
- XAMPP hoặc Laravel Herd

📞 Nếu gặp vấn đề, liên hệ mình qua [email/chat]

Thanks!
```

---

## 👥 HƯỚNG DẪN CHO TEAM NHẬN DỰ ÁN

### **A. Nếu nhận từ GitHub:**

```bash
# Bước 1: Clone dự án
git clone https://github.com/YOUR_USERNAME/ZenStyleSalon.git
cd ZenStyleSalon

# Bước 2: Cài đặt dependencies
composer install
cd frontend
npm install
cd ..

# Bước 3: Cấu hình môi trường
copy .env.example .env          # Windows
# cp .env.example .env          # macOS/Linux

# Bước 4: Generate app key
php artisan key:generate

# Bước 5: Tạo database
# Mở phpMyAdmin hoặc MySQL CLI
# CREATE DATABASE zenstyle_db;

# Bước 6: Cập nhật .env
# DB_DATABASE=zenstyle_db
# DB_USERNAME=root
# DB_PASSWORD=

# Bước 7: Chạy migration
php artisan migrate

# Bước 8: Tạo symbolic link
php artisan storage:link

# Bước 9: Chạy dự án
# Terminal 1:
php artisan serve              # → http://localhost:8000

# Terminal 2 (mở terminal mới):
cd frontend
npm run dev                    # → http://localhost:5173
```

---

### **B. Nếu nhận file ZIP:**

```bash
# Bước 1: Giải nén
# Giải nén file ZIP vào D:\XAMPP\htdocs\
# Sẽ có folder: D:\XAMPP\htdocs\ZenStyleSalon

# Bước 2-9: Làm giống hệt phần A (từ composer install)
```

---

## 🎯 TÀI KHOẢN MẪU ĐỂ TEST

Sau khi cài đặt xong, team có thể dùng tài khoản này để test:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@zenstyle.com | password123 |
| Staff | staff@zenstyle.com | password123 |
| Client | client@zenstyle.com | password123 |

*Lưu ý: Nếu chưa có dữ liệu, team cần tự tạo tài khoản bằng cách register hoặc chạy seeder (nếu có)*

---

## 🔧 TROUBLESHOOTING - LỖI THƯỜNG GẶP

### ❌ **Lỗi: "composer: command not found"**
```bash
# Chưa cài Composer
# Download: https://getcomposer.org/download/
```

### ❌ **Lỗi: "npm: command not found"**
```bash
# Chưa cài Node.js
# Download: https://nodejs.org/ (phiên bản LTS)
```

### ❌ **Lỗi: "SQLSTATE[HY000] [1049] Unknown database"**
```bash
# Chưa tạo database
# Mở phpMyAdmin → New → Database name: zenstyle_db
# Hoặc: mysql -u root -e "CREATE DATABASE zenstyle_db"
```

### ❌ **Lỗi: "419 Page Expired" khi submit form**
```bash
# Clear cache và restart server
php artisan cache:clear
php artisan config:clear
php artisan serve
```

### ❌ **Lỗi: Frontend không kết nối được Backend**
```bash
# Kiểm tra file frontend/.env hoặc frontend/src/services/api.js
# Đảm bảo baseURL = 'http://localhost:8000'
```

### ❌ **Lỗi: "The stream or file could not be opened"**
```bash
# Lỗi quyền truy cập storage
# Windows:
icacls storage /grant Everyone:F /T

# macOS/Linux:
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## 📚 TÀI LIỆU THAM KHẢO

Trong dự án có các file hướng dẫn chi tiết:

| File | Nội dung |
|------|----------|
| `README.md` | Tổng quan dự án |
| `INSTALLATION_GUIDE.md` | Hướng dẫn cài đặt chi tiết |
| `QUICK_START.md` | Hướng dẫn nhanh |
| `ROLE_BASED_SYSTEM_SUMMARY.md` | Hệ thống phân quyền |
| `POSTMAN_API_TESTS.md` | Test API với Postman |
| `DEPLOYMENT_GUIDE.md` | Deploy production |

---

## ✅ CHECKLIST CHO TEAM LEAD

Trước khi share, đảm bảo:

- [ ] Code đã test và chạy được
- [ ] Đã chạy script `package_project.bat`
- [ ] File ZIP đã được tạo thành công
- [ ] Đã upload lên GitHub/Drive hoặc copy vào USB
- [ ] Đã gửi link + hướng dẫn cho team
- [ ] Đã cung cấp tài khoản test (nếu có)
- [ ] Sẵn sàng hỗ trợ team nếu gặp vấn đề

---

## 📞 HỖ TRỢ

Nếu team gặp vấn đề:

1. ✅ Đọc phần **Troubleshooting** ở trên
2. ✅ Xem file `INSTALLATION_GUIDE.md` trong dự án
3. ✅ Liên hệ Team Lead qua:
   - Email: your-email@example.com
   - Chat: [Slack/Teams/Zalo]
   - Phone: [Số điện thoại]

---

## 🎉 HOÀN TẤT

Chúc team cài đặt thành công! 🚀

**Happy Coding!** 💻✨
