# 🎨 HƯỚNG DẪN CHẠY FRONTEND REACT

## 📋 Yêu cầu

- **Node.js** >= 18.x ([Download](https://nodejs.org/))
- **npm** hoặc **yarn**
- **Backend Laravel** đang chạy trên `http://localhost:8000`

## 🚀 BƯỚC 1: Cài đặt Node.js

### Windows

1. Tải Node.js từ: https://nodejs.org/
2. Chọn bản **LTS** (Long Term Support)
3. Chạy file cài đặt và làm theo hướng dẫn
4. Kiểm tra cài đặt thành công:

```bash
node --version
npm --version
```

## 📦 BƯỚC 2: Cài đặt Dependencies

```bash
# Mở Terminal/CMD tại folder frontend
cd D:\XAMPP\htdocs\ZenStyleSalon\frontend

# Cài đặt tất cả packages
npm install
```

**Quá trình này sẽ mất 2-5 phút** để tải và cài đặt:
- React & React DOM
- React Router
- Axios (HTTP client)
- Tailwind CSS (styling)
- Framer Motion (animations)
- date-fns (date utilities)
- React Hot Toast (notifications)
- Vite (build tool)

## ⚙️ BƯỚC 3: Kiểm tra Backend

Đảm bảo Laravel backend đang chạy:

```bash
# Mở terminal mới
cd D:\XAMPP\htdocs\ZenStyleSalon
php artisan serve
```

Backend phải chạy tại: `http://127.0.0.1:8000`

## 🎯 BƯỚC 4: Khởi chạy Frontend

```bash
# Trong folder frontend
npm run dev
```

**Output mong đợi:**

```
  VITE v5.0.8  ready in 1234 ms

  ➜  Local:   http://localhost:3000/
  ➜  Network: use --host to expose
  ➜  press h + enter to show help
```

## 🌐 BƯỚC 5: Mở trình duyệt

Truy cập: **http://localhost:3000**

Bạn sẽ thấy trang chủ ZenStyle Salon với:
- ✅ Hero section với gradient Zen
- ✅ Feature cards
- ✅ Service preview
- ✅ Navbar và Footer

## 🧪 BƯỚC 6: Test các tính năng

### 6.1. Xem Dịch vụ
1. Click **"Dịch vụ"** trên navbar
2. Xem danh sách dịch vụ từ API

### 6.2. Đăng nhập
1. Click **"Đăng nhập"**
2. Sử dụng account demo:
   - **Email:** admin@zenstyle.com
   - **Password:** admin123
3. Sau khi đăng nhập thành công → Redirect to Admin Dashboard

### 6.3. Đặt lịch hẹn
1. Đăng nhập với account Client
2. Click **"Đặt lịch"**
3. Chọn dịch vụ, ngày giờ
4. Submit booking

### 6.4. Xem Dashboard
- **Admin:** http://localhost:3000/dashboard/admin
- **Client:** http://localhost:3000/dashboard/client
- **Staff:** http://localhost:3000/dashboard/staff

## 🎨 Cấu trúc Routes

```
/                    → Home (Landing page)
/services            → Services list
/products            → Products catalog
/booking             → Appointment booking
/blog                → Blog posts
/about               → About us
/contact             → Contact page

/login               → Login page
/register            → Register page

/dashboard/client    → Client dashboard (Protected)
/dashboard/admin     → Admin dashboard (Protected)
/dashboard/staff     → Staff dashboard (Protected)
```

## 🔧 Scripts hữu ích

```bash
# Chạy development server
npm run dev

# Build production
npm run build

# Preview production build
npm run preview

# Lint code
npm run lint
```

## ❓ Xử lý lỗi

### Lỗi 1: "Cannot find module 'react'"

**Nguyên nhân:** Chưa cài đặt dependencies

**Giải pháp:**
```bash
npm install
```

---

### Lỗi 2: "Port 3000 is already in use"

**Nguyên nhân:** Port 3000 đang được sử dụng

**Giải pháp 1 - Dùng port khác:**
```bash
npm run dev -- --port 3001
```

**Giải pháp 2 - Kill process:**

Windows:
```bash
netstat -ano | findstr :3000
taskkill /PID [PID_NUMBER] /F
```

---

### Lỗi 3: "Network Error" khi gọi API

**Nguyên nhân:** Backend không chạy hoặc CORS issue

**Giải pháp:**

1. Kiểm tra backend đang chạy:
```bash
curl http://localhost:8000/api/services
```

2. Thêm CORS config trong Laravel:

File `config/cors.php`:
```php
'allowed_origins' => ['http://localhost:3000'],
```

Sau đó:
```bash
php artisan config:clear
php artisan serve
```

---

### Lỗi 4: "401 Unauthorized" khi gọi API protected

**Nguyên nhân:** Token không hợp lệ hoặc đã hết hạn

**Giải pháp:**
1. Logout và login lại
2. Kiểm tra localStorage có token không:
   - Mở DevTools → Application → Local Storage
   - Kiểm tra key `token`

---

### Lỗi 5: Tailwind CSS không hoạt động

**Nguyên nhân:** PostCSS config lỗi

**Giải pháp:**
```bash
# Xóa node_modules và cài lại
rm -rf node_modules
npm install
npm run dev
```

---

### Lỗi 6: "Module not found: Can't resolve 'framer-motion'"

**Nguyên nhân:** Package chưa được cài

**Giải pháp:**
```bash
npm install framer-motion
```

## 🔍 Debug Tips

### 1. Kiểm tra API response

Mở DevTools (F12) → Network tab → Filter by "XHR"

### 2. Xem React component state

Install **React DevTools** extension:
- Chrome: [React Developer Tools](https://chrome.google.com/webstore/detail/react-developer-tools/fmkadmapgofadopljbjfkapdkoienihi)
- Firefox: [React DevTools](https://addons.mozilla.org/en-US/firefox/addon/react-devtools/)

### 3. Check console errors

DevTools (F12) → Console tab

### 4. Verify routes

Kiểm tra routing config trong `src/App.jsx`

## 📊 Hot Reload

Vite tự động reload khi bạn sửa code:

1. Mở file bất kỳ trong `src/`
2. Thay đổi code
3. Save (Ctrl + S)
4. Browser tự động refresh

## 🎯 Test Flow hoàn chỉnh

1. ✅ Start backend: `php artisan serve`
2. ✅ Start frontend: `npm run dev`
3. ✅ Mở http://localhost:3000
4. ✅ Xem trang Home
5. ✅ Click "Dịch vụ" → Xem danh sách
6. ✅ Click "Đăng nhập" → Login với admin@zenstyle.com
7. ✅ Redirect to Admin Dashboard
8. ✅ Xem thống kê
9. ✅ Logout
10. ✅ Đăng nhập lại với Client account
11. ✅ Đặt lịch hẹn mới
12. ✅ Xem lịch hẹn trong Dashboard

## 🌟 Tính năng nổi bật

### 1. Zen Design System

- **Earth tones**: Zen palette (beige, cream, brown)
- **Smooth animations**: Framer Motion
- **Glass morphism**: Backdrop blur effects
- **Gradient backgrounds**: Calming gradients

### 2. Responsive Design

- **Mobile-first**: Works on all screen sizes
- **Breakpoints:**
  - sm: 640px
  - md: 768px
  - lg: 1024px
  - xl: 1280px

### 3. User Experience

- **Loading states**: Spinner cho async operations
- **Toast notifications**: Success/error messages
- **Form validation**: Client-side validation
- **Protected routes**: Auto redirect if not authenticated

## 🚀 Next Steps

1. **Customize colors**: Edit `tailwind.config.js`
2. **Add more pages**: Create new components in `src/pages`
3. **Enhance features**: Add shopping cart, reviews, etc.
4. **Deploy**: Build and deploy to Vercel/Netlify

## 📚 Learning Resources

- **React**: https://react.dev/learn
- **Tailwind CSS**: https://tailwindcss.com/docs
- **Vite**: https://vitejs.dev/guide/
- **Framer Motion**: https://www.framer.com/motion/

## 💡 Tips

1. **Hot keys:**
   - `Ctrl + C` → Stop server
   - `Ctrl + S` → Save & auto reload
   - `F12` → Open DevTools

2. **VS Code extensions:**
   - ES7+ React/Redux/React-Native snippets
   - Tailwind CSS IntelliSense
   - Prettier - Code formatter

3. **Code snippets:**
   - Type `rafce` + Tab → Create React component
   - Type `useState` + Tab → Add useState hook

---

**Chúc bạn code vui vẻ! 🎨✨**
