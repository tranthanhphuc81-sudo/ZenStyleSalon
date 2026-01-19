# 🎨 ZenStyle Salon - Hệ thống quản lý Salon chuyên nghiệp

[![Laravel](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![React](https://img.shields.io/badge/React-18.x-blue.svg)](https://reactjs.org)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Hệ thống quản lý Salon tóc toàn diện với backend Laravel và frontend React, hỗ trợ đặt lịch, quản lý sản phẩm, thanh toán và báo cáo thống kê.

---

## ✨ Tính năng chính

### 👤 Phân quyền người dùng
- **Client (Khách hàng)**: Đặt lịch, mua sản phẩm, thanh toán online, xem lịch sử
- **Stylist (Nhân viên)**: Quản lý lịch hẹn được phân công, cập nhật trạng thái đơn hàng
- **Admin (Quản trị)**: Toàn quyền quản lý hệ thống, thống kê, báo cáo

### 🗓️ Quản lý lịch hẹn
- Đặt lịch online với kiểm tra khả dụng của stylist
- Chọn nhiều dịch vụ cho một lịch hẹn
- Cập nhật trạng thái: Pending → Confirmed → Completed/Cancelled
- Chỉnh sửa/hủy lịch hẹn
- Xem lịch sử lịch hẹn

### 🛒 Quản lý sản phẩm & Đơn hàng
- Danh mục sản phẩm với hình ảnh, giá, tồn kho
- Giỏ hàng thông minh
- Quản lý đơn hàng: Pending → Processing → Completed/Cancelled
- Tự động cập nhật tồn kho khi đặt/hủy đơn
- Lọc và tìm kiếm đơn hàng

### 💳 Hệ thống thanh toán (Demo)
- **COD**: Thanh toán khi nhận hàng
- **VNPay**: Cổng thanh toán online (demo)
- **MoMo**: Ví điện tử (demo)
- **Bank Transfer**: Chuyển khoản ngân hàng (demo)
- Tự động cập nhật trạng thái thanh toán
- Tạo mã giao dịch tự động

### 📊 Thống kê & Báo cáo
- Dashboard riêng cho từng vai trò
- Thống kê khách hàng, doanh thu, lịch hẹn
- Biểu đồ hiệu suất nhân viên
- Top customers, top products
- Báo cáo theo thời gian

### 📰 Quản lý nội dung
- Blog/Tin tức về dịch vụ, sản phẩm
- Quản lý feedback từ khách hàng
- Contact form cho khách hàng liên hệ

---

## 🛠️ Công nghệ sử dụng

### Backend
- **Framework**: Laravel 11.x
- **Authentication**: Laravel Sanctum (Token-based API)
- **Database**: MySQL 5.7+
- **ORM**: Eloquent
- **API**: RESTful API architecture

### Frontend
- **Framework**: React 18.x
- **Build Tool**: Vite
- **Routing**: React Router v6
- **State Management**: React Context API
- **HTTP Client**: Axios
- **UI Components**: Tailwind CSS, Framer Motion
- **Icons**: Lucide React
- **Notifications**: React Hot Toast

---

## 📋 Yêu cầu hệ thống

- **PHP** >= 8.2
- **Composer** >= 2.0
- **Node.js** >= 18.x
- **npm** >= 9.x
- **MySQL** >= 5.7 hoặc MariaDB >= 10.3
- **Web Server**: Apache/Nginx

---

## 🚀 Cài đặt nhanh

### 1. Clone dự án
```bash
git clone https://github.com/your-username/ZenStyleSalon.git
cd ZenStyleSalon
```

### 2. Cài đặt Backend
```bash
# Cài dependencies PHP
composer install

# Copy .env và generate key
cp .env.example .env
php artisan key:generate

# Cấu hình database trong .env
# DB_DATABASE=zenstyle_db
# DB_USERNAME=root
# DB_PASSWORD=

# Tạo database
mysql -u root -e "CREATE DATABASE zenstyle_db"

# Chạy migrations
php artisan migrate

# (Optional) Seed data mẫu
php artisan db:seed

# Tạo storage link
php artisan storage:link
```

### 3. Cài đặt Frontend
```bash
cd frontend
npm install
```

### 4. Chạy dự án
```bash
# Terminal 1: Backend
php artisan serve
# → http://localhost:8000

# Terminal 2: Frontend
cd frontend
npm run dev
# → http://localhost:5173
```

### 5. Truy cập ứng dụng
- **Frontend**: http://localhost:5173
- **Backend API**: http://localhost:8000/api

---

## 📖 Tài liệu chi tiết

- [**INSTALLATION_GUIDE.md**](INSTALLATION_GUIDE.md) - Hướng dẫn cài đặt chi tiết từng bước
- [**DEPLOYMENT_GUIDE.md**](DEPLOYMENT_GUIDE.md) - Hướng dẫn đóng gói và share dự án
- [**API Documentation**](POSTMAN_API_TESTS.md) - Tài liệu API endpoints

---

## 👥 Tài khoản mẫu

Sau khi seed database, sử dụng các tài khoản sau để đăng nhập:

### Admin
- **Username**: `admin`
- **Password**: `password123`
- **Email**: admin@zenstyle.com

### Stylist
- **Username**: `stylist1`
- **Password**: `password123`
- **Email**: stylist1@zenstyle.com

### Client
- **Username**: `client1`
- **Password**: `password123`
- **Email**: client1@zenstyle.com

---

## 🗂️ Cấu trúc dự án

```
ZenStyleSalon/
├── app/                      # Backend Laravel
│   ├── Http/
│   │   └── Controllers/      # API Controllers
│   ├── Models/               # Eloquent Models
│   └── ...
├── database/
│   ├── migrations/           # Database schema
│   └── seeders/              # Data seeders
├── routes/
│   └── api.php              # API routes
├── frontend/                 # Frontend React
│   ├── src/
│   │   ├── components/      # React components
│   │   ├── pages/           # Page components
│   │   ├── services/        # API services
│   │   └── contexts/        # React contexts
│   └── public/              # Static assets
├── public/
│   └── images/              # Backend images
├── storage/                 # File storage
├── .env.example             # Environment template
├── composer.json            # PHP dependencies
├── package.json             # JS dependencies
└── README.md               # This file
```

---

## 🔌 API Endpoints chính

### Authentication
- `POST /api/register` - Đăng ký
- `POST /api/login` - Đăng nhập
- `POST /api/logout` - Đăng xuất

### Appointments
- `GET /api/my-appointments` - Lịch hẹn của tôi (Client)
- `POST /api/booking` - Đặt lịch mới
- `PUT /api/appointments/{id}` - Cập nhật lịch hẹn
- `POST /api/appointments/{id}/cancel` - Hủy lịch hẹn

### Products & Orders
- `GET /api/products` - Danh sách sản phẩm
- `POST /api/orders` - Tạo đơn hàng
- `GET /api/orders` - Đơn hàng của tôi
- `PUT /api/orders/{id}/status` - Cập nhật trạng thái (Staff/Admin)
- `POST /api/orders/{id}/payment` - Thanh toán đơn hàng

### Admin
- `GET /api/customers/statistics` - Thống kê khách hàng
- `GET /api/staff/statistics` - Thống kê nhân viên
- `GET /api/users` - Quản lý users

---

## 🧪 Testing

### Backend (PHP Unit Tests)
```bash
php artisan test
```

### Frontend (Coming soon)
```bash
cd frontend
npm run test
```

---

## 🔒 Bảo mật

- ✅ Token-based authentication (Laravel Sanctum)
- ✅ Role-based access control (Client/Stylist/Admin)
- ✅ CSRF protection
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ XSS protection
- ✅ Password hashing (bcrypt)
- ✅ API rate limiting

---

## 📦 Đóng gói dự án

Xem chi tiết trong [DEPLOYMENT_GUIDE.md](DEPLOYMENT_GUIDE.md)

### Nhanh:
```bash
# Xóa dependencies
rm -rf vendor/ node_modules/ frontend/node_modules/

# Nén dự án
zip -r ZenStyleSalon_v1.0.zip ZenStyleSalon -x "*/vendor/*" -x "*/node_modules/*" -x "*/.env"
```

---

## 🐛 Troubleshooting

### Lỗi "Class not found"
```bash
composer dump-autoload
```

### Lỗi "Storage not writable"
```bash
# Windows (CMD as Admin)
icacls storage /grant Users:F /t
icacls bootstrap/cache /grant Users:F /t

# macOS/Linux
chmod -R 775 storage bootstrap/cache
```

### Lỗi CORS
Kiểm tra `config/cors.php` và `.env`:
```env
SANCTUM_STATEFUL_DOMAINS=localhost:5173,127.0.0.1:5173
```

### Frontend không kết nối được API
Kiểm tra `frontend/src/services/api.js`:
```javascript
baseURL: 'http://127.0.0.1:8000/api'
```

---

## 🤝 Đóng góp

1. Fork dự án
2. Tạo branch mới (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Tạo Pull Request

---

## 📄 License

Dự án này được phân phối dưới giấy phép MIT. Xem file `LICENSE` để biết thêm chi tiết.

---

## 📞 Liên hệ

- **Project Lead**: Your Name
- **Email**: your.email@example.com
- **GitHub**: [@your-username](https://github.com/your-username)

---

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - Backend framework
- [React](https://reactjs.org) - Frontend library
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS
- [Framer Motion](https://www.framer.com/motion/) - Animation library
- [Lucide Icons](https://lucide.dev) - Beautiful icons

---

**Made with ❤️ by ZenStyle Team**
