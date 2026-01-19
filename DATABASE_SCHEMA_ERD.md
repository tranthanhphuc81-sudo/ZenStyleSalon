# DATABASE SCHEMA & ERD - ZenStyle Salon

## Tổng Quan Dự Án

Dự án ZenStyle Salon sử dụng **12 bảng** để quản lý toàn bộ hệ thống salon bao gồm: quản lý người dùng, dịch vụ, sản phẩm, đặt lịch hẹn, đơn hàng, blog, feedback, liên hệ, cấu hình salon và khôi phục mật khẩu.

---

## Chi Tiết Các Bảng Trong Database

### 1. USERS (Người Dùng)
**Mục đích**: Quản lý tất cả người dùng trong hệ thống (Admin, Stylist, Client)

| Cột | Kiểu Dữ Liệu | Mô Tả | Ràng Buộc |
|-----|--------------|-------|-----------|
| id | BIGINT UNSIGNED | Mã người dùng | PRIMARY KEY, AUTO_INCREMENT |
| name | VARCHAR(255) | Tên đầy đủ | NOT NULL |
| username | VARCHAR(255) | Tên đăng nhập | UNIQUE, NOT NULL |
| email | VARCHAR(255) | Email | UNIQUE, NOT NULL |
| password | VARCHAR(255) | Mật khẩu (đã mã hóa) | NOT NULL |
| role | ENUM | Vai trò: 'Admin', 'Stylist', 'Client' | DEFAULT 'Client' |
| phone_number | VARCHAR(255) | Số điện thoại | NULLABLE |
| is_active | BOOLEAN | Trạng thái hoạt động | DEFAULT true |
| avatar | VARCHAR(255) | Đường dẫn ảnh đại diện | NULLABLE |
| remember_token | VARCHAR(100) | Token ghi nhớ đăng nhập | NULLABLE |
| created_at | TIMESTAMP | Thời gian tạo | AUTO |
| updated_at | TIMESTAMP | Thời gian cập nhật | AUTO |

**Indexes**:
- PRIMARY KEY (id)
- UNIQUE KEY (username)
- UNIQUE KEY (email)

---

### 2. SERVICES (Dịch Vụ)
**Mục đích**: Quản lý các dịch vụ salon cung cấp

| Cột | Kiểu Dữ Liệu | Mô Tả | Ràng Buộc |
|-----|--------------|-------|-----------|
| id | BIGINT UNSIGNED | Mã dịch vụ | PRIMARY KEY, AUTO_INCREMENT |
| service_name | VARCHAR(255) | Tên dịch vụ | NOT NULL |
| price | DECIMAL(10,2) | Giá dịch vụ | NOT NULL |
| duration_minutes | INTEGER | Thời gian thực hiện (phút) | NOT NULL |
| category | VARCHAR(255) | Danh mục dịch vụ | NOT NULL |
| image | VARCHAR(255) | Đường dẫn hình ảnh | NULLABLE |
| created_at | TIMESTAMP | Thời gian tạo | AUTO |
| updated_at | TIMESTAMP | Thời gian cập nhật | AUTO |

**Indexes**:
- PRIMARY KEY (id)

---

### 3. PRODUCTS (Sản Phẩm)
**Mục đích**: Quản lý sản phẩm bán tại salon

| Cột | Kiểu Dữ Liệu | Mô Tả | Ràng Buộc |
|-----|--------------|-------|-----------|
| id | BIGINT UNSIGNED | Mã sản phẩm | PRIMARY KEY, AUTO_INCREMENT |
| product_name | VARCHAR(255) | Tên sản phẩm | NOT NULL |
| category | VARCHAR(255) | Danh mục sản phẩm | NOT NULL |
| image | VARCHAR(255) | Đường dẫn hình ảnh | NULLABLE |
| description | TEXT | Mô tả sản phẩm | NULLABLE |
| stock_quantity | INTEGER | Số lượng tồn kho | DEFAULT 0 |
| unit_price | DECIMAL(10,2) | Đơn giá | NOT NULL |
| created_at | TIMESTAMP | Thời gian tạo | AUTO |
| updated_at | TIMESTAMP | Thời gian cập nhật | AUTO |

**Indexes**:
- PRIMARY KEY (id)

---

### 4. APPOINTMENTS (Lịch Hẹn)
**Mục đích**: Quản lý lịch đặt hẹn giữa khách hàng và stylist

| Cột | Kiểu Dữ Liệu | Mô Tả | Ràng Buộc |
|-----|--------------|-------|-----------|
| appointment_id | BIGINT UNSIGNED | Mã lịch hẹn | PRIMARY KEY, AUTO_INCREMENT |
| client_id | BIGINT UNSIGNED | Mã khách hàng | FOREIGN KEY → users(id) |
| staff_id | BIGINT UNSIGNED | Mã nhân viên | FOREIGN KEY → users(id) |
| appointment_date | DATETIME | Ngày giờ bắt đầu | NOT NULL |
| end_time | DATETIME | Ngày giờ kết thúc | NULLABLE |
| status | ENUM | Trạng thái: 'Pending', 'Confirmed', 'Completed', 'Cancelled' | DEFAULT 'Pending' |
| total_amount | DECIMAL(10,2) | Tổng tiền | DEFAULT 0 |
| notes | TEXT | Ghi chú | NULLABLE |
| created_at | TIMESTAMP | Thời gian tạo | AUTO |
| updated_at | TIMESTAMP | Thời gian cập nhật | AUTO |

**Indexes**:
- PRIMARY KEY (appointment_id)
- FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE
- FOREIGN KEY (staff_id) REFERENCES users(id) ON DELETE CASCADE

---

### 5. APPOINTMENT_DETAILS (Chi Tiết Lịch Hẹn)
**Mục đích**: Lưu chi tiết các dịch vụ trong mỗi lịch hẹn (Many-to-Many relationship)

| Cột | Kiểu Dữ Liệu | Mô Tả | Ràng Buộc |
|-----|--------------|-------|-----------|
| id | BIGINT UNSIGNED | Mã chi tiết | PRIMARY KEY, AUTO_INCREMENT |
| appointment_id | BIGINT UNSIGNED | Mã lịch hẹn | FOREIGN KEY → appointments(appointment_id) |
| service_id | BIGINT UNSIGNED | Mã dịch vụ | FOREIGN KEY → services(id) |
| service_price | DECIMAL(10,2) | Giá dịch vụ tại thời điểm đặt | NOT NULL |
| created_at | TIMESTAMP | Thời gian tạo | AUTO |
| updated_at | TIMESTAMP | Thời gian cập nhật | AUTO |

**Indexes**:
- PRIMARY KEY (id)
- FOREIGN KEY (appointment_id) REFERENCES appointments(appointment_id) ON DELETE CASCADE
- FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE

---

### 6. ORDERS (Đơn Hàng)
**Mục đích**: Quản lý đơn hàng mua sản phẩm

| Cột | Kiểu Dữ Liệu | Mô Tả | Ràng Buộc |
|-----|--------------|-------|-----------|
| id | BIGINT UNSIGNED | Mã đơn hàng | PRIMARY KEY, AUTO_INCREMENT |
| client_id | BIGINT UNSIGNED | Mã khách hàng | FOREIGN KEY → users(id) |
| total_amount | DECIMAL(10,2) | Tổng tiền | DEFAULT 0 |
| status | ENUM | Trạng thái: 'Pending', 'Processing', 'Completed', 'Cancelled' | DEFAULT 'Pending' |
| payment_method | ENUM | Phương thức: 'COD', 'VNPay', 'MoMo', 'BankTransfer' | DEFAULT 'COD' |
| payment_status | ENUM | Trạng thái thanh toán: 'Unpaid', 'Paid', 'Refunded' | DEFAULT 'Unpaid' |
| payment_transaction_id | VARCHAR(255) | Mã giao dịch thanh toán | NULLABLE |
| paid_at | TIMESTAMP | Thời gian thanh toán | NULLABLE |
| shipping_address | VARCHAR(255) | Địa chỉ giao hàng | NULLABLE |
| phone_number | VARCHAR(255) | Số điện thoại nhận hàng | NULLABLE |
| notes | TEXT | Ghi chú | NULLABLE |
| created_at | TIMESTAMP | Thời gian tạo | AUTO |
| updated_at | TIMESTAMP | Thời gian cập nhật | AUTO |

**Indexes**:
- PRIMARY KEY (id)
- FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE

---

### 7. ORDER_DETAILS (Chi Tiết Đơn Hàng)
**Mục đích**: Lưu chi tiết sản phẩm trong mỗi đơn hàng (Many-to-Many relationship)

| Cột | Kiểu Dữ Liệu | Mô Tả | Ràng Buộc |
|-----|--------------|-------|-----------|
| id | BIGINT UNSIGNED | Mã chi tiết | PRIMARY KEY, AUTO_INCREMENT |
| order_id | BIGINT UNSIGNED | Mã đơn hàng | FOREIGN KEY → orders(id) |
| product_id | BIGINT UNSIGNED | Mã sản phẩm | FOREIGN KEY → products(id) |
| quantity | INTEGER | Số lượng | NOT NULL |
| unit_price | DECIMAL(10,2) | Đơn giá tại thời điểm đặt | NOT NULL |
| subtotal | DECIMAL(10,2) | Thành tiền | NOT NULL |
| created_at | TIMESTAMP | Thời gian tạo | AUTO |
| updated_at | TIMESTAMP | Thời gian cập nhật | AUTO |

**Indexes**:
- PRIMARY KEY (id)
- FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
- FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE

---

### 8. BLOGS (Bài Viết Blog)
**Mục đích**: Quản lý bài viết blog về salon

| Cột | Kiểu Dữ Liệu | Mô Tả | Ràng Buộc |
|-----|--------------|-------|-----------|
| id | BIGINT UNSIGNED | Mã blog | PRIMARY KEY, AUTO_INCREMENT |
| author_id | BIGINT UNSIGNED | Mã tác giả | FOREIGN KEY → users(id) |
| title | VARCHAR(255) | Tiêu đề | NOT NULL |
| slug | VARCHAR(255) | URL slug | UNIQUE, NOT NULL |
| content | TEXT | Nội dung | NOT NULL |
| image | VARCHAR(255) | Hình ảnh đại diện | NULLABLE |
| status | ENUM | Trạng thái: 'Draft', 'Published', 'Archived' | DEFAULT 'Draft' |
| created_at | TIMESTAMP | Thời gian tạo | AUTO |
| updated_at | TIMESTAMP | Thời gian cập nhật | AUTO |

**Indexes**:
- PRIMARY KEY (id)
- UNIQUE KEY (slug)
- FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE

---

### 9. FEEDBACKS (Đánh Giá)
**Mục đích**: Lưu đánh giá của khách hàng về dịch vụ

| Cột | Kiểu Dữ Liệu | Mô Tả | Ràng Buộc |
|-----|--------------|-------|-----------|
| id | BIGINT UNSIGNED | Mã feedback | PRIMARY KEY, AUTO_INCREMENT |
| appointment_id | BIGINT UNSIGNED | Mã lịch hẹn | FOREIGN KEY → appointments(appointment_id) |
| rating | INTEGER | Số sao đánh giá (1-5) | NOT NULL |
| comments | TEXT | Nhận xét | NULLABLE |
| created_at | TIMESTAMP | Thời gian tạo | AUTO |
| updated_at | TIMESTAMP | Thời gian cập nhật | AUTO |

**Indexes**:
- PRIMARY KEY (id)
- FOREIGN KEY (appointment_id) REFERENCES appointments(appointment_id) ON DELETE CASCADE

---

### 10. CONTACTS (Liên Hệ)
**Mục đích**: Quản lý các tin nhắn liên hệ từ khách hàng

| Cột | Kiểu Dữ Liệu | Mô Tả | Ràng Buộc |
|-----|--------------|-------|-----------|
| contact_id | BIGINT UNSIGNED | Mã liên hệ | PRIMARY KEY, AUTO_INCREMENT |
| name | VARCHAR(255) | Tên người liên hệ | NOT NULL |
| email | VARCHAR(255) | Email | NOT NULL |
| phone | VARCHAR(255) | Số điện thoại | NULLABLE |
| message | TEXT | Nội dung tin nhắn | NOT NULL |
| status | ENUM | Trạng thái: 'New', 'Read', 'Replied', 'Resolved' | DEFAULT 'New' |
| admin_reply | TEXT | Phản hồi từ admin | NULLABLE |
| replied_by | BIGINT UNSIGNED | Admin trả lời | FOREIGN KEY → users(id) |
| replied_at | TIMESTAMP | Thời gian trả lời | NULLABLE |
| created_at | TIMESTAMP | Thời gian tạo | AUTO |
| updated_at | TIMESTAMP | Thời gian cập nhật | AUTO |

**Indexes**:
- PRIMARY KEY (contact_id)
- FOREIGN KEY (replied_by) REFERENCES users(id) ON DELETE SET NULL

---

### 11. SALON_SETTINGS (Cấu Hình Salon)
**Mục đích**: Quản lý các thiết lập và cấu hình của salon (capacity limits, working hours, v.v.)

| Cột | Kiểu Dữ Liệu | Mô Tả | Ràng Buộc |
|-----|--------------|-------|-----------|
| id | BIGINT UNSIGNED | Mã setting | PRIMARY KEY, AUTO_INCREMENT |
| key | VARCHAR(255) | Tên setting (unique key) | UNIQUE, NOT NULL |
| value | TEXT | Giá trị setting | NOT NULL |
| type | VARCHAR(255) | Kiểu dữ liệu: string, integer, boolean, json, float | DEFAULT 'string' |
| description | TEXT | Mô tả chức năng của setting | NULLABLE |
| created_at | TIMESTAMP | Thời gian tạo | AUTO |
| updated_at | TIMESTAMP | Thời gian cập nhật | AUTO |

**Indexes**:
- PRIMARY KEY (id)
- UNIQUE KEY (key)

**Default Settings**:
- `max_concurrent_appointments`: 5 (Tối đa 5 khách cùng lúc)
- `max_daily_appointments`: 30 (Tối đa 30 lịch hẹn/ngày)
- `working_hours_start`: '09:00' (Giờ mở cửa)
- `working_hours_end`: '18:00' (Giờ đóng cửa)
- `enable_capacity_check`: true (Bật kiểm tra capacity)
- `capacity_warning_threshold`: 80 (Cảnh báo ở 80%)
- `enable_waiting_list`: false (Tắt waiting list)

---

### 12. PASSWORD_RESET_TOKENS (Token Khôi Phục Mật Khẩu)
**Mục đích**: Quản lý token để khôi phục mật khẩu khi người dùng quên

| Cột | Kiểu Dữ Liệu | Mô Tả | Ràng Buộc |
|-----|--------------|-------|-----------|
| email | VARCHAR(255) | Email người dùng | PRIMARY KEY, INDEX |
| token | VARCHAR(255) | Token đã hash | NOT NULL |
| created_at | TIMESTAMP | Thời gian tạo token | NULLABLE |

**Indexes**:
- PRIMARY KEY (email)
- INDEX (email)

**Đặc điểm**:
- Mỗi email chỉ có 1 token active (token mới ghi đè token cũ)
- Token hết hạn sau 60 phút (reset code) hoặc 15 phút (reset token)
- Token tự động xóa sau khi reset password thành công
- Sử dụng Hash::make() để mã hóa token

---

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ APPOINTMENTS : "client_id"
    USERS ||--o{ APPOINTMENTS : "staff_id"
    USERS ||--o{ ORDERS : "client_id"
    USERS ||--o{ BLOGS : "author_id"
    USERS ||--o{ CONTACTS : "replied_by"
    USERS ||--o| PASSWORD_RESET_TOKENS : "email"
    
    APPOINTMENTS ||--o{ APPOINTMENT_DETAILS : "has"
    APPOINTMENTS ||--o{ FEEDBACKS : "receives"
    
    SERVICES ||--o{ APPOINTMENT_DETAILS : "included_in"
    
    ORDERS ||--o{ ORDER_DETAILS : "has"
    
    PRODUCTS ||--o{ ORDER_DETAILS : "included_in"
    
    USERS {
        bigint id PK
        string name
        string username UK
        string email UK
        string password
        enum role
        string phone_number
        boolean is_active
        string avatar
        timestamp created_at
        timestamp updated_at
    }
    
    SERVICES {
        bigint id PK
        string service_name
        decimal price
        int duration_minutes
        string category
        string image
        timestamp created_at
        timestamp updated_at
    }
    
    PRODUCTS {
        bigint id PK
        string product_name
        string category
        string image
        text description
        int stock_quantity
        decimal unit_price
        timestamp created_at
        timestamp updated_at
    }
    
    APPOINTMENTS {
        bigint appointment_id PK
        bigint client_id FK
        bigint staff_id FK
        datetime appointment_date
        datetime end_time
        enum status
        decimal total_amount
        text notes
        timestamp created_at
        timestamp updated_at
    }
    
    APPOINTMENT_DETAILS {
        bigint id PK
        bigint appointment_id FK
        bigint service_id FK
        decimal service_price
        timestamp created_at
        timestamp updated_at
    }
    
    ORDERS {
        bigint id PK
        bigint client_id FK
        decimal total_amount
        enum status
        enum payment_method
        enum payment_status
        string payment_transaction_id
        timestamp paid_at
        string shipping_address
        string phone_number
        text notes
        timestamp created_at
        timestamp updated_at
    }
    
    ORDER_DETAILS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        int quantity
        decimal unit_price
        decimal subtotal
        timestamp created_at
        timestamp updated_at
    }
    
    BLOGS {
        bigint id PK
        bigint author_id FK
        string title
        string slug UK
        text content
        string image
        enum status
        timestamp created_at
        timestamp updated_at
    }
    
    FEEDBACKS {
        bigint id PK
        bigint appointment_id FK
        int rating
        text comments
        timestamp created_at
        timestamp updated_at
    }
    
    CONTACTS {
        bigint contact_id PK
        string name
        string email
        string phone
        text message
        enum status
        text admin_reply
        bigint replied_by FK
        timestamp replied_at
        timestamp created_at
        timestamp updated_at
    }
    
    SALON_SETTINGS {
        bigint id PK
        string key UK
        text value
        string type
        text description
        timestamp created_at
        timestamp updated_at
    }
    
    PASSWORD_RESET_TOKENS {
        string email PK
        string token
        timestamp created_at
    }
```

---

## Mối Quan Hệ Giữa Các Bảng

### 1. USERS (Trung Tâm)
- **1-N với APPOINTMENTS**: Một user có thể là client hoặc staff trong nhiều lịch hẹn
- **1-N với ORDERS**: Một client có thể có nhiều đơn hàng
- **1-N với BLOGS**: Một admin/staff có thể viết nhiều blog
- **1-N với CONTACTS**: Một admin có thể trả lời nhiều liên hệ

### 2. APPOINTMENTS
- **N-1 với USERS**: Nhiều lịch hẹn thuộc về một client
- **N-1 với USERS**: Nhiều lịch hẹn được xử lý bởi một staff
- **1-N với APPOINTMENT_DETAILS**: Một lịch hẹn có nhiều dịch vụ
- **1-N với FEEDBACKS**: Một lịch hẹn có thể có nhiều feedback

### 3. APPOINTMENT_DETAILS (Pivot Table)
- **N-1 với APPOINTMENTS**: Nhiều chi tiết thuộc một lịch hẹn
- **N-1 với SERVICES**: Nhiều chi tiết liên quan đến một dịch vụ
- **Mối quan hệ M-N**: Kết nối APPOINTMENTS và SERVICES

### 4. ORDERS
- **N-1 với USERS**: Nhiều đơn hàng thuộc về một client
- **1-N với ORDER_DETAILS**: Một đơn hàng có nhiều sản phẩm

### 5. ORDER_DETAILS (Pivot Table)
- **N-1 với ORDERS**: Nhiều chi tiết thuộc một đơn hàng
- **N-1 với PRODUCTS**: Nhiều chi tiết liên quan đến một sản phẩm
- **Mối quan hệ M-N**: Kết nối ORDERS và PRODUCTS

### 6. BLOGS
- **N-1 với USERS**: Nhiều blog được viết bởi một author

### 7. FEEDBACKS
- **N-1 với APPOINTMENTS**: Nhiều feedback thuộc về một lịch hẩn

### 8. CONTACTS
- **N-1 với USERS**: Nhiều liên hệ được trả lời bởi một admin

### 9. SALON_SETTINGS (Bảng độc lập)
- **Không có foreign key**: Bảng cấu hình độc lập
- **Mục đích**: Lưu trữ các thiết lập toàn cục của salon
- **Sử dụng**: Kiểm tra capacity limits, working hours trong các middleware và controllers

### 10. PASSWORD_RESET_TOKENS
- **N-1 với USERS** (qua email): Mỗi user có thể có 1 token reset
- **Tự động xóa**: Token xóa sau khi sử dụng hoặc hết hạn
- **Soft relationship**: Không dùng foreign key để tránh cascade delete

---

## ERD Dạng Text (ASCII)

```
┌─────────────────┐
│     USERS       │
│─────────────────│
│ • id (PK)       │
│ • name          │
│ • username (UK) │
│ • email (UK)    │
│ • role          │
│ • phone_number  │
│ • is_active     │
│ • avatar        │
└─────────────────┘
    │    │    │    │
    │    │    │    └──────────────────┐
    │    │    │                       │
    │    │    └───────────┐           │
    │    │                │           │
    │    └──────┐         │           │
    │           ▼         ▼           ▼
    │    ┌─────────┐ ┌─────────┐ ┌──────────┐
    │    │ ORDERS  │ │  BLOGS  │ │ CONTACTS │
    │    │─────────│ │─────────│ │──────────│
    │    │ • id    │ │ • id    │ │ • id     │
    │    │ • client│ │ • author│ │ • replied│
    │    └─────────┘ └─────────┘ └──────────┘
    │           │
    │           ▼
    │    ┌──────────────┐
    │    │ORDER_DETAILS │
    │    │──────────────│
    │    │ • order_id   │
    │    │ • product_id │
    │    └──────────────┘
    │           │
    │           ▼
    │    ┌─────────────┐
    │    │  PRODUCTS   │
    │    │─────────────│
    │    │ • id (PK)   │
    │    │ • name      │
    │    │ • price     │
    │    └─────────────┘
    │
    ▼
┌────────────────────┐
│   APPOINTMENTS     │
│────────────────────│
│ • id (PK)          │
│ • client_id (FK)   │
│ • staff_id (FK)    │
│ • appointment_date │
│ • status           │
└────────────────────┘
    │           │
    │           └────────────┐
    │                        │
    ▼                        ▼
┌──────────────────┐  ┌─────────────┐
│APPOINTMENT_DETAIL│  │  FEEDBACKS  │
│──────────────────│  │─────────────│
│ • appointment_id │  │ • appt_id   │
│ • service_id     │  │ • rating    │
└──────────────────┘  │ • comments  │
    │                 └─────────────┘
    ▼
┌─────────────┐
│  SERVICES   │
│─────────────│
│ • id (PK)   │
│ • name      │
│ • price     │
│ • duration  │
└─────────────┘

         ┌────────────────┐
         │ SALON_SETTINGS │
         │────────────────│
         │ • id (PK)      │
         │ • key (UK)     │
         │ • value        │
         │ • type         │
         └────────────────┘
         (Independent table)
```

---

## Bảng Tham Chiếu Nhanh: Foreign Keys

| Bảng Con | Cột Foreign Key | Bảng Cha | Cột Tham Chiếu | ON DELETE |
|----------|----------------|----------|----------------|-----------|
| appointments | client_id | users | id | CASCADE |
| appointments | staff_id | users | id | CASCADE |
| appointment_details | appointment_id | appointments | appointment_id | CASCADE |
| appointment_details | service_id | services | id | CASCADE |
| orders | client_id | users | id | CASCADE |
| order_details | order_id | orders | id | CASCADE |
| order_det
- Bảng `salon_settings` không có foreign key (bảng độc lập)
- Bảng `password_reset_tokens` không dùng foreign key (soft relationship qua email
| blogs | author_id | users | id | CASCADE |
| feedbacks | appointment_id | appointments | appointment_id | CASCADE |
| contacts | replied_by | users | id | SET NULL |

**Lưu ý**: Bảng `salon_settings` không có foreign key (bảng độc lập)

---

## Các Enum Values

### Users.role
- `Admin`: Quản trị viên
- `Stylist`: Nhân viên stylist
- `Client`: Khách hàng

### Appointments.status
- `Pending`: Chờ xác nhận
- `Confirmed`: Đã xác nhận
- `Completed`: Đã hoàn thành
- `Cancelled`: Đã hủy

### Orders.status
- `Pending`: Chờ xử lý
- `Processing`: Đang xử lý
- `Completed`: Đã hoàn thành
- `Cancelled`: Đã hủy

### Orders.payment_method
- `COD`: Thanh toán khi nhận hàng
- `VNPay`: Thanh toán qua VNPay
- `MoMo`: Thanh toán qua MoMo
- `BankTransfer`: Chuyển khoản ngân hàng

### Orders.payment_status
- `Unpaid`: Chưa thanh toán
- `Paid`: Đã thanh toán
- `Refunded`: Đã hoàn tiền

### Blogs.status
- `Draft`: Bản nháp
- `Published`: Đã xuất bản
- `Archived`: Đã lưu trữ

### Contacts.status
- `New`: Mới
- `Read`: Đã đọc
- `Replied`: Đã trả lời
- `Resolved`: Đã giải2 bảng
- **Bảng chính**: 10 bảng (users, services, products, appointments, orders, blogs, feedbacks, contacts, salon_settings, password_reset_tokens)
- **Bảng trung gian (Pivot)**: 2 bảng (appointment_details, order_details)
- **Tổng số mối quan hệ**: 10 foreign keys
- **Bảng có nhiều quan hệ nhất**: USERS (4 quan hệ + 1 soft relation)
- **Bảng độc lập**: SALON_SETTINGS, PASSWORD_RESET_TOKENS
### Số liệu thống kê:
- **Tổng số bảng**: 11 bảng
- **Bảng chính**: 9 bảng (users, services, products, appointments, orders, blogs, feedbacks, contacts, salon_settings)
- **Bảng trung gian (Pivot)**: 2 bảng (appointment_details, order_details)
- **Tổng số mối quan hệ**: 10 foreign keys
- **Bảng có nhiều quan hệ nhất**: USERS (4 quan hệ)
- **Bảng độc lập**: SALON_SETTINGS (không có foreign key)

- **Password reset**: Token-based system với expiration và rate limiting
### Kiến trúc database:
- Chuẩn hóa tới **3NF** (Third Normal Form)
- Sử dụng **Cascade Delete** cho hầu hết các quan hệ
- Sử dụng **Soft Delete** thông qua timestamps
- Hỗ trợ **Multi-tenancy** thông qua role-based system
- **Image storage**: Lưu đường dẫn file trong database, file thực tế trong storage
- **Configuration management**: Bảng salon_settings với cache support

### Bảo mật:
- Password được hash trước khi lưu
- Foreign key constraints đảm bảo referential integrity
- Enum values đảm bảo data consistency
- Unique constraints trên email, username, slug

---2 (Added password_reset_tokens table & forgot password featur

**Ngày cập nhật**: 17/01/2026  
**Phiên bản**: 1.1 (Added salon_settings table)  
**Dự án**: ZenStyle Salon Management System
