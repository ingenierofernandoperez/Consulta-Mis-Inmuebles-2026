<?php

namespace App\Services;

use App\Models\AccVoucher;
use App\Models\Agency;
use App\Models\CashReceipt;
use App\Models\DynamicVariable;
use App\Models\HrContract;
use App\Models\HrPayroll;
use App\Models\Inventory;
use App\Models\LegalContract;
use App\Models\Post;
use App\Models\Product;
use App\Models\Property;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Motor Universal de Variables Dinámicas Multi-Módulo ({{clave}}).
 * Centraliza el catálogo maestro (sistema + personalizadas), enlaza datos reales de cualquier módulo
 * (Agencia, Inmuebles, Usuarios, Jurídica, Nómina RRHH, Contabilidad, Inventarios, Servicios, CRM,
 * Parámetros Colombia 2020-2026) y compila textos/plantillas en toda la plataforma.
 */
class DynamicVariableService
{
    protected static bool $bootstrapped = false;

    public const MODULES = [
        'todos'         => ['label' => 'Todos los Módulos (Global)', 'icon' => 'apps', 'color' => '#14532d', 'bg' => '#dcfce7'],
        'agencia'       => ['label' => 'Agencias / Inmobiliaria', 'icon' => 'business', 'color' => '#0f766e', 'bg' => '#ccfbf1'],
        'inmueble'      => ['label' => 'Inmuebles / Propiedades', 'icon' => 'location_city', 'color' => '#15803d', 'bg' => '#dcfce7'],
        'usuario'       => ['label' => 'Usuarios, Partes y Clientes', 'icon' => 'group', 'color' => '#1d4ed8', 'bg' => '#dbeafe'],
        'juridica'      => ['label' => 'Jurídica, Contratos y Firmas', 'icon' => 'gavel', 'color' => '#7c3aed', 'bg' => '#ede9fe'],
        'rrhh'          => ['label' => 'Nómina y RRHH 2026', 'icon' => 'payments', 'color' => '#0369a1', 'bg' => '#e0f2fe'],
        'contabilidad'  => ['label' => 'Contabilidad PUC y Tesorería', 'icon' => 'account_balance_wallet', 'color' => '#047857', 'bg' => '#d1fae5'],
        'inventario'    => ['label' => 'Inventarios y Actas', 'icon' => 'assignment_turned_in', 'color' => '#4d7c0f', 'bg' => '#ecfccb'],
        'servicio'      => ['label' => 'Servicios y Enseres', 'icon' => 'star', 'color' => '#b45309', 'bg' => '#fef3c7'],
        'crm'           => ['label' => 'CRM, Agenda, PQRSF y Noticias', 'icon' => 'campaign', 'color' => '#be123c', 'bg' => '#ffe4e6'],
        'parametros'    => ['label' => 'Parámetros Colombia 2020–2026', 'icon' => 'tune', 'color' => '#334155', 'bg' => '#e2e8f0'],
        'fecha'         => ['label' => 'Fechas y Utilidades', 'icon' => 'schedule', 'color' => '#475569', 'bg' => '#f1f5f9'],
        'personalizada' => ['label' => 'Variables Personalizadas', 'icon' => 'code', 'color' => '#6d28d9', 'bg' => '#f3e8ff'],
    ];

    public const VALUE_TYPES = [
        'text'           => 'Texto libre',
        'currency'       => 'Moneda COP ($)',
        'currency_words' => 'Moneda en letras COP',
        'number'         => 'Número',
        'percent'        => 'Porcentaje (%)',
        'date'           => 'Fecha (dd/mm/aaaa)',
        'date_words'     => 'Fecha formal en letras',
        'email'          => 'Correo electrónico',
        'phone'          => 'Teléfono / WhatsApp',
        'html'           => 'HTML / Cláusula enriquecida',
    ];

    public const SOURCE_TABLES = [
        ''              => 'Manual / Valor fijo o calculado',
        'agencies'      => 'Agencias (agencies)',
        'properties'    => 'Inmuebles (properties)',
        'property_public_services' => 'Servicios Públicos Inmueble (property_public_services)',
        'users'         => 'Usuarios / Agentes / Clientes (users)',
        'legal_contracts' => 'Contratos Jurídicos (legal_contracts)',
        'hr_contracts'  => 'Contratos Laborales RRHH (hr_contracts)',
        'hr_payrolls'   => 'Liquidaciones de Nómina (hr_payrolls)',
        'cash_receipts' => 'Recibos de Caja (cash_receipts)',
        'acc_vouchers'  => 'Facturas y Gastos PUC (acc_vouchers)',
        'inventories'   => 'Inventarios de Inmuebles (inventories)',
        'services'      => 'Servicios Profesionales (services)',
        'products'      => 'Tienda de Enseres (products)',
        'posts'         => 'Noticias y Blog SEO (posts)',
        'sys_settings'  => 'Parámetros Globales Colombia (sys_settings)',
    ];

    public static function ensureSchemaReady(): void
    {
        if (self::$bootstrapped) {
            return;
        }

        if (!Schema::hasTable('sys_dynamic_variables')) {
            Schema::create('sys_dynamic_variables', function (Blueprint $table) {
                $table->id();
                $table->string('var_key', 120)->unique();
                $table->string('label', 180);
                $table->string('module_key', 50)->default('personalizada')->index();
                $table->string('group_name', 120)->default('Variables Personalizadas')->index();
                $table->string('source_table', 80)->nullable();
                $table->string('source_column', 120)->nullable();
                $table->string('value_type', 30)->default('text');
                $table->text('default_value')->nullable();
                $table->text('applicable_modules')->nullable(); // JSON array: ["todos"] o lista específica
                $table->string('description', 255)->nullable();
                $table->boolean('is_system')->default(false)->index();
                $table->string('active', 5)->default('Si')->index();
                $table->integer('sort_order')->default(100);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        self::$bootstrapped = true;
        self::seedDefaultVariables(false);
    }

    /**
     * Catálogo base de variables dinámicas de todos los módulos de la plataforma.
     */
    public static function defaultDefinitions(): array
    {
        return [
            // 1. AGENCIA / INMOBILIARIA
            ['agencia.nombre', 'Razón social agencia', 'agencia', 'Inmobiliaria / Agencia', 'agencies', 'name', 'text', 'Consulta Mis Inmuebles S.A.S.', ['todos'], 'Nombre legal de la inmobiliaria.', 10],
            ['agencia.nit', 'NIT agencia', 'agencia', 'Inmobiliaria / Agencia', 'agencies', 'nit', 'text', '901.575.056-8', ['todos'], 'Número de identificación tributaria de la agencia.', 11],
            ['agencia.representante', 'Representante legal', 'agencia', 'Inmobiliaria / Agencia', 'agencies', 'ceo_name', 'text', 'Fernando Andrés Pérez Alarcón', ['todos'], 'Gerente general y representante legal.', 12],
            ['agencia.direccion', 'Dirección oficina', 'agencia', 'Inmobiliaria / Agencia', 'agencies', 'address', 'text', 'Cra 3 # 8-39 Edificio El Escorial Of. T6, Barrio La Pola', ['todos'], 'Dirección física sede principal.', 13],
            ['agencia.ciudad', 'Ciudad sede', 'agencia', 'Inmobiliaria / Agencia', 'agencies', 'city_name', 'text', 'Ibagué', ['todos'], 'Ciudad principal de operación.', 14],
            ['agencia.telefono', 'Teléfono / WhatsApp', 'agencia', 'Inmobiliaria / Agencia', 'agencies', 'phone', 'phone', '+57 320 305 2255', ['todos'], 'Línea principal de atención.', 15],
            ['agencia.email', 'Correo corporativo', 'agencia', 'Inmobiliaria / Agencia', 'agencies', 'email', 'email', 'info@consultamisinmuebles.com', ['todos'], 'Email institucional.', 16],
            ['agencia.web', 'Sitio web oficial', 'agencia', 'Inmobiliaria / Agencia', 'agencies', 'website', 'text', 'https://consultamisinmuebles.com', ['todos'], 'URL principal del portal.', 17],
            ['agencia.banco', 'Banco recaudador predeterminado', 'agencia', 'Inmobiliaria / Agencia', 'agencies', 'bank_name', 'text', 'Bancolombia', ['todos'], 'Entidad bancaria predeterminada de la agencia.', 18],
            ['agencia.tipo_cuenta', 'Tipo de cuenta bancaria', 'agencia', 'Inmobiliaria / Agencia', 'agencies', 'account_type', 'text', 'Cuenta de Ahorros', ['todos'], 'Ahorros o Corriente.', 19],
            ['agencia.numero_cuenta', 'Número de cuenta bancaria', 'agencia', 'Inmobiliaria / Agencia', 'agencies', 'account_number', 'text', 'Consultar cuenta oficial', ['todos'], 'Cuenta recaudadora principal.', 20],
            ['agencia.lema', 'Lema corporativo', 'agencia', 'Inmobiliaria / Agencia', 'agencies', 'slogan', 'text', '¡Tu nuevo comienzo empieza hoy!', ['todos'], 'Eslogan institucional.', 21],

            // 2. INMUEBLE / PROPIEDADES
            ['inmueble.codigo', 'Código inmueble', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'code', 'text', '', ['todos'], 'Código interno único del inmueble.', 30],
            ['inmueble.titulo', 'Título comercial inmueble', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'title', 'text', '', ['todos'], 'Título publicado de la propiedad.', 31],
            ['inmueble.categoria', 'Tipo (Casa, Apto, Lote...)', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'category_name', 'text', 'Inmueble', ['todos'], 'Categoría del bien raíz.', 32],
            ['inmueble.estado', 'Estado de gestión (Venta/Arriendo/Ambos)', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'status_name', 'text', '', ['todos'], 'Modalidad comercial activa.', 33],
            ['inmueble.direccion', 'Dirección completa', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'address', 'text', '', ['todos'], 'Ubicación exacta del inmueble.', 34],
            ['inmueble.barrio', 'Barrio / Sector', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'neighborhood_name', 'text', '', ['todos'], 'Barrio o conjunto.', 35],
            ['inmueble.ciudad', 'Ciudad', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'city_name', 'text', 'Ibagué', ['todos'], 'Municipio del inmueble.', 36],
            ['inmueble.departamento', 'Departamento', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'state_name', 'text', 'Tolima', ['todos'], 'Departamento de Colombia.', 37],
            ['inmueble.estrato', 'Estrato socioeconómico', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'stratum_name', 'text', '', ['todos'], 'Estrato 1 a 6 o Comercial/Rural.', 38],
            ['inmueble.area_total', 'Área total (m²)', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'total_area', 'text', '', ['todos'], 'Superficie total del predio.', 39],
            ['inmueble.area_construida', 'Área construida (m²)', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'built_area', 'text', '', ['todos'], 'Área construida privada.', 40],
            ['inmueble.habitaciones', 'Número de habitaciones', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'bedrooms', 'number', '', ['todos'], 'Alcobas del inmueble.', 41],
            ['inmueble.banos', 'Número de baños', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'bathrooms', 'number', '', ['todos'], 'Baños del inmueble.', 42],
            ['inmueble.parqueaderos', 'Parqueaderos / Garajes', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'garages', 'number', '', ['todos'], 'Cupos de estacionamiento.', 43],
            ['inmueble.precio_venta', 'Precio de venta ($)', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'sale_price', 'currency', '', ['todos'], 'Valor comercial de venta.', 44],
            ['inmueble.precio_venta_letras', 'Precio de venta en letras COP', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'sale_price', 'currency_words', '', ['todos'], 'Valor de venta expresado en letras.', 45],
            ['inmueble.precio_arriendo', 'Canon de arrendamiento ($)', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'rent_price', 'currency', '', ['todos'], 'Canon mensual de arriendo.', 46],
            ['inmueble.precio_arriendo_letras', 'Canon de arriendo en letras COP', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'rent_price', 'currency_words', '', ['todos'], 'Canon mensual en letras.', 47],
            ['inmueble.administracion', 'Valor administración ($)', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'administration', 'currency', '', ['todos'], 'Cuota de administración PH.', 48],
            ['inmueble.matricula', 'Matrícula inmobiliaria', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'enrollment', 'text', '', ['todos'], 'Folio de matrícula ORIP.', 49],
            ['inmueble.ficha_catastral', 'Cédula / Ficha catastral', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'cadastral_code', 'text', '', ['todos'], 'Referencia catastral IGAC.', 50],
            ['inmueble.linderos', 'Linderos / Tradición', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'boundaries', 'text', 'Los contenidos en la escritura pública de adquisición y el certificado de tradición y libertad anexo.', ['todos'], 'Descripción de linderos del inmueble.', 51],
            ['inmueble.url', 'Enlace público del inmueble', 'inmueble', 'Inmueble (BD Propiedades)', 'properties', 'public_url', 'text', '', ['todos'], 'URL directa a la ficha en el sitio web.', 52],
            ['inmueble.servicios_publicos', 'Resumen completo de servicios públicos', 'inmueble', 'Inmueble (BD Propiedades)', 'property_public_services', null, 'text', '', ['todos'], 'Listado de empresas, códigos/contratos, medidores y responsables de servicios públicos del inmueble.', 53],
            ['inmueble.agua_empresa', 'Empresa de Acueducto / Agua', 'inmueble', 'Inmueble (BD Propiedades)', 'property_public_services', 'provider_name', 'text', '', ['todos'], 'Prestador del servicio de agua/acueducto del inmueble.', 54],
            ['inmueble.agua_codigo', 'Código / Matrícula Acueducto', 'inmueble', 'Inmueble (BD Propiedades)', 'property_public_services', 'account_code', 'text', '', ['todos'], 'Código de suscriptor o matrícula de agua.', 55],
            ['inmueble.agua_medidor', 'Número Medidor de Agua', 'inmueble', 'Inmueble (BD Propiedades)', 'property_public_services', 'meter_number', 'text', '', ['todos'], 'Número del contador de acueducto.', 56],
            ['inmueble.energia_empresa', 'Empresa de Energía Eléctrica', 'inmueble', 'Inmueble (BD Propiedades)', 'property_public_services', 'provider_name', 'text', '', ['todos'], 'Prestador del servicio de energía eléctrica.', 57],
            ['inmueble.energia_codigo', 'Código Cliente / NIC Energía', 'inmueble', 'Inmueble (BD Propiedades)', 'property_public_services', 'account_code', 'text', '', ['todos'], 'NIC, NIU o cuenta contrato de energía.', 58],
            ['inmueble.energia_medidor', 'Número Medidor de Energía', 'inmueble', 'Inmueble (BD Propiedades)', 'property_public_services', 'meter_number', 'text', '', ['todos'], 'Número de medidor eléctrico.', 59],
            ['inmueble.gas_empresa', 'Empresa de Gas Natural', 'inmueble', 'Inmueble (BD Propiedades)', 'property_public_services', 'provider_name', 'text', '', ['todos'], 'Prestador del servicio de gas domiciliario.', 60],
            ['inmueble.gas_codigo', 'Código / Contrato Gas Natural', 'inmueble', 'Inmueble (BD Propiedades)', 'property_public_services', 'account_code', 'text', '', ['todos'], 'Código de usuario o cuenta de gas.', 61],
            ['inmueble.gas_medidor', 'Número Medidor de Gas', 'inmueble', 'Inmueble (BD Propiedades)', 'property_public_services', 'meter_number', 'text', '', ['todos'], 'Número del contador de gas.', 62],
            ['inmueble.aseo_empresa', 'Empresa de Aseo / Basuras', 'inmueble', 'Inmueble (BD Propiedades)', 'property_public_services', 'provider_name', 'text', '', ['todos'], 'Prestador del servicio de aseo.', 63],
            ['inmueble.aseo_codigo', 'Código Suscriptor Aseo', 'inmueble', 'Inmueble (BD Propiedades)', 'property_public_services', 'account_code', 'text', '', ['todos'], 'Código o factura de aseo.', 64],
            ['inmueble.copropiedad', 'Nombre Copropiedad / P.H.', 'inmueble', 'Inmueble (BD Propiedades)', 'complexes', 'complex_name', 'text', '', ['todos'], 'Nombre oficial del conjunto, edificio o condominio en Propiedad Horizontal (Ley 675/2001).', 65],
            ['inmueble.ph_nit', 'NIT de la Copropiedad P.H.', 'inmueble', 'Inmueble (BD Propiedades)', 'complexes', 'nit', 'text', '', ['todos'], 'NIT oficial de la persona jurídica de Propiedad Horizontal.', 66],
            ['inmueble.ph_administrador', 'Administrador(a) Actual P.H.', 'inmueble', 'Inmueble (BD Propiedades)', 'complexes', 'admin_name', 'text', '', ['todos'], 'Representante legal / administrador vigente de la copropiedad.', 67],
            ['inmueble.ph_telefono', 'Teléfono Administración P.H.', 'inmueble', 'Inmueble (BD Propiedades)', 'complexes', 'admin_phone', 'text', '', ['todos'], 'Teléfono o WhatsApp de la administración de la copropiedad.', 68],
            ['inmueble.ph_correo', 'Correo Administración P.H.', 'inmueble', 'Inmueble (BD Propiedades)', 'complexes', 'admin_email', 'text', '', ['todos'], 'Correo electrónico oficial de la administración P.H.', 69],
            ['inmueble.ph_regimen', 'Régimen / Uso P.H. (Ley 675)', 'inmueble', 'Inmueble (BD Propiedades)', 'complexes', 'ph_regime', 'text', '', ['todos'], 'Uso de la copropiedad: Residencial, Comercial, Mixto o Campestre.', 70],

            // 3. USUARIOS, PARTES Y CODEUDOR
            ['usuario.nombre', 'Nombre completo usuario/agente', 'usuario', 'Usuario / Agente / Cliente (BD)', 'users', 'fullname', 'text', '', ['todos'], 'Nombre completo registrado en usuarios.', 60],
            ['usuario.documento', 'Documento de identidad', 'usuario', 'Usuario / Agente / Cliente (BD)', 'users', 'document', 'text', '', ['todos'], 'Cédula o NIT del usuario.', 61],
            ['usuario.codigo', 'Código carnet / usuario', 'usuario', 'Usuario / Agente / Cliente (BD)', 'users', 'code', 'text', '', ['todos'], 'Código único corporativo.', 62],
            ['usuario.cargo', 'Cargo organizacional', 'usuario', 'Usuario / Agente / Cliente (BD)', 'users', 'position_name', 'text', '', ['todos'], 'Cargo del colaborador o agente.', 63],
            ['usuario.telefono', 'Celular / Teléfono', 'usuario', 'Usuario / Agente / Cliente (BD)', 'users', 'phone', 'phone', '', ['todos'], 'Teléfono de contacto.', 64],
            ['usuario.email', 'Correo electrónico', 'usuario', 'Usuario / Agente / Cliente (BD)', 'users', 'email', 'email', '', ['todos'], 'Correo registrado.', 65],
            ['usuario.direccion', 'Dirección domicilio', 'usuario', 'Usuario / Agente / Cliente (BD)', 'users', 'address', 'text', '', ['todos'], 'Dirección del usuario.', 66],

            ['parte1.rol', 'Rol contractual Parte 1', 'usuario', 'Parte Principal (Propietario / Vendedor / Arrendador)', null, null, 'text', 'PARTE PRINCIPAL', ['todos'], 'Rol en el documento.', 70],
            ['parte1.nombre', 'Nombre completo Parte 1', 'usuario', 'Parte Principal (Propietario / Vendedor / Arrendador)', null, null, 'text', '', ['todos'], 'Nombre completo primera parte.', 71],
            ['parte1.tipo_documento', 'Tipo documento Parte 1', 'usuario', 'Parte Principal (Propietario / Vendedor / Arrendador)', null, null, 'text', 'C.C.', ['todos'], 'C.C., NIT, C.E., Pasaporte.', 72],
            ['parte1.documento', 'Número documento Parte 1', 'usuario', 'Parte Principal (Propietario / Vendedor / Arrendador)', null, null, 'text', '', ['todos'], 'Número de identificación.', 73],
            ['parte1.expedicion', 'Lugar expedición Parte 1', 'usuario', 'Parte Principal (Propietario / Vendedor / Arrendador)', null, null, 'text', 'Ibagué', ['todos'], 'Ciudad de expedición de cédula.', 74],
            ['parte1.telefono', 'Celular / Teléfono Parte 1', 'usuario', 'Parte Principal (Propietario / Vendedor / Arrendador)', null, null, 'phone', '', ['todos'], 'Contacto Parte 1.', 75],
            ['parte1.email', 'Correo electrónico Parte 1', 'usuario', 'Parte Principal (Propietario / Vendedor / Arrendador)', null, null, 'email', '', ['todos'], 'Correo de notificaciones Parte 1.', 76],
            ['parte1.direccion', 'Dirección notificación Parte 1', 'usuario', 'Parte Principal (Propietario / Vendedor / Arrendador)', null, null, 'text', '', ['todos'], 'Domicilio contractual Parte 1.', 77],

            ['parte2.rol', 'Rol contractual Parte 2', 'usuario', 'Contraparte (Comprador / Arrendatario / Cliente)', null, null, 'text', 'CONTRAPARTE', ['todos'], 'Rol de la contraparte.', 80],
            ['parte2.nombre', 'Nombre completo Parte 2', 'usuario', 'Contraparte (Comprador / Arrendatario / Cliente)', null, null, 'text', '', ['todos'], 'Nombre completo contraparte.', 81],
            ['parte2.tipo_documento', 'Tipo documento Parte 2', 'usuario', 'Contraparte (Comprador / Arrendatario / Cliente)', null, null, 'text', 'C.C.', ['todos'], 'Tipo identificación.', 82],
            ['parte2.documento', 'Número documento Parte 2', 'usuario', 'Contraparte (Comprador / Arrendatario / Cliente)', null, null, 'text', '', ['todos'], 'Número de documento.', 83],
            ['parte2.expedicion', 'Lugar expedición Parte 2', 'usuario', 'Contraparte (Comprador / Arrendatario / Cliente)', null, null, 'text', 'Ibagué', ['todos'], 'Ciudad de expedición.', 84],
            ['parte2.telefono', 'Celular / Teléfono Parte 2', 'usuario', 'Contraparte (Comprador / Arrendatario / Cliente)', null, null, 'phone', '', ['todos'], 'Teléfono contraparte.', 85],
            ['parte2.email', 'Correo electrónico Parte 2', 'usuario', 'Contraparte (Comprador / Arrendatario / Cliente)', null, null, 'email', '', ['todos'], 'Correo contraparte.', 86],
            ['parte2.direccion', 'Dirección notificación Parte 2', 'usuario', 'Contraparte (Comprador / Arrendatario / Cliente)', null, null, 'text', '', ['todos'], 'Dirección notificaciones.', 87],

            ['codeudor.nombre', 'Nombre completo Codeudor', 'usuario', 'Codeudor / Deudor Solidario', null, null, 'text', '', ['todos'], 'Nombre deudor solidario.', 90],
            ['codeudor.tipo_documento', 'Tipo documento Codeudor', 'usuario', 'Codeudor / Deudor Solidario', null, null, 'text', 'C.C.', ['todos'], 'Tipo documento codeudor.', 91],
            ['codeudor.documento', 'Número documento Codeudor', 'usuario', 'Codeudor / Deudor Solidario', null, null, 'text', '', ['todos'], 'Número documento codeudor.', 92],
            ['codeudor.telefono', 'Teléfono Codeudor', 'usuario', 'Codeudor / Deudor Solidario', null, null, 'phone', '', ['todos'], 'Teléfono codeudor.', 93],
            ['codeudor.email', 'Correo electrónico Codeudor', 'usuario', 'Codeudor / Deudor Solidario', null, null, 'email', '', ['todos'], 'Correo codeudor.', 94],
            ['codeudor.direccion', 'Dirección Codeudor', 'usuario', 'Codeudor / Deudor Solidario', null, null, 'text', '', ['todos'], 'Dirección codeudor.', 95],

            // 4. JURÍDICA, CONTRATACIONES Y FIRMAS
            ['contrato.codigo', 'Código radicado contrato', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', 'legal_contracts', 'code', 'text', 'BORRADOR', ['todos'], 'Consecutivo oficial del contrato.', 100],
            ['contrato.valor', 'Valor principal ($)', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', 'legal_contracts', 'amount', 'currency', '', ['todos'], 'Monto principal de la negociación.', 101],
            ['contrato.valor_letras', 'Valor principal en letras COP', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', 'legal_contracts', 'amount', 'currency_words', '', ['todos'], 'Monto principal en letras.', 102],
            ['contrato.comision', 'Valor honorarios/comisión ($)', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', 'legal_contracts', 'commission_amount', 'currency', '', ['todos'], 'Valor de honorarios inmobiliarios.', 103],
            ['contrato.comision_letras', 'Comisión en letras COP', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', 'legal_contracts', 'commission_amount', 'currency_words', '', ['todos'], 'Honorarios en letras.', 104],
            ['contrato.porcentaje_comision', '% Comisión', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'percent', '', ['todos'], 'Porcentaje pactado de corretaje/administración.', 105],
            ['contrato.arras', 'Valor arras ($)', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'currency', '', ['todos'], 'Valor de arras confirmatorias o retractatorias.', 106],
            ['contrato.arras_letras', 'Arras en letras COP', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'currency_words', '', ['todos'], 'Valor de arras en letras.', 107],
            ['contrato.forma_pago', 'Forma de pago', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', 'Transferencia bancaria o cheque de gerencia', ['todos'], 'Medio y plazos de pago.', 108],
            ['contrato.notaria', 'Notaría designada', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', 'Notaría del Círculo de Ibagué', ['todos'], 'Notaría de otorgamiento.', 109],
            ['contrato.fecha_escritura', 'Fecha escrituración', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'date', '', ['todos'], 'Fecha programada para firma de escritura.', 110],
            ['contrato.fecha_inicio', 'Fecha inicio', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', 'legal_contracts', 'start_date', 'date', '', ['todos'], 'Inicio de vigencia contractual.', 111],
            ['contrato.fecha_fin', 'Fecha terminación', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', 'legal_contracts', 'end_date', 'date', '', ['todos'], 'Fecha final de vigencia.', 112],
            ['contrato.duracion_meses', 'Duración (meses)', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'number', '12', ['todos'], 'Plazo en meses.', 113],
            ['contrato.dia_pago', 'Día límite pago mensual', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'number', '5', ['todos'], 'Día calendario máximo de pago.', 114],
            ['contrato.administracion', 'Cuota administración ($)', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'currency', 'Incluida / No aplica', ['todos'], 'Valor administración mensual.', 115],
            ['contrato.destinacion', 'Destinación (Vivienda/Comercial)', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', 'Vivienda Urbana (Ley 820 de 2003)', ['todos'], 'Uso permitido del inmueble.', 116],
            ['contrato.aseguradora', 'Aseguradora / Afianzadora', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', 'Aseguradora aliada', ['todos'], 'Compañía de póliza de arrendamiento.', 117],
            ['contrato.poliza', 'Número de póliza', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', 'En trámite', ['todos'], 'Número de póliza de cumplimiento.', 118],
            ['contrato.exclusividad', 'Exclusividad corretaje', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', 'Consignación con Exclusividad', ['todos'], 'Régimen de consignación.', 119],
            ['contrato.modalidad', 'Modalidad operación', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', 'Venta / Arriendo', ['todos'], 'Tipo de negocio inmobiliario.', 120],
            ['contrato.vigencia_dias', 'Vigencia (días)', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'number', '180', ['todos'], 'Vigencia en días calendario.', 121],
            ['contrato.categoria_avaluo', 'Categoría Avalúo (Dec. 556/2014)', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', '1. Inmuebles Urbanos (Decreto 556 de 2014)', ['todos'], 'Categoría R.A.A. del avalúo.', 122],
            ['contrato.finalidad_avaluo', 'Finalidad del avalúo', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', 'Determinación de Valor Comercial', ['todos'], 'Objeto técnico del dictamen.', 123],
            ['contrato.anticipo_pct', '% Anticipo avalúo', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'percent', '50%', ['todos'], 'Porcentaje de anticipo pactado.', 124],
            ['contrato.plazo_entrega', 'Plazo entrega (días hábiles)', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'number', '5', ['todos'], 'Días hábiles para entrega.', 125],
            ['contrato.fecha_inspeccion', 'Fecha visita técnica', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'date', '', ['todos'], 'Fecha de inspección ocular.', 126],
            ['contrato.raa_numero', 'Registro R.A.A. / A.N.A.', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', 'AVAL-R.A.A. / A.N.A. Vigente (Lonja Colombiana)', ['todos'], 'Acreditación oficial de avaluador.', 127],
            ['contrato.servicio_nombre', 'Nombre del servicio profesional', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', '', ['todos'], 'Nombre del servicio profesional/técnico contratado.', 128],
            ['contrato.servicio_categoria', 'Categoría del servicio profesional', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', '', ['todos'], 'Línea o especialidad del servicio.', 129],
            ['contrato.servicio_modalidad', 'Modalidad del servicio profesional', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', 'Honorarios fijos por entregable / obra', ['todos'], 'Esquema de ejecución y cobro del servicio.', 130],
            ['contrato.servicio_alcance', 'Alcance técnico del servicio', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', '', ['todos'], 'Descripción técnica y actividades cubiertas.', 131],
            ['contrato.servicio_entregables', 'Entregables del servicio', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', '', ['todos'], 'Productos o informes a entregar por el contratista.', 132],
            ['contrato.servicio_lugar', 'Lugar de prestación del servicio', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', '', ['todos'], 'Sede, inmueble o modalidad remota de ejecución.', 133],
            ['contrato.servicio_garantia', 'Garantía de calidad del servicio', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', 'Seis (6) meses', ['todos'], 'Término y alcance de la garantía post-entrega.', 134],
            ['contrato.servicio_seguridad_social', 'Seguridad social / PILA / ARL', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', 'Aportes PILA vigentes a cargo del contratista', ['todos'], 'Cláusula de seguridad social y trabajo seguro.', 135],
            ['contrato.servicio_clausula_penal', '% Cláusula penal servicio', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'percent', '20%', ['todos'], 'Porcentaje de cláusula penal por incumplimiento.', 136],
            ['contrato.servicio_comision_modalidad', 'Esquema comisión servicio', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', 'Porcentaje sobre el valor del servicio', ['todos'], 'Porcentaje, monto fijo, mixta o no aplica.', 137],
            ['contrato.servicio_comision_fija', 'Comisión fija servicio ($)', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'currency', '$0 COP', ['todos'], 'Monto fijo pactado de comisión en servicios profesionales.', 138],
            ['contrato.servicio_comision_quien_paga', 'Parte obligada a pagar comisión', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', 'El Contratista / Prestador del Servicio', ['todos'], 'Define quién asume la comisión de gestión/intermediación.', 139],
            ['contrato.servicio_comision_detalle', 'Detalle legal completo de comisión', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'text', '', ['todos'], 'Redacción automática con porcentaje, monto en letras y parte obligada.', 140],
            ['contrato.servicio_neto_contratista', 'Valor neto contratista ($)', 'juridica', 'Condiciones Económicas y Términos (Jurídica)', null, null, 'currency', '', ['todos'], 'Monto neto a girar al contratista tras descontar comisión.', 141],

            // 5. NÓMINA Y RRHH 2026 (CARTILLA DEL TRABAJO · LEY 2466/2025)
            ['rrhh.contrato_codigo', 'Código contrato laboral', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_contracts', 'code', 'text', '', ['todos'], 'Consecutivo del contrato laboral.', 140],
            ['rrhh.empleado_nombre', 'Nombre trabajador', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_contracts', 'employee_name', 'text', '', ['todos'], 'Nombre completo del empleado.', 141],
            ['rrhh.empleado_documento', 'Documento trabajador', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_contracts', 'employee_document', 'text', '', ['todos'], 'Cédula del trabajador.', 142],
            ['rrhh.cargo', 'Cargo laboral', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_contracts', 'position_title', 'text', '', ['todos'], 'Denominación del cargo.', 143],
            ['rrhh.clase_contrato', 'Clase de contrato (8 clases Ley 2466)', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_contracts', 'contract_class', 'text', '', ['todos'], 'Indefinido, Fijo, Obra, SENA, Doméstico, Plataforma, EST.', 144],
            ['rrhh.salario_base', 'Salario básico mensual ($)', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_contracts', 'base_salary', 'currency', '', ['todos'], 'Salario pactado en pesos.', 145],
            ['rrhh.salario_base_letras', 'Salario básico en letras COP', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_contracts', 'base_salary', 'currency_words', '', ['todos'], 'Salario expresado en letras.', 146],
            ['rrhh.jornada_semanal', 'Jornada semanal pactada (h)', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_contracts', 'weekly_hours_regime', 'number', '42', ['todos'], 'Horas semanales del contrato.', 147],
            ['rrhh.fecha_ingreso', 'Fecha de ingreso laboral', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_contracts', 'start_date', 'date', '', ['todos'], 'Fecha inicio relación laboral.', 148],
            ['rrhh.eps', 'EPS afiliada', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_contracts', 'eps_name', 'text', '', ['todos'], 'Entidad promotora de salud.', 149],
            ['rrhh.afp', 'Fondo de Pensiones (AFP)', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_contracts', 'afp_name', 'text', '', ['todos'], 'Administradora de pensiones.', 150],
            ['rrhh.arl_riesgo', 'Nivel riesgo ARL', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_contracts', 'arl_risk_level', 'text', '1', ['todos'], 'Nivel I a V.', 151],
            ['rrhh.nomina_periodo', 'Período liquidado nómina', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_payrolls', 'period_label', 'text', '', ['todos'], 'Mes / quincena liquidada.', 152],
            ['rrhh.nomina_neto', 'Neto a pagar nómina ($)', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_payrolls', 'net_pay', 'currency', '', ['todos'], 'Valor neto consignado al trabajador.', 153],
            ['rrhh.nomina_costo_empresa', 'Costo real total empresa ($)', 'rrhh', 'Nómina y RRHH 2026 (Ley 2466/2025)', 'hr_payrolls', 'total_employer_cost', 'currency', '', ['todos'], 'Devengado + seguridad social + prestaciones.', 154],

            // 6. CONTABILIDAD PUC Y TESORERÍA
            ['recibo.codigo', 'Número de Recibo de Caja', 'contabilidad', 'Contabilidad PUC y Tesorería', 'cash_receipts', 'code', 'text', '', ['todos'], 'Consecutivo oficial del recibo.', 160],
            ['recibo.fecha', 'Fecha Recibo de Caja', 'contabilidad', 'Contabilidad PUC y Tesorería', 'cash_receipts', 'created_at', 'date', '', ['todos'], 'Fecha de emisión del recaudo.', 161],
            ['recibo.tercero', 'Pagador / Tercero recibo', 'contabilidad', 'Contabilidad PUC y Tesorería', 'cash_receipts', 'payer_name', 'text', '', ['todos'], 'Persona o empresa que realiza el pago.', 162],
            ['recibo.concepto', 'Concepto del recaudo', 'contabilidad', 'Contabilidad PUC y Tesorería', 'cash_receipts', 'concept', 'text', '', ['todos'], 'Detalle del pago recibido.', 163],
            ['recibo.valor', 'Valor Recibo de Caja ($)', 'contabilidad', 'Contabilidad PUC y Tesorería', 'cash_receipts', 'amount', 'currency', '', ['todos'], 'Monto recaudado en pesos.', 164],
            ['recibo.valor_letras', 'Valor Recibo en letras COP', 'contabilidad', 'Contabilidad PUC y Tesorería', 'cash_receipts', 'amount', 'currency_words', '', ['todos'], 'Monto recaudado en letras.', 165],
            ['contabilidad.comprobante_numero', 'Número Factura / Gasto PUC', 'contabilidad', 'Contabilidad PUC y Tesorería', 'acc_vouchers', 'code', 'text', '', ['todos'], 'Consecutivo factura CxC o gasto CxP.', 166],
            ['contabilidad.tercero', 'Tercero contable', 'contabilidad', 'Contabilidad PUC y Tesorería', 'acc_vouchers', 'third_party_name', 'text', '', ['todos'], 'Cliente o proveedor contable.', 167],
            ['contabilidad.subtotal', 'Subtotal comprobante ($)', 'contabilidad', 'Contabilidad PUC y Tesorería', 'acc_vouchers', 'subtotal', 'currency', '', ['todos'], 'Base gravable antes de IVA.', 168],
            ['contabilidad.iva', 'IVA liquidado ($)', 'contabilidad', 'Contabilidad PUC y Tesorería', 'acc_vouchers', 'iva_amount', 'currency', '', ['todos'], 'Impuesto sobre las ventas.', 169],
            ['contabilidad.total', 'Total comprobante ($)', 'contabilidad', 'Contabilidad PUC y Tesorería', 'acc_vouchers', 'total_amount', 'currency', '', ['todos'], 'Valor neto del documento contable.', 170],

            // 7. INVENTARIOS Y ACTAS
            ['inventario.codigo', 'Código de Inventario', 'inventario', 'Inventarios y Actas de Entrega', 'inventories', 'code', 'text', '', ['todos'], 'Consecutivo del acta de inventario.', 180],
            ['inventario.tipo', 'Tipo de Inventario (Entrega/Recibo)', 'inventario', 'Inventarios y Actas de Entrega', 'inventories', 'type_name', 'text', '', ['todos'], 'Entrega inicial o restitución.', 181],
            ['inventario.fecha', 'Fecha del Inventario', 'inventario', 'Inventarios y Actas de Entrega', 'inventories', 'created_at', 'date', '', ['todos'], 'Fecha del acta de inspección.', 182],
            ['inventario.observaciones', 'Observaciones generales inventario', 'inventario', 'Inventarios y Actas de Entrega', 'inventories', 'description', 'text', '', ['todos'], 'Notas del estado físico del inmueble.', 183],

            // 8. SERVICIOS PROFESIONALES Y ENSERES
            ['servicio.nombre', 'Nombre del servicio profesional', 'servicio', 'Servicios Profesionales y Enseres', 'services', 'name', 'text', '', ['todos'], 'Ej: Avalúos Certificados, Propiedad Horizontal...', 190],
            ['servicio.precio', 'Tarifa / Precio del servicio ($)', 'servicio', 'Servicios Profesionales y Enseres', 'services', 'price', 'currency', '', ['todos'], 'Valor referencial del servicio.', 191],
            ['servicio.descripcion', 'Resumen del servicio', 'servicio', 'Servicios Profesionales y Enseres', 'services', 'description', 'text', '', ['todos'], 'Alcance del servicio profesional.', 192],
            ['servicio.avaluos_whatsapp', 'WhatsApp Avalúos Certificados', 'servicio', 'Servicios Profesionales y Enseres', null, null, 'phone', '+57 310 867 7862', ['todos'], 'Línea directa de Avalúos R.A.A.', 193],
            ['servicio.avaluos_email', 'Correo Avalúos Certificados', 'servicio', 'Servicios Profesionales y Enseres', null, null, 'email', 'avaluadorfernandoperez@gmail.com', ['todos'], 'Email oficial de avalúos.', 194],
            ['servicio.avaluos_web', 'Web Avalúos Certificados', 'servicio', 'Servicios Profesionales y Enseres', null, null, 'text', 'www.avaluadorfernandoperez.com', ['todos'], 'Portal especializado de avalúos.', 195],
            ['enser.nombre', 'Nombre del enser / producto', 'servicio', 'Servicios Profesionales y Enseres', 'products', 'name', 'text', '', ['todos'], 'Artículo de la tienda de enseres.', 196],
            ['enser.precio', 'Precio del enser ($)', 'servicio', 'Servicios Profesionales y Enseres', 'products', 'price', 'currency', '', ['todos'], 'Precio de venta del enser.', 197],

            // 9. CRM, AGENDA, PQRSF Y NOTICIAS
            ['crm.noticia_titulo', 'Titular noticia / blog SEO', 'crm', 'CRM, Agenda, PQRSF y Portal', 'posts', 'name', 'text', '', ['todos'], 'Título de la publicación editorial.', 200],
            ['crm.pqrsf_radicado', 'Radicado PQRSF', 'crm', 'CRM, Agenda, PQRSF y Portal', null, null, 'text', '', ['todos'], 'Número de seguimiento atención al cliente.', 201],
            ['crm.agenda_fecha', 'Fecha cita / visita programada', 'crm', 'CRM, Agenda, PQRSF y Portal', null, null, 'date', '', ['todos'], 'Fecha agendada en Google Calendar.', 202],
            ['crm.agenda_hora', 'Hora cita / visita programada', 'crm', 'CRM, Agenda, PQRSF y Portal', null, null, 'text', '', ['todos'], 'Hora de la visita o reunión.', 203],

            // 10. PARÁMETROS LEGALES COLOMBIA (ENLAZADO EN VIVO CON ColombiaLegalParamsService 2020-2026)
            ['parametro.anio', 'Vigencia legal activa (Año)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'year', 'number', '2026', ['todos'], 'Año fiscal y laboral consultado.', 210],
            ['parametro.smmlv', 'SMMLV Colombia vigente ($)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'smmlv', 'currency', '', ['todos'], 'Salario Mínimo Legal Mensual Vigente en vivo.', 211],
            ['parametro.smmlv_letras', 'SMMLV en letras COP', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'smmlv', 'currency_words', '', ['todos'], 'SMMLV expresado en letras.', 212],
            ['parametro.auxilio_transporte', 'Auxilio de Transporte vigente ($)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'auxilio_transporte', 'currency', '', ['todos'], 'Auxilio legal de transporte/conectividad.', 213],
            ['parametro.salario_integral_min', 'Salario Integral Mínimo (13 SMMLV)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'salario_integral_min', 'currency', '', ['todos'], 'Umbral mínimo de salario integral.', 214],
            ['parametro.uvt', 'UVT DIAN vigente ($)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'uvt', 'currency', '', ['todos'], 'Unidad de Valor Tributario DIAN.', 215],
            ['parametro.uvb', 'UVB MinHacienda vigente ($)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'uvb', 'currency', '', ['todos'], 'Unidad de Valor Básico Ley 2294/2023.', 216],
            ['parametro.sancion_minima_dian', 'Sanción Mínima DIAN (10 UVT)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'sancion_minima_dian', 'currency', '', ['todos'], 'Art. 639 Estatuto Tributario.', 217],
            ['parametro.ipc_arriendo', 'Tope Reajuste Arriendo Ley 820 (%)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'ipc_arriendo', 'percent', '', ['todos'], 'IPC DANE año inmediatamente anterior.', 218],
            ['parametro.jornada_semanal', 'Jornada Laboral Máxima Semanal (h)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'jornada_semanal', 'number', '', ['todos'], 'Ley 2101/2021 y Ley 2466/2025.', 219],
            ['parametro.recargo_nocturno_inicio', 'Hora inicio jornada nocturna', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'recargo_nocturno_inicio', 'text', '', ['todos'], '21:00 (2020-2025) / 19:00 (2026).', 220],
            ['parametro.recargo_dominical', 'Recargo Dominical y Festivo (%)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'recargo_dominical', 'percent', '', ['todos'], '75% / 80% / 90% / 100%.', 221],
            ['parametro.monetizacion_sena_valor', 'Valor Monetización SENA mensual ($)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'monetizacion_sena_valor', 'currency', '', ['todos'], '1,0 SMMLV (2020-2024) / 1,5 SMMLV (2025-2026).', 222],
            ['parametro.renta_pj_pct', 'Tarifa Renta Personas Jurídicas (%)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'renta_pj_pct', 'percent', '', ['todos'], 'Art. 240 E.T.', 223],
            ['parametro.iva_general_pct', 'Tarifa General IVA (%)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'iva_general_pct', 'percent', '', ['todos'], 'Art. 468 E.T.', 224],
            ['parametro.vis_tope_cop', 'Tope Vivienda VIS 135 SMMLV ($)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'vis_tope_cop', 'currency', '', ['todos'], 'Valor máximo VIS municipios generales.', 225],
            ['parametro.vis_aglomeracion_cop', 'Tope VIS Aglomeración 150 SMMLV ($)', 'parametros', 'Parámetros Legales Colombia (2020–2026)', 'sys_settings', 'vis_aglomeracion_cop', 'currency', '', ['todos'], 'Valor máximo VIS aglomeraciones >1M hab.', 226],

            // 11. FECHAS DEL SISTEMA
            ['fecha.hoy', 'Fecha actual (dd/mm/aaaa)', 'fecha', 'Fechas del Sistema', null, null, 'date', '', ['todos'], 'Fecha del día en formato corto.', 240],
            ['fecha.hoy_letras', 'Fecha formal en letras', 'fecha', 'Fechas del Sistema', null, null, 'date_words', '', ['todos'], 'Ej: a los veintiocho (28) días del mes de diciembre...', 241],
            ['fecha.mes', 'Mes actual en letras', 'fecha', 'Fechas del Sistema', null, null, 'text', '', ['todos'], 'Nombre del mes en español.', 242],
            ['fecha.anio', 'Año actual', 'fecha', 'Fechas del Sistema', null, null, 'number', '', ['todos'], 'Año calendario en curso.', 243],
            ['fecha.hora', 'Hora actual (HH:MM)', 'fecha', 'Fechas del Sistema', null, null, 'text', '', ['todos'], 'Hora local Colombia.', 244],
        ];
    }

    /**
     * Siembra (o restaura si $overwrite=true) todas las variables base en sys_dynamic_variables.
     */
    public static function seedDefaultVariables(bool $overwrite = false): int
    {
        if (!Schema::hasTable('sys_dynamic_variables')) {
            return 0;
        }

        $affected = 0;
        foreach (self::defaultDefinitions() as $d) {
            $payload = [
                'label' => $d[1],
                'module_key' => $d[2],
                'group_name' => $d[3],
                'source_table' => $d[4],
                'source_column' => $d[5],
                'value_type' => $d[6],
                'default_value' => $d[7],
                'applicable_modules' => json_encode($d[8], JSON_UNESCAPED_UNICODE),
                'description' => $d[9],
                'is_system' => true,
                'active' => 'Si',
                'sort_order' => $d[10],
            ];

            $existing = DynamicVariable::withTrashed()->where('var_key', $d[0])->first();
            if (!$existing) {
                DynamicVariable::create(array_merge(['var_key' => $d[0]], $payload));
                $affected++;
            } elseif ($overwrite) {
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $existing->fill($payload);
                $existing->save();
                $affected++;
            }
        }

        return $affected;
    }

    /**
     * Retorna variables activas agrupadas por `group_name`, filtrables por módulo de destino.
     */
    public static function groupedForModule(?string $targetModule = null): array
    {
        try {
            self::ensureSchemaReady();
            $rows = DynamicVariable::where('active', 'Si')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $groups = [];
            foreach ($rows as $row) {
                if ($targetModule && $targetModule !== 'todos' && !$row->appliesToModule($targetModule)) {
                    continue;
                }
                $g = $row->group_name ?: 'Variables Personalizadas';
                $groups[$g][] = [
                    'id' => $row->id,
                    'key' => $row->var_key,
                    'label' => $row->label,
                    'module_key' => $row->module_key,
                    'value_type' => $row->value_type,
                    'default_value' => $row->default_value,
                    'description' => $row->description,
                    'is_system' => (bool) $row->is_system,
                ];
            }
            if (!empty($groups)) {
                return $groups;
            }
        } catch (\Throwable $e) {
        }

        // Fallback en memoria sin BD
        $groups = [];
        foreach (self::defaultDefinitions() as $d) {
            $groups[$d[3]][] = [
                'key' => $d[0],
                'label' => $d[1],
                'module_key' => $d[2],
                'value_type' => $d[6],
                'default_value' => $d[7],
                'description' => $d[9],
                'is_system' => true,
            ];
        }
        return $groups;
    }

    /**
     * Construye el diccionario de valores reales combinando cualquier entidad de cualquier módulo + parámetros 2020-2026 + variables personalizadas.
     */
    public static function buildContext(array $entities = [], ?int $fiscalYear = null): array
    {
        $safe = function (callable $fn, $default = '') {
            try {
                $val = $fn();
                return ($val !== null && $val !== '') ? $val : $default;
            } catch (\Throwable $e) {
                return $default;
            }
        };

        $ctx = [];

        // 1. Valores fijos / por defecto definidos en sys_dynamic_variables (incluyendo personalizadas del usuario)
        $customRows = collect();
        try {
            self::ensureSchemaReady();
            $customRows = DynamicVariable::where('active', 'Si')->get();
            foreach ($customRows as $vr) {
                if ($vr->default_value !== null && trim((string) $vr->default_value) !== '') {
                    $ctx[$vr->var_key] = self::formatValue($vr->default_value, $vr->value_type);
                }
            }
        } catch (\Throwable $e) {
        }

        // 2. Fechas del sistema
        $now = Carbon::now();
        $months = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
        $ctx['fecha.hoy'] = $now->format('d/m/Y');
        $ctx['fecha.hoy_letras'] = LegalTemplateEngine::formalDateWords($now);
        $ctx['fecha.mes'] = ucfirst($months[((int) $now->format('n')) - 1]);
        $ctx['fecha.anio'] = $now->format('Y');
        $ctx['fecha.hora'] = $now->format('H:i');

        // 3. Parámetros Globales Colombia (2020-2026) en tiempo real
        $year = $fiscalYear ?: ColombiaLegalParamsService::activeYear();
        $lp = ColombiaLegalParamsService::forYear($year);
        $ctx['parametro.anio'] = (string) $lp['year'];
        $ctx['parametro.smmlv'] = LegalTemplateEngine::formatCop((float) $lp['smmlv']);
        $ctx['parametro.smmlv_letras'] = LegalTemplateEngine::copToWords((float) $lp['smmlv']);
        $ctx['parametro.auxilio_transporte'] = LegalTemplateEngine::formatCop((float) $lp['auxilio_transporte']);
        $ctx['parametro.salario_integral_min'] = LegalTemplateEngine::formatCop((float) $lp['salario_integral_min']);
        $ctx['parametro.uvt'] = LegalTemplateEngine::formatCop((float) $lp['uvt']);
        $ctx['parametro.uvb'] = $lp['uvb'] > 0 ? LegalTemplateEngine::formatCop((float) $lp['uvb']) : 'No vigente';
        $ctx['parametro.sancion_minima_dian'] = LegalTemplateEngine::formatCop((float) $lp['sancion_minima_dian']);
        $ctx['parametro.ipc_arriendo'] = number_format((float) $lp['ipc_arriendo'], 2, ',', '.') . '%';
        $ctx['parametro.jornada_semanal'] = $lp['jornada_semanal'] . ' horas/semana';
        $ctx['parametro.recargo_nocturno_inicio'] = (string) $lp['recargo_nocturno_inicio'];
        $ctx['parametro.recargo_dominical'] = $lp['recargo_dominical'] . '%';
        $ctx['parametro.monetizacion_sena_valor'] = LegalTemplateEngine::formatCop((float) $lp['monetizacion_sena_valor']);
        $ctx['parametro.renta_pj_pct'] = $lp['renta_pj_pct'] . '%';
        $ctx['parametro.iva_general_pct'] = $lp['iva_general_pct'] . '%';
        $ctx['parametro.vis_tope_cop'] = LegalTemplateEngine::formatCop((float) $lp['vis_tope_cop']);
        $ctx['parametro.vis_aglomeracion_cop'] = LegalTemplateEngine::formatCop((float) $lp['vis_aglomeracion_cop']);

        // Resolver entidades por objeto o ID
        $resolved = [];

        // 4. Agencia
        $agency = $entities['agency'] ?? null;
        if (is_numeric($agency)) {
            $agency = $safe(fn () => Agency::find((int) $agency), null);
        }
        if (!$agency instanceof Agency) {
            $agency = $safe(fn () => Agency::where('active', 'Si')->orWhere('id', 1)->first(), null);
        }
        if ($agency instanceof Agency) {
            $resolved['agencies'] = $agency;
            $ctx['agencia.nombre'] = $safe(fn () => $agency->name, $ctx['agencia.nombre'] ?? 'Consulta Mis Inmuebles S.A.S.');
            $ctx['agencia.nit'] = $safe(fn () => $agency->nit, $ctx['agencia.nit'] ?? '901.575.056-8');
            $ctx['agencia.representante'] = $safe(fn () => optional($agency->ceo)->fullname, $ctx['agencia.representante'] ?? 'Fernando Andrés Pérez Alarcón');
            $ctx['agencia.direccion'] = $safe(fn () => $agency->address, $ctx['agencia.direccion'] ?? '');
            $ctx['agencia.ciudad'] = $safe(fn () => optional($agency->city)->city_name, 'Ibagué');
            $ctx['agencia.telefono'] = $safe(fn () => $agency->phone, '+57 320 305 2255');
            $ctx['agencia.email'] = $safe(fn () => $agency->email, 'info@consultamisinmuebles.com');
            $ctx['agencia.web'] = $safe(fn () => $agency->website, 'https://consultamisinmuebles.com');
            $ctx['agencia.banco'] = $safe(fn () => optional($agency->bank)->name, 'Bancolombia');
            $ctx['agencia.tipo_cuenta'] = $safe(fn () => optional($agency->type_account_bank)->name, 'Cuenta de Ahorros');
            $ctx['agencia.numero_cuenta'] = $safe(fn () => $agency->account_number, 'Consultar cuenta oficial');
        }

        // 5. Inmueble (Property)
        $property = $entities['property'] ?? null;
        if (is_numeric($property)) {
            $property = $safe(fn () => Property::withTrashed()->find((int) $property), null);
        }
        if ($property instanceof Property) {
            $resolved['properties'] = $property;
            $salePrice = (float) ($property->sale_price ?? 0);
            $rentPrice = (float) ($property->rent_price ?? 0);
            $adminFee = (float) ($property->administration ?? 0);
            $ctx['inmueble.codigo'] = (string) ($property->code ?? '');
            $ctx['inmueble.titulo'] = (string) ($property->title ?? '');
            $ctx['inmueble.categoria'] = $safe(fn () => optional($property->category)->name, 'Inmueble');
            $ctx['inmueble.estado'] = $safe(fn () => optional($property->status)->name, '');
            $ctx['inmueble.direccion'] = (string) ($property->address ?? '');
            $ctx['inmueble.barrio'] = $safe(fn () => optional($property->neighborhoodByCode)->neighborhood_name, '')
                ?: $safe(fn () => optional($property->neighborhood)->neighborhood_name, '');
            $ctx['inmueble.ciudad'] = $safe(fn () => optional($property->city)->city_name, 'Ibagué');
            $ctx['inmueble.departamento'] = $safe(fn () => optional($property->state)->state_name, 'Tolima');
            $ctx['inmueble.estrato'] = $safe(fn () => optional($property->stratum)->name, '');
            $ctx['inmueble.area_total'] = ($property->total_area ?: $property->area) ? (($property->total_area ?: $property->area) . ' m²') : '';
            $ctx['inmueble.area_construida'] = $property->built_area ? ($property->built_area . ' m²') : '';
            $ctx['inmueble.habitaciones'] = (string) ($property->bedrooms ?? '');
            $ctx['inmueble.banos'] = (string) ($property->bathrooms ?? '');
            $ctx['inmueble.parqueaderos'] = (string) ($property->garages ?? '');
            $ctx['inmueble.precio_venta'] = $salePrice > 0 ? LegalTemplateEngine::formatCop($salePrice) : '';
            $ctx['inmueble.precio_venta_letras'] = $salePrice > 0 ? LegalTemplateEngine::copToWords($salePrice) : '';
            $ctx['inmueble.precio_arriendo'] = $rentPrice > 0 ? LegalTemplateEngine::formatCop($rentPrice) : '';
            $ctx['inmueble.precio_arriendo_letras'] = $rentPrice > 0 ? LegalTemplateEngine::copToWords($rentPrice) : '';
            $ctx['inmueble.administracion'] = $adminFee > 0 ? LegalTemplateEngine::formatCop($adminFee) : 'No aplica';
            $ctx['inmueble.matricula'] = (string) ($property->enrollment ?? '');
            $ctx['inmueble.url'] = $property->slug ? url('/detalle-de-inmueble/' . $property->slug) : url('/inmuebles');

            // Copropiedad / Propiedad Horizontal vinculada al inmueble (Ley 675/2001)
            $linkedCop = $safe(fn () => method_exists($property, 'resolvedCopropiedad') ? $property->resolvedCopropiedad() : null, null);
            if ($linkedCop) {
                $ctx['inmueble.copropiedad'] = (string) ($linkedCop->complex_name ?? '');
                $ctx['inmueble.ph_nit'] = (string) ($linkedCop->nit ?? '');
                $ctx['inmueble.ph_administrador'] = (string) ($linkedCop->admin_name ?? '');
                $ctx['inmueble.ph_telefono'] = (string) ($linkedCop->admin_phone ?? '');
                $ctx['inmueble.ph_correo'] = (string) ($linkedCop->admin_email ?? '');
                $ctx['inmueble.ph_regimen'] = (string) ($linkedCop->ph_regime ?? 'Residencial');
            }

            // Servicios públicos domiciliarios del inmueble
            $psList = $safe(fn () => \App\Models\PropertyPublicService::forProperty((int) $property->id), collect());
            if ($psList instanceof \Illuminate\Support\Collection && $psList->isNotEmpty()) {
                $ctx['inmueble.servicios_publicos'] = \App\Models\PropertyPublicService::formatSummaryForDocuments((int) $property->id);
                $byType = $psList->keyBy('service_type');
                foreach (['acueducto' => 'agua', 'energia' => 'energia', 'gas' => 'gas', 'aseo' => 'aseo', 'internet' => 'internet'] as $tKey => $varPrefix) {
                    $svc = $byType->get($tKey);
                    if ($svc) {
                        $ctx['inmueble.' . $varPrefix . '_empresa'] = (string) ($svc->provider_name ?? '');
                        $ctx['inmueble.' . $varPrefix . '_codigo'] = (string) ($svc->account_code ?? '');
                        if (in_array($varPrefix, ['agua', 'energia', 'gas'], true)) {
                            $ctx['inmueble.' . $varPrefix . '_medidor'] = (string) ($svc->meter_number ?? '');
                        }
                    }
                }
            }
        }

        // 6. Usuario (User)
        $user = $entities['user'] ?? null;
        if (is_numeric($user)) {
            $user = $safe(fn () => User::withTrashed()->find((int) $user), null);
        }
        if ($user instanceof User) {
            $resolved['users'] = $user;
            $ctx['usuario.nombre'] = (string) ($user->fullname ?: trim($user->name . ' ' . $user->last_name));
            $ctx['usuario.documento'] = (string) ($user->document ?? '');
            $ctx['usuario.codigo'] = (string) ($user->code ?? '');
            $ctx['usuario.cargo'] = $safe(fn () => optional($user->position)->name, '');
            $ctx['usuario.telefono'] = (string) ($user->phone ?? $user->cellphone ?? '');
            $ctx['usuario.email'] = (string) ($user->email ?? '');
            $ctx['usuario.direccion'] = (string) ($user->address ?? '');
            if (empty($ctx['parte1.nombre'])) {
                $ctx['parte1.nombre'] = $ctx['usuario.nombre'];
                $ctx['parte1.documento'] = $ctx['usuario.documento'];
                $ctx['parte1.telefono'] = $ctx['usuario.telefono'];
                $ctx['parte1.email'] = $ctx['usuario.email'];
                $ctx['parte1.direccion'] = $ctx['usuario.direccion'];
            }
        }

        // 7. Contrato Jurídico (LegalContract)
        $contract = $entities['contract'] ?? null;
        if (is_numeric($contract)) {
            $contract = $safe(fn () => LegalContract::find((int) $contract), null);
        }
        if ($contract instanceof LegalContract) {
            $resolved['legal_contracts'] = $contract;
            $contractCtx = LegalTemplateEngine::buildContextFromContract($contract, $agency, $property, false);
            $ctx = array_merge($ctx, $contractCtx);
        }

        // 8. Contrato Laboral RRHH (HrContract)
        $hrContract = $entities['hr_contract'] ?? null;
        if (is_numeric($hrContract) && Schema::hasTable('hr_contracts')) {
            $hrContract = $safe(fn () => HrContract::find((int) $hrContract), null);
        }
        if ($hrContract instanceof HrContract) {
            $resolved['hr_contracts'] = $hrContract;
            $sal = (float) ($hrContract->base_salary ?? 0);
            $ctx['rrhh.contrato_codigo'] = (string) ($hrContract->code ?? '');
            $ctx['rrhh.empleado_nombre'] = (string) ($hrContract->employee_name ?? '');
            $ctx['rrhh.empleado_documento'] = (string) ($hrContract->employee_document ?? '');
            $ctx['rrhh.cargo'] = (string) ($hrContract->position_title ?? '');
            $ctx['rrhh.clase_contrato'] = HrPayrollCalculator::CONTRACT_CLASSES[$hrContract->contract_class]['label'] ?? (string) $hrContract->contract_class;
            $ctx['rrhh.salario_base'] = LegalTemplateEngine::formatCop($sal);
            $ctx['rrhh.salario_base_letras'] = LegalTemplateEngine::copToWords($sal);
            $ctx['rrhh.jornada_semanal'] = (string) ($hrContract->weekly_hours_regime ?? 42) . ' horas/semana';
            $ctx['rrhh.fecha_ingreso'] = LegalTemplateEngine::formatDateEs($hrContract->start_date);
            $ctx['rrhh.eps'] = (string) ($hrContract->eps_name ?? '');
            $ctx['rrhh.afp'] = (string) ($hrContract->afp_name ?? '');
            $ctx['rrhh.arl_riesgo'] = 'Nivel ' . (string) ($hrContract->arl_risk_level ?? 1);
        }

        // 9. Liquidación Nómina (HrPayroll)
        $hrPayroll = $entities['hr_payroll'] ?? null;
        if (is_numeric($hrPayroll) && Schema::hasTable('hr_payrolls')) {
            $hrPayroll = $safe(fn () => HrPayroll::find((int) $hrPayroll), null);
        }
        if ($hrPayroll instanceof HrPayroll) {
            $resolved['hr_payrolls'] = $hrPayroll;
            $ctx['rrhh.nomina_periodo'] = (string) ($hrPayroll->period_label ?? '');
            $ctx['rrhh.nomina_neto'] = LegalTemplateEngine::formatCop((float) ($hrPayroll->net_pay ?? 0));
            $ctx['rrhh.nomina_costo_empresa'] = LegalTemplateEngine::formatCop((float) ($hrPayroll->total_employer_cost ?? 0));
        }

        // 10. Recibo de Caja (CashReceipt)
        $receipt = $entities['cash_receipt'] ?? null;
        if (is_numeric($receipt) && Schema::hasTable('cash_receipts')) {
            $receipt = $safe(fn () => CashReceipt::find((int) $receipt), null);
        }
        if ($receipt instanceof CashReceipt) {
            $resolved['cash_receipts'] = $receipt;
            $val = (float) ($receipt->amount ?? $receipt->value ?? 0);
            $ctx['recibo.codigo'] = (string) ($receipt->code ?? ('RC-' . $receipt->id));
            $ctx['recibo.fecha'] = LegalTemplateEngine::formatDateEs($receipt->created_at);
            $ctx['recibo.tercero'] = (string) ($receipt->payer_name ?? $receipt->client_name ?? optional($receipt->user)->fullname ?? '');
            $ctx['recibo.concepto'] = (string) ($receipt->concept ?? $receipt->description ?? '');
            $ctx['recibo.valor'] = LegalTemplateEngine::formatCop($val);
            $ctx['recibo.valor_letras'] = LegalTemplateEngine::copToWords($val);
        }

        // 11. Comprobante Contable PUC (AccVoucher)
        $voucher = $entities['acc_voucher'] ?? null;
        if (is_numeric($voucher) && Schema::hasTable('acc_vouchers')) {
            $voucher = $safe(fn () => AccVoucher::find((int) $voucher), null);
        }
        if ($voucher instanceof AccVoucher) {
            $resolved['acc_vouchers'] = $voucher;
            $ctx['contabilidad.comprobante_numero'] = (string) ($voucher->code ?? '');
            $ctx['contabilidad.tercero'] = (string) ($voucher->third_party_name ?? '');
            $ctx['contabilidad.subtotal'] = LegalTemplateEngine::formatCop((float) ($voucher->subtotal ?? 0));
            $ctx['contabilidad.iva'] = LegalTemplateEngine::formatCop((float) ($voucher->iva_amount ?? 0));
            $ctx['contabilidad.total'] = LegalTemplateEngine::formatCop((float) ($voucher->total_amount ?? 0));
        }

        // 12. Inventario (Inventory)
        $inventory = $entities['inventory'] ?? null;
        if (is_numeric($inventory) && Schema::hasTable('inventories')) {
            $inventory = $safe(fn () => Inventory::find((int) $inventory), null);
        }
        if ($inventory instanceof Inventory) {
            $resolved['inventories'] = $inventory;
            $ctx['inventario.codigo'] = (string) ($inventory->code ?? ('INV-' . $inventory->id));
            $ctx['inventario.tipo'] = $safe(fn () => optional($inventory->typeinventory)->name, '');
            $ctx['inventario.fecha'] = LegalTemplateEngine::formatDateEs($inventory->created_at);
            $ctx['inventario.observaciones'] = strip_tags((string) ($inventory->description ?? ''));
        }

        // 13. Servicio Profesional (Service)
        $service = $entities['service'] ?? null;
        if (is_numeric($service) && Schema::hasTable('services')) {
            $service = $safe(fn () => Service::find((int) $service), null);
        }
        if ($service instanceof Service) {
            $resolved['services'] = $service;
            $ctx['servicio.nombre'] = (string) ($service->name ?? '');
            $ctx['servicio.precio'] = !empty($service->price) ? LegalTemplateEngine::formatCop((float) $service->price) : 'A convenir';
            $ctx['servicio.descripcion'] = strip_tags((string) ($service->description ?? ''));
        }

        // 14. Producto / Enser (Product)
        $product = $entities['product'] ?? null;
        if (is_numeric($product) && Schema::hasTable('products')) {
            $product = $safe(fn () => Product::find((int) $product), null);
        }
        if ($product instanceof Product) {
            $resolved['products'] = $product;
            $ctx['enser.nombre'] = (string) ($product->name ?? '');
            $ctx['enser.precio'] = !empty($product->price) ? LegalTemplateEngine::formatCop((float) $product->price) : '';
        }

        // 15. Noticia / Blog (Post)
        $post = $entities['post'] ?? null;
        if (is_numeric($post) && Schema::hasTable('posts')) {
            $post = $safe(fn () => Post::find((int) $post), null);
        }
        if ($post instanceof Post) {
            $resolved['posts'] = $post;
            $ctx['crm.noticia_titulo'] = (string) ($post->name ?? $post->title ?? '');
        }

        // 16. Resolución automática de cualquier variable personalizada enlazada a source_table + source_column
        foreach ($customRows as $vr) {
            if ($vr->is_system || empty($vr->source_table) || empty($vr->source_column)) {
                continue;
            }
            $tbl = (string) $vr->source_table;
            $col = (string) $vr->source_column;
            $rawVal = null;

            if ($tbl === 'sys_settings') {
                $rawVal = $lp[$col] ?? SystemModuleService::getSetting($col);
            } elseif (isset($resolved[$tbl])) {
                $entity = $resolved[$tbl];
                $rawVal = data_get($entity, $col);
            }

            if ($rawVal !== null && $rawVal !== '') {
                $ctx[$vr->var_key] = self::formatValue($rawVal, $vr->value_type);
            }
        }

        // 17. Overrides manuales pasados al vuelo
        if (!empty($entities['custom']) && is_array($entities['custom'])) {
            foreach ($entities['custom'] as $k => $v) {
                if ($v !== null && trim((string) $v) !== '') {
                    $ctx[$k] = (string) $v;
                }
            }
        }

        return $ctx;
    }

    /**
     * Formatea un valor según su tipo declarado en sys_dynamic_variables.
     */
    public static function formatValue($value, string $valueType = 'text'): string
    {
        if ($value === null || $value === '') {
            return '';
        }
        switch ($valueType) {
            case 'currency':
                return is_numeric($value) ? LegalTemplateEngine::formatCop((float) $value) : (string) $value;
            case 'currency_words':
                return is_numeric($value) ? LegalTemplateEngine::copToWords((float) $value) : (string) $value;
            case 'percent':
                $s = (string) $value;
                return str_contains($s, '%') ? $s : ($s . '%');
            case 'date':
                return LegalTemplateEngine::formatDateEs($value);
            case 'date_words':
                try {
                    return LegalTemplateEngine::formalDateWords(Carbon::parse($value));
                } catch (\Throwable $e) {
                    return (string) $value;
                }
            case 'number':
                return is_numeric($value) ? number_format((float) $value, 0, ',', '.') : (string) $value;
            default:
                return (string) $value;
        }
    }

    /**
     * Compila cualquier texto o HTML reemplazando todas las etiquetas {{clave}}.
     * Soporta variables de tipo `html` sin escapar si se declara explícitamente como tipo html en el catálogo.
     */
    public static function compile(string $templateHtml, array $context, bool $highlightMissing = true): string
    {
        $htmlKeys = [];
        try {
            if (Schema::hasTable('sys_dynamic_variables')) {
                $htmlKeys = DynamicVariable::where('value_type', 'html')->pluck('var_key')->flip()->all();
            }
        } catch (\Throwable $e) {
        }

        return (string) preg_replace_callback('/\{\{\s*([a-zA-Z0-9_\.\-]+)\s*\}\}/', function ($m) use ($context, $highlightMissing, $htmlKeys) {
            $key = $m[1];
            $val = $context[$key] ?? null;
            if ($val !== null && trim((string) $val) !== '') {
                return isset($htmlKeys[$key]) ? (string) $val : e((string) $val);
            }
            if ($highlightMissing) {
                return '<span class="jur-var-missing" style="background:#fef3c7;color:#92400e;border:1px dashed #f59e0b;padding:1px 6px;border-radius:4px;font-weight:700;">[' . e($key) . ']</span>';
            }
            return '_______________________';
        }, $templateHtml);
    }

    /**
     * Devuelve columnas reales disponibles de las tablas principales para asistir al usuario al enlazar variables.
     */
    public static function inspectTableColumns(string $table): array
    {
        if (!array_key_exists($table, self::SOURCE_TABLES) || $table === '') {
            return [];
        }
        try {
            if ($table === 'sys_settings') {
                return array_merge(array_keys(ColombiaLegalParamsService::fieldSchema()), [
                    'year', 'salario_integral_min', 'sancion_minima_dian', 'monetizacion_sena_valor', 'vip_tope_cop', 'vis_tope_cop', 'vis_aglomeracion_cop',
                ]);
            }
            if (Schema::hasTable($table)) {
                return Schema::getColumnListing($table);
            }
        } catch (\Throwable $e) {
        }
        return [];
    }
}
