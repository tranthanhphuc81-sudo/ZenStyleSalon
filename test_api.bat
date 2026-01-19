@echo off
echo ============================================
echo Testing ZenStyle Salon API
echo ============================================
echo.

echo [TEST 1] GET /api/services (Public)
curl -X GET "http://localhost:8000/api/services" -H "Accept: application/json"
echo.
echo.

echo [TEST 2] POST /api/login (Admin)
curl -X POST "http://localhost:8000/api/login" -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"email\":\"admin@zenstyle.com\",\"password\":\"password123\"}"
echo.
echo.

echo [TEST 3] POST /api/logout (No Token - Should return 401)
curl -X POST "http://localhost:8000/api/logout" -H "Accept: application/json"
echo.
echo.

echo ============================================
echo Tests completed!
echo ============================================
pause
