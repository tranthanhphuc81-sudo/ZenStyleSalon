# 🔧 KHẮC PHỤC LỖI 500: "Route [login] not defined"

## ✅ ĐÃ SỬA XONG!

### Kết quả test:
```
[Test 1] POST /api/products (NO TOKEN)
Response: {"message":"Unauthenticated. Please login first.","error":"Authentication required"}
Status: 401 ✅

[Test 2] Login Admin
Response: {"access_token":"8|eJoDbq...","role":"Admin"}
Status: 200 ✅
```

**KHÔNG CÒN LỖI 500!** Giờ chỉ còn lỗi 401 (đúng) khi không có token.

---

## 🔴 LỖI BẠN GẶP TRONG POSTMAN

Khi bạn POST `/api/products` với body:
```json
{
    "product_name": "Dao cao râu Zen",
    "category": "Retail",
    "stock_quantity": 50
}
```

### Có 2 vấn đề:

#### ❌ **Vấn đề 1: THIẾU TOKEN**
Endpoint `/api/products` (POST) yêu cầu **authentication** (chỉ Admin/Staff mới tạo được product).

**Giải pháp:**
1. Login trước để lấy token
2. Thêm token vào Header

#### ❌ **Vấn đề 2: THIẾU FIELD `unit_price`**
ProductController yêu cầu 4 fields bắt buộc:
- `product_name` ✅
- `category` ✅
- `stock_quantity` ✅
- `unit_price` ❌ **THIẾU**

---

## 🚀 CÁCH SỬA TRONG POSTMAN

### **Bước 1: Login để lấy Token**

```
POST http://localhost:8000/api/login

Headers:
  Accept: application/json
  Content-Type: application/json

Body (JSON):
{
    "email": "admin@zenstyle.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "access_token": "8|eJoDbqDCThKOukakIyxhxoXcDs0TAkRkHtskoQDE00a49eb2",
    "token_type": "Bearer",
    "role": "Admin"
}
```

**👉 COPY giá trị `access_token`**

---

### **Bước 2: Thêm Token vào Request**

Trong Postman, request POST `/api/products`:

**Tab "Authorization":**
- Type: **Bearer Token**
- Token: **Paste token vừa copy** (VD: `8|eJoDbqDCThKO...`)

HOẶC thêm vào **Headers**:
```
Authorization: Bearer 8|eJoDbqDCThKOukakIyxhxoXcDs0TAkRkHtskoQDE00a49eb2
```

---

### **Bước 3: Sửa Body - Thêm unit_price**

```json
{
    "product_name": "Dao cao râu Zen",
    "category": "Retail",
    "stock_quantity": 50,
    "unit_price": 150000
}
```

---

### **Bước 4: Send Request**

```
POST http://localhost:8000/api/products

Headers:
  Accept: application/json
  Content-Type: application/json
  Authorization: Bearer 8|eJoDbqDCThKO...

Body (JSON):
{
    "product_name": "Dao cao râu Zen",
    "category": "Retail",
    "stock_quantity": 50,
    "unit_price": 150000
}
```

**Expected Response (201 Created):**
```json
{
    "message": "Product created successfully",
    "data": {
        "id": 2,
        "product_name": "Dao cao râu Zen",
        "category": "Retail",
        "stock_quantity": 50,
        "unit_price": "150000.00",
        "created_at": "2026-01-15T00:40:00.000000Z",
        "updated_at": "2026-01-15T00:40:00.000000Z"
    }
}
```

---

## 📋 CHECKLIST

- [ ] Server đang chạy (`php artisan serve`)
- [ ] Đã login và lấy được token
- [ ] Token đã được thêm vào Authorization header
- [ ] Body có đầy đủ 4 fields: `product_name`, `category`, `stock_quantity`, `unit_price`
- [ ] Headers có `Accept: application/json` và `Content-Type: application/json`

---

## ❌ CÁC LỖI CÓ THỂ GẶP

### **Lỗi 401: Unauthenticated**
```json
{
    "message": "Unauthenticated. Please login first.",
    "error": "Authentication required"
}
```
**Nguyên nhân:** Không có token hoặc token sai  
**Fix:** Login lại và copy token mới

---

### **Lỗi 422: Validation Failed**
```json
{
    "message": "The unit price field is required.",
    "errors": {
        "unit_price": ["The unit price field is required."]
    }
}
```
**Nguyên nhân:** Thiếu field `unit_price`  
**Fix:** Thêm `"unit_price": 150000` vào Body

---

### **Lỗi 403: Forbidden**
```json
{
    "message": "Unauthorized: You do not have permission",
    "your_role": "Client",
    "required_roles": ["Admin", "Stylist"]
}
```
**Nguyên nhân:** Đang login bằng tài khoản Client  
**Fix:** Login bằng Admin hoặc Stylist

---

## 🎯 TEST NHANH

Chạy file `test_fix.bat` để lấy token tự động:
```bash
cd d:\XAMPP\htdocs\ZenStyleSalon
.\test_fix.bat
```

Token sẽ được lưu vào `login_response.json`. Copy và dùng trong Postman.

---

## 🔧 NẾU VẪN GẶP LỖI 500

1. **Clear cache:**
```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

2. **Restart server:**
   - Tắt terminal đang chạy `php artisan serve`
   - Chạy lại: `php artisan serve`

3. **Kiểm tra file đã được sửa:**
   - `bootstrap/app.php` - Exception handler
   - `config/auth.php` - Sanctum guard

---

**Status:** ✅ Đã sửa xong  
**Last Updated:** 2026-01-15 00:40
