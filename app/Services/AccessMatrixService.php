<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Position;
use App\Models\Role;
use App\Models\Speciality;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AccessMatrixService
{
    public const SESSION_PREVIEW_KEY = 'cmi_preview_role_slug';
    public const CONFIG_FILE = 'cmi_access_matrix.json';

    public const SUPER_ADMIN_SLUGS = ['administrador', 'gerente', 'ceo', 'director'];

    public const LEVELS = [
        'none' => ['label' => 'Sin Acceso', 'short' => 'No', 'rank' => 0, 'bg' => '#f1f5f9', 'color' => '#64748b'],
        'read' => ['label' => 'Solo Consulta', 'short' => 'Lectura', 'rank' => 1, 'bg' => '#e0f2fe', 'color' => '#0369a1'],
        'operate' => ['label' => 'Operativo (Crear/Editar)', 'short' => 'Operar', 'rank' => 2, 'bg' => '#fef3c7', 'color' => '#92400e'],
        'manage' => ['label' => 'Gestión Completa', 'short' => 'Gestionar', 'rank' => 3, 'bg' => '#dcfce7', 'color' => '#166534'],
        'full' => ['label' => 'Control Total', 'short' => 'Total', 'rank' => 4, 'bg' => '#14532d', 'color' => '#ffffff'],
    ];

    /**
     * Catálogo oficial de los 26 módulos del Backoffice agrupados en las 5 Áreas Corporativas.
     */
    public const MODULES = [
        // 1. GERENCIA
        'dashboard' => [
            'label' => 'Dashboard y Analítica',
            'area' => '1 · Gerencia',
            'icon' => 'dashboard',
            'desc' => 'Panel principal, estadísticas, calendario y accesos directos según rol.',
            'routes' => ['backoffice.administracion.*', 'backoffice.analytics.*'],
            'models' => ['Admin'],
        ],
        'agencias' => [
            'label' => 'Agencias / Inmobiliaria',
            'area' => '1 · Gerencia',
            'icon' => 'business',
            'desc' => 'Datos corporativos, cuentas bancarias institucionales y sedes.',
            'routes' => ['backoffice.agency.*', 'backoffice.typeagency.*'],
            'models' => ['Agency', 'TypeAgency', 'Company', 'TypeCompany'],
        ],
        'juridica_modelos' => [
            'label' => 'Jurídica · Modelos Dinámicos (658)',
            'area' => '1 · Gerencia',
            'icon' => 'description',
            'desc' => 'Biblioteca maestra de modelos jurídicos dinámicos y parametrización.',
            'routes' => ['backoffice.juridica.documentos.*'],
            'models' => ['LegalDocumentTemplate', 'Format'],
        ],
        'juridica_contrataciones' => [
            'label' => 'Jurídica · Contrataciones y Operaciones',
            'area' => '1 · Gerencia',
            'icon' => 'gavel',
            'desc' => 'Venta, Arriendo, Corretaje, Avalúos R.A.A., Servicios Profesionales y registros históricos.',
            'routes' => ['backoffice.juridica.contrataciones.*', 'backoffice.management.*', 'backoffice.lease.*', 'backoffice.sale.*', 'backoffice.swap.*'],
            'models' => ['LegalContract', 'Contract', 'Management', 'Lease', 'Sale', 'Swap', 'Offer', 'Business'],
        ],
        'juridica_constancias' => [
            'label' => 'Jurídica · Constancias y Paz y Salvos',
            'area' => '1 · Gerencia',
            'icon' => 'verified_user',
            'desc' => 'Paz y salvos con/sin P.H., buen arrendatario, mudanzas, DIAN, preavisos y QR.',
            'routes' => ['backoffice.juridica.constancias.*'],
            'models' => ['LegalCertificate'],
        ],
        'juridica_firmas' => [
            'label' => 'Jurídica · Firmas Electrónicas',
            'area' => '1 · Gerencia',
            'icon' => 'border_color',
            'desc' => 'Sobres de firma electrónica remota (Ley 527/1999) y firma gerencial.',
            'routes' => ['backoffice.juridica.firmas.*'],
            'models' => ['SignatureEnvelope'],
        ],
        'agenda' => [
            'label' => 'Agenda de Visitas y Citas',
            'area' => '1 · Gerencia',
            'icon' => 'event',
            'desc' => 'Programación de visitas a inmuebles, citas en oficina y Google Calendar.',
            'routes' => ['backoffice.agenda.*', 'backoffice.appointment.*', 'backoffice.typeappointment.*'],
            'models' => ['Appointment', 'TypeAppointment', 'CmiAppointment'],
        ],
        'notificaciones_propias' => [
            'label' => 'Mi Perfil y Mis Notificaciones',
            'area' => '1 · Gerencia',
            'icon' => 'inbox',
            'desc' => 'Bandeja personal de notificaciones, cambio de contraseña y perfil propio.',
            'routes' => ['backoffice.notification.inbox', 'backoffice.notification.mark*', 'backoffice.notification.unread_summary', 'backoffice.user.profile*', 'backoffice.profile.*'],
            'models' => [],
            'always_allowed' => true,
        ],

        // 2. ADMINISTRACIÓN
        'inmuebles' => [
            'label' => 'Inmuebles (Propiedades)',
            'area' => '2 · Administración',
            'icon' => 'location_city',
            'desc' => 'Portafolio de propiedades, fichas técnicas PDF, galería, servicios públicos y propietarios.',
            'routes' => ['backoffice.property.*', 'backoffice.states', 'backoffice.cities', 'backoffice.neighborhoods'],
            'models' => ['Property'],
        ],
        'novedades' => [
            'label' => 'Novedades de Inmuebles',
            'area' => '2 · Administración',
            'icon' => 'assignment_late',
            'desc' => 'Registro de novedades con fecha/hora, evidencias digitales, envío manual y reportes.',
            'routes' => ['backoffice.novedades.*'],
            'models' => ['PropertyNovelty'],
        ],
        'catalogos_inmuebles' => [
            'label' => 'Catálogos, Atributos y Entidades',
            'area' => '2 · Administración',
            'icon' => 'label',
            'desc' => 'Categorías, estados, estratos, atributos internos/externos/sector, complejos y entidades.',
            'routes' => [
                'backoffice.category.*', 'backoffice.status.*', 'backoffice.condition.*', 'backoffice.stratum.*',
                'backoffice.zone.*', 'backoffice.typearea.*', 'backoffice.tag.*',
                'backoffice.internalattribute.*', 'backoffice.externalattribute.*', 'backoffice.industryattribute.*',
                'backoffice.entity.*', 'backoffice.typeentity.*', 'backoffice.complex.*', 'backoffice.copropiedades.*', 'backoffice.typecomplex.*',
            ],
            'models' => [
                'Category', 'Status', 'Condition', 'Stratum', 'Zone', 'TypeArea', 'Tag',
                'InternalAttribute', 'ExternalAttribute', 'IndustryAttribute', 'Attribute', 'TypeAttribute',
                'Entity', 'TypeEntity', 'Complex', 'TypeComplex',
            ],
        ],
        'inventarios_portales' => [
            'label' => 'Inventarios y Publicaciones',
            'area' => '2 · Administración',
            'icon' => 'assignment',
            'desc' => 'Actas de inventario fotográfico con/sin P.H. y publicación en portales.',
            'routes' => ['backoffice.inventory.*', 'backoffice.typeinventory.*', 'backoffice.publication.*', 'backoffice.typepublication.*'],
            'models' => ['Inventory', 'TypeInventory', 'Publication', 'TypePublication'],
        ],
        'servicios_enseres' => [
            'label' => 'Servicios Profesionales y Enseres',
            'area' => '2 · Administración',
            'icon' => 'star',
            'desc' => 'Portafolio de servicios legales/técnicos (Avalúos, Pintor, Jurídica) y tienda de enseres.',
            'routes' => ['backoffice.service.*', 'backoffice.typeservice.*', 'backoffice.product.*', 'backoffice.typeproduct.*'],
            'models' => ['Service', 'TypeService', 'Product', 'TypeProduct'],
        ],
        'cursos_academia' => [
            'label' => 'Cursos y Capacitaciones (Academia)',
            'area' => '2 · Administración',
            'icon' => 'school',
            'desc' => 'Gestión de cursos, diplomados, inscritos y emisión de certificados QR.',
            'routes' => ['backoffice.cursos.*'],
            'models' => ['Course', 'CourseEnrollment'],
        ],
        'crm_pqrsf' => [
            'label' => 'CRM, PQRSF, Encuestas y Boletín',
            'area' => '2 · Administración',
            'icon' => 'headset_mic',
            'desc' => 'Atención al cliente PQRSF, envío masivo de notificaciones, encuestas, suscriptores y formularios.',
            'routes' => [
                'backoffice.pqrsf.*', 'backoffice.notification.index', 'backoffice.notification.create',
                'backoffice.notification.store', 'backoffice.notification.edit', 'backoffice.notification.update',
                'backoffice.notification.show', 'backoffice.notification.destroy', 'backoffice.typenotification.*',
                'backoffice.survey.*', 'backoffice.survey_question.*', 'backoffice.survey_response.*',
                'backoffice.subscription.*', 'backoffice.form.*', 'backoffice.typeform.*',
            ],
            'models' => ['Notification', 'TypeNotification', 'Survey', 'Form', 'TypeForm', 'Contact', 'Message', 'Suggestion'],
        ],
        'marketing_web' => [
            'label' => 'Portal Web, Marketing y Blog SEO',
            'area' => '2 · Administración',
            'icon' => 'campaign',
            'desc' => 'Reseñas Google, Popup, Banners, Noticias/Blog, Glosario, FAQ y Redes Sociales.',
            'routes' => [
                'backoffice.review.*', 'backoffice.popup_banner.*', 'backoffice.banner.*', 'backoffice.typebanner.*',
                'backoffice.post.*', 'backoffice.categorypost.*', 'backoffice.attributepost.*', 'backoffice.tagpost.*',
                'backoffice.commentpost.*', 'backoffice.glossary.*', 'backoffice.typeglossary.*',
                'backoffice.faq.*', 'backoffice.socialnetwork.*', 'backoffice.watermark.*',
                'backoffice.sistemas.seo*',
            ],
            'models' => [
                'Banner', 'TypeBanner', 'Post', 'CategoryPost', 'AttributePost', 'TagPost', 'CommentPost',
                'Comment', 'Glossary', 'TypeGlossary', 'SocialNetwork', 'Watermark', 'Meta',
            ],
        ],

        // 3. CONTABILIDAD
        'contabilidad_puc' => [
            'label' => 'Contabilidad (PUC NIIF Colombia)',
            'area' => '3 · Contabilidad',
            'icon' => 'account_balance_wallet',
            'desc' => 'Plan Único de Cuentas, Libro Diario, Partida Doble, Facturas CxC/CxP y Estados Financieros.',
            'routes' => ['backoffice.contabilidad.*'],
            'models' => ['Invoice', 'InvoiceMeta', 'TypeInvoice'],
        ],
        'recaudos_pagos' => [
            'label' => 'Recaudos y Pagos en Línea',
            'area' => '3 · Contabilidad',
            'icon' => 'payment',
            'desc' => 'Control de recaudos, pagos PSE/Wompi/ePayco/MercadoPago y conciliación.',
            'routes' => ['backoffice.payment.*'],
            'models' => ['Payment'],
        ],
        'recibos_caja' => [
            'label' => 'Recibos de Caja (PDF)',
            'area' => '3 · Contabilidad',
            'icon' => 'receipt',
            'desc' => 'Emisión y control de recibos de caja oficiales firmados por gerencia.',
            'routes' => ['backoffice.cashreceipt.*'],
            'models' => ['CashReceipt'],
        ],
        'bancos_comisiones' => [
            'label' => 'Bancos, Pasarelas y Comisiones',
            'area' => '3 · Contabilidad',
            'icon' => 'account_balance',
            'desc' => 'Pasarelas de pago Colombia, bancos, comisiones inmobiliarias, monedas y períodos.',
            'routes' => ['backoffice.paymentgateway.*', 'backoffice.bank.*', 'backoffice.commission.*', 'backoffice.typecommission.*', 'backoffice.currency.*', 'backoffice.typeperiod.*'],
            'models' => ['Bank', 'Commission', 'TypeCommission', 'Currency', 'TypePeriod'],
        ],

        // 4. NÓMINA Y TALENTO HUMANO
        'rrhh_nomina' => [
            'label' => 'Nómina y RRHH 2026 (Ley 2466)',
            'area' => '4 · Nómina',
            'icon' => 'payments',
            'desc' => 'Contratos laborales (8 clases), liquidación de nómina, licencias, disciplinarios, RIT y simulador.',
            'routes' => ['backoffice.rrhh.*'],
            'models' => ['HrContract', 'HrPayroll'],
        ],
        'personal_usuarios' => [
            'label' => 'Usuarios, Carnets, Cargos y Espec.',
            'area' => '4 · Nómina',
            'icon' => 'group',
            'desc' => 'Gestión de usuarios, agentes, clientes, carnets corporativos QR, cargos y especialidades.',
            'routes' => ['backoffice.user.index', 'backoffice.user.create', 'backoffice.user.store', 'backoffice.user.show', 'backoffice.user.show_detail', 'backoffice.user.edit', 'backoffice.user.update', 'backoffice.user.destroy', 'backoffice.user.destroy_ajax', 'backoffice.user.restore', 'backoffice.user.authority*', 'backoffice.user.carnet*', 'backoffice.user.assign_*', 'backoffice.position.*', 'backoffice.speciality.*', 'backoffice.gender.*'],
            'models' => ['User', 'Position', 'Speciality', 'Gender', 'TypeDocument', 'TypePeople'],
        ],

        // 5. SISTEMAS
        'sistemas_infra' => [
            'label' => 'Sistemas TI, Activos y Auditoría',
            'area' => '5 · Sistemas',
            'icon' => 'memory',
            'desc' => 'Salud del servidor, CMDB activos/dominios, mesa de ayuda TI, logs y mantenimiento.',
            'routes' => ['backoffice.sistemas.index', 'backoffice.sistemas.maintenance', 'backoffice.sistemas.report.*', 'backoffice.sistemas.assets*', 'backoffice.sistemas.tickets*', 'backoffice.sistemas.audit'],
            'models' => ['Module'],
        ],
        'sistemas_parametros' => [
            'label' => 'Parámetros 2020–2026, Variables y SEO',
            'area' => '5 · Sistemas',
            'icon' => 'tune',
            'desc' => 'Centro de parámetros legales Colombia (SMMLV, UVT, IPC), variables dinámicas, códigos de barras y Centro SEO / Google Search Console.',
            'routes' => ['backoffice.sistemas.settings*', 'backoffice.sistemas.variables*', 'backoffice.barcodes.*', 'backoffice.sistemas.seo*'],
            'models' => ['DynamicVariable'],
        ],
        'seguridad_roles' => [
            'label' => 'Seguridad, Matriz RBAC, Roles y Permisos',
            'area' => '5 · Sistemas',
            'icon' => 'security',
            'desc' => 'Administración de roles, permisos, matriz de accesos y simulador de pruebas por rol.',
            'routes' => ['backoffice.role.*', 'backoffice.permission.*', 'backoffice.sistemas.access_matrix*'],
            'models' => ['Role', 'Permission'],
        ],
        'maestros_geografia' => [
            'label' => 'Maestros de Geografía y Vías',
            'area' => '5 · Sistemas',
            'icon' => 'map',
            'desc' => 'Países, departamentos, ciudades, corregimientos, barrios y tipos de dirección.',
            'routes' => ['backoffice.country.*', 'backoffice.state.*', 'backoffice.city.*', 'backoffice.inspection.*', 'backoffice.neighborhood.*', 'backoffice.typedirection.*'],
            'models' => ['Country', 'State', 'City', 'Inspection', 'Neighborhood', 'TypeDirection'],
        ],
    ];

    /**
     * Alias de slugs existentes o legados hacia el perfil canónico correspondiente.
     */
    public const ROLE_ALIASES = [
        'ceo' => 'gerente',
        'director' => 'gerente',
        'socio' => 'gerente',
        'juridico' => 'abogado',
        'auxiliar-contable' => 'contador',
        'facturador' => 'contador',
        'broker' => 'agente',
        'comerciante' => 'agente',
        'comunicador' => 'marketing',
        'vendedor' => 'propietario',
        'arrendador' => 'propietario',
        'inversor' => 'propietario',
        'comprador' => 'arrendatario',
        'cliente' => 'arrendatario',
        'deudor' => 'arrendatario',
        'agencia' => 'referente',
        'constructora' => 'referente',
        'aseguradora' => 'referente',
        'asegurador' => 'referente',
        'interventor' => 'profesional',
        'obrero' => 'profesional',
        'decorador' => 'profesional',
        'ferreteria' => 'profesional',
        'interesado' => 'visitante',
        'suscriptor' => 'visitante',
        'visitador' => 'visitante',
    ];

    /**
     * Perfiles canónicos de Roles de la plataforma inmobiliaria, con sus permisos coherentes por módulo,
     * cargos recomendados y especialidades asociadas.
     */
    public static function defaultRoleProfiles(): array
    {
        $allFull = [];
        foreach (array_keys(self::MODULES) as $mk) {
            $allFull[$mk] = 'full';
        }

        return [
            'administrador' => [
                'name' => 'Administrador',
                'category' => 'Dirección y Control Total',
                'color' => '#14532d',
                'bg' => '#dcfce7',
                'icon' => 'admin_panel_settings',
                'description' => 'Control total de todos los módulos, finanzas, jurídica, nómina, seguridad y sistemas.',
                'positions' => ['Administrador General', 'Director Operativo'],
                'specialities' => ['Ingeniería de Sistemas', 'Administración de Empresas'],
                'modules' => $allFull,
            ],
            'gerente' => [
                'name' => 'Gerente',
                'category' => 'Dirección y Control Total',
                'color' => '#065f46',
                'bg' => '#d1fae5',
                'icon' => 'workspace_premium',
                'description' => 'Representación legal y acceso total a todas las áreas corporativas igual que Administrador.',
                'positions' => ['Gerente General', 'Gerente Propietario', 'Director Comercial'],
                'specialities' => ['Avaluador Certificado R.A.A.', 'Abogado(a)', 'Administrador(a) de Propiedad Horizontal', 'Ingeniero(a) de Sistemas'],
                'modules' => $allFull,
            ],
            'contador' => [
                'name' => 'Contador(a)',
                'category' => 'Contabilidad, Finanzas y Nómina',
                'color' => '#0369a1',
                'bg' => '#e0f2fe',
                'icon' => 'account_balance_wallet',
                'description' => 'Acceso especializado a Contabilidad PUC NIIF, Recaudos, Recibos de Caja, Bancos, Comisiones y Nómina.',
                'positions' => ['Contador Público', 'Coordinador Administrativo y Cartera', 'Auxiliar Contable'],
                'specialities' => ['Contaduría Pública', 'Finanzas e Impuestos', 'Revisoría Fiscal'],
                'modules' => [
                    'dashboard' => 'read',
                    'notificaciones_propias' => 'manage',
                    'contabilidad_puc' => 'manage',
                    'recaudos_pagos' => 'manage',
                    'recibos_caja' => 'manage',
                    'bancos_comisiones' => 'manage',
                    'rrhh_nomina' => 'manage',
                    'juridica_constancias' => 'operate',
                    'juridica_contrataciones' => 'read',
                    'sistemas_parametros' => 'read',
                ],
            ],
            'abogado' => [
                'name' => 'Abogado(a) Jurídico',
                'category' => 'Jurídica y Contrataciones',
                'color' => '#4338ca',
                'bg' => '#e0e7ff',
                'icon' => 'gavel',
                'description' => 'Gestión integral de Modelos Dinámicos (658), Contrataciones, Constancias, Firmas Electrónicas y PQRSF.',
                'positions' => ['Abogado Inmobiliario', 'Asesor Jurídico'],
                'specialities' => ['Abogado(a)', 'Derecho Inmobiliario', 'Derecho Notarial y Registral', 'Propiedad Horizontal'],
                'modules' => [
                    'dashboard' => 'read',
                    'notificaciones_propias' => 'manage',
                    'juridica_modelos' => 'manage',
                    'juridica_contrataciones' => 'manage',
                    'juridica_constancias' => 'manage',
                    'juridica_firmas' => 'manage',
                    'agenda' => 'operate',
                    'inmuebles' => 'read',
                    'novedades' => 'operate',
                    'inventarios_portales' => 'operate',
                    'crm_pqrsf' => 'operate',
                    'sistemas_parametros' => 'read',
                    'personal_usuarios' => 'read',
                ],
            ],
            'secretario' => [
                'name' => 'Secretario(a)',
                'category' => 'Administración y Operaciones',
                'color' => '#0f766e',
                'bg' => '#ccfbf1',
                'icon' => 'support_agent',
                'description' => 'Soporte operativo en Agenda, Inmuebles, Novedades, Inventarios, Constancias, PQRSF, Recibos y Usuarios.',
                'positions' => ['Coordinador Administrativo y Cartera', 'Secretaria / Asistente Administrativo'],
                'specialities' => ['Gestión Documental', 'Atención al Cliente', 'Administración Inmobiliaria'],
                'modules' => [
                    'dashboard' => 'read',
                    'notificaciones_propias' => 'manage',
                    'agenda' => 'manage',
                    'inmuebles' => 'operate',
                    'novedades' => 'operate',
                    'inventarios_portales' => 'operate',
                    'servicios_enseres' => 'operate',
                    'cursos_academia' => 'operate',
                    'crm_pqrsf' => 'manage',
                    'juridica_constancias' => 'operate',
                    'juridica_contrataciones' => 'operate',
                    'juridica_firmas' => 'operate',
                    'recaudos_pagos' => 'operate',
                    'recibos_caja' => 'operate',
                    'personal_usuarios' => 'operate',
                ],
            ],
            'agente' => [
                'name' => 'Agente Inmobiliario',
                'category' => 'Comercial e Inmobiliaria',
                'color' => '#15803d',
                'bg' => '#dcfce7',
                'icon' => 'real_estate_agent',
                'description' => 'Gestión comercial de Inmuebles, Agenda de visitas, Novedades, Inventarios, Contratos y Constancias.',
                'positions' => ['Agente Inmobiliario Superior (Senior)', 'Agente Inmobiliario', 'Director Comercial'],
                'specialities' => ['Corretaje Inmobiliario', 'Asesor Comercial Inmobiliario', 'Asesor de Seguros'],
                'modules' => [
                    'dashboard' => 'read',
                    'notificaciones_propias' => 'manage',
                    'agenda' => 'operate',
                    'inmuebles' => 'operate',
                    'novedades' => 'operate',
                    'inventarios_portales' => 'operate',
                    'juridica_contrataciones' => 'operate',
                    'juridica_constancias' => 'operate',
                    'juridica_firmas' => 'operate',
                    'servicios_enseres' => 'read',
                    'cursos_academia' => 'read',
                    'personal_usuarios' => 'operate',
                ],
            ],
            'avaluador' => [
                'name' => 'Avaluador(a) R.A.A.',
                'category' => 'Avalúos Certificados R.A.A.',
                'color' => '#6d28d9',
                'bg' => '#ede9fe',
                'icon' => 'assessment',
                'description' => 'Especializado en inspecciones, agenda técnica, contratos de avalúos R.A.A., constancias y firmas.',
                'positions' => ['Perito Avaluador Certificado R.A.A.'],
                'specialities' => ['Avaluador Certificado en el R.A.A. y E.R.A. en el A.N.A.', 'Arquitectura', 'Ingeniería Civil'],
                'modules' => [
                    'dashboard' => 'read',
                    'notificaciones_propias' => 'manage',
                    'agenda' => 'operate',
                    'inmuebles' => 'read',
                    'novedades' => 'operate',
                    'juridica_contrataciones' => 'operate',
                    'juridica_constancias' => 'operate',
                    'juridica_firmas' => 'operate',
                    'servicios_enseres' => 'read',
                ],
            ],
            'administrador-ph' => [
                'name' => 'Administrador(a) P.H.',
                'category' => 'Propiedad Horizontal (Ley 675)',
                'color' => '#1d4ed8',
                'bg' => '#dbeafe',
                'icon' => 'domain',
                'description' => 'Administración de copropiedades: novedades, paz y salvos P.H., mudanzas, inventarios, PQRSF y recaudos.',
                'positions' => ['Administrador de Propiedad Horizontal'],
                'specialities' => ['Administrador(a) de Propiedad Horizontal', 'SG-SST y Convivencia P.H.'],
                'modules' => [
                    'dashboard' => 'read',
                    'notificaciones_propias' => 'manage',
                    'agenda' => 'operate',
                    'inmuebles' => 'operate',
                    'novedades' => 'manage',
                    'inventarios_portales' => 'operate',
                    'juridica_constancias' => 'manage',
                    'juridica_contrataciones' => 'operate',
                    'juridica_firmas' => 'operate',
                    'crm_pqrsf' => 'operate',
                    'recaudos_pagos' => 'read',
                    'recibos_caja' => 'operate',
                ],
            ],
            'marketing' => [
                'name' => 'Marketing y Contenidos',
                'category' => 'Marketing y Portal Web',
                'color' => '#9333ea',
                'bg' => '#f3e8ff',
                'icon' => 'campaign',
                'description' => 'Gestión del Portal Web, Blog SEO, Reseñas Google, Popups, Banners, Cursos, Servicios y Boletín.',
                'positions' => ['Productor Audiovisual y Fotógrafo Inmobiliario', 'Community Manager / Marketing'],
                'specialities' => ['Marketing Digital Inmobiliario', 'Fotografía y Video Profesional', 'Diseño Gráfico'],
                'modules' => [
                    'dashboard' => 'read',
                    'notificaciones_propias' => 'manage',
                    'marketing_web' => 'manage',
                    'cursos_academia' => 'manage',
                    'servicios_enseres' => 'operate',
                    'inmuebles' => 'read',
                    'crm_pqrsf' => 'operate',
                ],
            ],
            'sistemas' => [
                'name' => 'Sistemas / TI',
                'category' => 'Tecnología e Infraestructura',
                'color' => '#0f172a',
                'bg' => '#e2e8f0',
                'icon' => 'memory',
                'description' => 'Administración técnica de infraestructura, CMDB, tickets TI, logs, parámetros, variables, geografía y roles.',
                'positions' => ['Ingeniero de Sistemas / Soporte TI'],
                'specialities' => ['Ingeniero(a) de Sistemas', 'Desarrollo Web', 'Ciberseguridad'],
                'modules' => [
                    'dashboard' => 'read',
                    'notificaciones_propias' => 'manage',
                    'sistemas_infra' => 'manage',
                    'sistemas_parametros' => 'manage',
                    'seguridad_roles' => 'manage',
                    'maestros_geografia' => 'manage',
                    'catalogos_inmuebles' => 'manage',
                    'marketing_web' => 'operate',
                ],
            ],
            'profesional' => [
                'name' => 'Profesional / Técnico Aliado',
                'category' => 'Servicios Técnicos y Obras',
                'color' => '#c2410c',
                'bg' => '#ffedd5',
                'icon' => 'handyman',
                'description' => 'Contratistas técnicos (pintores, plomeros, arquitectos, mantenimiento) para agenda, novedades y firmas.',
                'positions' => ['Pintor Profesional / Técnico de Mantenimiento', 'Contratista Aliado'],
                'specialities' => ['Pintura y Acabados', 'Mantenimiento Locativo', 'Electricidad / Plomería', 'Arquitectura'],
                'modules' => [
                    'dashboard' => 'read',
                    'notificaciones_propias' => 'manage',
                    'agenda' => 'read',
                    'novedades' => 'operate',
                    'servicios_enseres' => 'read',
                    'juridica_contrataciones' => 'read',
                    'juridica_firmas' => 'read',
                ],
            ],
            'propietario' => [
                'name' => 'Propietario / Vendedor',
                'category' => 'Portal Propietarios',
                'color' => '#b45309',
                'bg' => '#fef3c7',
                'icon' => 'home',
                'description' => 'Consulta de sus inmuebles consignados, novedades reportadas, pagos, constancias y firmas.',
                'positions' => [],
                'specialities' => ['Propietario / Inversionista'],
                'modules' => [
                    'dashboard' => 'read',
                    'notificaciones_propias' => 'manage',
                    'inmuebles' => 'read',
                    'novedades' => 'read',
                    'juridica_constancias' => 'read',
                    'juridica_firmas' => 'read',
                    'recaudos_pagos' => 'read',
                ],
            ],
            'arrendatario' => [
                'name' => 'Arrendatario / Cliente / Deudor',
                'category' => 'Portal Clientes',
                'color' => '#0284c7',
                'bg' => '#e0f2fe',
                'icon' => 'person',
                'description' => 'Acceso de autoservicio a sus pagos, agenda de visitas, constancias, paz y salvos y PQRSF.',
                'positions' => [],
                'specialities' => ['Cliente / Arrendatario'],
                'modules' => [
                    'dashboard' => 'read',
                    'notificaciones_propias' => 'manage',
                    'agenda' => 'read',
                    'recaudos_pagos' => 'read',
                    'juridica_constancias' => 'read',
                    'crm_pqrsf' => 'operate',
                ],
            ],
            'referente' => [
                'name' => 'Referente / Aliado Comercial',
                'category' => 'Aliados Comerciales',
                'color' => '#475569',
                'bg' => '#f1f5f9',
                'icon' => 'handshake',
                'description' => 'Aliados, agencias o constructoras con consulta de portafolio inmobiliario, agenda y servicios.',
                'positions' => [],
                'specialities' => ['Referidor Comercial', 'Constructora / Inmobiliaria Aliada'],
                'modules' => [
                    'dashboard' => 'read',
                    'notificaciones_propias' => 'manage',
                    'inmuebles' => 'read',
                    'agenda' => 'read',
                    'servicios_enseres' => 'read',
                ],
            ],
            'visitante' => [
                'name' => 'Visitante / Interesado / Suscriptor',
                'category' => 'Acceso Básico',
                'color' => '#64748b',
                'bg' => '#f8fafc',
                'icon' => 'person_outline',
                'description' => 'Acceso básico limitado al panel de bienvenida, su perfil y sus notificaciones.',
                'positions' => [],
                'specialities' => [],
                'modules' => [
                    'dashboard' => 'read',
                    'notificaciones_propias' => 'manage',
                ],
            ],
        ];
    }

    /**
     * Carga la configuración persistida (sobreescrituras de matriz + asociaciones personalizadas).
     */
    protected static ?array $cachedConfig = null;

    public static function loadConfig(): array
    {
        if (self::$cachedConfig !== null) {
            return self::$cachedConfig;
        }
        $path = storage_path('app/' . self::CONFIG_FILE);
        $data = ['role_modules' => [], 'position_roles' => [], 'speciality_roles' => []];
        if (is_file($path)) {
            try {
                $dec = json_decode((string) @file_get_contents($path), true);
                if (is_array($dec)) {
                    $data = array_merge($data, $dec);
                }
            } catch (\Throwable $e) {
            }
        }
        self::$cachedConfig = $data;
        return $data;
    }

    public static function saveConfig(array $config): void
    {
        $dir = storage_path('app');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents(
            $dir . DIRECTORY_SEPARATOR . self::CONFIG_FILE,
            json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
        self::$cachedConfig = $config;
    }

    public static function resetConfig(): void
    {
        $path = storage_path('app/' . self::CONFIG_FILE);
        if (is_file($path)) {
            @unlink($path);
        }
        self::$cachedConfig = null;
    }

    /**
     * Normaliza un slug de rol hacia su perfil canónico (soporta alias legados).
     */
    public static function canonicalRoleSlug(string $slug): string
    {
        $clean = Str::slug(trim($slug), '-');
        if (isset(self::ROLE_ALIASES[$clean])) {
            return self::ROLE_ALIASES[$clean];
        }
        return $clean;
    }

    /**
     * Verifica si el usuario REAL (ignorando cualquier simulación activa) es Administrador o Gerente.
     */
    public static function realUserIsSuperAdmin(?User $user): bool
    {
        if (!$user) {
            return false;
        }
        try {
            $roles = $user->relationLoaded('roles') ? $user->roles : $user->roles()->get();
            foreach ($roles as $r) {
                $sl = Str::slug((string) ($r->slug ?: $r->name), '-');
                if (in_array($sl, self::SUPER_ADMIN_SLUGS, true)) {
                    return true;
                }
            }
        } catch (\Throwable $e) {
        }
        return false;
    }

    /**
     * Devuelve el slug del rol actualmente simulado (solo válido para Admins/Gerentes reales).
     */
    public static function activePreviewRole(?User $user = null): ?string
    {
        $user = $user ?: auth()->user();
        if (!$user || !self::realUserIsSuperAdmin($user)) {
            return null;
        }
        try {
            $val = trim((string) session(self::SESSION_PREVIEW_KEY, ''));
            return $val !== '' ? $val : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function isPreviewActive(?User $user = null): bool
    {
        return self::activePreviewRole($user) !== null;
    }

    public static function activePreviewMeta(?User $user = null): ?array
    {
        $slug = self::activePreviewRole($user);
        if (!$slug) {
            return null;
        }
        $profiles = self::effectiveRoleProfiles();
        $canon = self::canonicalRoleSlug($slug);
        if (isset($profiles[$slug])) {
            return array_merge(['slug' => $slug], $profiles[$slug]);
        }
        if (isset($profiles[$canon])) {
            return array_merge(['slug' => $slug], $profiles[$canon]);
        }
        return [
            'slug' => $slug,
            'name' => ucfirst(str_replace('-', ' ', $slug)),
            'category' => 'Rol Personalizado',
            'color' => '#334155',
            'bg' => '#f1f5f9',
            'icon' => 'person',
            'modules' => ['dashboard' => 'read', 'notificaciones_propias' => 'manage'],
        ];
    }

    /**
     * Retorna los slugs de roles efectivos del usuario (el rol simulado si hay preview activo, o los reales).
     */
    public static function effectiveRoleSlugs(?User $user): array
    {
        if (!$user) {
            return [];
        }
        $preview = self::activePreviewRole($user);
        if ($preview !== null) {
            return [$preview];
        }
        try {
            $roles = $user->relationLoaded('roles') ? $user->roles : $user->roles()->get();
            $slugs = [];
            foreach ($roles as $r) {
                $sl = Str::slug((string) ($r->slug ?: $r->name), '-');
                if ($sl !== '') {
                    $slugs[] = $sl;
                }
            }
            return array_values(array_unique($slugs));
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * True si el rol efectivo tiene control total (Administrador o Gerente).
     */
    public static function isFullAccess(?User $user): bool
    {
        $slugs = self::effectiveRoleSlugs($user);
        foreach ($slugs as $sl) {
            if (in_array($sl, self::SUPER_ADMIN_SLUGS, true)) {
                return true;
            }
        }
        return false;
    }

    /**
     * True ÚNICAMENTE si el usuario (según su rol efectivo o simulado) es Ingeniero de Sistemas / TI,
     * Administrador o Gerente — únicos perfiles autorizados para ver alertas y diagnósticos de errores de sistemas.
     */
    public static function canViewSystemErrors(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        $allowedSlugs = array_merge(self::SUPER_ADMIN_SLUGS, ['admin', 'sistemas', 'ingeniero-de-sistemas', 'soporte-ti']);
        $slugs = self::effectiveRoleSlugs($user);
        foreach ($slugs as $sl) {
            if (in_array($sl, $allowedSlugs, true)) {
                return true;
            }
        }

        // Si está activo el Modo Prueba de Rol, respetar estrictamente el rol simulado (sin filtrar por cargo/especialidad real)
        if (self::isPreviewActive($user)) {
            return false;
        }

        // Si no está en modo prueba, también permitir si tiene cargo o especialidad de Ingeniería de Sistemas / TI
        try {
            if (method_exists($user, 'positions')) {
                $positions = $user->relationLoaded('positions') ? $user->positions : $user->positions()->get(['name', 'area']);
                foreach ($positions as $pos) {
                    $txt = Str::lower(trim(($pos->name ?? '') . ' ' . ($pos->area ?? '')));
                    if (str_contains($txt, 'ingeniero de sistemas') || str_contains($txt, 'soporte ti') || str_contains($txt, 'gerente')) {
                        return true;
                    }
                }
            }
            if (method_exists($user, 'specialities')) {
                $specs = $user->relationLoaded('specialities') ? $user->specialities : $user->specialities()->get(['name']);
                foreach ($specs as $sp) {
                    $txt = Str::lower(trim((string) ($sp->name ?? '')));
                    if (str_contains($txt, 'sistemas') && (str_contains($txt, 'ingenier') || str_contains($txt, 'soporte'))) {
                        return true;
                    }
                }
            }
        } catch (\Throwable $e) {
        }

        return false;
    }

    /**
     * Devuelve el perfil de rol canónico principal del usuario efectivo (para seleccionar su Dashboard específico).
     */
    public static function primaryRoleSlug(?User $user): string
    {
        if (!$user) {
            return 'visitante';
        }
        $preview = self::activePreviewRole($user);
        if ($preview !== null) {
            return self::canonicalRoleSlug($preview);
        }

        $slugs = array_map([self::class, 'canonicalRoleSlug'], self::effectiveRoleSlugs($user));
        $priority = [
            'administrador',
            'gerente',
            'sistemas',
            'contador',
            'abogado',
            'secretario',
            'avaluador',
            'administrador-ph',
            'agente',
            'marketing',
            'profesional',
            'propietario',
            'arrendatario',
            'referente',
            'visitante',
        ];
        foreach ($priority as $p) {
            if (in_array($p, $slugs, true)) {
                return $p;
            }
        }
        return $slugs[0] ?? 'visitante';
    }

    /**
     * Devuelve todos los perfiles de rol combinando defaults + roles personalizados en BD + sobreescrituras guardadas.
     */
    public static function effectiveRoleProfiles(): array
    {
        $profiles = self::defaultRoleProfiles();
        $cfg = self::loadConfig();
        $overrides = is_array($cfg['role_modules'] ?? null) ? $cfg['role_modules'] : [];

        // Incorporar roles personalizados existentes en la tabla `roles` que no estén en defaults/aliases
        try {
            if (Schema::hasTable('roles')) {
                $dbRoles = Role::orderBy('id')->get();
                foreach ($dbRoles as $dr) {
                    $sl = Str::slug((string) ($dr->slug ?: $dr->name), '-');
                    if ($sl === '') continue;
                    if (isset($profiles[$sl])) {
                        $profiles[$sl]['db_id'] = $dr->id;
                        $profiles[$sl]['db_name'] = $dr->name;
                    } elseif (isset(self::ROLE_ALIASES[$sl]) && isset($profiles[self::ROLE_ALIASES[$sl]])) {
                        // Exponer alias en BD como entrada consultable heredando el perfil canónico
                        $base = $profiles[self::ROLE_ALIASES[$sl]];
                        $profiles[$sl] = array_merge($base, [
                            'name' => $dr->name,
                            'db_id' => $dr->id,
                            'db_name' => $dr->name,
                            'alias_of' => self::ROLE_ALIASES[$sl],
                        ]);
                    } else {
                        $profiles[$sl] = [
                            'name' => $dr->name,
                            'db_id' => $dr->id,
                            'db_name' => $dr->name,
                            'category' => 'Rol Personalizado BD',
                            'color' => '#334155',
                            'bg' => '#f1f5f9',
                            'icon' => 'badge',
                            'description' => $dr->description ?: 'Rol registrado en base de datos.',
                            'positions' => [],
                            'specialities' => [],
                            'modules' => [
                                'dashboard' => 'read',
                                'notificaciones_propias' => 'manage',
                            ],
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
        }

        // Aplicar sobreescrituras guardadas desde el editor de matriz (nunca degradar administrador ni gerente)
        foreach ($overrides as $rSlug => $modMap) {
            if (in_array($rSlug, self::SUPER_ADMIN_SLUGS, true)) {
                continue;
            }
            if (isset($profiles[$rSlug]) && is_array($modMap)) {
                $cleanMap = [];
                foreach (array_keys(self::MODULES) as $mk) {
                    if (!empty(self::MODULES[$mk]['always_allowed'])) {
                        $cleanMap[$mk] = 'manage';
                        continue;
                    }
                    $lvl = (string) ($modMap[$mk] ?? 'none');
                    if (isset(self::LEVELS[$lvl]) && $lvl !== 'none') {
                        $cleanMap[$mk] = $lvl;
                    }
                }
                $profiles[$rSlug]['modules'] = $cleanMap;
            }
        }

        return $profiles;
    }

    /**
     * Nivel de acceso efectivo ('none'|'read'|'operate'|'manage'|'full') de un usuario sobre un módulo.
     */
    public static function moduleLevel(?User $user, string $moduleKey): string
    {
        if (!isset(self::MODULES[$moduleKey])) {
            return 'none';
        }
        if (!empty(self::MODULES[$moduleKey]['always_allowed'])) {
            return $user ? 'manage' : 'none';
        }
        if (!$user) {
            return 'none';
        }
        if (self::isFullAccess($user)) {
            return 'full';
        }

        $profiles = self::effectiveRoleProfiles();
        $slugs = self::effectiveRoleSlugs($user);
        $best = 'none';
        $bestRank = 0;

        foreach ($slugs as $sl) {
            $prof = $profiles[$sl] ?? ($profiles[self::canonicalRoleSlug($sl)] ?? null);
            if (!$prof || empty($prof['modules'][$moduleKey])) {
                continue;
            }
            $lvl = (string) $prof['modules'][$moduleKey];
            $rank = self::LEVELS[$lvl]['rank'] ?? 0;
            if ($rank > $bestRank) {
                $bestRank = $rank;
                $best = $lvl;
            }
        }

        return $best;
    }

    public static function canAccessModule(?User $user, string $moduleKey): bool
    {
        return self::moduleLevel($user, $moduleKey) !== 'none';
    }

    public static function canAccessAnyModule(?User $user, array $moduleKeys): bool
    {
        foreach ($moduleKeys as $mk) {
            if (self::canAccessModule($user, $mk)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Evalúa si el usuario puede ejecutar una acción ('view'|'create'|'edit'|'delete') en un módulo.
     */
    public static function canPerformAction(?User $user, string $moduleKey, string $action = 'view'): bool
    {
        $lvl = self::moduleLevel($user, $moduleKey);
        if ($lvl === 'none') {
            return false;
        }
        if ($lvl === 'full' || $lvl === 'manage') {
            return true;
        }
        $action = strtolower($action);
        if ($action === 'view' || $action === 'read' || $action === 'index' || $action === 'print' || $action === 'export') {
            return true;
        }
        if ($lvl === 'operate') {
            return in_array($action, ['create', 'store', 'edit', 'update', 'import'], true);
        }
        // 'read' solo permite consultas
        return false;
    }

    /**
     * Resuelve el módulo al que pertenece un nombre de ruta Laravel.
     */
    public static function resolveModuleForRoute(?string $routeName): ?string
    {
        if (!$routeName) {
            return null;
        }
        // Priorizar siempre rutas de perfil y notificaciones propias antes de backoffice.user.* / notification.*
        foreach (self::MODULES['notificaciones_propias']['routes'] as $pat) {
            if (Str::is($pat, $routeName)) {
                return 'notificaciones_propias';
            }
        }
        foreach (self::MODULES as $mKey => $meta) {
            if ($mKey === 'notificaciones_propias') continue;
            foreach ($meta['routes'] as $pat) {
                if (Str::is($pat, $routeName)) {
                    return $mKey;
                }
            }
        }
        return null;
    }

    /**
     * Resuelve el módulo al que pertenece un Modelo Eloquent (para integración con Policies / Gate::before).
     */
    public static function resolveModuleForModel($modelOrClass): ?string
    {
        $short = is_object($modelOrClass)
            ? class_basename($modelOrClass)
            : (is_string($modelOrClass) ? class_basename($modelOrClass) : '');
        if ($short === '') {
            return null;
        }
        foreach (self::MODULES as $mKey => $meta) {
            if (in_array($short, $meta['models'] ?? [], true)) {
                return $mKey;
            }
        }
        return null;
    }

    /**
     * Sugiere coherentemente el rol recomendado para un Cargo (Position) según nombre/área y overrides.
     */
    public static function suggestRoleForPosition(Position $position): string
    {
        $cfg = self::loadConfig();
        if (!empty($cfg['position_roles'][$position->id])) {
            return (string) $cfg['position_roles'][$position->id];
        }
        $txt = Str::lower(trim($position->name . ' ' . ($position->area ?? '')));
        if (str_contains($txt, 'gerente') || preg_match('/\bceo\b/u', $txt) || str_contains($txt, 'propietario')) return 'gerente';
        if (str_contains($txt, 'administrador general') || str_contains($txt, 'director operativo')) return 'administrador';
        if (str_contains($txt, 'propiedad horizontal') || str_contains($txt, 'p.h.')) return 'administrador-ph';
        if (str_contains($txt, 'contad') || str_contains($txt, 'cartera') || str_contains($txt, 'finanz') || str_contains($txt, 'tesor')) return 'contador';
        if (str_contains($txt, 'abogad') || str_contains($txt, 'jurid') || str_contains($txt, 'juríd')) return 'abogado';
        if (str_contains($txt, 'avaluad') || str_contains($txt, 'perito') || str_contains($txt, 'r.a.a')) return 'avaluador';
        if (str_contains($txt, 'sistem') || preg_match('/\bti\b/u', $txt) || str_contains($txt, 'desarroll') || str_contains($txt, 'tecnolog') || str_contains($txt, 'soporte ti')) return 'sistemas';
        if (str_contains($txt, 'market') || str_contains($txt, 'fotógraf') || str_contains($txt, 'fotograf') || str_contains($txt, 'audiovisual') || str_contains($txt, 'community')) return 'marketing';
        if (str_contains($txt, 'secretar') || str_contains($txt, 'asistente') || str_contains($txt, 'recep') || str_contains($txt, 'coordinador admin')) return 'secretario';
        if (str_contains($txt, 'pintor') || str_contains($txt, 'técnic') || str_contains($txt, 'tecnic') || str_contains($txt, 'manten') || str_contains($txt, 'contratista')) return 'profesional';
        if (str_contains($txt, 'agente') || str_contains($txt, 'asesor') || str_contains($txt, 'comercial')) return 'agente';
        return 'agente';
    }

    /**
     * Sugiere coherentemente el rol recomendado para una Especialidad (Speciality).
     */
    public static function suggestRoleForSpeciality(Speciality $speciality): string
    {
        $cfg = self::loadConfig();
        if (!empty($cfg['speciality_roles'][$speciality->id])) {
            return (string) $cfg['speciality_roles'][$speciality->id];
        }
        $txt = Str::lower(trim($speciality->name . ' ' . strip_tags((string) ($speciality->description ?? ''))));
        if (str_contains($txt, 'sistema') || str_contains($txt, 'web') || str_contains($txt, 'software')) return 'sistemas';
        if (str_contains($txt, 'contad') || str_contains($txt, 'finanz') || str_contains($txt, 'tribut') || str_contains($txt, 'revisor')) return 'contador';
        if (str_contains($txt, 'abogad') || str_contains($txt, 'derecho') || str_contains($txt, 'juríd') || str_contains($txt, 'jurid') || str_contains($txt, 'notari')) return 'abogado';
        if (str_contains($txt, 'avaluad') || str_contains($txt, 'r.a.a') || str_contains($txt, 'a.n.a') || str_contains($txt, 'lonja')) return 'avaluador';
        if (str_contains($txt, 'propiedad horizontal') || str_contains($txt, 'p.h.')) return 'administrador-ph';
        if (str_contains($txt, 'marketing') || str_contains($txt, 'fotograf') || str_contains($txt, 'diseñ') || str_contains($txt, 'comunic')) return 'marketing';
        if (str_contains($txt, 'pintor') || str_contains($txt, 'pintura') || str_contains($txt, 'arquitect') || str_contains($txt, 'civil') || str_contains($txt, 'manten') || str_contains($txt, 'obra')) return 'profesional';
        if (str_contains($txt, 'geren') || str_contains($txt, 'administración de empresas')) return 'gerente';
        if (str_contains($txt, 'seguro') || str_contains($txt, 'corretaj') || str_contains($txt, 'inmobili')) return 'agente';
        return 'profesional';
    }

    /**
     * Sincroniza de forma idempotente Roles corporativos faltantes y Permisos de módulo en BD,
     * más las asociaciones recomendadas en `positions` y `specialities`.
     */
    public static function syncDatabaseCatalog(): array
    {
        $rolesCreated = 0;
        $permsCreated = 0;
        $positionsMapped = 0;
        $specialitiesMapped = 0;

        $profiles = self::effectiveRoleProfiles();
        $coreToEnsure = ['administrador', 'gerente', 'contador', 'abogado', 'secretario', 'agente', 'avaluador', 'administrador-ph', 'marketing', 'sistemas', 'profesional', 'propietario', 'arrendatario', 'referente', 'visitante'];

        // 1. Asegurar roles corporativos en tabla `roles`
        $roleModels = [];
        foreach ($coreToEnsure as $slug) {
            if (!isset($profiles[$slug])) continue;
            $p = $profiles[$slug];
            $role = Role::withTrashed()->where('slug', $slug)->first();
            if (!$role) {
                $role = Role::create([
                    'name' => $p['name'],
                    'slug' => $slug,
                    'description' => Str::limit((string) ($p['description'] ?? ''), 190, ''),
                ]);
                $rolesCreated++;
            } elseif ($role->trashed()) {
                $role->restore();
            }
            $roleModels[$slug] = $role;
        }

        // 2. Sincronizar permisos coherentes por módulo para cada rol en tabla `permissions`
        foreach ($roleModels as $slug => $role) {
            $mods = $profiles[$slug]['modules'] ?? [];
            foreach ($mods as $mKey => $lvl) {
                if ($lvl === 'none' || !isset(self::MODULES[$mKey])) continue;
                $mMeta = self::MODULES[$mKey];
                $permSlug = 'modulo-' . str_replace('_', '-', $mKey) . '-' . $slug;
                $exists = Permission::withTrashed()
                    ->where('role_id', $role->id)
                    ->where('slug', $permSlug)
                    ->first();
                if (!$exists) {
                    Permission::create([
                        'name' => Str::limit($mMeta['label'] . ' (' . (self::LEVELS[$lvl]['short'] ?? $lvl) . ')', 120, ''),
                        'slug' => $permSlug,
                        'description' => Str::limit('Acceso ' . (self::LEVELS[$lvl]['label'] ?? $lvl) . ' al módulo ' . $mMeta['label'], 190, ''),
                        'role_id' => $role->id,
                    ]);
                    $permsCreated++;
                } elseif ($exists->trashed()) {
                    $exists->restore();
                }
            }
        }

        // 3. Guardar mapa coherente de Cargos y Especialidades actuales
        $cfg = self::loadConfig();
        try {
            Position::ensureSchemaReady();
            foreach (Position::orderBy('id')->get() as $pos) {
                if (empty($cfg['position_roles'][$pos->id])) {
                    $cfg['position_roles'][$pos->id] = self::suggestRoleForPosition($pos);
                }
                $positionsMapped++;
            }
        } catch (\Throwable $e) {
        }

        try {
            Speciality::ensureSchemaReady();
            foreach (Speciality::orderBy('id')->get() as $sp) {
                if (empty($cfg['speciality_roles'][$sp->id])) {
                    $cfg['speciality_roles'][$sp->id] = self::suggestRoleForSpeciality($sp);
                }
                $specialitiesMapped++;
            }
        } catch (\Throwable $e) {
        }

        self::saveConfig($cfg);

        return [
            'roles_created' => $rolesCreated,
            'permissions_created' => $permsCreated,
            'positions_mapped' => $positionsMapped,
            'specialities_mapped' => $specialitiesMapped,
        ];
    }
}
