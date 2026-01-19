# 📊 QUẢN LÝ & THỐNG KÊ NHÂN VIÊN - ZENSTYLE SALON

## 🎯 TỔNG QUAN

Hệ thống quản lý nhân viên thông qua bảng **`users`** với `role = 'Stylist'` hoặc `'Admin'`.

**StaffController** cung cấp 8 endpoints thống kê chuyên nghiệp:

---

## 📚 DANH SÁCH API ENDPOINTS

### 1. **Danh sách nhân viên**
```http
GET /api/staff
Headers: Authorization: Bearer {admin_token}
```

**Response:**
```json
{
    "message": "Staff list retrieved successfully",
    "total": 5,
    "data": [
        {
            "id": 2,
            "name": "Stylist A",
            "username": "stylist_a",
            "email": "stylist.a@zenstyle.com",
            "role": "Stylist",
            "phone_number": "0901234567",
            "is_active": true,
            "created_at": "2026-01-15T10:00:00"
        }
    ]
}
```

---

### 2. **Thống kê tổng quan**
```http
GET /api/staff/statistics
Headers: Authorization: Bearer {admin_token}
```

**Response:**
```json
{
    "message": "Staff statistics retrieved successfully",
    "data": {
        "total_staff": 5,
        "active_staff": 4,
        "inactive_staff": 1,
        "by_role": [
            {"role": "Admin", "count": 1},
            {"role": "Stylist", "count": 4}
        ],
        "active_percentage": 80.00
    }
}
```

**Use case:**
- Dashboard admin hiển thị overview
- Báo cáo tổng quan hệ thống

---

### 3. **Hiệu suất nhân viên (theo khoảng thời gian)**
```http
GET /api/staff/performance?start_date=2026-01-01&end_date=2026-01-31
Headers: Authorization: Bearer {admin_token}
```

**Parameters:**
- `start_date` (optional): Ngày bắt đầu (default: đầu tháng hiện tại)
- `end_date` (optional): Ngày kết thúc (default: cuối tháng hiện tại)

**Response:**
```json
{
    "message": "Staff performance retrieved successfully",
    "period": {
        "start_date": "2026-01-01",
        "end_date": "2026-01-31"
    },
    "data": [
        {
            "staff_id": 2,
            "staff_name": "Stylist A",
            "email": "stylist.a@zenstyle.com",
            "role": "Stylist",
            "total_appointments": 25,
            "completed": 20,
            "confirmed": 3,
            "pending": 1,
            "cancelled": 1,
            "completion_rate": 80.00
        },
        {
            "staff_id": 3,
            "staff_name": "Stylist B",
            "email": "stylist.b@zenstyle.com",
            "role": "Stylist",
            "total_appointments": 18,
            "completed": 15,
            "confirmed": 2,
            "pending": 1,
            "cancelled": 0,
            "completion_rate": 83.33
        }
    ]
}
```

**Use case:**
- Đánh giá hiệu suất nhân viên theo tháng/quý
- Xếp hạng nhân viên
- Tính lương/thưởng dựa trên số lịch hoàn thành

---

### 4. **Top nhân viên xuất sắc**
```http
GET /api/staff/top-performers?limit=5&start_date=2026-01-01&end_date=2026-01-31
Headers: Authorization: Bearer {admin_token}
```

**Parameters:**
- `limit` (optional): Số lượng top staff (default: 5)
- `start_date` (optional): Ngày bắt đầu
- `end_date` (optional): Ngày kết thúc

**Response:**
```json
{
    "message": "Top performers retrieved successfully",
    "period": {
        "start_date": "2026-01-01",
        "end_date": "2026-01-31"
    },
    "data": [
        {
            "staff_id": 2,
            "staff_name": "Stylist A",
            "email": "stylist.a@zenstyle.com",
            "role": "Stylist",
            "phone_number": "0901234567",
            "completed_appointments": 20
        },
        {
            "staff_id": 3,
            "staff_name": "Stylist B",
            "email": "stylist.b@zenstyle.com",
            "role": "Stylist",
            "phone_number": "0902345678",
            "completed_appointments": 15
        }
    ]
}
```

**Use case:**
- Bảng xếp hạng nhân viên của tháng
- Trao thưởng nhân viên xuất sắc
- Hiển thị trên dashboard

---

### 5. **Lịch làm việc của nhân viên**
```http
GET /api/staff/{staff_id}/schedule?start_date=2026-01-15&end_date=2026-01-21
Headers: Authorization: Bearer {admin_token}
```

**Parameters:**
- `start_date` (optional): Ngày bắt đầu (default: đầu tuần)
- `end_date` (optional): Ngày kết thúc (default: cuối tuần)

**Response:**
```json
{
    "message": "Staff schedule retrieved successfully",
    "staff": {
        "id": 2,
        "name": "Stylist A",
        "email": "stylist.a@zenstyle.com",
        "role": "Stylist"
    },
    "period": {
        "start_date": "2026-01-15",
        "end_date": "2026-01-21"
    },
    "total_appointments": 8,
    "appointments": [
        {
            "appointment_id": 1,
            "appointment_date": "2026-01-15 09:00:00",
            "status": "Confirmed",
            "user": {
                "id": 5,
                "name": "Client A"
            },
            "details": [
                {
                    "service": {
                        "service_name": "Cắt tóc",
                        "price": 150000
                    }
                }
            ]
        }
    ]
}
```

**Use case:**
- Xem lịch làm việc nhân viên theo tuần/tháng
- Quản lý ca làm việc
- Kiểm tra availability để assign lịch mới

---

### 6. **Nhân viên available hôm nay**
```http
GET /api/staff/daily-availability?date=2026-01-15
Headers: Authorization: Bearer {admin_token}
```

**Parameters:**
- `date` (optional): Ngày cần check (default: hôm nay)

**Response:**
```json
{
    "message": "Daily staff availability retrieved successfully",
    "date": "2026-01-15",
    "total_available_staff": 4,
    "data": [
        {
            "staff_id": 2,
            "staff_name": "Stylist A",
            "email": "stylist.a@zenstyle.com",
            "role": "Stylist",
            "appointments_today": 3,
            "busy_slots": [
                "2026-01-15 09:00:00",
                "2026-01-15 11:00:00",
                "2026-01-15 14:00:00"
            ]
        }
    ]
}
```

**Use case:**
- Kiểm tra nhân viên rảnh để đặt lịch
- Hiển thị calendar availability
- Quản lý booking real-time

---

### 7. **Chi tiết nhân viên với thống kê**
```http
GET /api/staff/{staff_id}
Headers: Authorization: Bearer {admin_token}
```

**Response:**
```json
{
    "message": "Staff details retrieved successfully",
    "data": {
        "info": {
            "id": 2,
            "name": "Stylist A",
            "username": "stylist_a",
            "email": "stylist.a@zenstyle.com",
            "role": "Stylist",
            "phone_number": "0901234567",
            "is_active": true,
            "created_at": "2026-01-15T10:00:00"
        },
        "statistics": {
            "total_appointments": 150,
            "completed_appointments": 120,
            "this_month_appointments": 25,
            "completion_rate": 80.00
        }
    }
}
```

**Use case:**
- Profile nhân viên với stats
- Đánh giá hiệu suất cá nhân
- HR management

---

### 8. **So sánh hiệu suất giữa các nhân viên**
```http
POST /api/staff/compare
Headers: Authorization: Bearer {admin_token}
Content-Type: application/json

Body:
{
    "staff_ids": [2, 3, 4],
    "start_date": "2026-01-01",
    "end_date": "2026-01-31"
}
```

**Response:**
```json
{
    "message": "Staff comparison retrieved successfully",
    "period": {
        "start_date": "2026-01-01",
        "end_date": "2026-01-31"
    },
    "data": [
        {
            "staff_id": 2,
            "staff_name": "Stylist A",
            "role": "Stylist",
            "total_appointments": 25,
            "completed": 20,
            "completion_rate": 80.00
        },
        {
            "staff_id": 3,
            "staff_name": "Stylist B",
            "role": "Stylist",
            "total_appointments": 18,
            "completed": 15,
            "completion_rate": 83.33
        }
    ]
}
```

**Use case:**
- So sánh 2+ nhân viên
- Phân tích đối thủ nội bộ
- Training & development

---

## 🎯 USE CASES THỰC TẾ

### **1. Dashboard Admin**
```javascript
// Trang chủ admin hiển thị:
- Tổng số nhân viên (GET /api/staff/statistics)
- Top 5 nhân viên tháng (GET /api/staff/top-performers?limit=5)
- Chart hiệu suất (GET /api/staff/performance)
```

### **2. Quản lý Lịch làm việc**
```javascript
// Xem lịch nhân viên tuần này
GET /api/staff/2/schedule?start_date=2026-01-15&end_date=2026-01-21

// Check nhân viên nào rảnh hôm nay
GET /api/staff/daily-availability?date=2026-01-15
```

### **3. Báo cáo Tháng/Quý**
```javascript
// Hiệu suất tháng 1
GET /api/staff/performance?start_date=2026-01-01&end_date=2026-01-31

// Top performers Q1
GET /api/staff/top-performers?start_date=2026-01-01&end_date=2026-03-31&limit=10
```

### **4. HR Management**
```javascript
// Profile nhân viên với stats
GET /api/staff/2

// So sánh 3 nhân viên
POST /api/staff/compare
Body: {"staff_ids": [2, 3, 4], "start_date": "2026-01-01"}
```

---

## 📊 METRIC DEFINITIONS

### **completion_rate**
```
= (Số lịch Completed / Tổng số lịch) × 100%
```
- Đánh giá chất lượng phục vụ
- Nhân viên tốt: > 85%
- Cần cải thiện: < 70%

### **total_appointments**
```
= Tổng số lịch hẹn được assign cho staff
```
- Đo lường khối lượng công việc

### **active_percentage**
```
= (Số nhân viên active / Tổng số nhân viên) × 100%
```
- Đánh giá tình trạng hoạt động của team

---

## 🎨 FRONTEND INTEGRATION EXAMPLES

### **React Component - Staff Performance Chart**
```javascript
import { useEffect, useState } from 'react';
import axios from 'axios';

function StaffPerformanceChart() {
    const [performance, setPerformance] = useState([]);

    useEffect(() => {
        axios.get('/api/staff/performance', {
            headers: { Authorization: `Bearer ${adminToken}` },
            params: {
                start_date: '2026-01-01',
                end_date: '2026-01-31'
            }
        })
        .then(res => setPerformance(res.data.data))
        .catch(err => console.error(err));
    }, []);

    return (
        <div>
            <h2>Hiệu suất nhân viên tháng 1/2026</h2>
            {performance.map(staff => (
                <div key={staff.staff_id}>
                    <h3>{staff.staff_name}</h3>
                    <p>Hoàn thành: {staff.completed}/{staff.total_appointments}</p>
                    <p>Tỷ lệ: {staff.completion_rate}%</p>
                    <progress value={staff.completion_rate} max="100"></progress>
                </div>
            ))}
        </div>
    );
}
```

### **Vue Component - Top Performers**
```vue
<template>
    <div class="top-performers">
        <h2>🏆 Top 5 nhân viên tháng này</h2>
        <div v-for="staff in topStaff" :key="staff.staff_id" class="staff-card">
            <h3>{{ staff.staff_name }}</h3>
            <p>{{ staff.completed_appointments }} lịch hoàn thành</p>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return { topStaff: [] }
    },
    async mounted() {
        const res = await this.$axios.get('/api/staff/top-performers?limit=5');
        this.topStaff = res.data.data;
    }
}
</script>
```

---

## 🔐 PHÂN QUYỀN

**Tất cả endpoints chỉ dành cho Admin:**
```php
Route::middleware('role:Admin')->group(function () {
    Route::get('/staff', [StaffController::class, 'index']);
    Route::get('/staff/statistics', [StaffController::class, 'statistics']);
    // ...
});
```

**Client/Staff KHÔNG thể truy cập:**
```http
GET /api/staff
Headers: Authorization: Bearer {client_token}
→ 403 Unauthorized
```

---

## 🧪 TEST SCENARIOS

### **Test 1: Thống kê tổng quan**
```bash
curl -X GET http://localhost:8000/api/staff/statistics \
  -H "Authorization: Bearer {admin_token}" \
  -H "Accept: application/json"
```

### **Test 2: Top performers tháng này**
```bash
curl -X GET "http://localhost:8000/api/staff/top-performers?limit=5" \
  -H "Authorization: Bearer {admin_token}"
```

### **Test 3: Lịch làm việc nhân viên**
```bash
curl -X GET "http://localhost:8000/api/staff/2/schedule?start_date=2026-01-15&end_date=2026-01-21" \
  -H "Authorization: Bearer {admin_token}"
```

### **Test 4: So sánh nhân viên**
```bash
curl -X POST http://localhost:8000/api/staff/compare \
  -H "Authorization: Bearer {admin_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "staff_ids": [2, 3, 4],
    "start_date": "2026-01-01",
    "end_date": "2026-01-31"
  }'
```

---

## 📈 REPORTS & ANALYTICS

### **Monthly Report**
```javascript
async function generateMonthlyReport(year, month) {
    const startDate = `${year}-${month}-01`;
    const endDate = new Date(year, month, 0).toISOString().split('T')[0];
    
    const [stats, performance, topPerformers] = await Promise.all([
        axios.get('/api/staff/statistics'),
        axios.get('/api/staff/performance', { params: { startDate, endDate } }),
        axios.get('/api/staff/top-performers', { params: { startDate, endDate } })
    ]);
    
    return {
        overview: stats.data,
        details: performance.data,
        topStaff: topPerformers.data
    };
}
```

### **Real-time Dashboard**
```javascript
// Cập nhật mỗi 30s
setInterval(async () => {
    const availability = await axios.get('/api/staff/daily-availability');
    updateDashboard(availability.data);
}, 30000);
```

---

## 💡 BEST PRACTICES

### **1. Caching**
```php
// Cache statistics for 5 minutes
$stats = Cache::remember('staff_statistics', 300, function() {
    return User::whereIn('role', ['Stylist', 'Admin'])->count();
});
```

### **2. Pagination**
```php
// Khi có nhiều nhân viên
$staff = User::whereIn('role', ['Stylist', 'Admin'])
    ->paginate(20);
```

### **3. Date Range Validation**
```php
$request->validate([
    'start_date' => 'date|before_or_equal:end_date',
    'end_date' => 'date|after_or_equal:start_date'
]);
```

---

## 📝 SUMMARY

### ✅ **Đã có:**
- 8 endpoints thống kê nhân viên chuyên nghiệp
- Metrics: completion_rate, total_appointments, active_percentage
- Support date range filtering
- Staff comparison
- Real-time availability checking

### 🎯 **Chức năng chính:**
1. **Danh sách nhân viên** - Quản lý tổng thể
2. **Thống kê tổng quan** - Dashboard metrics
3. **Hiệu suất** - Performance evaluation
4. **Top performers** - Leaderboard
5. **Lịch làm việc** - Schedule management
6. **Daily availability** - Real-time booking support
7. **Chi tiết nhân viên** - Individual profile + stats
8. **So sánh** - Comparative analysis

---

**📅 Created:** 15/01/2026  
**🏢 Project:** ZenStyle Salon API  
**✅ Status:** Production Ready
