# 🔐 HƯỚNG DẪN PHÂN QUYỀN HỆ THỐNG ZENSTYLE SALON

## 📋 TỔNG QUAN 3 VAI TRÒ

### 1️⃣ **ADMIN** (Quản trị viên - Toàn quyền)
- ✅ **Quản lý Dịch vụ & Sản phẩm**: CRUD đầy đủ (Create, Read, Update, Delete)
- ✅ **Quản lý Khách hàng**: CRUD + Khóa/Mở khóa tài khoản
- ✅ **Quản lý Đặt lịch & Đơn hàng**: Xem và quản lý toàn bộ
- ✅ **Quản lý Nhân viên**: Đăng ký, phân vai trò, quản lý tài khoản nhân viên
- ✅ **Quản lý Nội dung**: Quản lý blogs, tin tức, khuyến mãi
- ✅ **Cài đặt Hệ thống**: Truy cập dashboard, thay đổi cài đặt, reset mật khẩu

### 2️⃣ **STAFF/STYLIST** (Nhân viên - Hạn chế)
- ✅ **Có quyền**: XEM, THÊM, CẬP NHẬT (View, Create, Update)
- ❌ **KHÔNG có quyền**:
  - Xóa bất kỳ dữ liệu nào (Delete)
  - Khóa/Mở khóa tài khoản khách hàng
  - Quản lý nhân viên khác
  - Truy cập cài đặt cấp Admin

### 3️⃣ **CLIENT** (Khách hàng)
- ✅ **Xem thông tin**: Dịch vụ, sản phẩm, blogs, feedbacks
- ✅ **Tìm kiếm & Lựa chọn**: Tìm sản phẩm theo tên/loại/giá, thêm vào giỏ hàng
- ✅ **Đặt lịch & Thanh toán**: Booking dịch vụ, mua sản phẩm
- ✅ **Quản lý cá nhân**:
  - Xem/sửa thông tin tài khoản
  - Xem lịch sử đặt lịch (hiện tại & quá khứ)
  - Xem/sửa/hủy lịch hẹn sắp tới
  - Xem/hủy đơn hàng của mình
- ✅ **Tương tác**: Gửi feedback sau khi sử dụng dịch vụ
- ❌ **Hạn chế**: KHÔNG thể thêm/sửa/xóa dữ liệu hệ thống (ngoài dữ liệu cá nhân)

---

## 🛣️ DANH SÁCH API ENDPOINTS

### 📂 **PUBLIC ROUTES** (Không cần đăng nhập)

```http
POST   /api/register                    # Đăng ký khách hàng mới
POST   /api/login                       # Đăng nhập (tất cả vai trò)
GET    /api/services                    # Xem danh sách dịch vụ
GET    /api/products                    # Xem danh sách sản phẩm
GET    /api/blogs                       # Xem tin tức/blogs
GET    /api/feedbacks                   # Xem đánh giá
POST   /api/appointments/check          # Kiểm tra lịch trống của stylist
```

---

### 🔒 **PROTECTED ROUTES** (Cần đăng nhập)

#### 👤 **Tất cả người dùng đã đăng nhập**
```http
POST   /api/logout                      # Đăng xuất
GET    /api/profile                     # Xem thông tin cá nhân
PUT    /api/profile                     # Cập nhật thông tin cá nhân
```

---

#### 🧑 **CLIENT ROLE**

**Quản lý Lịch hẹn:**
```http
POST   /api/booking                     # Đặt lịch hẹn mới
GET    /api/my-appointments             # Xem lịch hẹn của mình
GET    /api/appointments/{id}           # Xem chi tiết lịch hẹn
POST   /api/appointments/{id}/cancel    # Hủy lịch hẹn của mình
```

**Đánh giá:**
```http
POST   /api/feedbacks                   # Gửi feedback (sau khi hoàn thành dịch vụ)
```

**Quản lý Đơn hàng:**
```http
GET    /api/orders                      # Xem đơn hàng của mình
POST   /api/orders                      # Tạo đơn hàng mới (mua sản phẩm)
GET    /api/orders/{id}                 # Xem chi tiết đơn hàng
POST   /api/orders/{id}/cancel          # Hủy đơn hàng
```

---

#### 💼 **STAFF/STYLIST ROLE**

**Quản lý Sản phẩm (View, Create, Update - NO DELETE):**
```http
POST   /api/products                    # Thêm sản phẩm mới
PUT    /api/products/{id}               # Cập nhật sản phẩm
```

**Quản lý Dịch vụ (View, Create, Update - NO DELETE):**
```http
POST   /api/services                    # Thêm dịch vụ mới
PUT    /api/services/{id}               # Cập nhật dịch vụ
```

**Quản lý Blogs (View, Create, Update - NO DELETE):**
```http
POST   /api/blogs                       # Đăng tin tức mới
PUT    /api/blogs/{id}                  # Cập nhật tin tức
```

**Quản lý Lịch hẹn:**
```http
GET    /api/appointments                # Xem TẤT CẢ lịch hẹn
PUT    /api/appointments/{id}/status    # Cập nhật trạng thái (Pending/Confirmed/Completed/Cancelled)
```

**Quản lý Đơn hàng:**
```http
GET    /api/orders/all                  # Xem TẤT CẢ đơn hàng
PUT    /api/orders/{id}/status          # Cập nhật trạng thái đơn hàng
```

---

#### 👑 **ADMIN ROLE** (Toàn quyền)

**Quản lý Người dùng (Admin ONLY):**
```http
GET    /api/users                       # Xem danh sách tất cả users
POST   /api/users                       # Tạo tài khoản nhân viên/user mới
GET    /api/users/{id}                  # Xem chi tiết user
PUT    /api/users/{id}                  # Cập nhật thông tin user
DELETE /api/users/{id}                  # Xóa user
POST   /api/users/{id}/lock             # 🔒 Khóa tài khoản
POST   /api/users/{id}/unlock           # 🔓 Mở khóa tài khoản
```

**Quyền Xóa (Admin ONLY):**
```http
DELETE /api/products/{id}               # Xóa sản phẩm
DELETE /api/services/{id}               # Xóa dịch vụ
DELETE /api/blogs/{id}                  # Xóa blog
DELETE /api/orders/{id}                 # Xóa đơn hàng
```

---

## 🧪 **TEST CASES VÍ DỤ**

### ✅ **Test 1: Admin tạo tài khoản nhân viên**

```http
POST http://localhost:8000/api/users
Headers:
  Authorization: Bearer {admin_token}
  Content-Type: application/json

Body:
{
    "name": "Nguyễn Văn A",
    "username": "stylist_a",
    "email": "stylist.a@zenstyle.com",
    "password": "password123",
    "role": "Stylist",
    "phone_number": "0901234567"
}

✅ Response 201:
{
    "message": "User created successfully",
    "data": {
        "id": 3,
        "name": "Nguyễn Văn A",
        "username": "stylist_a",
        "email": "stylist.a@zenstyle.com",
        "role": "Stylist",
        "phone_number": "0901234567",
        "is_active": true
    }
}
```

---

### ✅ **Test 2: Admin khóa tài khoản khách hàng**

```http
POST http://localhost:8000/api/users/3/lock
Headers:
  Authorization: Bearer {admin_token}

✅ Response 200:
{
    "message": "User account locked successfully",
    "data": {
        "id": 3,
        "name": "Nguyễn Văn A",
        "email": "stylist.a@zenstyle.com",
        "is_active": false
    }
}
```

**Khi user bị khóa cố đăng nhập:**
```http
POST http://localhost:8000/api/login
Body:
{
    "email": "stylist.a@zenstyle.com",
    "password": "password123"
}

❌ Response 403:
{
    "message": "Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên."
}
```

---

### ✅ **Test 3: Staff KHÔNG THỂ xóa sản phẩm**

```http
DELETE http://localhost:8000/api/products/1
Headers:
  Authorization: Bearer {stylist_token}

❌ Response 403:
{
    "message": "Unauthorized"
}
```

**Chỉ Admin mới xóa được!**

---

### ✅ **Test 4: Client xem lịch hẹn của mình**

```http
GET http://localhost:8000/api/my-appointments
Headers:
  Authorization: Bearer {client_token}

✅ Response 200:
{
    "message": "Your appointments retrieved successfully",
    "data": [
        {
            "appointment_id": 1,
            "appointment_date": "2026-01-20 10:00:00",
            "status": "Confirmed",
            "details": [...]
        }
    ]
}
```

---

### ✅ **Test 5: Client hủy lịch hẹn của mình**

```http
POST http://localhost:8000/api/appointments/1/cancel
Headers:
  Authorization: Bearer {client_token}

✅ Response 200:
{
    "message": "Appointment cancelled successfully",
    "data": {
        "appointment_id": 1,
        "status": "Cancelled"
    }
}
```

**❌ Nếu cố hủy appointment của người khác:**
```http
POST http://localhost:8000/api/appointments/2/cancel
Headers:
  Authorization: Bearer {client_token}

❌ Response 403:
{
    "message": "Unauthorized to cancel this appointment"
}
```

---

### ✅ **Test 6: Client cập nhật thông tin cá nhân**

```http
PUT http://localhost:8000/api/profile
Headers:
  Authorization: Bearer {client_token}
  Content-Type: application/json

Body:
{
    "name": "Trần Thị B Updated",
    "phone_number": "0987654321",
    "password": "newpassword123",
    "password_confirmation": "newpassword123"
}

✅ Response 200:
{
    "message": "Profile updated successfully",
    "data": {
        "id": 1,
        "name": "Trần Thị B Updated",
        "username": "tranb",
        "email": "tranb@gmail.com",
        "phone_number": "0987654321"
    }
}
```

---

## 📊 **BẢNG TÓM TẮT QUYỀN HẠN**

| Chức năng | Client | Staff/Stylist | Admin |
|-----------|--------|---------------|-------|
| **Xem dịch vụ/sản phẩm** | ✅ | ✅ | ✅ |
| **Thêm dịch vụ/sản phẩm** | ❌ | ✅ | ✅ |
| **Sửa dịch vụ/sản phẩm** | ❌ | ✅ | ✅ |
| **Xóa dịch vụ/sản phẩm** | ❌ | ❌ | ✅ |
| **Đặt lịch hẹn** | ✅ | ✅ | ✅ |
| **Xem lịch hẹn của mình** | ✅ | ❌ | ❌ |
| **Xem TẤT CẢ lịch hẹn** | ❌ | ✅ | ✅ |
| **Hủy lịch hẹn của mình** | ✅ | ❌ | ❌ |
| **Cập nhật trạng thái lịch hẹn** | ❌ | ✅ | ✅ |
| **Mua sản phẩm** | ✅ | ✅ | ✅ |
| **Xem đơn hàng của mình** | ✅ | ❌ | ❌ |
| **Xem TẤT CẢ đơn hàng** | ❌ | ✅ | ✅ |
| **Hủy đơn hàng** | ✅ | ❌ | ✅ |
| **Cập nhật trạng thái đơn hàng** | ❌ | ✅ | ✅ |
| **Xóa đơn hàng** | ❌ | ❌ | ✅ |
| **Gửi feedback** | ✅ | ❌ | ❌ |
| **Đăng/Sửa tin tức** | ❌ | ✅ | ✅ |
| **Xóa tin tức** | ❌ | ❌ | ✅ |
| **Quản lý users** | ❌ | ❌ | ✅ |
| **Khóa/Mở khóa tài khoản** | ❌ | ❌ | ✅ |
| **Xóa user** | ❌ | ❌ | ✅ |

---

## ⚠️ **LƯU Ý QUAN TRỌNG**

### 1. **Tài khoản bị khóa**
- Khi Admin khóa tài khoản (`POST /api/users/{id}/lock`):
  - Tất cả token của user đó sẽ bị thu hồi ngay lập tức
  - User không thể đăng nhập cho đến khi Admin mở khóa

### 2. **Staff KHÔNG thể**
- ❌ Xóa bất kỳ dữ liệu nào (sản phẩm, dịch vụ, blog, đơn hàng...)
- ❌ Khóa/Mở khóa tài khoản khách hàng
- ❌ Quản lý nhân viên khác
- ❌ Chỉnh sửa vai trò (role) của bất kỳ user nào

### 3. **Client chỉ được**
- ✅ Xem/Sửa/Hủy lịch hẹn **của chính mình**
- ✅ Xem/Hủy đơn hàng **của chính mình**
- ✅ Gửi feedback cho appointment **đã Completed** và **thuộc về mình**

### 4. **Bảo mật**
- Admin không thể tự xóa hoặc khóa tài khoản của chính mình
- Mọi thao tác đều cần token hợp lệ trong header: `Authorization: Bearer {token}`

---

## 🎯 **WORKFLOW THỰC TẾ**

### **Quy trình đặt lịch và feedback hoàn chỉnh:**

1. **Client đăng ký/đăng nhập**
   ```
   POST /api/register hoặc /api/login
   ```

2. **Client đặt lịch hẹn**
   ```
   POST /api/booking
   Body: {
       "staff_id": 2,
       "appointment_date": "2026-01-20 10:00:00",
       "service_ids": [1, 2]
   }
   ```

3. **Staff xác nhận lịch hẹn**
   ```
   PUT /api/appointments/{id}/status
   Body: {"status": "Confirmed"}
   ```

4. **Staff hoàn thành dịch vụ**
   ```
   PUT /api/appointments/{id}/status
   Body: {"status": "Completed"}
   ```

5. **Client gửi feedback**
   ```
   POST /api/feedbacks
   Body: {
       "appointment_id": 1,
       "rating": 5,
       "comments": "Dịch vụ tuyệt vời!"
   }
   ```

---

## 🆘 **TROUBLESHOOTING**

### ❌ **Lỗi 403 Unauthorized**
- **Nguyên nhân**: User không có quyền truy cập endpoint đó
- **Giải pháp**: Kiểm tra role của user và endpoint yêu cầu role nào

### ❌ **Lỗi "Tài khoản đã bị khóa"**
- **Nguyên nhân**: Admin đã khóa tài khoản (`is_active = false`)
- **Giải pháp**: Liên hệ Admin để mở khóa: `POST /api/users/{id}/unlock`

### ❌ **Staff không xóa được dữ liệu**
- **Nguyên nhân**: Đây là thiết kế có chủ đích - Staff chỉ được xem/thêm/sửa
- **Giải pháp**: Liên hệ Admin để thực hiện thao tác xóa

---

**📅 Cập nhật: 15/01/2026**  
**🏢 ZenStyle Salon API Documentation**
