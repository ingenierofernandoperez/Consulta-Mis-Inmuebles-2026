<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\AgenteController;
use App\Http\Controllers\PqrsfController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\SurveyQuestionController;
use App\Http\Controllers\InternalAttributeController;
use App\Http\Controllers\ExternalAttributeController;
use App\Http\Controllers\IndustryAttributeController;
use App\Http\Controllers\AttributePostController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryPostController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ComplexController;
use App\Http\Controllers\CommentPostController;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\ConditionController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\DigitalSignatureController;
use App\Http\Controllers\EntityController;
use App\Http\Controllers\FormatController;
use App\Http\Controllers\GenderController;
use App\Http\Controllers\AgendaAppointmentController;
use App\Http\Controllers\GlossaryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BackofficeIndexController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\LegalContractController;
use App\Http\Controllers\LegalDocumentTemplateController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\NeighborhoodController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PropertyCatalogController;
use App\Http\Controllers\PropertyDetailsController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\PublicSignatureController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SwapController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SocialNetworkController;
use App\Http\Controllers\SpecialityController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\StratumController;
use App\Http\Controllers\SuggestionController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TagPostController;
use App\Http\Controllers\TypeAreaController;
use App\Http\Controllers\TypeGlossaryController;
use App\Http\Controllers\TypeAttributeController;
use App\Http\Controllers\TypeDocumentController;
use App\Http\Controllers\TypeCommissionController;
use App\Http\Controllers\TypeAgencyController;
use App\Http\Controllers\TypeBannerController;
use App\Http\Controllers\TypeComplexController;
use App\Http\Controllers\TypeDirectionController;
use App\Http\Controllers\TypeEntityController;
use App\Http\Controllers\TypeInventoryController;
use App\Http\Controllers\TypeFormController;
use App\Http\Controllers\TypePeriodController;
use App\Http\Controllers\TypeServiceController;
use App\Http\Controllers\TypePeopleController;
use App\Http\Controllers\TypeProductController;
use App\Http\Controllers\TypePublicationController;
use App\Http\Controllers\TypeNotificationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ZoneController;
use App\Models\Index;
use Illuminate\Support\Facades\Mail;
use App\Mail\MensajeParaAgente;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;
use App\Http\Controllers\AnalyticsController;
use App\Helpers\GoogleAnalyticsHelper;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
Route::get('/test-session', function () {
    session()->put('prueba', 'FUNCIONA');
    return 'Valor guardado = ' . session('prueba');
});

Route::get('/ga-test', function () {
    dd(GoogleAnalyticsHelper::runReport());
});

Route::get('/test-analytics', function () {
    try {
        $analytics = Analytics::getAnalyticsService();

        if (!$analytics) {
            return 'No se pudo inicializar Analytics. Revisa tus credenciales.';
        }

        $response = $analytics->properties->runReport([
            'property' => 'properties/' . config('analytics.property_id'),
            'dateRanges' => [
                ['startDate' => '7daysAgo', 'endDate' => 'today'],
            ],
            'metrics' => [
                ['name' => 'activeUsers'],
            ],
        ]);

        return $response->getRows();
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});


Route::get('/ga-test', function () {
    dd(GoogleAnalyticsHelper::runReport());
});

*/
Route::get('/depurar', function() {
    //Artisan::call('dump-autoload');
    Artisan::call('optimize:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:cache');
    Artisan::call('config:clear');
	Artisan::call('route:clear');
    // Artisan::call('route:list');
    // Artisan::call('route:cache');
	Artisan::call('clear-compiled');
	Artisan::call('view:clear');
    return redirect()->back();
});

Route::middleware(['auth'])->get('/admin/barcodes/regenerate', function () {
    if (!auth()->user() || !auth()->user()->has_role(config('app.administrador_role'))) {
        abort(403, 'Acceso restringido a administradores.');
    }
    $stats = \App\Support\BarcodeService::regenerateAll();
    if (request()->wantsJson() || request()->boolean('json')) {
        return response()->json(['ok' => true, 'regenerated' => $stats]);
    }
    alert()->success(
        'Códigos de Barras Regenerados',
        sprintf(
            'Usuarios: %d · Inmuebles: %d · Enseres: %d · Servicios: %d · Inventarios: %d · Agencias: %d',
            $stats['users'], $stats['properties'], $stats['products'], $stats['services'], $stats['inventories'], $stats['agencies']
        )
    );
    return redirect()->back();
})->name('backoffice.barcodes.regenerate');

// Rutas de autenticación en español
Route::get('iniciar-sesion', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('iniciar-sesion', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('cerrar-sesion', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::get('registro', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('registro', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

// Inicio de sesión / registro con proveedores externos (Google, ...)
Route::get('auth/{provider}/redirect', [App\Http\Controllers\Auth\SocialAuthController::class, 'redirect'])->name('social.redirect');
Route::get('auth/{provider}/callback', [App\Http\Controllers\Auth\SocialAuthController::class, 'callback'])->name('social.callback');

Route::get('contrasena/restablecer', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('contrasena/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('contrasena/restablecer/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('contrasena/restablecer', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');
Route::get('contrasena/confirmar', [App\Http\Controllers\Auth\ConfirmPasswordController::class, 'showConfirmForm'])->name('password.confirm');
Route::post('contrasena/confirmar', [App\Http\Controllers\Auth\ConfirmPasswordController::class, 'confirm']);

Route::get('email/verificar', [App\Http\Controllers\Auth\VerificationController::class, 'show'])->name('verification.notice');
Route::get('email/verificar/{id}/{hash}', [App\Http\Controllers\Auth\VerificationController::class, 'verify'])->name('verification.verify');
Route::post('email/reenviar', [App\Http\Controllers\Auth\VerificationController::class, 'resend'])->name('verification.resend');

// Route::get('home', [HomeController::class, 'index'])->name('home');

if (version_compare(PHP_VERSION, '8.0', '>=')) {
    // Ignores notices and reports all other kinds... and warnings
    error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
    // error_reporting(E_ALL ^ E_WARNING); // Maybe this is enough
    }
// ACCESSPUBLIC
// Route::get('/', function () {
//     return view('/');
// })->middleware('auth');

// API
Route::get('api', [ApiController::class, 'index']);

// GUEST

// MAILS

Route::get('sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap.xml');
Route::get('{indexnowKey}.txt', [\App\Http\Controllers\SeoConsoleController::class, 'serveIndexNowKey'])
    ->where('indexnowKey', '[a-f0-9]{32}')
    ->name('indexnow.key');

// FRONTOFFICE
Route::group(['as' => 'frontoffice.'], function () {
    Route::get('public-states/{country_id}', [UserController::class, 'states']);
    Route::get('public-cities/{state_id}', [UserController::class, 'cities']);
// INDEX
    Route::get('/', [IndexController::class, 'index'])->name('index');
    Route::get('consulta-de-inmuebles', [IndexController::class, 'search'])->name('consulta-de-inmuebles.search');
    Route::get('detalle-de-inmueble/{property}', [IndexController::class, 'show_property'])->name('detalle-de-inmueble.show');
    Route::get('detalle-de-inmueble/{property}/disponibilidad', [IndexController::class, 'checkVisitAvailability'])
        ->name('detalle-de-inmueble.availability')
        ->middleware('throttle:60,1');
    Route::get('agenda/disponibilidad', [IndexController::class, 'checkGeneralAvailability'])
        ->name('agenda.availability')
        ->middleware('throttle:60,1');
    Route::get('detalle-de-inmueble/{property}/inmueble', [IndexController::class, 'technicalSheet'])->name('detalle-de-inmueble.inmueble');
    Route::post('detalle-de-inmueble/{property}', [IndexController::class, 'store_agent'])
        ->name('detalle-de-inmueble.store_agent')
        ->middleware('throttle:5,1');
    Route::get('detalle-de-servicio/{service}', [IndexController::class, 'show_service'])->name('detalle-de-servicio.show');
    Route::get('detalle-de-agente/{agent}', [IndexController::class, 'show_agent'])->name('detalle-de-agente.show');
    Route::get('verificar-carnet/{identifier}', [UserController::class, 'verifyCarnetPublic'])->name('carnet.verify');
    Route::post('detalle-de-servicio/{property}', [IndexController::class, 'store_service'])
        ->name('detalle-de-servicio.store_service')
        ->middleware('throttle:5,1');
    Route::get('inmuebles', [IndexController::class, 'properties'])->name('inmuebles.index');
    Route::get('manual/ingresar-inmueble', [IndexController::class, 'manual_ingresar_inmueble'])->name('manual.ingresar-inmueble');
    // CATÁLOGOS Y BROCHURES INTERACTIVOS 3D (FLIPBOOKS TIPO HEYZINE)
    Route::get('catalogo/arriendos', [\App\Http\Controllers\CatalogFlipbookController::class, 'arriendos'])->name('catalogo.arriendos');
    Route::get('catalogo/ventas', [\App\Http\Controllers\CatalogFlipbookController::class, 'ventas'])->name('catalogo.ventas');
    Route::get('catalogo/inmueble/{identifier}', [\App\Http\Controllers\CatalogFlipbookController::class, 'inmueble'])->name('catalogo.inmueble');
    Route::get('catalogo/servicios', [\App\Http\Controllers\CatalogFlipbookController::class, 'servicios'])->name('catalogo.servicios');
    Route::get('catalogo/servicio/{identifier}', [\App\Http\Controllers\CatalogFlipbookController::class, 'servicio'])->name('catalogo.servicio');
    Route::get('catalogo/entidades', [\App\Http\Controllers\CatalogFlipbookController::class, 'entidades'])->name('catalogo.entidades');
    // TRACKING LIVIANO DE VENTANA EMERGENTE (POPUP)
    Route::post('popup-banner/{id}/track', [\App\Http\Controllers\PopupBannerController::class, 'track'])
        ->name('popup_banner.track')
        ->middleware('throttle:30,1');
    Route::get('inmuebles-en-venta', [IndexController::class, 'index_sales_properties'])->name('index.inmuebles-en-venta');
    Route::get('inmuebles-en-arriendo', [IndexController::class, 'index_rental_properties'])->name('index.inmuebles-en-arriendo');
    Route::get('inmuebles/destacados', [IndexController::class, 'featured'])->name('inmuebles.destacados.index');
    Route::get('servicios', [IndexController::class, 'services'])->name('servicios.index');
    // ACADEMIA INMOBILIARIA: CURSOS, CAPACITACIONES Y VERIFICADOR QR DE CERTIFICADOS
    Route::get('cursos-y-capacitaciones', [\App\Http\Controllers\CourseFrontController::class, 'index'])->name('cursos.index');
    Route::get('cursos', [\App\Http\Controllers\CourseFrontController::class, 'index'])->name('cursos.alias');
    Route::get('curso/{slug}', [\App\Http\Controllers\CourseFrontController::class, 'show'])->name('cursos.show');
    Route::post('curso/{slug}/inscribirse', [\App\Http\Controllers\CourseFrontController::class, 'enroll'])->name('cursos.enroll')->middleware('throttle:10,1');
    Route::get('verificar-certificado/{code?}', [\App\Http\Controllers\CourseFrontController::class, 'verifyCertificate'])->name('cursos.verify_certificate');
    Route::get('nosotros', [IndexController::class, 'aboutus'])->name('nosotros.index');
    // PAGOS Y PASARELAS DE COLOMBIA
    Route::get('pagos', [IndexController::class, 'pagos'])->name('pagos.index');
    Route::post('pagos/store', [IndexController::class, 'store_payment'])->name('pagos.store')->middleware('throttle:10,1');
    // DIRECTORIO PÚBLICO DE ENTIDADES INMOBILIARIAS DE COLOMBIA
    Route::get('entidades', [EntityController::class, 'publicDirectory'])->name('entidades.index');
    Route::get('directorio-inmobiliario', [EntityController::class, 'publicDirectory'])->name('entidades.directorio');
    Route::get('entidades/data', [EntityController::class, 'publicData'])->name('entidades.data');
    Route::get('entidades/ciudades/{stateCode}', [EntityController::class, 'publicCities'])->name('entidades.cities');
    Route::post('pagos/validate-user', [IndexController::class, 'validate_user'])->name('pagos.validate_user')->middleware('throttle:20,1');
    Route::post('pagos/consultar', [IndexController::class, 'lookup_payment'])->name('pagos.lookup')->middleware('throttle:20,1');
    Route::get('pagos/respuesta/{provider}', [\App\Http\Controllers\PaymentWebhookController::class, 'gatewayResponse'])->name('pagos.respuesta');
    Route::get('pagos/comprobante/{reference}', [\App\Http\Controllers\PaymentWebhookController::class, 'publicReceipt'])->name('pagos.comprobante');
    Route::get('wompi/response', function (\Illuminate\Http\Request $request) {
        return app(\App\Http\Controllers\PaymentWebhookController::class)->gatewayResponse($request, 'wompi');
    })->name('wompi.response');

    // FIRMA ELECTRÓNICA PÚBLICA Y VERIFICACIÓN QR (LEY 527/1999 · DECRETO 2364/2012)
    Route::get('firmar/{token}', [PublicSignatureController::class, 'showSigningPage'])->name('firma.sign');
    Route::post('firmar/{token}/otp', [PublicSignatureController::class, 'requestOtp'])->name('firma.otp')->middleware('throttle:10,1');
    Route::post('firmar/{token}/firmar', [PublicSignatureController::class, 'submitSignature'])->name('firma.submit')->middleware('throttle:10,1');
    Route::post('firmar/{token}/rechazar', [PublicSignatureController::class, 'rejectSignature'])->name('firma.reject')->middleware('throttle:10,1');
    Route::get('verificar-firma/{code}', [PublicSignatureController::class, 'verify'])->name('firma.verify');
    Route::get('verificar-constancia/{code?}', [\App\Http\Controllers\LegalCertificateController::class, 'verifyPublic'])->name('constancia.verify');
    
    Route::get('suscribirme', [SubscriptionController::class, 'publicPage'])->name('suscribirme');
    Route::post('suscribirse', [SubscriptionController::class, 'store'])->name('subscription.store')->middleware('throttle:5,1');
    Route::get('unsubscribe/{id}/{email}', [SubscriptionController::class, 'unsubscribe'])->name('subscription.unsubscribe');
    Route::get('noticias', [IndexController::class, 'posts'])->name('noticias.index');
    Route::get('detalle-de-noticia/{post}', [IndexController::class, 'show_post'])->name('detalle-de-noticia.show');
    Route::get('detalle-de-enser/{product}', [IndexController::class, 'show_product'])->name('detalle-de-enser.show');
    Route::get('preguntas-frecuentes', [IndexController::class, 'faq'])->name('preguntas-frecuentes.index');
    Route::post('preguntas-frecuentes/{faq}/vote', [IndexController::class, 'faq_vote'])->name('preguntas-frecuentes.vote');
    Route::get('glosario', [IndexController::class, 'glossary'])->name('glosario.index');
    Route::post('glosario/{glossary}/vote', [IndexController::class, 'glossary_vote'])->name('glosario.vote');
    Route::get('simulador-credito-hipotecario', [IndexController::class, 'simulador_hipotecario'])->name('simulador-hipotecario');
    Route::get('simulador-leasing-habitacional', [IndexController::class, 'simulador_leasing'])->name('simulador-leasing');
    Route::get('simulador-compra-cartera', [IndexController::class, 'simulador_cartera'])->name('simulador-cartera');
    Route::get('simulador-gastos-notariales', [IndexController::class, 'simulador_gastos'])->name('simulador-gastos');
    Route::get('simulador-capacidad-compra', [IndexController::class, 'simulador_capacidad'])->name('simulador-capacidad');
    Route::get('simulador-ganancia-ocasional', [IndexController::class, 'simulador_ganancia'])->name('simulador-ganancia');
    Route::get('simulador-incremento-arriendo', [IndexController::class, 'simulador_incremento_arriendo'])->name('simulador-incremento-arriendo');
    Route::get('simulador-canon-arriendo', [IndexController::class, 'simulador_canon_arriendo'])->name('simulador-canon-arriendo');
    Route::get('simulador-requisitos-arriendo', [IndexController::class, 'simulador_requisitos_arriendo'])->name('simulador-requisitos-arriendo');
    Route::get('simulador-rentabilidad-inmobiliaria', [IndexController::class, 'simulador_rentabilidad'])->name('simulador-rentabilidad');
    Route::get('enseres', [IndexController::class, 'products'])->name('enseres.index');
    Route::get('enseres-nuevos', [IndexController::class, 'index_news_products'])->name('index.enseres-nuevos');
    Route::get('enseres-usados', [IndexController::class, 'index_olds_products'])->name('index.enseres-usados');
    Route::get('proteccion-de-datos', [IndexController::class, 'habeas'])->name('proteccion-de-datos.index');
    Route::get('politicas-de-privacidad', [IndexController::class, 'privacy'])->name('politicas-de-privacidad.index');
    Route::get('terminos-y-condiciones', [IndexController::class, 'terms'])->name('terminos-y-condiciones.index');
    Route::get('encuestas', [IndexController::class, 'index_survey'])->name('encuestas.index');
    Route::get('encuestas/{slug}', [IndexController::class, 'show_survey'])->name('encuestas.show');
    Route::post('encuestas/{survey_id}', [IndexController::class, 'store_survey_response'])->name('encuestas.store')->middleware('throttle:5,1');
// PQRSF
    Route::get('atencion-al-cliente', [IndexController::class, 'pqrsf'])->name('atencion-al-cliente.index');
    Route::post('atencion-al-cliente', [IndexController::class, 'store_pqrsf'])->name('atencion-al-cliente.store')->middleware('throttle:5,1');
// CONTACT
    //Route::get('contactanos/index', [ContactController::class, 'create'])->name('index.create');
    //Route::get('contactanos/create', [ContactController::class, 'create'])->name('contactanos.create');
    //Route::post('contactanos/show', [IndexController::class, 'store'])->name('agente.store');
    Route::get('contactanos', [IndexController::class, 'index_contact'])->name('contactanos.index_contact');
    Route::post('contactanos', [IndexController::class, 'store_contact'])
        ->name('contactanos.store_contact')
        ->middleware('throttle:5,1');
    Route::get('contactanos.captcha', [IndexController::class, 'generateCaptcha'])->name('contactanos.captcha');
    
    // PAGOS (ruta definida arriba en frontoffice)
    //Route::get('captcha', 'CaptchaController@generateCaptcha')->name('captcha');

    //Route::get('contactanos/create', [IndexController::class, 'create'])->name('contactanos.create');
    //Route::post('contactanos/{contact}/show', [IndexController::class, 'show'])->name('contactanos.show');
// PERFIL
    Route::get('perfil', [UserController::class, 'perfil'])->name('usuario.perfil');
    Route::get('profile', [UserController::class, 'profile'])->name('user.profile');
    Route::get('profile/edit_password', [UserController::class, 'edit_password'])->name('user.edit_password');
    Route::put('profile/change_password', [UserController::class, 'change_password'])->name('user.change_password');
    Route::get('profile/{user}/edit', [UserController::class, 'edit'])->where('user', '[0-9]+')->name('user.edit');
    Route::put('profile/{user}/update', [UserController::class, 'update'])->where('user', '[0-9]+')->name('user.update');
    Route::resource('profile', UserController::class)->where(['profile' => '[0-9]+']);
    Route::resource('perfil', UserController::class)->where(['perfil' => '[0-9]+']);
// AGENTE
    Route::get('agente/schedule', [AgenteController::class, 'schedule'])->name('agente.schedule');
    Route::post('agente/store_schedule', [AgenteController::class, 'store_schedule'])->name('agente.store_schedule');
    Route::get('agente/appointments', [AgenteController::class, 'appointments'])->name('agente.appointments');
    Route::get('agente/prescriptions', [AgenteController::class, 'prescriptions'])->name('agente.prescriptions');
    Route::get('agente/invoices', [AgenteController::class, 'invoices'])->name('agente.invoices');
});

// BACKOFFICE
Route::group(['middleware' => ['auth', 'web'], 'as' => 'backoffice.'], function() {
// PAYMENT GATEWAYS
    Route::post('paymentgateway/seed-colombia', [\App\Http\Controllers\PaymentGatewayController::class, 'seedColombia'])->name('paymentgateway.seed_colombia');
    Route::post('paymentgateway/{id}/toggle-active', [\App\Http\Controllers\PaymentGatewayController::class, 'toggleActive'])->name('paymentgateway.toggle_active');
    Route::post('paymentgateway/{id}/toggle-mode', [\App\Http\Controllers\PaymentGatewayController::class, 'toggleTestMode'])->name('paymentgateway.toggle_mode');
    Route::resource('paymentgateway', \App\Http\Controllers\PaymentGatewayController::class);
    Route::post('paymentgateway/{id}/restore_ajax', [\App\Http\Controllers\PaymentGatewayController::class, 'restore'])->name('paymentgateway.restore_ajax');
// CASH RECEIPTS
    Route::get('cashreceipt/restore', [\App\Http\Controllers\CashReceiptController::class, 'restore'])->name('cashreceipt.restore');
    Route::resource('cashreceipt', \App\Http\Controllers\CashReceiptController::class);
    Route::post('cashreceipt_make_restore/{id}', [\App\Http\Controllers\CashReceiptController::class, 'make_restore'])->name('cashreceipt.make_restore');
    Route::get('cashreceipt/{cashreceipt}/pdf', [\App\Http\Controllers\CashReceiptController::class, 'pdf'])->name('cashreceipt.pdf');
// PAYMENTS
    Route::post('payment/{id}/status', [\App\Http\Controllers\PaymentController::class, 'updateStatus'])->name('payment.update_status');
    Route::post('payment/{id}/restore_ajax', [\App\Http\Controllers\PaymentController::class, 'restore'])->name('payment.restore_ajax');
    Route::get('payment/{id}/receipt', [\App\Http\Controllers\PaymentController::class, 'receipt'])->name('payment.receipt');
    Route::resource('payment', \App\Http\Controllers\PaymentController::class);
// ADMINISTRACION
    Route::get('administracion', [AdminController::class, 'show'])->name('administracion.show');
    Route::get('administracion/reporte-gestion-csv', [AdminController::class, 'exportManagementReportCsv'])->name('administracion.management_report_csv');

// JURÍDICA — DOCUMENTOS (MODELOS DINÁMICOS) Y CONTRATACIONES
    Route::prefix('juridica')->as('juridica.')->group(function () {
        // Documentos / Modelos Dinámicos
        Route::post('documentos/sync-index', [LegalDocumentTemplateController::class, 'syncIndex'])->name('documentos.sync_index');
        Route::get('documentos', [LegalDocumentTemplateController::class, 'index'])->name('documentos.index');
        Route::get('documentos/create', [LegalDocumentTemplateController::class, 'create'])->name('documentos.create');
        Route::post('documentos', [LegalDocumentTemplateController::class, 'store'])->name('documentos.store');
        Route::get('documentos/{id}/edit', [LegalDocumentTemplateController::class, 'edit'])->name('documentos.edit');
        Route::match(['put', 'patch'], 'documentos/{id}', [LegalDocumentTemplateController::class, 'update'])->name('documentos.update');
        Route::post('documentos/{id}/preview-compile', [LegalDocumentTemplateController::class, 'previewCompile'])->name('documentos.preview_compile');
        Route::match(['get', 'post'], 'documentos/{id}/quick-print', [LegalDocumentTemplateController::class, 'quickPrint'])->name('documentos.quick_print');
        Route::match(['get', 'post'], 'documentos/{id}/quick-word', [LegalDocumentTemplateController::class, 'quickExportWord'])->name('documentos.quick_word');
        Route::post('documentos/{id}/duplicate', [LegalDocumentTemplateController::class, 'duplicate'])->name('documentos.duplicate');
        Route::post('documentos/{id}/toggle-active', [LegalDocumentTemplateController::class, 'toggleActive'])->name('documentos.toggle_active');
        Route::post('documentos/{id}/restore_ajax', [LegalDocumentTemplateController::class, 'restoreAjax'])->name('documentos.restore_ajax');
        Route::get('documentos/{id}', [LegalDocumentTemplateController::class, 'show'])->name('documentos.show');
        Route::delete('documentos/{id}', [LegalDocumentTemplateController::class, 'destroy'])->name('documentos.destroy');

        // Contrataciones (Venta, Arriendo, Corretaje y Avalúos R.A.A.)
        Route::post('contrataciones/compile-ajax', [LegalContractController::class, 'compileAjax'])->name('contrataciones.compile_ajax');
        Route::get('contrataciones', [LegalContractController::class, 'index'])->name('contrataciones.index');
        Route::get('contrataciones/create', [LegalContractController::class, 'create'])->name('contrataciones.create');
        Route::post('contrataciones', [LegalContractController::class, 'store'])->name('contrataciones.store');
        Route::get('contrataciones/{id}/edit', [LegalContractController::class, 'edit'])->name('contrataciones.edit');
        Route::match(['put', 'patch'], 'contrataciones/{id}', [LegalContractController::class, 'update'])->name('contrataciones.update');
        Route::post('contrataciones/{id}/status', [LegalContractController::class, 'updateStatus'])->name('contrataciones.update_status');
        Route::get('contrataciones/{id}/imprimir', [LegalContractController::class, 'print'])->name('contrataciones.print');
        Route::get('contrataciones/{id}/word', [LegalContractController::class, 'exportWord'])->name('contrataciones.word');
        Route::post('contrataciones/{id}/restore_ajax', [LegalContractController::class, 'restoreAjax'])->name('contrataciones.restore_ajax');
        Route::get('contrataciones/{id}', [LegalContractController::class, 'show'])->name('contrataciones.show');
        Route::delete('contrataciones/{id}', [LegalContractController::class, 'destroy'])->name('contrataciones.destroy');

        // Constancias, Certificados y Paz y Salvos (Con y Sin Propiedad Horizontal · QR Verificable)
        Route::post('constancias/compile-ajax', [\App\Http\Controllers\LegalCertificateController::class, 'compileAjax'])->name('constancias.compile_ajax');
        Route::get('constancias', [\App\Http\Controllers\LegalCertificateController::class, 'index'])->name('constancias.index');
        Route::get('constancias/create', [\App\Http\Controllers\LegalCertificateController::class, 'create'])->name('constancias.create');
        Route::post('constancias', [\App\Http\Controllers\LegalCertificateController::class, 'store'])->name('constancias.store');
        Route::get('constancias/{id}/edit', [\App\Http\Controllers\LegalCertificateController::class, 'edit'])->where('id', '[0-9]+')->name('constancias.edit');
        Route::match(['put', 'patch'], 'constancias/{id}', [\App\Http\Controllers\LegalCertificateController::class, 'update'])->where('id', '[0-9]+')->name('constancias.update');
        Route::post('constancias/{id}/status', [\App\Http\Controllers\LegalCertificateController::class, 'updateStatus'])->where('id', '[0-9]+')->name('constancias.update_status');
        Route::get('constancias/{id}/imprimir', [\App\Http\Controllers\LegalCertificateController::class, 'printPdf'])->where('id', '[0-9]+')->name('constancias.print');
        Route::get('constancias/{id}/word', [\App\Http\Controllers\LegalCertificateController::class, 'exportWord'])->where('id', '[0-9]+')->name('constancias.word');
        Route::post('constancias/{id}/restore_ajax', [\App\Http\Controllers\LegalCertificateController::class, 'restoreAjax'])->where('id', '[0-9]+')->name('constancias.restore_ajax');
        Route::get('constancias/{id}', [\App\Http\Controllers\LegalCertificateController::class, 'show'])->where('id', '[0-9]+')->name('constancias.show');
        Route::delete('constancias/{id}', [\App\Http\Controllers\LegalCertificateController::class, 'destroy'])->where('id', '[0-9]+')->name('constancias.destroy');

        // Firmas Electrónicas y Evidencia Forense (Ley 527/1999 · Decreto 2364/2012 · CGP Art. 244)
        Route::get('firmas', [DigitalSignatureController::class, 'index'])->name('firmas.index');
        Route::post('firmas/firma-gerente', [DigitalSignatureController::class, 'saveManagerSignature'])->name('firmas.save_manager_signature');
        Route::get('firmas/create', [DigitalSignatureController::class, 'create'])->name('firmas.create');
        Route::post('firmas', [DigitalSignatureController::class, 'store'])->name('firmas.store');
        Route::post('firmas/{envelope}/firmante/{signer}/enviar-correo', [DigitalSignatureController::class, 'sendEmailInvite'])->name('firmas.send_email');
        Route::get('firmas/{id}/certificado', [DigitalSignatureController::class, 'certificate'])->name('firmas.certificate');
        Route::post('firmas/{id}/anular', [DigitalSignatureController::class, 'cancel'])->name('firmas.cancel');
        Route::post('firmas/{id}/restore_ajax', [DigitalSignatureController::class, 'restoreAjax'])->name('firmas.restore_ajax');
        Route::get('firmas/{id}', [DigitalSignatureController::class, 'show'])->name('firmas.show');
        Route::delete('firmas/{id}', [DigitalSignatureController::class, 'destroy'])->name('firmas.destroy');
    });

// PAYMENT RESPONSES
Route::get('/epayco/response', [\App\Http\Controllers\PaymentWebhookController::class, 'epaycoResponse'])->name('epayco.response');
// ENCUESTAS
    Route::post('survey/seed-defaults', [SurveyController::class, 'seedDefaults'])->name('survey.seed_defaults');
    Route::resource('survey', SurveyController::class);
    Route::post('survey_question', [SurveyQuestionController::class, 'store'])->name('survey_question.store');
    Route::get('survey_question/{survey_question}/edit', [SurveyQuestionController::class, 'edit'])->name('survey_question.edit');
    Route::put('survey_question/{survey_question}', [SurveyQuestionController::class, 'update'])->name('survey_question.update');
    Route::delete('survey_question/{survey_question}', [SurveyQuestionController::class, 'destroy'])->name('survey_question.destroy');
    // SURVEY RESPONSES
    Route::get('survey/{survey}/responses', [\App\Http\Controllers\SurveyResponseController::class, 'index'])->name('survey_response.index');
    Route::get('survey/{survey}/responses/{survey_response}', [\App\Http\Controllers\SurveyResponseController::class, 'show'])->name('survey_response.show');
    Route::delete('survey/{survey}/responses/{survey_response}', [\App\Http\Controllers\SurveyResponseController::class, 'destroy'])->name('survey_response.destroy');
// ANALYTICS
    Route::get('analytics-dashboard', [AnalyticsController::class, 'dashboard'])->name('analytics.dashboard');
// PQRSF
    Route::resource('pqrsf', PqrsfController::class);
// CONTACT
/*
    //Route::resource('contact', ContactController::class);
    Route::resource('contactanos', ContactController::class);
    Route::get('contactanos/{contact}', [ContactController::class, 'create'])->name('contactanos.create');
    Route::post('contactanos/{contact}', [ContactController::class, 'store'])->name('contactanos.store');
    Route::get('contact', [ContactController::class, 'index'])->name('contact.index');
    Route::get('contact/create', [ContactController::class, 'create'])->name('contact.create');
    Route::get('contact/{contact}/edit', [ContactController::class, 'edit'])->name('contact.edit');
    Route::get('contact/{contact}/show', [ContactController::class, 'show'])->name('contact.show');
    Route::delete('contact/{contact}/destroy', [ContactController::class, 'destroy'])->name('contact.destroy');
    Route::get('contact/restore', [ContactController::class, 'restore'])->name('contact.restore');
    Route::post('contact_make_restore', [ContactController::class, 'make_restore'])->name('contact.make_restore');
    Route::get('contact_export', [ContactController::class, 'export'])->name('contact.export');
    Route::get('contact_import', [ContactController::class, 'import'])->name('contact.import');
    Route::post('contact_make_import', [ContactController::class, 'make_import'])->name('contact.make_import');
    Route::get('contact/generate', [ContactController::class, 'generate'])->name('contact.generate');
    Route::get('contact/print', [ContactController::class, 'print'])->name('contact.print');
*/
// INDEX (Mensajes de Contáctanos y Formularios Web en Backoffice)
    Route::get('index/restore', [BackofficeIndexController::class, 'restore'])->name('index.restore');
    Route::post('index_make_restore/{id?}', [BackofficeIndexController::class, 'make_restore'])->name('index.make_restore');
    Route::get('index_export', [BackofficeIndexController::class, 'export'])->name('index.export');
    Route::get('index_import', [BackofficeIndexController::class, 'import'])->name('index.import');
    Route::post('index_make_import', [BackofficeIndexController::class, 'make_import'])->name('index.make_import');
    Route::get('index/generate', [BackofficeIndexController::class, 'generate'])->name('index.generate');
    Route::get('index/print', [BackofficeIndexController::class, 'print'])->name('index.print');
    Route::get('index', [BackofficeIndexController::class, 'index'])->name('index.index');
    Route::get('index/create', [BackofficeIndexController::class, 'create'])->name('index.create');
    Route::post('index', [BackofficeIndexController::class, 'store'])->name('index.store');
    Route::get('index/{index}/edit', [BackofficeIndexController::class, 'edit'])->name('index.edit');
    Route::get('index/{index}/show', [BackofficeIndexController::class, 'show'])->name('index.show_detail');
    Route::get('index/{index}', [BackofficeIndexController::class, 'show'])->name('index.show');
    Route::put('index/{index}', [BackofficeIndexController::class, 'update'])->name('index.update');
    Route::patch('index/{index}', [BackofficeIndexController::class, 'update']);
    Route::delete('index/{index}/destroy', [BackofficeIndexController::class, 'destroy'])->name('index.destroy_legacy');
    Route::delete('index/{index}', [BackofficeIndexController::class, 'destroy'])->name('index.destroy');
// USER
    Route::get('user/generate', [UserController::class, 'generate'])->name('user.generate');
    Route::get('user/print', [UserController::class, 'print'])->name('user.print');
    Route::get('user/edit_password', [UserController::class, 'edit_password'])->name('user.edit_password');
    Route::put('user/change_password', [UserController::class, 'change_password'])->name('user.change_password');
    Route::get('user/carnets', [UserController::class, 'carnetsStudio'])->name('user.carnets_studio');
    Route::post('user/carnets/config', [UserController::class, 'saveCarnetConfig'])->name('user.carnets_config');
    Route::get('user/carnets/carnets.pdf', [UserController::class, 'listPdfs'])->name('user.carnets');
    Route::post('user/authority/reassign-deleted', [UserController::class, 'reassignAllDeletedAuthority'])->name('user.authority_reassign_deleted');
    Route::get('user_export', [UserController::class, 'export'])->name('user.export');
    Route::get('user_import', [UserController::class, 'import'])->name('user.import');
    Route::post('user_make_import', [UserController::class, 'make_import'])->name('user.make_import');
    Route::resource('user', UserController::class);
    Route::get('user/{user}/show', [UserController::class, 'show'])->name('user.show_detail');
    Route::get('user/{user}/authority-summary', [UserController::class, 'authoritySummary'])->name('user.authority_summary');
    Route::post('user/{user}/authority-transfer', [UserController::class, 'transferAuthority'])->name('user.authority_transfer');
    Route::delete('user/{user}/destroy', [UserController::class, 'destroy'])->name('user.destroy_ajax');
    Route::put('user/{user}/restore', [UserController::class, 'restore'])->name('user.restore');
    Route::get('user/{user}/carnet', [UserController::class, 'generatePdf'])->name('user.carnet');
    Route::get('user/{user}/assign_role', [UserController::class, 'assign_role'])->name('user.assign_role');
    Route::post('user/{user}/bank-account/{account}/default', [UserController::class, 'setDefaultBankAccount'])->name('user.bank_account_default');
    Route::post('user/{user}/role_assignment', [UserController::class, 'role_assignment'])->name('user.role_assignment');
    Route::get('user/{user}/assign_permission', [UserController::class, 'assign_permission'])->name('user.assign_permission');
    Route::post('user/{user}/permission_assignment', [UserController::class, 'permission_assignment'])->name('user.permission_assignment');
    Route::get('user/{user}/assign_speciality', [UserController::class, 'assign_speciality'])->name('user.assign_speciality');
    Route::get('user/{user}/assign_position', [UserController::class, 'assign_position'])->name('user.assign_position');
    Route::post('user/{user}/speciality_assignment', [UserController::class, 'speciality_assignment'])->name('user.speciality_assignment');
    Route::post('user/{user}/position_assignment', [UserController::class, 'position_assignment'])->name('user.position_assignment');
    Route::get('states/{country_id}', [UserController::class, 'states'])->name('user.states');
    Route::get('cities/{state_id}', [UserController::class, 'cities'])->name('user.cities');
    Route::get('neighborhoods/{city_id}', [UserController::class, 'neighborhoods'])->name('user.neighborhoods');
    Route::get('profile', [UserController::class, 'profile'])->name('user.profile');
    Route::get('profile/edit_password', [UserController::class, 'edit_password'])->name('user.profile_edit_password');
    Route::put('profile/change_password', [UserController::class, 'change_password'])->name('user.profile_change_password');
    Route::get('profile/{user}/edit', [UserController::class, 'edit'])->name('user.profile_edit');
    Route::put('profile/{user}/update', [UserController::class, 'update'])->name('user.profile_update');
    Route::get('logout', [UserController::class, 'logout'])->name('user.logout');
// AGENCY
    Route::get('agency/restore', [AgencyController::class, 'restore'])->name('agency.restore');
    Route::post('agency_make_restore', [AgencyController::class, 'make_restore'])->name('agency.make_restore');
    Route::get('agency_export', [AgencyController::class, 'export'])->name('agency.export');
    Route::get('agency_import', [AgencyController::class, 'import'])->name('agency.import');
    Route::post('agency_make_import', [AgencyController::class, 'make_import'])->name('agency.make_import');
    Route::get('agency/generate', [AgencyController::class, 'generate'])->name('agency.generate');
    Route::get('agency/print', [AgencyController::class, 'print'])->name('agency.print');
    Route::resource('agency', AgencyController::class);
    Route::get('agency', [AgencyController::class, 'index'])->name('agency.index');
    Route::get('agency/create', [AgencyController::class, 'create'])->name('agency.create');
    Route::get('agency/{agency}/edit', [AgencyController::class, 'edit'])->name('agency.edit');
    Route::get('agency/{agency}/show', [AgencyController::class, 'show'])->name('agency.show');
    Route::post('agency/{agency}/bank-account/{account}/default', [AgencyController::class, 'setDefaultBankAccount'])->name('agency.bank_account_default');
    Route::delete('agency/{agency}/destroy', [AgencyController::class, 'destroy'])->name('agency.destroy');
    Route::get('states/{country_id}', [AgencyController::class, 'states'])->name('agency.states');
    Route::get('cities/{state_id}', [AgencyController::class, 'cities'])->name('agency.cities');
// BANNER VENTANA EMERGENTE (POPUP INICIO)
    Route::get('popup-banner', [\App\Http\Controllers\PopupBannerController::class, 'index'])->name('popup_banner.index');
    Route::get('popup-banner/create', [\App\Http\Controllers\PopupBannerController::class, 'create'])->name('popup_banner.create');
    Route::post('popup-banner', [\App\Http\Controllers\PopupBannerController::class, 'store'])->name('popup_banner.store');
    Route::get('popup-banner/{id}/edit', [\App\Http\Controllers\PopupBannerController::class, 'edit'])->name('popup_banner.edit');
    Route::put('popup-banner/{id}', [\App\Http\Controllers\PopupBannerController::class, 'update'])->name('popup_banner.update');
    Route::post('popup-banner/{id}/toggle', [\App\Http\Controllers\PopupBannerController::class, 'toggleActive'])->name('popup_banner.toggle');
    Route::post('popup-banner/{id}/duplicate', [\App\Http\Controllers\PopupBannerController::class, 'duplicate'])->name('popup_banner.duplicate');
    Route::delete('popup-banner/{id}', [\App\Http\Controllers\PopupBannerController::class, 'destroy'])->name('popup_banner.destroy');
    Route::post('popup-banner/{id}/restore', [\App\Http\Controllers\PopupBannerController::class, 'restore'])->name('popup_banner.restore');
// BANNER
    Route::get('banner/restore', [BannerController::class, 'restore'])->name('banner.restore');
    Route::post('banner_make_restore', [BannerController::class, 'make_restore'])->name('banner.make_restore');
    Route::get('banner_export', [BannerController::class, 'export'])->name('banner.export');
    Route::get('banner_import', [BannerController::class, 'import'])->name('banner.import');
    Route::post('banner_make_import', [BannerController::class, 'make_import'])->name('banner.make_import');
    Route::get('banner/generate', [BannerController::class, 'generate'])->name('banner.generate');
    Route::get('banner/print', [BannerController::class, 'print'])->name('banner.print');
    Route::resource('banner', BannerController::class);
    Route::get('banner', [BannerController::class, 'index'])->name('banner.index');
    Route::get('banner/create', [BannerController::class, 'create'])->name('banner.create');
    Route::get('banner/{banner}/edit', [BannerController::class, 'edit'])->name('banner.edit');
    Route::get('banner/{banner}/show', [BannerController::class, 'show'])->name('banner.show');
    Route::delete('banner/{banner}/destroy', [BannerController::class, 'destroy'])->name('banner.destroy');
    Route::get('states/{country_id}', [BannerController::class, 'states'])->name('banner.states');
    Route::get('cities/{state_id}', [BannerController::class, 'cities'])->name('banner.cities');
// FORM
    Route::get('form/restore', [FormController::class, 'restore'])->name('form.restore');
    Route::post('form_make_restore', [FormController::class, 'make_restore'])->name('form.make_restore');
    Route::get('form_export', [FormController::class, 'export'])->name('form.export');
    Route::get('form_import', [FormController::class, 'import'])->name('form.import');
    Route::post('form_make_import', [FormController::class, 'make_import'])->name('form.make_import');
    Route::get('form/generate', [FormController::class, 'generate'])->name('form.generate');
    Route::get('form/print', [FormController::class, 'print'])->name('form.print');
    Route::resource('form', FormController::class);
    Route::get('form', [FormController::class, 'index'])->name('form.index');
    Route::get('form/create', [FormController::class, 'create'])->name('form.create');
    Route::get('form/{form}/edit', [FormController::class, 'edit'])->name('form.edit');
    Route::get('form/{form}/show', [FormController::class, 'show'])->name('form.show');
    Route::delete('form/{form}/destroy', [FormController::class, 'destroy'])->name('form.destroy');
// GLOSSARY
    Route::get('glossary/restore', [GlossaryController::class, 'restore'])->name('glossary.restore');
    Route::post('glossary_make_restore', [GlossaryController::class, 'make_restore'])->name('glossary.make_restore');
    Route::get('glossary_export', [GlossaryController::class, 'export'])->name('glossary.export');
    Route::get('glossary_import', [GlossaryController::class, 'import'])->name('glossary.import');
    Route::post('glossary_make_import', [GlossaryController::class, 'make_import'])->name('glossary.make_import');
    Route::get('glossary/generate', [GlossaryController::class, 'generate'])->name('glossary.generate');
    Route::get('glossary/print', [GlossaryController::class, 'print'])->name('glossary.print');
    Route::resource('glossary', GlossaryController::class);
    Route::get('glossary', [GlossaryController::class, 'index'])->name('glossary.index');
    Route::get('glossary/create', [GlossaryController::class, 'create'])->name('glossary.create');
    Route::get('glossary/{glossary}/edit', [GlossaryController::class, 'edit'])->name('glossary.edit');
    Route::get('glossary/{glossary}/show', [GlossaryController::class, 'show'])->name('glossary.show');
    Route::delete('glossary/{glossary}/destroy', [GlossaryController::class, 'destroy'])->name('glossary.destroy');
// SUBSCRIPTION
    Route::resource('subscription', SubscriptionController::class);
    Route::get('subscription', [SubscriptionController::class, 'index'])->name('subscription.index');
    Route::delete('subscription/{subscription}/destroy', [SubscriptionController::class, 'destroy'])->name('subscription.destroy');
    Route::post('subscription/mass-email', [SubscriptionController::class, 'sendMassEmail'])->name('subscription.mass_email');
    Route::post('subscription/{id}/toggle-active', [SubscriptionController::class, 'toggleActive'])->name('subscription.toggle_active');
    Route::get('subscription/restore/{id}', [SubscriptionController::class, 'restore'])->name('subscription.restore');
// FAQ
    Route::resource('faq', App\Http\Controllers\FaqController::class);
    Route::get('faq', [App\Http\Controllers\FaqController::class, 'index'])->name('faq.index');
    Route::get('faq/create', [App\Http\Controllers\FaqController::class, 'create'])->name('faq.create');
    Route::get('faq/{faq}/edit', [App\Http\Controllers\FaqController::class, 'edit'])->name('faq.edit');
    Route::get('faq/{faq}/show', [App\Http\Controllers\FaqController::class, 'show'])->name('faq.show');
    Route::delete('faq/{faq}/destroy', [App\Http\Controllers\FaqController::class, 'destroy'])->name('faq.destroy');
// MANAGEMENT
    Route::get('management/restore', [ManagementController::class, 'restore'])->name('management.restore');
    Route::post('management_make_restore', [ManagementController::class, 'make_restore'])->name('management.make_restore');
    Route::get('management_export', [ManagementController::class, 'export'])->name('management.export');
    Route::get('management_import', [ManagementController::class, 'import'])->name('management.import');
    Route::post('management_make_import', [ManagementController::class, 'make_import'])->name('management.make_import');
    Route::get('management/generate', [ManagementController::class, 'generate'])->name('management.generate');
    Route::get('management/print', [ManagementController::class, 'print'])->name('management.print');
    Route::resource('management', ManagementController::class);
    Route::get('management', [ManagementController::class, 'index'])->name('management.index');
    Route::get('management/create', [ManagementController::class, 'create'])->name('management.create');
    Route::get('management/{management}/edit', [ManagementController::class, 'edit'])->name('management.edit');
    Route::get('management/{management}/show', [ManagementController::class, 'show'])->name('management.show');
    Route::delete('management/{management}/destroy', [ManagementController::class, 'destroy'])->name('management.destroy');
// LEASE
    Route::get('lease/restore', [LeaseController::class, 'restore'])->name('lease.restore');
    Route::post('lease_make_restore', [LeaseController::class, 'make_restore'])->name('lease.make_restore');
    Route::get('lease_export', [LeaseController::class, 'export'])->name('lease.export');
    Route::get('lease_import', [LeaseController::class, 'import'])->name('lease.import');
    Route::post('lease_make_import', [LeaseController::class, 'make_import'])->name('lease.make_import');
    Route::get('lease/generate', [LeaseController::class, 'generate'])->name('lease.generate');
    Route::get('lease/print', [LeaseController::class, 'print'])->name('lease.print');
    Route::resource('lease', LeaseController::class);
    Route::get('lease', [LeaseController::class, 'index'])->name('lease.index');
    Route::get('lease/create', [LeaseController::class, 'create'])->name('lease.create');
    Route::get('lease/{lease}/edit', [LeaseController::class, 'edit'])->name('lease.edit');
    Route::get('lease/{lease}/show', [LeaseController::class, 'show'])->name('lease.show');
    Route::delete('lease/{lease}/destroy', [LeaseController::class, 'destroy'])->name('lease.destroy');
// SALE
    Route::get('sale/restore', [SaleController::class, 'restore'])->name('sale.restore');
    Route::post('sale_make_restore', [SaleController::class, 'make_restore'])->name('sale.make_restore');
    Route::get('sale_export', [SaleController::class, 'export'])->name('sale.export');
    Route::get('sale_import', [SaleController::class, 'import'])->name('sale.import');
    Route::post('sale_make_import', [SaleController::class, 'make_import'])->name('sale.make_import');
    Route::get('sale/generate', [SaleController::class, 'generate'])->name('sale.generate');
    Route::get('sale/print', [SaleController::class, 'print'])->name('sale.print');
    Route::resource('sale', SaleController::class);
    Route::get('sale', [SaleController::class, 'index'])->name('sale.index');
    Route::get('sale/create', [SaleController::class, 'create'])->name('sale.create');
    Route::get('sale/{sale}/edit', [SaleController::class, 'edit'])->name('sale.edit');
    Route::get('sale/{sale}/show', [SaleController::class, 'show'])->name('sale.show');
    Route::delete('sale/{sale}/destroy', [SaleController::class, 'destroy'])->name('sale.destroy');
// SALE
    Route::get('swap/restore', [SwapController::class, 'restore'])->name('swap.restore');
    Route::post('swap_make_restore', [SwapController::class, 'make_restore'])->name('swap.make_restore');
    Route::get('swap_export', [SwapController::class, 'export'])->name('swap.export');
    Route::get('swap_import', [SwapController::class, 'import'])->name('swap.import');
    Route::post('swap_make_import', [SwapController::class, 'make_import'])->name('swap.make_import');
    Route::get('swap/generate', [SwapController::class, 'generate'])->name('swap.generate');
    Route::get('swap/print', [SwapController::class, 'print'])->name('swap.print');
    Route::resource('swap', SwapController::class);
    Route::get('swap', [SwapController::class, 'index'])->name('swap.index');
    Route::get('swap/create', [SwapController::class, 'create'])->name('swap.create');
    Route::get('swap/{swap}/edit', [SwapController::class, 'edit'])->name('swap.edit');
    Route::get('swap/{swap}/show', [SwapController::class, 'show'])->name('swap.show');
    Route::delete('swap/{swap}/destroy', [SwapController::class, 'destroy'])->name('swap.destroy');
// SERVICE
    Route::post('service/enrich-legal', [ServiceController::class, 'enrichLegal'])->name('service.enrich_legal');
    Route::post('service/{id}/enrich-legal', [ServiceController::class, 'enrichSingle'])->name('service.enrich_single');
    Route::post('service/{id}/toggle-active', [ServiceController::class, 'toggleActive'])->name('service.toggle_active');
    Route::delete('service/{id}/destroy_ajax', [ServiceController::class, 'destroy_ajax'])->name('service.destroy_ajax');
    Route::post('service/{id}/restore_ajax', [ServiceController::class, 'restore_ajax'])->name('service.restore_ajax');
    Route::get('service/restore', [ServiceController::class, 'restore'])->name('service.restore');
    Route::post('service_make_restore', [ServiceController::class, 'make_restore'])->name('service.make_restore');
    Route::get('service_export', [ServiceController::class, 'export'])->name('service.export');
    Route::get('service_import', [ServiceController::class, 'import'])->name('service.import');
    Route::post('service_make_import', [ServiceController::class, 'make_import'])->name('service.make_import');
    Route::get('service/generate', [ServiceController::class, 'generate'])->name('service.generate');
    Route::get('service/print', [ServiceController::class, 'print'])->name('service.print');
    Route::resource('service', ServiceController::class);
    Route::get('service/{service}/show', [ServiceController::class, 'show'])->name('service.show.legacy');
    Route::delete('service/{service}/destroy', [ServiceController::class, 'destroy'])->name('service.destroy.legacy');
// SOCIAL NETWORK
    Route::get('socialnetwork/restore', [SocialNetworkController::class, 'restore'])->name('socialnetwork.restore');
    Route::post('socialnetwork_make_restore', [SocialNetworkController::class, 'make_restore'])->name('socialnetwork.make_restore');
    Route::get('socialnetwork_export', [SocialNetworkController::class, 'export'])->name('socialnetwork.export');
    Route::get('socialnetwork_import', [SocialNetworkController::class, 'import'])->name('socialnetwork.import');
    Route::post('socialnetwork_make_import', [SocialNetworkController::class, 'make_import'])->name('socialnetwork.make_import');
    Route::get('socialnetwork/generate', [SocialNetworkController::class, 'generate'])->name('socialnetwork.generate');
    Route::get('socialnetwork/print', [SocialNetworkController::class, 'print'])->name('socialnetwork.print');
    Route::resource('socialnetwork', SocialNetworkController::class);
    Route::get('socialnetwork', [SocialNetworkController::class, 'index'])->name('socialnetwork.index');
    Route::get('socialnetwork/create', [SocialNetworkController::class, 'create'])->name('socialnetwork.create');
    Route::get('socialnetwork/{socialnetwork}/edit', [SocialNetworkController::class, 'edit'])->name('socialnetwork.edit');
    Route::get('socialnetwork/{socialnetwork}/show', [SocialNetworkController::class, 'show'])->name('socialnetwork.show');
    Route::delete('socialnetwork/{socialnetwork}/destroy', [SocialNetworkController::class, 'destroy'])->name('socialnetwork.destroy');
// ROLE
    Route::get('role/restore', [RoleController::class, 'restore'])->name('role.restore');
    Route::post('role_make_restore', [RoleController::class, 'make_restore'])->name('role.make_restore');
    Route::put('role/{id}/restore_item', [RoleController::class, 'restore_item'])->name('role.restore_item');
    Route::get('role_export', [RoleController::class, 'export'])->name('role.export');
    Route::get('role_import', [RoleController::class, 'import'])->name('role.import');
    Route::post('role_make_import', [RoleController::class, 'make_import'])->name('role.make_import');
    Route::get('role/generate', [RoleController::class, 'generate'])->name('role.generate');
    Route::get('role/print', [RoleController::class, 'print'])->name('role.print');
    Route::resource('role', RoleController::class);
    Route::delete('role/{role}/destroy', [RoleController::class, 'destroy'])->name('role.destroy_ajax');
// PERMISSION
    Route::get('permission/restore', [PermissionController::class, 'restore'])->name('permission.restore');
    Route::post('permission_make_restore', [PermissionController::class, 'make_restore'])->name('permission.make_restore');
    Route::put('permission/{id}/restore_item', [PermissionController::class, 'restore_item'])->name('permission.restore_item');
    Route::get('permission_export', [PermissionController::class, 'export'])->name('permission.export');
    Route::get('permission_import', [PermissionController::class, 'import'])->name('permission.import');
    Route::post('permission_make_import', [PermissionController::class, 'make_import'])->name('permission.make_import');
    Route::get('permission/generate', [PermissionController::class, 'generate'])->name('permission.generate');
    Route::get('permission/print', [PermissionController::class, 'print'])->name('permission.print');
    Route::resource('permission', PermissionController::class);
    Route::delete('permission/{permission}/destroy', [PermissionController::class, 'destroy'])->name('permission.destroy_ajax');
// SPECIALITY
    Route::post('speciality/{id}/toggle-active', [SpecialityController::class, 'toggleActive'])->name('speciality.toggle_active');
    Route::get('speciality/restore', [SpecialityController::class, 'restore'])->name('speciality.restore');
    Route::post('speciality_make_restore', [SpecialityController::class, 'make_restore'])->name('speciality.make_restore');
    Route::put('speciality/{id}/restore_item', [SpecialityController::class, 'restore_item'])->name('speciality.restore_item');
    Route::get('speciality_export', [SpecialityController::class, 'export'])->name('speciality.export');
    Route::get('speciality_import', [SpecialityController::class, 'import'])->name('speciality.import');
    Route::post('speciality_make_import', [SpecialityController::class, 'make_import'])->name('speciality.make_import');
    Route::get('speciality/generate', [SpecialityController::class, 'generate'])->name('speciality.generate');
    Route::get('speciality/print', [SpecialityController::class, 'print'])->name('speciality.print');
    Route::resource('speciality', SpecialityController::class);
    Route::delete('speciality/{speciality}/destroy', [SpecialityController::class, 'destroy'])->name('speciality.destroy_ajax');
// POSITION
    Route::get('position/restore', [PositionController::class, 'restore'])->name('position.restore');
    Route::post('position_make_restore', [PositionController::class, 'make_restore'])->name('position.make_restore');
    Route::put('position/{id}/restore_item', [PositionController::class, 'restore_item'])->name('position.restore_item');
    Route::delete('position/{id}/force-delete', [PositionController::class, 'force_delete'])->where('id', '[0-9]+')->name('position.force_delete');
    Route::post('position/quick-store', [PositionController::class, 'quickStore'])->name('position.quick_store');
    Route::get('position_export', [PositionController::class, 'export'])->name('position.export');
    Route::get('position_import', [PositionController::class, 'import'])->name('position.import');
    Route::post('position_make_import', [PositionController::class, 'make_import'])->name('position.make_import');
    Route::get('position/generate', [PositionController::class, 'generate'])->name('position.generate');
    Route::get('position/print', [PositionController::class, 'print'])->name('position.print');
    Route::resource('position', PositionController::class);
    Route::post('position/{position}/toggle-active', [PositionController::class, 'toggleActive'])->name('position.toggle_active');
    Route::post('position/{position}/sync-users', [PositionController::class, 'syncUsers'])->name('position.sync_users');
    Route::delete('position/{position}/destroy', [PositionController::class, 'destroy'])->name('position.destroy_ajax');
// COUNTRY
    Route::get('country/restore', [CountryController::class, 'restore'])->name('country.restore');
    Route::post('country_make_restore', [CountryController::class, 'make_restore'])->name('country.make_restore');
    Route::get('country_export', [CountryController::class, 'export'])->name('country.export');
    Route::get('country_import', [CountryController::class, 'import'])->name('country.import');
    Route::post('country_make_import', [CountryController::class, 'make_import'])->name('country.make_import');
    Route::get('country/generate', [CountryController::class, 'generate'])->name('country.generate');
    Route::get('country/print', [CountryController::class, 'print'])->name('country.print');
    Route::resource('country', CountryController::class);
    Route::get('country', [CountryController::class, 'index'])->name('country.index');
    Route::get('country/create', [CountryController::class, 'create'])->name('country.create');
    Route::get('country/{country}/edit', [CountryController::class, 'edit'])->name('country.edit');
    Route::get('country/{country}/show', [CountryController::class, 'show'])->name('country.show');
    Route::delete('country/{country}/destroy', [CountryController::class, 'destroy'])->name('country.destroy');
// STATE
    Route::get('state/restore', [StateController::class, 'restore'])->name('state.restore');
    Route::post('state_make_restore', [StateController::class, 'make_restore'])->name('state.make_restore');
    Route::get('state_export', [StateController::class, 'export'])->name('state.export');
    Route::get('state_import', [StateController::class, 'import'])->name('state.import');
    Route::post('state_make_import', [StateController::class, 'make_import'])->name('state.make_import');
    Route::get('state/generate', [StateController::class, 'generate'])->name('state.generate');
    Route::get('state/print', [StateController::class, 'print'])->name('state.print');
    Route::resource('state', StateController::class);
    Route::get('states/list', [StateController::class, 'getSates'])->name('states.list');
    Route::get('state', [StateController::class, 'index'])->name('state.index');
    Route::get('state/create', [StateController::class, 'create'])->name('state.create');
    Route::get('state/{state}/edit', [StateController::class, 'edit'])->name('state.edit');
    Route::get('state/{state}/show', [StateController::class, 'show'])->name('state.show');
    Route::delete('state/{state}/destroy', [StateController::class, 'destroy'])->name('state.destroy');
// CITY
    Route::get('city/restore', [CityController::class, 'restore'])->name('city.restore');
    Route::post('city_make_restore', [CityController::class, 'make_restore'])->name('city.make_restore');
    Route::get('city_export', [CityController::class, 'export'])->name('city.export');
    Route::get('city_import', [CityController::class, 'import'])->name('city.import');
    Route::post('city_make_import', [CityController::class, 'make_import'])->name('city.make_import');
    Route::get('city/generate', [CityController::class, 'generate'])->name('city.generate');
    Route::get('city/print', [CityController::class, 'print'])->name('city.print');
    Route::resource('city', CityController::class);
    Route::get('city', [CityController::class, 'index'])->name('city.index');
    Route::get('city/create', [CityController::class, 'create'])->name('city.create');
    Route::get('city/{city}/edit', [CityController::class, 'edit'])->name('city.edit');
    Route::get('city/{city}/show', [CityController::class, 'show'])->name('city.show');
    Route::delete('city/{city}/destroy', [CityController::class, 'destroy'])->name('city.destroy');
    Route::get('states/{country_id}', [CityController::class, 'states'])->name('city.states');
// INSPECTION
    Route::get('inspection/restore', [InspectionController::class, 'restore'])->name('inspection.restore');
    Route::post('inspection_make_restore', [InspectionController::class, 'make_restore'])->name('inspection.make_restore');
    Route::get('inspection_export', [InspectionController::class, 'export'])->name('inspection.export');
    Route::get('inspection_import', [InspectionController::class, 'import'])->name('inspection.import');
    Route::post('inspection_make_import', [InspectionController::class, 'make_import'])->name('inspection.make_import');
    Route::get('inspection/generate', [InspectionController::class, 'generate'])->name('inspection.generate');
    Route::get('inspection/print', [InspectionController::class, 'print'])->name('inspection.print');
    Route::resource('inspection', InspectionController::class);
    Route::get('inspection', [InspectionController::class, 'index'])->name('inspection.index');
    Route::get('inspection/create', [InspectionController::class, 'create'])->name('inspection.create');
    Route::get('inspection/{inspection}/edit', [InspectionController::class, 'edit'])->name('inspection.edit');
    Route::get('inspection/{inspection}/show', [InspectionController::class, 'show'])->name('inspection.show');
    Route::delete('inspection/{inspection}/destroy', [InspectionController::class, 'destroy'])->name('inspection.destroy');
    Route::get('states/{country_id}', [InspectionController::class, 'states'])->name('inspection.states');
    Route::get('cities/{state_id}', [InspectionController::class, 'cities'])->name('inspection.cities');
// NEIGHBORHOOD
    Route::get('neighborhood/restore', [NeighborhoodController::class, 'restore'])->name('neighborhood.restore');
    Route::post('neighborhood_make_restore', [NeighborhoodController::class, 'make_restore'])->name('neighborhood.make_restore');
    Route::get('neighborhood_export', [NeighborhoodController::class, 'export'])->name('neighborhood.export');
    Route::get('neighborhood_import', [NeighborhoodController::class, 'import'])->name('neighborhood.import');
    Route::post('neighborhood_make_import', [NeighborhoodController::class, 'make_import'])->name('neighborhood.make_import');
    Route::get('neighborhood/generate', [NeighborhoodController::class, 'generate'])->name('neighborhood.generate');
    Route::get('neighborhood/print', [NeighborhoodController::class, 'print'])->name('neighborhood.print');
    Route::resource('neighborhood', NeighborhoodController::class);
    Route::get('neighborhood', [NeighborhoodController::class, 'index'])->name('neighborhood.index');
    Route::get('neighborhood/create', [NeighborhoodController::class, 'create'])->name('neighborhood.create');
    Route::get('neighborhood/{neighborhood}/edit', [NeighborhoodController::class, 'edit'])->name('neighborhood.edit');
    Route::get('neighborhood/{neighborhood}/show', [NeighborhoodController::class, 'show'])->name('neighborhood.show');
    Route::delete('neighborhood/{neighborhood}/destroy', [NeighborhoodController::class, 'destroy'])->name('neighborhood.destroy');
    Route::get('states/{country_id}', [NeighborhoodController::class, 'states'])->name('inspection.states');
    Route::get('cities/{state_id}', [NeighborhoodController::class, 'cities'])->name('inspection.cities');
    Route::get('inspections/{city_id}', [NeighborhoodController::class, 'inspections'])->name('neighborhood.inspections');
// COMPLEX / COPROPIEDADES (PROPIEDAD HORIZONTAL LEY 675/2001)
    Route::get('copropiedades', [ComplexController::class, 'index'])->name('copropiedades.index');
    Route::get('copropiedades/crear', [ComplexController::class, 'create'])->name('copropiedades.create');
    Route::post('complex/sync-catalog', [ComplexController::class, 'syncCatalog'])->name('complex.sync_catalog');
    Route::get('complex/lookup', [ComplexController::class, 'lookup'])->name('complex.lookup');
    Route::post('complex/quick-store', [ComplexController::class, 'quickStore'])->name('complex.quick_store');
    Route::post('complex/{id}/restore-ajax', [ComplexController::class, 'restoreAjax'])->name('complex.restore_ajax');
    Route::get('complex/geo/states/{country_code}', [ComplexController::class, 'states'])->name('complex.geo.states');
    Route::get('complex/geo/cities/{state_code}', [ComplexController::class, 'cities'])->name('complex.geo.cities');
    Route::get('complex/geo/neighborhoods/{city_code}', [ComplexController::class, 'neighborhoods'])->name('complex.geo.neighborhoods');
    Route::get('complex/restore', [ComplexController::class, 'restore'])->name('complex.restore');
    Route::post('complex_make_restore', [ComplexController::class, 'make_restore'])->name('complex.make_restore');
    Route::get('complex_export', [ComplexController::class, 'export'])->name('complex.export');
    Route::get('complex_import', [ComplexController::class, 'import'])->name('complex.import');
    Route::post('complex_make_import', [ComplexController::class, 'make_import'])->name('complex.make_import');
    Route::get('complex/generate', [ComplexController::class, 'generate'])->name('complex.generate');
    Route::get('complex/print', [ComplexController::class, 'print'])->name('complex.print');
    Route::resource('complex', ComplexController::class);
    Route::get('complex', [ComplexController::class, 'index'])->name('complex.index');
    Route::get('complex/create', [ComplexController::class, 'create'])->name('complex.create');
    Route::get('complex/{complex}/edit', [ComplexController::class, 'edit'])->name('complex.edit');
    Route::get('complex/{complex}/show', [ComplexController::class, 'show'])->name('complex.show');
    Route::delete('complex/{complex}/destroy', [ComplexController::class, 'destroy'])->name('complex.destroy');
    Route::get('states/{country_id}', [ComplexController::class, 'states'])->name('inspection.states');
    Route::get('cities/{state_id}', [ComplexController::class, 'cities'])->name('inspection.cities');
    Route::get('inspections/{city_id}', [ComplexController::class, 'inspections'])->name('complex.inspections');
// ENTITY
    Route::post('entity/sync-catalog', [EntityController::class, 'syncCatalog'])->name('entity.sync_catalog');
    Route::post('entity/{entity}/toggle-frontend', [EntityController::class, 'toggleFrontend'])->name('entity.toggle_frontend');
    Route::get('entity/geo/states/{country_id}', [EntityController::class, 'states'])->name('entity.geo.states');
    Route::get('entity/geo/cities/{state_id}', [EntityController::class, 'cities'])->name('entity.geo.cities');
    Route::get('entity/geo/neighborhoods/{city_id}', [EntityController::class, 'neighborhoods'])->name('entity.geo.neighborhoods');
    Route::get('entity/restore', [EntityController::class, 'restore'])->name('entity.restore');
    Route::post('entity_make_restore', [EntityController::class, 'make_restore'])->name('entity.make_restore');
    Route::get('entity_export', [EntityController::class, 'export'])->name('entity.export');
    Route::get('entity_import', [EntityController::class, 'import'])->name('entity.import');
    Route::post('entity_make_import', [EntityController::class, 'make_import'])->name('entity.make_import');
    Route::get('entity/generate', [EntityController::class, 'generate'])->name('entity.generate');
    Route::get('entity/print', [EntityController::class, 'print'])->name('entity.print');
    Route::resource('entity', EntityController::class);
    Route::get('entity', [EntityController::class, 'index'])->name('entity.index');
    Route::get('entity/create', [EntityController::class, 'create'])->name('entity.create');
    Route::get('entity/{entity}/edit', [EntityController::class, 'edit'])->name('entity.edit');
    Route::get('entity/{entity}/show', [EntityController::class, 'show'])->name('entity.show');
    Route::delete('entity/{entity}/destroy', [EntityController::class, 'destroy'])->name('entity.destroy');
    Route::get('states/{country_id}', [EntityController::class, 'states'])->name('entity.states');
    Route::get('cities/{state_id}', [EntityController::class, 'cities'])->name('entity.cities');
    Route::get('neighborhoods/{city_id}', [EntityController::class, 'neighborhoods'])->name('entity.neighborhoods');
// BANK
    Route::post('bank/seed-colombia', [BankController::class, 'seedColombia'])->name('bank.seed_colombia');
    Route::post('bank/{id}/toggle-active', [BankController::class, 'toggleActive'])->name('bank.toggle_active');
    Route::post('bank/{id}/restore_ajax', [BankController::class, 'restoreAjax'])->name('bank.restore_ajax');
    Route::get('bank/restore', [BankController::class, 'restore'])->name('bank.restore');
    Route::post('bank_make_restore', [BankController::class, 'make_restore'])->name('bank.make_restore');
    Route::get('bank_export', [BankController::class, 'export'])->name('bank.export');
    Route::get('bank_import', [BankController::class, 'import'])->name('bank.import');
    Route::post('bank_make_import', [BankController::class, 'make_import'])->name('bank.make_import');
    Route::get('bank/generate', [BankController::class, 'generate'])->name('bank.generate');
    Route::get('bank/print', [BankController::class, 'print'])->name('bank.print');
    Route::resource('bank', BankController::class);
    Route::get('bank/{bank}/show', [BankController::class, 'show'])->name('bank.show.legacy');
    Route::delete('bank/{bank}/destroy', [BankController::class, 'destroy'])->name('bank.destroy.legacy');
// GENDER
    Route::get('gender/restore', [GenderController::class, 'restore'])->name('gender.restore');
    Route::post('gender_make_restore', [GenderController::class, 'make_restore'])->name('gender.make_restore');
    Route::get('gender_export', [GenderController::class, 'export'])->name('gender.export');
    Route::get('gender_import', [GenderController::class, 'import'])->name('gender.import');
    Route::post('gender_make_import', [GenderController::class, 'make_import'])->name('gender.make_import');
    Route::get('gender/generate', [GenderController::class, 'generate'])->name('gender.generate');
    Route::get('gender/print', [GenderController::class, 'print'])->name('gender.print');
    Route::resource('gender', GenderController::class);
    Route::get('gender', [GenderController::class, 'index'])->name('gender.index');
    Route::get('gender/create', [GenderController::class, 'create'])->name('gender.create');
    Route::get('gender/{gender}/edit', [GenderController::class, 'edit'])->name('gender.edit');
    Route::get('gender/{gender}/show', [GenderController::class, 'show'])->name('gender.show');
    Route::delete('gender/{gender}/destroy', [GenderController::class, 'destroy'])->name('gender.destroy');
// POST
    Route::get('post/restore', [PostController::class, 'restore'])->name('post.restore');
    Route::post('post_make_restore', [PostController::class, 'make_restore'])->name('post.make_restore');
    Route::get('post_export', [PostController::class, 'export'])->name('post.export');
    Route::get('post_import', [PostController::class, 'import'])->name('post.import');
    Route::post('post_make_import', [PostController::class, 'make_import'])->name('post.make_import');
    Route::get('post/generate', [PostController::class, 'generate'])->name('post.generate');
    Route::get('post/print', [PostController::class, 'print'])->name('post.print');
    Route::resource('post', PostController::class);
    Route::get('post', [PostController::class, 'index'])->name('post.index');
    Route::get('post/create', [PostController::class, 'create'])->name('post.create');
    Route::get('post/{post}/edit', [PostController::class, 'edit'])->name('post.edit');
    Route::get('post/{post}/show', [PostController::class, 'show'])->name('post.show');
    Route::delete('post/{post}/destroy', [PostController::class, 'destroy'])->name('post.destroy');
// CATEGORY
    Route::get('category/restore', [CategoryController::class, 'restore'])->name('category.restore');
    Route::post('category_make_restore', [CategoryController::class, 'make_restore'])->name('category.make_restore');
    Route::get('category_export', [CategoryController::class, 'export'])->name('category.export');
    Route::get('category_import', [CategoryController::class, 'import'])->name('category.import');
    Route::post('category_make_import', [CategoryController::class, 'make_import'])->name('category.make_import');
    Route::get('category/generate', [CategoryController::class, 'generate'])->name('category.generate');
    Route::get('category/print', [CategoryController::class, 'print'])->name('category.print');
    Route::resource('category', CategoryController::class);
    Route::get('category', [CategoryController::class, 'index'])->name('category.index');
    Route::get('category/create', [CategoryController::class, 'create'])->name('category.create');
    Route::get('category/{category}/edit', [CategoryController::class, 'edit'])->name('category.edit');
    Route::get('category/{category}/show', [CategoryController::class, 'show'])->name('category.show');
    Route::delete('category/{category}/destroy', [CategoryController::class, 'destroy'])->name('category.destroy');
// CATEGORY POST
    Route::get('categorypost/restore', [CategoryPostController::class, 'restore'])->name('categorypost.restore');
    Route::post('categorypost_make_restore', [CategoryPostController::class, 'make_restore'])->name('categorypost.make_restore');
    Route::get('categorypost_export', [CategoryPostController::class, 'export'])->name('categorypost.export');
    Route::get('categorypost_import', [CategoryPostController::class, 'import'])->name('categorypost.import');
    Route::post('categorypost_make_import', [CategoryPostController::class, 'make_import'])->name('categorypost.make_import');
    Route::get('categorypost/generate', [CategoryPostController::class, 'generate'])->name('categorypost.generate');
    Route::get('categorypost/print', [CategoryPostController::class, 'print'])->name('categorypost.print');
    Route::resource('categorypost', CategoryPostController::class);
    Route::get('categorypost', [CategoryPostController::class, 'index'])->name('categorypost.index');
    Route::get('categorypost/create', [CategoryPostController::class, 'create'])->name('categorypost.create');
    Route::get('categorypost/{categorypost}/edit', [CategoryPostController::class, 'edit'])->name('categorypost.edit');
    Route::get('categorypost/{categorypost}/show', [CategoryPostController::class, 'show'])->name('categorypost.show');
    Route::delete('categorypost/{categorypost}/destroy', [CategoryPostController::class, 'destroy'])->name('categorypost.destroy');
// COMMENT POST
    Route::get('commentpost/restore', [CommentPostController::class, 'restore'])->name('commentpost.restore');
    Route::match(['get', 'post'], 'commentpost_make_restore', [CommentPostController::class, 'make_restore'])->name('commentpost.make_restore');
    Route::get('commentpost_export', [CommentPostController::class, 'export'])->name('commentpost.export');
    Route::get('commentpost_import', [CommentPostController::class, 'import'])->name('commentpost.import');
    Route::get('commentpost_make_import', [CommentPostController::class, 'make_import'])->name('commentpost.make_import');
    Route::get('commentpost/generate', [CommentPostController::class, 'generate'])->name('commentpost.generate');
    Route::get('commentpost/print', [CommentPostController::class, 'print'])->name('commentpost.print');
    Route::resource('commentpost', CommentPostController::class);
    Route::get('commentpost', [CommentPostController::class, 'index'])->name('commentpost.index');
    Route::get('commentpost/create', [CommentPostController::class, 'create'])->name('commentpost.create');
    Route::get('commentpost/{commentpost}/edit', [CommentPostController::class, 'edit'])->name('commentpost.edit');
    Route::get('commentpost/{commentpost}/show', [CommentPostController::class, 'show'])->name('commentpost.show');
    Route::delete('commentpost/{commentpost}/destroy', [CommentPostController::class, 'destroy'])->name('commentpost.destroy');
// COMMENT
    Route::get('comment/restore', [CommentController::class, 'restore'])->name('comment.restore');
    Route::match(['get', 'post'], 'comment_make_restore', [CommentController::class, 'make_restore'])->name('comment.make_restore');
    Route::get('comment_export', [CommentController::class, 'export'])->name('comment.export');
    Route::get('comment_import', [CommentController::class, 'import'])->name('comment.import');
    Route::get('comment_make_import', [CommentController::class, 'make_import'])->name('comment.make_import');
    Route::get('comment/generate', [CommentController::class, 'generate'])->name('comment.generate');
    Route::get('comment/print', [CommentController::class, 'print'])->name('comment.print');
    Route::resource('comment', CommentController::class);
    Route::get('comment', [CommentController::class, 'index'])->name('comment.index');
    Route::get('comment/create', [CommentController::class, 'create'])->name('comment.create');
    Route::get('comment/{comment}/edit', [CommentController::class, 'edit'])->name('comment.edit');
    Route::get('comment/{comment}/show', [CommentController::class, 'show'])->name('comment.show');
    Route::delete('comment/{comment}/destroy', [CommentController::class, 'destroy'])->name('comment.destroy');
// STATUS
    Route::get('status/restore', [StatusController::class, 'restore'])->name('status.restore');
    Route::post('status_make_restore', [StatusController::class, 'make_restore'])->name('status.make_restore');
    Route::get('status_export', [StatusController::class, 'export'])->name('status.export');
    Route::get('status_import', [StatusController::class, 'import'])->name('status.import');
    Route::post('status_make_import', [StatusController::class, 'make_import'])->name('status.make_import');
    Route::get('status/generate', [StatusController::class, 'generate'])->name('status.generate');
    Route::get('status/print', [StatusController::class, 'print'])->name('status.print');
    Route::resource('status', StatusController::class);
    Route::get('status', [StatusController::class, 'index'])->name('status.index');
    Route::get('status/create', [StatusController::class, 'create'])->name('status.create');
    Route::get('status/{status}/edit', [StatusController::class, 'edit'])->name('status.edit');
    Route::get('status/{status}/show', [StatusController::class, 'show'])->name('status.show');
    Route::delete('status/{status}/destroy', [StatusController::class, 'destroy'])->name('status.destroy');
// INTERNAL ATTRIBUTE
    Route::get('internalattribute/restore', [InternalAttributeController::class, 'restore'])->name('internalattribute.restore');
    Route::post('internalattribute_make_restore', [InternalAttributeController::class, 'make_restore'])->name('internalattribute.make_restore');
    Route::get('internalattribute_export', [InternalAttributeController::class, 'export'])->name('internalattribute.export');
    Route::get('internalattribute_import', [InternalAttributeController::class, 'import'])->name('internalattribute.import');
    Route::post('internalattribute_make_import', [InternalAttributeController::class, 'make_import'])->name('internalattribute.make_import');
    Route::get('internalattribute/generate', [InternalAttributeController::class, 'generate'])->name('internalattribute.generate');
    Route::get('internalattribute/print', [InternalAttributeController::class, 'print'])->name('internalattribute.print');
    Route::resource('internalattribute', InternalAttributeController::class);
    Route::get('internalattribute', [InternalAttributeController::class, 'index'])->name('internalattribute.index');
    Route::get('internalattribute/create', [InternalAttributeController::class, 'create'])->name('internalattribute.create');
    Route::get('internalattribute/{internalattribute}/edit', [InternalAttributeController::class, 'edit'])->name('internalattribute.edit');
    Route::get('internalattribute/{internalattribute}/show', [InternalAttributeController::class, 'show'])->name('internalattribute.show');
    Route::delete('internalattribute/{internalattribute}/destroy', [InternalAttributeController::class, 'destroy'])->name('internalattribute.destroy');
// EXTERNAL ATTRIBUTE
    Route::get('externalattribute/restore', [ExternalAttributeController::class, 'restore'])->name('externalattribute.restore');
    Route::post('externalattribute_make_restore', [ExternalAttributeController::class, 'make_restore'])->name('externalattribute.make_restore');
    Route::get('externalattribute_export', [ExternalAttributeController::class, 'export'])->name('externalattribute.export');
    Route::get('externalattribute_import', [ExternalAttributeController::class, 'import'])->name('externalattribute.import');
    Route::post('externalattribute_make_import', [ExternalAttributeController::class, 'make_import'])->name('externalattribute.make_import');
    Route::get('externalattribute/generate', [ExternalAttributeController::class, 'generate'])->name('externalattribute.generate');
    Route::get('externalattribute/print', [ExternalAttributeController::class, 'print'])->name('externalattribute.print');
    Route::resource('externalattribute', ExternalAttributeController::class);
    Route::get('externalattribute', [ExternalAttributeController::class, 'index'])->name('externalattribute.index');
    Route::get('externalattribute/create', [ExternalAttributeController::class, 'create'])->name('externalattribute.create');
    Route::get('externalattribute/{externalattribute}/edit', [ExternalAttributeController::class, 'edit'])->name('externalattribute.edit');
    Route::get('externalattribute/{externalattribute}/show', [ExternalAttributeController::class, 'show'])->name('externalattribute.show');
    Route::delete('externalattribute/{externalattribute}/destroy', [ExternalAttributeController::class, 'destroy'])->name('externalattribute.destroy');
// INDUSTRY ATTRIBUTE
    Route::get('industryattribute/restore', [IndustryAttributeController::class, 'restore'])->name('industryattribute.restore');
    Route::post('industryattribute_make_restore', [IndustryAttributeController::class, 'make_restore'])->name('industryattribute.make_restore');
    Route::get('industryattribute_export', [IndustryAttributeController::class, 'export'])->name('industryattribute.export');
    Route::get('industryattribute_import', [IndustryAttributeController::class, 'import'])->name('industryattribute.import');
    Route::post('industryattribute_make_import', [IndustryAttributeController::class, 'make_import'])->name('industryattribute.make_import');
    Route::get('industryattribute/generate', [IndustryAttributeController::class, 'generate'])->name('industryattribute.generate');
    Route::get('industryattribute/print', [IndustryAttributeController::class, 'print'])->name('industryattribute.print');
    Route::resource('industryattribute', IndustryAttributeController::class);
    Route::get('industryattribute', [IndustryAttributeController::class, 'index'])->name('industryattribute.index');
    Route::get('industryattribute/create', [IndustryAttributeController::class, 'create'])->name('industryattribute.create');
    Route::get('industryattribute/{industryattribute}/edit', [IndustryAttributeController::class, 'edit'])->name('industryattribute.edit');
    Route::get('industryattribute/{industryattribute}/show', [IndustryAttributeController::class, 'show'])->name('industryattribute.show');
    Route::delete('industryattribute/{industryattribute}/destroy', [IndustryAttributeController::class, 'destroy'])->name('industryattribute.destroy');
// ATTRIBUTE POST
    Route::get('attributepost/restore', [AttributePostController::class, 'restore'])->name('attributepost.restore');
    Route::post('attributepost_make_restore', [AttributePostController::class, 'make_restore'])->name('attributepost.make_restore');
    Route::get('attributepost_export', [AttributePostController::class, 'export'])->name('attributepost.export');
    Route::get('attributepost_import', [AttributePostController::class, 'import'])->name('attributepost.import');
    Route::post('attributepost_make_import', [AttributePostController::class, 'make_import'])->name('attributepost.make_import');
    Route::get('attributepost/generate', [AttributePostController::class, 'generate'])->name('attributepost.generate');
    Route::get('attributepost/print', [AttributePostController::class, 'print'])->name('attributepost.print');
    Route::resource('attributepost', AttributePostController::class);
    Route::get('attributepost', [AttributePostController::class, 'index'])->name('attributepost.index');
    Route::get('attributepost/create', [AttributePostController::class, 'create'])->name('attributepost.create');
    Route::get('attributepost/{attributepost}/edit', [AttributePostController::class, 'edit'])->name('attributepost.edit');
    Route::get('attributepost/{attributepost}/show', [AttributePostController::class, 'show'])->name('attributepost.show');
    Route::delete('attributepost/{attributepost}/destroy', [AttributePostController::class, 'destroy'])->name('attributepost.destroy');
// TAG
    Route::get('tag/restore', [TagController::class, 'restore'])->name('tag.restore');
    Route::post('tag_make_restore', [TagController::class, 'make_restore'])->name('tag.make_restore');
    Route::get('tag_export', [TagController::class, 'export'])->name('tag.export');
    Route::get('tag_import', [TagController::class, 'import'])->name('tag.import');
    Route::post('tag_make_import', [TagController::class, 'make_import'])->name('tag.make_import');
    Route::get('tag/generate', [TagController::class, 'generate'])->name('tag.generate');
    Route::get('tag/print', [TagController::class, 'print'])->name('tag.print');
    Route::resource('tag', TagController::class);
    Route::get('tag', [TagController::class, 'index'])->name('tag.index');
    Route::get('tag/create', [TagController::class, 'create'])->name('tag.create');
    Route::get('tag/{tag}/edit', [TagController::class, 'edit'])->name('tag.edit');
    Route::get('tag/{tag}/show', [TagController::class, 'show'])->name('tag.show');
    Route::delete('tag/{tag}/destroy', [TagController::class, 'destroy'])->name('tag.destroy');
// TAG POST
    Route::get('tagpost/restore', [TagPostController::class, 'restore'])->name('tagpost.restore');
    Route::post('tagpost_make_restore', [TagPostController::class, 'make_restore'])->name('tagpost.make_restore');
    Route::get('tagpost_export', [TagPostController::class, 'export'])->name('tagpost.export');
    Route::get('tagpost_import', [TagPostController::class, 'import'])->name('tagpost.import');
    Route::post('tagpost_make_import', [TagPostController::class, 'make_import'])->name('tagpost.make_import');
    Route::get('tagpost/generate', [TagPostController::class, 'generate'])->name('tagpost.generate');
    Route::get('tagpost/print', [TagPostController::class, 'print'])->name('tagpost.print');
    Route::resource('tagpost', TagPostController::class);
    Route::get('tagpost', [TagPostController::class, 'index'])->name('tagpost.index');
    Route::get('tagpost/create', [TagPostController::class, 'create'])->name('tagpost.create');
    Route::get('tagpost/{tagpost}/edit', [TagPostController::class, 'edit'])->name('tagpost.edit');
    Route::get('tagpost/{tagpost}/show', [TagPostController::class, 'show'])->name('tagpost.show');
    Route::delete('tagpost/{tagpost}/destroy', [TagPostController::class, 'destroy'])->name('tagpost.destroy');
// ZONE
    Route::get('zone/restore', [ZoneController::class, 'restore'])->name('zone.restore');
    Route::post('zone_make_restore', [ZoneController::class, 'make_restore'])->name('zone.make_restore');
    Route::get('zone_export', [ZoneController::class, 'export'])->name('zone.export');
    Route::get('zone_import', [ZoneController::class, 'import'])->name('zone.import');
    Route::post('zone_make_import', [ZoneController::class, 'make_import'])->name('zone.make_import');
    Route::get('zone/generate', [ZoneController::class, 'generate'])->name('zone.generate');
    Route::get('zone/print', [ZoneController::class, 'print'])->name('zone.print');
    Route::resource('zone', ZoneController::class);
    Route::get('zone', [ZoneController::class, 'index'])->name('zone.index');
    Route::get('zone/create', [ZoneController::class, 'create'])->name('zone.create');
    Route::get('zone/{zone}/edit', [ZoneController::class, 'edit'])->name('zone.edit');
    Route::get('zone/{zone}/show', [ZoneController::class, 'show'])->name('zone.show');
    Route::delete('zone/{zone}/destroy', [ZoneController::class, 'destroy'])->name('zone.destroy');
// CURRENCY
    Route::get('currency/restore', [CurrencyController::class, 'restore'])->name('currency.restore');
    Route::post('currency_make_restore', [CurrencyController::class, 'make_restore'])->name('currency.make_restore');
    Route::get('currency_export', [CurrencyController::class, 'export'])->name('currency.export');
    Route::get('currency_import', [CurrencyController::class, 'import'])->name('currency.import');
    Route::post('currency_make_import', [CurrencyController::class, 'make_import'])->name('currency.make_import');
    Route::get('currency/generate', [CurrencyController::class, 'generate'])->name('currency.generate');
    Route::get('currency/print', [CurrencyController::class, 'print'])->name('currency.print');
    Route::resource('currency', CurrencyController::class);
    Route::get('currency', [CurrencyController::class, 'index'])->name('currency.index');
    Route::get('currency/create', [CurrencyController::class, 'create'])->name('currency.create');
    Route::get('currency/{currency}/edit', [CurrencyController::class, 'edit'])->name('currency.edit');
    Route::get('currency/{currency}/show', [CurrencyController::class, 'show'])->name('currency.show');
    Route::delete('currency/{currency}/destroy', [CurrencyController::class, 'destroy'])->name('currency.destroy');
// COMMISSION
    Route::get('commission/restore', [CommissionController::class, 'restore'])->name('commission.restore');
    Route::post('commission_make_restore', [CommissionController::class, 'make_restore'])->name('commission.make_restore');
    Route::get('commission_export', [CommissionController::class, 'export'])->name('commission.export');
    Route::get('commission_import', [CommissionController::class, 'import'])->name('commission.import');
    Route::post('commission_make_import', [CommissionController::class, 'make_import'])->name('commission.make_import');
    Route::get('commission/generate', [CommissionController::class, 'generate'])->name('commission.generate');
    Route::get('commission/print', [CommissionController::class, 'print'])->name('commission.print');
    Route::resource('commission', CommissionController::class);
    Route::get('commission', [CommissionController::class, 'index'])->name('commission.index');
    Route::get('commission/create', [CommissionController::class, 'create'])->name('commission.create');
    Route::get('commission/{commission}/edit', [CommissionController::class, 'edit'])->name('commission.edit');
    Route::get('commission/{commission}/show', [CommissionController::class, 'show'])->name('commission.show');
    Route::delete('commission/{commission}/destroy', [CommissionController::class, 'destroy'])->name('commission.destroy');
// TYPE DIRECTION
    Route::get('typedirection/restore', [TypeDirectionController::class, 'restore'])->name('typedirection.restore');
    Route::post('typedirection_make_restore', [TypeDirectionController::class, 'make_restore'])->name('typedirection.make_restore');
    Route::get('typedirection_export', [TypeDirectionController::class, 'export'])->name('typedirection.export');
    Route::get('typedirection_import', [TypeDirectionController::class, 'import'])->name('typedirection.import');
    Route::post('typedirection_make_import', [TypeDirectionController::class, 'make_import'])->name('typedirection.make_import');
    Route::get('typedirection/generate', [TypeDirectionController::class, 'generate'])->name('typedirection.generate');
    Route::get('typedirection/print', [TypeDirectionController::class, 'print'])->name('typedirection.print');
    Route::resource('typedirection', TypeDirectionController::class);
    Route::get('typedirection', [TypeDirectionController::class, 'index'])->name('typedirection.index');
    Route::get('typedirection/create', [TypeDirectionController::class, 'create'])->name('typedirection.create');
    Route::get('typedirection/{typedirection}/edit', [TypeDirectionController::class, 'edit'])->name('typedirection.edit');
    Route::get('typedirection/{typedirection}/show', [TypeDirectionController::class, 'show'])->name('typedirection.show');
    Route::delete('typedirection/{typedirection}/destroy', [TypeDirectionController::class, 'destroy'])->name('typedirection.destroy');
// TYPE FORM
    Route::get('typeform/restore', [TypeFormController::class, 'restore'])->name('typeform.restore');
    Route::post('typeform_make_restore', [TypeFormController::class, 'make_restore'])->name('typeform.make_restore');
    Route::get('typeform_export', [TypeFormController::class, 'export'])->name('typeform.export');
    Route::get('typeform_import', [TypeFormController::class, 'import'])->name('typeform.import');
    Route::post('typeform_make_import', [TypeFormController::class, 'make_import'])->name('typeform.make_import');
    Route::get('typeform/generate', [TypeFormController::class, 'generate'])->name('typeform.generate');
    Route::get('typeform/print', [TypeFormController::class, 'print'])->name('typeform.print');
    Route::resource('typeform', TypeFormController::class);
    Route::get('typeform', [TypeFormController::class, 'index'])->name('typeform.index');
    Route::get('typeform/create', [TypeFormController::class, 'create'])->name('typeform.create');
    Route::get('typeform/{typeform}/edit', [TypeFormController::class, 'edit'])->name('typeform.edit');
    Route::get('typeform/{typeform}/show', [TypeFormController::class, 'show'])->name('typeform.show');
    Route::delete('typeform/{typeform}/destroy', [TypeFormController::class, 'destroy'])->name('typeform.destroy');
// TYPE ENTITY
    Route::post('typeentity/{typeentity}/toggle-frontend', [TypeEntityController::class, 'toggleFrontend'])->name('typeentity.toggle_frontend');
    Route::get('typeentity/restore', [TypeEntityController::class, 'restore'])->name('typeentity.restore');
    Route::post('typeentity_make_restore', [TypeEntityController::class, 'make_restore'])->name('typeentity.make_restore');
    Route::get('typeentity_export', [TypeEntityController::class, 'export'])->name('typeentity.export');
    Route::get('typeentity_import', [TypeEntityController::class, 'import'])->name('typeentity.import');
    Route::post('typeentity_make_import', [TypeEntityController::class, 'make_import'])->name('typeentity.make_import');
    Route::get('typeentity/generate', [TypeEntityController::class, 'generate'])->name('typeentity.generate');
    Route::get('typeentity/print', [TypeEntityController::class, 'print'])->name('typeentity.print');
    Route::resource('typeentity', TypeEntityController::class);
    Route::get('typeentity', [TypeEntityController::class, 'index'])->name('typeentity.index');
    Route::get('typeentity/create', [TypeEntityController::class, 'create'])->name('typeentity.create');
    Route::get('typeentity/{typeentity}/edit', [TypeEntityController::class, 'edit'])->name('typeentity.edit');
    Route::get('typeentity/{typeentity}/show', [TypeEntityController::class, 'show'])->name('typeentity.show');
    Route::delete('typeentity/{typeentity}/destroy', [TypeEntityController::class, 'destroy'])->name('typeentity.destroy');
// TYPE ATTRIBUTE
    Route::get('typeattribute/restore', [TypeAttributeController::class, 'restore'])->name('typeattribute.restore');
    Route::post('typeattribute_make_restore', [TypeAttributeController::class, 'make_restore'])->name('typeattribute.make_restore');
    Route::get('typeattribute_export', [TypeAttributeController::class, 'export'])->name('typeattribute.export');
    Route::get('typeattribute_import', [TypeAttributeController::class, 'import'])->name('typeattribute.import');
    Route::post('typeattribute_make_import', [TypeAttributeController::class, 'make_import'])->name('typeattribute.make_import');
    Route::get('typeattribute/generate', [TypeAttributeController::class, 'generate'])->name('typeattribute.generate');
    Route::get('typeattribute/print', [TypeAttributeController::class, 'print'])->name('typeattribute.print');
    Route::resource('typeattribute', TypeAttributeController::class);
    Route::get('typeattribute', [TypeAttributeController::class, 'index'])->name('typeattribute.index');
    Route::get('typeattribute/create', [TypeAttributeController::class, 'create'])->name('typeattribute.create');
    Route::get('typeattribute/{typeattribute}/edit', [TypeAttributeController::class, 'edit'])->name('typeattribute.edit');
    Route::get('typeattribute/{typeattribute}/show', [TypeAttributeController::class, 'show'])->name('typeattribute.show');
    Route::delete('typeattribute/{typeattribute}/destroy', [TypeAttributeController::class, 'destroy'])->name('typeattribute.destroy');
// TYPE COMPANY
    Route::get('typeagency/restore', [TypeAgencyController::class, 'restore'])->name('typeagency.restore');
    Route::post('typeagency_make_restore', [TypeAgencyController::class, 'make_restore'])->name('typeagency.make_restore');
    Route::get('typeagency_export', [TypeAgencyController::class, 'export'])->name('typeagency.export');
    Route::get('typeagency_import', [TypeAgencyController::class, 'import'])->name('typeagency.import');
    Route::post('typeagency_make_import', [TypeAgencyController::class, 'make_import'])->name('typeagency.make_import');
    Route::get('typeagency/generate', [TypeAgencyController::class, 'generate'])->name('typeagency.generate');
    Route::get('typeagency/print', [TypeAgencyController::class, 'print'])->name('typeagency.print');
    Route::resource('typeagency', TypeAgencyController::class);
    Route::get('typeagency', [TypeAgencyController::class, 'index'])->name('typeagency.index');
    Route::get('typeagency/create', [TypeAgencyController::class, 'create'])->name('typeagency.create');
    Route::get('typeagency/{typeagency}/edit', [TypeAgencyController::class, 'edit'])->name('typeagency.edit');
    Route::get('typeagency/{typeagency}/show', [TypeAgencyController::class, 'show'])->name('typeagency.show');
    Route::delete('typeagency/{typeagency}/destroy', [TypeAgencyController::class, 'destroy'])->name('typeagency.destroy');
// TYPE BANNER
    Route::get('typebanner/restore', [TypeBannerController::class, 'restore'])->name('typebanner.restore');
    Route::post('typebanner_make_restore', [TypeBannerController::class, 'make_restore'])->name('typebanner.make_restore');
    Route::get('typebanner_export', [TypeBannerController::class, 'export'])->name('typebanner.export');
    Route::get('typebanner_import', [TypeBannerController::class, 'import'])->name('typebanner.import');
    Route::post('typebanner_make_import', [TypeBannerController::class, 'make_import'])->name('typebanner.make_import');
    Route::get('typebanner/generate', [TypeBannerController::class, 'generate'])->name('typebanner.generate');
    Route::get('typebanner/print', [TypeBannerController::class, 'print'])->name('typebanner.print');
    Route::resource('typebanner', TypeBannerController::class);
    Route::get('typebanner', [TypeBannerController::class, 'index'])->name('typebanner.index');
    Route::get('typebanner/create', [TypeBannerController::class, 'create'])->name('typebanner.create');
    Route::get('typebanner/{typebanner}/edit', [TypeBannerController::class, 'edit'])->name('typebanner.edit');
    Route::get('typebanner/{typebanner}/show', [TypeBannerController::class, 'show'])->name('typebanner.show');
    Route::delete('typebanner/{typebanner}/destroy', [TypeBannerController::class, 'destroy'])->name('typebanner.destroy');
// TYPE PERIOD
    Route::get('typeperiod/restore', [TypePeriodController::class, 'restore'])->name('typeperiod.restore');
    Route::post('typeperiod_make_restore', [TypePeriodController::class, 'make_restore'])->name('typeperiod.make_restore');
    Route::get('typeperiod_export', [TypePeriodController::class, 'export'])->name('typeperiod.export');
    Route::get('typeperiod_import', [TypePeriodController::class, 'import'])->name('typeperiod.import');
    Route::post('typeperiod_make_import', [TypePeriodController::class, 'make_import'])->name('typeperiod.make_import');
    Route::get('typeperiod/generate', [TypePeriodController::class, 'generate'])->name('typeperiod.generate');
    Route::get('typeperiod/print', [TypePeriodController::class, 'print'])->name('typeperiod.print');
    Route::resource('typeperiod', TypePeriodController::class);
    Route::get('typeperiod', [TypePeriodController::class, 'index'])->name('typeperiod.index');
    Route::get('typeperiod/create', [TypePeriodController::class, 'create'])->name('typeperiod.create');
    Route::get('typeperiod/{typeperiod}/edit', [TypePeriodController::class, 'edit'])->name('typeperiod.edit');
    Route::get('typeperiod/{typeperiod}/show', [TypePeriodController::class, 'show'])->name('typeperiod.show');
    Route::delete('typeperiod/{typeperiod}/destroy', [TypePeriodController::class, 'destroy'])->name('typeperiod.destroy');
// TYPE GLOSSARY
    Route::get('typeglossary/restore', [TypeGlossaryController::class, 'restore'])->name('typeglossary.restore');
    Route::post('typeglossary_make_restore', [TypeGlossaryController::class, 'make_restore'])->name('typeglossary.make_restore');
    Route::get('typeglossary_export', [TypeGlossaryController::class, 'export'])->name('typeglossary.export');
    Route::get('typeglossary_import', [TypeGlossaryController::class, 'import'])->name('typeglossary.import');
    Route::post('typeglossary_make_import', [TypeGlossaryController::class, 'make_import'])->name('typeglossary.make_import');
    Route::get('typeglossary/generate', [TypeGlossaryController::class, 'generate'])->name('typeglossary.generate');
    Route::get('typeglossary/print', [TypeGlossaryController::class, 'print'])->name('typeglossary.print');
    Route::resource('typeglossary', TypeGlossaryController::class);
    Route::get('typeglossary', [TypeGlossaryController::class, 'index'])->name('typeglossary.index');
    Route::get('typeglossary/create', [TypeGlossaryController::class, 'create'])->name('typeglossary.create');
    Route::get('typeglossary/{typeglossary}/edit', [TypeGlossaryController::class, 'edit'])->name('typeglossary.edit');
    Route::get('typeglossary/{typeglossary}/show', [TypeGlossaryController::class, 'show'])->name('typeglossary.show');
    Route::delete('typeglossary/{typeglossary}/destroy', [TypeGlossaryController::class, 'destroy'])->name('typeglossary.destroy');
// TYPE SERVICE
    Route::get('typeservice/restore', [TypeServiceController::class, 'restore'])->name('typeservice.restore');
    Route::post('typeservice_make_restore', [TypeServiceController::class, 'make_restore'])->name('typeservice.make_restore');
    Route::get('typeservice_export', [TypeServiceController::class, 'export'])->name('typeservice.export');
    Route::get('typeservice_import', [TypeServiceController::class, 'import'])->name('typeservice.import');
    Route::post('typeservice_make_import', [TypeServiceController::class, 'make_import'])->name('typeservice.make_import');
    Route::get('typeservice/generate', [TypeServiceController::class, 'generate'])->name('typeservice.generate');
    Route::get('typeservice/print', [TypeServiceController::class, 'print'])->name('typeservice.print');
    Route::resource('typeservice', TypeServiceController::class);
    Route::get('typeservice', [TypeServiceController::class, 'index'])->name('typeservice.index');
    Route::get('typeservice/create', [TypeServiceController::class, 'create'])->name('typeservice.create');
    Route::get('typeservice/{typeservice}/edit', [TypeServiceController::class, 'edit'])->name('typeservice.edit');
    Route::get('typeservice/{typeservice}/show', [TypeServiceController::class, 'show'])->name('typeservice.show');
    Route::delete('typeservice/{typeservice}/destroy', [TypeServiceController::class, 'destroy'])->name('typeservice.destroy');
// TYPE PRODUCT
    Route::get('typeproduct/restore', [TypeProductController::class, 'restore'])->name('typeproduct.restore');
    Route::post('typeproduct_make_restore', [TypeProductController::class, 'make_restore'])->name('typeproduct.make_restore');
    Route::get('typeproduct_export', [TypeProductController::class, 'export'])->name('typeproduct.export');
    Route::get('typeproduct_import', [TypeProductController::class, 'import'])->name('typeproduct.import');
    Route::post('typeproduct_make_import', [TypeProductController::class, 'make_import'])->name('typeproduct.make_import');
    Route::get('typeproduct/generate', [TypeProductController::class, 'generate'])->name('typeproduct.generate');
    Route::get('typeproduct/print', [TypeProductController::class, 'print'])->name('typeproduct.print');
    Route::resource('typeproduct', TypeProductController::class);
    Route::get('typeproduct', [TypeProductController::class, 'index'])->name('typeproduct.index');
    Route::get('typeproduct/create', [TypeProductController::class, 'create'])->name('typeproduct.create');
    Route::get('typeproduct/{typeproduct}/edit', [TypeProductController::class, 'edit'])->name('typeproduct.edit');
    Route::get('typeproduct/{typeproduct}/show', [TypeProductController::class, 'show'])->name('typeproduct.show');
    Route::delete('typeproduct/{typeproduct}/destroy', [TypeProductController::class, 'destroy'])->name('typeproduct.destroy');

// TYPE INVENTORY
    Route::get('typeinventory/restore', [TypeInventoryController::class, 'restore'])->name('typeinventory.restore');
    Route::post('typeinventory_make_restore', [TypeInventoryController::class, 'make_restore'])->name('typeinventory.make_restore');
    Route::get('typeinventory_export', [TypeInventoryController::class, 'export'])->name('typeinventory.export');
    Route::get('typeinventory_import', [TypeInventoryController::class, 'import'])->name('typeinventory.import');
    Route::post('typeinventory_make_import', [TypeInventoryController::class, 'make_import'])->name('typeinventory.make_import');
    Route::get('typeinventory/generate', [TypeInventoryController::class, 'generate'])->name('typeinventory.generate');
    Route::get('typeinventory/print', [TypeInventoryController::class, 'print'])->name('typeinventory.print');
    Route::resource('typeinventory', TypeInventoryController::class);
    Route::get('typeinventory', [TypeInventoryController::class, 'index'])->name('typeinventory.index');
    Route::get('typeinventory/create', [TypeInventoryController::class, 'create'])->name('typeinventory.create');
    Route::get('typeinventory/{typeinventory}/edit', [TypeInventoryController::class, 'edit'])->name('typeinventory.edit');
    Route::get('typeinventory/{typeinventory}/show', [TypeInventoryController::class, 'show'])->name('typeinventory.show');
    Route::delete('typeinventory/{typeinventory}/destroy', [TypeInventoryController::class, 'destroy'])->name('typeinventory.destroy');

// TYPE COMMISSION
    Route::get('typecommission/restore', [TypeCommissionController::class, 'restore'])->name('typecommission.restore');
    Route::post('typecommission_make_restore', [TypeCommissionController::class, 'make_restore'])->name('typecommission.make_restore');
    Route::get('typecommission_export', [TypeCommissionController::class, 'export'])->name('typecommission.export');
    Route::get('typecommission_import', [TypeCommissionController::class, 'import'])->name('typecommission.import');
    Route::post('typecommission_make_import', [TypeCommissionController::class, 'make_import'])->name('typecommission.make_import');
    Route::get('typecommission/generate', [TypeCommissionController::class, 'generate'])->name('typecommission.generate');
    Route::get('typecommission/print', [TypeCommissionController::class, 'print'])->name('typecommission.print');
    Route::resource('typecommission', TypeCommissionController::class);
    Route::get('typecommission', [TypeCommissionController::class, 'index'])->name('typecommission.index');
    Route::get('typecommission/create', [TypeCommissionController::class, 'create'])->name('typecommission.create');
    Route::get('typecommission/{typecommission}/edit', [TypeCommissionController::class, 'edit'])->name('typecommission.edit');
    Route::get('typecommission/{typecommission}/show', [TypeCommissionController::class, 'show'])->name('typecommission.show');
    Route::delete('typecommission/{typecommission}/destroy', [TypeCommissionController::class, 'destroy'])->name('typecommission.destroy');
    // STRATUM
    Route::get('stratum/restore', [StratumController::class, 'restore'])->name('stratum.restore');
    Route::post('stratum_make_restore', [StratumController::class, 'make_restore'])->name('stratum.make_restore');
    Route::get('stratum_export', [StratumController::class, 'export'])->name('stratum.export');
    Route::get('stratum_import', [StratumController::class, 'import'])->name('stratum.import');
    Route::post('stratum_make_import', [StratumController::class, 'make_import'])->name('stratum.make_import');
    Route::get('stratum/generate', [StratumController::class, 'generate'])->name('stratum.generate');
    Route::get('stratum/print', [StratumController::class, 'print'])->name('stratum.print');
    Route::resource('stratum', StratumController::class);
    Route::get('stratum', [StratumController::class, 'index'])->name('stratum.index');
    Route::get('stratum/create', [StratumController::class, 'create'])->name('stratum.create');
    Route::get('stratum/{stratum}/edit', [StratumController::class, 'edit'])->name('stratum.edit');
    Route::get('stratum/{stratum}/show', [StratumController::class, 'show'])->name('stratum.show');
    Route::delete('stratum/{stratum}/destroy', [StratumController::class, 'destroy'])->name('stratum.destroy');
// INVENTORY (ACTAS DINÁMICAS DE INVENTARIO DE INMUEBLES)
    Route::get('inventory/restore', [InventoryController::class, 'restore'])->name('inventory.restore');
    Route::post('inventory_make_restore', [InventoryController::class, 'make_restore'])->name('inventory.make_restore');
    Route::get('inventory_export', [InventoryController::class, 'export'])->name('inventory.export');
    Route::get('inventory_import', [InventoryController::class, 'import'])->name('inventory.import');
    Route::post('inventory_make_import', [InventoryController::class, 'make_import'])->name('inventory.make_import');
    Route::get('inventory/generate', [InventoryController::class, 'generate'])->name('inventory.generate');
    Route::get('inventory/print', [InventoryController::class, 'print'])->name('inventory.print');
    Route::get('inventory/{id}/imprimir', [InventoryController::class, 'printItem'])->name('inventory.print_item');
    Route::post('inventory/{id}/status', [InventoryController::class, 'updateStatus'])->name('inventory.update_status');
    Route::post('inventory/{id}/duplicate', [InventoryController::class, 'duplicate'])->name('inventory.duplicate');
    Route::post('inventory/{id}/restore_ajax', [InventoryController::class, 'restoreAjax'])->name('inventory.restore_ajax');
    Route::resource('inventory', InventoryController::class);
    Route::get('inventory/{inventory}/show', [InventoryController::class, 'show'])->name('inventory.show.legacy');
    Route::delete('inventory/{inventory}/destroy', [InventoryController::class, 'destroy'])->name('inventory.destroy.legacy');
// CONDITION
    Route::get('condition/restore', [ConditionController::class, 'restore'])->name('condition.restore');
    Route::post('condition_make_restore', [ConditionController::class, 'make_restore'])->name('condition.make_restore');
    Route::get('condition_export', [ConditionController::class, 'export'])->name('condition.export');
    Route::get('condition_import', [ConditionController::class, 'import'])->name('condition.import');
    Route::post('condition_make_import', [ConditionController::class, 'make_import'])->name('condition.make_import');
    Route::get('condition/generate', [ConditionController::class, 'generate'])->name('condition.generate');
    Route::get('condition/print', [ConditionController::class, 'print'])->name('condition.print');
    Route::resource('condition', ConditionController::class);
    Route::get('condition', [ConditionController::class, 'index'])->name('condition.index');
    Route::get('condition/create', [ConditionController::class, 'create'])->name('condition.create');
    Route::get('condition/{condition}/edit', [ConditionController::class, 'edit'])->name('condition.edit');
    Route::get('condition/{condition}/show', [ConditionController::class, 'show'])->name('condition.show');
    Route::delete('condition/{condition}/destroy', [ConditionController::class, 'destroy'])->name('condition.destroy');
// PUBLICATION
    Route::get('publication/restore', [PublicationController::class, 'restore'])->name('publication.restore');
    Route::post('publication_make_restore', [PublicationController::class, 'make_restore'])->name('publication.make_restore');
    Route::get('publication_export', [PublicationController::class, 'export'])->name('publication.export');
    Route::get('publication_import', [PublicationController::class, 'import'])->name('publication.import');
    Route::post('publication_make_import', [PublicationController::class, 'make_import'])->name('publication.make_import');
    Route::get('publication/generate', [PublicationController::class, 'generate'])->name('publication.generate');
    Route::get('publication/print', [PublicationController::class, 'print'])->name('publication.print');
    Route::resource('publication', PublicationController::class);
    Route::get('publication', [PublicationController::class, 'index'])->name('publication.index');
    Route::get('publication/create', [PublicationController::class, 'create'])->name('publication.create');
    Route::get('publication/{publication}/edit', [PublicationController::class, 'edit'])->name('publication.edit');
    Route::get('publication/{publication}/show', [PublicationController::class, 'show'])->name('publication.show');
    Route::delete('publication/{publication}/destroy', [PublicationController::class, 'destroy'])->name('publication.destroy');
// TYPE PEOPLE
    Route::get('typepeople/restore', [TypePeopleController::class, 'restore'])->name('typepeople.restore');
    Route::post('typepeople_make_restore', [TypePeopleController::class, 'make_restore'])->name('typepeople.make_restore');
    Route::get('typepeople_export', [TypePeopleController::class, 'export'])->name('typepeople.export');
    Route::get('typepeople_import', [TypePeopleController::class, 'import'])->name('typepeople.import');
    Route::post('typepeople_make_import', [TypePeopleController::class, 'make_import'])->name('typepeople.make_import');
    Route::get('typepeople/generate', [TypePeopleController::class, 'generate'])->name('typepeople.generate');
    Route::get('typepeople/print', [TypePeopleController::class, 'print'])->name('typepeople.print');
    Route::resource('typepeople', TypePeopleController::class);
    Route::get('typepeople', [TypePeopleController::class, 'index'])->name('typepeople.index');
    Route::get('typepeople/create', [TypePeopleController::class, 'create'])->name('typepeople.create');
    Route::get('typepeople/{typepeople}/edit', [TypePeopleController::class, 'edit'])->name('typepeople.edit');
    Route::get('typepeople/{typepeople}/show', [TypePeopleController::class, 'show'])->name('typepeople.show');
    Route::delete('typepeople/{typepeople}/destroy', [TypePeopleController::class, 'destroy'])->name('typepeople.destroy');
// TYPE AREA
    Route::get('typearea/restore', [TypeAreaController::class, 'restore'])->name('typearea.restore');
    Route::post('typearea_make_restore', [TypeAreaController::class, 'make_restore'])->name('typearea.make_restore');
    Route::get('typearea_export', [TypeAreaController::class, 'export'])->name('typearea.export');
    Route::get('typearea_import', [TypeAreaController::class, 'import'])->name('typearea.import');
    Route::post('typearea_make_import', [TypeAreaController::class, 'make_import'])->name('typearea.make_import');
    Route::get('typearea/generate', [TypeAreaController::class, 'generate'])->name('typearea.generate');
    Route::get('typearea/print', [TypeAreaController::class, 'print'])->name('typearea.print');
    Route::resource('typearea', TypeAreaController::class);
    Route::get('typearea', [TypeAreaController::class, 'index'])->name('typearea.index');
    Route::get('typearea/create', [TypeAreaController::class, 'create'])->name('typearea.create');
    Route::get('typearea/{typearea}/edit', [TypeAreaController::class, 'edit'])->name('typearea.edit');
    Route::get('typearea/{typearea}/show', [TypeAreaController::class, 'show'])->name('typearea.show');
    Route::delete('typearea/{typearea}/destroy', [TypeAreaController::class, 'destroy'])->name('typearea.destroy');
// TYPE COMPLEX
    Route::get('typecomplex/restore', [TypeComplexController::class, 'restore'])->name('typecomplex.restore');
    Route::post('typecomplex_make_restore', [TypeComplexController::class, 'make_restore'])->name('typecomplex.make_restore');
    Route::get('typecomplex_export', [TypeComplexController::class, 'export'])->name('typecomplex.export');
    Route::get('typecomplex_import', [TypeComplexController::class, 'import'])->name('typecomplex.import');
    Route::post('typecomplex_make_import', [TypeComplexController::class, 'make_import'])->name('typecomplex.make_import');
    Route::get('typecomplex/generate', [TypeComplexController::class, 'generate'])->name('typecomplex.generate');
    Route::get('typecomplex/print', [TypeComplexController::class, 'print'])->name('typecomplex.print');
    Route::resource('typecomplex', TypeComplexController::class);
    Route::get('typecomplex', [TypeComplexController::class, 'index'])->name('typecomplex.index');
    Route::get('typecomplex/create', [TypeComplexController::class, 'create'])->name('typecomplex.create');
    Route::get('typecomplex/{typecomplex}/edit', [TypeComplexController::class, 'edit'])->name('typecomplex.edit');
    Route::get('typecomplex/{typecomplex}/show', [TypeComplexController::class, 'show'])->name('typecomplex.show');
    Route::delete('typecomplex/{typecomplex}/destroy', [TypeComplexController::class, 'destroy'])->name('typecomplex.destroy');
// TYPE PUBLICATION
    Route::get('typepublication/restore', [TypePublicationController::class, 'restore'])->name('typepublication.restore');
    Route::post('typepublication_make_restore', [TypePublicationController::class, 'make_restore'])->name('typepublication.make_restore');
    Route::get('typepublication_export', [TypePublicationController::class, 'export'])->name('typepublication.export');
    Route::get('typepublication_import', [TypePublicationController::class, 'import'])->name('typepublication.import');
    Route::post('typepublication_make_import', [TypePublicationController::class, 'make_import'])->name('typepublication.make_import');
    Route::get('typepublication/generate', [TypePublicationController::class, 'generate'])->name('typepublication.generate');
    Route::get('typepublication/print', [TypePublicationController::class, 'print'])->name('typepublication.print');
    Route::resource('typepublication', TypePublicationController::class);
    Route::get('typepublication', [TypePublicationController::class, 'index'])->name('typepublication.index');
    Route::get('typepublication/create', [TypePublicationController::class, 'create'])->name('typepublication.create');
    Route::get('typepublication/{typepublication}/edit', [TypePublicationController::class, 'edit'])->name('typepublication.edit');
    Route::get('typepublication/{typepublication}/show', [TypePublicationController::class, 'show'])->name('typepublication.show');
    Route::delete('typepublication/{typepublication}/destroy', [TypePublicationController::class, 'destroy'])->name('typepublication.destroy');
// BUSINESS
    Route::get('business/restore', [BusinessController::class, 'restore'])->name('business.restore');
    Route::post('business_make_restore', [BusinessController::class, 'make_restore'])->name('business.make_restore');
    Route::get('business_export', [BusinessController::class, 'export'])->name('business.export');
    Route::get('business_import', [BusinessController::class, 'import'])->name('business.import');
    Route::post('business_make_import', [BusinessController::class, 'make_import'])->name('business.make_import');
    Route::get('business/generate', [BusinessController::class, 'generate'])->name('business.generate');
    Route::get('business/print', [BusinessController::class, 'print'])->name('business.print');
    Route::resource('business', BusinessController::class);
    Route::get('business', [BusinessController::class, 'index'])->name('business.index');
    Route::get('business/create', [BusinessController::class, 'create'])->name('business.create');
    Route::get('business/{business}/edit', [BusinessController::class, 'edit'])->name('business.edit');
    Route::get('business/{business}/show', [BusinessController::class, 'show'])->name('business.show');
    Route::delete('business/{business}/destroy', [BusinessController::class, 'destroy'])->name('business.destroy');
// CONTRACT
    Route::get('contract/restore', [ContractController::class, 'restore'])->name('contract.restore');
    Route::post('contract_make_restore', [ContractController::class, 'make_restore'])->name('contract.make_restore');
    Route::get('contract_export', [ContractController::class, 'export'])->name('contract.export');
    Route::get('contract_import', [ContractController::class, 'import'])->name('contract.import');
    Route::post('contract_make_import', [ContractController::class, 'make_import'])->name('contract.make_import');
    Route::get('contract/generate', [ContractController::class, 'generate'])->name('contract.generate');
    Route::get('contract/print', [ContractController::class, 'print'])->name('contract.print');
    Route::resource('contract', ContractController::class);
    Route::get('contract', [ContractController::class, 'index'])->name('contract.index');
    Route::get('contract/create', [ContractController::class, 'create'])->name('contract.create');
    Route::get('contract/{contract}/edit', [ContractController::class, 'edit'])->name('contract.edit');
    Route::get('contract/{contract}/show', [ContractController::class, 'show'])->name('contract.show');
    Route::delete('contract/{contract}/destroy', [ContractController::class, 'destroy'])->name('contract.destroy');
// FORMAT
    Route::get('format/restore', [FormatController::class, 'restore'])->name('format.restore');
    Route::post('format_make_restore', [FormatController::class, 'make_restore'])->name('format.make_restore');
    Route::get('format_export', [FormatController::class, 'export'])->name('format.export');
    Route::get('format_import', [FormatController::class, 'import'])->name('format.import');
    Route::post('format_make_import', [FormatController::class, 'make_import'])->name('format.make_import');
    Route::get('format/generate', [FormatController::class, 'generate'])->name('format.generate');
    Route::get('format/print', [FormatController::class, 'print'])->name('format.print');
    Route::resource('format', FormatController::class);
    Route::get('format', [FormatController::class, 'index'])->name('format.index');
    Route::get('format/create', [FormatController::class, 'create'])->name('format.create');
    Route::get('format/{format}/edit', [FormatController::class, 'edit'])->name('format.edit');
    Route::get('format/{format}/show', [FormatController::class, 'show'])->name('format.show');
    Route::delete('format/{format}/destroy', [FormatController::class, 'destroy'])->name('format.destroy');
// SUGGESTION
    Route::get('suggestion/restore', [SuggestionController::class, 'restore'])->name('suggestion.restore');
    Route::post('suggestion_make_restore', [SuggestionController::class, 'make_restore'])->name('suggestion.make_restore');
    Route::get('suggestion_export', [SuggestionController::class, 'export'])->name('suggestion.export');
    Route::get('suggestion_import', [SuggestionController::class, 'import'])->name('suggestion.import');
    Route::post('suggestion_make_import', [SuggestionController::class, 'make_import'])->name('suggestion.make_import');
    Route::get('suggestion/generate', [SuggestionController::class, 'generate'])->name('suggestion.generate');
    Route::get('suggestion/print', [SuggestionController::class, 'print'])->name('suggestion.print');
    Route::resource('suggestion', SuggestionController::class);
    Route::get('suggestion', [SuggestionController::class, 'index'])->name('suggestion.index');
    Route::get('suggestion/create', [SuggestionController::class, 'create'])->name('suggestion.create');
    Route::get('suggestion/{suggestion}/edit', [SuggestionController::class, 'edit'])->name('suggestion.edit');
    Route::get('suggestion/{suggestion}/show', [SuggestionController::class, 'show'])->name('suggestion.show');
    Route::delete('suggestion/{suggestion}/destroy', [SuggestionController::class, 'destroy'])->name('suggestion.destroy');
// MESSAGE
    Route::get('message/restore', [MessageController::class, 'restore'])->name('message.restore');
    Route::post('message_make_restore', [MessageController::class, 'make_restore'])->name('message.make_restore');
    Route::get('message_export', [MessageController::class, 'export'])->name('message.export');
    Route::get('message_import', [MessageController::class, 'import'])->name('message.import');
    Route::post('message_make_import', [MessageController::class, 'make_import'])->name('message.make_import');
    Route::get('message/generate', [MessageController::class, 'generate'])->name('message.generate');
    Route::get('message/print', [MessageController::class, 'print'])->name('message.print');
    Route::resource('message', MessageController::class);
    Route::get('message', [MessageController::class, 'index'])->name('message.index');
    Route::get('message/create', [MessageController::class, 'create'])->name('message.create');
    Route::get('message/{message}/edit', [MessageController::class, 'edit'])->name('message.edit');
    Route::get('message/{message}/show', [MessageController::class, 'show'])->name('message.show');
    Route::delete('message/{message}/destroy', [MessageController::class, 'destroy'])->name('message.destroy');
// NOTIFICATION
    // AGENDA / CALENDARIO DE VISITAS Y CITAS (OFICINA, INMUEBLES, AVALÚOS, OTRO LUGAR)
    Route::get('agenda', [AgendaAppointmentController::class, 'index'])->name('agenda.index');
    Route::get('agenda/events', [AgendaAppointmentController::class, 'events'])->name('agenda.events');
    Route::get('agenda/check-availability', [AgendaAppointmentController::class, 'checkAvailability'])->name('agenda.availability');
    Route::post('agenda/google-calendar-config', [AgendaAppointmentController::class, 'saveGoogleCalendarConfig'])->name('agenda.gcal_config');
    Route::get('agenda/restore', [AgendaAppointmentController::class, 'restore'])->name('agenda.restore');
    Route::post('agenda_make_restore/{id?}', [AgendaAppointmentController::class, 'make_restore'])->name('agenda.make_restore');
    Route::delete('agenda/{id}/force-delete', [AgendaAppointmentController::class, 'force_delete'])->where('id', '[0-9]+')->name('agenda.force_delete');
    Route::post('agenda', [AgendaAppointmentController::class, 'store'])->name('agenda.store');
    Route::get('agenda/{id}', [AgendaAppointmentController::class, 'show'])->where('id', '[0-9]+')->name('agenda.show');
    Route::put('agenda/{id}', [AgendaAppointmentController::class, 'update'])->where('id', '[0-9]+')->name('agenda.update');
    Route::post('agenda/{id}/status', [AgendaAppointmentController::class, 'updateStatus'])->where('id', '[0-9]+')->name('agenda.status');
    Route::delete('agenda/{id}', [AgendaAppointmentController::class, 'destroy'])->where('id', '[0-9]+')->name('agenda.destroy');

    // RESEÑAS Y TESTIMONIOS (MANUALES + GOOGLE REVIEWS)
    Route::get('reviews', [ReviewController::class, 'index'])->name('review.index');
    Route::get('reviews/create', [ReviewController::class, 'create'])->name('review.create');
    Route::post('reviews', [ReviewController::class, 'store'])->name('review.store');
    Route::post('reviews/sync-google', [ReviewController::class, 'syncGoogle'])->name('review.sync_google');
    Route::post('reviews/google-config', [ReviewController::class, 'saveGoogleConfig'])->name('review.google_config');
    Route::post('reviews/import-json', [ReviewController::class, 'importJson'])->name('review.import_json');
    Route::get('reviews/restore', [ReviewController::class, 'restore'])->name('review.restore');
    Route::post('reviews_make_restore/{id?}', [ReviewController::class, 'make_restore'])->name('review.make_restore');
    Route::delete('reviews/{id}/force-delete', [ReviewController::class, 'force_delete'])->where('id', '[0-9]+')->name('review.force_delete');
    Route::post('reviews/{id}/toggle-active', [ReviewController::class, 'toggleActive'])->where('id', '[0-9]+')->name('review.toggle_active');
    Route::post('reviews/{id}/toggle-featured', [ReviewController::class, 'toggleFeatured'])->where('id', '[0-9]+')->name('review.toggle_featured');
    Route::get('reviews/{id}', [ReviewController::class, 'show'])->where('id', '[0-9]+')->name('review.show');
    Route::get('reviews/{id}/edit', [ReviewController::class, 'edit'])->where('id', '[0-9]+')->name('review.edit');
    Route::put('reviews/{id}', [ReviewController::class, 'update'])->where('id', '[0-9]+')->name('review.update');
    Route::delete('reviews/{id}', [ReviewController::class, 'destroy'])->where('id', '[0-9]+')->name('review.destroy');

    Route::get('notification/inbox', [NotificationController::class, 'inbox'])->name('notification.inbox');
    Route::post('notification/run-migration', [NotificationController::class, 'runMigration'])->name('notification.run_migration');
    Route::get('notification/restore', [NotificationController::class, 'restore'])->name('notification.restore');
    Route::post('notification_make_restore/{id?}', [NotificationController::class, 'make_restore'])->name('notification.make_restore');
    Route::post('notification/{id}/read', [NotificationController::class, 'markAsRead'])->name('notification.read');
    Route::post('notification/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notification.mark_all_read');
    Route::post('notification/dismiss-modal', [NotificationController::class, 'dismissModal'])->name('notification.dismiss_modal');
    Route::post('notification/{id}/toggle-active', [NotificationController::class, 'toggleActive'])->name('notification.toggle_active');
    Route::resource('notification', NotificationController::class);
    Route::get('notification/{notification}/show', [NotificationController::class, 'show'])->name('notification.show_legacy');
    Route::delete('notification/{notification}/destroy', [NotificationController::class, 'destroy'])->name('notification.destroy_legacy');
// TYPE NOTIFICATION
    Route::get('typenotification/restore', [TypeNotificationController::class, 'restore'])->name('typenotification.restore');
    Route::post('typenotification_make_restore', [TypeNotificationController::class, 'make_restore'])->name('typenotification.make_restore');
    Route::get('typenotification_export', [TypeNotificationController::class, 'export'])->name('typenotification.export');
    Route::get('typenotification_import', [TypeNotificationController::class, 'import'])->name('typenotification.import');
    Route::post('typenotification_make_import', [TypeNotificationController::class, 'make_import'])->name('typenotification.make_import');
    Route::get('typenotification/generate', [TypeNotificationController::class, 'generate'])->name('typenotification.generate');
    Route::get('typenotification/print', [TypeNotificationController::class, 'print'])->name('typenotification.print');
    Route::resource('typenotification', TypeNotificationController::class);
    Route::get('typenotification', [TypeNotificationController::class, 'index'])->name('typenotification.index');
    Route::get('typenotification/create', [TypeNotificationController::class, 'create'])->name('typenotification.create');
    Route::get('typenotification/{typenotification}/edit', [TypeNotificationController::class, 'edit'])->name('typenotification.edit');
    Route::get('typenotification/{typenotification}/show', [TypeNotificationController::class, 'show'])->name('typenotification.show');
    Route::delete('typenotification/{typenotification}/destroy', [TypeNotificationController::class, 'destroy'])->name('typenotification.destroy');
// MODULE
    Route::get('module/restore', [ModuleController::class, 'restore'])->name('module.restore');
    Route::post('module_make_restore', [ModuleController::class, 'make_restore'])->name('module.make_restore');
    Route::get('module_export', [ModuleController::class, 'export'])->name('module.export');
    Route::get('module_import', [ModuleController::class, 'import'])->name('module.import');
    Route::post('module_make_import', [ModuleController::class, 'make_import'])->name('module.make_import');
    Route::get('module/generate', [ModuleController::class, 'generate'])->name('module.generate');
    Route::get('module/print', [ModuleController::class, 'print'])->name('module.print');
    Route::resource('module', ModuleController::class);
    Route::get('module', [ModuleController::class, 'index'])->name('module.index');
    Route::get('module/create', [ModuleController::class, 'create'])->name('module.create');
    Route::get('module/{module}/edit', [ModuleController::class, 'edit'])->name('module.edit');
    Route::get('module/{module}/show', [ModuleController::class, 'show'])->name('module.show');
    Route::delete('module/{module}/destroy', [ModuleController::class, 'destroy'])->name('module.destroy');
// PRODUCT
    Route::get('product/restore', [ProductController::class, 'restore'])->name('product.restore');
    Route::post('product_make_restore', [ProductController::class, 'make_restore'])->name('product.make_restore');
    Route::get('product_export', [ProductController::class, 'export'])->name('product.export');
    Route::get('product_import', [ProductController::class, 'import'])->name('product.import');
    Route::post('product_make_import', [ProductController::class, 'make_import'])->name('product.make_import');
    Route::get('product/generate', [ProductController::class, 'generate'])->name('product.generate');
    Route::get('product/print', [ProductController::class, 'print'])->name('product.print');
    Route::resource('product', ProductController::class);
    Route::get('product', [ProductController::class, 'index'])->name('product.index');
    Route::get('product/create', [ProductController::class, 'create'])->name('product.create');
    Route::get('product/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::get('product/{product}/show', [ProductController::class, 'show'])->name('product.show');
    Route::delete('product/{product}/destroy', [ProductController::class, 'destroy'])->name('product.destroy');
// PROPERTY
    Route::get('property/print', [PropertyController::class, 'print'])->name('property.print');
    Route::get('property/generate', [PropertyController::class, 'generate'])->name('property.generate');
    Route::get('property_export', [PropertyController::class, 'export'])->name('property.export');
    Route::get('property_import', [PropertyController::class, 'import'])->name('property.import');
    Route::post('property_make_import', [PropertyController::class, 'make_import'])->name('property.make_import');
    Route::get('property-locations/states/{country_code}', [PropertyController::class, 'states'])->name('property.loc.states');
    Route::get('property-locations/cities/{state_code}', [PropertyController::class, 'cities'])->name('property.loc.cities');
    Route::get('property-locations/neighborhoods/{city_code}', [PropertyController::class, 'neighborhoods'])->name('property.loc.neighborhoods');
    Route::get('property-locations/complexes/{neighborhood_code}', [PropertyController::class, 'complexes'])->name('property.loc.complexes');
    Route::post('property-locations/neighborhoods/quick-store', [PropertyController::class, 'quickStoreNeighborhood'])->name('property.quick_neighborhood');
    Route::post('property-locations/complexes/quick-store', [PropertyController::class, 'quickStoreComplex'])->name('property.quick_complex');
    // PROPERTY CATALOGS (ATRIBUTOS, OPCIONES DE SELECTS Y ENTIDADES CERCANAS INLINE MODAL CRUD)
    Route::post('property-catalogs/options/{catalog}', [PropertyCatalogController::class, 'quickStoreOption'])->name('property.catalog.options.store');
    Route::post('property-catalogs/attributes/reorganize', [PropertyCatalogController::class, 'reorganizeAttributes'])->name('property.catalog.attributes.reorganize');
    Route::post('property-catalogs/attributes/seed-suggested', [PropertyCatalogController::class, 'seedSuggestedAttributes'])->name('property.catalog.attributes.seed');
    Route::get('property-catalogs/attributes/{type}', [PropertyCatalogController::class, 'listAttributes'])->name('property.catalog.attributes.index');
    Route::post('property-catalogs/attributes/{type}', [PropertyCatalogController::class, 'storeAttribute'])->name('property.catalog.attributes.store');
    Route::put('property-catalogs/attributes/{type}/{id}', [PropertyCatalogController::class, 'updateAttribute'])->where('id', '[0-9]+')->name('property.catalog.attributes.update');
    Route::post('property-catalogs/attributes/{type}/{id}/toggle-active', [PropertyCatalogController::class, 'toggleAttributeActive'])->where('id', '[0-9]+')->name('property.catalog.attributes.toggle');
    Route::delete('property-catalogs/attributes/{type}/{id}', [PropertyCatalogController::class, 'destroyAttribute'])->where('id', '[0-9]+')->name('property.catalog.attributes.destroy');
    Route::post('property-catalogs/attributes/{type}/{id}/restore', [PropertyCatalogController::class, 'restoreAttribute'])->where('id', '[0-9]+')->name('property.catalog.attributes.restore');
    Route::get('property-catalogs/entities', [PropertyCatalogController::class, 'queryEntities'])->name('property.catalog.entities.index');
    Route::get('property-catalogs/entities/discover', [PropertyCatalogController::class, 'discoverNearbyEntities'])->name('property.catalog.entities.discover');
    Route::get('property-catalogs/entities/{id}', [PropertyCatalogController::class, 'showEntity'])->where('id', '[0-9]+')->name('property.catalog.entities.show');
    Route::post('property-catalogs/entities', [PropertyCatalogController::class, 'storeEntity'])->name('property.catalog.entities.store');
    Route::put('property-catalogs/entities/{id}', [PropertyCatalogController::class, 'updateEntity'])->where('id', '[0-9]+')->name('property.catalog.entities.update');
    Route::post('property-catalogs/entities/{id}/toggle-active', [PropertyCatalogController::class, 'toggleEntityActive'])->where('id', '[0-9]+')->name('property.catalog.entities.toggle');
    Route::delete('property-catalogs/entities/{id}', [PropertyCatalogController::class, 'destroyEntity'])->where('id', '[0-9]+')->name('property.catalog.entities.destroy');
    Route::post('property-catalogs/entities/{id}/restore', [PropertyCatalogController::class, 'restoreEntity'])->where('id', '[0-9]+')->name('property.catalog.entities.restore');
    Route::post('property-catalogs/type-entities/quick-store', [PropertyCatalogController::class, 'quickStoreTypeEntity'])->name('property.catalog.type_entities.store');
    Route::resource('property', PropertyController::class);
    Route::get('property/{property}/show', [PropertyController::class, 'show'])->name('property.show');
    Route::delete('property/{property}/destroy', [PropertyController::class, 'destroy'])->name('property.destroy');
    Route::get('property/{property}/catalog', [PropertyController::class, 'generatePdf'])->name('property.catalog');
    Route::match(['get', 'post'], 'property/{property}/restore', [PropertyController::class, 'restore'])->name('property.restore');
    Route::post('property/{property}/show', [PropertyController::class, 'verifyCaptcha'])->name('property.verifyCaptcha');
    Route::get('states/{country_id}', [PropertyController::class, 'states'])->name('property.states');
    Route::get('cities/{state_id}', [PropertyController::class, 'cities'])->name('property.cities');
    Route::get('neighborhoods/{city_id}', [PropertyController::class, 'neighborhoods'])->name('property.neighborhoods');

// CURSOS, CAPACITACIONES Y CERTIFICADOS QR (ACADEMIA INMOBILIARIA CMI)
    Route::prefix('academico')->as('cursos.')->group(function () {
        Route::get('cursos', [\App\Http\Controllers\CourseController::class, 'index'])->name('index');
        Route::get('cursos/crear', [\App\Http\Controllers\CourseController::class, 'create'])->name('create');
        Route::post('cursos', [\App\Http\Controllers\CourseController::class, 'store'])->name('store');
        Route::post('cursos/cargar-catalogo', [\App\Http\Controllers\CourseController::class, 'seedCatalog'])->name('seed');
        Route::get('inscritos', [\App\Http\Controllers\CourseController::class, 'enrollmentsIndex'])->name('enrollments');
        Route::post('inscritos/{enrollmentId}/actualizar', [\App\Http\Controllers\CourseController::class, 'updateEnrollmentStatus'])->where('enrollmentId', '[0-9]+')->name('update_enrollment');
        Route::delete('inscritos/{enrollmentId}', [\App\Http\Controllers\CourseController::class, 'destroyEnrollment'])->where('enrollmentId', '[0-9]+')->name('destroy_enrollment');
        Route::get('certificado/{enrollmentId}/pdf', [\App\Http\Controllers\CourseController::class, 'certificatePdf'])->where('enrollmentId', '[0-9]+')->name('certificate_pdf');
        Route::get('cursos/{id}', [\App\Http\Controllers\CourseController::class, 'show'])->where('id', '[0-9]+')->name('show');
        Route::get('cursos/{id}/editar', [\App\Http\Controllers\CourseController::class, 'edit'])->where('id', '[0-9]+')->name('edit');
        Route::put('cursos/{id}', [\App\Http\Controllers\CourseController::class, 'update'])->where('id', '[0-9]+')->name('update');
        Route::post('cursos/{id}/toggle', [\App\Http\Controllers\CourseController::class, 'toggleActive'])->where('id', '[0-9]+')->name('toggle');
        Route::delete('cursos/{id}', [\App\Http\Controllers\CourseController::class, 'destroy'])->where('id', '[0-9]+')->name('destroy');
        Route::post('cursos/{id}/restaurar', [\App\Http\Controllers\CourseController::class, 'restore'])->where('id', '[0-9]+')->name('restore');
        Route::get('cursos/{id}/ficha-pdf', [\App\Http\Controllers\CourseController::class, 'printCourse'])->where('id', '[0-9]+')->name('print_course');
        Route::get('cursos/{id}/inscritos-pdf', [\App\Http\Controllers\CourseController::class, 'printEnrollments'])->where('id', '[0-9]+')->name('print_enrollments');
        Route::post('cursos/{id}/inscribir', [\App\Http\Controllers\CourseController::class, 'storeEnrollmentManual'])->where('id', '[0-9]+')->name('enroll_manual');
    });

// NOVEDADES EN INMUEBLES (FORMULARIO POR FECHA/HORA, EVIDENCIAS, ENVÍO MANUAL Y REPORTES DÍA/SEMANA/MES/AÑO)
    Route::prefix('novedades')->as('novedades.')->group(function () {
        Route::get('/', [\App\Http\Controllers\PropertyNoveltyController::class, 'index'])->name('index');
        Route::get('crear', [\App\Http\Controllers\PropertyNoveltyController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\PropertyNoveltyController::class, 'store'])->name('store');
        Route::get('propietarios-inmueble/{propertyId}', [\App\Http\Controllers\PropertyNoveltyController::class, 'propertyOwners'])->name('property_owners');
        Route::get('reportes', [\App\Http\Controllers\PropertyNoveltyController::class, 'reports'])->name('reports');
        Route::get('reportes/imprimir', [\App\Http\Controllers\PropertyNoveltyController::class, 'printReports'])->name('reports.print');
        Route::get('reportes/csv', [\App\Http\Controllers\PropertyNoveltyController::class, 'exportReportsCsv'])->name('reports.csv');
        Route::get('{id}', [\App\Http\Controllers\PropertyNoveltyController::class, 'show'])->where('id', '[0-9]+')->name('show');
        Route::get('{id}/editar', [\App\Http\Controllers\PropertyNoveltyController::class, 'edit'])->where('id', '[0-9]+')->name('edit');
        Route::put('{id}', [\App\Http\Controllers\PropertyNoveltyController::class, 'update'])->where('id', '[0-9]+')->name('update');
        Route::post('{id}/evidencias', [\App\Http\Controllers\PropertyNoveltyController::class, 'addEvidences'])->where('id', '[0-9]+')->name('evidences.store');
        Route::delete('{id}/evidencias/{evId}', [\App\Http\Controllers\PropertyNoveltyController::class, 'destroyEvidence'])->where(['id' => '[0-9]+', 'evId' => '[0-9]+'])->name('evidences.destroy');
        Route::post('{id}/enviar-manual', [\App\Http\Controllers\PropertyNoveltyController::class, 'sendManual'])->where('id', '[0-9]+')->name('send_manual');
        Route::post('{id}/estado', [\App\Http\Controllers\PropertyNoveltyController::class, 'updateStatus'])->where('id', '[0-9]+')->name('status');
        Route::get('{id}/imprimir', [\App\Http\Controllers\PropertyNoveltyController::class, 'printSingle'])->where('id', '[0-9]+')->name('print');
        Route::delete('{id}', [\App\Http\Controllers\PropertyNoveltyController::class, 'destroy'])->where('id', '[0-9]+')->name('destroy');
    });

// RECURSOS HUMANOS (CARTILLA DEL TRABAJO 2026 · LEY 2466 DE 2025)
    Route::prefix('rrhh')->as('rrhh.')->group(function () {
        Route::get('/', [\App\Http\Controllers\HrModuleController::class, 'index'])->name('index');
        Route::get('contratos', [\App\Http\Controllers\HrModuleController::class, 'contracts'])->name('contracts');
        Route::post('contratos', [\App\Http\Controllers\HrModuleController::class, 'storeContract'])->name('contracts.store');
        Route::post('contratos/{id}/estado', [\App\Http\Controllers\HrModuleController::class, 'updateContractStatus'])->name('contracts.status');
        Route::delete('contratos/{id}', [\App\Http\Controllers\HrModuleController::class, 'destroyContract'])->name('contracts.destroy');
        Route::get('contratos/{id}/imprimir', [\App\Http\Controllers\HrModuleController::class, 'printContract'])->name('contracts.print');

        Route::get('nomina', [\App\Http\Controllers\HrModuleController::class, 'payrolls'])->name('payrolls');
        Route::post('nomina', [\App\Http\Controllers\HrModuleController::class, 'storePayroll'])->name('payrolls.store');
        Route::post('nomina/{id}/contabilizar', [\App\Http\Controllers\HrModuleController::class, 'postPayrollToAccounting'])->name('payrolls.post');
        Route::get('nomina/{id}/imprimir', [\App\Http\Controllers\HrModuleController::class, 'printPayroll'])->name('payrolls.print');
        Route::delete('nomina/{id}', [\App\Http\Controllers\HrModuleController::class, 'destroyPayroll'])->name('payrolls.destroy');

        Route::get('licencias', [\App\Http\Controllers\HrModuleController::class, 'leaves'])->name('leaves');
        Route::post('licencias', [\App\Http\Controllers\HrModuleController::class, 'storeLeave'])->name('leaves.store');
        Route::post('licencias/{id}/estado', [\App\Http\Controllers\HrModuleController::class, 'updateLeaveStatus'])->name('leaves.status');
        Route::delete('licencias/{id}', [\App\Http\Controllers\HrModuleController::class, 'destroyLeave'])->name('leaves.destroy');

        Route::get('disciplinarios', [\App\Http\Controllers\HrModuleController::class, 'disciplinary'])->name('disciplinary');
        Route::post('disciplinarios', [\App\Http\Controllers\HrModuleController::class, 'storeDisciplinary'])->name('disciplinary.store');
        Route::post('disciplinarios/{id}', [\App\Http\Controllers\HrModuleController::class, 'updateDisciplinary'])->name('disciplinary.update');
        Route::get('disciplinarios/{id}/imprimir', [\App\Http\Controllers\HrModuleController::class, 'printDisciplinary'])->name('disciplinary.print');

        Route::get('reglamento', [\App\Http\Controllers\HrModuleController::class, 'regulations'])->name('regulations');
        Route::post('reglamento', [\App\Http\Controllers\HrModuleController::class, 'storeRegulation'])->name('regulations.store');
        Route::get('reglamento/{id}/imprimir', [\App\Http\Controllers\HrModuleController::class, 'printRegulation'])->name('regulations.print');

        Route::get('simulador', [\App\Http\Controllers\HrModuleController::class, 'simulator'])->name('simulator');
        Route::post('simulador/calcular', [\App\Http\Controllers\HrModuleController::class, 'simulateAjax'])->name('simulator.calc');
    });

// CONTABILIDAD (PUC COLOMBIA · NIIF PYMES · PARTIDA DOBLE)
    Route::prefix('contabilidad')->as('contabilidad.')->group(function () {
        Route::get('/', [\App\Http\Controllers\AccountingModuleController::class, 'index'])->name('index');
        Route::post('sincronizar-tesoreria', [\App\Http\Controllers\AccountingModuleController::class, 'syncTreasury'])->name('sync_treasury');

        Route::get('puc', [\App\Http\Controllers\AccountingModuleController::class, 'puc'])->name('puc');
        Route::post('puc', [\App\Http\Controllers\AccountingModuleController::class, 'storeAccount'])->name('puc.store');
        Route::post('puc/{id}/toggle', [\App\Http\Controllers\AccountingModuleController::class, 'toggleAccount'])->name('puc.toggle');

        Route::get('asientos', [\App\Http\Controllers\AccountingModuleController::class, 'entries'])->name('entries');
        Route::post('asientos', [\App\Http\Controllers\AccountingModuleController::class, 'storeEntry'])->name('entries.store');
        Route::post('asientos/{id}/anular', [\App\Http\Controllers\AccountingModuleController::class, 'voidEntry'])->name('entries.void');
        Route::get('asientos/{id}/imprimir', [\App\Http\Controllers\AccountingModuleController::class, 'printEntry'])->name('entries.print');

        Route::get('documentos', [\App\Http\Controllers\AccountingModuleController::class, 'vouchers'])->name('vouchers');
        Route::post('documentos', [\App\Http\Controllers\AccountingModuleController::class, 'storeVoucher'])->name('vouchers.store');
        Route::post('documentos/{id}/pagar', [\App\Http\Controllers\AccountingModuleController::class, 'payVoucher'])->name('vouchers.pay');
        Route::delete('documentos/{id}', [\App\Http\Controllers\AccountingModuleController::class, 'destroyVoucher'])->name('vouchers.destroy');

        Route::get('reportes', [\App\Http\Controllers\AccountingModuleController::class, 'reports'])->name('reports');
        Route::get('reportes/imprimir', [\App\Http\Controllers\AccountingModuleController::class, 'printReports'])->name('reports.print');
    });

// SISTEMAS, INFRAESTRUCTURA, AUDITORÍA Y PARÁMETROS TI
    Route::prefix('sistemas')->as('sistemas.')->group(function () {
        Route::get('/', [\App\Http\Controllers\SystemModuleController::class, 'index'])->name('index');
        Route::post('mantenimiento', [\App\Http\Controllers\SystemModuleController::class, 'maintenanceAction'])->name('maintenance');
        Route::get('reporte-auditoria', [\App\Http\Controllers\SystemModuleController::class, 'printAuditReport'])->name('report.print');

        Route::get('activos', [\App\Http\Controllers\SystemModuleController::class, 'assets'])->name('assets');
        Route::post('activos', [\App\Http\Controllers\SystemModuleController::class, 'storeAsset'])->name('assets.store');
        Route::delete('activos/{id}', [\App\Http\Controllers\SystemModuleController::class, 'destroyAsset'])->name('assets.destroy');

        Route::get('tickets', [\App\Http\Controllers\SystemModuleController::class, 'tickets'])->name('tickets');
        Route::post('tickets', [\App\Http\Controllers\SystemModuleController::class, 'storeTicket'])->name('tickets.store');
        Route::post('tickets/{id}', [\App\Http\Controllers\SystemModuleController::class, 'updateTicket'])->name('tickets.update');

        Route::get('auditoria', [\App\Http\Controllers\SystemModuleController::class, 'audit'])->name('audit');

        Route::get('parametros', [\App\Http\Controllers\SystemModuleController::class, 'settings'])->name('settings');
        Route::post('parametros', [\App\Http\Controllers\SystemModuleController::class, 'updateSettings'])->name('settings.update');
        Route::post('parametros/restaurar', [\App\Http\Controllers\SystemModuleController::class, 'restoreSettings'])->name('settings.restore');
        Route::post('parametros/crear-vigencia', [\App\Http\Controllers\SystemModuleController::class, 'createYear'])->name('settings.create_year');
        Route::get('parametros/imprimir', [\App\Http\Controllers\SystemModuleController::class, 'printSettings'])->name('settings.print');

        // Centro Maestro de Variables Dinámicas Multi-Módulo ({{clave}})
        Route::get('variables', [\App\Http\Controllers\DynamicVariableController::class, 'index'])->name('variables');
        Route::post('variables', [\App\Http\Controllers\DynamicVariableController::class, 'store'])->name('variables.store');
        Route::put('variables/{id}', [\App\Http\Controllers\DynamicVariableController::class, 'update'])->name('variables.update');
        Route::post('variables/{id}/toggle', [\App\Http\Controllers\DynamicVariableController::class, 'toggleActive'])->name('variables.toggle');
        Route::delete('variables/{id}', [\App\Http\Controllers\DynamicVariableController::class, 'destroy'])->name('variables.destroy');
        Route::post('variables/restaurar-base', [\App\Http\Controllers\DynamicVariableController::class, 'restoreDefaults'])->name('variables.restore_defaults');
        Route::get('variables/columnas', [\App\Http\Controllers\DynamicVariableController::class, 'tableColumns'])->name('variables.columns');
        Route::get('variables/catalogo-json', [\App\Http\Controllers\DynamicVariableController::class, 'apiCatalog'])->name('variables.catalog_json');
        Route::post('variables/compilar', [\App\Http\Controllers\DynamicVariableController::class, 'compileUniversal'])->name('variables.compile');
        Route::post('variables/imprimir', [\App\Http\Controllers\DynamicVariableController::class, 'printCompiled'])->name('variables.print');
        Route::post('variables/word', [\App\Http\Controllers\DynamicVariableController::class, 'exportWordCompiled'])->name('variables.word');

        // Centro SEO, robots.txt, Sitemap XML, IndexNow y Google Search Console
        Route::get('seo', [\App\Http\Controllers\SeoConsoleController::class, 'index'])->name('seo');
        Route::post('seo/config', [\App\Http\Controllers\SeoConsoleController::class, 'saveConfig'])->name('seo.save_config');
        Route::post('seo/refresh-sitemap', [\App\Http\Controllers\SeoConsoleController::class, 'refreshSitemap'])->name('seo.refresh_sitemap');
        Route::post('seo/sync-gsc-sitemap', [\App\Http\Controllers\SeoConsoleController::class, 'syncGoogleSitemap'])->name('seo.sync_gsc_sitemap');
        Route::post('seo/submit-indexnow', [\App\Http\Controllers\SeoConsoleController::class, 'submitIndexNow'])->name('seo.submit_indexnow');
        Route::post('seo/submit-gsc-indexing', [\App\Http\Controllers\SeoConsoleController::class, 'submitGoogleIndexing'])->name('seo.submit_gsc_indexing');
        Route::post('seo/inspect-url', [\App\Http\Controllers\SeoConsoleController::class, 'inspectUrl'])->name('seo.inspect_url');

        // Centro Maestro RBAC: Matriz Roles × Módulos, Cargos/Especialidades y Simulador por Rol
        Route::get('matriz-acceso', [\App\Http\Controllers\AccessMatrixController::class, 'index'])->name('access_matrix');
        Route::post('matriz-acceso/guardar', [\App\Http\Controllers\AccessMatrixController::class, 'saveMatrix'])->name('access_matrix.save');
        Route::post('matriz-acceso/asociaciones', [\App\Http\Controllers\AccessMatrixController::class, 'saveAssociations'])->name('access_matrix.save_associations');
        Route::post('matriz-acceso/sincronizar', [\App\Http\Controllers\AccessMatrixController::class, 'syncCatalog'])->name('access_matrix.sync');
        Route::post('matriz-acceso/restaurar', [\App\Http\Controllers\AccessMatrixController::class, 'resetMatrix'])->name('access_matrix.reset');
        Route::get('matriz-acceso/probar-rol/{roleSlug}', [\App\Http\Controllers\AccessMatrixController::class, 'startPreview'])->name('access_matrix.preview_start');
        Route::get('matriz-acceso/cambiar-rol', [\App\Http\Controllers\AccessMatrixController::class, 'startPreview'])->name('access_matrix.preview_switch');
        Route::get('matriz-acceso/salir-prueba', [\App\Http\Controllers\AccessMatrixController::class, 'stopPreview'])->name('access_matrix.preview_stop');
    });
});
