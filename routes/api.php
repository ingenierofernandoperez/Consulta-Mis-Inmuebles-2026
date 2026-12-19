<?php
use App\Http\Controllers\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
// API
/*
Route::resource('api', ApiController::class);
*/
Route::post('/epayco/confirmation', [\App\Http\Controllers\PaymentWebhookController::class, 'epaycoConfirmation'])->name('api.epayco.confirmation');
Route::post('/pagos/webhook/epayco', [\App\Http\Controllers\PaymentWebhookController::class, 'epaycoConfirmation'])->name('api.pagos.webhook.epayco');
Route::post('/pagos/webhook/wompi', [\App\Http\Controllers\PaymentWebhookController::class, 'wompiWebhook'])->name('api.pagos.webhook.wompi');
Route::post('/pagos/webhook/payu', [\App\Http\Controllers\PaymentWebhookController::class, 'payuConfirmation'])->name('api.pagos.webhook.payu');
Route::post('/pagos/webhook/bold', [\App\Http\Controllers\PaymentWebhookController::class, 'boldWebhook'])->name('api.pagos.webhook.bold');
Route::post('/pagos/webhook/mercadopago', [\App\Http\Controllers\PaymentWebhookController::class, 'mercadopagoWebhook'])->name('api.pagos.webhook.mercadopago');
