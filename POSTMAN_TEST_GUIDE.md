# 📱 HƯỚNG DẪN TEST API BOOKING BẰNG POSTMAN

## 🎯 MỤC TIÊU
Kiểm tra các chức năng của API đặt lịch hẹn:
- ✅ Đặt lịch thành công
- ✅ Kiểm tra xung đột thời gian (trùng giờ)
- ✅ Tính toán thời gian tự động
- ✅ Giới hạn số lượng đặt lịch
- ✅ Validate dữ liệu đầu vào

---

## 📋 CHUẨN BỊ

### 1️⃣ Kiểm tra Database
Mở **phpMyAdmin** tại: `http://localhost/phpmyadmin`

Chọn database: `zenstyle_db`

Kiểm tra các bảng có dữ liệu:

**Bảng `users`:**
| user_id | username | email | role | is_active |
|---------|----------|-------|------|-----------|
| 1 | client_test | client@test.com | Client | 1 |
| 2 | stylist_anna | anna@zenstyle.com | Stylist | 1 |

**Bảng `services`:**
| service_id | service_name | price | duration_minutes | category |
|------------|--------------|-------|-----------------|----------|
| 1 | Cắt tóc nam cơ bản | 100000.00 | 60 | Hair |
| 2 | Uốn tóc nữ | 500000.00 | 120 | Hair |
| 3 | Nhuộm tóc | 800000.00 | 180 | Hair |

### 2️⃣ Khởi động Laravel Server
Mở terminal và chạy:
```bash
cd d:\XAMPP\htdocs\ZenStyleSalon
php artisan serve
```

Đảm bảo server chạy tại: `http://127.0.0.1:8000`

### 3️⃣ Cài đặt Postman
Tải về tại: https://www.postman.com/downloads/

---

## 🧪 CÁC TEST CASE

### ✅ TEST CASE 1: ĐẶT LỊCH THÀNH CÔNG (Lần đầu tiên)

#### Mô tả:
Khách hàng đặt lịch cắt tóc vào ngày 15/01/2026 lúc 09:00 với stylist Anna

#### Các bước thực hiện:

**Bước 1:** Mở Postman và tạo Request mới

**Bước 2:** Cấu hình Request:
- **Method:** `POST`
- **URL:** `http://127.0.0.1:8000/api/booking`

**Bước 3:** Chuyển sang tab **Headers**
- Key: `Content-Type`, Value: `application/json`
- Key: `Accept`, Value: `application/json` ⚠️ **QUAN TRỌNG** (Để nhận JSON response)

**Bước 4:** Chuyển sang tab **Body**
- Chọn: `raw`
- Chọn type: `JSON`

**Bước 5:** Nhập nội dung:
```json
        {
            "staff_id": 2,
            "appointment_date": "2026-01-15 09:00:00",
            "service_ids": [1],
            "notes": "Cắt tóc kiểu ZenStyle"
        }
```

**Bước 6:** Click nút **Send**

#### ✅ Kết quả mong đợi:

**Status Code:** `201 Created` (hiển thị màu xanh lá)

**Response Body:**
```json
{
    "message": "Booking successful!",
    "data": {
        "client_id": 1,
        "staff_id": 2,
        "appointment_date": "2026-01-15T09:00:00.000000Z",
        "end_time": "2026-01-15T10:00:00.000000Z",
        "total_amount": "100000.00",
        "status": "Pending",
        "notes": "Cắt tóc kiểu ZenStyle",
        "updated_at": "2026-01-12T16:30:00.000000Z",
        "created_at": "2026-01-12T16:30:00.000000Z",
        "appointment_id": 1
    }
}
```

#### 📝 Giải thích:
- `appointment_date`: 09:00:00 (giờ bắt đầu)
- `end_time`: 10:00:00 (tự động tính = 09:00 + 60 phút)
- `total_amount`: 100,000 VNĐ (giá của service ID=1)
- `status`: Pending (chờ xác nhận)

#### 📸 Chụp màn hình:
- Chụp toàn bộ màn hình Postman hiển thị Status 201 và Response JSON

---

### ❌ TEST CASE 2: LỖI TRÙNG GIỜ (Kiểm tra xung đột thời gian)

#### Mô tả:
Gửi lại request giống hệt lần 1 để kiểm tra logic phát hiện trùng lịch

#### Các bước thực hiện:

**Bước 1:** GIỮ NGUYÊN request ở Test Case 1

**Bước 2:** Click nút **Send** một lần nữa (không thay đổi gì cả)

#### ✅ Kết quả mong đợi:

**Status Code:** `422 Unprocessable Entity` (màu vàng/cam)

**Response Body:**
```json
{
    "message": "The selected stylist is busy at this time."
}
```

#### 📝 Giải thích:
- Stylist ID=2 đã có lịch từ 09:00 đến 10:00
- Hệ thống phát hiện xung đột thời gian
- Request bị từ chối để tránh double booking

#### 📸 Chụp màn hình:
- Chụp Status 422 và message lỗi

---

### ✅ TEST CASE 3: ĐẶT LỊCH KHÁC GIỜ (Thành công)

#### Mô tả:
Đặt lịch cùng stylist nhưng khác giờ (không xung đột)

#### Các bước thực hiện:

**Bước 1:** Thay đổi `appointment_date` trong request:
```json
{
    "staff_id": 2,
    "appointment_date": "2026-01-15 14:00:00",
    "service_ids": [1],
    "notes": "Lịch chiều - khách VIP"
}
```

**Bước 2:** Click **Send**

#### ✅ Kết quả mong đợi:

**Status Code:** `201 Created`

**Response:**
```json
{
    "message": "Booking successful!",
    "data": {
        "appointment_date": "2026-01-15T14:00:00.000000Z",
        "end_time": "2026-01-15T15:00:00.000000Z",
        "appointment_id": 2
    }
}
```

#### 📝 Giải thích:
- Giờ mới (14:00-15:00) không trùng với lịch cũ (09:00-10:00)
- Đặt lịch thành công

---

### ✅ TEST CASE 4: ĐẶT NHIỀU DỊCH VỤ (Tính tổng thời gian)

#### Mô tả:
Kiểm tra tính năng tự động tính thời gian khi đặt nhiều dịch vụ

#### Các bước thực hiện:

**Request:**
```json
{
    "staff_id": 2,
    "appointment_date": "2026-01-16 10:00:00",
    "service_ids": [1, 2, 3],
    "notes": "Combo full service: Cắt + Uốn + Nhuộm"
}
```

**Click Send**

#### ✅ Kết quả mong đợi:

**Status Code:** `201 Created`

**Response:**
```json
{
    "message": "Booking successful!",
    "data": {
        "appointment_date": "2026-01-16T10:00:00.000000Z",
        "end_time": "2026-01-16T16:00:00.000000Z",
        "total_amount": "1400000.00",
        "appointment_id": 3
    }
}
```

#### 📝 Giải thích:
**Tính toán thời gian:**
- Service 1 (Cắt tóc): 60 phút
- Service 2 (Uốn tóc): 120 phút  
- Service 3 (Nhuộm tóc): 180 phút
- **Tổng:** 360 phút = 6 giờ
- **Kết quả:** 10:00 → 16:00 ✅

**Tính toán giá:**
- Service 1: 100,000 VNĐ
- Service 2: 500,000 VNĐ
- Service 3: 800,000 VNĐ
- **Tổng:** 1,400,000 VNĐ ✅

---

### ❌ TEST CASE 5: LỖI VALIDATION (Thiếu thông tin)

#### Mô tả:
Kiểm tra validate khi không gửi đủ thông tin bắt buộc

#### Test 5.1: Thiếu staff_id

**Request:**
```json
{
    "appointment_date": "2026-01-17 10:00:00",
    "service_ids": [1]
}
```

**Kết quả mong đợi:**
```json
{
    "message": "The staff id field is required.",
    "errors": {
        "staff_id": ["The staff id field is required."]
    }
}
```
**Status:** `422`

#### Test 5.2: Giờ đặt trong quá khứ

**Request:**
```json
{
    "staff_id": 2,
    "appointment_date": "2025-12-31 10:00:00",
    "service_ids": [1]
}
```

**Kết quả mong đợi:**
```json
{
    "message": "The appointment date field must be a date after now.",
    "errors": {
        "appointment_date": ["The appointment date field must be a date after now."]
    }
}
```
**Status:** `422`

#### Test 5.3: Service không tồn tại

**Request:**
```json
{
    "staff_id": 2,
    "appointment_date": "2026-01-17 10:00:00",
    "service_ids": [999]
}
```

**Kết quả mong đợi:**
```json
{
    "message": "The selected service_ids.0 is invalid.",
    "errors": {
        "service_ids.0": ["The selected service_ids.0 is invalid."]
    }
}
```
**Status:** `422`

---

### ❌ TEST CASE 6: GIỚI HẠN SỐ LƯỢNG ĐẶT LỊCH

#### Mô tả:
Kiểm tra rule: Mỗi user chỉ được có tối đa 3 lịch hẹn đang Pending/Confirmed

#### Các bước thực hiện:

**Bước 1:** Đặt thêm 2 lịch nữa (để tổng = 3 lịch active)

**Lịch thứ 2:**
```json
{
    "staff_id": 2,
    "appointment_date": "2026-01-18 10:00:00",
    "service_ids": [1]
}
```

**Lịch thứ 3:**
```json
{
    "staff_id": 2,
    "appointment_date": "2026-01-19 10:00:00",
    "service_ids": [1]
}
```

**Bước 2:** Thử đặt lịch thứ 4:
```json
{
    "staff_id": 2,
    "appointment_date": "2026-01-20 10:00:00",
    "service_ids": [1],
    "notes": "Lịch thứ 4 - PHẢI BỊ TỪ CHỐI"
}
```

#### ✅ Kết quả mong đợi:

**Status Code:** `422`

**Response:**
```json
{
    "message": "Limit reached: You have 3 active bookings."
}
```

#### 📝 Giải thích:
- Hệ thống đếm số lịch có status = Pending hoặc Confirmed
- Nếu đã có 3 lịch → Từ chối đặt thêm
- Mục đích: Tránh spam và quản lý tài nguyên

---

## 📊 KIỂM TRA DATABASE

### Sau khi test, vào phpMyAdmin kiểm tra:

**Bảng `appointments`:**
```sql
SELECT 
    appointment_id,
    client_id,
    staff_id,
    appointment_date,
    end_time,
    status,
    total_amount
FROM appointments
ORDER BY appointment_id;
```

**Bảng `appointment_details`:**
```sql
SELECT 
    ad.detail_id,
    ad.appointment_id,
    s.service_name,
    ad.price_at_booking
FROM appointment_details ad
JOIN services s ON ad.service_id = s.service_id
ORDER BY ad.appointment_id;
```

---

## 📸 CHỤP MÀN HÌNH CHO BÁO CÁO

### Screenshot cần có:

1. **Test Case 1 - Thành công:**
   - Status 201
   - Response JSON đầy đủ

2. **Test Case 2 - Lỗi trùng giờ:**
   - Status 422
   - Message "stylist is busy"

3. **Test Case 4 - Nhiều dịch vụ:**
   - Hiển thị end_time tự động tính
   - total_amount = tổng giá các service

4. **Database - Bảng appointments:**
   - Chụp dữ liệu trong phpMyAdmin

5. **Database - Bảng appointment_details:**
   - Chụp chi tiết các dịch vụ đã đặt

---

## 🔧 XỬ LÝ LỖI THƯỜNG GẶP

### Lỗi: "Connection refused"
**Nguyên nhân:** Server chưa chạy
**Giải pháp:**
```bash
cd d:\XAMPP\htdocs\ZenStyleSalon
php artisan serve
```

### Lỗi: "SQLSTATE[HY000]"
**Nguyên nhân:** MySQL chưa chạy hoặc config sai
**Giải pháp:**
1. Mở XAMPP Control Panel
2. Start MySQL
3. Kiểm tra file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zenstyle_db
DB_USERNAME=root
DB_PASSWORD=
```

### Lỗi: "Target class [AppointmentController] does not exist"
**Giải pháp:**
```bash
composer dump-autoload
```

### Lỗi: Validation trả về status 200 thay vì 422
**Nguyên nhân:** Thiếu header `Accept: application/json`
**Giải pháp:**
1. Vào tab **Headers** trong Postman
2. Thêm header: `Accept` = `application/json`
3. Hoặc restart server sau khi đã thêm middleware:
```bash
php artisan serve
```

### Lỗi: "The staff id must exist in users table"
**Nguyên nhân:** Dữ liệu chưa được import
**Giải pháp:**
```bash
Get-Content database\test_data.sql | d:\XAMPP\mysql\bin\mysql -u root zenstyle_db
```

---

## 🎯 CHECKLIST ĐỂ NỘP BÁO CÁO

- [ ] Test Case 1: Đặt lịch thành công (Screenshot)
- [ ] Test Case 2: Lỗi trùng giờ (Screenshot)
- [ ] Test Case 3: Đặt lịch khác giờ (Screenshot)
- [ ] Test Case 4: Nhiều dịch vụ (Screenshot)
- [ ] Test Case 5: Validation errors (Screenshot)
- [ ] Test Case 6: Giới hạn số lượng (Screenshot)
- [ ] Database appointments (Screenshot phpMyAdmin)
- [ ] Database appointment_details (Screenshot phpMyAdmin)
- [ ] Code AppointmentController.php (Đính kèm)
- [ ] Code Migration file (Đính kèm)

---

## 📌 GHI CHÚ

- **Múi giờ:** Tất cả thời gian theo UTC, hiển thị có thêm "Z" ở cuối
- **Format ngày:** `YYYY-MM-DD HH:MM:SS`
- **Client ID mặc định:** 1 (do chưa có Authentication)
- **Xóa dữ liệu test:**
```sql
TRUNCATE TABLE appointment_details;
TRUNCATE TABLE appointments;
```

---

## 📞 HỖ TRỢ

Nếu gặp vấn đề, kiểm tra:
1. File log: `storage/logs/laravel.log`
2. Response tab trong Postman
3. MySQL error log trong XAMPP

**Chúc bạn test thành công! 🎉**
