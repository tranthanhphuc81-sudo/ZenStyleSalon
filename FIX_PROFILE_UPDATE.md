# ✅ FIX: CẬP NHẬT PROFILE KHÁCH HÀNG

## 🐛 VẤN ĐỀ

Tab cập nhật profile trong trang khách hàng không hoạt động.

## 🔧 CÁC THAY ĐỔI ĐÃ THỰC HIỆN

### 1. **User Model** (app/Models/User.php)

✅ Thêm accessor `getAvatarUrlAttribute()` để tự động tạo URL đầy đủ cho avatar
✅ Thêm `avatar_url` vào `$appends` để trả về trong JSON

```php
public function getAvatarUrlAttribute()
{
    if ($this->avatar) {
        return url('storage/' . $this->avatar);
    }
    return null;
}

protected $appends = ['avatar_url'];
```

### 2. **UserController** (app/Http/Controllers/UserController.php)

✅ Cập nhật method `profile()` trả về `avatar_url`
✅ Cập nhật method `updateProfile()` trả về `avatar_url` sau khi update

```php
'data' => [
    // ...
    'avatar' => $user->avatar,
    'avatar_url' => $user->avatar_url,
    // ...
]
```

### 3. **Frontend Profile.jsx** (frontend/src/pages/Profile.jsx)

✅ Sửa `fetchProfile()` để sử dụng `avatar_url` thay vì tự build URL
✅ Cải thiện `handleSubmit()`:
   - Đảm bảo `Content-Type: multipart/form-data` khi upload avatar
   - Thêm error handling chi tiết hơn
   - Hiển thị lỗi validation từ backend

**Trước:**
```jsx
avatarPreview: data.avatar ? `http://127.0.0.1:8000/storage/${data.avatar}` : null
```

**Sau:**
```jsx
avatarPreview: data.avatar_url || null
```

---

## 🎯 TÍNH NĂNG ĐÃ HOẠT ĐỘNG

### **Khách hàng có thể:**

1. ✅ Xem thông tin profile hiện tại
2. ✅ Cập nhật tên hiển thị
3. ✅ Cập nhật số điện thoại
4. ✅ Đổi mật khẩu (với xác nhận)
5. ✅ Upload/thay đổi avatar
6. ✅ Xem avatar hiện tại

### **API Endpoints:**

```http
GET /api/profile
Authorization: Bearer {token}
```

**Response:**
```json
{
  "message": "Profile retrieved successfully",
  "data": {
    "id": 5,
    "name": "Nguyễn Văn A",
    "username": "customer1",
    "email": "customer@example.com",
    "role": "Client",
    "phone_number": "0909123456",
    "avatar": "avatars/abc123.jpg",
    "avatar_url": "http://localhost:8000/storage/avatars/abc123.jpg",
    "is_active": true,
    "created_at": "2026-01-16T10:00:00.000000Z"
  }
}
```

---

```http
PUT /api/profile
Authorization: Bearer {token}
Content-Type: multipart/form-data

Body:
- name: "Nguyễn Văn A Updated"
- phone_number: "0901234567"
- password: "newpassword123" (optional)
- password_confirmation: "newpassword123" (optional)
- avatar: [FILE] (optional)
```

**Response:**
```json
{
  "message": "Profile updated successfully",
  "data": {
    "id": 5,
    "name": "Nguyễn Văn A Updated",
    "username": "customer1",
    "email": "customer@example.com",
    "role": "Client",
    "phone_number": "0901234567",
    "avatar": "avatars/new123.jpg",
    "avatar_url": "http://localhost:8000/storage/avatars/new123.jpg"
  }
}
```

---

## 📋 VALIDATION RULES

### **Cập nhật Profile:**

| Field | Rules |
|-------|-------|
| name | sometimes\|required\|string\|max:255 |
| phone_number | nullable\|string\|max:20 |
| password | sometimes\|required\|string\|min:8\|confirmed |
| password_confirmation | required_with:password |
| avatar | nullable\|image\|mimes:jpeg,png,jpg,gif\|max:2048 |

### **Lưu ý:**

- Email **không thể** thay đổi
- Username **không thể** thay đổi
- Mật khẩu là **tùy chọn** - chỉ cập nhật khi điền
- Avatar tối đa **2MB**
- Avatar cũ sẽ bị xóa khi upload avatar mới

---

## 🧪 KIỂM TRA

### Test 1: Cập nhật tên và số điện thoại

1. Login với tài khoản Client
2. Vào trang Profile
3. Thay đổi tên và số điện thoại
4. Click "Lưu thay đổi"
5. ✅ Thông báo thành công
6. ✅ Dữ liệu được cập nhật

### Test 2: Đổi mật khẩu

1. Nhập mật khẩu mới (min 8 ký tự)
2. Nhập lại mật khẩu xác nhận
3. Click "Lưu thay đổi"
4. ✅ Mật khẩu được đổi
5. ✅ Có thể login bằng mật khẩu mới

### Test 3: Upload avatar

1. Click icon camera trên avatar
2. Chọn file ảnh (JPEG, PNG, JPG, GIF)
3. ✅ Preview ảnh hiển thị ngay
4. Click "Lưu thay đổi"
5. ✅ Avatar được upload
6. ✅ Ảnh hiển thị trên profile

### Test 4: Validation

**Test mật khẩu không khớp:**
- Nhập password: "test1234"
- Nhập confirmation: "test5678"
- ✅ Hiển thị lỗi: "Mật khẩu xác nhận không khớp!"

**Test mật khẩu quá ngắn:**
- Nhập password: "123"
- ✅ Backend trả về lỗi validation

**Test file quá lớn:**
- Upload ảnh > 2MB
- ✅ Backend trả về lỗi validation

---

## 📂 CẤU TRÚC FILE AVATAR

```
ZenStyleSalon/
├── storage/
│   └── app/
│       └── public/
│           └── avatars/         # Avatar được lưu ở đây
│               ├── user1.jpg
│               ├── user2.png
│               └── ...
├── public/
│   └── storage -> ../storage/app/public  # Symbolic link
```

**URL truy cập:**
```
http://localhost:8000/storage/avatars/user1.jpg
```

---

## 🔒 BẢO MẬT

### **Middleware Protection:**

```php
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [UserController::class, 'profile']);
    Route::put('/profile', [UserController::class, 'updateProfile']);
});
```

### **User chỉ có thể:**

- ✅ Xem profile của chính mình
- ✅ Cập nhật thông tin của chính mình
- ❌ KHÔNG thể xem/sửa profile người khác
- ❌ KHÔNG thể thay đổi email/username
- ❌ KHÔNG thể thay đổi role

---

## 🎨 UI/UX

### **Tính năng giao diện:**

1. ✅ Avatar preview khi chọn file mới
2. ✅ Loading state khi đang submit
3. ✅ Toast notification success/error
4. ✅ Form validation realtime
5. ✅ Disable email field (không cho edit)
6. ✅ Password fields optional
7. ✅ Camera icon để upload avatar
8. ✅ Responsive design

### **States:**

- **Loading:** Hiển thị spinner khi đang tải profile
- **Submitting:** Button disabled + spinner khi đang submit
- **Success:** Toast xanh + reload data
- **Error:** Toast đỏ + hiển thị lỗi chi tiết

---

## ✅ KẾT QUẢ

Sau khi áp dụng các fix:

1. ✅ Khách hàng có thể cập nhật profile thành công
2. ✅ Upload avatar hoạt động
3. ✅ Đổi mật khẩu hoạt động
4. ✅ Validation hoạt động đúng
5. ✅ Error handling rõ ràng
6. ✅ Avatar hiển thị đúng với URL đầy đủ
7. ✅ Avatar cũ được xóa khi upload mới

**Hệ thống Profile hoàn chỉnh!** 🎉
