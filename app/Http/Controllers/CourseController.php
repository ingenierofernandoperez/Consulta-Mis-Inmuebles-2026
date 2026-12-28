<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\User;
use App\Services\CorporateSignatureService;
use App\Services\CourseCatalogService;
use App\Support\BarcodeService;
use App\Support\ImageUploadHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Listado gerencial de Cursos y Capacitaciones con KPIs y DataTable.
     */
    public function index(Request $request)
    {
        CourseCatalogService::ensureSchemaReady();

        $scope = (string) $request->get('scope', 'all');
        $query = ($scope === 'trashed')
            ? Course::onlyTrashed()
            : Course::query();

        if ($scope === 'published') {
            $query->where('active', 'Si')->whereIn('status', ['publicado', 'proximamente', 'en_curso']);
        } elseif ($scope === 'free') {
            $query->where(function ($q) {
                $q->where('price', '<=', 0)->orWhereNull('price');
            });
        } elseif ($scope === 'draft') {
            $query->where(function ($q) {
                $q->where('active', 'No')->orWhere('status', 'borrador');
            });
        }

        if ($request->filled('category') && $request->get('category') !== 'all') {
            $query->where('category', $request->get('category'));
        }

        $courses = $query->withCount(['activeEnrollments'])
            ->orderByDesc('featured')
            ->orderByDesc('id')
            ->get();

        $allCourses = Course::withTrashed()->get();
        $stats = [
            'total' => $allCourses->whereNull('deleted_at')->count(),
            'published' => $allCourses->whereNull('deleted_at')->where('active', 'Si')->where('status', '!=', 'borrador')->count(),
            'enrollments_total' => CourseEnrollment::where('status', '!=', 'cancelado')->count(),
            'certificates_issued' => CourseEnrollment::whereNotNull('certificate_code')->where('status', 'aprobado')->count(),
            'trashed' => $allCourses->whereNotNull('deleted_at')->count(),
        ];

        return view('theme.backoffice.pages.cursos.index', [
            'courses' => $courses,
            'stats' => $stats,
            'scope' => $scope,
            'selectedCategory' => (string) $request->get('category', 'all'),
            'categories' => Course::CATEGORIES,
            'modalities' => Course::MODALITIES,
            'statuses' => Course::STATUSES,
        ]);
    }

    public function create()
    {
        CourseCatalogService::ensureSchemaReady();

        $course = new Course([
            'code' => Course::nextCode(),
            'category' => 'inmobiliario',
            'course_type' => 'curso',
            'modality' => 'virtual_en_vivo',
            'level' => 'intermedio',
            'duration_hours' => 16,
            'sessions_count' => 4,
            'capacity' => 35,
            'price' => 0,
            'certificate_included' => 'Si',
            'featured' => 'No',
            'status' => 'publicado',
            'active' => 'Si',
            'instructor_name' => 'Fernando Andrés Pérez Alarcón',
            'instructor_title' => 'Gerente General · Consulta Mis Inmuebles S.A.S.',
            'location' => 'Sede Ibagué y Transmisión en Vivo vía Zoom',
        ]);

        return view('theme.backoffice.pages.cursos.create', array_merge(
            ['course' => $course],
            $this->formLookups()
        ));
    }

    public function store(Request $request)
    {
        CourseCatalogService::ensureSchemaReady();

        $validated = $this->validateCourse($request);
        $payload = $this->buildCoursePayload($request, $validated, null);
        $payload['code'] = trim((string) ($validated['code'] ?? '')) ?: Course::nextCode();
        $payload['creator_id'] = auth()->id();

        $course = Course::create($payload);
        $this->handleUploads($request, $course);
        $course->save();

        alert()->success('Curso Creado', 'El curso "' . $course->title . '" se registró correctamente.');
        return redirect()->route('backoffice.cursos.show', $course->id);
    }

    public function show($id)
    {
        CourseCatalogService::ensureSchemaReady();
        $course = $this->findCourse($id);
        $course->load(['instructorUser', 'enrollments']);

        $enrollments = $course->enrollments()->orderByDesc('id')->get();
        $users = User::where('active', 'Si')->orderBy('fullname', 'ASC')->get(['id', 'fullname', 'name', 'last_name', 'document', 'email', 'phone']);

        return view('theme.backoffice.pages.cursos.show', [
            'course' => $course,
            'enrollments' => $enrollments,
            'users' => $users,
            'enrollmentStatuses' => CourseEnrollment::STATUSES,
            'paymentStatuses' => CourseEnrollment::PAYMENT_STATUSES,
        ]);
    }

    public function edit($id)
    {
        CourseCatalogService::ensureSchemaReady();
        $course = $this->findCourse($id);

        return view('theme.backoffice.pages.cursos.edit', array_merge(
            ['course' => $course],
            $this->formLookups()
        ));
    }

    public function update(Request $request, $id)
    {
        CourseCatalogService::ensureSchemaReady();
        $course = $this->findCourse($id);

        $validated = $this->validateCourse($request);
        $payload = $this->buildCoursePayload($request, $validated, (int) $course->id);
        $payload['editor_id'] = auth()->id();

        $course->update($payload);
        $this->handleUploads($request, $course);
        $course->save();

        alert()->success('Curso Actualizado', 'Los cambios en "' . $course->title . '" se guardaron correctamente.');
        return redirect()->route('backoffice.cursos.show', $course->id);
    }

    public function toggleActive($id)
    {
        CourseCatalogService::ensureSchemaReady();
        $course = $this->findCourse($id);
        $course->active = ($course->active === 'Si') ? 'No' : 'Si';
        $course->editor_id = auth()->id();
        $course->save();

        alert()->success('Estado Actualizado', $course->active === 'Si' ? 'Curso visible en el portal público.' : 'Curso ocultado del portal público.');
        return redirect()->back();
    }

    public function destroy($id)
    {
        CourseCatalogService::ensureSchemaReady();
        $course = $this->findCourse($id);
        $course->deleter_id = auth()->id();
        $course->active = 'No';
        $course->save();
        $course->delete();

        alert()->success('Enviado a Papelera', 'El curso "' . $course->title . '" se movió a la papelera.');
        return redirect()->route('backoffice.cursos.index');
    }

    public function restore($id)
    {
        CourseCatalogService::ensureSchemaReady();
        $course = Course::withTrashed()->findOrFail((int) $id);
        $course->restore();
        $course->active = 'Si';
        $course->editor_id = auth()->id();
        $course->save();

        alert()->success('Curso Restaurado', 'El curso "' . $course->title . '" fue restaurado y reactivado.');
        return redirect()->route('backoffice.cursos.index');
    }

    public function seedCatalog()
    {
        CourseCatalogService::ensureSchemaReady();
        $added = CourseCatalogService::seedDefaultCourses(true);

        alert()->success('Catálogo Sincronizado', $added > 0 ? "Se agregaron {$added} cursos base del catálogo inmobiliario." : 'Todos los cursos del catálogo base ya se encuentran registrados.');
        return redirect()->route('backoffice.cursos.index');
    }

    /**
     * Ficha / Brochure Oficial PDF del Curso con membrete institucional CMI.
     */
    public function printCourse($id)
    {
        CourseCatalogService::ensureSchemaReady();
        $course = $this->findCourse($id);
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();

        return view('theme.backoffice.pages.cursos.print-course', [
            'course' => $course,
            'agency' => $agency,
            'qrDataUri' => BarcodeService::makeQrDataUri(route('frontoffice.cursos.show', $course->slug), 140),
        ]);
    }

    /**
     * Planilla Oficial PDF de Inscritos y Control de Asistencia del Curso.
     */
    public function printEnrollments($id)
    {
        CourseCatalogService::ensureSchemaReady();
        $course = $this->findCourse($id);
        $enrollments = $course->enrollments()->where('status', '!=', 'cancelado')->orderBy('full_name', 'ASC')->get();
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();

        return view('theme.backoffice.pages.cursos.print-enrollments', [
            'course' => $course,
            'enrollments' => $enrollments,
            'agency' => $agency,
        ]);
    }

    /**
     * Centro Global de Inscritos y Certificados de todos los cursos.
     */
    public function enrollmentsIndex(Request $request)
    {
        CourseCatalogService::ensureSchemaReady();

        $query = CourseEnrollment::with('course')->orderByDesc('id');

        if ($request->filled('course_id') && is_numeric($request->get('course_id'))) {
            $query->where('course_id', (int) $request->get('course_id'));
        }
        if ($request->filled('status') && $request->get('status') !== 'all') {
            $query->where('status', $request->get('status'));
        }
        if ($request->filled('payment_status') && $request->get('payment_status') !== 'all') {
            $query->where('payment_status', $request->get('payment_status'));
        }

        $enrollments = $query->get();
        $courses = Course::withTrashed()->orderBy('title', 'ASC')->get(['id', 'code', 'title']);

        $stats = [
            'total' => CourseEnrollment::count(),
            'pending' => CourseEnrollment::where('status', 'pendiente')->count(),
            'confirmed' => CourseEnrollment::whereIn('status', ['confirmado', 'asistio'])->count(),
            'certified' => CourseEnrollment::whereNotNull('certificate_code')->where('status', 'aprobado')->count(),
        ];

        return view('theme.backoffice.pages.cursos.enrollments', [
            'enrollments' => $enrollments,
            'courses' => $courses,
            'stats' => $stats,
            'selectedCourseId' => (string) $request->get('course_id', ''),
            'selectedStatus' => (string) $request->get('status', 'all'),
            'selectedPayment' => (string) $request->get('payment_status', 'all'),
            'enrollmentStatuses' => CourseEnrollment::STATUSES,
            'paymentStatuses' => CourseEnrollment::PAYMENT_STATUSES,
        ]);
    }

    /**
     * Inscripción manual desde el backoffice (agentes, empleados, propietarios o clientes).
     */
    public function storeEnrollmentManual(Request $request, $courseId)
    {
        CourseCatalogService::ensureSchemaReady();
        $course = $this->findCourse($courseId);

        $data = $request->validate([
            'user_id' => 'nullable|integer',
            'full_name' => 'required|string|max:180',
            'document_type' => 'nullable|string|max:20',
            'document_number' => 'nullable|string|max:40',
            'email' => 'required|email|max:160',
            'phone' => 'nullable|string|max:40',
            'city' => 'nullable|string|max:100',
            'company_or_role' => 'nullable|string|max:160',
            'status' => 'nullable|in:pendiente,confirmado,asistio,aprobado,cancelado',
            'payment_status' => 'nullable|in:no_aplica,pendiente,pagado,becado',
            'amount_paid' => 'nullable|numeric|min:0',
            'payment_reference' => 'nullable|string|max:120',
            'notes' => 'nullable|string|max:1000',
        ], [
            'full_name.required' => 'El nombre completo del participante es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
        ]);

        $status = $data['status'] ?? 'confirmado';
        $payStatus = $data['payment_status'] ?? ($course->isFree() ? 'no_aplica' : 'pendiente');

        $enrollment = CourseEnrollment::create([
            'course_id' => $course->id,
            'user_id' => !empty($data['user_id']) ? (int) $data['user_id'] : null,
            'enrollment_code' => CourseEnrollment::nextEnrollmentCode(),
            'full_name' => trim($data['full_name']),
            'document_type' => $data['document_type'] ?: 'C.C.',
            'document_number' => trim((string) ($data['document_number'] ?? '')) ?: null,
            'email' => trim($data['email']),
            'phone' => trim((string) ($data['phone'] ?? '')) ?: null,
            'city' => trim((string) ($data['city'] ?? '')) ?: 'Ibagué',
            'company_or_role' => trim((string) ($data['company_or_role'] ?? '')) ?: null,
            'modality_choice' => $course->modality,
            'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
            'accepted_habeas_data' => 'Si',
            'accepted_terms' => 'Si',
            'status' => $status,
            'payment_status' => $payStatus,
            'amount_paid' => (float) ($data['amount_paid'] ?? ($payStatus === 'pagado' ? $course->effectivePrice() : 0)),
            'payment_reference' => trim((string) ($data['payment_reference'] ?? '')) ?: null,
            'attendance_percent' => $status === 'aprobado' ? 100 : 0,
            'source' => 'backoffice_manual',
            'created_by' => auth()->id(),
        ]);

        if ($status === 'aprobado') {
            $enrollment->certificate_code = CourseEnrollment::generateCertificateCode((int) $enrollment->id);
            $enrollment->certificate_issued_at = now();
            $enrollment->save();
        }

        alert()->success('Participante Inscrito', 'Se registró a ' . $enrollment->full_name . ' (' . $enrollment->enrollment_code . ').');
        return redirect()->back();
    }

    /**
     * Actualiza estado, pago, asistencia, nota y emite código único de certificado.
     */
    public function updateEnrollmentStatus(Request $request, $enrollmentId)
    {
        CourseCatalogService::ensureSchemaReady();
        $enrollment = CourseEnrollment::with('course')->findOrFail((int) $enrollmentId);

        $data = $request->validate([
            'status' => 'required|in:pendiente,confirmado,asistio,aprobado,cancelado',
            'payment_status' => 'nullable|in:no_aplica,pendiente,pagado,becado',
            'amount_paid' => 'nullable|numeric|min:0',
            'payment_reference' => 'nullable|string|max:120',
            'attendance_percent' => 'nullable|integer|min:0|max:100',
            'grade' => 'nullable|numeric|min:0|max:5',
            'issue_certificate' => 'nullable|boolean',
        ]);

        $enrollment->status = $data['status'];
        if (!empty($data['payment_status'])) {
            $enrollment->payment_status = $data['payment_status'];
        }
        if (array_key_exists('amount_paid', $data) && $data['amount_paid'] !== null && $data['amount_paid'] !== '') {
            $enrollment->amount_paid = (float) $data['amount_paid'];
        }
        if (array_key_exists('payment_reference', $data)) {
            $enrollment->payment_reference = trim((string) ($data['payment_reference'] ?? '')) ?: null;
        }
        if (array_key_exists('attendance_percent', $data) && $data['attendance_percent'] !== null && $data['attendance_percent'] !== '') {
            $enrollment->attendance_percent = (int) $data['attendance_percent'];
        }
        if (array_key_exists('grade', $data) && $data['grade'] !== null && $data['grade'] !== '') {
            $enrollment->grade = (float) $data['grade'];
        }

        $wantsCert = ($enrollment->status === 'aprobado') || $request->boolean('issue_certificate');
        if ($wantsCert && empty($enrollment->certificate_code)) {
            $enrollment->certificate_code = CourseEnrollment::generateCertificateCode((int) $enrollment->id);
            $enrollment->certificate_issued_at = now();
            if ($enrollment->attendance_percent < 80) {
                $enrollment->attendance_percent = 100;
            }
        }

        $enrollment->updated_by = auth()->id();
        $enrollment->save();

        alert()->success('Inscripción Actualizada', 'Se actualizó el registro ' . $enrollment->enrollment_code . ($enrollment->certificate_code ? (' · Certificado: ' . $enrollment->certificate_code) : '') . '.');
        return redirect()->back();
    }

    public function destroyEnrollment($enrollmentId)
    {
        CourseCatalogService::ensureSchemaReady();
        $enrollment = CourseEnrollment::findOrFail((int) $enrollmentId);
        $enrollment->delete();

        alert()->success('Inscripción Eliminada', 'El registro de inscripción fue retirado.');
        return redirect()->back();
    }

    /**
     * Certificado Oficial PDF imprimible con firma del Gerente Fernando Pérez y QR verificable.
     */
    public function certificatePdf($enrollmentId)
    {
        CourseCatalogService::ensureSchemaReady();
        $enrollment = CourseEnrollment::with('course')->findOrFail((int) $enrollmentId);
        $course = $enrollment->course;

        if (empty($enrollment->certificate_code)) {
            $enrollment->certificate_code = CourseEnrollment::generateCertificateCode((int) $enrollment->id);
            $enrollment->certificate_issued_at = now();
            if (!in_array($enrollment->status, ['aprobado', 'asistio'], true)) {
                $enrollment->status = 'aprobado';
            }
            $enrollment->save();
        }

        $signature = CorporateSignatureService::payload();
        $logoDataUri = CorporateSignatureService::longLogoDataUri();
        $verifyUrl = route('frontoffice.cursos.verify_certificate', ['code' => $enrollment->certificate_code]);
        $qrDataUri = BarcodeService::makeQrDataUri($verifyUrl, 160);
        $agency = Agency::where('active', 'Si')->orWhere('id', 1)->first();

        return view('theme.backoffice.pages.cursos.certificate-pdf', [
            'enrollment' => $enrollment,
            'course' => $course,
            'signature' => $signature,
            'logoDataUri' => $logoDataUri,
            'verifyUrl' => $verifyUrl,
            'qrDataUri' => $qrDataUri,
            'agency' => $agency,
        ]);
    }

    // HELPERS PRIVADOS

    protected function findCourse($id): Course
    {
        $q = Course::withTrashed();
        if (is_numeric($id)) {
            return $q->where('id', (int) $id)->firstOrFail();
        }
        return $q->where('slug', $id)->firstOrFail();
    }

    protected function formLookups(): array
    {
        return [
            'categories' => Course::CATEGORIES,
            'courseTypes' => Course::COURSE_TYPES,
            'modalities' => Course::MODALITIES,
            'levels' => Course::LEVELS,
            'statuses' => Course::STATUSES,
            'instructors' => User::where('active', 'Si')->orderBy('fullname', 'ASC')->get(['id', 'fullname', 'name', 'last_name', 'email']),
        ];
    }

    protected function validateCourse(Request $request): array
    {
        return $request->validate([
            'code' => 'nullable|string|max:40',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:300',
            'category' => 'required|string|max:50',
            'course_type' => 'required|string|max:40',
            'modality' => 'required|string|max:40',
            'level' => 'required|string|max:30',
            'duration_hours' => 'nullable|integer|min:1|max:2000',
            'sessions_count' => 'nullable|integer|min:1|max:500',
            'schedule_text' => 'nullable|string|max:180',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'location' => 'nullable|string|max:220',
            'meeting_url' => 'nullable|string|max:255',
            'instructor_user_id' => 'nullable|integer',
            'instructor_name' => 'nullable|string|max:160',
            'instructor_title' => 'nullable|string|max:200',
            'instructor_bio' => 'nullable|string|max:1200',
            'price' => 'nullable|string|max:30',
            'promo_price' => 'nullable|string|max:30',
            'price_note' => 'nullable|string|max:200',
            'capacity' => 'nullable|integer|min:0|max:10000',
            'certificate_included' => 'nullable|in:Si,No',
            'certificate_hours_label' => 'nullable|string|max:120',
            'video_preview_url' => 'nullable|string|max:255',
            'summary' => 'nullable|string|max:800',
            'description' => 'nullable|string',
            'target_audience' => 'nullable|string|max:255',
            'featured' => 'nullable|in:Si,No',
            'status' => 'required|in:publicado,proximamente,en_curso,finalizado,borrador',
            'active' => 'nullable|in:Si,No',
            'image' => 'nullable|file|cmi_image|max:20480',
            'brochure_file' => 'nullable|mimes:pdf|max:20480',
        ], [
            'title.required' => 'El título del curso o capacitación es obligatorio.',
            'image.cmi_image' => 'La portada debe ser una imagen válida (JPG, PNG, WEBP o DNG).',
            'brochure_file.mimes' => 'El brochure debe ser un archivo PDF.',
        ]);
    }

    protected function buildCoursePayload(Request $request, array $v, ?int $ignoreId): array
    {
        $title = trim($v['title']);
        $rawSlug = trim((string) ($v['slug'] ?? ''));
        $slug = $rawSlug !== ''
            ? Course::generateUniqueSlug($rawSlug, $ignoreId)
            : Course::generateUniqueSlug($title, $ignoreId);

        $parseMoney = function ($raw): float {
            $digits = preg_replace('/[^\d]/', '', (string) ($raw ?? ''));
            return $digits === '' ? 0.0 : (float) $digits;
        };

        $price = $parseMoney($v['price'] ?? 0);
        $promoRaw = trim((string) ($v['promo_price'] ?? ''));
        $promoPrice = $promoRaw !== '' ? $parseMoney($promoRaw) : null;
        if ($promoPrice !== null && $promoPrice <= 0) {
            $promoPrice = null;
        }

        // Parsear objetivos y materiales (línea por línea)
        $parseLines = function ($raw): array {
            $lines = preg_split('/\r\n|\r|\n/', (string) ($raw ?? ''));
            return array_values(array_filter(array_map(function ($l) {
                return trim(ltrim(trim($l), "-*•\t "));
            }, $lines), fn($x) => $x !== ''));
        };

        $objectives = $parseLines($request->input('objectives_text'));
        $materials = $parseLines($request->input('materials_text'));

        // Parsear temario estructurado (módulos)
        $syllabus = [];
        $modTitles = (array) $request->input('module_title', []);
        $modHours = (array) $request->input('module_hours', []);
        $modTopics = (array) $request->input('module_topics', []);
        $maxMod = max(count($modTitles), count($modTopics));
        for ($i = 0; $i < $maxMod; $i++) {
            $mt = trim((string) ($modTitles[$i] ?? ''));
            $tp = $parseLines($modTopics[$i] ?? '');
            if ($mt !== '' || !empty($tp)) {
                $syllabus[] = [
                    'module_title' => $mt ?: ('Módulo ' . ($i + 1)),
                    'hours' => max(1, (int) ($modHours[$i] ?? 2)),
                    'topics' => $tp,
                ];
            }
        }

        // Parsear marco legal
        $laws = [];
        $lawCodes = (array) $request->input('legal_law', []);
        $lawTitles = (array) $request->input('legal_title', []);
        $maxLaw = max(count($lawCodes), count($lawTitles));
        for ($i = 0; $i < $maxLaw; $i++) {
            $lc = trim((string) ($lawCodes[$i] ?? ''));
            $lt = trim((string) ($lawTitles[$i] ?? ''));
            if ($lc !== '' || $lt !== '') {
                $laws[] = ['law' => $lc ?: 'Normativa Vigente', 'title' => $lt ?: $lc];
            }
        }

        // Parsear FAQs
        $faqs = [];
        $faqQs = (array) $request->input('faq_q', []);
        $faqAs = (array) $request->input('faq_a', []);
        $maxFaq = max(count($faqQs), count($faqAs));
        for ($i = 0; $i < $maxFaq; $i++) {
            $q = trim((string) ($faqQs[$i] ?? ''));
            $a = trim((string) ($faqAs[$i] ?? ''));
            if ($q !== '' && $a !== '') {
                $faqs[] = ['q' => $q, 'a' => $a];
            }
        }

        $instructorName = trim((string) ($v['instructor_name'] ?? ''));
        if ($instructorName === '' && !empty($v['instructor_user_id'])) {
            $u = User::find((int) $v['instructor_user_id']);
            if ($u) {
                $instructorName = $u->fullname ?: trim($u->name . ' ' . $u->last_name);
            }
        }

        return [
            'title' => $title,
            'slug' => $slug,
            'subtitle' => trim((string) ($v['subtitle'] ?? '')) ?: null,
            'category' => $v['category'],
            'course_type' => $v['course_type'],
            'modality' => $v['modality'],
            'level' => $v['level'],
            'duration_hours' => (int) ($v['duration_hours'] ?? 8),
            'sessions_count' => (int) ($v['sessions_count'] ?? 1),
            'schedule_text' => trim((string) ($v['schedule_text'] ?? '')) ?: null,
            'start_date' => $v['start_date'] ?: null,
            'end_date' => $v['end_date'] ?: null,
            'location' => trim((string) ($v['location'] ?? '')) ?: null,
            'meeting_url' => trim((string) ($v['meeting_url'] ?? '')) ?: null,
            'instructor_user_id' => !empty($v['instructor_user_id']) ? (int) $v['instructor_user_id'] : null,
            'instructor_name' => $instructorName ?: 'Equipo Académico CMI',
            'instructor_title' => trim((string) ($v['instructor_title'] ?? '')) ?: null,
            'instructor_bio' => trim((string) ($v['instructor_bio'] ?? '')) ?: null,
            'price' => $price,
            'promo_price' => $promoPrice,
            'price_note' => trim((string) ($v['price_note'] ?? '')) ?: null,
            'capacity' => (int) ($v['capacity'] ?? 30),
            'certificate_included' => ($v['certificate_included'] ?? 'Si') === 'No' ? 'No' : 'Si',
            'certificate_hours_label' => trim((string) ($v['certificate_hours_label'] ?? '')) ?: null,
            'video_preview_url' => trim((string) ($v['video_preview_url'] ?? '')) ?: null,
            'summary' => trim((string) ($v['summary'] ?? '')) ?: null,
            'description' => $v['description'] ?? null,
            'target_audience' => trim((string) ($v['target_audience'] ?? '')) ?: null,
            'objectives_json' => json_encode($objectives, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'syllabus_json' => json_encode($syllabus, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'materials_json' => json_encode($materials, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'legal_framework_json' => json_encode($laws, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'faqs_json' => json_encode($faqs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'featured' => ($v['featured'] ?? 'No') === 'Si' ? 'Si' : 'No',
            'status' => $v['status'],
            'active' => ($v['active'] ?? 'Si') === 'No' ? 'No' : 'Si',
        ];
    }

    protected function handleUploads(Request $request, Course $course): void
    {
        if ($request->hasFile('image')) {
            $dir = public_path('images/courses');
            $slug = Str::slug($course->slug ?: $course->title) ?: ('curso-' . $course->id);
            $filename = ImageUploadHelper::moveAndProcess($request->file('image'), $dir, $slug, [
                'max_width' => 1400,
                'max_height' => null,
                'quality' => 86,
            ]);
            $course->image = $filename;
        }

        if ($request->hasFile('brochure_file')) {
            $dir = public_path('archives/courses');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $slug = Str::slug($course->slug ?: $course->title) ?: ('curso-' . $course->id);
            $filename = $slug . '-brochure.pdf';
            $request->file('brochure_file')->move($dir, $filename);
            $course->brochure_file = $filename;
        }
    }
}
