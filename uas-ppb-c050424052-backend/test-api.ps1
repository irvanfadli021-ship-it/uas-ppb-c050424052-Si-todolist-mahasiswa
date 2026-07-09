# Test API Endpoints

$BaseUrl = "http://localhost:8000/api"
$headers = @{"Content-Type" = "application/json" }

Write-Host "==== TEST 1: Register ==== " -ForegroundColor Cyan
$registerBody = @{
    name     = "Nolan Pratama"
    nim      = "c050425053"
    email    = "nolan@test.com"
    no_hp    = "081323456890"
    kampus   = "Politeknik Negeri Banjarmasin"
    password = "password123"
    password_confirmation = "password123"
} | ConvertTo-Json

try {
    $registerResponse = Invoke-WebRequest -Uri "$BaseUrl/register" -Method Post -Headers $headers -Body $registerBody -UseBasicParsing
    $registerData = $registerResponse.Content | ConvertFrom-Json
    Write-Host ($registerData | ConvertTo-Json -Depth 10)
    $token = $registerData.token
    Write-Host "Token: $token" -ForegroundColor Yellow
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}

Write-Host "`n==== TEST 2: Login ====" -ForegroundColor Cyan
$loginBody = @{
    email    = "nolan@test.com"
    password = "password123"
} | ConvertTo-Json

try {
    $loginResponse = Invoke-WebRequest -Uri "$BaseUrl/login" -Method Post -Headers $headers -Body $loginBody -UseBasicParsing
    $loginData = $loginResponse.Content | ConvertFrom-Json
    Write-Host ($loginData | ConvertTo-Json -Depth 10)
    $token = $loginData.token
    Write-Host "Token: $token" -ForegroundColor Yellow
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}

# Now test authenticated endpoints with the token
if ($token) {
    $authHeaders = @{
        "Content-Type"  = "application/json"
        "Authorization" = "Bearer $token"
    }

    Write-Host "`n==== TEST 3: Get Me ==== " -ForegroundColor Cyan
    try {
        $meResponse = Invoke-WebRequest -Uri "$BaseUrl/me" -Method Get -Headers $authHeaders -UseBasicParsing
        Write-Host ($meResponse.Content | ConvertFrom-Json | ConvertTo-Json -Depth 10)
    } catch {
        Write-Host "Error: $_" -ForegroundColor Red
    }

    Write-Host "`n==== TEST 4: Get Kategoris ====" -ForegroundColor Cyan
    try {
        $kategoriResponse = Invoke-WebRequest -Uri "$BaseUrl/kategoris" -Method Get -Headers $authHeaders -UseBasicParsing
        Write-Host ($kategoriResponse.Content | ConvertFrom-Json | ConvertTo-Json -Depth 10)
    } catch {
        Write-Host "Error: $_" -ForegroundColor Red
    }
}
