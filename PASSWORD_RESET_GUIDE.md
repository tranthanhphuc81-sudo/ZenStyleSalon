# PASSWORD RESET SYSTEM - Forgot Password

## Tổng Quan

Hệ thống khôi phục mật khẩu cho ZenStyle Salon cho phép người dùng đặt lại mật khẩu khi quên bằng cách xác thực qua email.

---

## 🔐 Luồng Khôi Phục Mật Khẩu

```
User quên mật khẩu
    ↓
1. Nhập email → Gửi yêu cầu
    ↓
2. Hệ thống cấp reset token (valid 60 phút)
    ↓
3. User nhập reset token + mật khẩu mới
    ↓
4. Hệ thống đặt lại mật khẩu
    ↓
Hoàn tất - Đăng nhập với mật khẩu mới
```

---

## 📊 Database Schema

### Bảng: `password_reset_tokens`

| Column       | Type          | Description          | Constraints           |
|--------------|---------------|----------------------|-----------------------|
| `email`      | VARCHAR(255)  | Email người dùng     | PRIMARY KEY, INDEX    |
| `token`      | VARCHAR(255)  | Reset token (hashed) | NOT NULL              |
| `created_at` | TIMESTAMP     | Thời gian tạo token  | NULLABLE              |

**Indexes**:
- PRIMARY KEY: `email`
- INDEX: `email` (để tăng tốc độ tìm kiếm)

**Đặc điểm**:
- ✅ Mỗi email chỉ có **1 token active** tại một thời điểm
- ✅ Token mới sẽ **ghi đè token cũ** (updateOrInsert)
- ✅ Token tự động **xóa sau khi reset thành công**
- ✅ Token **hết hạn sau 60 phút** từ lúc tạo
- ✅ Token được **hash** trước khi lưu database

---

## 🔧 API Endpoints

### 1. Forgot Password - Yêu Cầu Reset Token

**Endpoint**: `POST /api/forgot-password`

**Request Body**:
```json
{
  "email": "user@example.com"
}
```

**Validation**:
- `email`: required | email format | exists:users,email

**Response Success (200)**:
```json
{
  "message": "Reset token đã được tạo thành công.",
  "email": "user@example.com",
  "reset_token": "N2wTdL9wxlHawBW2EuYo34xCEqaI1qAwTTNWdr5eLkJBMnROvpYpyGY0A58ksB1K",
  "expires_in": "60 minutes",
  "note": "Use this token to reset your password."
}
```

**Response Errors**:

| Status | Error Message                                                     |
|--------|-------------------------------------------------------------------|
| 404    | `Email không tồn tại trong hệ thống.`                             |
| 403    | `Tài khoản đã bị khóa. Vui lòng liên hệ quản trị viên.`          |

---

### 2. Reset Password - Đặt Lại Mật Khẩu

**Endpoint**: `POST /api/reset-password`

**Request Body**:
```json
{
  "email": "user@example.com",
  "token": "N2wTdL9wxlHawBW2EuYo34xCEqaI1qAwTTNWdr5eLkJBMnROvpYpyGY0A58ksB1K",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

**Validation**:
- `email`: required | email format
- `token`: required | string (từ forgot-password response)
- `password`: required | min:6 | confirmed
- `password_confirmation`: required | same:password

**Response Success (200)**:
```json
{
  "message": "Mật khẩu đã được đặt lại thành công. Vui lòng đăng nhập với mật khẩu mới.",
  "email": "user@example.com"
}
```

**Response Errors**:

| Status | Error Message                                                   |
|--------|-----------------------------------------------------------------|
| 404    | `Token khôi phục không hợp lệ.`                                 |
| 401    | `Token không hợp lệ.`                                           |
| 410    | `Token đã hết hạn. Vui lòng yêu cầu khôi phục mật khẩu lại.`   |

---

## ⏱️ Thời Gian Hết Hạn

| Item         | Expiration Time | Description                                    |
|--------------|-----------------|------------------------------------------------|
| Reset Token  | 60 phút         | Token để reset password sau forgot-password    |

---

## 🧪 Testing - PowerShell Commands

### Test Case 1: Khôi Phục Mật Khẩu Thành Công ✅

```powershell
# Step 1: Request reset token
$body1 = @{email='client@example.com'} | ConvertTo-Json
$response1 = Invoke-RestMethod -Uri 'http://localhost:8000/api/forgot-password' -Method Post -Body $body1 -ContentType 'application/json'
$resetToken = $response1.reset_token
Write-Host "Reset Token: $resetToken" -ForegroundColor Green

# Step 2: Reset password
$body2 = @{
    email='client@example.com'
    token=$resetToken
    password='newpassword123'
    password_confirmation='newpassword123'
} | ConvertTo-Json
Invoke-RestMethod -Uri 'http://localhost:8000/api/reset-password' -Method Post -Body $body2 -ContentType 'application/json'

# Step 3: Login with new password
$body3 = @{email='client@example.com'; password='newpassword123'} | ConvertTo-Json
$login = Invoke-RestMethod -Uri 'http://localhost:8000/api/login' -Method Post -Body $body3 -ContentType 'application/json'
$login | Select-Object message, user
```

### Test Case 2: Token Sai ❌

```powershell
$body = @{
    email='client@example.com'
    token='invalid-token-xyz-123456'
    password='newpassword123'
    password_confirmation='newpassword123'
} | ConvertTo-Json
Invoke-RestMethod -Uri 'http://localhost:8000/api/reset-password' -Method Post -Body $body -ContentType 'application/json'
# Expected: 401 - Token không hợp lệ
```

### Test Case 3: Email Không Tồn Tại ❌

```powershell
$body = @{email='notexist@example.com'} | ConvertTo-Json
Invoke-RestMethod -Uri 'http://localhost:8000/api/forgot-password' -Method Post -Body $body -ContentType 'application/json'
# Expected: 404 - Email không tồn tại trong hệ thống
```

---

## 🔒 Bảo Mật

### 1. Token Hashing
- Reset token được **hash bằng bcrypt** trước khi lưu database
- Sử dụng `Hash::make()` để mã hóa và `Hash::check()` để xác thực
- Token gốc chỉ trả về 1 lần duy nhất trong response

### 2. Rate Limiting
- **Forgot password**: 5 requests/phút
- **Reset password**: 5 requests/phút
- Middleware: `throttle:5,1`

### 3. Token Expiration
- Reset token: **60 phút** từ lúc tạo
- Tự động xóa token sau khi reset thành công
- Kiểm tra expiration trước khi cho phép reset

### 4. Session Invalidation
- Xóa **tất cả access tokens** (Sanctum) sau khi reset password
- User phải **đăng nhập lại** với mật khẩu mới
- Bảo mật: Ngăn chặn session hijacking

### 5. Account Status Check
- Không cho phép reset password cho tài khoản bị khóa (`is_active = false`)
- Kiểm tra email tồn tại trong database

---

## 📧 Email Integration (Production)

### Setup Mail Service

File: `.env`
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@zenstyle.com
MAIL_FROM_NAME="ZenStyle Salon"
```

### Send Email Token

Trong production, thay đổi `PasswordResetController::forgotPassword()`:

```php
// REMOVE this line in production:
// 'reset_token' => $resetToken,

// ADD email sending:
use Illuminate\Support\Facades\Mail;

$resetLink = "https://zenstyle.com/reset-password?token={$resetToken}&email={$request->email}";

Mail::raw(
    "Click the link below to reset your password:\n\n{$resetLink}\n\nThis link will expire in 60 minutes.\n\nIf you didn't request this, please ignore this email.",
    function ($message) use ($request) {
        $message->to($request->email)
                ->subject('ZenStyle Salon - Password Reset Link');
    }
);

return response()->json([
    'message' => 'Link khôi phục mật khẩu đã được gửi đến email của bạn.',
    'email' => $request->email,
    'expires_in' => '60 minutes'
]);
```

---

## 🎨 Frontend Integration Example

### HTML Form

```html
<!-- Step 1: Request Reset Token -->
<form id="forgotPasswordForm">
    <h3>Forgot Password</h3>
    <input type="email" name="email" placeholder="Enter your email" required>
    <button type="submit">Get Reset Token</button>
</form>

<!-- Step 2: Reset Password (Hidden initially) -->
<form id="resetPasswordForm" style="display:none">
    <h3>Reset Password</h3>
    <input type="password" name="password" placeholder="New Password (min 6 chars)" required>
    <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
    <button type="submit">Reset Password</button>
</form>
```

### JavaScript

```javascript
let userEmail = '';
let resetToken = '';

// Step 1: Request reset token
document.getElementById('forgotPasswordForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const email = e.target.email.value;
    
    try {
        const response = await fetch('/api/forgot-password', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({email})
        });
        
        const data = await response.json();
        
        if (response.ok) {
            userEmail = email;
            resetToken = data.reset_token;
            console.log('Reset token received:', resetToken);
            alert(`✅ Reset token sent! (Dev mode: ${resetToken.substring(0, 20)}...)`);
            
            // Show reset password form
            document.getElementById('forgotPasswordForm').style.display = 'none';
            document.getElementById('resetPasswordForm').style.display = 'block';
        } else {
            alert(`❌ Error: ${data.message}`);
        }
    } catch (error) {
        alert('❌ Network error: ' + error.message);
    }
});

// Step 2: Reset password
document.getElementById('resetPasswordForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const password = e.target.password.value;
    const password_confirmation = e.target.password_confirmation.value;
    
    if (password !== password_confirmation) {
        alert('❌ Passwords do not match!');
        return;
    }
    
    try {
        const response = await fetch('/api/reset-password', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                email: userEmail,
                token: resetToken,
                password,
                password_confirmation
            })
        });
        
        const data = await response.json();
        alert(data.message);
        
        if (response.ok) {
            // Redirect to login page
            window.location.href = '/login';
        }
    } catch (error) {
        alert('❌ Network error: ' + error.message);
    }
});
```

---

## 🚀 Migration & Setup

### Run Migration

```bash
php artisan migrate
```

Migration file: `2026_01_17_100000_create_password_reset_tokens_table.php`

### Verify Table

```sql
-- Check table structure
DESCRIBE password_reset_tokens;

-- View all reset tokens
SELECT email, LEFT(token, 20) as token_preview, created_at 
FROM password_reset_tokens;

-- Check expired tokens (older than 60 minutes)
SELECT email, created_at, 
       TIMESTAMPDIFF(MINUTE, created_at, NOW()) as minutes_old
FROM password_reset_tokens
WHERE created_at < DATE_SUB(NOW(), INTERVAL 60 MINUTE);
```

---

## ❌ Common Errors & Solutions

### Error 1: Token Expired (410)
**Problem**: User took too long (>60 minutes)  
**Solution**: Request new token via `/api/forgot-password`

### Error 2: Wrong Token (401)
**Problem**: User entered incorrect token  
**Solution**: Copy token correctly or request new one

### Error 3: Token Not Found (404)
**Problem**: Token was already used or deleted  
**Solution**: Start over from `/api/forgot-password`

### Error 4: Password Mismatch (422)
**Problem**: `password` and `password_confirmation` don't match  
**Solution**: Ensure both fields are identical

### Error 5: Email Not Found (404)
**Problem**: Email doesn't exist in database  
**Solution**: Check email spelling or register new account

### Error 6: Account Locked (403)
**Problem**: Account is deactivated (`is_active = false`)  
**Solution**: Contact admin to unlock account

---

## 📋 Security Checklist

- [x] Tokens are hashed before storing (bcrypt)
- [x] Rate limiting on all endpoints (5 req/min)
- [x] Token expiration (60 minutes)
- [x] Delete token after successful reset
- [x] Invalidate all sessions after password change
- [x] Check account status before allowing reset
- [x] Validate email exists in database
- [x] Use HTTPS in production
- [ ] Send email with reset link instead of returning token (Production)
- [ ] Log password reset attempts for audit
- [ ] Add CAPTCHA for forgot-password endpoint
- [ ] Implement 2FA for sensitive accounts
- [ ] Email notification when password changed

---

## 📝 Notes

### Development vs Production

| Environment | Behavior                                          |
|-------------|--------------------------------------------------|
| Development | Reset token returned in API response (for testing) |
| Production  | Token sent via email link (NEVER in response)     |

### Best Practices

1. **HTTPS Only**: Always use HTTPS in production
2. **Email Sending**: Implement email delivery in production
3. **Logging**: Log all password reset attempts with IP addresses
4. **2FA**: Consider 2FA for admin/staff accounts
5. **Notifications**: Send email when password is successfully changed
6. **Token Cleanup**: Run scheduled task to delete expired tokens
7. **CAPTCHA**: Add CAPTCHA to prevent automated attacks

### Bảo Mật Lưu Ý ⚠️

- Quy trình này **ĐƠN GIẢN** hơn (không cần verify code) nhưng **KÉM BẢO MẬT** hơn
- Bất kỳ ai biết email đều có thể request reset token
- Trong production, **BẮT BUỘC** gửi token qua email thay vì trả về response
- Cân nhắc thêm **CAPTCHA** hoặc **2FA** cho tài khoản quan trọng
- Monitor unusual activity (nhiều requests từ cùng IP)

---

## 🔄 Comparison: Old vs New Flow

### Old Flow (4 bước):
1. Request forgot-password → Get 6-digit code
2. Enter code → Verify code
3. Get reset token → Enter new password
4. Reset successful → Login

### New Flow (2 bước) - SIMPLIFIED:
1. Request forgot-password → **Get reset token directly**
2. Enter token + new password → Reset successful → Login

**Trade-off**:
- ✅ **Pros**: Đơn giản hơn, ít bước hơn, UX tốt hơn
- ❌ **Cons**: Kém bảo mật hơn (không có 2-step verification)

---

**Version**: 2.0 (Simplified)  
**Ngày cập nhật**: 17/01/2026  
**Tác giả**: ZenStyle Development Team  
**License**: MIT
