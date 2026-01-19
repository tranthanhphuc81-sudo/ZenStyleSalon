# Cơ Chế Kiểm Tra Quá Tải Phục Vụ (Salon Capacity Check)

## Tổng Quan

Hệ thống kiểm tra quá tải của ZenStyle Salon được thiết kế để quản lý và kiểm soát số lượng khách hàng có thể được phục vụ đồng thời, đảm bảo chất lượng dịch vụ và tránh tình trạng quá tải.

## ✅ Trạng Thái Hoạt Động

**CƠ CHẾ NÀY ĐANG HOẠT ĐỘNG THỰC TẾ!**

Đã được kiểm tra và xác nhận:
- ✅ Capacity Dashboard: Hiển thị trạng thái công suất realtime
- ✅ Time Slot Check: Kiểm tra khả dụng của khung giờ cụ thể
- ✅ Booking Middleware: Chặn đặt lịch khi đầy
- ✅ Available Slots API: Liệt kê các khung giờ còn trống
- ✅ Admin Settings Management: Chỉnh sửa cấu hình capacity

## Các Thành Phần Chính

### 1. Database - Bảng `salon_settings`

Lưu trữ cấu hình capacity:

```sql
-- Các setting chính:
- max_concurrent_appointments: 8 (Số khách đồng thời tối đa)
- max_daily_appointments: 50 (Tổng lịch hẹn tối đa/ngày)
- working_hours_start: '09:00' (Giờ mở cửa)
- working_hours_end: '18:00' (Giờ đóng cửa)
- enable_capacity_check: true (Bật/tắt kiểm tra)
- capacity_warning_threshold: 50 (% cảnh báo gần đầy)
- enable_waiting_list: false (Bật danh sách chờ)
```

### 2. Model - `SalonSetting`

**File:** `app/Models/SalonSetting.php`

Quản lý settings với caching:

```php
// Lấy giá trị setting
$maxConcurrent = SalonSetting::getValue('max_concurrent_appointments', 5);

// Set giá trị setting
SalonSetting::setValue('max_concurrent_appointments', 10, 'integer');

// Lấy tất cả settings
$allSettings = SalonSetting::getAll();

// Xóa cache
SalonSetting::clearCache();
```

**Features:**
- ✅ Automatic type casting (integer, boolean, string, json, float)
- ✅ Cache 1 giờ để giảm database queries
- ✅ Default values khi setting không tồn tại

### 3. Middleware - `CheckSalonCapacity`

**File:** `app/Http/Middleware/CheckSalonCapacity.php`

Tự động kiểm tra capacity khi đặt lịch:

#### Kiểm Tra 1: Daily Capacity (Giới hạn ngày)
```php
$dailyCount = Appointment::whereDate('appointment_date', $date)
    ->whereIn('status', ['Pending', 'Confirmed'])
    ->count();

if ($dailyCount >= $maxDailyAppointments) {
    return response()->json([
        'message' => 'Salon đã đầy lịch cho ngày này',
        'error' => 'Daily capacity exceeded'
    ], 422);
}
```

#### Kiểm Tra 2: Concurrent Capacity (Giới hạn đồng thời)
```php
$concurrentCount = Appointment::where('appointment_date', '<', $endTime)
    ->where('end_time', '>', $startTime)
    ->whereIn('status', ['Pending', 'Confirmed'])
    ->count();

if ($concurrentCount >= $maxConcurrent) {
    return response()->json([
        'message' => 'Salon đã đầy tại khung giờ này',
        'error' => 'Concurrent capacity exceeded',
        'next_available_slot' => $nextSlot
    ], 422);
}
```

#### Kiểm Tra 3: Capacity Warning (Cảnh báo gần đầy)
```php
$capacityPercentage = ($concurrentCount / $maxConcurrent) * 100;

if ($capacityPercentage >= $warningThreshold) {
    // Thêm cảnh báo nhưng vẫn cho phép đặt
    $request->attributes->add([
        'capacity_warning' => [
            'message' => 'Salon gần đầy',
            'current_capacity' => '75%',
            'available_stations' => 2
        ]
    ]);
}
```

### 4. Controller - `SalonCapacityController`

**File:** `app/Http/Controllers/SalonCapacityController.php`

Cung cấp các API endpoints:

#### `GET /api/capacity/dashboard`
Xem tổng quan capacity theo ngày:
```json
{
  "date": "2026-01-18",
  "capacity_settings": {
    "max_concurrent_appointments": 8,
    "max_daily_appointments": 50,
    "working_hours": {
      "start": "09:00",
      "end": "18:00"
    }
  },
  "current_status": {
    "total_appointments_today": 0,
    "current_concurrent": 0,
    "available_daily_slots": 50,
    "daily_capacity_percentage": 0,
    "status": "low"
  },
  "appointments": [],
  "hourly_capacity": {},
  "peak_hours": []
}
```

#### `POST /api/capacity/check`
Kiểm tra khả dụng của khung giờ cụ thể:
```json
// Request
{
  "start_time": "2026-01-19 10:00:00",
  "end_time": "2026-01-19 11:00:00"
}

// Response
{
  "is_available": true,
  "capacity_info": {
    "daily": {
      "current": 1,
      "max": 50,
      "available": 49,
      "percentage": 2.0
    },
    "concurrent": {
      "current": 0,
      "max": 8,
      "available": 8,
      "percentage": 0
    }
  }
}
```

#### `GET /api/capacity/available-slots`
Lấy danh sách các khung giờ còn trống:
```json
{
  "date": "2026-01-19",
  "available_slots": [
    {
      "time": "09:00",
      "datetime": "2026-01-19 09:00:00",
      "available_stations": 8,
      "capacity_percentage": 0
    },
    {
      "time": "09:30",
      "datetime": "2026-01-19 09:30:00",
      "available_stations": 8,
      "capacity_percentage": 0
    }
  ]
}
```

#### `GET /api/capacity/settings` (Admin Only)
Xem settings hiện tại:
```json
{
  "settings": [
    {
      "id": 1,
      "key": "max_concurrent_appointments",
      "value": "8",
      "type": "integer",
      "description": "Maximum number of concurrent appointments"
    }
  ],
  "current_values": {
    "max_concurrent_appointments": 8,
    "max_daily_appointments": 50
  }
}
```

#### `PUT /api/capacity/settings` (Admin Only)
Cập nhật settings:
```json
// Request
{
  "settings": [
    {
      "key": "max_concurrent_appointments",
      "value": "10"
    },
    {
      "key": "max_daily_appointments",
      "value": "60"
    }
  ]
}
```

### 5. Routes Configuration

**File:** `routes/api.php`

```php
// PUBLIC ROUTES (Không cần đăng nhập)
Route::get('/capacity/dashboard', [SalonCapacityController::class, 'dashboard']);
Route::post('/capacity/check', [SalonCapacityController::class, 'checkCapacity']);
Route::get('/capacity/available-slots', [SalonCapacityController::class, 'getAvailableSlots']);

// PROTECTED ROUTES (Cần đăng nhập)
Route::middleware('auth:sanctum')->group(function () {
    
    // Booking với multiple middleware layers
    Route::middleware([
        'throttle:booking',           // Rate limiting
        'prevent.booking.spam',       // Spam prevention
        'check.salon.capacity'        // CAPACITY CHECK MIDDLEWARE
    ])->post('/booking', [AppointmentController::class, 'store']);
    
    // Admin only
    Route::middleware('role:Admin')->group(function () {
        Route::get('/capacity/settings', [SalonCapacityController::class, 'getSettings']);
        Route::put('/capacity/settings', [SalonCapacityController::class, 'updateSettings']);
    });
});
```

### 6. Frontend - Admin Dashboard Settings

**File:** `frontend/src/pages/Dashboard/AdminDashboard.jsx`

Admin có thể chỉnh sửa capacity settings qua giao diện:

```jsx
// Tab Settings trong Admin Dashboard
<button onClick={() => setActiveTab('settings')}>
  <Settings size={18} />
  <span>Settings</span>
</button>

// Form chỉnh sửa settings
{activeTab === 'settings' && (
  <form onSubmit={handleUpdateSettings}>
    {salonSettings.map((setting) => (
      <div>
        <label>{setting.key}</label>
        <input
          type={setting.type === 'integer' ? 'number' : 'text'}
          value={settingsValues[setting.key]}
          onChange={(e) => setSettingsValues({
            ...settingsValues,
            [setting.key]: e.target.value
          })}
        />
      </div>
    ))}
    <button type="submit">Save Settings</button>
  </form>
)}
```

**Service:** `frontend/src/services/dataService.js`

```javascript
export const settingsService = {
  // Lấy settings
  getSettings: async () => {
    const response = await api.get('/capacity/settings')
    return response.data
  },

  // Cập nhật settings
  updateSettings: async (settings) => {
    const response = await api.put('/capacity/settings', { settings })
    return response.data
  },

  // Lấy capacity dashboard
  getCapacityDashboard: async (date = null) => {
    const params = date ? { date } : {}
    const response = await api.get('/capacity/dashboard', { params })
    return response.data
  }
}
```

## Quy Trình Hoạt Động

### Khi Khách Hàng Đặt Lịch:

1. **User chọn ngày giờ** trên booking form
2. **Frontend gọi API** `POST /api/booking` với appointment_date
3. **Middleware CheckSalonCapacity** tự động chạy:
   - Kiểm tra `enable_capacity_check` setting (có bật không?)
   - Tính toán end_time dựa trên duration của services
   - CHECK 1: Đếm appointments trong ngày → So sánh với `max_daily_appointments`
   - CHECK 2: Đếm concurrent appointments → So sánh với `max_concurrent_appointments`
   - CHECK 3: Tính % capacity → Cảnh báo nếu >= `capacity_warning_threshold`
4. **Nếu vượt quá:**
   - Trả về HTTP 422 với thông báo lỗi
   - Gợi ý khung giờ tiếp theo còn trống
   - Frontend hiển thị thông báo cho user
5. **Nếu OK:**
   - Request đi tiếp đến AppointmentController
   - Appointment được tạo
   - Trả về HTTP 201 với appointment data

### Khi Admin Cần Xem/Chỉnh Sửa:

1. **Admin login** vào dashboard
2. **Click tab "Settings"**
3. **System fetch settings** qua `GET /api/capacity/settings`
4. **Admin chỉnh sửa** các giá trị (max concurrent, max daily, etc.)
5. **Click "Save Settings"**
6. **Frontend gọi** `PUT /api/capacity/settings`
7. **Backend cập nhật** database và clear cache
8. **Settings mới** có hiệu lực ngay lập tức

## Test Cases Đã Verify

### Test 1: ✅ Capacity Dashboard
```bash
curl http://127.0.0.1:8000/api/capacity/dashboard
# Trả về: thống kê capacity realtime
```

### Test 2: ✅ Check Time Slot
```bash
curl -X POST http://127.0.0.1:8000/api/capacity/check \
  -H "Content-Type: application/json" \
  -d '{"start_time":"2026-01-19 10:00:00","end_time":"2026-01-19 11:00:00"}'
# Trả về: is_available: true/false + capacity info
```

### Test 3: ✅ Booking với Middleware
```bash
curl -X POST http://127.0.0.1:8000/api/booking \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" \
  -d '{"appointment_date":"2026-01-19 14:00:00","service_ids":[1]}'
# Middleware tự động check capacity
```

### Test 4: ✅ Available Slots
```bash
curl http://127.0.0.1:8000/api/capacity/available-slots?date=2026-01-19
# Trả về: danh sách các slot còn trống
```

### Test 5: ✅ Admin Update Settings
```bash
curl -X PUT http://127.0.0.1:8000/api/capacity/settings \
  -H "Authorization: Bearer <admin_token>" \
  -H "Content-Type: application/json" \
  -d '{"settings":[{"key":"max_concurrent_appointments","value":"10"}]}'
# Settings được cập nhật
```

## Các Tình Huống Thực Tế

### Tình Huống 1: Salon Nhỏ (5 ghế)
```
max_concurrent_appointments = 5
max_daily_appointments = 40
working_hours: 09:00 - 18:00
```
→ Có thể phục vụ tối đa 5 khách cùng lúc, tối đa 40 lượt/ngày

### Tình Huống 2: Salon Lớn (10 ghế)
```
max_concurrent_appointments = 10
max_daily_appointments = 80
working_hours: 08:00 - 20:00
```
→ Phục vụ nhiều khách hơn, giờ làm việc dài hơn

### Tình Huống 3: Ngày Cao Điểm
Admin có thể tạm thời tăng capacity:
```
Chuyển từ max_daily = 40 → 50
Chuyển từ warning_threshold = 80% → 90%
```

### Tình Huống 4: Bảo Trì
Admin có thể giảm capacity hoặc tắt booking:
```
enable_capacity_check = false  (tắt hẳn)
hoặc
max_concurrent_appointments = 0  (không cho đặt)
```

## Lợi Ích

1. **Tự động hóa**: Middleware tự động chặn, không cần check thủ công
2. **Realtime**: Cập nhật capacity theo từng booking
3. **Flexible**: Admin chỉnh được mọi thông số
4. **User-friendly**: Gợi ý slot khác khi đầy
5. **Performance**: Cache settings, giảm DB queries
6. **Scalable**: Dễ thêm logic mới (waiting list, priority booking, etc.)

## Kết Luận

✅ **Cơ chế capacity check ĐANG HOẠT ĐỘNG ĐẦY ĐỦ và THỰC TẾ**

- Database có đầy đủ settings
- Middleware đã được mount vào booking route
- API endpoints hoạt động chính xác
- Admin dashboard có UI chỉnh sửa settings
- Đã test và verify tất cả tính năng

Hệ thống này đảm bảo salon không bao giờ bị quá tải, khách hàng luôn được phục vụ tốt nhất!
