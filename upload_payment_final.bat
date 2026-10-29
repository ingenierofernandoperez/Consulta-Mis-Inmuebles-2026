@echo off
set PORT=65002
set USER=u559013996
set HOST=148.135.131.123
set REMOTE_PATH=/home/u559013996/domains/consultamisinmuebles.com/public_html

echo "Subiendo migracion..."
scp -P %PORT% -o BatchMode=yes database/migrations/2026_10_05_185655_create_payments_table.php %USER%@%HOST%:%REMOTE_PATH%/database/migrations/
scp -P %PORT% -o BatchMode=yes database/migrations/2026_10_05_191812_add_contact_fields_to_payments_table.php %USER%@%HOST%:%REMOTE_PATH%/database/migrations/

echo "Subiendo modelo..."
scp -P %PORT% -o BatchMode=yes app/Models/Payment.php %USER%@%HOST%:%REMOTE_PATH%/app/Models/

echo "Subiendo rutas..."
scp -P %PORT% -o BatchMode=yes routes/web.php %USER%@%HOST%:%REMOTE_PATH%/routes/

echo "Subiendo navbar (Pagos)..."
scp -P %PORT% -o BatchMode=yes resources/views/theme/frontoffice/layouts/includes/navbar.blade.php %USER%@%HOST%:%REMOTE_PATH%/resources/views/theme/frontoffice/layouts/includes/

echo "Creando carpeta de pagos en frontoffice..."
ssh -p %PORT% -o BatchMode=yes %USER%@%HOST% "mkdir -p %REMOTE_PATH%/resources/views/theme/frontoffice/pages/pagos"

echo "Subiendo vista de pagos..."
scp -P %PORT% -o BatchMode=yes resources/views/theme/frontoffice/pages/pagos/index.blade.php %USER%@%HOST%:%REMOTE_PATH%/resources/views/theme/frontoffice/pages/pagos/

echo "Subiendo controlador..."
scp -P %PORT% -o BatchMode=yes app/Http/Controllers/PaymentController.php %USER%@%HOST%:%REMOTE_PATH%/app/Http/Controllers/
scp -P %PORT% -o BatchMode=yes app/Http/Controllers/IndexController.php %USER%@%HOST%:%REMOTE_PATH%/app/Http/Controllers/

echo "Subiendo sidenav (Backoffice)..."
scp -P %PORT% -o BatchMode=yes resources/views/theme/backoffice/layouts/includes/sidenav-main.blade.php %USER%@%HOST%:%REMOTE_PATH%/resources/views/theme/backoffice/layouts/includes/

echo "Creando carpeta de payment en backoffice..."
ssh -p %PORT% -o BatchMode=yes %USER%@%HOST% "mkdir -p %REMOTE_PATH%/resources/views/theme/backoffice/pages/payment"

echo "Subiendo vista de payment (Backoffice)..."
scp -P %PORT% -o BatchMode=yes resources/views/theme/backoffice/pages/payment/index.blade.php %USER%@%HOST%:%REMOTE_PATH%/resources/views/theme/backoffice/pages/payment/
scp -P %PORT% -o BatchMode=yes resources/views/theme/backoffice/pages/payment/create.blade.php %USER%@%HOST%:%REMOTE_PATH%/resources/views/theme/backoffice/pages/payment/
scp -P %PORT% -o BatchMode=yes resources/views/theme/backoffice/pages/payment/edit.blade.php %USER%@%HOST%:%REMOTE_PATH%/resources/views/theme/backoffice/pages/payment/
scp -P %PORT% -o BatchMode=yes resources/views/theme/backoffice/pages/payment/show.blade.php %USER%@%HOST%:%REMOTE_PATH%/resources/views/theme/backoffice/pages/payment/

echo "Ejecutando comandos en servidor..."
ssh -p %PORT% -o BatchMode=yes %USER%@%HOST% "cd %REMOTE_PATH% && php artisan migrate --path=database/migrations/2026_10_05_185655_create_payments_table.php --force && php artisan migrate --path=database/migrations/2026_10_05_191812_add_contact_fields_to_payments_table.php --force && php artisan optimize:clear"

echo "?Hecho!"
