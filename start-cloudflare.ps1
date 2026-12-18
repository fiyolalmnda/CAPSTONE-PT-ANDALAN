$ErrorActionPreference = 'Stop'
$ProjectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $ProjectRoot

function Test-LocalPort {
    param([string]$HostName = '127.0.0.1', [int]$Port)
    try {
        $client = New-Object System.Net.Sockets.TcpClient
        $iar = $client.BeginConnect($HostName, $Port, $null, $null)
        $wait = $iar.AsyncWaitHandle.WaitOne(400, $false)
        if ($wait -and $client.Connected) {
            $client.EndConnect($iar)
            $client.Close()
            return $true
        }
        $client.Close()
        return $false
    } catch {
        return $false
    }
}

Write-Host '============================================================' -ForegroundColor Cyan
Write-Host '  PT ANDALAN - Deploy Publik via Cloudflare Tunnel (Gratis)' -ForegroundColor Cyan
Write-Host '============================================================' -ForegroundColor Cyan
Write-Host ''

# 1. Pastikan MySQL berjalan
if (-not (Test-LocalPort -Port 3306)) {
    $mysqld = 'C:\xampp\mysql\bin\mysqld.exe'
    $myIni = 'C:\xampp\mysql\bin\my.ini'
    if (Test-Path $mysqld) {
        Write-Host '[1/4] Menyalakan MySQL XAMPP (port 3306)...' -ForegroundColor Yellow
        if (Test-Path $myIni) {
            Start-Process -FilePath $mysqld -ArgumentList "--defaults-file=`"$myIni`"","--standalone" -WindowStyle Hidden
        } else {
            Start-Process -FilePath $mysqld -ArgumentList '--standalone' -WindowStyle Hidden
        }
        for ($i = 0; $i -lt 30; $i++) {
            if (Test-LocalPort -Port 3306) { break }
            Start-Sleep -Milliseconds 500
        }
    }
}

if (-not (Test-LocalPort -Port 3306)) {
    Write-Host '[GAGAL] MySQL belum berjalan di port 3306. Nyalakan MySQL di XAMPP Control Panel terlebih dahulu.' -ForegroundColor Red
    exit 1
}
Write-Host '[OK] MySQL aktif di 127.0.0.1:3306' -ForegroundColor Green

# 2. Siapkan storage link, asset build terbaru, & bersihkan cache Laravel
if (-not (Test-Path (Join-Path $ProjectRoot 'public\storage'))) {
    Write-Host '[2/4] Menghubungkan symlink public/storage...' -ForegroundColor Yellow
    & php artisan storage:link | Out-Null
}
Write-Host '[2/4] Memperbarui asset CSS/JS produksi (npm run build)...' -ForegroundColor Gray
& npm run build | Out-Null
Write-Host '[2/4] Membersihkan cache konfigurasi & route Laravel...' -ForegroundColor Gray
& php artisan optimize:clear | Out-Null

# 3. Pastikan server Laravel berjalan di port 8000
if (-not (Test-LocalPort -Port 8000)) {
    Write-Host '[3/4] Menyalakan server Laravel di http://127.0.0.1:8000 ...' -ForegroundColor Yellow
    $logOut = Join-Path $ProjectRoot 'storage\logs\laravel-serve.out.log'
    $logErr = Join-Path $ProjectRoot 'storage\logs\laravel-serve.err.log'
    Start-Process -FilePath 'php' -ArgumentList 'artisan','serve','--host=127.0.0.1','--port=8000' -WorkingDirectory $ProjectRoot -RedirectStandardOutput $logOut -RedirectStandardError $logErr -WindowStyle Hidden
    for ($i = 0; $i -lt 20; $i++) {
        if (Test-LocalPort -Port 8000) { break }
        Start-Sleep -Milliseconds 500
    }
}

if (-not (Test-LocalPort -Port 8000)) {
    Write-Host '[GAGAL] Server Laravel gagal aktif di port 8000. Periksa storage/logs/laravel-serve.err.log' -ForegroundColor Red
    exit 1
}
Write-Host '[OK] Server Laravel aktif di http://127.0.0.1:8000' -ForegroundColor Green

# 4. Cari atau unduh cloudflared.exe resmi
$cfCandidates = @(
    (Get-Command cloudflared -ErrorAction SilentlyContinue | Select-Object -ExpandProperty Source -ErrorAction SilentlyContinue),
    'C:\Program Files (x86)\cloudflared\cloudflared.exe',
    'C:\Program Files\cloudflared\cloudflared.exe',
    (Join-Path $env:LOCALAPPDATA 'cloudflared\cloudflared.exe')
) | Where-Object { $_ -and (Test-Path $_) }

$cloudflared = $cfCandidates | Select-Object -First 1
if (-not $cloudflared) {
    $cfDir = Join-Path $env:LOCALAPPDATA 'cloudflared'
    New-Item -ItemType Directory -Force -Path $cfDir | Out-Null
    $cloudflared = Join-Path $cfDir 'cloudflared.exe'
    Write-Host "[4/4] Mengunduh cloudflared ke $cloudflared ..." -ForegroundColor Yellow
    [Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12
    Invoke-WebRequest -Uri 'https://github.com/cloudflare/cloudflared/releases/latest/download/cloudflared-windows-amd64.exe' -OutFile $cloudflared
}

Write-Host '[OK] Memakai cloudflared:' $cloudflared -ForegroundColor Green
Write-Host ''
Write-Host 'Membuka Cloudflare Tunnel ke http://127.0.0.1:8000 ...' -ForegroundColor Cyan
Write-Host 'Salin URL https://....trycloudflare.com yang muncul di bawah ini untuk dibagikan ke penguji.' -ForegroundColor Yellow
Write-Host 'Biarkan jendela ini tetap terbuka selama website diakses. Tekan Ctrl+C untuk mematikan.' -ForegroundColor Gray
Write-Host ''

if ($env:CLOUDFLARE_TUNNEL_TOKEN) {
    & $cloudflared tunnel --no-autoupdate --protocol http2 run --token $env:CLOUDFLARE_TUNNEL_TOKEN
} else {
    & $cloudflared tunnel --no-autoupdate --protocol http2 --url http://127.0.0.1:8000
}
