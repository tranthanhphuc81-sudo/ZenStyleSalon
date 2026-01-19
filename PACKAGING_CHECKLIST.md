# ✅ CHECKLIST ĐÓNG GÓI DỰ ÁN

## 📌 TRƯỚC KHI ĐÓNG GÓI

- [ ] Code đã test và chạy được hoàn chỉnh
- [ ] Tất cả migrations đã được test
- [ ] Seeders hoạt động tốt (nếu có)
- [ ] Frontend build không có lỗi
- [ ] API endpoints đã test qua Postman
- [ ] Đã commit tất cả changes vào Git (nếu dùng Git)

## 📦 CÁC BƯỚC ĐÓNG GÓI

### Cách 1: Dùng Script Tự Động (KHUYẾN NGHỊ)

#### Windows:
- [ ] Double click file `package_project.bat`
- [ ] Đợi script chạy xong
- [ ] Kiểm tra file ZIP đã được tạo

#### macOS/Linux:
- [ ] Mở Terminal
- [ ] Chạy: `chmod +x package_project.sh`
- [ ] Chạy: `./package_project.sh`
- [ ] Kiểm tra file ZIP đã được tạo

### Cách 2: Thủ Công

- [ ] Clean Laravel cache:
  ```bash
  php artisan cache:clear
  php artisan config:clear
  php artisan route:clear
  php artisan view:clear
  ```

- [ ] Xóa file logs:
  ```bash
  # Windows
  del /q storage\logs\*.log
  
  # macOS/Linux
  rm -f storage/logs/*.log
  ```

- [ ] Xóa thư mục `vendor/`:
  ```bash
  # Windows
  rmdir /s /q vendor
  
  # macOS/Linux
  rm -rf vendor/
  ```

- [ ] Xóa thư mục `node_modules/`:
  ```bash
  # Windows
  rmdir /s /q node_modules
  rmdir /s /q frontend\node_modules
  
  # macOS/Linux
  rm -rf node_modules/
  rm -rf frontend/node_modules/
  ```

- [ ] Xóa file `.env`:
  ```bash
  # Windows
  del .env
  
  # macOS/Linux
  rm .env
  ```

- [ ] Nén dự án thành file ZIP

## 📤 SAU KHI ĐÓNG GÓI

- [ ] Giải nén file ZIP vào folder khác để test
- [ ] Test cài đặt lại theo INSTALLATION_GUIDE.md
- [ ] Đảm bảo không có lỗi khi cài đặt
- [ ] Kiểm tra dung lượng file ZIP (nên < 50MB nếu không có vendor/node_modules)

## 🌐 CHIA SẺ CHO TEAM

### Option A: GitHub (Khuyến nghị)
- [ ] Tạo repository trên GitHub
- [ ] Push code lên GitHub
- [ ] Share link repository cho team
- [ ] Thêm team members vào repository

### Option B: Google Drive
- [ ] Upload file ZIP lên Google Drive
- [ ] Set quyền "Anyone with the link can view"
- [ ] Copy link và gửi cho team

### Option C: Dropbox/OneDrive
- [ ] Upload file ZIP
- [ ] Tạo share link
- [ ] Gửi link cho team

### Option D: USB/Network
- [ ] Copy file ZIP vào USB
- [ ] Hoặc share qua mạng nội bộ

## 📄 TÀI LIỆU CẦN CHUẨN BỊ

- [ ] `README.md` hoặc `README_PROJECT.md` - Tổng quan dự án
- [ ] `INSTALLATION_GUIDE.md` - Hướng dẫn cài đặt chi tiết
- [ ] `DEPLOYMENT_GUIDE.md` - Hướng dẫn đóng gói và deployment
- [ ] `QUICK_SHARE_GUIDE.md` - Hướng dẫn nhanh
- [ ] `.env.example` - Template cấu hình
- [ ] `database/backups/zenstyle_db.sql` - Database backup (optional)

## 👥 HƯỚNG DẪN CHO TEAM

- [ ] Gửi link download dự án
- [ ] Gửi file `INSTALLATION_GUIDE.md` hoặc `QUICK_SHARE_GUIDE.md`
- [ ] Cung cấp thông tin database (nếu cần)
- [ ] Sẵn sàng hỗ trợ nếu team gặp vấn đề

## 🔐 BẢO MẬT

- [ ] Đã xóa file `.env` (không share password)
- [ ] Không commit API keys vào Git
- [ ] Không share password database qua email/chat
- [ ] Sử dụng private repository (nếu code bí mật)

## ✅ CHECKLIST CUỐI CÙNG

Trước khi gửi cho team, đảm bảo:

- [ ] File ZIP hoặc Git repository đã sẵn sàng
- [ ] Tài liệu đầy đủ và rõ ràng
- [ ] Đã test cài đặt lại ít nhất 1 lần
- [ ] Team biết cách liên hệ nếu gặp vấn đề
- [ ] Có danh sách tài khoản mẫu để test (nếu có seeders)
- [ ] Đã backup code gốc trước khi xóa vendor/node_modules

## 📞 SUPPORT

Nếu team gặp vấn đề:
- [ ] Hướng dẫn đọc phần Troubleshooting trong INSTALLATION_GUIDE.md
- [ ] Cung cấp email/chat hỗ trợ
- [ ] Sẵn sàng remote support nếu cần

---

**Ghi chú:** Check ✓ vào mỗi mục khi hoàn thành

**Version:** 1.0  
**Ngày cập nhật:** $(date +%Y-%m-%d)
