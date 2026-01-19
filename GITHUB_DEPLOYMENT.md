# 🚀 HƯỚNG DẪN DEPLOY DỰ ÁN LÊN GITHUB

## 📋 Các bước thực hiện

### **Bước 1: Cấu hình Git (chỉ làm 1 lần)**
```powershell
# Thiết lập tên và email Git của bạn
git config --global user.name "Tên của bạn"
git config --global user.email "email@example.com"
```

### **Bước 2: Khởi tạo Git Repository (đã hoàn tất ✅)**
```powershell
cd "d:\XAMPP\htdocs\ZenStyleSalon"
git init
```

### **Bước 3: Thêm file vào Git**
```powershell
# Thêm tất cả file (trừ những file trong .gitignore)
git add .

# Kiểm tra file nào sẽ được commit
git status
```

### **Bước 4: Commit lần đầu**
```powershell
git commit -m "Initial commit - ZenStyle Salon Management System"
```

### **Bước 5: Tạo Repository trên GitHub**

#### Cách 1: Qua giao diện web
1. Truy cập https://github.com
2. Đăng nhập vào tài khoản GitHub
3. Click nút **"+"** ở góc trên bên phải → chọn **"New repository"**
4. Điền thông tin:
   - **Repository name**: `ZenStyleSalon` (hoặc tên bạn muốn)
   - **Description**: "Salon Management System - Laravel & React"
   - **Visibility**: Chọn **Public** (công khai) hoặc **Private** (riêng tư)
   - ⚠️ **KHÔNG** tick "Initialize this repository with a README"
5. Click **"Create repository"**

#### Cách 2: Dùng GitHub CLI (nếu đã cài)
```powershell
gh repo create ZenStyleSalon --private --source=. --remote=origin --push
```

### **Bước 6: Kết nối với GitHub Repository**
Sau khi tạo repository trên GitHub, bạn sẽ thấy URL, ví dụ:
```
https://github.com/username/ZenStyleSalon.git
```

Chạy lệnh sau (thay `username` bằng tên GitHub của bạn):
```powershell
git remote add origin https://github.com/username/ZenStyleSalon.git
git branch -M main
```

### **Bước 7: Push code lên GitHub**
```powershell
git push -u origin main
```

Nếu được yêu cầu đăng nhập:
- **Username**: Tên tài khoản GitHub
- **Password**: Sử dụng **Personal Access Token** (không phải mật khẩu)
  - Tạo token tại: https://github.com/settings/tokens
  - Chọn scope: `repo` (full control of private repositories)

---

## 🔄 Cập nhật code lên GitHub (lần sau)

```powershell
# 1. Thêm file đã thay đổi
git add .

# 2. Commit với message mô tả thay đổi
git commit -m "Mô tả thay đổi của bạn"

# 3. Push lên GitHub
git push origin main
```

---

## 📝 CÁC FILE QUAN TRỌNG

### ✅ File sẽ ĐƯỢC upload lên GitHub:
- `composer.json`, `composer.lock` - Dependencies PHP
- `package.json`, `package-lock.json` - Dependencies JavaScript
- `.env.example` - Template cấu hình
- `/app/`, `/config/`, `/routes/` - Source code Laravel
- `/frontend/src/` - Source code React
- `/database/migrations/` - Database schema
- `/database/seeders/` - Data mẫu
- README files, documentation

### ❌ File sẽ KHÔNG upload (theo .gitignore):
- `/vendor/` - Tự cài lại bằng `composer install`
- `/node_modules/` - Tự cài lại bằng `npm install`
- `.env` - Chứa thông tin nhạy cảm (password, API keys)
- `/storage/logs/` - Log files
- `/public/storage` - Symlink
- IDE settings (`.vscode/`, `.idea/`)

---

## 👥 HƯỚNG DẪN CHO NGƯỜI CLONE DỰ ÁN

Khi teammate clone dự án từ GitHub:

```powershell
# 1. Clone repository
git clone https://github.com/username/ZenStyleSalon.git
cd ZenStyleSalon

# 2. Cài đặt dependencies PHP
composer install

# 3. Cài đặt dependencies JavaScript
npm install
cd frontend
npm install
cd ..

# 4. Copy và cấu hình .env
copy .env.example .env
# Sau đó chỉnh sửa .env với thông tin database

# 5. Generate application key
php artisan key:generate

# 6. Chạy migrations
php artisan migrate

# 7. (Optional) Seed data mẫu
php artisan db:seed

# 8. Tạo storage link
php artisan storage:link

# 9. Chạy ứng dụng
# Terminal 1 - Backend
php artisan serve

# Terminal 2 - Frontend
cd frontend
npm run dev
```

---

## 🔐 BẢO MẬT

### ⚠️ LƯU Ý QUAN TRỌNG:
1. **KHÔNG BAO GIỜ** commit file `.env` lên GitHub
2. **KHÔNG** commit API keys, passwords, secrets
3. Sử dụng `.env.example` để chia sẻ template cấu hình
4. Nếu vô tình commit file nhạy cảm:
   ```powershell
   # Xóa file khỏi Git history
   git rm --cached .env
   git commit -m "Remove .env from repository"
   git push origin main
   ```

---

## 🆘 TROUBLESHOOTING

### Lỗi: "fatal: remote origin already exists"
```powershell
git remote remove origin
git remote add origin https://github.com/username/ZenStyleSalon.git
```

### Lỗi: Authentication failed
- Sử dụng **Personal Access Token** thay vì password
- Hoặc cài đặt GitHub CLI: `winget install GitHub.cli`

### Kiểm tra remote URL
```powershell
git remote -v
```

### Thay đổi remote URL
```powershell
git remote set-url origin https://github.com/username/ZenStyleSalon.git
```

---

## 📚 TÀI LIỆU THAM KHẢO

- [GitHub Docs](https://docs.github.com)
- [Git Basics](https://git-scm.com/book/en/v2/Getting-Started-Git-Basics)
- [Personal Access Tokens](https://docs.github.com/en/authentication/keeping-your-account-and-data-secure/creating-a-personal-access-token)

---

**Chúc bạn deploy thành công! 🎉**
