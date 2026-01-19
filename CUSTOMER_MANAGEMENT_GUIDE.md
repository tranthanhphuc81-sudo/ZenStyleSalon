# 📊 HƯỚNG DẪN QUẢN LÝ KHÁCH HÀNG - ZenStyle Salon

## 🎯 Tổng quan

Hệ thống quản lý khách hàng cung cấp **8 endpoint** chuyên dụng để:
- Xem danh sách và chi tiết khách hàng
- Thống kê tổng quan về khách hàng
- Phân tích độ trung thành (Loyalty Analysis)
- Tìm khách hàng VIP/chi tiêu cao nhất
- Theo dõi xu hướng tăng trưởng
- Tính toán tỷ lệ giữ chân khách hàng

**Lưu ý:** Tất cả endpoints đều yêu cầu quyền **Admin**

---

## 📋 Danh sách Endpoints

### 1️⃣ Danh sách khách hàng
```http
GET /api/customers
Authorization: Bearer {admin_token}
```

**Response:**
```json
{
    "message": "Customers retrieved successfully",
    "total": 125,
    "data": [
        {
            "id": 5,
            "name": "Nguyễn Văn A",
            "username": "nguyenvana",
            "email": "nguyenvana@example.com",
            "phone_number": "0901234567",
            "is_active": true,
            "created_at": "2025-12-01T10:30:00.000000Z",
            "total_appointments": 15,
            "completed_appointments": 13,
            "total_spent": 2500000
        }
    ]
}
```

**Thông tin hiển thị:**
- Tổng số lượt đặt lịch (`total_appointments`)
- Số lượt hoàn thành (`completed_appointments`)
- Tổng chi tiêu (`total_spent`)

---

### 2️⃣ Thống kê tổng quan khách hàng
```http
GET /api/customers/statistics
Authorization: Bearer {admin_token}
```

**Response:**
```json
{
    "message": "Customer statistics retrieved successfully",
    "data": {
        "total_customers": 125,
        "active_customers": 118,
        "inactive_customers": 7,
        "new_this_month": 12,
        "customers_with_appointments": 95,
        "customers_with_orders": 68,
        "total_revenue": 125000000,
        "avg_spending_per_customer": 1000000
    }
}
```

**Các chỉ số:**
- `total_customers`: Tổng số khách hàng đã đăng ký
- `active_customers`: Khách hàng đang hoạt động (is_active = true)
- `inactive_customers`: Khách hàng bị khóa
- `new_this_month`: Khách hàng mới tháng này
- `customers_with_appointments`: Số khách đã từng đặt lịch
- `customers_with_orders`: Số khách đã từng mua hàng
- `total_revenue`: Tổng doanh thu từ tất cả khách hàng
- `avg_spending_per_customer`: Trung bình chi tiêu/khách hàng

**Use Case:**
- Dashboard Admin hiển thị KPI chính
- Báo cáo cuối tháng/quý/năm

---

### 3️⃣ Top khách hàng chi tiêu cao nhất
```http
GET /api/customers/top-spenders?limit=10
Authorization: Bearer {admin_token}
```

**Parameters:**
- `limit` (optional): Số lượng top khách hàng (mặc định: 10)

**Response:**
```json
{
    "message": "Top spending customers retrieved successfully",
    "limit": 10,
    "data": [
        {
            "id": 25,
            "name": "Trần Thị B",
            "email": "tranthib@example.com",
            "phone_number": "0912345678",
            "created_at": "2025-06-15T14:20:00.000000Z",
            "total_spent": 5200000,
            "total_appointments": 28,
            "total_orders": 15
        }
    ]
}
```

**Use Case:**
- Tìm khách hàng VIP để tặng quà, ưu đãi đặc biệt
- Chiến dịch marketing nhắm đến khách hàng tiềm năng

---

### 4️⃣ Phân tích độ trung thành (Loyalty Tiers)
```http
GET /api/customers/loyalty
Authorization: Bearer {admin_token}
```

**Response:**
```json
{
    "message": "Customer loyalty analysis retrieved successfully",
    "tier_distribution": {
        "VIP": 8,
        "Gold": 25,
        "Silver": 42,
        "Bronze": 50
    },
    "customers": [
        {
            "id": 12,
            "name": "Phạm Văn C",
            "email": "phamvanc@example.com",
            "phone_number": "0923456789",
            "total_visits": 35,
            "total_spent": 6500000,
            "loyalty_tier": "VIP",
            "member_since": "2024-03-10"
        }
    ]
}
```

**Phân loại Loyalty Tiers:**
- **VIP**: ≥ 20 lượt completed appointments
- **Gold**: 10-19 lượt
- **Silver**: 5-9 lượt
- **Bronze**: < 5 lượt

**Use Case:**
- Chương trình khách hàng thân thiết (Loyalty Program)
- Tặng điểm tích lũy theo tier
- Marketing theo tệp khách hàng

---

### 5️⃣ Báo cáo hoạt động khách hàng
```http
GET /api/customers/activity?from=2026-01-01&to=2026-01-31
Authorization: Bearer {admin_token}
```

**Parameters:**
- `from` (optional): Ngày bắt đầu (mặc định: đầu tháng hiện tại)
- `to` (optional): Ngày kết thúc (mặc định: cuối tháng hiện tại)

**Response:**
```json
{
    "message": "Customer activity report retrieved successfully",
    "period": {
        "from": "2026-01-01",
        "to": "2026-01-31"
    },
    "active_customers": 45,
    "data": [
        {
            "id": 8,
            "name": "Lê Thị D",
            "email": "lethid@example.com",
            "phone_number": "0934567890",
            "appointments_in_period": 3,
            "orders_in_period": 2
        }
    ]
}
```

**Use Case:**
- Tìm khách hàng hoạt động trong khoảng thời gian cụ thể
- Báo cáo tháng/quý
- Phân tích hành vi khách hàng

---

### 6️⃣ Chi tiết khách hàng với lịch sử đầy đủ
```http
GET /api/customers/{id}
Authorization: Bearer {admin_token}
```

**Response:**
```json
{
    "message": "Customer details retrieved successfully",
    "data": {
        "customer_info": {
            "id": 15,
            "name": "Hoàng Văn E",
            "email": "hoangvane@example.com",
            "username": "hoangvane",
            "phone_number": "0945678901",
            "is_active": true,
            "member_since": "2025-08-20"
        },
        "statistics": {
            "total_appointments": 18,
            "completed_appointments": 16,
            "cancelled_appointments": 2,
            "total_orders": 8,
            "total_spent": 3200000,
            "last_visit": "2026-01-10"
        },
        "recent_appointments": [
            {
                "id": 125,
                "appointment_date": "2026-01-10",
                "status": "Completed",
                "service": {
                    "id": 3,
                    "name": "Cắt + Gội + Sấy",
                    "price": 150000
                },
                "staff": {
                    "id": 8,
                    "name": "Stylist Minh"
                }
            }
        ],
        "recent_orders": [
            {
                "id": 45,
                "total_price": 450000,
                "status": "Delivered",
                "created_at": "2026-01-05T10:00:00.000000Z",
                "order_details": [
                    {
                        "product": {
                            "name": "Dầu gội Tresemme",
                            "price": 150000
                        },
                        "quantity": 3
                    }
                ]
            }
        ]
    }
}
```

**Use Case:**
- Xem profile đầy đủ của khách hàng
- Tư vấn dịch vụ phù hợp dựa trên lịch sử
- Giải quyết khiếu nại/hỗ trợ khách hàng

---

### 7️⃣ Tỷ lệ giữ chân khách hàng (Retention Rate)
```http
GET /api/customers/retention
Authorization: Bearer {admin_token}
```

**Response:**
```json
{
    "message": "Customer retention analysis retrieved successfully",
    "data": {
        "retention_rate_3months": "68.42%",
        "customers_with_recent_activity": 65,
        "total_active_customers": 95,
        "monthly_breakdown": [
            {
                "month": "2025-08",
                "active_customers": 58
            },
            {
                "month": "2025-09",
                "active_customers": 62
            },
            {
                "month": "2025-10",
                "active_customers": 60
            },
            {
                "month": "2025-11",
                "active_customers": 64
            },
            {
                "month": "2025-12",
                "active_customers": 63
            },
            {
                "month": "2026-01",
                "active_customers": 65
            }
        ]
    }
}
```

**Công thức Retention Rate:**
```
Retention Rate = (Số khách có hoạt động trong 3 tháng gần đây / Tổng khách đã từng đặt lịch) × 100%
```

**Use Case:**
- Đánh giá sức khỏe doanh nghiệp
- Nếu retention thấp → cần cải thiện dịch vụ
- Theo dõi xu hướng qua từng tháng

---

### 8️⃣ Xu hướng tăng trưởng khách hàng mới
```http
GET /api/customers/growth
Authorization: Bearer {admin_token}
```

**Response:**
```json
{
    "message": "Customer growth trend retrieved successfully",
    "data": [
        {
            "month": "2025-02",
            "new_customers": 8
        },
        {
            "month": "2025-03",
            "new_customers": 12
        },
        {
            "month": "2025-04",
            "new_customers": 15
        },
        {
            "month": "2025-05",
            "new_customers": 18
        },
        {
            "month": "2025-06",
            "new_customers": 14
        },
        {
            "month": "2025-07",
            "new_customers": 16
        },
        {
            "month": "2025-08",
            "new_customers": 20
        },
        {
            "month": "2025-09",
            "new_customers": 22
        },
        {
            "month": "2025-10",
            "new_customers": 19
        },
        {
            "month": "2025-11",
            "new_customers": 17
        },
        {
            "month": "2025-12",
            "new_customers": 21
        },
        {
            "month": "2026-01",
            "new_customers": 12
        }
    ]
}
```

**Use Case:**
- Biểu đồ line chart hiển thị xu hướng 12 tháng gần nhất
- Đánh giá hiệu quả chiến dịch marketing
- Dự báo nhu cầu nhân sự/dịch vụ

---

## 💻 Ví dụ Frontend Integration

### React Example - Dashboard Overview
```jsx
import React, { useEffect, useState } from 'react';
import axios from 'axios';

function CustomerDashboard() {
    const [stats, setStats] = useState(null);
    const [topSpenders, setTopSpenders] = useState([]);
    
    useEffect(() => {
        const fetchData = async () => {
            const token = localStorage.getItem('admin_token');
            
            // Fetch statistics
            const statsRes = await axios.get('/api/customers/statistics', {
                headers: { 'Authorization': `Bearer ${token}` }
            });
            setStats(statsRes.data.data);
            
            // Fetch top spenders
            const spendersRes = await axios.get('/api/customers/top-spenders?limit=5', {
                headers: { 'Authorization': `Bearer ${token}` }
            });
            setTopSpenders(spendersRes.data.data);
        };
        
        fetchData();
    }, []);
    
    if (!stats) return <div>Loading...</div>;
    
    return (
        <div className="dashboard">
            <h1>Quản lý khách hàng</h1>
            
            <div className="stats-grid">
                <div className="stat-card">
                    <h3>Tổng khách hàng</h3>
                    <p className="stat-number">{stats.total_customers}</p>
                </div>
                
                <div className="stat-card">
                    <h3>Khách hàng mới tháng này</h3>
                    <p className="stat-number">{stats.new_this_month}</p>
                </div>
                
                <div className="stat-card">
                    <h3>Tổng doanh thu</h3>
                    <p className="stat-number">
                        {stats.total_revenue.toLocaleString('vi-VN')} VNĐ
                    </p>
                </div>
                
                <div className="stat-card">
                    <h3>Chi tiêu TB/Khách</h3>
                    <p className="stat-number">
                        {stats.avg_spending_per_customer.toLocaleString('vi-VN')} VNĐ
                    </p>
                </div>
            </div>
            
            <div className="top-spenders">
                <h2>Top 5 Khách hàng VIP</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Tên</th>
                            <th>Email</th>
                            <th>Tổng chi tiêu</th>
                            <th>Số lượt đặt</th>
                        </tr>
                    </thead>
                    <tbody>
                        {topSpenders.map(customer => (
                            <tr key={customer.id}>
                                <td>{customer.name}</td>
                                <td>{customer.email}</td>
                                <td>{customer.total_spent?.toLocaleString('vi-VN')} VNĐ</td>
                                <td>{customer.total_appointments}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}

export default CustomerDashboard;
```

### Vue.js Example - Loyalty Analysis
```vue
<template>
  <div class="loyalty-analysis">
    <h2>Phân tích độ trung thành khách hàng</h2>
    
    <div class="tier-distribution">
      <div v-for="(count, tier) in tierDistribution" :key="tier" class="tier-card">
        <h3>{{ tier }}</h3>
        <p class="tier-count">{{ count }} khách hàng</p>
      </div>
    </div>
    
    <table class="customer-list">
      <thead>
        <tr>
          <th>Khách hàng</th>
          <th>Email</th>
          <th>Số lượt đến</th>
          <th>Tổng chi tiêu</th>
          <th>Tier</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="customer in customers" :key="customer.id">
          <td>{{ customer.name }}</td>
          <td>{{ customer.email }}</td>
          <td>{{ customer.total_visits }}</td>
          <td>{{ formatCurrency(customer.total_spent) }}</td>
          <td>
            <span :class="`badge badge-${customer.loyalty_tier.toLowerCase()}`">
              {{ customer.loyalty_tier }}
            </span>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      tierDistribution: {},
      customers: []
    };
  },
  
  mounted() {
    this.fetchLoyaltyData();
  },
  
  methods: {
    async fetchLoyaltyData() {
      const token = localStorage.getItem('admin_token');
      const response = await axios.get('/api/customers/loyalty', {
        headers: { 'Authorization': `Bearer ${token}` }
      });
      
      this.tierDistribution = response.data.tier_distribution;
      this.customers = response.data.customers;
    },
    
    formatCurrency(amount) {
      return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND'
      }).format(amount);
    }
  }
};
</script>

<style scoped>
.tier-distribution {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
  margin-bottom: 30px;
}

.tier-card {
  padding: 20px;
  border-radius: 8px;
  text-align: center;
}

.badge-vip { background-color: #FFD700; color: #000; }
.badge-gold { background-color: #FFA500; color: #fff; }
.badge-silver { background-color: #C0C0C0; color: #000; }
.badge-bronze { background-color: #CD7F32; color: #fff; }
</style>
```

---

## 📊 Use Cases thực tế

### 1. Dashboard tổng quan
**Sử dụng endpoint:** `GET /api/customers/statistics`

Hiển thị các KPI chính:
- Tổng số khách hàng
- Khách hàng mới trong tháng
- Tỷ lệ retention
- Doanh thu trung bình

### 2. Chương trình khách hàng thân thiết
**Sử dụng endpoint:** `GET /api/customers/loyalty`

Tự động phân loại khách hàng theo tier:
- Gửi email ưu đãi riêng cho từng tier
- Tặng voucher sinh nhật cho VIP
- Chương trình tích điểm dựa trên tier

### 3. Tìm khách hàng tiềm năng
**Sử dụng endpoint:** `GET /api/customers/top-spenders`

Marketing nhắm đến top 20 khách hàng chi tiêu cao nhất:
- Tặng quà đặc biệt
- Giảm giá dịch vụ cao cấp
- Mời tham gia sự kiện VIP

### 4. Báo cáo tháng
**Sử dụng endpoint:** 
- `GET /api/customers/activity?from=2026-01-01&to=2026-01-31`
- `GET /api/customers/growth`

Tạo báo cáo PDF/Excel gồm:
- Số khách hàng mới
- Số khách hàng hoạt động
- Xu hướng tăng/giảm
- Doanh thu từ khách hàng

### 5. Customer Support
**Sử dụng endpoint:** `GET /api/customers/{id}`

Khi khách hàng gọi điện, nhân viên có thể:
- Xem lịch sử đặt lịch
- Kiểm tra đơn hàng trước đó
- Tư vấn dựa trên dịch vụ đã sử dụng

---

## 🧪 Testing với cURL

### Test 1: Lấy thống kê tổng quan
```bash
curl -X GET "http://localhost:8000/api/customers/statistics" \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN" \
  -H "Accept: application/json"
```

### Test 2: Top 10 khách hàng VIP
```bash
curl -X GET "http://localhost:8000/api/customers/top-spenders?limit=10" \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN" \
  -H "Accept: application/json"
```

### Test 3: Phân tích loyalty
```bash
curl -X GET "http://localhost:8000/api/customers/loyalty" \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN" \
  -H "Accept: application/json"
```

### Test 4: Chi tiết khách hàng
```bash
curl -X GET "http://localhost:8000/api/customers/15" \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN" \
  -H "Accept: application/json"
```

### Test 5: Retention rate
```bash
curl -X GET "http://localhost:8000/api/customers/retention" \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN" \
  -H "Accept: application/json"
```

---

## ⚠️ Lưu ý quan trọng

### 1. Quyền truy cập
- **Tất cả endpoints đều yêu cầu Admin token**
- Nếu gọi với Client/Staff token → lỗi 403 Forbidden

### 2. Performance
- Với hệ thống có hàng nghìn khách hàng, nên:
  - Sử dụng pagination cho `/api/customers`
  - Cache kết quả statistics trong 5-10 phút
  - Chạy các báo cáo nặng vào ban đêm

### 3. Data Integrity
- Khách hàng bị xóa (soft delete) vẫn tính vào statistics
- `is_active = false` chỉ khóa đăng nhập, không ẩn khỏi báo cáo

### 4. Loyalty Tier Calculation
- Chỉ tính appointments có status = 'Completed'
- Không tính Pending/Cancelled

---

## 🔄 So sánh với Staff Management

| Tính năng | Staff Management | Customer Management |
|-----------|------------------|---------------------|
| **Mục đích** | Quản lý nhân viên | Quản lý khách hàng |
| **Metrics chính** | Completion rate, số lịch hẹn | Spending, loyalty tier |
| **Phân tích** | Performance, ranking | Retention, growth trend |
| **Use case** | Đánh giá nhân viên, lịch làm việc | Marketing, loyalty program |

---

## 📈 Roadmap nâng cấp

### Phase 1 (Hiện tại) ✅
- 8 endpoints cơ bản
- Phân tích loyalty tiers
- Retention rate tracking

### Phase 2 (Tương lai)
- **Segmentation:** Phân nhóm khách hàng theo hành vi
- **Churn Prediction:** Dự đoán khách hàng có nguy cơ rời bỏ
- **RFM Analysis:** Recency, Frequency, Monetary
- **Email Automation:** Tự động gửi email marketing theo segment

### Phase 3 (Advanced)
- **Machine Learning:** Dự đoán lifetime value
- **Recommendation Engine:** Gợi ý dịch vụ phù hợp
- **A/B Testing:** Test chiến dịch marketing

---

## 📞 Hỗ trợ

Nếu có thắc mắc về Customer Management System:
1. Kiểm tra file này (CUSTOMER_MANAGEMENT_GUIDE.md)
2. Xem PHAN_QUYEN_HE_THONG.md
3. Test với Postman Collection: `ZenStyle_Salon_RolesBased.postman_collection.json`

---

**Ngày cập nhật:** 2026-01-15  
**Phiên bản:** 1.0  
**Tác giả:** ZenStyle Development Team
