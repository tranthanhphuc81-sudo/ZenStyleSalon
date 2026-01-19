# 📬 HỆ THỐNG QUẢN LÝ TIN NHẮN LIÊN HỆ

## 📋 TỔNG QUAN

Hệ thống quản lý tin nhắn liên hệ từ khách hàng qua trang Contact. Hỗ trợ:
- ✅ Khách truy cập gửi tin nhắn (không cần đăng nhập)
- ✅ Admin/Staff xem, trả lời, quản lý tin nhắn
- ✅ Theo dõi trạng thái: New → Read → Replied → Resolved
- ✅ Thống kê tin nhắn

---

## 🔐 PHÂN QUYỀN

### 👥 **PUBLIC (Không cần đăng nhập)**
- ✅ Gửi tin nhắn liên hệ từ trang Contact

### 💼 **STAFF/ADMIN**
- ✅ Xem danh sách tất cả tin nhắn
- ✅ Xem chi tiết tin nhắn
- ✅ Trả lời tin nhắn khách hàng
- ✅ Cập nhật trạng thái tin nhắn

### 👑 **ADMIN ONLY**
- ✅ Xóa tin nhắn
- ✅ Xem thống kê tin nhắn

---

## 🛣️ API ENDPOINTS

### 📤 **PUBLIC - Gửi tin nhắn**

```http
POST /api/contact
Content-Type: application/json
```

**Request Body:**
```json
{
  "name": "Nguyễn Văn A",
  "email": "customer@example.com",
  "phone": "0901234567",
  "message": "Tôi muốn hỏi về dịch vụ cắt tóc..."
}
```

**Response (201):**
```json
{
  "message": "Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.",
  "data": {
    "contact_id": 1,
    "name": "Nguyễn Văn A",
    "email": "customer@example.com",
    "phone": "0901234567",
    "message": "Tôi muốn hỏi về dịch vụ cắt tóc...",
    "status": "New",
    "created_at": "2026-01-16T10:30:00.000000Z",
    "updated_at": "2026-01-16T10:30:00.000000Z"
  }
}
```

---

### 📥 **STAFF/ADMIN - Xem danh sách tin nhắn**

```http
GET /api/contacts
Authorization: Bearer {token}
```

**Query Parameters:**
- `status` - Lọc theo trạng thái: New, Read, Replied, Resolved
- `search` - Tìm kiếm theo tên, email, nội dung
- `from_date` - Lọc từ ngày (YYYY-MM-DD)
- `to_date` - Lọc đến ngày (YYYY-MM-DD)
- `per_page` - Số tin nhắn mỗi trang (default: 15)

**Ví dụ:**
```http
GET /api/contacts?status=New&per_page=10
GET /api/contacts?search=Nguyễn&from_date=2026-01-01
```

**Response (200):**
```json
{
  "message": "Contacts retrieved successfully",
  "data": {
    "current_page": 1,
    "data": [
      {
        "contact_id": 5,
        "name": "Trần Thị B",
        "email": "b@example.com",
        "phone": "0987654321",
        "message": "Làm thế nào để đặt lịch hẹn?",
        "status": "New",
        "admin_reply": null,
        "replied_by": null,
        "replied_at": null,
        "created_at": "2026-01-16T14:20:00.000000Z",
        "updated_at": "2026-01-16T14:20:00.000000Z",
        "replied_by_user": null
      },
      {
        "contact_id": 4,
        "name": "Nguyễn Văn A",
        "email": "a@example.com",
        "phone": "0901234567",
        "message": "Giá dịch vụ nhuộm tóc là bao nhiêu?",
        "status": "Replied",
        "admin_reply": "Giá dịch vụ nhuộm tóc từ 500.000đ - 2.000.000đ tùy loại thuốc nhuộm.",
        "replied_by": 1,
        "replied_at": "2026-01-16T15:00:00.000000Z",
        "created_at": "2026-01-16T10:30:00.000000Z",
        "updated_at": "2026-01-16T15:00:00.000000Z",
        "replied_by_user": {
          "id": 1,
          "name": "Admin",
          "email": "admin@zenstyle.com",
          "role": "Admin"
        }
      }
    ],
    "per_page": 15,
    "total": 2
  }
}
```

---

### 📄 **STAFF/ADMIN - Xem chi tiết tin nhắn**

```http
GET /api/contacts/{id}
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "message": "Contact details retrieved successfully",
  "data": {
    "contact_id": 1,
    "name": "Nguyễn Văn A",
    "email": "customer@example.com",
    "phone": "0901234567",
    "message": "Tôi muốn hỏi về dịch vụ cắt tóc...",
    "status": "Read",
    "admin_reply": null,
    "replied_by": null,
    "replied_at": null,
    "created_at": "2026-01-16T10:30:00.000000Z",
    "updated_at": "2026-01-16T10:35:00.000000Z",
    "replied_by_user": null
  }
}
```

**Lưu ý:** Khi xem chi tiết, tin nhắn status="New" sẽ tự động chuyển sang status="Read"

---

### 💬 **STAFF/ADMIN - Trả lời tin nhắn**

```http
POST /api/contacts/{id}/reply
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "admin_reply": "Cảm ơn bạn đã liên hệ. Dịch vụ cắt tóc của chúng tôi có giá từ 150.000đ - 500.000đ tùy theo kiểu cắt."
}
```

**Response (200):**
```json
{
  "message": "Reply sent successfully",
  "data": {
    "contact_id": 1,
    "name": "Nguyễn Văn A",
    "email": "customer@example.com",
    "phone": "0901234567",
    "message": "Tôi muốn hỏi về dịch vụ cắt tóc...",
    "status": "Replied",
    "admin_reply": "Cảm ơn bạn đã liên hệ. Dịch vụ cắt tóc của chúng tôi có giá từ 150.000đ - 500.000đ tùy theo kiểu cắt.",
    "replied_by": 1,
    "replied_at": "2026-01-16T11:00:00.000000Z",
    "replied_by_user": {
      "id": 1,
      "name": "Admin",
      "email": "admin@zenstyle.com",
      "role": "Admin"
    }
  }
}
```

---

### 🔄 **STAFF/ADMIN - Cập nhật trạng thái**

```http
PUT /api/contacts/{id}/status
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "status": "Resolved"
}
```

**Các trạng thái hợp lệ:**
- `New` - Tin nhắn mới
- `Read` - Đã đọc
- `Replied` - Đã trả lời
- `Resolved` - Đã xử lý xong

**Response (200):**
```json
{
  "message": "Contact status updated successfully",
  "data": {
    "contact_id": 1,
    "status": "Resolved",
    ...
  }
}
```

---

### 🗑️ **ADMIN ONLY - Xóa tin nhắn**

```http
DELETE /api/contacts/{id}
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "message": "Contact deleted successfully"
}
```

---

### 📊 **ADMIN - Thống kê tin nhắn**

```http
GET /api/contacts/statistics
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "message": "Contact statistics retrieved successfully",
  "data": {
    "total_contacts": 127,
    "new_contacts": 15,
    "read_contacts": 8,
    "replied_contacts": 89,
    "resolved_contacts": 15,
    "today_contacts": 5,
    "this_week_contacts": 23,
    "this_month_contacts": 67
  }
}
```

---

## 🎨 FRONTEND - Trang Contact

**File:** `frontend/src/pages/Contact.jsx`

### Tính năng:
- ✅ Form gửi tin nhắn với validation
- ✅ Hiển thị thông báo thành công/lỗi
- ✅ Loading state khi đang gửi
- ✅ Tự động reset form sau khi gửi thành công

### Cách sử dụng:
1. Khách hàng truy cập trang Contact
2. Điền thông tin: Họ tên (*), Email (*), Số điện thoại, Tin nhắn (*)
3. Nhấn "Gửi tin nhắn"
4. Nhận thông báo xác nhận

---

## 📚 DATABASE SCHEMA

### Bảng `contacts`

| Cột | Kiểu | Mô tả |
|-----|------|-------|
| contact_id | BIGINT (PK) | ID tin nhắn |
| name | VARCHAR(255) | Tên người gửi |
| email | VARCHAR(255) | Email người gửi |
| phone | VARCHAR(20) | Số điện thoại (nullable) |
| message | TEXT | Nội dung tin nhắn |
| status | ENUM | Trạng thái: New, Read, Replied, Resolved |
| admin_reply | TEXT | Nội dung trả lời (nullable) |
| replied_by | BIGINT (FK) | ID admin/staff trả lời (nullable) |
| replied_at | TIMESTAMP | Thời gian trả lời (nullable) |
| created_at | TIMESTAMP | Thời gian tạo |
| updated_at | TIMESTAMP | Thời gian cập nhật |

**Foreign Key:**
- `replied_by` → `users.id` (ON DELETE SET NULL)

---

## 🧪 TESTING

### Test 1: Gửi tin nhắn (Public)

```bash
curl -X POST http://localhost:8000/api/contact \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "phone": "0901234567",
    "message": "This is a test message"
  }'
```

### Test 2: Xem danh sách (Admin)

```bash
curl -X GET http://localhost:8000/api/contacts \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN"
```

### Test 3: Trả lời tin nhắn (Admin)

```bash
curl -X POST http://localhost:8000/api/contacts/1/reply \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "admin_reply": "Thank you for contacting us!"
  }'
```

---

## 🚀 WORKFLOW QUY TRÌNH

```
1. KHÁCH HÀNG gửi tin nhắn từ trang Contact
   ↓
2. Tin nhắn được lưu với status = "New"
   ↓
3. ADMIN/STAFF xem danh sách tin nhắn mới
   ↓
4. Khi xem chi tiết → status tự động chuyển "Read"
   ↓
5. ADMIN/STAFF trả lời → status chuyển "Replied"
   ↓
6. Sau khi xử lý xong → cập nhật status = "Resolved"
```

---

## 💡 TÍNH NĂNG MỞ RỘNG (Tùy chọn)

### 1. Gửi Email tự động
- Khi khách hàng gửi tin nhắn → Email xác nhận
- Khi Admin trả lời → Email thông báo cho khách hàng

### 2. Dashboard Widget
- Hiển thị số tin nhắn mới trên dashboard
- Thông báo realtime khi có tin nhắn mới

### 3. Đánh dấu Priority
- Thêm cột `priority`: Low, Normal, High, Urgent
- Filter theo mức độ ưu tiên

### 4. Category/Department
- Phân loại tin nhắn: Đặt lịch, Khiếu nại, Tư vấn, Khác
- Chuyển tiếp đúng bộ phận xử lý

---

## ✅ KẾT LUẬN

**Người kiểm tra tin nhắn:** **ADMIN và STAFF**

**Quyền hạn:**
- **STAFF**: Xem, trả lời, cập nhật trạng thái
- **ADMIN**: Toàn quyền (bao gồm xóa và xem thống kê)

**Lợi ích:**
- ✅ Tăng tương tác với khách hàng
- ✅ Quản lý phản hồi tập trung
- ✅ Theo dõi hiệu quả chăm sóc khách hàng
- ✅ Cải thiện chất lượng dịch vụ
