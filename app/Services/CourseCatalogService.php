<?php

namespace App\Services;

use App\Models\Course;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class CourseCatalogService
{
    protected static bool $bootstrapped = false;

    public static function ensureSchemaReady(): void
    {
        if (self::$bootstrapped) {
            return;
        }
        self::$bootstrapped = true;

        try {
            if (!Schema::hasTable('courses')) {
                Schema::create('courses', function (Blueprint $table) {
                    $table->id();
                    $table->string('code', 40)->nullable()->index();
                    $table->string('title', 255);
                    $table->string('slug', 255)->unique();
                    $table->string('subtitle', 300)->nullable();
                    $table->string('category', 50)->default('inmobiliario')->index();
                    $table->string('course_type', 40)->default('curso')->index();
                    $table->string('modality', 40)->default('virtual_en_vivo')->index();
                    $table->string('level', 30)->default('intermedio');
                    $table->integer('duration_hours')->default(8);
                    $table->integer('sessions_count')->default(4);
                    $table->string('schedule_text', 180)->nullable();
                    $table->date('start_date')->nullable()->index();
                    $table->date('end_date')->nullable();
                    $table->string('location', 220)->nullable();
                    $table->string('meeting_url', 255)->nullable();
                    $table->unsignedBigInteger('instructor_user_id')->nullable()->index();
                    $table->string('instructor_name', 160)->nullable();
                    $table->string('instructor_title', 200)->nullable();
                    $table->text('instructor_bio')->nullable();
                    $table->decimal('price', 14, 2)->default(0);
                    $table->decimal('promo_price', 14, 2)->nullable();
                    $table->string('price_note', 200)->nullable();
                    $table->integer('capacity')->default(30);
                    $table->string('certificate_included', 10)->default('Si');
                    $table->string('certificate_hours_label', 120)->nullable();
                    $table->string('image', 255)->nullable();
                    $table->string('brochure_file', 255)->nullable();
                    $table->string('video_preview_url', 255)->nullable();
                    $table->text('summary')->nullable();
                    $table->longText('description')->nullable();
                    $table->longText('objectives_json')->nullable();
                    $table->string('target_audience', 255)->nullable();
                    $table->longText('syllabus_json')->nullable();
                    $table->longText('materials_json')->nullable();
                    $table->longText('legal_framework_json')->nullable();
                    $table->longText('faqs_json')->nullable();
                    $table->string('featured', 10)->default('No')->index();
                    $table->string('status', 30)->default('publicado')->index();
                    $table->string('active', 10)->default('Si')->index();
                    $table->unsignedInteger('views')->default(0);
                    $table->unsignedBigInteger('creator_id')->nullable();
                    $table->unsignedBigInteger('editor_id')->nullable();
                    $table->unsignedBigInteger('deleter_id')->nullable();
                    $table->timestamps();
                    $table->softDeletes();
                });
            }

            if (!Schema::hasTable('course_enrollments')) {
                Schema::create('course_enrollments', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('course_id')->index();
                    $table->unsignedBigInteger('user_id')->nullable()->index();
                    $table->string('enrollment_code', 40)->unique();
                    $table->string('full_name', 180);
                    $table->string('document_type', 20)->default('C.C.');
                    $table->string('document_number', 40)->nullable()->index();
                    $table->string('email', 160)->index();
                    $table->string('phone', 40)->nullable();
                    $table->string('city', 100)->nullable();
                    $table->string('company_or_role', 160)->nullable();
                    $table->string('modality_choice', 40)->nullable();
                    $table->text('notes')->nullable();
                    $table->string('accepted_habeas_data', 10)->default('Si');
                    $table->string('accepted_terms', 10)->default('Si');
                    $table->string('status', 30)->default('pendiente')->index();
                    $table->string('payment_status', 30)->default('pendiente')->index();
                    $table->decimal('amount_paid', 14, 2)->default(0);
                    $table->string('payment_reference', 120)->nullable();
                    $table->integer('attendance_percent')->default(0);
                    $table->decimal('grade', 4, 2)->nullable();
                    $table->string('certificate_code', 60)->nullable()->unique();
                    $table->timestamp('certificate_issued_at')->nullable();
                    $table->string('source', 40)->default('web_publico');
                    $table->unsignedBigInteger('created_by')->nullable();
                    $table->unsignedBigInteger('updated_by')->nullable();
                    $table->timestamps();
                    $table->softDeletes();
                });
            }

            self::seedDefaultCourses(false);
        } catch (\Throwable $e) {
            try {
                Log::warning('CourseCatalogService::ensureSchemaReady: ' . $e->getMessage());
            } catch (\Throwable $ignore) {}
        }
    }

    /**
     * Siembra el portafolio inicial de 6 cursos/capacitaciones inmobiliarias de Colombia si la tabla está vacía.
     */
    public static function seedDefaultCourses(bool $forceMissing = false): int
    {
        if (!Schema::hasTable('courses')) {
            return 0;
        }

        if (!$forceMissing && Course::withTrashed()->count() > 0) {
            return 0;
        }

        $actorId = null;
        try {
            $actorId = auth()->id() ?: DB::table('users')->orderBy('id', 'ASC')->value('id');
        } catch (\Throwable $e) {}
        $actorId = $actorId ? (int) $actorId : 1;

        $defaults = [
            [
                'code' => 'CMI-CUR-0001',
                'title' => 'Diplomado Práctico en Administración de Propiedad Horizontal (Ley 675 de 2001 · 2026)',
                'slug' => 'diplomado-practico-administracion-propiedad-horizontal',
                'subtitle' => 'Domina la gestión administrativa, financiera NIIF, asambleas, cobranza ejecutiva, convivencia y cumplimiento SG-SST en conjuntos y edificios.',
                'category' => 'propiedad_horizontal',
                'course_type' => 'diplomado',
                'modality' => 'hibrido',
                'level' => 'intermedio',
                'duration_hours' => 40,
                'sessions_count' => 10,
                'schedule_text' => 'Martes y Jueves · 6:30 p.m. a 8:30 p.m. + talleres sábado',
                'start_date' => date('Y-m-d', strtotime('+14 days')),
                'end_date' => date('Y-m-d', strtotime('+52 days')),
                'location' => 'Sede Ibagué (Edificio El Escorial) y Transmisión en Vivo vía Zoom',
                'instructor_name' => 'Fernando Andrés Pérez Alarcón',
                'instructor_title' => 'Administrador de Propiedad Horizontal · Abogado · Avaluador R.A.A. · Gerente CMI S.A.S.',
                'instructor_bio' => 'Profesional multidisciplinario con amplia trayectoria en dirección de copropiedades, estructuración jurídica inmobiliaria, avalúos certificados y transformación digital.',
                'price' => 580000,
                'promo_price' => 450000,
                'price_note' => 'Descuento pronto pago y tarifas especiales para Consejos de Administración',
                'capacity' => 35,
                'certificate_included' => 'Si',
                'certificate_hours_label' => '40 horas académicas certificadas con QR verificable',
                'image' => 'administracion-en-propiedad-horizontal.png',
                'summary' => 'Formación práctica integral para administradores, consejeros y contadores de copropiedades con modelos de actas, presupuestos, cartera ejecutiva y auditoría normativa 2026.',
                'description' => '<p>Este <strong>Diplomado Práctico en Administración de Propiedad Horizontal</strong> te prepara con herramientas jurídicas, contables y operativas reales para dirigir edificios, conjuntos cerrados, centros comerciales y copropiedades mixtas bajo estricto cumplimiento de la <strong>Ley 675 de 2001</strong> y la normativa vigente 2026.</p><p>Trabajaremos sobre casos reales de asambleas ordinarias y extraordinarias, elaboración y ejecución de presupuestos con fondo de imprevistos, cobro prejurídico y ejecutivo de cartera morosa (Art. 48), contratación de vigilancia y aseo, seguros obligatorios (Art. 15), SG-SST y protección de datos personales (Ley 1581 de 2012).</p>',
                'target_audience' => 'Administradores de P.H., miembros de Consejos de Administración, contadores, abogados, revisores fiscales y copropietarios',
                'objectives' => [
                    'Aplicar con precisión la Ley 675 de 2001 en órganos de dirección, quórum, actas e impugnaciones.',
                    'Estructurar presupuestos anuales, estados financieros NIIF Grupo 3 (OT 15 CTCP) y títulos ejecutivos de cartera.',
                    'Implementar cumplimiento obligatorio en pólizas de bienes comunes, Habeas Data (CCTV/portería) y SG-SST.',
                    'Conducir procesos sancionatorios y de convivencia respetando el debido proceso constitucional.',
                ],
                'syllabus' => [
                    ['module_title' => 'Módulo 1: Marco Jurídico, Constitución y Órganos de Dirección (Ley 675)', 'hours' => 8, 'topics' => ['Escritura y Reglamento de P.H., coeficientes y bienes comunes esenciales', 'Asambleas presenciales, virtuales y mixtas (Decreto 398/2020)', 'Responsabilidad civil y penal del Administrador (Art. 50) y rol del Consejo']],
                    ['module_title' => 'Módulo 2: Gestión Financiera, Presupuesto y Contabilidad NIIF', 'hours' => 10, 'topics' => ['Elaboración y sustentación de presupuesto con incremento SMMLV 2026', 'Fondo de imprevistos, conciliaciones bancarias y Orientación Técnica 15 CTCP', 'Cobro de intereses moratorios y expedición del título ejecutivo (Art. 48)']],
                    ['module_title' => 'Módulo 3: Operación, Mantenimiento, Seguros y Contratación', 'hours' => 10, 'topics' => ['Pólizas obligatorias incendio y terremoto (Art. 15) y responsabilidad D&O', 'Control de contratos de vigilancia (SuperVigilancia), aseo, ascensores y piscinas', 'Mantenimiento preventivo y actas de entrega de zonas comunes por constructora']],
                    ['module_title' => 'Módulo 4: Convivencia, Habeas Data, SG-SST y Práctica Real', 'hours' => 12, 'topics' => ['Comité de Convivencia, debido proceso sancionatorio, mascotas y rentas cortas (Airbnb)', 'Implementación práctica de Ley 1581/2012 en portería, biometría y cámaras', 'Estándares mínimos SG-SST (Res. 0312/2019) y taller de casos reales']],
                ],
                'materials' => [
                    'Kit digital con 20+ modelos editables: convocatorias, poderes, actas, certificados de deuda y contratos.',
                    'Plantilla en Excel de presupuesto anual 2026 y control de cartera con intereses de mora.',
                    'Acceso a grabaciones de las sesiones en vivo durante 90 días y comunidad de soporte.',
                    'Certificado digital descargable con firma oficial y código QR de verificación pública.',
                ],
                'legal_framework' => [
                    ['law' => 'Ley 675 de 2001', 'title' => 'Régimen de Propiedad Horizontal'],
                    ['law' => 'Decreto 1072/2015 · Res. 0312/2019', 'title' => 'SG-SST en Copropiedades'],
                    ['law' => 'Ley 1581 de 2012', 'title' => 'Habeas Data en CCTV y Porterías'],
                    ['law' => 'Orientación Técnica 15 CTCP', 'title' => 'Contabilidad NIIF en Propiedad Horizontal'],
                ],
                'faqs' => [
                    ['q' => '¿Entregan certificado verificable al finalizar?', 'a' => 'Sí. Al cumplir con mínimo el 80% de asistencia y las actividades prácticas emitimos certificado oficial de Consulta Mis Inmuebles S.A.S. con código único y QR verificable en línea.'],
                    ['q' => '¿Puedo tomarlo 100% virtual desde otra ciudad de Colombia?', 'a' => 'Sí. La modalidad híbrida te permite conectarte en vivo vía Zoom desde cualquier ciudad con interacción directa con el docente y acceso a las grabaciones.'],
                ],
                'featured' => 'Si',
                'status' => 'publicado',
            ],
            [
                'code' => 'CMI-CUR-0002',
                'title' => 'Curso Profesional de Arrendamientos, Contratos e Inventarios (Ley 820 de 2003)',
                'slug' => 'curso-arrendamientos-contratos-inventarios-ley-820',
                'subtitle' => 'Aprende a blindar contratos de vivienda y locales comerciales, gestionar pólizas, calcular reajustes IPC y elaborar inventarios con mérito ejecutivo.',
                'category' => 'inmobiliario',
                'course_type' => 'curso',
                'modality' => 'virtual_en_vivo',
                'level' => 'intermedio',
                'duration_hours' => 16,
                'sessions_count' => 4,
                'schedule_text' => 'Sábados · 8:30 a.m. a 12:30 m.',
                'start_date' => date('Y-m-d', strtotime('+10 days')),
                'end_date' => date('Y-m-d', strtotime('+31 days')),
                'location' => 'Aula Virtual en Vivo (Zoom / Google Meet)',
                'instructor_name' => 'Fernando Andrés Pérez Alarcón',
                'instructor_title' => 'Abogado Inmobiliario · Administrador Inmobiliario · Gerente CMI S.A.S.',
                'instructor_bio' => 'Experto en contratación inmobiliaria, administración de portafolios de renta y resolución práctica de conflictos arrendaticios.',
                'price' => 260000,
                'promo_price' => 195000,
                'price_note' => 'Incluye paquete de minutas actualizadas 2026',
                'capacity' => 40,
                'certificate_included' => 'Si',
                'certificate_hours_label' => '16 horas certificadas con QR verificable',
                'image' => 'administracion-inmobiliaria.png',
                'summary' => 'Domina el arrendamiento urbano y comercial en Colombia: contratos blindados, prohibición de depósitos, pólizas aseguradoras, restitución, IPC y actas de inventario.',
                'description' => '<p>Evita demandas, carteras incobrables y entregas traumáticas dominando la normativa colombiana de arrendamientos. En este curso 100% aplicado recorreremos desde la captación y el estudio de solvencia hasta la firma del contrato, el inventario audiovisual con mérito ejecutivo y la restitución pacífica o judicial del inmueble.</p>',
                'target_audience' => 'Agentes inmobiliarios, propietarios independientes, administradores de rentas, asesores comerciales y abogados',
                'objectives' => [
                    'Redactar contratos de vivienda (Ley 820/2003) y locales comerciales (Arts. 518–524 C. de Co.) sin vacíos.',
                    'Aplicar correctamente reajustes anuales del IPC, prórrogas, desahucios e indemnizaciones.',
                    'Estructurar actas de inventario fotográfico y control de servicios públicos (Art. 15 Ley 820).',
                ],
                'syllabus' => [
                    ['module_title' => 'Módulo 1: Arrendamiento de Vivienda Urbana (Ley 820 de 2003)', 'hours' => 4, 'topics' => ['Elementos esenciales, solidaridad, prohibición de depósitos (Art. 16) y pólizas', 'Incremento anual de canon (IPC DANE), prórrogas y causales de terminación']],
                    ['module_title' => 'Módulo 2: Arrendamiento de Locales Comerciales (Código de Comercio)', 'hours' => 4, 'topics' => ['Derecho a la renovación tras 2 años, desahucio de 6 meses y prima comercial', 'Cesión, subarriendo, destinación y cláusula penal']],
                    ['module_title' => 'Módulo 3: Inventarios, Servicios Públicos y Reparaciones Locativas', 'hours' => 4, 'topics' => ['Elaboración de acta de entrega y restitución con soporte fotográfico y video', 'Distinción legal entre reparaciones locativas y necesarias + paz y salvo de servicios']],
                    ['module_title' => 'Módulo 4: Restitución Judicial (CGP Art. 384) y Conciliación', 'hours' => 4, 'topics' => ['Notificaciones legales, acuerdos de entrega voluntaria y conciliación Ley 2220/2022', 'Trámite práctico con aseguradoras y cobro ejecutivo de saldos']],
                ],
                'materials' => [
                    'Minutas actualizadas de contrato de vivienda, local comercial, mandato de administración y acta de inventario.',
                    'Calculadora práctica de reajuste de canon IPC y prorrateo de días.',
                    'Certificado digital de 16 horas con validación QR.',
                ],
                'legal_framework' => [
                    ['law' => 'Ley 820 de 2003', 'title' => 'Arrendamiento de Vivienda Urbana'],
                    ['law' => 'Código de Comercio Arts. 518–524', 'title' => 'Arrendamiento Comercial'],
                    ['law' => 'Ley 1564 de 2012 (Art. 384 CGP)', 'title' => 'Proceso de Restitución de Inmueble'],
                ],
                'faqs' => [
                    ['q' => '¿Incluye modelos editables de contratos e inventarios?', 'a' => 'Sí. Entregamos modelos jurídicos actualizados listos para adaptar a tus operaciones reales.'],
                ],
                'featured' => 'Si',
                'status' => 'publicado',
            ],
            [
                'code' => 'CMI-CUR-0003',
                'title' => 'Taller Técnico de Avalúos Inmobiliarios y Normativa R.A.A. (Ley 1673 de 2013)',
                'slug' => 'taller-tecnico-avaluos-inmobiliarios-raa',
                'subtitle' => 'Fundamentos técnicos de valuación urbana y rural, Resolución IGAC 620 de 2008, normas NTS/NIIF y ruta legal para inscripción en el R.A.A.',
                'category' => 'avaluos',
                'course_type' => 'taller',
                'modality' => 'hibrido',
                'level' => 'avanzado',
                'duration_hours' => 24,
                'sessions_count' => 6,
                'schedule_text' => 'Viernes 6:00 p.m. a 9:00 p.m. · Sábados 8:00 a.m. a 11:00 a.m.',
                'start_date' => date('Y-m-d', strtotime('+21 days')),
                'end_date' => date('Y-m-d', strtotime('+42 days')),
                'location' => 'Ibagué (Sede CMI) + Transmisión en Vivo Nacional',
                'instructor_name' => 'Fernando Andrés Pérez Alarcón',
                'instructor_title' => 'Avaluador Certificado R.A.A. y E.R.A. ante A.N.A. · Ingeniero · Abogado',
                'instructor_bio' => 'Perito avaluador certificado con registro activo en el R.A.A., especializado en valuación urbana, comercial, propiedad horizontal y peritajes judiciales.',
                'price' => 420000,
                'promo_price' => 340000,
                'price_note' => 'Incluye plantillas de cálculo de homogenización y estructura de informe valuatorio',
                'capacity' => 25,
                'certificate_included' => 'Si',
                'certificate_hours_label' => '24 horas técnicas certificadas con QR',
                'image' => 'avaluos-certificados.png',
                'summary' => 'Aprende las metodologías oficiales de valuación inmobiliaria en Colombia (comparación de mercado, costo de reposición, renta y residual) con ejercicios reales.',
                'description' => '<p>Conoce a profundidad cómo se determina técnicamente el valor comercial real de un inmueble en Colombia. Este taller combina rigor metodológico (<strong>Resolución IGAC 620 de 2008</strong> y <strong>Normas Técnicas Sectoriales</strong>) con el marco legal del <strong>Registro Abierto de Avaluadores — R.A.A. (Ley 1673 de 2013)</strong>.</p>',
                'target_audience' => 'Agentes inmobiliarios, ingenieros, arquitectos, administradores, aspirantes a avaluadores y peritos',
                'objectives' => [
                    'Aplicar el método de comparación de mercado con análisis estadístico y homogenización de comparables.',
                    'Calcular depreciación por Ross-Heidecke y costo de reposición de construcciones.',
                    'Interpretar correctamente la Ley 1673/2013, categorías R.A.A. y estructura formal del informe valuatorio.',
                ],
                'syllabus' => [
                    ['module_title' => 'Módulo 1: Marco Legal Valuatorio y Sistema R.A.A. (Ley 1673/2013)', 'hours' => 6, 'topics' => ['Ley 1673/2013, Decreto 556/2014, 13 categorías del R.A.A. y código de ética', 'Ejercicio ilegal de la actividad valuatoria y validez judicial (Art. 226 CGP)']],
                    ['module_title' => 'Módulo 2: Métodos de Valuación (Resolución IGAC 620 de 2008)', 'hours' => 10, 'topics' => ['Método de comparación de mercado, depuración y coeficiente de variación (<7,5%)', 'Método de costo de reposición, tablas Ross-Heidecke, capitalización de rentas y residual']],
                    ['module_title' => 'Módulo 3: Inspección en Campo y Redacción de Informe Valuatorio', 'hours' => 8, 'topics' => ['Checklist de visita técnica, análisis POT/norma urbanística y tradición', 'Taller práctico completo: avalúo de apartamento en PH y casa urbana']],
                ],
                'materials' => [
                    'Hojas de cálculo para homogenización de ofertas y tabla Ross-Heidecke.',
                    'Guía normativa compilada (Ley 1673/2013 y Res. IGAC 620/2008).',
                    'Certificado digital verificable de 24 horas.',
                ],
                'legal_framework' => [
                    ['law' => 'Ley 1673 de 2013 y Decreto 556 de 2014', 'title' => 'Actividad del Avaluador y R.A.A.'],
                    ['law' => 'Resolución IGAC 620 de 2008', 'title' => 'Procedimientos para Avalúos Oficiales'],
                ],
                'faqs' => [
                    ['q' => '¿Este taller me inscribe directamente en el R.A.A.?', 'a' => 'Este taller es de educación continua técnica y práctica; además te guiamos paso a paso sobre los requisitos académicos formales que exige la ERA/A.N.A. para obtener tu inscripción oficial en el R.A.A.'],
                ],
                'featured' => 'Si',
                'status' => 'publicado',
            ],
            [
                'code' => 'CMI-CUR-0004',
                'title' => 'Formación Integral para Agentes Inmobiliarios de Alto Rendimiento y Marketing PropTech',
                'slug' => 'formacion-agentes-inmobiliarios-marketing-proptech',
                'subtitle' => 'Captación en exclusiva, negociación persuasiva, fotografía con celular, campañas Meta/Google Ads, CRM inmobiliario y cierre ético sin fricciones.',
                'category' => 'marketing_ventas',
                'course_type' => 'curso',
                'modality' => 'virtual_en_vivo',
                'level' => 'basico',
                'duration_hours' => 20,
                'sessions_count' => 5,
                'schedule_text' => 'Lunes y Miércoles · 7:00 p.m. a 9:00 p.m.',
                'start_date' => date('Y-m-d', strtotime('+16 days')),
                'end_date' => date('Y-m-d', strtotime('+34 days')),
                'location' => 'Aula Virtual Interactiva en Vivo',
                'instructor_name' => 'Equipo Académico Consulta Mis Inmuebles',
                'instructor_title' => 'Especialistas en Corretaje, Marketing Digital Inmobiliario y Ventas',
                'instructor_bio' => 'Directores comerciales y estrategas PropTech con experiencia comprobada en colocación acelerada de vivienda usada, proyectos nuevos y locales comerciales.',
                'price' => 290000,
                'promo_price' => 220000,
                'price_note' => 'Descuento especial del 40% para agentes vinculados a la red CMI',
                'capacity' => 50,
                'certificate_included' => 'Si',
                'certificate_hours_label' => '20 horas certificadas con QR',
                'image' => 'academia-inmobiliaria-cmi.jpg',
                'summary' => 'Conviértete en un asesor inmobiliario profesional capaz de captar propiedades rentables, crear anuncios irresistibles y cerrar negocios con ética y respaldo legal.',
                'description' => '<p>El mercado inmobiliario actual premia a los agentes preparados, digitales y transparentes. Aprende nuestro método probado de <strong>captación profesional, presentación audiovisual, marketing en redes sociales, atención por WhatsApp Business y negociación gana-gana</strong>, cumpliendo la Ley 2300 de 2023 y el Estatuto del Consumidor.</p>',
                'target_audience' => 'Nuevos agentes inmobiliarios, corredores independientes, asesores comerciales y emprendedores del sector raíz',
                'objectives' => [
                    'Dominar guiones de captación en exclusiva y valoración comercial comparativa.',
                    'Crear anuncios persuasivos, reels y campañas geolocalizadas en Instagram, Facebook y Google.',
                    'Aplicar técnicas de calificación de clientes, manejo de objeciones y cierre documentado.',
                ],
                'syllabus' => [
                    ['module_title' => 'Módulo 1: Captación Profesional y Contrato de Corretaje', 'hours' => 5, 'topics' => ['Prospección de propietarios, manejo de objeciones y fijación de precio real', 'Contrato de corretaje (Arts. 1340–1346 C. de Co.) y protección de comisiones']],
                    ['module_title' => 'Módulo 2: Fotografía, Home Staging y Copywriting Inmobiliario', 'hours' => 5, 'topics' => ['Técnicas de foto y video vertical profesional con smartphone', 'Redacción persuasiva SEO y revistas digitales interactivas']],
                    ['module_title' => 'Módulo 3: Pauta Digital, CRM y Seguimiento Efectivo', 'hours' => 5, 'topics' => ['Segmentación en Meta Ads y cumplimiento de Ley 2300/2023 y Habeas Data', 'Gestión de agenda de visitas, seguimiento WhatsApp y embudo de cierre']],
                    ['module_title' => 'Módulo 4: Negociación y Acompañamiento al Cierre', 'hours' => 5, 'topics' => ['Oferta formal, negociación entre puntas, financiación bancaria y entrega de llaves']],
                ],
                'materials' => [
                    'Guiones probados de captación, seguimiento WhatsApp y manejo de objeciones.',
                    'Checklist de visita comercial y ficha de perfilamiento de comprador.',
                    'Certificado digital de 20 horas.',
                ],
                'legal_framework' => [
                    ['law' => 'Código de Comercio Arts. 1340–1346', 'title' => 'Contrato Mercantil de Corretaje'],
                    ['law' => 'Ley 2300 de 2023 y Ley 1480/2011', 'title' => 'Gestión Comercial Ética y Publicidad Veraz'],
                ],
                'faqs' => [
                    ['q' => '¿Necesito experiencia previa para iniciar?', 'a' => 'No. El programa inicia desde fundamentos prácticos y te lleva paso a paso hasta operar profesionalmente.'],
                ],
                'featured' => 'No',
                'status' => 'publicado',
            ],
            [
                'code' => 'CMI-CUR-0005',
                'title' => 'Taller Jurídico: Estudio de Títulos, Promesa de Compraventa, Escrituración y Tributaria',
                'slug' => 'taller-juridico-estudio-titulos-compraventa-tributaria',
                'subtitle' => 'Analiza certificados de tradición sin errores, detecta gravámenes ocultos, redacta promesas blindadas y calcula exactamente gastos notariales, registro y ganancia ocasional.',
                'category' => 'juridico',
                'course_type' => 'taller',
                'modality' => 'virtual_en_vivo',
                'level' => 'intermedio',
                'duration_hours' => 12,
                'sessions_count' => 3,
                'schedule_text' => 'Miércoles y Viernes · 6:30 p.m. a 8:30 p.m.',
                'start_date' => date('Y-m-d', strtotime('+18 days')),
                'end_date' => date('Y-m-d', strtotime('+27 days')),
                'location' => 'Virtual en Vivo · Cobertura Nacional',
                'instructor_name' => 'Fernando Andrés Pérez Alarcón',
                'instructor_title' => 'Abogado · Especialista en Derecho Inmobiliario y Notarial',
                'instructor_bio' => 'Asesor jurídico en compraventas, estudio de títulos, saneamiento registral, sucesiones y liquidación tributaria inmobiliaria.',
                'price' => 240000,
                'promo_price' => 180000,
                'price_note' => 'Incluye plantilla de liquidación de gastos notariales y retención 2026',
                'capacity' => 35,
                'certificate_included' => 'Si',
                'certificate_hours_label' => '12 horas jurídicas certificadas con QR',
                'image' => 'derecho-inmobiliario.png',
                'summary' => 'Aprende a blindar negocios de compraventa de bienes raíces en Colombia: lectura experta de folios de matrícula, arras, cláusula penal, notaría y tributación.',
                'description' => '<p>Un error en el estudio de títulos o en la promesa de compraventa puede costar millones o paralizar un crédito bancario. Este taller intensivo te enseña a leer certificados de tradición a 20 años, identificar embargos, patrimonio de familia, afectación a vivienda familiar e hipotecas, y liquidar con exactitud gastos notariales, boleta fiscal, retención del 1% y ganancia ocasional.</p>',
                'target_audience' => 'Abogados, agentes inmobiliarios, compradores, inversionistas y asistentes notariales',
                'objectives' => [
                    'Realizar lectura crítica de Certificados de Tradición y Libertad detectando alertas jurídicas.',
                    'Redactar promesas de compraventa conformes al Art. 1611 C.C. con arras y cláusula penal claras.',
                    'Calcular derechos notariales, impuesto de registro, retención en la fuente y ganancia ocasional.',
                ],
                'syllabus' => [
                    ['module_title' => 'Módulo 1: Lectura Experta de Certificados de Tradición (Ley 1579/2012)', 'hours' => 4, 'topics' => ['Falsa tradición, limitaciones de dominio, patrimonio de familia y vivienda familiar', 'Cancelación de hipotecas, sucesiones y verificación SARLAFT']],
                    ['module_title' => 'Módulo 2: Promesa de Compraventa, Arras y Escrituración', 'hours' => 4, 'topics' => ['Requisitos de validez (Art. 1611 C.C.), arras confirmatorias vs. penitenciales', 'Cierre notarial, créditos hipotecarios, leasing habitacional y entrega material']],
                    ['module_title' => 'Módulo 3: Tributación Inmobiliaria 2026', 'hours' => 4, 'topics' => ['Liquidación de notaría, registro, retención 1% (Art. 398 E.T.) y ganancia ocasional 15%', 'Impuesto de timbre en inmuebles >20.000 UVT y exenciones vivienda (5.000 UVT)']],
                ],
                'materials' => [
                    'Formato de informe de estudio de títulos y minuta blindada de promesa de compraventa.',
                    'Simulador práctico de gastos de escrituración y ganancia ocasional 2026.',
                    'Certificado digital verificable.',
                ],
                'legal_framework' => [
                    ['law' => 'Código Civil Arts. 1611 y 1849–1949', 'title' => 'Promesa y Compraventa de Inmuebles'],
                    ['law' => 'Ley 1579 de 2012 · Estatuto Tributario', 'title' => 'Registro Inmobiliario y Tributación'],
                ],
                'faqs' => [
                    ['q' => '¿Sirve si no soy abogado?', 'a' => 'Sí. Está explicado con lenguaje claro y casos prácticos ideales para agentes inmobiliarios, inversionistas y compradores.'],
                ],
                'featured' => 'No',
                'status' => 'publicado',
            ],
            [
                'code' => 'CMI-CUR-0006',
                'title' => 'Seminario Gratuito: Cómo Comprar, Vender o Invertir en Vivienda Segura en Colombia (2026)',
                'slug' => 'seminario-gratuito-comprar-vender-vivienda-segura-colombia',
                'subtitle' => 'Masterclass abierta sobre topes VIS/No VIS 2026, créditos hipotecarios vs. leasing, subsidios de vivienda, señales de alerta ante estafas y checklist legal.',
                'category' => 'financiero_tributario',
                'course_type' => 'webinar',
                'modality' => 'virtual_en_vivo',
                'level' => 'basico',
                'duration_hours' => 3,
                'sessions_count' => 1,
                'schedule_text' => 'Próximo Sábado · 10:00 a.m. a 1:00 p.m.',
                'start_date' => date('Y-m-d', strtotime('+7 days')),
                'end_date' => date('Y-m-d', strtotime('+7 days')),
                'location' => 'Transmisión Gratuita en Vivo (Cupos Limitados)',
                'instructor_name' => 'Fernando Andrés Pérez Alarcón',
                'instructor_title' => 'Gerente General · Consulta Mis Inmuebles S.A.S.',
                'instructor_bio' => 'Conferencista y asesor inmobiliario comprometido con la educación financiera y jurídica de las familias colombianas.',
                'price' => 0,
                'promo_price' => null,
                'price_note' => 'Acceso 100% gratuito con inscripción previa',
                'capacity' => 100,
                'certificate_included' => 'Si',
                'certificate_hours_label' => 'Constancia digital de asistencia (3 horas)',
                'image' => 'venta-y-compra-de-inmuebles.png',
                'summary' => 'Aprende gratis las claves prácticas para comprar tu primera vivienda, comparar crédito en pesos vs. UVR, evitar fraudes inmobiliarios y calcular tu presupuesto real 2026.',
                'description' => '<p>Una sesión magistral abierta al público donde resolveremos paso a paso las dudas más frecuentes al comprar o vender vivienda en Colombia durante 2026: <strong>topes VIS y VIP actualizados al SMMLV 2026, subsidios de Cajas de Compensación, cómo comparar crédito hipotecario en Pesos vs. UVR y Leasing Habitacional</strong>, gastos ocultos de escrituración y cómo verificar documentos para jamás caer en estafas.</p>',
                'target_audience' => 'Familias compradoras de vivienda, propietarios vendedores, jóvenes inversionistas y colombianos en el exterior',
                'objectives' => [
                    'Calcular tu capacidad real de compra, cuota inicial y gastos de cierre en 2026.',
                    'Distinguir cuándo conviene crédito hipotecario en pesos, UVR o leasing habitacional.',
                    'Aplicar un checklist de 7 pasos antifraude antes de entregar cualquier suma de dinero.',
                ],
                'syllabus' => [
                    ['module_title' => 'Bloque 1: Financiación, Subsidios y Topes VIS 2026', 'hours' => 1, 'topics' => ['Ley 546/1999: topes LTV 80% VIS / 70% No VIS y regla del 30% de ingresos', 'Pesos vs. UVR vs. Leasing Habitacional y abonos extraordinarios']],
                    ['module_title' => 'Bloque 2: Checklist Legal Antifraude y Gastos de Cierre', 'hours' => 2, 'topics' => ['Verificación de Certificado de Tradición, identidad y avalúo comercial', 'Sesión de preguntas y respuestas en vivo con casos de los asistentes']],
                ],
                'materials' => [
                    'Acceso a nuestros 10 simuladores inmobiliarios gratuitos en línea.',
                    'Guía PDF "Checklist de 7 pasos para comprar vivienda segura en Colombia".',
                    'Constancia digital de participación.',
                ],
                'legal_framework' => [
                    ['law' => 'Ley 546 de 1999 (Ley de Vivienda)', 'title' => 'Financiación de Vivienda y Límites de Cuota'],
                    ['law' => 'Ley 1480 de 2011', 'title' => 'Derechos del Comprador de Vivienda'],
                ],
                'faqs' => [
                    ['q' => '¿Realmente es 100% gratuito?', 'a' => 'Sí. Solo debes registrar tu cupo en el formulario de esta página para recibir el enlace de acceso en tu correo y WhatsApp.'],
                ],
                'featured' => 'Si',
                'status' => 'publicado',
            ],
        ];

        $inserted = 0;
        foreach ($defaults as $item) {
            if (Course::withTrashed()->where('slug', $item['slug'])->exists()) {
                continue;
            }
            Course::create([
                'code' => $item['code'],
                'title' => $item['title'],
                'slug' => $item['slug'],
                'subtitle' => $item['subtitle'],
                'category' => $item['category'],
                'course_type' => $item['course_type'],
                'modality' => $item['modality'],
                'level' => $item['level'],
                'duration_hours' => $item['duration_hours'],
                'sessions_count' => $item['sessions_count'],
                'schedule_text' => $item['schedule_text'],
                'start_date' => $item['start_date'],
                'end_date' => $item['end_date'],
                'location' => $item['location'],
                'instructor_name' => $item['instructor_name'],
                'instructor_title' => $item['instructor_title'],
                'instructor_bio' => $item['instructor_bio'],
                'price' => $item['price'],
                'promo_price' => $item['promo_price'],
                'price_note' => $item['price_note'],
                'capacity' => $item['capacity'],
                'certificate_included' => $item['certificate_included'],
                'certificate_hours_label' => $item['certificate_hours_label'],
                'image' => $item['image'],
                'summary' => $item['summary'],
                'description' => $item['description'],
                'target_audience' => $item['target_audience'],
                'objectives_json' => json_encode($item['objectives'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'syllabus_json' => json_encode($item['syllabus'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'materials_json' => json_encode($item['materials'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'legal_framework_json' => json_encode($item['legal_framework'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'faqs_json' => json_encode($item['faqs'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'featured' => $item['featured'],
                'status' => $item['status'],
                'active' => 'Si',
                'creator_id' => $actorId,
            ]);
            $inserted++;
        }

        return $inserted;
    }
}
