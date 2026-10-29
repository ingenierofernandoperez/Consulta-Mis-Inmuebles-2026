@echo off
set PORT=65002
set USER=u559013996
set HOST=148.135.131.123
set REMOTE_PATH=/home/u559013996/domains/consultamisinmuebles.com/public_html

echo "Creando directorios en remoto..."
ssh -p %PORT% -o BatchMode=yes %USER%@%HOST% "mkdir -p %REMOTE_PATH%/resources/views/theme/backoffice/pages/cashreceipt"

echo "Subiendo migracion..."
scp -P %PORT% -o BatchMode=yes database/migrations/2026_10_01_201502_create_cash_receipts_table.php %USER%@%HOST%:%REMOTE_PATH%/database/migrations/

echo "Subiendo modelo..."
scp -P %PORT% -o BatchMode=yes app/Models/CashReceipt.php %USER%@%HOST%:%REMOTE_PATH%/app/Models/

echo "Subiendo rutas..."
scp -P %PORT% -o BatchMode=yes routes/web.php %USER%@%HOST%:%REMOTE_PATH%/routes/

echo "Subiendo controlador..."
scp -P %PORT% -o BatchMode=yes app/Http/Controllers/CashReceiptController.php %USER%@%HOST%:%REMOTE_PATH%/app/Http/Controllers/

echo "Subiendo vistas..."
scp -P %PORT% -o BatchMode=yes resources/views/theme/backoffice/pages/cashreceipt/create.blade.php %USER%@%HOST%:%REMOTE_PATH%/resources/views/theme/backoffice/pages/cashreceipt/
scp -P %PORT% -o BatchMode=yes resources/views/theme/backoffice/pages/cashreceipt/edit.blade.php %USER%@%HOST%:%REMOTE_PATH%/resources/views/theme/backoffice/pages/cashreceipt/
scp -P %PORT% -o BatchMode=yes resources/views/theme/backoffice/pages/cashreceipt/show.blade.php %USER%@%HOST%:%REMOTE_PATH%/resources/views/theme/backoffice/pages/cashreceipt/
scp -P %PORT% -o BatchMode=yes resources/views/theme/backoffice/pages/cashreceipt/index.blade.php %USER%@%HOST%:%REMOTE_PATH%/resources/views/theme/backoffice/pages/cashreceipt/
scp -P %PORT% -o BatchMode=yes resources/views/theme/backoffice/pages/cashreceipt/pdf.blade.php %USER%@%HOST%:%REMOTE_PATH%/resources/views/theme/backoffice/pages/cashreceipt/
scp -P %PORT% -o BatchMode=yes resources/views/theme/backoffice/pages/cashreceipt/restore.blade.php %USER%@%HOST%:%REMOTE_PATH%/resources/views/theme/backoffice/pages/cashreceipt/

echo "Ejecutando comandos en servidor..."
ssh -p %PORT% -o BatchMode=yes %USER%@%HOST% "cd %REMOTE_PATH% && php artisan migrate --force && php artisan optimize:clear"

echo "¡Hecho!"
