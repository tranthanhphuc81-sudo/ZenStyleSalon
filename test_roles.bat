@echo off
echo ========================================
echo TEST PHAN QUYEN HE THONG ZENSTYLE SALON
echo ========================================
echo.

echo [1/5] Test Admin Login...
curl -X POST http://localhost:8000/api/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"admin@zenstyle.com\",\"password\":\"password123\"}" ^
  2>nul
echo.
echo.

echo [2/5] Test Public View Services (No Auth)...
curl -X GET http://localhost:8000/api/services ^
  -H "Accept: application/json" ^
  2>nul
echo.
echo.

echo [3/5] Test Admin Create User...
echo (Can dang nhap Admin truoc va lay token)
echo.

echo [4/5] Test Client Register...
curl -X POST http://localhost:8000/api/register ^
  -H "Content-Type: application/json" ^
  -d "{\"username\":\"testclient\",\"email\":\"test@gmail.com\",\"password\":\"password123\"}" ^
  2>nul
echo.
echo.

echo [5/5] Kiem tra routes...
php artisan route:list --path=api
echo.

echo ========================================
echo HOAN TAT! Import Postman Collection:
echo ZenStyle_Salon_RolesBased.postman_collection.json
echo ========================================
pause
