@echo off
echo ============================================
echo Testing ZenStyle Salon API - Fixed Version
echo ============================================
echo.

echo [1] Login to get token...
curl -s -X POST "http://localhost:8000/api/login" -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"email\":\"admin@zenstyle.com\",\"password\":\"password123\"}" > login_response.json

echo Done. Token saved to login_response.json
echo.

echo [2] Test POST /api/products WITHOUT token (Should return 401)
curl -X POST "http://localhost:8000/api/products" -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"product_name\":\"Test Product\",\"category\":\"Retail\",\"stock_quantity\":50,\"unit_price\":100000}"
echo.
echo.

echo [3] Test POST /api/products WITHOUT unit_price (Should return 422 validation error)
echo Note: You need to manually copy the token from login_response.json and set it in POSTMAN
echo.

type login_response.json
echo.
echo.

echo ============================================
echo Instructions for POSTMAN:
echo 1. Open login_response.json
echo 2. Copy the "access_token" value
echo 3. In Postman, go to Authorization tab
echo 4. Type: Bearer Token
echo 5. Paste the token
echo 6. Then test POST /api/products with body:
echo    {
echo      "product_name": "Dao cao rau Zen",
echo      "category": "Retail",
echo      "stock_quantity": 50,
echo      "unit_price": 150000
echo    }
echo ============================================
pause
