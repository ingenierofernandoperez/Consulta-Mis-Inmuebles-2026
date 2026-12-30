<?php
namespace App\Http\Controllers;
use App\Mail\MensajeDeContacto;
use App\Mail\MensajeParaAgente;
use App\Models\Agency;
use App\Models\Banner;
use App\Models\TypeBanner;
use App\Models\Category;
use App\Models\Zone;
use App\Models\Status;
use App\Models\Stratum;
use App\Models\Condition;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Index;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Glossary;
use App\Models\Faq;
use App\Models\Entity;
use App\Models\ExternalAttribute;
use App\Models\Gender;
use App\Models\IndustryAttribute;
use App\Models\InternalAttribute;
use App\Models\Message;
use App\Models\Pqrsf;
use App\Models\Neighborhood;
use App\Models\Property;
use App\Models\PropertyDetails;
use App\Models\Service;
use App\Models\TypeDocument;
use App\Models\TypeForm;
use App\Models\TypePeople;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Requests\Index\StoreRequest;
use App\Http\Requests\Index\UpdateRequest;
use App\Mail\MensajeParaAgencia;
use App\Models\CategoryPost;
use App\Models\Post;
use App\Models\Product;
use App\Models\TypeProduct;
use App\Models\TypeService;
use App\Models\Survey;
use App\Models\SurveyResponse;
use App\Models\SurveyAnswer;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;
use Dompdf\Options;

class IndexController extends Controller
{
    public function __construct()
    {
        $this->middleware('web');
    }

    public function viewany()
    {
        return true;
    }

    public function pagos()
    {
        \App\Services\ColombiaPaymentGatewayService::seedColombiaDefaults(false);

        $properties = Property::where('active', 'Si')
        ->orderBy('code', 'DESC')
        ->take(100)
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->take(3)
        ->get();
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->take(3)
        ->get();
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy('id', 'DESC')
        ->take(3)
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::with(['city', 'state', 'country'])
        ->where('active', 'Si')
        ->orWhere('id', 1)
        ->first();

        $gateways = \App\Models\PaymentGateway::where('active', 'Si')
            ->orderBy('display_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->filter(fn($g) => $g->isReadyForCheckout())
            ->values();

        $concepts = \App\Models\Payment::CONCEPTS;

        return view('theme.frontoffice.pages.pagos.index', [
            'cmi' => $cmi,
            'services' => $services,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties,
            'gateways' => $gateways,
            'concepts' => $concepts,
        ]);
    }

    public function store_payment(Request $request)
    {
        $shield = \App\Services\FormSpamShield::inspect($request, 'payment', [
            'require_slider' => true,
            'require_phone' => true,
            'require_message' => false,
        ]);
        if (!$shield['allowed']) {
            if ($shield['silent']) {
                alert()->html('¡Pago Registrado!', '<p>Tu solicitud fue recibida correctamente.</p>', 'success')->autoClose(60000);
                return redirect()->back();
            }
            alert()->warning('Verificación requerida', $shield['user_message'])->autoClose(12000);
            return redirect()->back()->withInput();
        }

        $validated = $request->validate([
            'type_document' => 'required|string|max:30',
            'document_number' => 'required|string|max:40',
            'name' => 'required|string|max:180',
            'phone' => 'required|string|max:40',
            'email' => 'required|email|max:180',
            'concept' => 'nullable|string|max:255',
            'concepto' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:1000',
            'payment_gateway_id' => 'required|integer|exists:payment_gateways,id',
            'property_id' => 'nullable|integer',
            'cash_receipt_id' => 'nullable|integer',
            'gateway_reference' => 'nullable|string|max:120',
            'message' => 'nullable|string|max:2000',
            'receipt_file' => 'nullable|file|cmi_image_or_doc:pdf|max:20480',
            'accepted' => 'required|in:Si,1,on,yes,true',
        ], [
            'type_document.required' => 'Selecciona tu tipo de documento.',
            'document_number.required' => 'Ingresa tu número de documento.',
            'name.required' => 'Ingresa tu nombre completo.',
            'phone.required' => 'Ingresa tu número celular.',
            'email.required' => 'Ingresa tu correo electrónico.',
            'amount.required' => 'Ingresa el monto a pagar en pesos colombianos (COP).',
            'amount.min' => 'El valor mínimo para pagos en línea es $1.000 COP.',
            'payment_gateway_id.required' => 'Selecciona la pasarela o medio de pago de Colombia.',
            'receipt_file.cmi_image_or_doc' => 'El soporte debe estar en formato JPG, PNG, WEBP, DNG o PDF (máx. 20 MB).',
            'accepted.required' => 'Debes autorizar el tratamiento de datos personales (Ley 1581 de 2012).',
        ]);

        $gateway = \App\Models\PaymentGateway::where('active', 'Si')->findOrFail($validated['payment_gateway_id']);
        $concept = trim((string) ($validated['concept'] ?? $validated['concepto'] ?? 'Otros Conceptos'));
        if ($concept === '') {
            $concept = 'Otros Conceptos';
        }

        $cleanDoc = preg_replace('/[^A-Za-z0-9]/', '', (string) $validated['document_number']);
        $matchedUser = \App\Models\User::where('document', $validated['document_number'])
            ->orWhere('document', $cleanDoc)
            ->orWhere('email', $validated['email'])
            ->first();

        $receiptFilename = null;
        if ($request->hasFile('receipt_file')) {
            $dir = public_path('payments/receipts');
            if (!\Illuminate\Support\Facades\File::isDirectory($dir)) {
                \Illuminate\Support\Facades\File::makeDirectory($dir, 0755, true);
            }
            $file = $request->file('receipt_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $base = 'soporte_' . date('Ymd_His') . '_' . uniqid();
            if ($ext === 'pdf') {
                $receiptFilename = $base . '.pdf';
                $file->move($dir, $receiptFilename);
            } else {
                $receiptFilename = \App\Support\ImageUploadHelper::moveAndProcess($file, $dir, $base, [
                    'max_width' => 1600,
                    'max_height' => null,
                    'quality' => 88,
                ]);
            }
        }

        $isManual = $gateway->isManualGateway();
        $initialStatus = $isManual
            ? ((!empty($receiptFilename) || !empty($validated['gateway_reference'])) ? 'in_review' : 'pending')
            : 'pending';

        $payment = \App\Models\Payment::create([
            'reference' => \App\Models\Payment::generateReference(),
            'user_id' => optional($matchedUser)->id,
            'property_id' => !empty($validated['property_id']) ? (int) $validated['property_id'] : null,
            'cash_receipt_id' => !empty($validated['cash_receipt_id']) ? (int) $validated['cash_receipt_id'] : null,
            'payment_gateway_id' => $gateway->id,
            'gateway_code' => $gateway->resolvedCode(),
            'gateway_reference' => !empty($validated['gateway_reference']) ? trim((string) $validated['gateway_reference']) : null,
            'payment_method' => $isManual ? $gateway->name : strtoupper($gateway->resolvedCode()),
            'type_document' => $validated['type_document'],
            'document_number' => trim((string) $validated['document_number']),
            'name' => trim((string) $validated['name']),
            'phone' => trim((string) $validated['phone']),
            'email' => trim((string) $validated['email']),
            'concept' => $concept,
            'amount' => (float) $validated['amount'],
            'currency' => 'COP',
            'payment_date' => date('Y-m-d'),
            'status' => $initialStatus,
            'observations' => trim((string) ($validated['message'] ?? '')),
            'receipt_file' => $receiptFilename,
            'ip_address' => $request->ip(),
        ]);

        // Si es pasarela en línea (Wompi, ePayco, PayU, Bold, Mercado Pago) y tiene credenciales listas
        if ($gateway->isOnlineGateway() && $gateway->isReadyForCheckout()) {
            $checkout = \App\Services\ColombiaPaymentGatewayService::buildCheckoutPayload($payment, $gateway);

            if (($checkout['mode'] ?? '') === 'redirect' && !empty($checkout['action_url'])) {
                return redirect()->away($checkout['action_url']);
            }

            if (in_array($checkout['mode'] ?? '', ['form_get', 'form_post', 'epayco_widget', 'bold_widget'], true)) {
                $cmi = Agency::where('active', 'Si')->orWhere('id', 1)->first();
                return view('theme.frontoffice.pages.pagos.checkout', [
                    'payment' => $payment,
                    'gateway' => $gateway,
                    'checkout' => $checkout,
                    'cmi' => $cmi,
                    'providerMeta' => $gateway->providerMeta(),
                ]);
            }
        }

        alert()->success('¡Pago registrado!', 'Referencia ' . $payment->reference . ' creada correctamente.')->autoClose(12000);
        return redirect()->route('frontoffice.pagos.comprobante', $payment->reference);
    }

    public function validate_user(Request $request)
    {
        $request->validate([
            'document_number' => 'required|string|max:40',
        ]);

        $rawDoc = trim((string) $request->input('document_number'));
        $cleanDoc = preg_replace('/[^A-Za-z0-9]/', '', $rawDoc);

        $user = \App\Models\User::where('document', $rawDoc)
            ->orWhere('document', $cleanDoc)
            ->first();

        // Buscar también recibos de caja con saldo pendiente por número de documento
        $pendingReceipts = \App\Models\CashReceipt::where(function ($q) use ($rawDoc, $cleanDoc) {
                $q->where('document_number', $rawDoc)->orWhere('document_number', $cleanDoc);
            })
            ->where('balance', '>', 0)
            ->orderBy('id', 'DESC')
            ->take(5)
            ->get()
            ->map(function ($r) {
                return [
                    'id' => $r->id,
                    'concept' => $r->concept ?: ('Recibo de Caja #' . $r->id),
                    'balance' => (float) $r->balance,
                    'balance_formatted' => '$' . number_format((float) $r->balance, 0, ',', '.') . ' COP',
                    'date' => $r->date,
                ];
            })
            ->values();

        if ($user) {
            $fullName = trim((string) ($user->fullname ?: trim(($user->name ?? '') . ' ' . ($user->last_name ?? ''))));
            $roles = $user->roles()->pluck('roles.name')->implode(', ');

            $userProps = Property::where('active', 'Si')
                ->where(function ($q) use ($user) {
                    $q->where('tenant_id', $user->id)
                      ->orWhere('owner_id', $user->id)
                      ->orWhere('debtor_id', $user->id);
                })
                ->take(10)
                ->get()
                ->map(function ($p) {
                    return [
                        'id' => $p->id,
                        'code' => $p->code,
                        'title' => \Illuminate\Support\Str::limit($p->title ?: ('Inmueble ' . $p->code), 55),
                        'rental_price' => (float) ($p->rental_price ?? 0),
                    ];
                })
                ->values();

            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $fullName,
                    'email' => (string) ($user->email ?? ''),
                    'phone' => (string) ($user->phone ?? ''),
                    'roles' => $roles ?: 'Cliente registrado',
                ],
                'properties' => $userProps,
                'receipts' => $pendingReceipts,
            ]);
        }

        if ($pendingReceipts->isNotEmpty()) {
            return response()->json([
                'success' => true,
                'user' => [
                    'id' => null,
                    'name' => '',
                    'email' => '',
                    'phone' => '',
                    'roles' => 'Titular con recibo pendiente',
                ],
                'properties' => [],
                'receipts' => $pendingReceipts,
                'message' => 'Encontramos recibos de caja pendientes con este documento. Completa tus datos para pagar.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No encontramos este documento registrado aún. Puedes ingresar tus datos manualmente para completar tu pago.',
            'properties' => [],
            'receipts' => [],
        ]);
    }

    public function lookup_payment(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3|max:80',
        ]);

        $q = trim((string) $request->input('query'));
        $payments = \App\Models\Payment::with('gateway')
            ->where('reference', $q)
            ->orWhere('document_number', $q)
            ->orWhere('gateway_reference', $q)
            ->orderBy('id', 'DESC')
            ->take(5)
            ->get()
            ->map(function ($p) {
                $m = $p->statusMeta();
                return [
                    'reference' => $p->reference ?: ('PAG-' . $p->id),
                    'concept' => $p->concept,
                    'amount' => $p->formattedAmount(),
                    'date' => $p->payment_date ?: optional($p->created_at)->format('Y-m-d'),
                    'gateway' => optional($p->gateway)->name ?: ucfirst((string) $p->gateway_code),
                    'status_label' => $m['label'],
                    'badge_bg' => $m['badge_bg'],
                    'badge_color' => $m['badge_color'],
                    'url' => $p->reference ? route('frontoffice.pagos.comprobante', $p->reference) : null,
                ];
            })
            ->values();

        return response()->json([
            'success' => $payments->isNotEmpty(),
            'payments' => $payments,
            'message' => $payments->isEmpty() ? 'No encontramos pagos registrados con esa referencia o documento.' : '',
        ]);
    }

    public function technicalSheet(Property $property, User $user, Agency $cmi, Index $index)
	{
        $property->loadMissing(['status', 'category', 'condition', 'zone', 'stratum', 'country', 'state', 'city', 'neighborhood', 'neighborhoodByCode', 'complex', 'type_complex', 'type_area', 'currency', 'agent']);
        $cmi = Agency::first() ?? $cmi;
        $internal_attributes = InternalAttribute::all();
        $external_attributes = ExternalAttribute::all();
        $industry_attributes = IndustryAttribute::all();
        $entities = Entity::all();

        $isBackofficePdf = false;
        $pdf = Pdf::loadView('theme.frontoffice.pages.detalle-de-inmueble.inmueble', compact([
            'property',
            'user',
            'cmi',
            'index',
            'isBackofficePdf',
            'internal_attributes',
            'external_attributes',
            'industry_attributes',
            'entities',
        ]))
            ->setPaper('letter', 'portrait')
            ->setWarnings(false)
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'isPhpEnabled' => true,
                'defaultFont' => 'DejaVu Sans',
                'dpi' => 96,
            ]);

        return $pdf->download('Ficha-Tecnica-Inmueble-Codigo-' . $property->code . '-Consulta-Mis-Inmuebles.pdf');
	}

    /**
     * Inmuebles similares estrictamente relacionados por:
     * 1) Mismo tipo de inmueble (category_id),
     * 2) Gestión compatible (arriendo, venta o ambos),
     * 3) Mismo departamento (state_code) y misma ciudad (city_code).
     */
    private function fetchSimilarProperties(Property $property, int $limit = 8)
    {
        $compatibleStatusIds = method_exists($property, 'compatibleStatusIds')
            ? $property->compatibleStatusIds()
            : ($property->status_id ? [(int) $property->status_id] : []);

        $query = Property::select(
            'id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages',
            'status_id', 'title', 'category_id', 'main_photo', 'country_code',
            'state_code', 'city_code', 'neighborhood_code', 'total_area',
            'type_area_id', 'currency_id', 'sale_price', 'sale_price_old',
            'rental_price', 'rental_price_old', 'swap_price', 'address', 'created_at'
        )
            ->with(['status', 'category', 'city', 'state', 'neighborhood', 'neighborhoodByCode', 'type_area', 'currency'])
            ->where('active', 'Si')
            ->where('id', '!=', $property->id);

        if (!empty($property->category_id)) {
            $query->where('category_id', $property->category_id);
        }
        if (!empty($compatibleStatusIds)) {
            $query->whereIn('status_id', $compatibleStatusIds);
        }
        if (!empty($property->state_code)) {
            $query->where('state_code', $property->state_code);
        }
        if (!empty($property->city_code)) {
            $query->where('city_code', $property->city_code);
        }

        return $query
            ->orderByRaw('CASE WHEN status_id = ? THEN 0 ELSE 1 END', [(int) ($property->status_id ?? 0)])
            ->orderByDesc('created_at')
            ->take($limit)
            ->get();
    }

    private function propertyCardRelations(): array
    {
        return [
            'status',
            'category',
            'city',
            'state',
            'country',
            'neighborhood',
            'neighborhoodByCode',
            'type_area',
            'currency',
        ];
    }

    /**
     * Catálogos públicos cacheados 5 minutos para reducir TTFB y consultas repetitivas.
     * Se limpia automáticamente al ejecutar php artisan optimize:clear o visitar /depurar.
     */
    private function cachedPublicLookups(): array
    {
        return Cache::remember('cmi_public_lookups_v2', 300, function () {
            $colStates = State::where('country_code', 'COL')
                ->where(function ($q) {
                    $q->where('active', 'Si')->orWhereNull('active');
                })
                ->orderBy('state_name', 'ASC')
                ->get();
            if ($colStates->isEmpty()) {
                $colStates = State::where('active', 'Si')
                    ->orderBy('state_name', 'ASC')
                    ->get();
            }
            return [
                'cmi' => Agency::where('active', 'Si')->orWhere('id', '=', 1)->first(),
                'banners' => Banner::where('active', 'Si')->get(),
                'categories' => Category::where('active', 'Si')->orderBy('name', 'ASC')->get(),
                'status' => Status::where('active', 'Si')->orderBy('name', 'ASC')->get(),
                'stratums' => Stratum::where('active', 'Si')->orderBy('id', 'ASC')->get(),
                'states' => $colStates,
                'cities' => City::whereIn('city_code', function ($query) {
                        $query->select('city_code')->from('properties')->where('active', 'Si');
                    })
                    ->orderBy('city_name', 'ASC')
                    ->get(),
                'recentPosts' => Post::where('active', 'Si')->orderBy('created_at', 'DESC')->take(3)->get(),
            ];
        });
    }

    public function search(Request $request, Property $property, Index $index)
    {
        $cardRelations = $this->propertyCardRelations();

        $properties = Property::with($cardRelations)
        ->where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $products = Product::where('active', 'Si')
        ->inRandomOrder()
        ->get();
        $sale_properties = Property::with($cardRelations)
        ->where('active', 'Si')
        ->forSale()
        ->orderBy('created_at', 'DESC')
        ->get();
        $renta_properties = Property::with($cardRelations)
        ->where('active', 'Si')
        ->forRental()
        ->orderBy('created_at', 'DESC')
        ->get();
        $recentProperties = Property::with($cardRelations)
        ->where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->take(3)
        ->get();
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->take(3)
        ->get();
        $featuredProperties = Property::with($cardRelations)
        ->where('active', 'Si')
        ->where('featured', 'Si')
        ->inRandomOrder()
        ->take(6)
        ->get();
        if ($featuredProperties->isEmpty()) {
            $featuredProperties = Property::with($cardRelations)
            ->where('active', 'Si')
            ->inRandomOrder()
            ->take(6)
            ->get();
        }
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $posts = Post::where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $research = trim((string) (request('search') ?: request('code')));
        $searchs = Property::query()
            ->with(array_merge($cardRelations, [
                'zone',
                'stratum',
                'condition',
            ]))
            ->where('active', 'Si')
            ->when(request('category_id'), function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->when(request('status_id'), function ($query, $statusId) {
                return $query->matchingStatusFilter($statusId);
            })
            ->when(request('condition_id'), function ($query, $conditionId) {
                return $query->where('condition_id', $conditionId);
            })
            ->when(request('stratum_id'), function ($query, $stratumId) {
                return $query->where('stratum_id', $stratumId);
            })
            ->when(request('zone_id'), function ($query, $zoneId) {
                return $query->where('zone_id', $zoneId);
            })
            ->when(request('country_id'), function ($query, $countryId) {
                return $query->where('country_code', $countryId);
            })
            ->when(request('state_id'), function ($query, $stateId) {
                return $query->where('state_code', $stateId);
            })
            ->when(request('city_id'), function ($query, $cityId) {
                return $query->where('city_code', $cityId);
            })
            ->when($research, function ($query, $research) {
                return $query->where(function($q) use ($research) {
                    $q->where('title', 'like', '%' . $research . '%')
                    ->orWhere('subtitle', 'like', '%' . $research . '%')
                    ->orWhere('code', 'like', '%' . $research . '%')
                    ->orWhere('address', 'like', '%' . $research . '%')
                    ->orWhereHas('category', function ($qc) use ($research) {
                        $qc->where('name', 'like', '%' . $research . '%');
                    })
                    ->orWhereHas('city', function ($qc) use ($research) {
                        $qc->where('city_name', 'like', '%' . $research . '%');
                    });
                });
            })
            ->orderBy('id', 'DESC')
            ->paginate(24)
            ->withQueryString();
            return view('theme.frontoffice.pages.consulta-de-inmuebles.index', [
                'searchs' => $searchs,
                'cmi' => $cmi,
                'products' => $products,
                'properties' => $properties,
                'sale_properties' => $sale_properties,
                'renta_properties' => $renta_properties,
                'users' => $users,
                'agencies' => $agencies,
                'services' => $services,
                'posts' => $posts,
                'countries' => $countries,
                'states' => $states,
                'cities' => $cities,
                'neighborhoods' => $neighborhoods,
                'categories' => $categories,
                'status' => $status,
                'stratums' => $stratums,
                'conditions' => $conditions,
                'zones' => $zones,
                'recentProperties' => $recentProperties,
                'recentPosts' => $recentPosts,
                'featuredProperties' => $featuredProperties
            ]);
    }

    public function index(Request $request, Banner $banner, Property $property, Index $index)
    {
        $cardRelations = $this->propertyCardRelations();
        $lookups = $this->cachedPublicLookups();

        // Una sola consulta con eager loading en lugar de 5 consultas repetidas a properties
        $allProperties = Property::with($cardRelations)
            ->where('active', 'Si')
            ->orderBy('created_at', 'DESC')
            ->get();

        $saleIds = Property::saleStatusIds();
        $rentalIds = Property::rentalStatusIds();
        $sale_properties = $allProperties->whereIn('status_id', $saleIds)->values();
        $renta_properties = $allProperties->whereIn('status_id', $rentalIds)->values();
        $recentProperties = $allProperties->take(3)->values();

        $featuredPool = $allProperties->where('featured', 'Si')->values();
        $featuredProperties = ($featuredPool->isNotEmpty() ? $featuredPool : $allProperties)
            ->shuffle()
            ->take(6)
            ->values();

        $banners = $lookups['banners']->shuffle()->values();

        return view('theme.frontoffice.pages.index.index', [
            'cmi' => $lookups['cmi'],
            'type_banners' => collect(),
            'banners' => $banners,
            'products' => collect(),
            'properties' => $allProperties,
            'sale_properties' => $sale_properties,
            'renta_properties' => $renta_properties,
            'users' => collect(),
            'glossaries' => collect(),
            'agencies' => collect(),
            'services' => collect(),
            'posts' => collect(),
            'countries' => collect(),
            'states' => $lookups['states'],
            'cities' => $lookups['cities'],
            'neighborhoods' => collect(),
            'categories' => $lookups['categories'],
            'conditions' => collect(),
            'status' => $lookups['status'],
            'stratums' => $lookups['stratums'],
            'zones' => collect(),
            'recentProperties' => $recentProperties,
            'recentPosts' => $lookups['recentPosts'],
            'featuredProperties' => $featuredProperties,
        ]);
    }

    public function index_sales_properties(Property $property, Index $index)
    {
        $cardRelations = $this->propertyCardRelations();
        $lookups = $this->cachedPublicLookups();

        $properties = Property::with($cardRelations)
            ->where('active', 'Si')
            ->orderBy('created_at', 'DESC')
            ->get();

        $saleIds = Property::saleStatusIds();
        $rentalIds = Property::rentalStatusIds();
        $sale_properties = $properties->whereIn('status_id', $saleIds)->values();
        $renta_properties = $properties->whereIn('status_id', $rentalIds)->values();
        $recentProperties = $properties->take(3)->values();

        $featuredPool = $properties->where('featured', 'Si')->values();
        $featuredProperties = ($featuredPool->isNotEmpty() ? $featuredPool : $properties)
            ->shuffle()
            ->take(5)
            ->values();

        return view('theme.frontoffice.pages.inmuebles-en-venta.index', [
            'cmi' => $lookups['cmi'],
            'properties' => $properties,
            'sale_properties' => $sale_properties,
            'renta_properties' => $renta_properties,
            'users' => collect(),
            'agencies' => collect(),
            'services' => collect(),
            'posts' => collect(),
            'countries' => collect(),
            'states' => $lookups['states'],
            'cities' => $lookups['cities'],
            'neighborhoods' => collect(),
            'categories' => $lookups['categories'],
            'status' => $lookups['status'],
            'conditions' => collect(),
            'stratums' => $lookups['stratums'],
            'zones' => collect(),
            'recentProperties' => $recentProperties,
            'recentPosts' => $lookups['recentPosts'],
            'featuredProperties' => $featuredProperties,
        ]);
    }

    public function index_rental_properties(Property $property, Index $index)
    {
        $cardRelations = $this->propertyCardRelations();
        $lookups = $this->cachedPublicLookups();

        $properties = Property::with($cardRelations)
            ->where('active', 'Si')
            ->orderBy('created_at', 'DESC')
            ->get();

        $saleIds = Property::saleStatusIds();
        $rentalIds = Property::rentalStatusIds();
        $sale_properties = $properties->whereIn('status_id', $saleIds)->values();
        $renta_properties = $properties->whereIn('status_id', $rentalIds)->values();
        $recentProperties = $properties->take(3)->values();

        $featuredPool = $properties->where('featured', 'Si')->values();
        $featuredProperties = ($featuredPool->isNotEmpty() ? $featuredPool : $properties)
            ->shuffle()
            ->take(5)
            ->values();

        return view('theme.frontoffice.pages.inmuebles-en-arriendo.index', [
            'cmi' => $lookups['cmi'],
            'properties' => $properties,
            'sale_properties' => $sale_properties,
            'renta_properties' => $renta_properties,
            'users' => collect(),
            'agencies' => collect(),
            'services' => collect(),
            'posts' => collect(),
            'countries' => collect(),
            'states' => $lookups['states'],
            'cities' => $lookups['cities'],
            'neighborhoods' => collect(),
            'categories' => $lookups['categories'],
            'status' => $lookups['status'],
            'conditions' => collect(),
            'stratums' => $lookups['stratums'],
            'zones' => collect(),
            'recentProperties' => $recentProperties,
            'recentPosts' => $lookups['recentPosts'],
            'featuredProperties' => $featuredProperties,
        ]);
    }

    public function index_news_products(Product $product, Property $property, Index $index)
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $sale_properties = Property::where('active', 'Si')
        ->forSale()
        ->orderBy('created_at', 'ASC')
        ->get();
        $renta_properties = Property::where('active', 'Si')
        ->forRental()
        ->orderBy('created_at', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $posts = Post::where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.enseres-nuevos.index', [
            'cmi' => $cmi,
            'properties' => $properties,
            'sale_properties' => $sale_properties,
            'renta_properties' => $renta_properties,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'posts' => $posts,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function index_olds_products(Product $product, Property $property, Index $index)
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $sale_properties = Property::where('active', 'Si')
        ->forSale()
        ->orderBy('created_at', 'ASC')
        ->get();
        $renta_properties = Property::where('active', 'Si')
        ->forRental()
        ->orderBy('created_at', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $posts = Post::where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.enseres-usados.index', [
            'cmi' => $cmi,
            'properties' => $properties,
            'sale_properties' => $sale_properties,
            'renta_properties' => $renta_properties,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'posts' => $posts,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function create(Property $property, Index $index)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $this->authorize('create', $index);
        return view('theme.frontoffice.pages.detalle-de-inmueble.show');
    }

    public function detail(Property $property)
    {
        $propertyDetails = PropertyDetails::where('property_details.active', 'Si')
        ->where('property_details.property_id', $property->id)
        ->get();
        $internal_attributes = InternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $external_attributes = ExternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $industry_attributes = IndustryAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $entities = Entity::where('active', 'Si')
        ->with(['type_entity', 'city', 'state', 'neighborhood'])
        ->orderBy('name', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->take(3)
        ->get();
        $featuredProperties = Property::where('active', 'Si')
        ->where('featured', 'Si')
        ->inRandomOrder()
        ->take(5)
        ->get();
        $categoryProperties = Category::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $similarProperties = $this->fetchSimilarProperties($property, 8);
        $exclusiveProperties = Property::where('active', 'Si')
        ->orWhere('exclusive', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $furnishedProperties = Property::where('active', 'Si')
        ->orWhere('furnished', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $negotiableProperties = Property::where('active', 'Si')
        ->orWhere('negotiable', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('fullname', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->where('id', 1)
        ->first();
        $inmueble = Property::where('id', $property->id)
        ->where('active', 'Si')
        ->firstOrFail();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.detalle-de-inmueble.show', [
            'inmueble' => $property,
            'propertyDetails' => $propertyDetails,
            'internal_attributes' => $internal_attributes,
            'external_attributes' => $external_attributes,
            'industry_attributes' => $industry_attributes,
            'entities' => $entities,
            'recentProperties' => $recentProperties,
            'similarProperties' => $similarProperties,
            'featuredProperties' => $featuredProperties,
            'exclusiveProperties' => $exclusiveProperties,
            'furnishedProperties' => $furnishedProperties,
            'negotiableProperties' => $negotiableProperties,
            'categoryProperties' => $categoryProperties,
            'agencies' => $agencies,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'conditions' => $conditions,
            'stratums' => $stratums,
            'zones' => $zones,
            'users' => $users,
            'cmi' => $cmi
        ]);
    }

    public function show($index = null)
    {
        if ($index !== null && Auth::check()) {
            return app(BackofficeIndexController::class)->show($index);
        }
        return redirect()->route('frontoffice.index');
    }

    public function show_property(Property $property, Post $post, Product $product, Service $service, Index $index, Request $request)
    {
        // Try to fetch GA4 views if credentials exist, otherwise increment locally
        try {
            $credentialsPath = storage_path('app/analytics/credentials.json');
            if (file_exists($credentialsPath)) {
                $gaViews = \Cache::remember('ga_views_' . $property->id, 43200, function () use ($property) {
                    $gaService = new \App\Services\GoogleAnalyticsService();
                    // Usar starts_with o algo similar si es necesario, pero getPageViews ahora devolverá el valor
                    return $gaService->getPageViews('/detalle-de-inmueble/' . $property->slug);
                });
                
                // Siempre sobreescribir el contador con el real de GA4, aunque sea 0, para limpiar el número "aleatorio" viejo
                $property->views = $gaViews;
                $property->save();
            }
        } catch (\Throwable $e) {
            // Silently ignore GA4 errors and use existing DB count
        }

        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $myProperties = Property::whereIn('agent_id', [$property->agent_id])
            ->where('active', 'Si')
            ->orderBy('id', 'DESC')
            ->get();
        $propertyDetails = PropertyDetails::where('property_details.active', 'Si')
        ->where('property_details.property_id', $property->id)
        ->get();
        $internal_attributes = InternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $external_attributes = ExternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $industry_attributes = IndustryAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $entities = Entity::where('active', 'Si')
        ->with(['type_entity', 'city', 'state', 'neighborhood'])
        ->orderBy('name', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->take(3)
        ->get();
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->take(3)
        ->get();
        $featuredProperties = Property::where('active', 'Si')
        ->where('featured', 'Si')
        ->inRandomOrder()
        ->take(5)
        ->get();
        $categoryProperties = Category::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $similarProperties = $this->fetchSimilarProperties($property, 8);
        $exclusiveProperties = Property::where('active', 'Si')
        ->orWhere('exclusive', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $furnishedProperties = Property::where('active', 'Si')
        ->orWhere('furnished', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $negotiableProperties = Property::where('active', 'Si')
        ->orWhere('negotiable', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('fullname', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->where('id', 1)
        ->first();
        $inmueble = Property::where('id', $property->id)
        ->where('active', 'Si')
        ->first();
        $producto = Product::where('id', $product->id)
        ->where('active', 'Si')
        ->first();
        $agente = Property::whereIn('agent_id', [$property->agent_id])
        ->where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->first();
        $index = $index->store($request);
        return view('theme.frontoffice.pages.detalle-de-inmueble.show', [
            'inmueble' => $property,
            'producto' => $product,
            'agente' => optional($property->agent)->id,
            'myProperties' => $myProperties,
            'propertyDetails' => $propertyDetails,
            'internal_attributes' => $internal_attributes,
            'external_attributes' => $external_attributes,
            'industry_attributes' => $industry_attributes,
            'entities' => $entities,
            'recentPosts' => $recentPosts,
            'recentProperties' => $recentProperties,
            'similarProperties' => $similarProperties,
            'featuredProperties' => $featuredProperties,
            'exclusiveProperties' => $exclusiveProperties,
            'furnishedProperties' => $furnishedProperties,
            'negotiableProperties' => $negotiableProperties,
            'categoryProperties' => $categoryProperties,
            'agencies' => $agencies,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'conditions' => $conditions,
            'stratums' => $stratums,
            'zones' => $zones,
            'users' => $users,
            'cmi' => $cmi
        ]);
    }

    public function show_post(Post $post, Index $index, Property $property, Agency $cmi)
    {
        try {
            $credentialsPath = storage_path('app/analytics/credentials.json');
            if (file_exists($credentialsPath)) {
                $gaViews = \Cache::remember('ga_views_post_' . $post->id, 43200, function () use ($post) {
                    $gaService = new \App\Services\GoogleAnalyticsService();
                    return $gaService->getPageViews('/detalle-de-noticia/' . $post->slug);
                });
                
                $post->views = $gaViews;
                $post->save();
            }
        } catch (\Throwable $e) {
            // Silently ignore GA4 errors and use existing DB count
        }

        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $myProperties = Post::whereIn('author_id', [$post->author->id])
            ->where('active', 'Si')
            ->orderBy('id', 'DESC')
            ->get();
        $internal_attributes = InternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $external_attributes = ExternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $industry_attributes = IndustryAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $entities = Entity::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(5);
        $categoryProperties = Category::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $similarProperties = Property::select('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->where('category_id', '=', $property->category_id)
        ->orWhereIn('status_id', $property->compatibleStatusIds())
        ->orWhere('country_code', '=', $property->country_code)
        ->orWhere('state_code', '=', $property->state_code)
        ->orWhere('city_code', '=', $property->city_code)
        ->orWhere('active', 'Si')
        ->groupBy('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(6);
        $exclusiveProperties = Property::where('active', 'Si')
        ->orWhere('exclusive', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $furnishedProperties = Property::where('active', 'Si')
        ->orWhere('furnished', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $negotiableProperties = Property::where('active', 'Si')
        ->orWhere('negotiable', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('fullname', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $inmueble = Property::where('id', ".$property.")
        ->orWhere('active', 'Si')
        ->first();
        $noticia = Post::where('id', ".$post.")
        ->orWhere('active', 'Si')
        ->firstOrFail();
        $categoriesposts = CategoryPost::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $agente = Property::whereIn('agent_id', [$property->agent_id])
        ->where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->first();
        return view('theme.frontoffice.pages.detalle-de-noticia.show', [
            'noticia' => $post,
            'categoriesposts' => $categoriesposts,
            'inmueble' => $property,
            'agente' => $property->agent->id,
            'myProperties' => $myProperties,
            'internal_attributes' => $internal_attributes,
            'external_attributes' => $external_attributes,
            'industry_attributes' => $industry_attributes,
            'entities' => $entities,
            'recentProperties' => $recentProperties,
            'similarProperties' => $similarProperties,
            'featuredProperties' => $featuredProperties,
            'exclusiveProperties' => $exclusiveProperties,
            'furnishedProperties' => $furnishedProperties,
            'negotiableProperties' => $negotiableProperties,
            'categoryProperties' => $categoryProperties,
            'agencies' => $agencies,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'conditions' => $conditions,
            'stratums' => $stratums,
            'zones' => $zones,
            'users' => $users,
            'cmi' => $cmi
        ]);
    }

    public function show_service(Service $service, Index $index, Property $property, Agency $cmi)
    {
        Service::ensureSchemaReady();
        $service->loadMissing(['type_service', 'type_period']);
        try {
            $credentialsPath = storage_path('app/analytics/credentials.json');
            if (file_exists($credentialsPath)) {
                $gaViews = \Cache::remember('ga_views_service_' . $service->id, 43200, function () use ($service) {
                    $gaService = new \App\Services\GoogleAnalyticsService();
                    return $gaService->getPageViews('/detalle-de-servicio/' . $service->slug);
                });
                
                $service->views = $gaViews;
                $service->save();
            }
        } catch (\Throwable $e) {
            // Silently ignore GA4 errors and use existing DB count
        }

        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $internal_attributes = InternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $external_attributes = ExternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $industry_attributes = IndustryAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $entities = Entity::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(5);
        $categoryProperties = Category::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $similarProperties = Property::select('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->where('category_id', '=', $property->category_id)
        ->orWhereIn('status_id', $property->compatibleStatusIds())
        ->orWhere('country_code', '=', $property->country_code)
        ->orWhere('state_code', '=', $property->state_code)
        ->orWhere('city_code', '=', $property->city_code)
        ->orWhere('active', 'Si')
        ->groupBy('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(6);
        $exclusiveProperties = Property::where('active', 'Si')
        ->orWhere('exclusive', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $furnishedProperties = Property::where('active', 'Si')
        ->orWhere('furnished', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $negotiableProperties = Property::where('active', 'Si')
        ->orWhere('negotiable', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('fullname', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $inmueble = Property::where('id', ".$property.")
        ->orWhere('active', 'Si')
        ->first();
        $servicio = Service::where('id', ".$service.")
        ->orWhere('active', 'Si')
        ->firstOrFail();
        $categoriesservices = TypeService::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $relatedServices = Service::with(['type_service', 'type_period'])
        ->where('active', 'Si')
        ->where('id', '!=', $service->id)
        ->orderBy('name', 'ASC')
        ->take(6)
        ->get();
        $agente = Property::whereIn('agent_id', [$property->agent->id])
        ->where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->first();
        return view('theme.frontoffice.pages.detalle-de-servicio.show', [
            'servicio' => $service,
            'relatedServices' => $relatedServices,
            'categoriesservices' => $categoriesservices,
            'inmueble' => $property,
            'agente' => $property->agent->id,
            'internal_attributes' => $internal_attributes,
            'external_attributes' => $external_attributes,
            'industry_attributes' => $industry_attributes,
            'entities' => $entities,
            'recentProperties' => $recentProperties,
            'similarProperties' => $similarProperties,
            'featuredProperties' => $featuredProperties,
            'exclusiveProperties' => $exclusiveProperties,
            'furnishedProperties' => $furnishedProperties,
            'negotiableProperties' => $negotiableProperties,
            'categoryProperties' => $categoryProperties,
            'agencies' => $agencies,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'conditions' => $conditions,
            'stratums' => $stratums,
            'zones' => $zones,
            'users' => $users,
            'cmi' => $cmi
        ]);
    }

    /**
     * Resuelve un agente por slug (insensible a mayúsculas), ID numérico o slug derivado del nombre completo.
     */
    protected function resolvePublicAgent($identifier): User
    {
        if ($identifier instanceof User && $identifier->exists) {
            return $identifier;
        }

        $raw = trim((string) $identifier);
        if ($raw === '') {
            abort(404);
        }

        $lower = mb_strtolower($raw, 'UTF-8');

        $agente = User::whereRaw('LOWER(slug) = ?', [$lower])->first();

        if (!$agente && ctype_digit($raw)) {
            $agente = User::where('id', (int) $raw)->first();
        }

        if (!$agente) {
            $agente = User::where(function ($q) {
                $q->where('active', 'Si')->orWhereNull('active');
            })->get()->first(function ($u) use ($lower) {
                $byFullname = \Illuminate\Support\Str::slug((string) ($u->fullname ?: trim($u->name . ' ' . $u->last_name)), '-');
                $byNames = \Illuminate\Support\Str::slug(trim(($u->name ?? '') . ' ' . ($u->last_name ?? '')), '-');
                return $byFullname === $lower || $byNames === $lower;
            });
        }

        if (!$agente) {
            // Si corresponde a un usuario eliminado/inactivo, delegar inteligentemente al usuario de autoridad principal (ID #1)
            $deletedCandidate = User::withTrashed()
                ->where('slug', $raw)
                ->when(ctype_digit($raw), fn ($q) => $q->orWhere('id', (int) $raw))
                ->first();
            if ($deletedCandidate && ($deletedCandidate->trashed() || $deletedCandidate->active !== 'Si')) {
                $primaryAuth = \App\Services\UserAuthorityTransferService::resolveDefaultAuthorityUser();
                if ($primaryAuth) {
                    return $primaryAuth;
                }
            }
            abort(404);
        }

        return $agente;
    }

    public function show_agent($agent)
    {
        $agente = $this->resolvePublicAgent($agent);

        $agentId = (int) $agente->id;
        $agentProperties = Property::where(function ($q) use ($agentId) {
                $q->where('agent_id', $agentId);
                if (\Illuminate\Support\Facades\Schema::hasColumn('properties', 'agents_ids')) {
                    $q->orWhere('agents_ids', 'LIKE', '[' . $agentId . ']')
                      ->orWhere('agents_ids', 'LIKE', '[' . $agentId . ',%')
                      ->orWhere('agents_ids', 'LIKE', '%,' . $agentId . ',%')
                      ->orWhere('agents_ids', 'LIKE', '%,' . $agentId . ']')
                      ->orWhere('agents_ids', 'LIKE', '%"' . $agentId . '"%');
                }
            })
            ->where('active', 'Si')
            ->with(['status', 'category', 'city', 'state', 'country', 'neighborhoodByCode', 'type_area', 'currency'])
            ->orderBy('id', 'DESC')
            ->get();

        $recentProperties = Property::where('active', 'Si')
            ->orderBy('created_at', 'DESC')
            ->take(3)
            ->get();

        $featuredProperties = Property::where('active', 'Si')
            ->where('featured', 'Si')
            ->inRandomOrder()
            ->take(5)
            ->get();

        $similarProperties = Property::select('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'neighborhood_code', 'total_area', 'type_area_id', 'currency_id', 'sale_price', 'rental_price', 'swap_price')
            ->with(['status', 'category', 'city', 'state', 'neighborhoodByCode', 'type_area', 'currency'])
            ->where('active', 'Si')
            ->inRandomOrder()
            ->take(5)
            ->get();

        $countries = Country::where('active', 'Si')->orderBy('country_name', 'ASC')->get();
        $states = State::where('active', 'Si')->orderBy('state_name', 'ASC')->get();
        $cities = collect();
        $categories = Category::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $status = Status::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $conditions = Condition::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $stratums = Stratum::where('active', 'Si')->orderBy('id', 'ASC')->get();
        $zones = Zone::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $cmi = Agency::where('active', 'Si')->orWhere('id', 1)->first();

        return view('theme.frontoffice.pages.detalle-de-agente.show', [
            'agente' => $agente,
            'inmueble' => $agentProperties->first(),
            'inmuebles' => $agentProperties,
            'myProperties' => $agentProperties,
            'recentProperties' => $recentProperties,
            'similarProperties' => $similarProperties,
            'featuredProperties' => $featuredProperties,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'categories' => $categories,
            'status' => $status,
            'conditions' => $conditions,
            'stratums' => $stratums,
            'zones' => $zones,
            'cmi' => $cmi,
        ]);
    }

    public function show_product(Product $product, Service $service, Index $index, Property $property, Agency $cmi)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $internal_attributes = InternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $external_attributes = ExternalAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $industry_attributes = IndustryAttribute::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $entities = Entity::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(5);
        $categoryProperties = Category::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get();
        $similarProperties = Property::select('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->where('category_id', '=', $property->category_id)
        ->orWhereIn('status_id', $property->compatibleStatusIds())
        ->orWhere('country_code', '=', $property->country_code)
        ->orWhere('state_code', '=', $property->state_code)
        ->orWhere('city_code', '=', $property->city_code)
        ->orWhere('active', 'Si')
        ->groupBy('id', 'slug', 'code', 'floors', 'bedrooms', 'bathrooms', 'garages', 'status_id', 'title', 'category_id', 'main_photo', 'country_code', 'state_code', 'city_code', 'sale_price', 'rental_price', 'swap_price')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(6);
        $exclusiveProperties = Property::where('active', 'Si')
        ->orWhere('exclusive', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $furnishedProperties = Property::where('active', 'Si')
        ->orWhere('furnished', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $negotiableProperties = Property::where('active', 'Si')
        ->orWhere('negotiable', 'Si')
        ->orderBy('created_at', 'DESC')
        ->get()
        ->take(5);
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $stratums = Stratum::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('fullname', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->where('id', 1)
        ->first();
        $inmueble = Property::where('id', ".$property.")
        ->where('active', 'Si')
        ->first();
        $servicio = Service::where('id', ".$service.")
        ->where('active', 'Si')
        ->firstOrFail();
        $producto = Product::where('id', ".$product.")
        ->where('active', 'Si')
        ->firstOrFail();
        $categoriesproducts = TypeProduct::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $agente = Property::whereIn('agent_id', [$property->agent->id])
        ->where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->first();
        return view('theme.frontoffice.pages.detalle-de-enser.show', [
            'servicio' => $service,
            'producto' => $product,
            'categoriesproducts' => $categoriesproducts,
            'inmueble' => $property,
            'agente' => $property->agent->id,
            'internal_attributes' => $internal_attributes,
            'external_attributes' => $external_attributes,
            'industry_attributes' => $industry_attributes,
            'entities' => $entities,
            'recentProperties' => $recentProperties,
            'similarProperties' => $similarProperties,
            'featuredProperties' => $featuredProperties,
            'exclusiveProperties' => $exclusiveProperties,
            'furnishedProperties' => $furnishedProperties,
            'negotiableProperties' => $negotiableProperties,
            'categoryProperties' => $categoryProperties,
            'agencies' => $agencies,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'conditions' => $conditions,
            'stratums' => $stratums,
            'zones' => $zones,
            'users' => $users,
            'cmi' => $cmi
        ]);
    }

    public function showagent($user)
    {
        return $this->show_agent($user);
    }



    public function blog()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $zones = Zone::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $conditions = Condition::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.blog.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'zones' => $zones,
            'conditions' => $conditions,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function aboutus()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.nosotros.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function faq()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $faqs = Faq::where('active', 'Si')
        ->orderBy('id', 'DESC')
        ->paginate(10);
        return view('theme.frontoffice.pages.preguntas-frecuentes.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'featuredProperties' => $featuredProperties,
            'faqs' => $faqs
        ]);
    }

    public function index_survey(Request $request)
    {
        // Corrige encuesta de prueba [sdsdsds] y alimenta automáticamente el catálogo de 102+ encuestas
        \App\Services\RealEstateSurveyCatalog::syncCatalog(false);
        \App\Models\Survey::seedRecommended(true);

        $q = trim((string) $request->input('q', ''));
        $tema = trim((string) $request->input('tema', ''));
        $validTemas = ['Inmobiliaria', 'Inmuebles', 'Avalúos', 'Propiedad Horizontal'];
        if (!in_array($tema, $validTemas, true)) {
            $tema = '';
        }

        $query = \App\Models\Survey::withCount(['questions', 'responses'])
            ->where('active', 'Si');

        if ($tema !== '') {
            $query->where(function ($sub) use ($tema) {
                $sub->where('description', 'like', '%Eje temático: ' . $tema . '%')
                    ->orWhere('name', 'like', '%' . $tema . '%');
            });
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', '%' . $q . '%')
                    ->orWhere('description', 'like', '%' . $q . '%');
            });
        }

        $surveys = $query->orderBy('id', 'DESC')
            ->paginate(12)
            ->appends($request->query());

        $totalActiveSurveys = \App\Models\Survey::where('active', 'Si')->count();
        $pillarCounts = [];
        foreach ($validTemas as $tName) {
            $pillarCounts[$tName] = \App\Models\Survey::where('active', 'Si')
                ->where(function ($sub) use ($tName) {
                    $sub->where('description', 'like', '%Eje temático: ' . $tName . '%')
                        ->orWhere('name', 'like', '%' . $tName . '%');
                })
                ->count();
        }

        $cmi = \App\Models\Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();

        $categories = Category::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $status = Status::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $conditions = Condition::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $stratums = Stratum::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $zones = Zone::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $countries = Country::where('active', 'Si')->orderBy('country_name', 'ASC')->get();
        $states = State::where('active', 'Si')->orderBy('state_name', 'ASC')->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }

        return view('theme.frontoffice.pages.encuestas.index', [
            'surveys' => $surveys,
            'totalActiveSurveys' => $totalActiveSurveys,
            'pillarCounts' => $pillarCounts,
            'selectedTema' => $tema,
            'searchQuery' => $q,
            'cmi' => $cmi,
            'categories' => $categories,
            'status' => $status,
            'conditions' => $conditions,
            'stratums' => $stratums,
            'zones' => $zones,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities
        ]);
    }

    public function faq_vote(Request $request, Faq $faq)
    {
        if ($request->type === 'yes') {
            $faq->useful_yes = $faq->useful_yes + 1;
        } elseif ($request->type === 'no') {
            $faq->useful_no = $faq->useful_no + 1;
        }
        $faq->save();
        return response()->json(['success' => true]);
    }

    public function glossary_vote(Request $request, Glossary $glossary)
    {
        if ($request->type === 'yes') {
            $glossary->useful_yes = $glossary->useful_yes + 1;
        } elseif ($request->type === 'no') {
            $glossary->useful_no = $glossary->useful_no + 1;
        }
        $glossary->save();
        return response()->json(['success' => true]);
    }

    public function glossary()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $glossaries = Glossary::select('glossaries.id', 'glossaries.slug', 'glossaries.name',
        'glossaries.description', 'glossaries.font', 'glossaries.link', 'glossaries.useful_yes', 'glossaries.useful_no', 'type_glossaries.name AS type_glossary')
        ->where('glossaries.active', 'Si')
        ->join('type_glossaries', 'glossaries.type_glossary_id', '=', 'type_glossaries.id')
        ->orderBy('glossaries.name', 'ASC')
        ->paginate(10);
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->where('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.glosario.index', [
            'cmi' => $cmi,
            'users' => $users,
            'glossaries' => $glossaries,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'featuredProperties' => $featuredProperties,
        ]);
    }

    public function paginate(Request $request)
    {
        $glossaries = Glossary::select('glossaries.id', 'glossaries.slug', 'glossaries.name',
        'glossaries.description', 'glossaries.font', 'glossaries.link', 'type_glossaries.name AS type_glossary')
        ->where('glossaries.active', 'Si')
        ->join('type_glossaries', 'glossaries.type_glossary_id', '=', 'type_glossaries.id')
        ->orderBy('glossaries.name', 'ASC')
        ->paginate(5);
        //$view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('glosario.partial.index', compact('glossaries'));
        //return response()->json($glossaries);
    }

    public function terms()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.terminos-y-condiciones.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function habeas()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.proteccion-de-datos.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function privacy()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.politicas-de-privacidad.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function services(Request $request)
    {
        Service::ensureSchemaReady();
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        Service::ensureSchemaReady();

        $allActiveServices = Service::with(['type_service'])
            ->where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get();
        $allServiceCategories = $allActiveServices
            ->map(function ($s) { return optional($s->type_service)->name; })
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $selectedCat = trim((string) $request->input('categoria', ''));
        $searchTerm = trim((string) $request->input('q', ''));

        $servicesQuery = Service::with(['type_service', 'type_period'])
            ->where('active', 'Si');

        if ($selectedCat !== '' && $selectedCat !== 'all') {
            $servicesQuery->whereHas('type_service', function ($q) use ($selectedCat) {
                $q->where('slug', $selectedCat)
                  ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($selectedCat, 'UTF-8')]);
            });
        }

        if ($searchTerm !== '') {
            $like = '%' . $searchTerm . '%';
            $servicesQuery->where(function ($q) use ($like) {
                $q->where('name', 'LIKE', $like)
                  ->orWhere('description', 'LIKE', $like)
                  ->orWhere('slug', 'LIKE', $like);
            });
        }

        $services = $servicesQuery
            ->orderBy('name', 'ASC')
            ->paginate(8)
            ->withQueryString();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.servicios.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'allServiceCategories' => $allServiceCategories,
            'totalActiveServices' => $allActiveServices->count(),
            'selectedCat' => $selectedCat,
            'searchTerm' => $searchTerm,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function posts(Request $request)
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $posts = Post::with(['author', 'category_post'])
        ->where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->paginate(8)
        ->withQueryString();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.noticias.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'posts' => $posts,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function detail_post()
    {
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $posts = Post::with(['author', 'category_post'])
        ->where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->paginate(8)
        ->withQueryString();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.noticias.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'posts' => $posts,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    /**
     * Endpoint JSON en tiempo real para comprobar cruces de agenda de visitas:
     * - Bloquea cruces (60 min) con visitas a OTROS inmuebles.
     * - Permite agendar a la misma hora si corresponde al MISMO inmueble.
     */
    public function checkVisitAvailability(Request $request, Property $property)
    {
        $date = (string) $request->query('date', '');
        $time = (string) $request->query('time', '');
        $result = \App\Services\VisitScheduleService::checkAvailability($property, $date, $time);
        if (!empty($result['available'])) {
            $result['calendar_url'] = \App\Services\VisitScheduleService::buildGoogleCalendarUrl(
                $property,
                (string) $result['date'],
                (string) $result['time']
            );
        }
        return response()->json($result);
    }

    /**
     * Endpoint JSON público para comprobar disponibilidad en citas de oficina, servicios, avalúos u otro lugar.
     */
    public function checkGeneralAvailability(Request $request)
    {
        $date = (string) $request->query('date', '');
        $time = (string) $request->query('time', '');
        $propertyId = (int) $request->query('property_id', 0);
        $serviceId = (int) $request->query('service_id', 0);
        $locationType = (string) $request->query('location_type', 'oficina');
        $locationAddress = trim((string) $request->query('location_address', ''));
        $customTitle = trim((string) $request->query('title', ''));

        $property = $propertyId > 0 ? Property::find($propertyId) : null;
        $service = $serviceId > 0 ? Service::find($serviceId) : null;

        $result = \App\Services\VisitScheduleService::checkGeneralAvailability($property, $date, $time);
        if (!empty($result['available'])) {
            if ($property) {
                $result['calendar_url'] = \App\Services\VisitScheduleService::buildGoogleCalendarUrl(
                    $property,
                    (string) $result['date'],
                    (string) $result['time']
                );
            } else {
                $loc = $locationAddress;
                if ($loc === '') {
                    $loc = ($locationType === 'virtual')
                        ? 'Reunión Virtual (Google Meet / Videollamada)'
                        : \App\Models\AgendaAppointment::defaultOfficeAddress();
                }
                $evTitle = $customTitle !== ''
                    ? $customTitle
                    : ($service ? ('Cita: ' . $service->name) : 'Cita en Consulta Mis Inmuebles S.A.S.');
                $result['calendar_url'] = \App\Services\VisitScheduleService::buildGeneralGoogleCalendarUrl(
                    $evTitle,
                    (string) $result['date'],
                    (string) $result['time'],
                    $loc,
                    $service
                );
            }
        }
        return response()->json($result);
    }

    public function store_agent(Request $request, Index $index, Property $inmueble)
    {
        $shield = \App\Services\FormSpamShield::inspect($request, 'agent', [
            'require_recaptcha' => true,
            'require_phone' => true,
            'require_message' => true,
        ]);
        if (!$shield['allowed']) {
            if ($shield['silent']) {
                alert()->html('¡Mensaje Enviado con Éxito!', '<p>Su mensaje ha sido enviado correctamente al agente.</p>', 'success')->autoClose(60000);
                return redirect()->back();
            }
            alert()->warning('Verificación requerida', $shield['user_message'])->autoClose(12000);
            return redirect()->back()->withInput();
        }

        // Validación estricta de disponibilidad de agenda en servidor (evita cruces con otros inmuebles; permite misma hora en el mismo inmueble)
        $targetProperty = ($inmueble && $inmueble->exists)
            ? $inmueble
            : Property::find((int) $request->input('property_id'));
        if (!$targetProperty && $request->route('property')) {
            $routeProp = $request->route('property');
            $targetProperty = $routeProp instanceof Property
                ? $routeProp
                : Property::where('slug', $routeProp)->orWhere('id', (int) $routeProp)->first();
        }
        $reqDate = trim((string) $request->input('date', ''));
        $reqTime = trim((string) $request->input('time', ''));
        $scheduleCheck = null;

        if ($targetProperty && $reqDate !== '' && $reqTime !== '') {
            $scheduleCheck = \App\Services\VisitScheduleService::checkAvailability($targetProperty, $reqDate, $reqTime);
            if (empty($scheduleCheck['available'])) {
                $sugLabels = array_map(fn($s) => $s['label'], array_slice($scheduleCheck['suggested_slots'] ?? [], 0, 5));
                $warnHtml = '<div style="text-align:left;font-size:14px;">'
                    . '<p style="margin-bottom:8px;">' . e($scheduleCheck['message']) . '</p>';
                if (!empty($sugLabels)) {
                    $warnHtml .= '<p style="margin:0;"><strong>Horarios disponibles para ese día:</strong> ' . e(implode(', ', $sugLabels)) . '.</p>';
                }
                $warnHtml .= '</div>';
                alert()->html('Horario no disponible', $warnHtml, 'warning')->autoClose(18000);
                return redirect()->back()->withInput();
            }
        }

        $request->merge(['address_ip' => $request->ip()]);

        // Resolver TODOS los agentes asociados al inmueble (agente principal + co-agentes en `agents_ids`)
        $propAgentsIds = \App\Models\AgendaAppointment::resolvePropertyAgentIds($targetProperty);
        $propAgentsUsers = \App\Models\AgendaAppointment::resolvePropertyAgents($targetProperty);
        if (empty($request->input('agent_id')) && !empty($propAgentsIds)) {
            $request->merge(['agent_id' => $propAgentsIds[0]]);
        }

        $index = $index->store($request);

        // Enviar correo a TODOS los agentes relacionados con el inmueble (principal en To, co-agentes en CC)
        $agentEmails = [];
        foreach ($propAgentsUsers as $agUser) {
            $em = trim((string) ($agUser->email ?? ''));
            if ($em !== '' && filter_var($em, FILTER_VALIDATE_EMAIL)) {
                $agentEmails[] = strtolower($em);
            }
        }
        $fallbackEmail = trim((string) (optional($index->agent)->email ?? ''));
        if ($fallbackEmail !== '' && filter_var($fallbackEmail, FILTER_VALIDATE_EMAIL)) {
            $agentEmails[] = strtolower($fallbackEmail);
        }
        $agentEmails = array_values(array_unique($agentEmails));

        $recipient = $agentEmails[0] ?? 'consultamisinmuebles@gmail.com';
        $ccRecipients = array_slice($agentEmails, 1);
        $mailPending = Mail::to($recipient);
        if (!empty($ccRecipients)) {
            $mailPending->cc($ccRecipients);
        }
        $mailPending->queue(new MensajeParaAgente($index));
        $index->save();

        // Registrar también en el Calendario Backend (`cmi_appointments`) asociando TODOS los agentes del inmueble
        try {
            $propObjSync = $targetProperty ?: $index->property;
            if ($index->date && $index->time) {
                \App\Models\AgendaAppointment::ensureSchemaReady();
                $normStart = \App\Services\VisitScheduleService::normalizeTime((string) $index->time) ?: '10:00';
                $endTime = \Carbon\Carbon::createFromFormat('H:i', $normStart)->addMinutes(60)->format('H:i');
                $apTitle = $propObjSync
                    ? ('Visita Cód. ' . $propObjSync->code . ' — ' . ucwords(strtolower((string) $index->name)))
                    : ('Visita Inmueble — ' . ucwords(strtolower((string) $index->name)));

                $resolvedPropAgentIds = \App\Models\AgendaAppointment::resolvePropertyAgentIds($propObjSync);
                $primaryAgentId = !empty($resolvedPropAgentIds)
                    ? $resolvedPropAgentIds[0]
                    : ($index->agent_id ?: ($propObjSync ? $propObjSync->agent_id : 1));
                $allAssociatedAgents = array_values(array_unique(array_filter(array_merge(
                    [(int) $primaryAgentId],
                    $resolvedPropAgentIds,
                    $index->agent_id ? [(int) $index->agent_id] : []
                ))));

                $apPayload = [
                    'code' => \App\Models\AgendaAppointment::generateCode(),
                    'title' => \Illuminate\Support\Str::limit($apTitle, 210),
                    'appointment_type' => 'visita_inmueble',
                    'location_type' => 'inmueble',
                    'location_address' => $propObjSync ? ($propObjSync->address ?: null) : null,
                    'appointment_date' => substr((string) $index->date, 0, 10),
                    'start_time' => $normStart,
                    'end_time' => $endTime,
                    'duration_minutes' => 60,
                    'status' => 'pendiente',
                    'priority' => 'alta',
                    'property_id' => $propObjSync ? $propObjSync->id : null,
                    'agent_id' => $primaryAgentId,
                    'attendees_ids' => $allAssociatedAgents,
                    'client_name' => ucwords(strtolower((string) $index->name)),
                    'client_phone' => (string) $index->phone,
                    'client_email' => (string) $index->email,
                    'source' => 'inmueble',
                    'index_id' => $index->id,
                    'notes' => (string) $index->message,
                    'created_by' => auth()->id() ?: 1,
                    'active' => 'Si',
                ];
                if (\Illuminate\Support\Facades\Schema::hasColumn('cmi_appointments', 'agent_ids')) {
                    $apPayload['agent_ids'] = $allAssociatedAgents;
                }
                $appointment = \App\Models\AgendaAppointment::create($apPayload);
                $appointment->load(['property', 'agent']);
                $appointment->dispatchInternalNotification('created', auth()->id() ?: 1);
            }
        } catch (\Throwable $e) {
            // No interrumpir flujo público si falla notificación/agenda secundaria
        }

        $propObj = $targetProperty ?: $index->property;
        $propTitle = e(optional($propObj)->title ?? '');
        $propAddress = e(optional($propObj)->address ?? '');
        $propNb = optional($propObj && method_exists($propObj, 'resolvedNeighborhood')
            ? $propObj->resolvedNeighborhood()
            : optional($propObj)->neighborhood)->neighborhood_name ?? '';
        $gcalLink = ($propObj && $index->date && $index->time)
            ? \App\Services\VisitScheduleService::buildGoogleCalendarUrl($propObj, (string) $index->date, (string) $index->time, (string) $index->email)
            : null;

        $html = '<div style="text-align:left; font-size:14px; margin-top:15px;">
            <p><strong>Nombres:</strong> '.e(ucwords(strtolower($index->name))).'</p>
            <p><strong>Celular:</strong> '.e($index->phone).'</p>
            <p><strong>Email:</strong> '.e($index->email).'</p>
            <p><strong>Inmueble:</strong> '.$propTitle.'</p>
            <p><strong>Dirección:</strong> '.$propAddress.($propNb !== '' ? ', '.e($propNb) : '').'</p>
            <p><strong>Mensaje:</strong> '.e($index->message).'</p>';
        if ($index->date && $index->time) {
            $html .= '<p><strong>Fecha:</strong> '.e($index->date).'</p>
                      <p><strong>Hora:</strong> '.e($index->time).'</p>';
            if (($scheduleCheck['status'] ?? '') === 'shared_same_property') {
                $html .= '<p style="color:#15803d;font-weight:700;">✓ Agendado en visita compartida a la misma hora para este inmueble.</p>';
            }
        }
        if ($gcalLink) {
            $html .= '<p style="margin-top:12px;"><a href="' . e($gcalLink) . '" target="_blank" rel="noopener" style="display:inline-block;padding:8px 14px;background:#1b5e20;color:#ffffff;border-radius:8px;text-decoration:none;font-weight:700;">📅 Abrir / Confirmar en Google Calendar</a></p>';
        }
        $html .= '<hr><p style="color:#d9534f; font-size:0.95em;"><strong>Nota importante:</strong><br>Cita sin confirmar 30 min o 1 hora antes no se atiende. Y esta cita debe ser agendada con 24 horas de anticipación.</p></div>';

        alert()->html('¡Mensaje Enviado con Éxito!', $html, 'success')->autoClose(60000);
        return redirect()->back();
    }

    public function store_service(Request $request, Index $index, Property $inmueble)
    {
        $shield = \App\Services\FormSpamShield::inspect($request, 'service', [
            'require_recaptcha' => true,
            'require_phone' => true,
            'require_message' => true,
        ]);
        if (!$shield['allowed']) {
            if ($shield['silent']) {
                alert()->success('Éxito','Hola '.ucwords(strtolower((string) $request->name)).'!, tu mensaje se ha enviado con éxito. Gracias por escribirnos!');
                return redirect()->back();
            }
            alert()->warning('Verificación requerida', $shield['user_message'])->autoClose(12000);
            return redirect()->back()->withInput();
        }

        $service = Service::find((int) $request->input('service_id'));
        $isAppraisal = \App\Support\AppraisalContact::isAppraisalService($service)
            || \App\Support\AppraisalContact::isAppraisalService($request->input('subject'));

        $reqDate = trim((string) $request->input('date', ''));
        $reqTime = trim((string) $request->input('time', ''));
        $locType = in_array($request->input('location_type'), ['oficina', 'otro_lugar', 'virtual', 'inmueble'], true)
            ? (string) $request->input('location_type')
            : ($isAppraisal ? 'otro_lugar' : 'oficina');
        $locAddress = trim((string) $request->input('location_address', ''));
        if ($locAddress === '') {
            $locAddress = ($locType === 'virtual')
                ? 'Reunión Virtual (Google Meet / Videollamada)'
                : \App\Models\AgendaAppointment::defaultOfficeAddress();
        }

        // Comprobar cruce de agenda si el visitante eligió fecha y hora para cita
        if ($reqDate !== '' && $reqTime !== '') {
            $scheduleCheck = \App\Services\VisitScheduleService::checkGeneralAvailability(null, $reqDate, $reqTime);
            if (empty($scheduleCheck['available'])) {
                $sugLabels = array_map(fn($s) => $s['label'], array_slice($scheduleCheck['suggested_slots'] ?? [], 0, 5));
                $warnHtml = '<div style="text-align:left;font-size:14px;"><p style="margin-bottom:8px;">' . e($scheduleCheck['message']) . '</p>';
                if (!empty($sugLabels)) {
                    $warnHtml .= '<p style="margin:0;"><strong>Horarios disponibles para ese día:</strong> ' . e(implode(', ', $sugLabels)) . '.</p>';
                }
                $warnHtml .= '</div>';
                alert()->html('Horario no disponible', $warnHtml, 'warning')->autoClose(18000);
                return redirect()->back()->withInput();
            }
        }

        $request->merge(['address_ip' => $request->ip()]);

        $index = $index->store($request);
        $mailTo = $isAppraisal ? \App\Support\AppraisalContact::EMAIL : 'consultamisinmuebles@gmail.com';
        Mail::to($mailTo)->queue(new MensajeParaAgencia($index));
        $index->save();

        // Sincronizar cita con el Calendario Backend + Notificación interna
        $gcalLink = null;
        if ($reqDate !== '' && $reqTime !== '') {
            try {
                \App\Models\AgendaAppointment::ensureSchemaReady();
                $normStart = \App\Services\VisitScheduleService::normalizeTime($reqTime) ?: '10:00';
                $endTime = \Carbon\Carbon::createFromFormat('H:i', $normStart)->addMinutes(60)->format('H:i');
                $appType = $isAppraisal
                    ? 'avaluo_inspeccion'
                    : ($locType === 'virtual' ? 'cita_virtual' : ($locType === 'otro_lugar' ? 'cita_otro_lugar' : 'cita_oficina'));
                $apTitle = ($service ? $service->name : 'Servicio Inmobiliario') . ' — ' . ucwords(strtolower((string) $index->name));

                $appointment = \App\Models\AgendaAppointment::create([
                    'code' => \App\Models\AgendaAppointment::generateCode(),
                    'title' => \Illuminate\Support\Str::limit($apTitle, 210),
                    'appointment_type' => $appType,
                    'location_type' => $locType,
                    'location_address' => $locAddress,
                    'appointment_date' => substr($reqDate, 0, 10),
                    'start_time' => $normStart,
                    'end_time' => $endTime,
                    'duration_minutes' => 60,
                    'status' => 'pendiente',
                    'priority' => $isAppraisal ? 'alta' : 'normal',
                    'service_id' => $service ? $service->id : null,
                    'agent_id' => 1,
                    'client_name' => ucwords(strtolower((string) $index->name)),
                    'client_phone' => (string) $index->phone,
                    'client_email' => (string) $index->email,
                    'source' => 'servicio',
                    'index_id' => $index->id,
                    'notes' => (string) $index->message,
                    'created_by' => auth()->id() ?: 1,
                    'active' => 'Si',
                ]);
                $appointment->load(['service', 'agent']);
                $appointment->dispatchInternalNotification('created', auth()->id() ?: 1);
                $gcalLink = $appointment->googleCalendarUrl();
            } catch (\Throwable $e) {
                $gcalLink = \App\Services\VisitScheduleService::buildGeneralGoogleCalendarUrl(
                    'Cita: ' . ($service ? $service->name : 'Servicio'),
                    $reqDate,
                    $reqTime,
                    $locAddress,
                    $service
                );
            }
        }

        $html = '<div style="text-align:left;font-size:14px;">'
            . '<p>Hola <strong>' . e(ucwords(strtolower($index->name))) . '</strong>, recibimos tu solicitud para <strong>' . e($service ? $service->name : 'nuestro servicio') . '</strong>.</p>';
        if ($reqDate !== '' && $reqTime !== '') {
            $html .= '<p><strong>Cita agendada:</strong> ' . e($reqDate) . ' a las ' . e($reqTime) . '<br><strong>Lugar:</strong> ' . e($locAddress) . '</p>';
        }
        if ($gcalLink) {
            $html .= '<p><a href="' . e($gcalLink) . '" target="_blank" rel="noopener" style="display:inline-block;padding:8px 14px;background:#1b5e20;color:#ffffff;border-radius:8px;text-decoration:none;font-weight:700;">📅 Abrir / Confirmar en Google Calendar</a></p>';
        }
        if ($isAppraisal) {
            $waApp = \App\Support\AppraisalContact::whatsappUrl('Hola Avaluador Fernando Pérez, acabo de solicitar un Avalúo Certificado desde el portal web.');
            $html .= '<div style="margin-top:10px;padding:10px 12px;background:#faf5ff;border:1px solid #d8b4fe;border-radius:8px;font-size:13px;">'
                . '<strong>Atención Directa Avalúos Certificados R.A.A.:</strong><br>'
                . 'WhatsApp: <a href="' . e($waApp) . '" target="_blank" style="color:#15803d;font-weight:800;">' . \App\Support\AppraisalContact::WHATSAPP_DISPLAY . '</a> · '
                . 'Correo: <strong>' . \App\Support\AppraisalContact::EMAIL . '</strong><br>'
                . 'Web: <a href="' . \App\Support\AppraisalContact::WEBSITE_URL . '" target="_blank" style="color:#1d4ed8;font-weight:800;">' . \App\Support\AppraisalContact::WEBSITE_DISPLAY . '</a>'
                . '</div>';
        }
        $html .= '</div>';

        alert()->html('¡Solicitud Enviada con Éxito!', $html, 'success')->autoClose(45000);
        return redirect()->back();
    }

    public function index_contact(Request $request, Index $index, Contact $contact)
    {
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        $properties = Property::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $users = User::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $services = Service::where('active', 'Si')
        ->orderBy('id', 'ASC')
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $agencies = Agency::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $countries = Country::where('active', 'Si')
        ->orderBy('country_name', 'ASC')
        ->get();
        $states = State::where('active', 'Si')
        ->orderBy('state_name', 'ASC')
        ->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }
        $neighborhoods = Neighborhood::where('active', 'Si')
        ->orderBy('neighborhood_name', 'ASC')
        ->get();
        $categories = Category::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();
        $status = Status::where('active', 'Si')
        ->orderBy('name', 'ASC')
        ->get();

        // ELIMINADO: $index = $index->store($request); <-- Aquí estaba el error crítico

        return view('theme.frontoffice.pages.contactanos.index', [
            'cmi' => $cmi,
            'users' => $users,
            'agencies' => $agencies,
            'services' => $services,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'categories' => $categories,
            'status' => $status,
            'properties' => $properties,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'featuredProperties' => $featuredProperties
        ]);
    }

    public function store_contact(Request $request, Index $index, Contact $contact)
    {
        $shield = \App\Services\FormSpamShield::inspect($request, 'contact', [
            'require_slider' => true,
            'require_phone' => true,
            'require_message' => true,
        ]);
        if (!$shield['allowed']) {
            if ($shield['silent']) {
                alert()->html('¡Mensaje Enviado con Éxito!', '<p>Su mensaje ha sido enviado correctamente.</p>', 'success')->autoClose(60000);
                return redirect()->back();
            }
            alert()->warning('Verificación requerida', $shield['user_message'])->autoClose(12000);
            return redirect()->back()->withInput();
        }

        $service = Service::find((int) $request->input('service_id'));
        $isAppraisal = \App\Support\AppraisalContact::isAppraisalService($service)
            || \App\Support\AppraisalContact::isAppraisalService($request->input('subject'));

        $reqDate = trim((string) $request->input('date', ''));
        $reqTime = trim((string) $request->input('time', ''));
        $locType = in_array($request->input('location_type'), ['oficina', 'otro_lugar', 'virtual'], true)
            ? (string) $request->input('location_type')
            : 'oficina';
        $locAddress = trim((string) $request->input('location_address', ''));
        if ($locAddress === '') {
            $locAddress = ($locType === 'virtual')
                ? 'Reunión Virtual (Google Meet / Videollamada)'
                : \App\Models\AgendaAppointment::defaultOfficeAddress();
        }

        // Comprobar disponibilidad de agenda si el visitante eligió fecha y hora
        if ($reqDate !== '' && $reqTime !== '') {
            $scheduleCheck = \App\Services\VisitScheduleService::checkGeneralAvailability(null, $reqDate, $reqTime);
            if (empty($scheduleCheck['available'])) {
                $sugLabels = array_map(fn($s) => $s['label'], array_slice($scheduleCheck['suggested_slots'] ?? [], 0, 5));
                $warnHtml = '<div style="text-align:left;font-size:14px;"><p style="margin-bottom:8px;">' . e($scheduleCheck['message']) . '</p>';
                if (!empty($sugLabels)) {
                    $warnHtml .= '<p style="margin:0;"><strong>Horarios disponibles para ese día:</strong> ' . e(implode(', ', $sugLabels)) . '.</p>';
                }
                $warnHtml .= '</div>';
                alert()->html('Horario no disponible', $warnHtml, 'warning')->autoClose(18000);
                return redirect()->back()->withInput();
            }
        }

        // Nunca confiar en IP enviada por el navegador
        $request->merge(['address_ip' => $request->ip()]);

        $index = $index->store($request);
        // IMPORTANTE: Enviar SOLO a la agencia (o al correo oficial del avaluador si es Avalúo Certificado)
        $mailTo = $isAppraisal ? \App\Support\AppraisalContact::EMAIL : 'consultamisinmuebles@gmail.com';
        Mail::to($mailTo)->queue(new MensajeDeContacto($index));
        $index->save();

        // Sincronizar cita con el Calendario Backend + Notificación interna
        $gcalLink = null;
        if ($reqDate !== '' && $reqTime !== '') {
            try {
                \App\Models\AgendaAppointment::ensureSchemaReady();
                $normStart = \App\Services\VisitScheduleService::normalizeTime($reqTime) ?: '10:00';
                $endTime = \Carbon\Carbon::createFromFormat('H:i', $normStart)->addMinutes(60)->format('H:i');
                $appType = $isAppraisal
                    ? 'avaluo_inspeccion'
                    : ($locType === 'virtual' ? 'cita_virtual' : ($locType === 'otro_lugar' ? 'cita_otro_lugar' : 'cita_oficina'));
                $apTitle = ($service ? ($service->name . ' — ') : 'Cita Contacto — ') . ucwords(strtolower((string) $index->name));

                $appointment = \App\Models\AgendaAppointment::create([
                    'code' => \App\Models\AgendaAppointment::generateCode(),
                    'title' => \Illuminate\Support\Str::limit($apTitle, 210),
                    'appointment_type' => $appType,
                    'location_type' => $locType,
                    'location_address' => $locAddress,
                    'appointment_date' => substr($reqDate, 0, 10),
                    'start_time' => $normStart,
                    'end_time' => $endTime,
                    'duration_minutes' => 60,
                    'status' => 'pendiente',
                    'priority' => $isAppraisal ? 'alta' : 'normal',
                    'service_id' => $service ? $service->id : null,
                    'agent_id' => 1,
                    'client_name' => ucwords(strtolower((string) $index->name)),
                    'client_phone' => (string) $index->phone,
                    'client_email' => (string) $index->email,
                    'source' => 'contactanos',
                    'index_id' => $index->id,
                    'notes' => (string) $index->message,
                    'created_by' => auth()->id() ?: 1,
                    'active' => 'Si',
                ]);
                $appointment->load(['service', 'agent']);
                $appointment->dispatchInternalNotification('created', auth()->id() ?: 1);
                $gcalLink = $appointment->googleCalendarUrl();
            } catch (\Throwable $e) {
                $gcalLink = \App\Services\VisitScheduleService::buildGeneralGoogleCalendarUrl(
                    'Cita: ' . ($service ? $service->name : 'Consulta Mis Inmuebles'),
                    $reqDate,
                    $reqTime,
                    $locAddress,
                    $service
                );
            }
        }

        $html = '<div style="text-align:left;font-size:14px;">'
            . '<p>Hola <strong>' . e(ucwords(strtolower($index->name))) . '</strong>, tu mensaje se ha enviado con éxito. ¡Gracias por escribirnos!</p>';
        if ($reqDate !== '' && $reqTime !== '') {
            $html .= '<p><strong>Cita agendada:</strong> ' . e($reqDate) . ' a las ' . e($reqTime) . '<br><strong>Lugar:</strong> ' . e($locAddress) . '</p>';
        }
        if ($gcalLink) {
            $html .= '<p><a href="' . e($gcalLink) . '" target="_blank" rel="noopener" style="display:inline-block;padding:8px 14px;background:#1b5e20;color:#ffffff;border-radius:8px;text-decoration:none;font-weight:700;">📅 Abrir / Confirmar en Google Calendar</a></p>';
        }
        if ($isAppraisal) {
            $waApp = \App\Support\AppraisalContact::whatsappUrl('Hola Avaluador Fernando Pérez, acabo de enviar una solicitud de Avalúo Certificado desde Contáctanos.');
            $html .= '<div style="margin-top:10px;padding:10px 12px;background:#faf5ff;border:1px solid #d8b4fe;border-radius:8px;font-size:13px;">'
                . '<strong>Canal Directo Avalúos Certificados R.A.A.:</strong><br>'
                . 'WhatsApp: <a href="' . e($waApp) . '" target="_blank" style="color:#15803d;font-weight:800;">' . \App\Support\AppraisalContact::WHATSAPP_DISPLAY . '</a> · '
                . 'Correo: <strong>' . \App\Support\AppraisalContact::EMAIL . '</strong><br>'
                . 'Web: <a href="' . \App\Support\AppraisalContact::WEBSITE_URL . '" target="_blank" style="color:#1d4ed8;font-weight:800;">' . \App\Support\AppraisalContact::WEBSITE_DISPLAY . '</a>'
                . '</div>';
        }
        $html .= '</div>';

        alert()->html('¡Mensaje Enviado con Éxito!', $html, 'success')->autoClose(45000);
        return redirect()->back();
    }
    public function pqrsf()
    {
        $cmi = \App\Models\Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();

        $categories = Category::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $status = Status::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $conditions = Condition::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $stratums = Stratum::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $zones = Zone::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $countries = Country::where('active', 'Si')->orderBy('country_name', 'ASC')->get();
        $states = State::where('active', 'Si')->orderBy('state_name', 'ASC')->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }

        return view('theme.frontoffice.pages.atencion-al-cliente.index', compact('cmi', 'categories', 'status', 'conditions', 'stratums', 'zones', 'countries', 'states', 'cities'));
    }

    public function store_pqrsf(Request $request)
    {
        $shield = \App\Services\FormSpamShield::inspect($request, 'pqrsf', [
            'require_slider' => true,
            'require_phone' => false,
            'require_message' => true,
        ]);
        if (!$shield['allowed']) {
            if ($shield['silent']) {
                alert()->success('Éxito', 'Tu solicitud de PQRSF ha sido enviada con éxito. Pronto nos pondremos en contacto contigo.');
                return redirect()->back();
            }
            alert()->warning('Verificación requerida', $shield['user_message'])->autoClose(12000);
            return redirect()->back()->withInput();
        }

        $request->validate([
            'type' => 'required|in:Petición,Queja,Reclamo,Sugerencia,Felicitación',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        \App\Models\Pqrsf::ensureTableExists();

        $pqrsf = Pqrsf::create([
            'type' => $request->type,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'Pendiente',
        ]);

        alert()->success('Éxito','Hola '.ucwords(strtolower($pqrsf->name)).'!, tu solicitud de PQRSF ha sido enviada con éxito. Pronto nos pondremos en contacto contigo.');
        return redirect()->back();
    }

    public function featured()
    {
        $featuredProperties = Property::where('active', 'Si')
        ->orWhere('featured', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.inmuebles.destacados.index', [
            'featuredProperties' => $featuredProperties,
            'cmi' => $cmi
        ]);
    }

    public function properties()
    {
        $cardRelations = $this->propertyCardRelations();
        $lookups = $this->cachedPublicLookups();

        $properties = Property::with($cardRelations)
            ->where('active', 'Si')
            ->orderBy('created_at', 'DESC')
            ->get();

        $saleIds = Property::saleStatusIds();
        $rentalIds = Property::rentalStatusIds();
        $sale_properties = $properties->whereIn('status_id', $saleIds)->values();
        $renta_properties = $properties->whereIn('status_id', $rentalIds)->values();
        $recentProperties = $properties->take(3)->values();

        $featuredPool = $properties->where('featured', 'Si')->values();
        $featuredProperties = ($featuredPool->isNotEmpty() ? $featuredPool : $properties)
            ->shuffle()
            ->take(5)
            ->values();

        return view('theme.frontoffice.pages.inmuebles.index', [
            'properties' => $properties,
            'sale_properties' => $sale_properties,
            'renta_properties' => $renta_properties,
            'featuredProperties' => $featuredProperties,
            'recentProperties' => $recentProperties,
            'countries' => collect(),
            'states' => $lookups['states'],
            'cities' => $lookups['cities'],
            'categories' => $lookups['categories'],
            'status' => $lookups['status'],
            'conditions' => collect(),
            'stratums' => $lookups['stratums'],
            'zones' => collect(),
            'cmi' => $lookups['cmi'],
            'recentPosts' => $lookups['recentPosts'],
        ]);
    }

    public function products()
    {
        $products = Product::where('active', 'Si')
        ->orderBy(DB::raw('RAND()'))
        ->get();
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', '=', 1)
        ->first();
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view('theme.frontoffice.pages.enseres.index', [
            'products' => $products,
            'cmi' => $cmi,
            'recentPosts' => $recentPosts
        ]);
    }

    private function simulatorViewData(): array
    {
        return [
            'cmi' => Agency::where('active', 'Si')->orWhere('id', '=', 1)->first(),
            'services' => Service::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'recentPosts' => Post::where('active', 'Si')->orderBy('created_at', 'DESC')->take(3)->get(),
            'law' => config('colombia_real_estate'),
        ];
    }

    public function simulador_hipotecario()
    {
        return view('theme.frontoffice.pages.simuladores.hipotecario', $this->simulatorViewData());
    }

    public function simulador_leasing()
    {
        return view('theme.frontoffice.pages.simuladores.leasing', $this->simulatorViewData());
    }

    public function simulador_cartera()
    {
        return view('theme.frontoffice.pages.simuladores.cartera', $this->simulatorViewData());
    }

    public function simulador_gastos()
    {
        return view('theme.frontoffice.pages.simuladores.gastos', $this->simulatorViewData());
    }

    public function simulador_capacidad()
    {
        return view('theme.frontoffice.pages.simuladores.capacidad', $this->simulatorViewData());
    }

    public function simulador_ganancia()
    {
        return view('theme.frontoffice.pages.simuladores.ganancia', $this->simulatorViewData());
    }

    public function simulador_incremento_arriendo()
    {
        return view('theme.frontoffice.pages.simuladores.incremento-arriendo', $this->simulatorViewData());
    }

    public function simulador_canon_arriendo()
    {
        return view('theme.frontoffice.pages.simuladores.canon-arriendo', $this->simulatorViewData());
    }

    public function simulador_requisitos_arriendo()
    {
        return view('theme.frontoffice.pages.simuladores.requisitos-arriendo', $this->simulatorViewData());
    }

    public function simulador_rentabilidad()
    {
        return view('theme.frontoffice.pages.simuladores.rentabilidad', $this->simulatorViewData());
    }
    public function show_survey($slug)
    {
        $cmi = Agency::where('active', 'Si')->orWhere('id', '=', 1)->first();
        $services = Service::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $recentPosts = Post::where('active', 'Si')->orderBy('created_at', 'DESC')->get()->take(3);
        
        $categories = Category::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $status = Status::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $conditions = Condition::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $stratums = Stratum::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $zones = Zone::where('active', 'Si')->orderBy('name', 'ASC')->get();
        $countries = Country::where('active', 'Si')->orderBy('country_name', 'ASC')->get();
        $states = State::where('active', 'Si')->orderBy('state_name', 'ASC')->get();
        $selectedStateCode = trim((string) request('state_id'));
        $selectedCityCode = trim((string) request('city_id'));
        if ($selectedStateCode !== '') {
            $cities = City::where('state_code', $selectedStateCode)->orderBy('city_name', 'ASC')->get();
        } elseif ($selectedCityCode !== '') {
            $cities = City::where('city_code', $selectedCityCode)->orderBy('city_name', 'ASC')->get();
        } else {
            $cities = collect();
        }

        $survey = Survey::where('slug', $slug)->where('active', 'Si')->firstOrFail();
        $questions = $survey->questions()->orderBy('order', 'asc')->get();

        return view('theme.frontoffice.pages.survey.show', compact('cmi', 'services', 'recentPosts', 'survey', 'questions', 'categories', 'status', 'conditions', 'stratums', 'zones', 'countries', 'states', 'cities'));
    }

    public function store_survey_response(Request $request, $survey_id)
    {
        $survey = Survey::findOrFail($survey_id);

        $request->validate([
            'accepted' => 'required|in:Si,1,on,yes,true',
        ], [
            'accepted.required' => 'Debes autorizar el tratamiento de datos personales (Ley 1581 de 2012) para enviar tus respuestas.',
            'accepted.in' => 'Debes autorizar el tratamiento de datos personales (Ley 1581 de 2012) para enviar tus respuestas.',
        ]);

        $response = SurveyResponse::create([
            'survey_id' => $survey->id,
            'user_id' => Auth::check() ? Auth::id() : null,
            'ip_address' => $request->ip(),
        ]);

        $questions = $survey->questions;

        foreach ($questions as $question) {
            $answer = $request->input('question_' . $question->id);
            if (is_array($answer)) {
                $answer = implode(', ', $answer);
            }
            SurveyAnswer::create([
                'survey_response_id' => $response->id,
                'survey_question_id' => $question->id,
                'answer' => $answer
            ]);
        }

        alert()->success('Éxito', 'Tus respuestas han sido enviadas. ¡Gracias por participar!');
        return redirect()->back();
    }

    public function manual_ingresar_inmueble()
    {
        $cmi = Agency::where('active', 'Si')->orWhere('id', '=', 1)->first();

        return view('theme.frontoffice.pages.manuales.ingresar-inmueble', [
            'cmi' => $cmi,
        ]);
    }
}
