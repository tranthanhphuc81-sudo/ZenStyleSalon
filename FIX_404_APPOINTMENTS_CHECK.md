# 🔧 FIX LỖI 404: Route api/appointments/check not found

## ✅ ĐÃ SỬA XONG!

### Vấn đề ban đầu:
```
POST /api/appointments/check?date=2026-01-20&staff_id=5
Response: 404 Not Found
Message: "The route api/appointments/check could not be found."
```

### Nguyên nhân:
Route này **CHƯA TỒN TẠI** trong hệ thống. Đây là endpoint để kiểm tra lịch trống của stylist.

### Đã sửa:
1. ✅ Thêm method `checkAvailability()` vào AppointmentController
2. ✅ Thêm route `/api/appointments/check` vào routes/api.php
3. ✅ Clear route cache

---

## 🧪 CÁCH TEST TRONG POSTMAN

### **Endpoint: Check Staff Availability**

```
POST http://localhost:8000/api/appointments/check
```

**Query Parameters:**
| Key | Value | Description |
|-----|-------|-------------|
| date | 2026-01-20 | Ngày cần check (format: YYYY-MM-DD) |
| staff_id | 2 | ID của stylist (2 = Kim Stylist) |

**Headers:**
```
Accept: application/json
Content-Type: application/json
```

**⚠️ LƯU Ý:**
- Endpoint này là **PUBLIC** - không cần token
- Dùng để check lịch trống TRƯỚC KHI đặt appointment
- staff_id phải là Stylist hoặc Admin (không phải Client)

---

## 📊 RESPONSE MẪU

### **Success Response (200 OK):**

```json
{
    "date": "2026-01-20",
    "staff": {
        "id": 2,
        "name": "Kim Stylist",
        "role": "Stylist"
    },
    "working_hours": {
        "start": "09:00",
        "end": "18:00"
    },
    "busy_slots": [
        {
            "start": "10:00",
            "end": "11:30",
            "appointment_id": 1
        },
        {
            "start": "14:00",
            "end": "16:00",
            "appointment_id": 2
        }
    ],
    "statistics": {
        "total_appointments": 2,
        "total_minutes": 540,
        "busy_minutes": 210,
        "available_minutes": 330,
        "availability_percentage": 61.11
    },
    "is_available": true
}
```

### **Giải thích:**
- `working_hours`: Giờ làm việc (9:00 - 18:00)
- `busy_slots`: Các khung giờ đã bận
- `statistics.available_minutes`: Số phút còn trống
- `is_available`: `true` nếu còn slot trống

---

## ❌ CÁC LỖI CÓ THỂ GẶP

### **Lỗi 404: Staff không tồn tại**
```json
{
    "message": "Invalid staff member"
}
```
**Nguyên nhân:** 
- `staff_id` không tồn tại trong database
- Hoặc user có role là "Client" (chỉ Stylist/Admin mới có lịch làm việc)

**Fix:** Dùng staff_id = 2 (Kim Stylist) hoặc staff_id = 1 (Admin)

---

### **Lỗi 422: Validation Failed**
```json
{
    "message": "The date field is required.",
    "errors": {
        "date": ["The date field is required."]
    }
}
```
**Nguyên nhân:** Thiếu query parameter `date` hoặc `staff_id`

**Fix:** Thêm đầy đủ 2 params vào URL hoặc Query Params tab

---

## 🎯 WORKFLOW ĐẶT LỊCH HOÀN CHỈNH

### **Bước 1: Check Availability (PUBLIC)**
```
POST /api/appointments/check?date=2026-01-20&staff_id=2
```
→ Xem stylist có slot trống không

### **Bước 2: Login Client**
```
POST /api/login
Body: {"email": "client@test.com", "password": "password123"}
```
→ Lấy token

### **Bước 3: Book Appointment (CLIENT)**
```
POST /api/booking
Headers: Authorization: Bearer {token}
Body: {
    "staff_id": 2,
    "appointment_date": "2026-01-20 10:00:00",
    "service_ids": [1, 2]
}
```
→ Đặt lịch

---

## 📋 DANH SÁCH STAFF CÓ SẴN

Từ database seeder:

| ID | Name | Email | Role | Password |
|----|------|-------|------|----------|
| 1 | Admin | admin@zenstyle.com | Admin | password123 |
| 2 | Kim Stylist | kim@zenstyle.com | Stylist | password123 |

**Chỉ ID 1 và 2 mới có lịch làm việc!**

---

## 🔧 TROUBLESHOOTING

### Nếu vẫn lỗi 404:

1. **Clear route cache:**
```bash
php artisan route:clear
```

2. **Verify route exists:**
```bash
php artisan route:list | findstr appointments
```

Kết quả phải có:
```
POST    api/appointments/check ........ AppointmentController@checkAvailability
```

3. **Restart server:**
   - Tắt terminal chạy `php artisan serve`
   - Chạy lại: `php artisan serve`

---

## 💡 TIPS

### Kiểm tra nhiều ngày:
```
GET /api/appointments/check?date=2026-01-20&staff_id=2  (Thứ 2)
GET /api/appointments/check?date=2026-01-21&staff_id=2  (Thứ 3)
GET /api/appointments/check?date=2026-01-22&staff_id=2  (Thứ 4)
```

### Check nhiều stylist:
```
GET /api/appointments/check?date=2026-01-20&staff_id=1  (Admin)
GET /api/appointments/check?date=2026-01-20&staff_id=2  (Kim)
```

---

## 🚀 NEXT STEPS

Sau khi check availability thành công:
1. ✅ Endpoint đã hoạt động
2. 📅 Chọn slot trống phù hợp
3. 🔐 Login client để lấy token
4. 📝 POST /api/booking để đặt lịch

---

**Status:** ✅ Fixed  
**Endpoint:** `POST /api/appointments/check`  
**Last Updated:** 2026-01-15
