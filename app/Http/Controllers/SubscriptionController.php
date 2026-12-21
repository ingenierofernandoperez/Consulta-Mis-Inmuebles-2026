<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;

use App\Models\Glossary;
use App\Models\Faq;
use App\Models\Property;
use App\Models\Post;
use App\Models\Service;
use App\Models\Agency;
use App\Models\Index;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\MassSubscriptionEmail;
use Illuminate\Support\Facades\Mail;

class SubscriptionController extends Controller
{
    public function publicPage()
    {
        $cmi = Agency::where('active', 'Si')->orWhere('id', 1)->first();
        $recentProperties = Property::where('active', 'Si')
            ->orderBy('created_at', 'DESC')
            ->take(3)
            ->get();
        $recentPosts = Post::where('active', 'Si')
            ->orderBy('created_at', 'DESC')
            ->take(3)
            ->get();
        $totalActiveProperties = Property::where('active', 'Si')->count();
        $totalActiveServices = Service::where('active', 'Si')->count();

        return view('auth.subscribe', compact(
            'cmi',
            'recentProperties',
            'recentPosts',
            'totalActiveProperties',
            'totalActiveServices'
        ));
    }

    public function store(Request $request)
    {
        if (!auth()->check()) {
            $shield = \App\Services\FormSpamShield::inspect($request, 'subscription', [
                'require_message' => false,
                'require_phone' => false,
                'min_seconds' => 2,
            ]);
            if (!$shield['allowed']) {
                if ($request->ajax() || $request->expectsJson()) {
                    if ($shield['silent']) {
                        return response()->json(['success' => true, 'message' => '¡Gracias por suscribirte!']);
                    }
                    return response()->json(['success' => false, 'message' => $shield['user_message']], 422);
                }
                if ($shield['silent']) {
                    return redirect()->back()->with('success', '¡Gracias por suscribirte!');
                }
                return redirect()->back()->withErrors(['email' => $shield['user_message']])->withInput();
            }
        }

        $isPublicSubmission = !auth()->check() || $request->input('source') === 'public';

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:subscriptions,email',
            'active' => 'nullable|in:Si,No',
        ];
        if ($isPublicSubmission) {
            $rules['accepted'] = 'required|in:Si,1,on,yes,true';
        }

        $request->validate($rules, [
            'name.required' => 'Por favor ingresa tu nombre completo.',
            'email.required' => 'Por favor ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está suscrito a nuestras novedades inmobiliarias.',
            'accepted.required' => 'Debes autorizar el tratamiento de tus datos personales (Ley 1581 de 2012) para suscribirte.',
            'accepted.in' => 'Debes autorizar el tratamiento de tus datos personales (Ley 1581 de 2012) para suscribirte.',
        ]);

        Subscription::create([
            'name' => trim((string) $request->input('name')),
            'email' => trim((string) $request->input('email')),
            'active' => $request->input('active', 'Si') ?: 'Si',
        ]);

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => '¡Bienvenido(a)! Tu suscripción quedó activa. Pronto recibirás nuestras mejores oportunidades inmobiliarias.'
            ]);
        }

        if (!auth()->check() || $request->input('source') === 'public') {
            return redirect()->back()->with('success', '¡Bienvenido(a)! Tu suscripción quedó activa. Pronto recibirás nuestras mejores oportunidades inmobiliarias.');
        }

        return redirect()->route('backoffice.subscription.index')->with('success', 'Suscripción creada con éxito');
    }

    public function index()
    {
        $subscriptions = Subscription::withTrashed()->orderBy('created_at', 'DESC')->get();
        // Cargar los modelos activos para el modal
        $glossaries = Glossary::where('active', 'Si')->get();
        $faqs = Faq::where('active', 'Si')->get();
        $properties = Property::where('active', 'Si')->get();
        $posts = Post::where('active', 'Si')->get();
        $services = Service::where('active', 'Si')->get();

        return view('theme.backoffice.pages.subscription.index', compact('subscriptions', 'glossaries', 'faqs', 'properties', 'posts', 'services'));
    }

    public function create()
    {
        return view('theme.backoffice.pages.subscription.create');
    }

    public function edit(Subscription $subscription)
    {
        return view('theme.backoffice.pages.subscription.edit', compact('subscription'));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:subscriptions,email,' . $subscription->id,
            'active' => 'required|in:Si,No'
        ]);

        $subscription->update($request->all());

        return redirect()->route('backoffice.subscription.index')->with('success', 'Suscripción actualizada con éxito');
    }

    public function show(Subscription $subscription)
    {
        return view('theme.backoffice.pages.subscription.show', compact('subscription'));
    }

    public function restore($id)
    {
        $subscription = Subscription::withTrashed()->findOrFail($id);
        $subscription->restore();

        return redirect()->back()->with('success', 'Suscripción restaurada con éxito');
    }

    public function destroy($id)
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->delete();

        return redirect()->back()->with('success', 'Suscripción eliminada con éxito');
    }

    public function sendMassEmail(Request $request)
    {
        $type = $request->type;
        $sendToAll = $request->input('send_to_all') === 'yes';
        $ids = $request->input('ids', []); // Array of subscription IDs

        $contentData = null;
        $pdfPath = null;

        if ($type === 'glossary') {
            $contentData = Glossary::find($request->glossary_id);
        } elseif ($type === 'faq') {
            $contentData = Faq::find($request->faq_id);
        } elseif ($type === 'custom') {
            $contentData = [
                'title' => $request->custom_title,
                'message' => $request->custom_message
            ];
            
            if ($request->hasFile('custom_attachment')) {
                $file = $request->file('custom_attachment');
                $filename = 'custom_attach_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $tempPath = storage_path('app/public/' . $filename);
                $file->move(storage_path('app/public/'), $filename);
                
                $pdfPath = [
                    'path' => $tempPath,
                    'name' => $file->getClientOriginalName(),
                    'mime' => $file->getClientMimeType()
                ];
            }
        } elseif ($type === 'property') {
            $property = Property::find($request->property_id);
            $contentData = $property;

            // Generar PDF y guardarlo temporalmente
            $cmi = Agency::first();
            $index = Index::first();
            $user = null;
            $internal_attributes = \App\Models\InternalAttribute::all();
            $external_attributes = \App\Models\ExternalAttribute::all();
            $industry_attributes = \App\Models\IndustryAttribute::all();
            $entities = \App\Models\Entity::all();
            $pdf = Pdf::loadView('theme.frontoffice.pages.detalle-de-inmueble.inmueble', compact([
                'property', 'cmi', 'index', 'user',
                'internal_attributes', 'external_attributes', 'industry_attributes', 'entities',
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
            $pdfPath = storage_path('app/public/inmueble_' . $property->id . '.pdf');
            $pdf->save($pdfPath);

        } elseif ($type === 'post') {
            $contentData = Post::find($request->post_id);
        } elseif ($type === 'service') {
            $contentData = Service::find($request->service_id);
        }

        if (!$contentData) {
            return response()->json(['success' => false, 'message' => 'Contenido inválido.']);
        }

        if ($sendToAll) {
            $subscriptions = Subscription::where('active', 'Si')->get();
        } else {
            if (empty($ids)) {
                return response()->json(['success' => false, 'message' => 'No hay destinatarios seleccionados.']);
            }
            $subscriptions = Subscription::whereIn('id', $ids)->where('active', 'Si')->get();
        }

        if ($subscriptions->count() == 0) {
            return response()->json(['success' => false, 'message' => 'No se encontraron destinatarios activos.']);
        }

        // Configuración dinámica para un mailer específico
        $customMailer = [
            'transport' => 'smtp',
            'host' => 'smtp.hostinger.com',
            'port' => 465,
            'encryption' => 'ssl',
            'username' => 'suscripciones@consultamisinmuebles.com',
            'password' => 'I+S^L&!4a',
            'timeout' => null,
            'auth_mode' => null,
        ];
        \Illuminate\Support\Facades\Config::set('mail.mailers.suscripciones', $customMailer);
        \Illuminate\Support\Facades\Config::set('mail.from.address', 'suscripciones@consultamisinmuebles.com');
        \Illuminate\Support\Facades\Config::set('mail.from.name', 'Consulta Mis Inmuebles');

        $errores = [];

        foreach ($subscriptions as $sub) {
            try {
                // Forzar el uso del nuevo mailer 'suscripciones'
                Mail::mailer('suscripciones')->to($sub->email)->send(new MassSubscriptionEmail($sub->id, $sub->email, $sub->name, $type, $contentData, $pdfPath));
            } catch (\Exception $e) {
                // Log and capture the error to show in frontend
                \Illuminate\Support\Facades\Log::error("Failed to send email to {$sub->email}: " . $e->getMessage());
                $errores[] = $e->getMessage();
            }
        }

        // Limpiar el archivo temporal si se generó
        if ($pdfPath && is_string($pdfPath) && file_exists($pdfPath)) {
            unlink($pdfPath);
        } elseif ($pdfPath && is_array($pdfPath) && isset($pdfPath['path']) && file_exists($pdfPath['path'])) {
            unlink($pdfPath['path']);
        }

        if (count($errores) > 0) {
            return response()->json(['success' => false, 'message' => 'Hubo errores al enviar: ' . $errores[0]]);
        }

        return response()->json(['success' => true, 'message' => '¡Correos enviados con éxito a ' . $subscriptions->count() . ' destinatario(s)!']);
    }

    public function unsubscribe($id, $email)
    {
        $subscription = Subscription::where('id', $id)->where('email', $email)->first();
        if ($subscription) {
            $subscription->active = 'No';
            $subscription->save();
            return view('theme.frontoffice.pages.subscription.unsubscribed');
        }
        return redirect('/');
    }

    public function toggleActive($id)
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->active = $subscription->active === 'Si' ? 'No' : 'Si';
        $subscription->save();

        return response()->json([
            'success' => true,
            'active' => $subscription->active,
            'message' => 'Estado actualizado correctamente'
        ]);
    }
}
