param (
    [string]$FileToUpload = ""
)

$ServerIP = "148.135.131.123"
$Port = "65002"
$User = "u559013996"

# Cambia "consultamisinmuebles.com" por el dominio real que tienes en Hostinger, o ajusta la ruta si es diferente.
$RemotePath = "/home/u559013996/domains/consultamisinmuebles.com/public_html"

if ($FileToUpload) {
    # Subir un solo archivo o carpeta que pases como parámetro
    # Reemplazando \ por / para compatibilidad de rutas
    $NormalizedPath = $FileToUpload -replace '\\', '/'
    Write-Host "Subiendo: $NormalizedPath" -ForegroundColor Cyan

    # Crear el directorio en el servidor si no existe (usando ssh)
    $RemoteDir = "$RemotePath/$(Split-Path $NormalizedPath -Parent)" -replace '\\', '/'
    ssh -p $Port ${User}@${ServerIP} "mkdir -p $RemoteDir"

    # Subir el archivo
    scp -P $Port -r $NormalizedPath "${User}@${ServerIP}:$RemotePath/$NormalizedPath"

    Write-Host "¡Subida completada!" -ForegroundColor Green
}
else {
    Write-Host "Por favor, indica el archivo o carpeta que deseas subir." -ForegroundColor Yellow
    Write-Host "Ejemplo: .\deploy.ps1 resources\views\theme\frontoffice\pages\contactanos\index.blade.php" -ForegroundColor Cyan
}
