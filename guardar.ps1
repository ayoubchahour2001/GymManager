# Guardar y subir cambios a GitHub
Set-Location $PSScriptRoot

Write-Host "`nComprobando cambios..." -ForegroundColor Cyan

$status = git status --short 2>&1
if (-not $status) {
    Write-Host "Sin cambios nuevos." -ForegroundColor Green
    Read-Host "Pulsa Enter para cerrar"
    exit 0
}

Write-Host $status

git reset HEAD -- .env 2>$null
git reset HEAD -- public/debug.php 2>$null
git reset HEAD -- public/test-db.php 2>$null
git reset HEAD -- guardar.ps1 2>$null
git reset HEAD -- guardar.bat 2>$null

git add --all
git reset HEAD -- .env 2>$null
git reset HEAD -- public/debug.php 2>$null
git reset HEAD -- public/test-db.php 2>$null
git reset HEAD -- guardar.ps1 2>$null
git reset HEAD -- guardar.bat 2>$null

$staged = git diff --cached --name-only
if ($staged -match "^\.env$") {
    Write-Host "ERROR: .env estaba en stage. Abortando." -ForegroundColor Red
    git reset HEAD -- .env
    Read-Host "Pulsa Enter para cerrar"
    exit 1
}

$fecha = Get-Date -Format "yyyy-MM-dd HH:mm"
$msg   = "actualizacion $fecha"

git commit --date=(Get-Date -Format "o") -m $msg

git push origin main 2>&1

if ($LASTEXITCODE -eq 0) {
    Write-Host "Subido correctamente." -ForegroundColor Green
} else {
    Write-Host "Error al hacer push." -ForegroundColor Red
}

Read-Host "Pulsa Enter para cerrar"
