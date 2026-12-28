<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\SystemNotification;
use App\Services\CourseCatalogService;
use App\Services\FormSpamShield;
use Illuminate\Http\Request;

class CourseFrontController extends Controller
{
    /**
     * Portal público de Cursos y Capacitaciones (Academia CMI).
     */
    public function index(Request $request)
    {
        CourseCatalogService::ensureSchemaReady();

        $query = Course::withCount(['activeEnrollments'])
            ->where('active', 'Si')
            ->where('status', '!=', 'borrador');

        $selectedCat = trim((string) $request->get('categoria', ''));
        $selectedModality = trim((string) $request->get('modalidad', ''));
        $selectedPrice = trim((string) $request->get('precio', ''));
        $search = trim((string) $request->get('q', ''));

        if ($selectedCat !== '' && isset(Course::CATEGORIES[$selectedCat])) {
            $query->where('category', $selectedCat);
        }
        if ($selectedModality !== '' && isset(Course::MODALITIES[$selectedModality])) {
            $query->where('modality', $selectedModality);
        }
        if ($selectedPrice === 'gratis') {
            $query->where(function ($q) {
                $q->where('price', '<=', 0)->orWhereNull('price');
            });
        } elseif ($selectedPrice === 'pago') {
            $query->where('price', '>', 0);
        }
        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('subtitle', 'like', $like)
                    ->orWhere('summary', 'like', $like)
                    ->orWhere('instructor_name', 'like', $like);
            });
        }

        $courses = $query->orderByDesc('featured')
            ->orderByRaw("CASE status WHEN 'publicado' THEN 1 WHEN 'proximamente' THEN 2 WHEN 'en_curso' THEN 3 ELSE 4 END")
            ->orderByDesc('id')
            ->paginate(9)
            ->appends($request->query());

        $totalActive = Course::where('active', 'Si')->where('status', '!=', 'borrador')->count();
        $totalFree = Course::where('active', 'Si')->where('status', '!=', 'borrador')->where('price', '<=', 0)->count();
        $cmi = Agency::where('active', 'Si')->orWhere('id', 1)->first();

        return view('theme.frontoffice.pages.cursos.index', [
            'courses' => $courses,
            'totalActive' => $totalActive,
            'totalFree' => $totalFree,
            'categories' => Course::CATEGORIES,
            'modalities' => Course::MODALITIES,
            'selectedCat' => $selectedCat,
            'selectedModality' => $selectedModality,
            'selectedPrice' => $selectedPrice,
            'search' => $search,
            'cmi' => $cmi,
        ]);
    }

    /**
     * Ficha pública de un curso/capacitación con temario completo y formulario de inscripción.
     */
    public function show(string $slug)
    {
        CourseCatalogService::ensureSchemaReady();

        $course = Course::withCount(['activeEnrollments'])
            ->where('slug', $slug)
            ->where('active', 'Si')
            ->firstOrFail();

        try {
            $course->increment('views');
        } catch (\Throwable $ignore) {}

        $relatedCourses = Course::withCount(['activeEnrollments'])
            ->where('active', 'Si')
            ->where('status', '!=', 'borrador')
            ->where('id', '!=', $course->id)
            ->orderByDesc('featured')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $cmi = Agency::where('active', 'Si')->orWhere('id', 1)->first();

        return view('theme.frontoffice.pages.cursos.show', [
            'course' => $course,
            'relatedCourses' => $relatedCourses,
            'cmi' => $cmi,
        ]);
    }

    /**
     * Procesa la inscripción pública en línea a un curso o capacitación (con Habeas Data Ley 1581/2012).
     */
    public function enroll(Request $request, string $slug)
    {
        CourseCatalogService::ensureSchemaReady();

        $course = Course::withCount(['activeEnrollments'])
            ->where('slug', $slug)
            ->where('active', 'Si')
            ->firstOrFail();

        if (class_exists(FormSpamShield::class)) {
            $shield = FormSpamShield::inspect($request, 'course_enroll_' . $course->id, [
                'name_field' => 'full_name',
                'require_message' => false,
                'require_phone' => true,
                'min_seconds' => 2,
            ]);
            if (empty($shield['allowed'])) {
                if (!empty($shield['silent'])) {
                    return redirect()->route('frontoffice.cursos.show', $course->slug)
                        ->with('course_enrolled', [
                            'code' => 'INS-' . date('Y') . '-0000',
                            'name' => trim((string) $request->input('full_name', 'Participante')),
                            'already' => false,
                        ]);
                }
                return redirect()->back()->withInput()->withErrors([
                    'spam' => $shield['user_message'] ?? 'No pudimos validar tu solicitud. Recarga la página e intenta de nuevo.',
                ]);
            }
        }

        if ($course->isFull()) {
            return redirect()->back()->withInput()->withErrors([
                'capacity' => 'Los cupos disponibles para esta cohorte están completos. Escríbenos por WhatsApp para lista prioritaria.',
            ]);
        }

        $data = $request->validate([
            'full_name' => 'required|string|min:3|max:180',
            'document_type' => 'nullable|in:C.C.,C.E.,NIT,Pasaporte',
            'document_number' => 'required|string|min:4|max:40',
            'email' => 'required|email|max:160',
            'phone' => 'required|string|min:7|max:40',
            'city' => 'nullable|string|max:100',
            'company_or_role' => 'nullable|string|max:160',
            'modality_choice' => 'nullable|string|max:40',
            'notes' => 'nullable|string|max:800',
            'accepted_habeas_data' => 'accepted',
        ], [
            'full_name.required' => 'Por favor ingresa tu nombre completo.',
            'document_number.required' => 'El número de documento es necesario para tu inscripción y certificado.',
            'email.required' => 'Ingresa un correo electrónico válido.',
            'phone.required' => 'Ingresa tu número de celular o WhatsApp.',
            'accepted_habeas_data.accepted' => 'Debes aceptar la Política de Tratamiento de Datos Personales (Ley 1581 de 2012) para inscribirte.',
        ]);

        // Evitar duplicado accidental del mismo correo en el mismo curso
        $existing = CourseEnrollment::where('course_id', $course->id)
            ->where('email', trim($data['email']))
            ->where('status', '!=', 'cancelado')
            ->first();

        if ($existing) {
            return redirect()->route('frontoffice.cursos.show', $course->slug)
                ->with('course_enrolled', [
                    'code' => $existing->enrollment_code,
                    'name' => $existing->full_name,
                    'already' => true,
                ]);
        }

        $isFree = $course->isFree();
        $enrollment = CourseEnrollment::create([
            'course_id' => $course->id,
            'user_id' => auth()->check() ? auth()->id() : null,
            'enrollment_code' => CourseEnrollment::nextEnrollmentCode(),
            'full_name' => trim($data['full_name']),
            'document_type' => $data['document_type'] ?: 'C.C.',
            'document_number' => trim($data['document_number']),
            'email' => trim($data['email']),
            'phone' => trim($data['phone']),
            'city' => trim((string) ($data['city'] ?? '')) ?: 'Ibagué',
            'company_or_role' => trim((string) ($data['company_or_role'] ?? '')) ?: null,
            'modality_choice' => trim((string) ($data['modality_choice'] ?? '')) ?: $course->modality,
            'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
            'accepted_habeas_data' => 'Si',
            'accepted_terms' => 'Si',
            'status' => $isFree ? 'confirmado' : 'pendiente',
            'payment_status' => $isFree ? 'no_aplica' : 'pendiente',
            'amount_paid' => 0,
            'source' => 'web_publico',
        ]);

        // Notificación interna en el panel para el equipo administrativo
        try {
            if (class_exists(SystemNotification::class) && method_exists(SystemNotification::class, 'notifyAdmins')) {
                SystemNotification::notifyAdmins(
                    'Nueva inscripción a curso: ' . $course->title,
                    $enrollment->full_name . ' (' . $enrollment->phone . ' · ' . $enrollment->email . ') se inscribió con código ' . $enrollment->enrollment_code . '.',
                    route('backoffice.cursos.show', $course->id),
                    'school'
                );
            }
        } catch (\Throwable $ignore) {}

        return redirect()->route('frontoffice.cursos.show', $course->slug)
            ->with('course_enrolled', [
                'code' => $enrollment->enrollment_code,
                'name' => $enrollment->full_name,
                'already' => false,
            ]);
    }

    /**
     * Verificador público de autenticidad de Certificados emitidos por Consulta Mis Inmuebles S.A.S.
     */
    public function verifyCertificate(Request $request, ?string $code = null)
    {
        CourseCatalogService::ensureSchemaReady();

        $searchCode = strtoupper(trim((string) ($code ?: $request->get('codigo', ''))));
        $enrollment = null;
        $searched = ($searchCode !== '');

        if ($searched) {
            $enrollment = CourseEnrollment::with('course')
                ->where('certificate_code', $searchCode)
                ->whereIn('status', ['aprobado', 'asistio'])
                ->first();
        }

        $cmi = Agency::where('active', 'Si')->orWhere('id', 1)->first();

        return view('theme.frontoffice.pages.cursos.verify-certificate', [
            'searchCode' => $searchCode,
            'searched' => $searched,
            'enrollment' => $enrollment,
            'cmi' => $cmi,
        ]);
    }
}
