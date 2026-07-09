$baseDir = 'c:\Project-Uas\uas-ppb-c050424052-backend'
$baseUrl = 'http://127.0.0.1:8002/api'
$headers = @{
    'Content-Type' = 'application/json'
    'Accept' = 'application/json'
}

$suffix = (Get-Date -Format 'yyyyMMddHHmmss')
$registerData = [ordered]@{
    name = "Nolan Pratama $suffix"
    nim = "c0504250$suffix"
    email = "nolan$suffix@test.com"
    no_hp = '081323456890'
    kampus = 'Politeknik Negeri Banjarmasin'
    password = 'password123'
    password_confirmation = 'password123'
}
$registerJson = $registerData | ConvertTo-Json

function Dump-Response($response) {
    if ($null -eq $response) { return }
    $response | ConvertTo-Json -Depth 10 | Write-Host
}

function Dump-Error($exception) {
    Write-Host 'Error:' -ForegroundColor Red
    if ($exception.Response) {
        $stream = $exception.Response.GetResponseStream()
        $reader = [System.IO.StreamReader]::new($stream)
        Write-Host $reader.ReadToEnd()
    } else {
        Write-Host $exception.Message
    }
}

Write-Host '==== TEST 1: Register ====' -ForegroundColor Cyan
try {
    $registerResponse = Invoke-RestMethod -Uri "$baseUrl/register" -Method Post -Headers $headers -Body $registerJson
    Dump-Response $registerResponse
} catch {
    Dump-Error $_.Exception
    exit 1
}

Write-Host '==== TEST 2: Login ====' -ForegroundColor Cyan
$loginData = [ordered]@{
    email = $registerData.email
    password = $registerData.password
} | ConvertTo-Json
try {
    $loginResponse = Invoke-RestMethod -Uri "$baseUrl/login" -Method Post -Headers $headers -Body $loginData
    Dump-Response $loginResponse
} catch {
    Dump-Error $_.Exception
    exit 1
}

$token = $loginResponse.token
if (-not $token) {
    Write-Host 'Token not returned from login.' -ForegroundColor Red
    exit 1
}

$authHeaders = @{
    'Content-Type' = 'application/json'
    'Accept' = 'application/json'
    'Authorization' = "Bearer $token"
}

Write-Host '==== TEST 3: Get Me ====' -ForegroundColor Cyan
try {
    $meResponse = Invoke-RestMethod -Uri "$baseUrl/me" -Method Get -Headers $authHeaders
    Dump-Response $meResponse
} catch {
    Dump-Error $_.Exception
    exit 1
}

Write-Host '==== TEST 4: Get Kategoris ====' -ForegroundColor Cyan
try {
    $kategoriResponse = Invoke-RestMethod -Uri "$baseUrl/kategoris" -Method Get -Headers $authHeaders
    Dump-Response $kategoriResponse
} catch {
    Dump-Error $_.Exception
    exit 1
}

Write-Host '==== TEST 5: Create Todo ====' -ForegroundColor Cyan
$todoData = [ordered]@{
    judul = 'Belajar Laravel API'
    deskripsi = 'Coba endpoint todos'
    kategori_id = 1
    prioritas = 'high'
    deadline = '2026-07-31'
} | ConvertTo-Json
try {
    $todoResponse = Invoke-RestMethod -Uri "$baseUrl/todos" -Method Post -Headers $authHeaders -Body $todoData
    Dump-Response $todoResponse
} catch {
    Dump-Error $_.Exception
    exit 1
}

$todoId = $todoResponse.data.id
if (-not $todoId) {
    Write-Host 'Todo ID not returned.' -ForegroundColor Red
    exit 1
}

Write-Host '==== TEST 6: List Todos ====' -ForegroundColor Cyan
try {
    $listResponse = Invoke-RestMethod -Uri "$baseUrl/todos" -Method Get -Headers $authHeaders
    Dump-Response $listResponse
} catch {
    Dump-Error $_.Exception
    exit 1
}

Write-Host '==== TEST 7: Create SubTask ====' -ForegroundColor Cyan
$subTaskData = [ordered]@{
    judul_subtask = 'Selesaikan dokumentasi'
    urutan = 1
} | ConvertTo-Json
try {
    $subTaskResponse = Invoke-RestMethod -Uri "$baseUrl/todos/$todoId/sub-tasks" -Method Post -Headers $authHeaders -Body $subTaskData
    Dump-Response $subTaskResponse
} catch {
    Dump-Error $_.Exception
    exit 1
}

$subTaskId = $subTaskResponse.data.id

Write-Host '==== TEST 8: Update Todo Status ====' -ForegroundColor Cyan
$statusData = [ordered]@{ status = 'completed' } | ConvertTo-Json
try {
    $statusResponse = Invoke-RestMethod -Uri "$baseUrl/todos/$todoId/status" -Method Patch -Headers $authHeaders -Body $statusData
    Dump-Response $statusResponse
} catch {
    Dump-Error $_.Exception
    exit 1
}

Write-Host '==== TEST 9: Get Single Todo ====' -ForegroundColor Cyan
try {
    $singleResponse = Invoke-RestMethod -Uri "$baseUrl/todos/$todoId" -Method Get -Headers $authHeaders
    Dump-Response $singleResponse
} catch {
    Dump-Error $_.Exception
    exit 1
}

Write-Host '==== TEST 10: Logout ====' -ForegroundColor Cyan
try {
    $logoutResponse = Invoke-RestMethod -Uri "$baseUrl/logout" -Method Post -Headers $authHeaders
    Dump-Response $logoutResponse
} catch {
    Dump-Error $_.Exception
    exit 1
}

Write-Host 'All tests completed successfully.' -ForegroundColor Green
