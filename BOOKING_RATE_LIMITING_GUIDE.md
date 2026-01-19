# BOOKING ANTI-SPAM & RATE LIMITING SYSTEM

## Tổng Quan

Hệ thống ZenStyle Salon đã được tích hợp **nhiều lớp bảo vệ** để ngăn chặn spam booking và quá tải hệ thống.

---

## 🛡️ Các Lớp Bảo Vệ

### **Layer 1: Rate Limiting (Giới hạn tần suất request)**

Được cấu hình trong `app/Providers/RateLimitServiceProvider.php`

#### 1. Authentication Endpoints
**Endpoint**: `/api/register`, `/api/login`
- **Giới hạn**: 5 requests/phút theo IP
- **Mục đích**: Ngăn chặn tấn công brute force đăng nhập
- **Response khi vượt quá**:
```json
{
  "message": "Too many login attempts. Please try again later.",
  "error": "Rate limit exceeded"
}
```

#### 2. Booking Endpoint
**Endpoint**: `/api/booking`
- **Giới hạn cho người dùng đã đăng nhập**:
  - 5 bookings/phút
  - 10 bookings/giờ
- **Giới hạn cho khách (chưa đăng nhập)**: 3 requests/phút theo IP
- **Response khi vượt quá**:
```json
{
  "message": "You are booking too quickly. Please wait a moment.",
  "error": "Booking rate limit exceeded",
  "retry_after": 60
}
```

#### 3. Contact Form
**Endpoint**: `/api/contact`
- **Giới hạn**: 
  - 3 messages/phút
  - 10 messages/giờ
- **Mục đích**: Ngăn spam tin nhắn

#### 4. Availability Check
**Endpoint**: `/api/appointments/check`
- **Giới hạn**: 10 checks/phút theo IP
- **Mục đích**: Tránh quá tải khi kiểm tra lịch trống

#### 5. Order Creation
**Endpoint**: `/api/orders`
- **Giới hạn**: 
  - 5 orders/phút
  - 20 orders/giờ

---

### **Layer 2: Booking Spam Prevention Middleware**

Được triển khai trong `app/Http/Middleware/PreventBookingSpam.php`

#### Kiểm tra 1: Maximum Pending Appointments
- **Quy tắc**: Mỗi client chỉ được có tối đa **3 lịch hẹn đang hoạt động** (Pending/Confirmed)
- **Response**:
```json
{
  "message": "Booking limit reached. You have 3 active bookings.",
  "error": "Maximum pending appointments exceeded",
  "current_pending": 3,
  "max_allowed": 3
}
```

#### Kiểm tra 2: Minimum Time Between Bookings
- **Quy tắc**: Phải đợi ít nhất **30 giây** giữa các lần đặt lịch
- **Mục đích**: Ngăn spam booking liên tục
- **Response**:
```json
{
  "message": "Please wait 15 seconds before making another booking.",
  "error": "Booking too quickly",
  "wait_seconds": 15,
  "retry_after": 15
}
```

#### Kiểm tra 3: Daily Booking Limit
- **Quy tắc**: Tối đa **5 bookings/ngày** cho mỗi client
- **Response**:
```json
{
  "message": "You have reached the maximum bookings per day (5).",
  "error": "Daily booking limit exceeded",
  "current_today": 5,
  "max_allowed": 5
}
```

#### Kiểm tra 4: Duplicate Booking Prevention
- **Quy tắc**: Không thể đặt 2 lịch hẹn cùng thời gian với cùng nhân viên
- **Response**:
```json
{
  "message": "You already have a booking at this time with this staff.",
  "error": "Duplicate booking detected"
}
```

---

### **Layer 3: Business Logic Validation**

Được triển khai trong `app/Http/Controllers/AppointmentController.php`

#### 1. Staff Conflict Check
```php
// Kiểm tra nhân viên có bận trong khoảng thời gian không
$isConflict = Appointment::where('staff_id', $staffId)
    ->whereIn('status', ['Pending', 'Confirmed'])
    ->where('appointment_date', '<', $endTime)
    ->where('end_time', '>', $startTime)
    ->exists();
```

#### 2. Auto-assign Available Staff
- Nếu không chọn nhân viên, hệ thống tự động tìm nhân viên rảnh
- Nếu không có nhân viên rảnh → Từ chối booking

#### 3. Time Validation
- Lịch hẹn phải trong tương lai (`after:now`)
- Tự động tính `end_time` dựa trên tổng thời gian dịch vụ

---

## 📊 Bảng Tổng Hợp Giới Hạn

| Endpoint | Rate Limit | Additional Protection | Status Code |
|----------|------------|----------------------|-------------|
| `/api/register` | 5/min per IP | - | 429 |
| `/api/login` | 5/min per IP | - | 429 |
| `/api/contact` | 3/min, 10/hour | - | 429 |
| `/api/appointments/check` | 10/min per IP | - | 429 |
| `/api/booking` | 5/min, 10/hour per user | ✅ Spam Prevention Middleware | 429/422 |
| `/api/orders` | 5/min, 20/hour | - | 429 |

---

## 🔧 Cấu Hình Chi Tiết

### File Cấu Hình

1. **bootstrap/app.php** - Đăng ký middleware
2. **bootstrap/providers.php** - Đăng ký RateLimitServiceProvider
3. **app/Providers/RateLimitServiceProvider.php** - Định nghĩa rate limiters
4. **app/Http/Middleware/PreventBookingSpam.php** - Logic chống spam booking
5. **routes/api.php** - Áp dụng middleware cho routes

### Cách Điều Chỉnh Giới Hạn

#### Thay đổi giới hạn booking rate
File: `app/Providers/RateLimitServiceProvider.php`

```php
// Booking rate limiting
RateLimiter::for('booking', function (Request $request) {
    return [
        Limit::perMinute(5)->by($userId),  // Thay đổi số 5
        Limit::perHour(10)->by($userId)    // Thay đổi số 10
    ];
});
```

#### Thay đổi số lượng pending appointments tối đa
File: `app/Http/Middleware/PreventBookingSpam.php`

```php
// Dòng 46
if ($pendingCount >= 3) {  // Thay đổi số 3
```

#### Thay đổi thời gian chờ giữa các booking
File: `app/Http/Middleware/PreventBookingSpam.php`

```php
// Dòng 62
$minimumWaitTime = 30; // Thay đổi số 30 (giây)
```

#### Thay đổi giới hạn booking mỗi ngày
File: `app/Http/Middleware/PreventBookingSpam.php`

```php
// Dòng 78
$maxBookingsPerDay = 5; // Thay đổi số 5
```

---

## 🧪 Testing Rate Limiting

### Test với Postman/curl

#### 1. Test Login Rate Limit
```bash
# Gửi 6 requests liên tiếp (request thứ 6 sẽ bị chặn)
for i in {1..6}; do
  curl -X POST http://localhost/api/login \
    -H "Content-Type: application/json" \
    -d '{"email":"test@test.com","password":"wrong"}'
  echo "Request $i"
done
```

#### 2. Test Booking Rate Limit
```bash
# Đăng nhập trước
TOKEN="your-token-here"

# Gửi 6 booking requests (request thứ 6 sẽ bị chặn)
for i in {1..6}; do
  curl -X POST http://localhost/api/booking \
    -H "Authorization: Bearer $TOKEN" \
    -H "Content-Type: application/json" \
    -d '{
      "staff_id": 2,
      "appointment_date": "2026-01-20 10:00:00",
      "service_ids": [1]
    }'
  echo "Booking $i"
  sleep 1
done
```

#### 3. Test 30-second Wait Rule
```bash
TOKEN="your-token-here"

# Booking 1 (thành công)
curl -X POST http://localhost/api/booking \
  -H "Authorization: Bearer $TOKEN" \
  -d '{...}'

# Booking 2 ngay lập tức (bị chặn - phải đợi 30s)
curl -X POST http://localhost/api/booking \
  -H "Authorization: Bearer $TOKEN" \
  -d '{...}'
```

---

## 📈 Monitoring & Logs

### Xem Rate Limit Headers

Khi gọi API, Laravel trả về headers:

```
X-RateLimit-Limit: 5
X-RateLimit-Remaining: 4
Retry-After: 60
```

### Error Response Format

Khi bị rate limit (429):
```json
{
  "message": "You are booking too quickly. Please wait a moment.",
  "error": "Booking rate limit exceeded",
  "retry_after": 60
}
```

Khi vi phạm business rules (422):
```json
{
  "message": "Booking limit reached. You have 3 active bookings.",
  "error": "Maximum pending appointments exceeded",
  "current_pending": 3,
  "max_allowed": 3
}
```

---

## 🚀 Production Recommendations

### 1. Cache Driver
Để rate limiting hoạt động tốt nhất, sử dụng Redis:

**File**: `.env`
```env
CACHE_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

### 2. Queue Failed Bookings
Cân nhắc thêm queue để xử lý booking khi hệ thống quá tải:

```php
// Trong AppointmentController
if (RateLimiter::tooManyAttempts('booking:'.$userId, 10)) {
    BookingJob::dispatch($data)->delay(now()->addMinutes(5));
}
```

### 3. Admin Bypass
Admin có thể cần bypass rate limiting:

```php
RateLimiter::for('booking', function (Request $request) {
    // Admin bypass
    if ($request->user()?->role === 'Admin') {
        return Limit::none();
    }
    // ... normal limits
});
```

### 4. Logging Suspicious Activity
Thêm logging khi có hành vi đáng ngờ:

```php
// Trong PreventBookingSpam middleware
if ($pendingCount >= 3) {
    Log::warning('Booking spam attempt', [
        'user_id' => $clientId,
        'ip' => $request->ip(),
        'pending_count' => $pendingCount
    ]);
}
```

---

## ⚠️ Troubleshooting

### Lỗi: "Class RateLimitServiceProvider not found"
**Giải pháp**:
```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

### Lỗi: Rate limiting không hoạt động
**Kiểm tra**:
1. Cache driver có hoạt động không: `php artisan tinker` → `Cache::put('test', 'value')`
2. Service provider đã được đăng ký chưa: Kiểm tra `bootstrap/providers.php`
3. Clear cache: `php artisan config:clear && php artisan cache:clear`

### Rate limit quá nghiêm ngặt
**Tạm thời disable cho testing**:

File: `app/Providers/RateLimitServiceProvider.php`
```php
RateLimiter::for('booking', function (Request $request) {
    return Limit::none(); // Tắt tạm thời
});
```

---

## 📋 Checklist Deployment

- [ ] Kiểm tra cache driver (Redis recommended)
- [ ] Test tất cả rate limiters
- [ ] Kiểm tra logs có ghi lại vi phạm không
- [ ] Test response headers (X-RateLimit-*)
- [ ] Kiểm tra frontend xử lý 429 errors
- [ ] Document cho team về giới hạn
- [ ] Setup monitoring/alerting cho rate limit violations

---

## 🎯 Kết Luận

Hệ thống booking hiện có **3 lớp bảo vệ**:

1. **Rate Limiting** - Giới hạn request theo thời gian
2. **Spam Prevention Middleware** - Kiểm tra business rules
3. **Controller Validation** - Kiểm tra logic đặt lịch

Cấu hình mặc định:
- ✅ **5 bookings/phút**
- ✅ **10 bookings/giờ**
- ✅ **5 bookings/ngày**
- ✅ **3 pending appointments tối đa**
- ✅ **30 giây giữa các booking**
- ✅ **Tự động kiểm tra xung đột lịch**

---

**Ngày cập nhật**: 17/01/2026  
**Version**: 1.0  
**Tác giả**: ZenStyle Development Team
