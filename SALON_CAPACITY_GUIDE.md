# SALON CAPACITY MANAGEMENT SYSTEM

## Tổng Quan

Hệ thống quản lý giới hạn phục vụ của ZenStyle Salon, giúp kiểm soát số lượng khách hàng để đảm bảo chất lượng dịch vụ và tránh quá tải.

---

## 🏢 Các Giới Hạn Phục Vụ

### 1. **Concurrent Appointments (Giới hạn đồng thời)**
- **Định nghĩa**: Số lượng khách tối đa có thể phục vụ cùng một lúc
- **Mặc định**: 5 khách (5 ghế/vị trí phục vụ)
- **Lý do**: Giới hạn bởi số lượng ghế, nhân viên, và không gian vật lý

### 2. **Daily Appointments (Giới hạn hàng ngày)**
- **Định nghĩa**: Tổng số lịch hẹn tối đa trong một ngày
- **Mặc định**: 30 lịch hẹn/ngày
- **Lý do**: Đảm bảo chất lượng dịch vụ và không làm việc quá tải

### 3. **Working Hours (Giờ làm việc)**
- **Mặc định**: 09:00 - 18:00 (9 giờ/ngày)
- **Có thể điều chỉnh** theo từng ngày hoặc sự kiện đặc biệt

### 4. **Capacity Warning Threshold**
- **Mặc định**: 80%
- **Mục đích**: Cảnh báo khi gần đạt giới hạn

---

## 📊 Database Schema

### Bảng: `salon_settings`

| Cột | Kiểu | Mô tả |
|-----|------|-------|
| id | BIGINT | Primary key |
| key | VARCHAR | Tên setting (unique) |
| value | TEXT | Giá trị setting |
| type | VARCHAR | Kiểu dữ liệu: integer, boolean, string, json |
| description | TEXT | Mô tả chức năng |
| created_at | TIMESTAMP | Thời gian tạo |
| updated_at | TIMESTAMP | Thời gian cập nhật |

### Default Settings:

```php
'max_concurrent_appointments' => 5     // Tối đa 5 khách cùng lúc
'max_daily_appointments' => 30         // Tối đa 30 lịch hẹn/ngày
'working_hours_start' => '09:00'       // Mở cửa 9:00
'working_hours_end' => '18:00'         // Đóng cửa 18:00
'enable_capacity_check' => true        // Bật kiểm tra capacity
'capacity_warning_threshold' => 80     // Cảnh báo ở 80%
'enable_waiting_list' => false         // Tắt waiting list (có thể bật sau)
```

---

## 🔧 Kiến Trúc Hệ Thống

### Files Created:

1. **Migration**: `2026_01_17_000000_create_salon_settings_table.php`
2. **Model**: `app/Models/SalonSetting.php`
3. **Middleware**: `app/Http/Middleware/CheckSalonCapacity.php`
4. **Controller**: `app/Http/Controllers/SalonCapacityController.php`
5. **Routes**: Đã cập nhật `routes/api.php`

### Middleware Flow:

```
Request → Rate Limiting → Spam Prevention → Salon Capacity → Controller
```

---

## 🛡️ Middleware: CheckSalonCapacity

### Kiểm tra 1: Daily Capacity
```php
// Kiểm tra tổng số lịch hẹn trong ngày
if ($dailyCount >= $maxDailyAppointments) {
    return 422 error;
}
```

**Response khi vượt quá:**
```json
{
  "message": "The salon is fully booked for this day. Maximum daily appointments (30) reached.",
  "error": "Daily capacity exceeded",
  "capacity_info": {
    "current_bookings": 30,
    "max_allowed": 30,
    "available_slots": 0
  },
  "suggestion": "Please choose another date or contact us for waiting list.",
  "date": "2026-01-20"
}
```

### Kiểm tra 2: Concurrent Capacity
```php
// Kiểm tra số lượng khách cùng thời điểm
$concurrentCount = Appointment::where('appointment_date', '<', $endTime)
    ->where('end_time', '>', $startTime)
    ->whereIn('status', ['Pending', 'Confirmed'])
    ->count();
```

**Response khi vượt quá:**
```json
{
  "message": "The salon is at full capacity for this time slot. All 5 service stations are occupied.",
  "error": "Concurrent capacity exceeded",
  "capacity_info": {
    "current_concurrent": 5,
    "max_capacity": 5,
    "available_stations": 0
  },
  "next_available_slot": {
    "date": "2026-01-20",
    "time": "14:00",
    "datetime": "2026-01-20 14:00:00",
    "available_stations": 2
  },
  "suggestion": "Please choose another time or we can add you to the waiting list."
}
```

### Kiểm tra 3: Capacity Warning
Khi đạt 80% capacity, hệ thống thêm warning (nhưng vẫn cho phép booking):

```json
{
  "message": "Booking successful!",
  "data": {...},
  "capacity_warning": {
    "message": "Salon is near capacity",
    "current_capacity": "85.5%",
    "available_stations": 1
  }
}
```

---

## 📡 API Endpoints

### 1. Capacity Dashboard (Public)
```
GET /api/capacity/dashboard?date=2026-01-20
```

**Response:**
```json
{
  "date": "2026-01-20",
  "capacity_settings": {
    "max_concurrent_appointments": 5,
    "max_daily_appointments": 30,
    "working_hours": {
      "start": "09:00",
      "end": "18:00"
    }
  },
  "current_status": {
    "total_appointments_today": 18,
    "current_concurrent": 3,
    "available_daily_slots": 12,
    "daily_capacity_percentage": 60,
    "status": "moderate"
  },
  "appointments": [...],
  "hourly_capacity": [
    {
      "hour": "09:00",
      "appointments": 2,
      "capacity_percentage": 40,
      "available": 3
    },
    ...
  ],
  "peak_hours": {
    "14:00": 5,
    "15:00": 4,
    "10:00": 3
  },
  "recommendations": [...]
}
```

### 2. Check Capacity for Time Slot (Public)
```
POST /api/capacity/check
Content-Type: application/json

{
  "start_time": "2026-01-20 14:00:00",
  "end_time": "2026-01-20 15:30:00"
}
```

**Response:**
```json
{
  "is_available": true,
  "capacity_info": {
    "daily": {
      "current": 18,
      "max": 30,
      "available": 12,
      "percentage": 60
    },
    "concurrent": {
      "current": 3,
      "max": 5,
      "available": 2,
      "percentage": 60
    }
  },
  "time_slot": {
    "start": "2026-01-20 14:00:00",
    "end": "2026-01-20 15:30:00"
  }
}
```

### 3. Get Available Time Slots (Public)
```
GET /api/capacity/available-slots?date=2026-01-20&duration=60
```

**Response:**
```json
{
  "date": "2026-01-20",
  "duration": 60,
  "total_available_slots": 12,
  "slots": [
    {
      "start_time": "09:00",
      "end_time": "10:00",
      "datetime": "2026-01-20 09:00:00",
      "available_stations": 4,
      "capacity_percentage": 20,
      "status": "available"
    },
    {
      "start_time": "09:30",
      "end_time": "10:30",
      "datetime": "2026-01-20 09:30:00",
      "available_stations": 3,
      "capacity_percentage": 40,
      "status": "available"
    },
    ...
  ]
}
```

### 4. Get Settings (Admin Only)
```
GET /api/capacity/settings
Authorization: Bearer {token}
```

### 5. Update Settings (Admin Only)
```
PUT /api/capacity/settings
Authorization: Bearer {token}
Content-Type: application/json

{
  "settings": [
    {
      "key": "max_concurrent_appointments",
      "value": "8"
    },
    {
      "key": "max_daily_appointments",
      "value": "40"
    }
  ]
}
```

---

## 🎯 Use Cases

### Use Case 1: Client Đặt Lịch
1. Client chọn ngày và giờ
2. Frontend gọi `/api/capacity/available-slots` để hiển thị khung giờ trống
3. Client chọn khung giờ → Frontend gọi `/api/capacity/check` để xác nhận
4. Client submit booking → Middleware kiểm tra capacity
5. Nếu OK → Tạo appointment
6. Nếu full → Trả về lỗi + đề xuất khung giờ khác

### Use Case 2: Admin Xem Dashboard
1. Admin vào trang quản lý
2. Gọi `/api/capacity/dashboard` để xem tổng quan
3. Hiển thị:
   - Biểu đồ theo giờ
   - Tỷ lệ lấp đầy
   - Giờ cao điểm
   - Recommendations

### Use Case 3: Điều Chỉnh Capacity
1. Admin vào Settings
2. Gọi `/api/capacity/settings` để xem cấu hình hiện tại
3. Admin thay đổi (VD: tăng từ 5 lên 8 ghế)
4. PUT `/api/capacity/settings`
5. Hệ thống cập nhật và clear cache

---

## 🧪 Testing

### Setup Migration
```bash
php artisan migrate
```

### Test 1: Check Daily Limit
```bash
# Đặt 30 lịch hẹn trong cùng ngày
# Lần thứ 31 sẽ bị từ chối
```

### Test 2: Check Concurrent Limit
```bash
# Đặt 5 lịch hẹn cùng giờ (VD: 14:00-15:00)
# Lần thứ 6 sẽ bị từ chối
```

### Test 3: Capacity Warning
```bash
# Đặt lịch khi đã có 4/5 slots (80%)
# Response sẽ có capacity_warning
```

### Test 4: Available Slots
```bash
curl http://localhost/api/capacity/available-slots?date=2026-01-20&duration=60
```

### Test 5: Update Settings
```bash
curl -X PUT http://localhost/api/capacity/settings \
  -H "Authorization: Bearer {admin-token}" \
  -H "Content-Type: application/json" \
  -d '{
    "settings": [
      {"key": "max_concurrent_appointments", "value": "10"}
    ]
  }'
```

---

## ⚙️ Configuration

### Tùy Chỉnh Giới Hạn

#### Option 1: Qua Database (Recommended)
Sử dụng API endpoint hoặc trực tiếp update database:

```sql
UPDATE salon_settings 
SET value = '10' 
WHERE key = 'max_concurrent_appointments';
```

#### Option 2: Qua Admin Panel
Sử dụng endpoint `/api/capacity/settings`

#### Option 3: Tạm Tắt Capacity Check
```sql
UPDATE salon_settings 
SET value = 'false' 
WHERE key = 'enable_capacity_check';
```

### Cache Management

Model `SalonSetting` sử dụng cache để tăng performance:

```php
// Clear cache khi update settings
SalonSetting::clearCache();

// Hoặc clear thủ công
Cache::forget('salon_settings_all');
Cache::forget('salon_setting_max_concurrent_appointments');
```

---

## 📈 Recommendations

### 1. Tích hợp Frontend
```javascript
// Check available slots khi user chọn ngày
async function getAvailableSlots(date) {
  const response = await fetch(`/api/capacity/available-slots?date=${date}`);
  const data = await response.json();
  
  // Hiển thị chỉ những slot available
  displayTimeSlots(data.slots.filter(s => s.status === 'available'));
}
```

### 2. Real-time Capacity Display
Hiển thị badge trạng thái:
- 🟢 **Available** (< 60%)
- 🟡 **Limited** (60-80%)
- 🔴 **Full** (> 80%)

### 3. Waiting List (Future Feature)
Khi enable `enable_waiting_list`:
- Cho phép client đăng ký waiting list
- Tự động thông báo khi có slot trống

### 4. Dynamic Pricing (Future)
Giá có thể thay đổi theo capacity:
- Giờ vắng: Giảm giá 10%
- Giờ cao điểm: Giữ nguyên giá

---

## 🚨 Error Codes & Messages

| Status | Error | Reason |
|--------|-------|--------|
| 422 | Daily capacity exceeded | Vượt quá số lịch hẹn/ngày |
| 422 | Concurrent capacity exceeded | Không còn ghế trống |
| 200 + warning | Near capacity | Gần đạt giới hạn (cảnh báo) |

---

## 🔄 Migration Rollback

Nếu cần gỡ bỏ:

```bash
php artisan migrate:rollback --step=1
```

Xóa thủ công:
1. Delete middleware `CheckSalonCapacity.php`
2. Xóa controller `SalonCapacityController.php`
3. Xóa model `SalonSetting.php`
4. Xóa routes capacity
5. Xóa middleware alias trong `bootstrap/app.php`

---

## 📊 Performance Notes

- **Cache**: Settings được cache 1 giờ (3600s)
- **Database Queries**: Tối ưu với indexes
- **Response Time**: < 100ms cho capacity check

---

## 🎯 Roadmap

- [ ] Waiting list system
- [ ] Email notifications khi có slot trống
- [ ] Automatic overbooking management
- [ ] Capacity forecasting (ML)
- [ ] Multi-location support

---

**Version**: 1.0  
**Ngày tạo**: 17/01/2026  
**Tác giả**: ZenStyle Development Team
