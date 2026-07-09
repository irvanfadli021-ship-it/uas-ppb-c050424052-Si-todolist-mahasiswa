@echo off
REM Test API Register
echo ===== TEST 1: Register =====
curl -X POST http://localhost:8000/api/register ^
  -H "Content-Type: application/json" ^
  -d "{\"name\":\"Nolan Pratama\",\"nim\":\"c050425053\",\"email\":\"nolan@test.com\",\"no_hp\":\"081323456890\",\"kampus\":\"Politeknik Negeri Banjarmasin\",\"password\":\"password123\",\"password_confirmation\":\"password123\"}"
echo.
echo.

REM Save token for next tests
for /f "tokens=*" %%A in ('curl -s -X POST http://localhost:8000/api/register ^
  -H "Content-Type: application/json" ^
  -d "{\"name\":\"Test User\",\"nim\":\"c050425054\",\"email\":\"test@test.com\",\"no_hp\":\"081234567890\",\"kampus\":\"ITK\",\"password\":\"password123\",\"password_confirmation\":\"password123\"}" ^
  ^| findstr /R "token"') do set TOKEN=%%A

echo ===== TEST 2: Login =====
curl -X POST http://localhost:8000/api/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"nolan@test.com\",\"password\":\"password123\"}"
echo.
echo.

REM For next tests, extract the token manually or hardcode for testing
echo ===== TEST 3: Get Kategoris (need token) =====
echo Use the token from login response
