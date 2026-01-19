## Chức Năng Ẩn Thời Gian Đã Đầy - Hướng Dẫn Sử Dụng

### ✅ Đã Thêm Vào Trang Booking

Người dùng giờ đây sẽ **CHỈ THẤY** các khung giờ còn trống khi đặt lịch!

### Tính Năng Mới

#### 1. **Tự Động Load Available Time Slots**
- Khi chọn ngày, hệ thống tự động gọi API để lấy danh sách giờ còn trống
- Chỉ hiển thị các khung giờ có chỗ trống
- Ẩn hoàn toàn các giờ đã đầy

#### 2. **Status Indicators**
Mỗi khung giờ hiển thị trạng thái:
- **Available (X slots)** - Còn nhiều chỗ trống (màu xanh)
- **Limited (X slots)** - Còn ít chỗ (màu vàng)  
- **Almost Full (X slots)** - Gần đầy (màu cam)

#### 3. **Real-time Capacity Info**
Hiển thị thông tin công suất ngày:
```
Daily capacity: 45 / 50 available
```
Màu sắc thay đổi theo mức độ:
- Xanh: < 50% đã đặt
- Vàng: 50-80% đã đặt
- Đỏ: > 80% đã đặt

#### 4. **Loading States**
- "Loading available times..." khi đang fetch
- "Please select a date first" nếu chưa chọn ngày
- "No available time slots" nếu ngày đã đầy

### Luồng Hoạt Động

```
User chọn ngày
    ↓
Frontend gọi GET /api/capacity/available-slots?date=2026-01-19&duration=60
    ↓
Backend kiểm tra tất cả slots (09:00, 09:30, 10:00, ...)
    ↓
Chỉ trả về các slot có available_stations > 0
    ↓
Frontend hiển thị dropdown với ONLY available slots
```

### API Response Example

```json
{
  "date": "2026-01-19",
  "duration": 60,
  "total_available_slots": 12,
  "available_slots": [
    {
      "time": "09:00",
      "start_time": "09:00",
      "end_time": "10:00",
      "datetime": "2026-01-19 09:00:00",
      "available_stations": 8,
      "max_capacity": 8,
      "capacity_percentage": 0,
      "status": "available"
    },
    {
      "time": "10:00",
      "start_time": "10:00",
      "end_time": "11:00",
      "datetime": "2026-01-19 10:00:00",
      "available_stations": 5,
      "max_capacity": 8,
      "capacity_percentage": 37.5,
      "status": "limited"
    }
  ]
}
```

### UI Changes

**Before (Cũ):**
```jsx
<option value="09:00">09:00</option>
<option value="10:00">10:00</option>
<option value="11:00">11:00</option>
// Tất cả giờ hiện, kể cả đã đầy
```

**After (Mới):**
```jsx
<option value="09:00">09:00 - Available (8 slots)</option>
<option value="10:00">10:00 - Limited (5 slots)</option>
<option value="14:00">14:00 - Almost Full (1 slots)</option>
// Chỉ hiện giờ còn chỗ, kèm trạng thái
```

### Capacity Status Legend

Thêm legend box phía dưới form để người dùng hiểu:

```
Time Slot Status:
🟢 Available - Plenty of slots
🟡 Limited - Few slots left  
🟠 Almost Full - Book quickly!
```

### Dependencies & Services

**Frontend:**
```javascript
// dataService.js
export const settingsService = {
  getCapacityDashboard: async (date) => {
    const response = await api.get('/capacity/dashboard', { params: { date } })
    return response.data
  }
}
```

**Backend:**
```php
// SalonCapacityController.php
public function getAvailableSlots(Request $request)
{
    // Chỉ trả về slots có available > 0
    if ($available > 0) {
        $availableSlots[] = [...];
    }
}
```

### Testing

```bash
# Test 1: Get available slots
curl "http://127.0.0.1:8000/api/capacity/available-slots?date=2026-01-19&duration=60"

# Test 2: Get capacity dashboard
curl "http://127.0.0.1:8000/api/capacity/dashboard?date=2026-01-19"
```

### Files Modified

1. ✅ `frontend/src/pages/Booking.jsx`
   - Added `availableSlots` state
   - Added `fetchAvailableSlots()` function
   - Updated time select to show only available slots
   - Added status indicators and capacity info
   - Added legend box

2. ✅ `app/Http/Controllers/SalonCapacityController.php`
   - Added `max_capacity` field to response
   - Added `time` field as alias for `start_time`
   - Added `available_slots` array to response

3. ✅ `frontend/src/services/dataService.js`
   - Already has `getCapacityDashboard()` method

### User Benefits

✅ **Không Bao Giờ Chọn Nhầm Giờ Đầy**
- Hệ thống tự động ẩn giờ không khả dụng
- Chỉ thấy giờ có thể đặt

✅ **Biết Trước Mức Độ Đông**
- "Available" = Yên tâm đặt
- "Limited" = Còn ít chỗ, nên đặt sớm
- "Almost Full" = Đặt ngay kẻo hết

✅ **Transparent Capacity Info**
- Thấy tổng số chỗ còn lại trong ngày
- Biết salon đang ở mức công suất nào

✅ **Better User Experience**
- Không cần thử nhiều lần
- Không bị reject do chọn giờ đầy
- Tự tin hơn khi đặt lịch

### Future Enhancements (Có thể thêm sau)

1. **Visual Calendar View**
   - Show calendar with color-coded dates
   - Green = available, Yellow = limited, Red = full

2. **Suggested Alternative Times**
   - "This slot is almost full, try 14:30?"

3. **Real-time Updates**
   - WebSocket để update capacity realtime
   - Cảnh báo khi người khác vừa đặt

4. **Priority Booking**
   - VIP customers see slots before others
   - Early bird discounts for low-capacity slots

5. **Waiting List**
   - Auto-notify when slot becomes available
   - Option to join waitlist for full slots
