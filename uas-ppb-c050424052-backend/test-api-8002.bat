@echo off
setlocal enabledelayedexpansion
echo ===== TEST 1: Register =====
curl -s -X POST http://127.0.0.1:8002/api/register ^
  -H "Content-Type: application/json" ^
  -d "{\"name\":\"Nolan Pratama\",\"nim\":\"c050425053\",\"email\":\"nolan@test.com\",\"no_hp\":\"081323456890\",\"kampus\":\"Politeknik Negeri Banjarmasin\",\"password\":\"password123\",\"password_confirmation\":\"password123\"}"
echo.
echo ===== TEST 2: Login =====
curl -s -X POST http://127.0.0.1:8002/api/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"nolan@test.com\",\"password\":\"password123\"}"
echo.
echo ===== TEST 3: Get Me =====
echo Please paste the Bearer token from TEST 2 here.
set /p TOKEN=Bearer token: 
if "%TOKEN%"=="" (
  echo Token not provided. Exiting.
  goto :eof
)
echo.
echo ===== TEST 3: Get Me =====
curl -s -X GET http://127.0.0.1:8002/api/me ^
  -H "Authorization: Bearer %TOKEN%"
echo.
echo ===== TEST 4: Get Kategoris =====
curl -s -X GET http://127.0.0.1:8002/api/kategoris ^
  -H "Authorization: Bearer %TOKEN%"
echo.
echo ===== TEST 5: Create Todo =====
curl -s -X POST http://127.0.0.1:8002/api/todos ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer %TOKEN%" ^
  -d "{\"judul\":\"Belajar Laravel API\",\"deskripsi\":\"Coba endpoint todos\",\"kategori_id\":1,\"prioritas\":\"high\",\"deadline\":\"2026-07-31\"}"
echo.
echo ===== TEST 6: List Todos =====
curl -s -X GET http://127.0.0.1:8002/api/todos ^
  -H "Authorization: Bearer %TOKEN%"
echo.
echo ===== TEST 7: Create Sub-Task =====
echo Please enter a todo ID from TEST 5 or TEST 6.
set /p TODO_ID=Todo ID: 
if "%TODO_ID%"=="" (
  echo Todo ID not provided. Exiting.
  goto :eof
)
curl -s -X POST http://127.0.0.1:8002/api/todos/%TODO_ID%/sub-tasks ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer %TOKEN%" ^
  -d "{\"judul_subtask\":\"Selesaikan dokumentasi\",\"urutan\":1}"
echo.
echo ===== TEST 8: Update Todo Status =====
curl -s -X PATCH http://127.0.0.1:8002/api/todos/%TODO_ID%/status ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer %TOKEN%" ^
  -d "{\"status\":\"completed\"}"
echo.
echo ===== TEST 9: Logout =====
curl -s -X POST http://127.0.0.1:8002/api/logout ^
  -H "Authorization: Bearer %TOKEN%"
echo.
echo Tests complete.
endlocal