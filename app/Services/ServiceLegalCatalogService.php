<?php

namespace App\Services;

use App\Models\Service;
use App\Models\TypePeriod;
use App\Models\TypeService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ServiceLegalCatalogService
{
    protected static bool $builtinsChecked = false;
    public const IMAGE_STYLES = [
        'editorial-emerald' => [
            'label' => 'Editorial Esmeralda & Oro',
            'overlay' => 'linear-gradient(180deg, rgba(15,23,42,0.12) 0%, rgba(15,23,42,0.22) 48%, rgba(10,36,20,0.88) 100%)',
            'accent' => '#16a34a',
            'badge_bg' => 'rgba(20, 83, 45, 0.92)',
            'badge_color' => '#ffffff',
            'ring' => '#22c55e',
        ],
        'luxury-gold' => [
            'label' => 'Lujo Dorado & Obsidiana',
            'overlay' => 'linear-gradient(180deg, rgba(15,23,42,0.10) 0%, rgba(15,23,42,0.28) 50%, rgba(15,23,42,0.92) 100%)',
            'accent' => '#eab308',
            'badge_bg' => 'rgba(234, 179, 8, 0.95)',
            'badge_color' => '#0f172a',
            'ring' => '#facc15',
        ],
        'juridical-slate' => [
            'label' => 'Jurídico Solemne',
            'overlay' => 'linear-gradient(180deg, rgba(15,23,42,0.16) 0%, rgba(15,23,42,0.34) 52%, rgba(15,23,42,0.94) 100%)',
            'accent' => '#0f766e',
            'badge_bg' => 'rgba(15, 23, 42, 0.92)',
            'badge_color' => '#fde047',
            'ring' => '#eab308',
        ],
        'proptech-modern' => [
            'label' => 'PropTech & Innovación',
            'overlay' => 'linear-gradient(180deg, rgba(2,6,23,0.12) 0%, rgba(6,78,59,0.26) 52%, rgba(2,6,23,0.92) 100%)',
            'accent' => '#10b981',
            'badge_bg' => 'rgba(6, 95, 70, 0.94)',
            'badge_color' => '#a7f3d0',
            'ring' => '#34d399',
        ],
    ];

    /**
     * Catálogo legal, técnico y comercial actualizado para Colombia (2025–2026)
     * indexado por slug canónico del servicio.
     */
    public static function catalog(): array
    {
        return [
            'administracion-en-propiedad-horizontal' => [
                'badge' => 'Ley 675 de 2001 · Copropiedades',
                'subtitle' => 'Gestión administrativa, financiera, contable, jurídica y operativa para edificios, conjuntos residenciales, comerciales y mixtos.',
                'image_style' => 'editorial-emerald',
                'image_caption' => 'Dirección integral de copropiedades con transparencia financiera, cumplimiento SG-SST y convivencia armónica.',
                'coverage' => 'Ibagué, Espinal, Melgar, Tolima y asesoría nacional',
                'estimated_time' => 'Empalme y puesta en marcha en 5 a 10 días hábiles',
                'target_audience' => 'Asambleas de Copropietarios, Consejos de Administración y Constructoras',
                'price_note' => 'Honorarios mensuales según número de unidades privadas y complejidad',
                'cta_text' => 'Solicitar Propuesta para Copropiedad',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>Brindamos <strong>administración profesional e integral de Propiedad Horizontal</strong> bajo estricto cumplimiento de la <strong>Ley 675 de 2001</strong>, garantizando la valorización patrimonial, transparencia absoluta en el manejo presupuestal y paz en la convivencia de tu edificio o conjunto.</p>'
                    . '<p>Nuestro equipo asume la representación legal de la persona jurídica sin ánimo de lucro, la ejecución rigurosa del presupuesto anual aprobado por la Asamblea General, la gestión preventiva y correctiva de zonas comunes, el recaudo eficiente de cartera ordinaria y extraordinaria, y el cumplimiento normativo ante alcaldías, DIAN, Ministerio de Trabajo y Superintendencia de Industria y Comercio.</p>'
                    . '<ul>'
                    . '<li><strong>Gobierno corporativo y actas:</strong> Convocatorias conformes a quórum, libros oficiales de actas, registro de propiedad horizontal y apoyo permanente al Consejo de Administración y Comité de Convivencia.</li>'
                    . '<li><strong>Transparencia contable NIIF:</strong> Estados financieros mensuales certificados bajo Orientación Técnica 15 del CTCP, conciliaciones bancarias, fondo de imprevistos (mínimo 1% anual) y reportes en línea.</li>'
                    . '<li><strong>Control de proveedores y pólizas obligatorias:</strong> Supervisión de vigilancia privada (SuperVigilancia), aseo, mantenimiento de ascensores, plantas, piscinas (Ley 1209 de 2008) y seguros obligatorios de bienes comunes contra incendio y terremoto.</li>'
                    . '</ul>',
                'legal_framework' => [
                    [
                        'law' => 'Ley 675 de 2001 (Arts. 15, 29–30, 37–51)',
                        'title' => 'Régimen de Propiedad Horizontal en Colombia',
                        'summary' => 'Regula la representación legal y responsabilidad civil del administrador (Art. 50), ejecución de presupuesto y cobro ejecutivo de expensas comunes con intereses moratorios (Arts. 29, 30 y 48), fondo de imprevistos (Art. 35) y pólizas obligatorias de bienes comunes (Art. 15).',
                    ],
                    [
                        'law' => 'Ley 1581 de 2012 y Decreto 1377 de 2013',
                        'title' => 'Protección de Datos Personales en Copropiedades (Habeas Data)',
                        'summary' => 'Obliga a implementar políticas de tratamiento de datos para cámaras CCTV, citofonía, minutas de portería, control biométrico y bases de propietarios y residentes.',
                    ],
                    [
                        'law' => 'Decreto 1072 de 2015 y Resolución 0312 de 2019',
                        'title' => 'Sistema de Gestión de Seguridad y Salud en el Trabajo (SG-SST)',
                        'summary' => 'Establece estándares mínimos obligatorios para copropiedades con trabajadores directos o contratistas en mantenimiento, aseo, alturas y zonas comunes.',
                    ],
                    [
                        'law' => 'Ley 1801 de 2016 y Ley 2220 de 2022',
                        'title' => 'Convivencia Ciudadana y Conciliación Extrajudicial',
                        'summary' => 'Define el debido proceso para sanciones por ruido, mascotas, uso indebido de zonas comunes y mecanismos alternativos de solución de conflictos.',
                    ],
                    [
                        'law' => 'Ley 1314 de 2009 · Orientación Técnica 15 CTCP · Estatuto Tributario',
                        'title' => 'Contabilidad NIIF y Cumplimiento Fiscal',
                        'summary' => 'Regula la presentación de estados financieros para copropiedades (Grupo 3 NIIF), retención en la fuente, información exógena y facturación electrónica cuando aplique explotación de áreas comunes.',
                    ],
                ],
                'deliverables' => [
                    'Diagnóstico inicial jurídico, financiero, contable y locativo de la copropiedad.',
                    'Informe mensual de gestión con ejecución presupuestal, balance, cartera y conciliaciones bancarias.',
                    'Matriz de mantenimiento preventivo de zonas comunes, equipos, bombas, cubiertas y ascensores.',
                    'Gestión de cobranza prejurídica y coordinación jurídica de cartera morosa con título ejecutivo (Art. 48 Ley 675).',
                    'Acompañamiento integral en Asambleas Ordinarias y Extraordinarias (presenciales, virtuales o mixtas).',
                    'Verificación documental de SG-SST, Habeas Data, pólizas obligatorias y contratos de vigilancia/aseo.',
                ],
                'requirements' => [
                    'Copia de la Escritura Pública del Reglamento de Propiedad Horizontal y sus reformas.',
                    'Certificado de existencia y representación legal expedido por la Alcaldía Municipal.',
                    'RUT actualizado de la copropiedad y últimos estados financieros aprobados.',
                    'Libro de actas de Asamblea y Consejo de Administración, inventario de zonas comunes y contratos vigentes.',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Visita técnica y diagnóstico', 'detail' => 'Inspeccionamos las instalaciones, revisamos cartera, contratos y riesgos legales/financieros actuales.'],
                    ['step' => '2', 'title' => 'Propuesta ante el Consejo o Asamblea', 'detail' => 'Presentamos plan de trabajo a 12 meses, cronograma de cumplimiento normativo y honorarios transparentes.'],
                    ['step' => '3', 'title' => 'Acta de empalme y representación legal', 'detail' => 'Recibimos formalmente libros, archivos, cuentas bancarias e inscribimos la nueva representación legal.'],
                    ['step' => '4', 'title' => 'Gestión mensual auditable', 'detail' => 'Operación diaria, atención a residentes, recaudo en línea y entrega mensual de informes certificados.'],
                ],
                'faqs' => [
                    ['q' => '¿Es obligatorio que la copropiedad tenga póliza de seguro de áreas comunes?', 'a' => 'Sí. El artículo 15 de la Ley 675 de 2001 obliga a todos los edificios o conjuntos sometidos a propiedad horizontal a constituir pólizas de seguro que cubran los bienes comunes contra los riesgos de incendio y terremoto.'],
                    ['q' => '¿Cómo se maneja el cobro de cuotas de administración en mora?', 'a' => 'Aplicamos gestión preventiva y prejurídica respetando el debido proceso. Si persiste la mora, el certificado de deuda expedido por el administrador presta mérito ejecutivo conforme al artículo 48 de la Ley 675 de 2001.'],
                    ['q' => '¿Pueden realizarse asambleas virtuales o mixtas legalmente?', 'a' => 'Sí. Conforme a los artículos 42 a 44 de la Ley 675 de 2001 y el Decreto 398 de 2020, garantizando quórum, trazabilidad de votaciones y conservación de grabación y acta.'],
                ],
            ],

            'administracion-inmobiliaria' => [
                'badge' => 'Ley 820 de 2003 · Renta Segura',
                'subtitle' => 'Administración integral de tus inmuebles en arriendo: estudio de inquilinos, póliza garantizada, recaudo puntual y cuidado del patrimonio.',
                'image_style' => 'editorial-emerald',
                'image_caption' => 'Rentabilidad mensual garantizada con contratos blindados, inventario audiovisual y respaldo asegurador.',
                'coverage' => 'Ibagué, Tolima y municipios aledaños',
                'estimated_time' => 'Promoción inmediata en menos de 24 horas tras consignación',
                'target_audience' => 'Propietarios, inversionistas y familias en Colombia o en el exterior',
                'price_note' => 'Comisión mensual sobre canon recaudado (según modalidad y póliza)',
                'cta_text' => 'Consignar mi Inmueble en Administración',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>Protege tu inversión y disfruta de una renta tranquila y puntual con nuestro servicio de <strong>Administración Inmobiliaria Integral</strong>. Nos encargamos del ciclo completo del arrendamiento de vivienda urbana y locales comerciales bajo estricto apego a la <strong>Ley 820 de 2003</strong> y el <strong>Código de Comercio (Arts. 518–524)</strong>.</p>'
                    . '<p>Actuamos como tu mandatario inmobiliario profesional (Arts. 2142–2199 del Código Civil): promocionamos el inmueble con fotografía de alto impacto, filtramos rigurosamente a los postulantes y codeudores mediante aseguradora aliada, elaboramos contratos jurídicamente blindados, documentamos inventarios escritos y en video HD, y garantizamos el control mensual de cánones, administración y servicios públicos.</p>'
                    . '<ul>'
                    . '<li><strong>Cero depósitos ilegales, 100% respaldo asegurador:</strong> Cumplimos el Art. 16 de la Ley 820 de 2003 sustituyendo depósitos informales por pólizas de arrendamiento que respaldan canon, administración, servicios públicos y asistencia jurídica en restitución.</li>'
                    . '<li><strong>Incremento anual regulado y notificaciones a término:</strong> Calculamos y notificamos legalmente los reajustes anuales hasta el IPC certificado por el DANE (Art. 20 Ley 820) o lo pactado en contratos comerciales.</li>'
                    . '<li><strong>Portal de estados de cuenta y recaudo digital:</strong> Recaudo por PSE, Wompi, transferencias y consignación oportuna al propietario con soporte tributario.</li>'
                    . '</ul>',
                'legal_framework' => [
                    [
                        'law' => 'Ley 820 de 2003 (Arts. 1–28)',
                        'title' => 'Régimen de Arrendamiento de Vivienda Urbana',
                        'summary' => 'Regula los requisitos del contrato, solidaridad entre arrendatarios, prohibición de depósitos en efectivo (Art. 16), tope anual de incremento hasta el IPC del año anterior (Art. 20), terminación unilateral y matrícula de arrendador.',
                    ],
                    [
                        'law' => 'Código de Comercio (Arts. 518–524)',
                        'title' => 'Arrendamiento de Locales Comerciales',
                        'summary' => 'Regula el derecho a la renovación tras 2 años de ocupación con el mismo establecimiento, desahucio con 6 meses de anticipación, indemnizaciones, cesión y subarriendo.',
                    ],
                    [
                        'law' => 'Código Civil Colombiano (Arts. 1973–2044 y 2142–2199)',
                        'title' => 'Contrato de Arrendamiento y Contrato de Mandato',
                        'summary' => 'Establece obligaciones de reparaciones locativas vs. necesarias, conservación de la cosa arrendada y facultades del mandatario inmobiliario frente al propietario.',
                    ],
                    [
                        'law' => 'Ley 1564 de 2012 (CGP, Art. 384)',
                        'title' => 'Proceso de Restitución de Inmueble Arrendado',
                        'summary' => 'Define el trámite expedito ante incumplimiento de pago o causales legales, exigiendo que el demandado acredite estar al día para ser oído en juicio.',
                    ],
                    [
                        'law' => 'Ley 1581 de 2012 · Ley 1266 de 2008 · Estatuto Tributario',
                        'title' => 'Habeas Data Financiero y Facturación Electrónica de Mandatos',
                        'summary' => 'Garantiza consultas autorizadas en centrales de riesgo, custodia de datos personales y correcta facturación electrónica de comisiones e IVA en inmuebles comerciales.',
                    ],
                ],
                'deliverables' => [
                    'Contrato de Mandato de Administración claro, transparente y sin cláusulas abusivas.',
                    'Estudio de solvencia económica, antecedentes y aprobación de póliza de arrendamiento.',
                    'Contrato de arrendamiento blindado con firmas autenticadas/electrónicas (Ley 527 de 1999).',
                    'Acta de inventario fotográfico y en video HD en la entrega y en la restitución del inmueble.',
                    'Liquidación mensual detallada, control de pago de administración y verificación de servicios públicos.',
                    'Gestión de mantenimientos locativos/necesarios con cotizaciones aprobadas previamente por el propietario.',
                ],
                'requirements' => [
                    'Certificado de Tradición y Libertad vigente (no mayor a 30 días).',
                    'Fotocopia de cédula del propietario (o RUT y Cámara de Comercio si es persona jurídica).',
                    'Últimos recibos de servicios públicos al día y paz y salvo de administración (si aplica).',
                    'Datos bancarios para transferencia mensual de recaudos y copia del reglamento de propiedad horizontal si existe.',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Inspección y avalúo de canon', 'detail' => 'Visitamos tu propiedad, verificamos estado locativo y sugerimos el canon competitivo de mercado.'],
                    ['step' => '2', 'title' => 'Firma de mandato y producción visual', 'detail' => 'Realizamos sesión fotográfica, video y publicación multicanal + revista 3D interactiva.'],
                    ['step' => '3', 'title' => 'Selección y póliza de seguro', 'detail' => 'Filtramos interesados con estudio de aseguradora (Seguros Bolívar, El Libertador, SURA, Mundial, MAPFRE).'],
                    ['step' => '4', 'title' => 'Entrega inventariada y pago mensual', 'detail' => 'Entregamos el inmueble con inventario en video y consignamos tu renta puntualmente cada mes.'],
                ],
                'faqs' => [
                    ['q' => '¿Cuánto puede subir el arriendo de vivienda cada año en Colombia?', 'a' => 'Según el artículo 20 de la Ley 820 de 2003, el canon de vivienda urbana solo puede reajustarse cada 12 meses de ejecución del contrato y hasta un porcentaje máximo igual al IPC del año calendario inmediatamente anterior certificado por el DANE.'],
                    ['q' => '¿Se puede pedir depósito en efectivo al inquilino?', 'a' => 'En vivienda urbana está expresamente prohibido por el artículo 16 de la Ley 820 de 2003. En su lugar respaldamos el contrato con póliza de seguro de arrendamiento o fianza legalmente autorizada.'],
                    ['q' => '¿Puedo administrar mi inmueble con ustedes si vivo en otra ciudad o en el exterior?', 'a' => 'Sí. Atendemos propietarios en todo Colombia y el exterior con mandato digital válido (Ley 527 de 1999), consignación bancaria directa y reportes mensuales en línea.'],
                ],
            ],

            'administracion-por-corretaje' => [
                'badge' => 'Cód. de Comercio Arts. 1340–1346',
                'subtitle' => 'Conseguimos, filtramos y contratamos al arrendatario ideal para que luego tú administres directamente tu inmueble con total seguridad jurídica.',
                'image_style' => 'luxury-gold',
                'image_caption' => 'Intermediación experta con filtro asegurador, contrato blindado e inventario profesional para propietarios autónomos.',
                'coverage' => 'Ibagué y todo el departamento del Tolima',
                'estimated_time' => 'Colocación ágil con difusión inmediata en portales y red de agentes',
                'target_audience' => 'Propietarios que desean administrar directamente tras conseguir un inquilino verificado',
                'price_note' => 'Comisión única de corretaje al perfeccionar y entregar el inmueble',
                'cta_text' => 'Solicitar Arriendo por Corretaje',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>Nuestro servicio de <strong>Administración por Corretaje</strong> está diseñado para propietarios que desean cobrar y administrar directamente su inmueble cada mes, pero exigen <strong>respaldo comercial, filtro de solvencia y blindaje jurídico profesional</strong> al momento de conseguir el inquilino y formalizar el contrato.</p>'
                    . '<p>Enmarcado en los <strong>artículos 1340 a 1346 del Código de Comercio</strong>, desplegamos toda nuestra fuerza de marketing, visitas guiadas, estudio de antecedentes y póliza de seguro opcional, entregándote el contrato de arrendamiento legalmente estructurado, el inventario detallado en texto y video HD y el inmueble en manos de un arrendatario confiable.</p>'
                    . '<ul>'
                    . '<li><strong>Pago único por resultado:</strong> Solo pagas la comisión de corretaje una vez el negocio queda perfeccionado y el arrendatario aprobado.</li>'
                    . '<li><strong>Contrato a la medida:</strong> Elaborado según la destinación exacta (Ley 820 de 2003 para vivienda o Arts. 518–524 C. de Co. para comercio).</li>'
                    . '<li><strong>Acompañamiento en póliza de seguro:</strong> Gestionamos el estudio ante aseguradoras aliadas para que puedas contar con amparo de canon y servicios públicos.</li>'
                    . '</ul>',
                'legal_framework' => [
                    [
                        'law' => 'Código de Comercio (Arts. 1340–1346)',
                        'title' => 'Contrato Mercantil de Corretaje',
                        'summary' => 'Define la labor independiente del corredor inmobiliario, su deber de imparcialidad y veracidad (Art. 1344), reserva comercial y derecho a la remuneración al concluirse el negocio (Art. 1341).',
                    ],
                    [
                        'law' => 'Ley 820 de 2003 (Vivienda) y Cód. de Comercio Arts. 518–524 (Comercio)',
                        'title' => 'Estructuración Jurídica del Contrato de Arrendamiento',
                        'summary' => 'Asegura cláusulas legales sobre duración, prórrogas, reajuste del IPC, destinación, prohibición de subarriendo, solidaridad y causales de terminación.',
                    ],
                    [
                        'law' => 'Ley 1480 de 2011 (Estatuto del Consumidor)',
                        'title' => 'Información Clara, Veraz y Suficiente',
                        'summary' => 'Exige transparencia sobre canon, cuota de administración, estado locativo, estrato y condiciones del inmueble desde la oferta comercial.',
                    ],
                    [
                        'law' => 'Ley 1581 de 2012 y Ley 1266 de 2008',
                        'title' => 'Verificación de Postulantes con Habeas Data',
                        'summary' => 'Protege la legalidad del estudio documental, referencias laborales/comerciales y consulta de riesgo crediticio del arrendatario y codeudores.',
                    ],
                ],
                'deliverables' => [
                    'Análisis comparativo de mercado para definir el canon óptimo de arrendamiento.',
                    'Promoción en nuestro portal, redes sociales, catálogo 3D de arriendos y red de agentes.',
                    'Coordinación y acompañamiento presencial a todas las visitas de interesados.',
                    'Estudio documental y de solvencia del postulante y deudores solidarios (y trámite de póliza si el propietario lo desea).',
                    'Contrato de arrendamiento redactado conforme a normativa colombiana vigente.',
                    'Acta de inventario fotográfico y en video entregada a propietario y arrendatario.',
                ],
                'requirements' => [
                    'Certificado de Tradición y Libertad vigente o documento que acredite la propiedad.',
                    'Documento de identidad del propietario y autorización de corretaje firmada.',
                    'Disponibilidad de llaves o agenda para coordinar visitas guiadas.',
                    'Información exacta de cuota de administración, estrato y reglamento del conjunto (si aplica).',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Consignación y análisis de canon', 'detail' => 'Revisamos documentos, fotografiamos el inmueble y fijamos condiciones claras de corretaje.'],
                    ['step' => '2', 'title' => 'Promoción y visitas filtradas', 'detail' => 'Publicamos el inmueble y filtramos prospectos antes de agendar visitas presenciales.'],
                    ['step' => '3', 'title' => 'Estudio de solvencia y aprobación', 'detail' => 'Validamos ingresos, antecedentes, codeudores y/o estudio de póliza de arrendamiento.'],
                    ['step' => '4', 'title' => 'Firma de contrato y entrega con inventario', 'detail' => 'Formalizamos firmas, entregamos llaves con inventario en video y te transferimos el control total.'],
                ],
                'faqs' => [
                    ['q' => '¿Cuál es la diferencia entre Administración Inmobiliaria y Administración por Corretaje?', 'a' => 'En Administración Inmobiliaria gestionamos tu inmueble todos los meses durante la vigencia del contrato (recaudo, cartera, reparaciones, IPC). En Corretaje hacemos toda la promoción, filtro, contrato e inventario inicial por una comisión única, y luego tú administras directamente.'],
                    ['q' => '¿Puedo contratar póliza de seguro de arrendamiento en la modalidad de corretaje?', 'a' => 'Sí. Podemos tramitar el estudio con aseguradora aliada o fianza para que, aun administrando directamente, cuentes con respaldo sobre cánones y servicios públicos.'],
                ],
            ],

            'asesoria-inmobiliaria' => [
                'badge' => 'Consultoría Integral · Inversión Segura',
                'subtitle' => 'Acompañamiento estratégico, técnico, comercial y normativo para comprar, vender, invertir, desarrollar o regularizar bienes raíces en Colombia.',
                'image_style' => 'editorial-emerald',
                'image_caption' => 'Decisiones patrimoniales respaldadas por datos reales del mercado, norma urbanística POT y viabilidad jurídica.',
                'coverage' => 'Presencial en Ibagué / Tolima y Virtual en toda Colombia y el Exterior',
                'estimated_time' => 'Sesión diagnóstica en 24–48 horas hábiles',
                'target_audience' => 'Compradores, vendedores, inversionistas, familias y empresas',
                'price_note' => 'Consultoría por sesión o paquete integral de acompañamiento',
                'cta_text' => 'Agendar Asesoría Inmobiliaria',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>Tomar una decisión inmobiliaria sin respaldo técnico ni jurídico puede costar millones. Nuestra <strong>Asesoría Inmobiliaria Especializada</strong> combina experiencia en mercado regional, avalúos R.A.A., normativa urbanística y derecho inmobiliario para proteger tu capital en cada etapa.</p>'
                    . '<p>Analizamos la viabilidad real de compra, venta, permuta, inversión sobre planos, remates o financiación hipotecaria/leasing habitacional, revisando tradición jurídica, usos del suelo bajo el POT municipal (<strong>Ley 388 de 1997</strong> y <strong>Decreto 1077 de 2015</strong>), proyección de valorización, rentabilidad neta y costos tributarios y notariales exactos.</p>'
                    . '<ul>'
                    . '<li><strong>Due diligence antes de ofertar:</strong> Identificamos riesgos ocultos en certificados de tradición, falsa tradición, afectaciones urbanísticas o deudas prediales/valorización.</li>'
                    . '<li><strong>Estrategia de negociación y cierre:</strong> Estructuramos ofertas, arras, formas de pago, créditos hipotecarios (Ley 546 de 1999) y subsidios de vivienda VIS/VIP.</li>'
                    . '<li><strong>Orientación para colombianos en el exterior:</strong> Guía paso a paso sobre poderes apostillados, canalización de divisas y compra segura a distancia.</li>'
                    . '</ul>',
                'legal_framework' => [
                    [
                        'law' => 'Código Civil Colombiano (Libros II y IV · Art. 1611)',
                        'title' => 'Propiedad, Tradición, Promesa y Compraventa',
                        'summary' => 'Define requisitos de validez de la promesa de compraventa, obligaciones de saneamiento por evicción y vicios redhibitorios, y reglas de posesión y dominio.',
                    ],
                    [
                        'law' => 'Ley 1579 de 2012',
                        'title' => 'Estatuto de Registro de Instrumentos Públicos',
                        'summary' => 'Regula la publicidad inmobiliaria del Folio de Matrícula (Certificado de Tradición y Libertad), prelación de embargos, hipotecas, patrimonios de familia y medidas cautelares.',
                    ],
                    [
                        'law' => 'Ley 388 de 1997 y Decreto 1077 de 2015',
                        'title' => 'Ordenamiento Territorial (POT) y Licenciamiento Urbanístico',
                        'summary' => 'Determina usos del suelo permitidos, índices de construcción, licencias urbanísticas, cesiones y reconocimiento de edificaciones existentes.',
                    ],
                    [
                        'law' => 'Ley 546 de 1999 y Ley 2079 de 2021',
                        'title' => 'Financiación de Vivienda, Créditos Hipotecarios y VIS',
                        'summary' => 'Regula créditos de vivienda a largo plazo en pesos o UVR, derecho a abonos extraordinarios sin penalidad, leasing habitacional y política pública de hábitat.',
                    ],
                ],
                'deliverables' => [
                    'Concepto estratégico de viabilidad comercial, jurídica y urbanística del inmueble o inversión.',
                    'Revisión preliminar del Certificado de Tradición y Libertad y alertas de riesgos.',
                    'Simulación detallada de gastos notariales, boleta fiscal, registro, retención en la fuente e impuestos.',
                    'Análisis de rentabilidad esperada (cap rate / canon estimado vs. valor comercial) y hoja de ruta paso a paso.',
                ],
                'requirements' => [
                    'Descripción clara de tu objetivo (compra, venta, inversión, permuta o saneamiento).',
                    'Número de matrícula inmobiliaria o Certificado de Tradición (si ya tienes un inmueble identificado).',
                    'Presupuesto estimado o información básica del predio (ubicación, área, estado actual).',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Diagnóstico inicial', 'detail' => 'Escuchamos tu caso, metas financieras y revisamos los documentos preliminares.'],
                    ['step' => '2', 'title' => 'Análisis técnico y jurídico', 'detail' => 'Contrastamos valores de mercado, norma urbanística, tradición registral y costos de cierre.'],
                    ['step' => '3', 'title' => 'Sesión de recomendaciones', 'detail' => 'Te presentamos conclusiones claras, escenarios de negociación y plan de acción seguro.'],
                    ['step' => '4', 'title' => 'Acompañamiento opcional en ejecución', 'detail' => 'Si lo deseas, ejecutamos la negociación, avalúo, estudio de títulos o cierre notarial.'],
                ],
                'faqs' => [
                    ['q' => '¿Cuándo conviene contratar una asesoría inmobiliaria antes de comprar?', 'a' => 'Siempre antes de firmar promesa de compraventa o entregar arras. Una revisión previa evita perder dinero por embargos, falsa tradición, diferencias de área o restricciones de uso del suelo.'],
                    ['q' => '¿Brindan asesoría virtual para compradores en el exterior?', 'a' => 'Sí. Realizamos sesiones por videollamada con envío de informes digitales y acompañamiento completo para compra mediante poder especial o escritura a distancia.'],
                ],
            ],

            'avaluos-certificados' => [
                'badge' => 'R.A.A. / A.N.A. · 13 Categorías Oficiales',
                'subtitle' => 'Avalúos técnicos certificados bajo Ley 1673 de 2013, Decreto 556 de 2014, Resolución IGAC 620 de 2008 y normas IVS / NIIF con plena validez bancaria, judicial y tributaria.',
                'image_style' => 'luxury-gold',
                'image_caption' => 'Peritajes valuatorios firmados por Avaluador Inscrito en el Registro Abierto de Avaluadores (R.A.A.) — Lonja Colombiana.',
                'coverage' => 'Ibagué, Tolima y cobertura nacional en toda Colombia',
                'estimated_time' => 'Entrega entre 3 y 7 días hábiles tras visita de inspección',
                'target_audience' => 'Propietarios, juzgados, notarías, bancos, contadores NIIF, empresas y herederos',
                'price_note' => 'Cotización según categoría, ubicación, área y finalidad del avalúo',
                'cta_text' => 'Cotizar Avalúo Certificado R.A.A.',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>Elaboramos <strong>Avalúos Certificados con plena validez legal, comercial, bancaria, tributaria y judicial</strong> en Colombia, firmados por <strong>Técnico Avaluador de la Lonja Colombiana</strong> debidamente inscrito y activo en el <strong>Registro Abierto de Avaluadores (R.A.A.)</strong> y vigilado por el <strong>Autorregulador Nacional de Avaluadores (A.N.A.)</strong>.</p>'
                    . '<p>Estamos habilitados en las <strong>13 categorías oficiales del Decreto 556 de 2014</strong> (compilado en el Decreto 1074 de 2015): <em>1) Inmuebles Urbanos, 2) Inmuebles Rurales, 3) Recursos Naturales y Suelos de Protección, 4) Obras de Infraestructura, 5) Edificaciones de Conservación Arqueológica y Monumentos Históricos, 6) Inmuebles Especiales, 7) Maquinaria Fija, Equipos y Maquinaria Móvil, 8) Maquinaria y Equipos Especiales, 9) Obras de Arte, Orfebrería y Patrimoniales, 10) Semovientes y Animales, 11) Activos Operacionales y Establecimientos de Comercio, 12) Intangibles y 13) Intangibles Especiales</em>.</p>'
                    . '<ul>'
                    . '<li><strong>Validez ante jueces y notarías:</strong> Informes estructurados cumpliendo estrictamente el <strong>Art. 226 del Código General del Proceso</strong> (declaración de idoneidad, soportes, anexos fotográficos y memorias de cálculo).</li>'
                    . '<li><strong>Metodologías oficiales certificadas:</strong> Aplicación rigurosa de la Resolución IGAC 620 de 2008 (Comparación de Mercado, Costo de Reposición, Capitalización de Rentas y Técnica Residual) y Normas NIIF (NIC 16, NIC 40, NIIF 13) / IVS.</li>'
                    . '<li><strong>Finalidades múltiples:</strong> Compraventa, sucesiones, divorcios, procesos judiciales/remates (Art. 444 CGP), garantías hipotecarias, seguros, revisión de avalúo catastral y estados financieros NIIF.</li>'
                    . '<li><strong>Atención directa de Avalúos Certificados:</strong> WhatsApp <a href="https://wa.me/573108677862" target="_blank" rel="noopener noreferrer">+57 310 867 7862</a> · Correo <a href="mailto:avaluadorfernandoperez@gmail.com">avaluadorfernandoperez@gmail.com</a> · Portal oficial <a href="https://www.avaluadorfernandoperez.com" target="_blank" rel="noopener noreferrer">www.avaluadorfernandoperez.com</a>.</li>'
                    . '</ul>',
                'legal_framework' => [
                    [
                        'law' => 'Ley 1673 de 2013',
                        'title' => 'Reglamentación de la Actividad del Avaluador y Creación del R.A.A.',
                        'summary' => 'Exige inscripción vigente en el Registro Abierto de Avaluadores (R.A.A.) para ejercer legalmente la valuación en Colombia y dota de validez oficial a los dictámenes de valor.',
                    ],
                    [
                        'law' => 'Decreto 556 de 2014 (Decreto Único 1074 de 2015)',
                        'title' => 'Las 13 Categorías de Avalúos y Autorregulación A.N.A.',
                        'summary' => 'Define las 13 categorías habilitadas, deberes éticos, independencia profesional y supervisión por parte de la Entidad Reconocida de Autorregulación (A.N.A.).',
                    ],
                    [
                        'law' => 'Resolución IGAC 620 de 2008 y Decreto 1420 de 1998',
                        'title' => 'Procedimientos y Metodologías Oficiales de Valuación',
                        'summary' => 'Establece los parámetros técnicos y estadísticos (coeficiente de variación, homogeneización, depreciación Fitto y Corvini) para determinar el valor comercial objetivo.',
                    ],
                    [
                        'law' => 'Ley 1564 de 2012 (CGP, Arts. 226 y 444)',
                        'title' => 'Dictámenes Periciales Judiciales y Avalúos para Remate',
                        'summary' => 'Fija los requisitos formales obligatorios de todo dictamen pericial de valor aportado ante juzgados civiles, de familia o administrativos.',
                    ],
                    [
                        'law' => 'Estándares Internacionales IVS · NIIF 13 · NIC 16 · NIC 40',
                        'title' => 'Valor Razonable para Estados Financieros y Empresas',
                        'summary' => 'Permite soportar valoraciones de propiedades, planta y equipo, propiedades de inversión, intangibles y maquinaria ante auditorías y revisoría fiscal.',
                    ],
                ],
                'deliverables' => [
                    'Informe técnico valuatorio completo en PDF firmado y/o impreso encuadernado con firma autógrafa.',
                    'Certificado vigente de inscripción en el R.A.A. / A.N.A. anexo al dictamen (requisito legal Art. 226 CGP).',
                    'Memoria de cálculo metodológica, cuadro comparativo de mercado con muestras georreferenciadas y análisis normativo POT.',
                    'Registro fotográfico detallado, ubicación satelital/planimétrica y conclusiones de valor comercial y/o valor de renta.',
                ],
                'requirements' => [
                    'Certificado de Tradición y Libertad vigente (no mayor a 30 días).',
                    'Copia de la Escritura Pública de adquisición (y Reglamento de Propiedad Horizontal si aplica).',
                    'Último recibo de Impuesto Predial o ficha catastral / planos arquitectónicos si existen.',
                    'Indicación de la finalidad exacta del avalúo (comercial, judicial, sucesión, NIIF, catastral o bancario).',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Recepción documental y cotización', 'detail' => 'Revisamos matrícula, ubicación y categoría para entregarte cotización y tiempo exacto.'],
                    ['step' => '2', 'title' => 'Inspección física y medición en sitio', 'detail' => 'Visitamos el inmueble o activo, verificamos áreas, acabados, conservación, entorno y registro fotográfico.'],
                    ['step' => '3', 'title' => 'Investigación de mercado y modelamiento', 'detail' => 'Aplicamos metodologías IGAC 620 / IVS con muestras verificadas y validación jurídica/urbanística.'],
                    ['step' => '4', 'title' => 'Entrega de informe certificado R.A.A.', 'detail' => 'Entregamos el dictamen oficial firmado junto con el certificado R.A.A. vigente y sustentación técnica.'],
                ],
                'faqs' => [
                    ['q' => '¿Por qué es indispensable que el avaluador tenga registro R.A.A. vigente?', 'a' => 'Porque la Ley 1673 de 2013 establece que únicamente los avaluadores inscritos en el R.A.A. pueden ejercer legalmente la valuación en Colombia; un avalúo sin certificado R.A.A. puede ser rechazado por jueces, notarías, bancos o la DIAN.'],
                    ['q' => '¿Cuál es la vigencia de un avalúo comercial certificado?', 'a' => 'Conforme al Decreto 1420 de 1998 y práctica bancaria/judicial en Colombia, un avalúo comercial tiene vigencia general de un (1) año, salvo alteraciones sustanciales del inmueble o del mercado.'],
                    ['q' => '¿Realizan avalúos de fincas rurales, maquinaria o establecimientos de comercio?', 'a' => 'Sí. Contamos con habilitación en las 13 categorías del Decreto 556 de 2014, incluyendo inmuebles rurales, cultivos, maquinaria industrial, establecimientos de comercio e intangibles.'],
                ],
            ],

            'derecho-inmobiliario' => [
                'badge' => 'Abogados Especialistas · Seguridad Jurídica',
                'subtitle' => 'Estudios de títulos profundos, minutas notariales, saneamiento de falsa tradición, restitución de inmuebles, pertenencia, hipotecas y litigio inmobiliario.',
                'image_style' => 'juridical-slate',
                'image_caption' => 'Blindaje legal preventivo y representación judicial/extrajudicial en conflictos de propiedad, arrendamiento y propiedad horizontal.',
                'coverage' => 'Ibagué, Tolima y representación/consultoría en toda Colombia',
                'estimated_time' => 'Estudio de títulos en 2 a 5 días hábiles · Minutas en 24–48 horas',
                'target_audience' => 'Compradores, propietarios, copropiedades, herederos, acreedores e inmobiliarias',
                'price_note' => 'Honorarios por actuación jurídica, estudio de títulos o representación procesal',
                'cta_text' => 'Consultar con Abogado Inmobiliario',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>Protegemos tu patrimonio raíz con asesoría y representación especializada en <strong>Derecho Inmobiliario, Notarial, Registral y Urbanístico en Colombia</strong>. Prevenimos litigios costosos mediante estudios jurídicos rigurosos y resolvemos disputas con estrategia legal sólida.</p>'
                    . '<p>Atendemos desde la elaboración de promesas de compraventa, minutas de escritura, fideicomisos civiles, hipotecas y levantamiento de gravámenes, hasta procesos judiciales complejos: saneamiento de falsa tradición (<strong>Ley 1561 de 2012</strong>), declaración de pertenencia (<strong>Art. 375 CGP</strong>), restitución de inmueble arrendado (<strong>Art. 384 CGP</strong>), procesos divisorios, sucesiones con bienes inmuebles y controversias de Propiedad Horizontal (<strong>Ley 675 de 2001</strong>).</p>'
                    . '<ul>'
                    . '<li><strong>Estudio de títulos a 10+ años:</strong> Revisión exhaustiva de cadena traditicia, escrituras antecedentes, anotaciones vigentes, medidas cautelares, afectación a vivienda familiar (Ley 258/1996) y patrimonio de familia (Ley 70/1931).</li>'
                    . '<li><strong>Aclaración y rectificación de áreas y linderos:</strong> Trámites notariales y catastrales bajo la Resolución Conjunta SNR/IGAC 1101 de 2020.</li>'
                    . '<li><strong>Conciliación extrajudicial (Ley 2220 de 2022):</strong> Resolución rápida y económica de disputas por cánones, entregas, incumplimientos o linderos sin desgastes prolongados.</li>'
                    . '</ul>',
                'legal_framework' => [
                    [
                        'law' => 'Código Civil Colombiano y Código General del Proceso (Ley 1564 de 2012)',
                        'title' => 'Derechos Reales, Pertenencia (Art. 375), Restitución (Art. 384) y Divisorios',
                        'summary' => 'Regula dominio, posesión, usufructo, servidumbres, hipotecas, prescripción adquisitiva y procedimientos judiciales para defensa y recuperación de inmuebles.',
                    ],
                    [
                        'law' => 'Ley 1579 de 2012 y Decreto Ley 960 de 1970',
                        'title' => 'Estatuto de Registro de Instrumentos Públicos y Estatuto del Notariado',
                        'summary' => 'Regula la validez de escrituras públicas, calificación registral, correcciones, cancelación de gravámenes y protección de la fe pública registral.',
                    ],
                    [
                        'law' => 'Ley 1561 de 2012',
                        'title' => 'Saneamiento de la Falsa Tradición y Titulación de Pequeña Propiedad',
                        'summary' => 'Establece el proceso verbal especial para sanear títulos precarios, compraventas de derechos herenciales o posesión regular/irregular de vivienda urbana y rural.',
                    ],
                    [
                        'law' => 'Ley 258 de 1996 · Ley 70 de 1931 · Res. Conjunta SNR/IGAC 1101 de 2020',
                        'title' => 'Afectación a Vivienda Familiar, Patrimonio de Familia y Linderos',
                        'summary' => 'Regula los requisitos obligatorios para constituir o cancelar gravámenes familiares y actualizar legalmente cabida y linderos en escritura pública.',
                    ],
                    [
                        'law' => 'Ley 2220 de 2022 · Ley 675 de 2001 · Ley 820 de 2003',
                        'title' => 'Conciliación en Derecho, Propiedad Horizontal y Arrendamientos',
                        'summary' => 'Brinda herramientas extrajudiciales y judiciales para impugnación de actas de asamblea, cobro ejecutivo de expensas y terminación/restitución de arrendamientos.',
                    ],
                ],
                'deliverables' => [
                    'Concepto jurídico escrito (Estudio de Títulos) con semáforo de viabilidad y recomendaciones de saneamiento.',
                    'Redacción y revisión de contratos: promesa de compraventa, arrendamiento, comodato, usufructo, permuta o fideicomiso.',
                    'Elaboración de minutas notariales y acompañamiento en firma, boleta fiscal y calificación ante Oficina de Registro.',
                    'Representación jurídica en audiencias de conciliación y procesos judiciales inmobiliarios con reportes periódicos.',
                ],
                'requirements' => [
                    'Certificado de Tradición y Libertad actualizado (expedido en los últimos 30 días).',
                    'Copias de las escrituras públicas relacionadas con las últimas anotaciones (10 años) o contratos objeto de consulta.',
                    'Documentos de identidad de las partes y soportes del caso (requerimientos, actas, recibos o citaciones).',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Evaluación jurídica inicial', 'detail' => 'Revisamos tus documentos, identificamos el problema o riesgo y definimos la estrategia legal.'],
                    ['step' => '2', 'title' => 'Propuesta de honorarios y poder', 'detail' => 'Establecemos alcance, plazos y honorarios claros mediante contrato de prestación de servicios jurídicos.'],
                    ['step' => '3', 'title' => 'Ejecución documental o procesal', 'detail' => 'Redactamos conceptos, minutas, solicitudes notariales, demandas o conciliaciones con seguimiento riguroso.'],
                    ['step' => '4', 'title' => 'Cierre y entrega de soportes', 'detail' => 'Entregamos escritura registrada, fallo, acta conciliatoria o concepto final debidamente sustentado.'],
                ],
                'faqs' => [
                    ['q' => '¿Qué es un estudio de títulos y por qué debo hacerlo antes de comprar?', 'a' => 'Es la auditoría jurídica de la historia registral del inmueble (usualmente los últimos 10 a 20 años) para garantizar que quien vende es el verdadero dueño, que no existen embargos, demandas, hipotecas ocultas, falsa tradición ni nulidades que pongan en peligro tu compra.'],
                    ['q' => '¿Se puede sanear un inmueble que aparece con "falsa tradición" en el Certificado de Tradición?', 'a' => 'Sí. Dependiendo del caso, mediante proceso verbal especial de la Ley 1561 de 2012, proceso de pertenencia (Art. 375 CGP) o sucesión/ratificación notarial se logra obtener pleno derecho de dominio registrado.'],
                ],
            ],

            'desarrollo-web-inmobiliario' => [
                'badge' => 'PropTech · Cumplimiento Ley 1581 & 527',
                'subtitle' => 'Portales web inmobiliarios a la medida con CRM, pasarelas de pago Colombia, revistas 3D interactivas, SEO avanzado y cumplimiento legal digital.',
                'image_style' => 'proptech-modern',
                'image_caption' => 'Tecnología PropTech diseñada para inmobiliarias, constructoras y agentes independientes que quieren vender más 24/7.',
                'coverage' => 'Toda Colombia y Latinoamérica (100% remoto y presencial en Ibagué)',
                'estimated_time' => 'Implementación profesional entre 15 y 30 días hábiles',
                'target_audience' => 'Agencias inmobiliarias, constructoras, lonjas y agentes independientes',
                'price_note' => 'Planes llave en mano o desarrollo personalizado con soporte continuo',
                'cta_text' => 'Cotizar mi Portal Web Inmobiliario',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>Impulsa tu inmobiliaria o constructora con un <strong>Desarrollo Web Inmobiliario de última generación</strong>, creado por expertos que viven el sector día a día. No entregamos plantillas genéricas: construimos plataformas completas con gestión de propiedades, agentes, recaudos con pasarelas de Colombia (Wompi, ePayco, PayU, Bold, PSE), catálogos 3D tipo revista y posicionamiento SEO.</p>'
                    . '<p>Cada plataforma incluye <strong>cumplimiento normativo colombiano integrado desde el código</strong>: casillas obligatorias de autorización de tratamiento de datos (<strong>Ley 1581 de 2012</strong>), validez de mensajes de datos (<strong>Ley 527 de 1999</strong>), módulo de PQRSF y términos claros (<strong>Ley 1480 de 2011</strong>), blindaje anti-spam y cifrado SSL/TLS (<strong>Ley 1273 de 2009</strong>).</p>'
                    . '<ul>'
                    . '<li><strong>CRM Inmobiliario completo:</strong> Gestión de inmuebles en Venta, Arriendo y Modalidad Dual, galería optimizada, mapas interactivos, clientes y notificaciones internas.</li>'
                    . '<li><strong>Velocidad, SEO y Google Analytics / AdSense:</strong> Datos estructurados Schema.org, URLs amigables, OpenGraph enriquecido para WhatsApp y diseño 100% adaptable a móviles.</li>'
                    . '<li><strong>Propiedad intelectual clara:</strong> Contrato transparente sobre licencia, código, dominio y cesión de derechos patrimoniales (Ley 23 de 1982).</li>'
                    . '</ul>',
                'legal_framework' => [
                    [
                        'law' => 'Ley 1581 de 2012 y Decreto 1377 de 2013',
                        'title' => 'Habeas Data y Privacidad en Portales Web',
                        'summary' => 'Incorporamos políticas de tratamiento de datos, checkboxes de aceptación explícita en todos los formularios y registro de consentimiento con fecha e IP.',
                    ],
                    [
                        'law' => 'Ley 527 de 1999',
                        'title' => 'Comercio Electrónico y Mensajes de Datos',
                        'summary' => 'Reconoce la validez jurídica y probatoria de solicitudes web, cotizaciones, aceptaciones digitales y comprobantes electrónicos generados por la plataforma.',
                    ],
                    [
                        'law' => 'Ley 1480 de 2011 (Arts. 49–54)',
                        'title' => 'Estatuto del Consumidor en Comercio Electrónico',
                        'summary' => 'Garantiza información veraz de inmuebles y servicios, módulo formal de PQRSF, trazabilidad de pagos y canales visibles de contacto.',
                    ],
                    [
                        'law' => 'Ley 23 de 1982 · Decisión Andina 351 · Ley 1273 de 2009',
                        'title' => 'Derechos de Autor de Software y Seguridad Informática',
                        'summary' => 'Protege la titularidad legal del software, marcas y contenidos, e incorpora buenas prácticas de seguridad, SSL/TLS, backups y protección anti-bots.',
                    ],
                ],
                'deliverables' => [
                    'Sitio web inmobiliario responsive (Frontend + Panel Administrativo Backend) con identidad de tu marca.',
                    'Buscador avanzado por ciudad, barrio, categoría, precio, área y modalidad (Venta / Arriendo / Dual).',
                    'Integración con WhatsApp contextualizado, Google Maps, pasarelas de pago de Colombia y Google Analytics.',
                    'Módulo de PQRSF, política de privacidad Ley 1581, certificado SSL y optimización SEO técnico.',
                    'Capacitación al equipo administrador y manual operativo interactivo.',
                ],
                'requirements' => [
                    'Logotipo de la agencia/empresa, paleta de colores y datos corporativos (NIT, dirección, redes).',
                    'Dominio y hosting (o te asesoramos en su registro y configuración profesional).',
                    'Definición de módulos requeridos (inmuebles, pagos, blog, multi-agente, catálogos 3D).',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Levantamiento y arquitectura', 'detail' => 'Definimos objetivos comerciales, módulos necesarios y estructura UX/SEO de tu plataforma.'],
                    ['step' => '2', 'title' => 'Diseño y desarrollo a medida', 'detail' => 'Construimos el portal y panel de administración con identidad premium y cumplimiento legal.'],
                    ['step' => '3', 'title' => 'Pruebas QA y carga inicial', 'detail' => 'Verificamos velocidad móvil, formularios, seguridad anti-spam, pasarelas y migración de datos.'],
                    ['step' => '4', 'title' => 'Lanzamiento y capacitación', 'detail' => 'Publicamos tu sitio en producción, indexamos en Google y capacitamos a tu equipo.'],
                ],
                'faqs' => [
                    ['q' => '¿Puedo administrar mis inmuebles y agentes sin saber programar?', 'a' => 'Sí. Entregamos un panel administrativo intuitivo en español desde donde puedes crear, editar y publicar inmuebles, fotos, servicios, noticias y usuarios en minutos.'],
                    ['q' => '¿El sitio cumple con la Ley de Protección de Datos en Colombia?', 'a' => 'Sí. Todos los formularios de registro, contacto, suscripción y pagos incluyen autorización expresa conforme a la Ley 1581 de 2012 y enlace a tu política de privacidad.'],
                ],
            ],

            'estudio-fotografico' => [
                'badge' => 'Fotografía Arquitectónica · Drone RAC 100',
                'subtitle' => 'Fotografía HDR de interiores y exteriores, video cinematográfico vertical/horizontal, recorridos virtuales 360° y tomas aéreas con drone.',
                'image_style' => 'proptech-modern',
                'image_caption' => 'Producción visual de revista arquitectónica que multiplica clics, visitas calificadas y velocidad de venta o arriendo.',
                'coverage' => 'Ibagué, Tolima y proyectos especiales a nivel nacional',
                'estimated_time' => 'Entrega de galería editada y videos en 48 a 72 horas hábiles',
                'target_audience' => 'Propietarios, constructoras, hoteles, fincas turísticas y agentes inmobiliarios',
                'price_note' => 'Paquetes según área del inmueble, cantidad de fotografías, video y drone',
                'cta_text' => 'Agendar Sesión Fotográfica',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>La primera visita a tu inmueble siempre ocurre en pantalla. Nuestro <strong>Estudio Fotográfico Inmobiliario</strong> eleva el valor percibido de casas, apartamentos, fincas, lotes, locales y proyectos nuevos mediante <strong>fotografía arquitectónica HDR con lentes gran angular calibrados, video cinematográfico estabilizado, recorridos 360° y tomas aéreas con drone</strong>.</p>'
                    . '<p>A diferencia de fotografías improvisadas con celular, trabajamos con técnica profesional de corrección de verticales, balance de luz natural/interior y edición fiel al inmueble real — garantizando cumplimiento estricto de la <strong>publicidad veraz (Ley 1480 de 2011)</strong>, privacidad de ocupantes (<strong>Ley 1581 de 2012</strong>), licencia comercial de uso (<strong>Ley 23 de 1982</strong>) y normativa aeronáutica <strong>RAC 100 de la Aerocivil</strong> para vuelos con drone.</p>'
                    . '<ul>'
                    . '<li><strong>Hasta 3x más contactos calificados:</strong> Imágenes nítidas, luminosas y con encuadre profesional reducen drásticamente el tiempo en el mercado.</li>'
                    . '<li><strong>Formatos optimizados para todo canal:</strong> Entregamos versiones de alta resolución para impresión/catálogos 3D y versiones livianas Web/Reels/WhatsApp.</li>'
                    . '<li><strong>Protección de privacidad garantizada:</strong> Retocamos u ocultamos placas de vehículos, retratos de menores o documentos sensibles antes de publicar.</li>'
                    . '</ul>',
                'legal_framework' => [
                    [
                        'law' => 'Ley 23 de 1982 y Ley 1915 de 2018',
                        'title' => 'Derechos de Autor y Licencia de Uso Comercial Audiovisual',
                        'summary' => 'Regula la titularidad y licencia expresa para que el cliente utilice las fotografías y videos en portales, redes sociales, brochures y pauta publicitaria.',
                    ],
                    [
                        'law' => 'Ley 1480 de 2011 (Arts. 29–30)',
                        'title' => 'Publicidad Veraz y Prohibición de Engaño Visual',
                        'summary' => 'Exige que la edición fotográfica resalte iluminación y encuadre real del inmueble sin alterar estructuralmente defectos ni inducir a error al consumidor.',
                    ],
                    [
                        'law' => 'Ley 1581 de 2012',
                        'title' => 'Protección de Imagen y Privacidad de Residentes',
                        'summary' => 'Asegura que durante las sesiones y edición se protejan datos personales visibles (placas, rostros de terceros sin autorización, documentos privados).',
                    ],
                    [
                        'law' => 'Reglamento Aeronáutico RAC 100 (Resolución Aerocivil 01983 de 2023)',
                        'title' => 'Operación Segura y Legal de Drones (UAS) en Colombia',
                        'summary' => 'Establece límites de altura, zonas restringidas, seguridad operacional y permisos aplicables a tomas aéreas en entornos urbanos y rurales.',
                    ],
                ],
                'deliverables' => [
                    'Paquete de 15 a 40 fotografías arquitectónicas HDR editadas en alta resolución y versión optimizada web.',
                    'Video recorrido estabilizado (formato horizontal YouTube/Web y vertical 9:16 para Reels/TikTok/WhatsApp).',
                    'Tomas aéreas con drone de entorno, cubiertas, lote y vías de acceso (sujeto a condiciones climáticas y zona RAC 100).',
                    'Guía rápida de Home Staging previo a la sesión para que cada espacio luzca impecable.',
                ],
                'requirements' => [
                    'Inmueble ordenado, limpio, iluminado y con autorización de acceso del propietario o administración del conjunto.',
                    'Disponibilidad de 1 a 2 horas en horario de óptima luz natural (mañana o tarde según orientación).',
                    'En conjuntos cerrados, aviso previo a portería/administración si se incluyen zonas comunes o vuelo de drone.',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Selección de paquete y agenda', 'detail' => 'Definimos necesidades (fotos, video, 360°, drone) y enviamos checklist de preparación del inmueble.'],
                    ['step' => '2', 'title' => 'Producción en sitio', 'detail' => 'Capturamos interiores, fachadas, zonas comunes y entorno cuidando iluminación, encuadre y privacidad.'],
                    ['step' => '3', 'title' => 'Edición editorial y colorización', 'detail' => 'Corregimos perspectiva, exposición HDR, balance de color y desenfoque de placas/datos sensibles.'],
                    ['step' => '4', 'title' => 'Entrega digital lista para vender', 'detail' => 'Recibes enlace de descarga con material listo para portales, redes sociales y brochure 3D.'],
                ],
                'faqs' => [
                    ['q' => '¿Se puede volar drone en cualquier conjunto o barrio de Ibagué?', 'a' => 'Operamos cumpliendo el reglamento RAC 100 de la Aerocivil, verificando previamente cercanía a aeropuertos, helipuertos, condiciones de viento y autorización de la copropiedad.'],
                    ['q' => '¿Puedo usar las fotos en mis propias redes y portales?', 'a' => 'Sí. Al finalizar el servicio otorgamos licencia comercial de uso para la promoción del inmueble contratado en todos tus canales digitales e impresos.'],
                ],
            ],

            'marketing-inmobiliario' => [
                'badge' => 'Estrategia Digital · Ley 2300/2023',
                'subtitle' => 'Campañas segmentadas en Meta Ads, Google Ads, portales inmobiliarios, revistas 3D y embudos de conversión WhatsApp para acelerar ventas y arriendos.',
                'image_style' => 'editorial-emerald',
                'image_caption' => 'Visibilidad inteligente que conecta tu propiedad con compradores e inversionistas con capacidad real de cierre.',
                'coverage' => 'Campañas geolocalizadas en Ibagué, Tolima, toda Colombia y diáspora en el exterior',
                'estimated_time' => 'Lanzamiento de campaña en 48 a 72 horas',
                'target_audience' => 'Propietarios, constructoras, proyectos nuevos y agentes inmobiliarios',
                'price_note' => 'Planes mensuales o campañas por proyecto + presupuesto de pauta transparente',
                'cta_text' => 'Impulsar mi Inmueble o Proyecto',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>Vender o arrendar rápido y al mejor precio exige mucho más que colgar un aviso en la ventana. Nuestro servicio de <strong>Marketing Inmobiliario Especializado</strong> diseña campañas multicanal de alto rendimiento que posicionan tu propiedad o proyecto frente a compradores calificados en Ibagué, Bogotá, principales ciudades y colombianos en el exterior.</p>'
                    . '<p>Combinamos redacción persuasiva (copywriting inmobiliario), diseño de piezas premium, pauta geolocalizada en <strong>Facebook, Instagram y Google</strong>, difusión en portales líderes, catálogos 3D interactivos y seguimiento profesional — cumpliendo rigurosamente las normas colombianas de publicidad inmobiliaria (<strong>Ley 1480 de 2011</strong>), tratamiento de leads (<strong>Ley 1581 de 2012</strong>) y canales/horarios de contacto (<strong>Ley 2300 de 2023</strong>).</p>'
                    . '<ul>'
                    . '<li><strong>Segmentación de alta intención:</strong> Impactamos audiencias por ubicación, intereses de vivienda/inversión, perfil socioeconómico y remarketing inteligente.</li>'
                    . '<li><strong>Copywriting legal y transparente:</strong> Informamos áreas reales, estrato, valor de administración y condiciones claras evitando quejas ante la SIC.</li>'
                    . '<li><strong>Métricas medibles en tiempo real:</strong> Reporte claro de alcance, clics, leads generados, visitas programadas y retorno sobre la inversión.</li>'
                    . '</ul>',
                'legal_framework' => [
                    [
                        'law' => 'Ley 1480 de 2011 y Circular Única de la SIC',
                        'title' => 'Publicidad Inmobiliaria Veraz y Protección al Consumidor',
                        'summary' => 'Exige precisión en precios, áreas construidas vs. privadas, especificaciones y condiciones de oferta, evitando publicidad engañosa en proyectos y usados.',
                    ],
                    [
                        'law' => 'Ley 2300 de 2023 ("Ley Dejen de Fregar")',
                        'title' => 'Respeto de Canales y Horarios en Gestión Comercial',
                        'summary' => 'Asegura que el contacto con prospectos por WhatsApp, llamadas o correo electrónico se haga únicamente en horarios permitidos y por los canales que el cliente autorizó.',
                    ],
                    [
                        'law' => 'Ley 1581 de 2012 y Decreto 1377 de 2013',
                        'title' => 'Captación Legal de Leads y Remarketing',
                        'summary' => 'Todos los formularios de campañas digitales incluyen autorización de tratamiento de datos y opción sencilla de cancelación de suscripción.',
                    ],
                    [
                        'law' => 'Decisión Andina 486 de 2000',
                        'title' => 'Propiedad Industrial y Competencia Leal',
                        'summary' => 'Garantiza uso legítimo de marcas, fotografías propias y respeto por la competencia leal en pauta digital y portales.',
                    ],
                ],
                'deliverables' => [
                    'Plan de marketing personalizado y perfilamiento del comprador o arrendatario ideal.',
                    'Diseño de piezas gráficas, carruseles, reels publicitarios y ficha/brochure 3D compartible.',
                    'Configuración y optimización de campañas pagas en Meta Ads (Instagram/Facebook) y/o Google Ads.',
                    'Publicación destacada en consultamisinmuebles.com, redes corporativas y difusión a base de suscriptores.',
                    'Informe de resultados con métricas de alcance, clics, contactos recibidos y recomendaciones.',
                ],
                'requirements' => [
                    'Ficha técnica verídica del inmueble o proyecto (áreas, estrato, precio, administración, ubicación).',
                    'Material fotográfico/video en buena calidad (o contratación conjunta de nuestro Estudio Fotográfico).',
                    'Autorización de comercialización/promoción del propietario o representante del proyecto.',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Auditoría del inmueble y audiencia', 'detail' => 'Identificamos los diferenciadores clave y el perfil exacto del comprador ideal.'],
                    ['step' => '2', 'title' => 'Producción creativa y copywriting', 'detail' => 'Creamos anuncios de alto impacto, fichas persuasivas y enlaces de seguimiento WhatsApp.'],
                    ['step' => '3', 'title' => 'Activación y optimización diaria', 'detail' => 'Lanzamos campañas geolocalizadas, ajustamos segmentación y filtramos prospectos entrantes.'],
                    ['step' => '4', 'title' => 'Reporte de desempeño y cierre', 'detail' => 'Entregamos métricas transparentes y conectamos leads calificados para visita y cierre.'],
                ],
                'faqs' => [
                    ['q' => '¿Cómo impacta la Ley 2300 de 2023 en las campañas inmobiliarias?', 'a' => 'Exige contactar a los interesados solo por los canales que autorizaron expresamente y dentro de los horarios legales permitidos (lunes a viernes 7 a.m.–7 p.m. y sábados 8 a.m.–3 p.m.), lo cual aplicamos rigurosamente para proteger tu marca.'],
                    ['q' => '¿Pueden pautar mi inmueble para compradores en Bogotá o en el exterior?', 'a' => 'Sí. Segmentamos campañas dirigidas a ciudades emisoras de inversión (Bogotá, Medellín, Cali) y colombianos residentes en EE. UU., España y Europa interesados en invertir en el Tolima y Colombia.'],
                ],
            ],

            'polizas-de-seguro' => [
                'badge' => 'Aliados Aseguradores · Ley 820 & 675',
                'subtitle' => 'Pólizas de arrendamiento, fianzas, seguros de hogar, incendio y terremoto para copropiedades y todo riesgo inmobiliario con aseguradoras líderes en Colombia.',
                'image_style' => 'editorial-emerald',
                'image_caption' => 'Respaldo financiero con compañías vigiladas por la Superintendencia Financiera de Colombia: Bolívar, SURA, Mundial y MAPFRE.',
                'coverage' => 'Ibagué, Tolima y cobertura nacional en toda Colombia',
                'estimated_time' => 'Estudio de arrendamiento en 24–48 horas · Cotización hogar/copropiedad en 24 horas',
                'target_audience' => 'Propietarios, arrendatarios, administradores de Propiedad Horizontal y empresas',
                'price_note' => 'Prima según canon mensual, valor asegurado del inmueble y coberturas elegidas',
                'cta_text' => 'Cotizar Póliza Inmobiliaria',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>Blindar tu patrimonio contra imprevistos es la decisión más inteligente en el negocio inmobiliario. Gestionamos <strong>Pólizas de Seguro Inmobiliario</strong> en alianza con aseguradoras de primer nivel vigiladas por la Superintendencia Financiera de Colombia (<strong>Seguros Bolívar, Seguros SURA, Seguros Mundial, MAPFRE y El Libertador</strong>).</p>'
                    . '<p>Cubrimos tanto el <strong>Seguro Colectivo e Individual de Arrendamiento</strong> (alternativa legal a los depósitos prohibidos por el <strong>Art. 16 de la Ley 820 de 2003</strong>) como el <strong>Seguro Obligatorio de Áreas Comunes en Propiedad Horizontal</strong> (exigido por el <strong>Art. 15 de la Ley 675 de 2001</strong>) y pólizas de Hogar Todo Riesgo.</p>'
                    . '<ul>'
                    . '<li><strong>Seguro de Arrendamiento:</strong> Ampara incumplimiento de cánones hasta por 36 meses, cuotas de administración, servicios públicos impagos, daños locativos (amparo adicional) y honorarios jurídicos de restitución.</li>'
                    . '<li><strong>Seguro de Copropiedades (Ley 675 Art. 15):</strong> Cobertura contra incendio, terremoto, sustracción, responsabilidad civil extracontractual y D&O para administradores y consejeros.</li>'
                    . '<li><strong>Seguro de Hogar Todo Riesgo:</strong> Protege estructura, contenidos, daños por agua, hurto calificado y asistencias domiciliarias 24/7.</li>'
                    . '</ul>',
                'legal_framework' => [
                    [
                        'law' => 'Código de Comercio Colombiano (Título V, Arts. 1036–1162)',
                        'title' => 'Contrato de Seguro en Colombia',
                        'summary' => 'Regula los principios de buena fe, declaración del riesgo, vigencia, pago de prima, aviso de siniestro, indemnización oportuna (Art. 1080) y subrogación.',
                    ],
                    [
                        'law' => 'Ley 820 de 2003 (Art. 16)',
                        'title' => 'Respaldo Legal en Contratos de Arrendamiento',
                        'summary' => 'Prohíbe exigir depósitos en efectivo al arrendatario de vivienda urbana y avala pólizas de cumplimiento y fianzas para proteger al propietario.',
                    ],
                    [
                        'law' => 'Ley 675 de 2001 (Art. 15)',
                        'title' => 'Seguro Obligatorio de Bienes Comunes en Propiedad Horizontal',
                        'summary' => 'Exige a toda copropiedad mantener pólizas vigentes contra incendio y terremoto por el valor de reconstrucción de los bienes comunes.',
                    ],
                    [
                        'law' => 'Decreto 2555 de 2010 y Ley 1328 de 2009',
                        'title' => 'Estatuto Financiero y Derechos del Consumidor Asegurado',
                        'summary' => 'Garantiza contratación exclusiva con entidades vigiladas por la Superintendencia Financiera de Colombia y transparencia en clausulados y deducibles.',
                    ],
                ],
                'deliverables' => [
                    'Cuadro comparativo claro de coberturas, deducibles y primas con aseguradoras líderes en Colombia.',
                    'Gestión ágil del formulario y estudio de aprobación de arrendatario y codeudores.',
                    'Expedición formal de carátula de póliza, anexos de amparos y condiciones generales.',
                    'Acompañamiento oportuno en caso de aviso de siniestro, mora o reclamación ante la aseguradora.',
                ],
                'requirements' => [
                    'Para Seguro de Arrendamiento: solicitud diligenciada del arrendatario y codeudores + soportes de ingresos y contrato.',
                    'Para Seguro de Hogar / Copropiedad: dirección, área, año de construcción, valor de reconstrucción (recomendable avalúo R.A.A.) y RUT/cédula del tomador.',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Evaluación de riesgo y cobertura', 'detail' => 'Identificamos qué necesitas amparar: arriendo, hogar todo riesgo o copropiedad completa.'],
                    ['step' => '2', 'title' => 'Estudio y comparativo', 'detail' => 'Cotizamos con aseguradoras aliadas y te explicamos claramente amparos, exclusiones y deducibles.'],
                    ['step' => '3', 'title' => 'Aprobación y expedición', 'detail' => 'Radicamos documentos, confirmamos aprobación y emitimos tu póliza oficial en formato digital.'],
                    ['step' => '4', 'title' => 'Soporte continuo en renovaciones y siniestros', 'detail' => 'Te avisamos renovaciones a tiempo y te respaldamos en cualquier reclamación.'],
                ],
                'faqs' => [
                    ['q' => '¿Qué cubre normalmente una póliza de arrendamiento en Colombia?', 'a' => 'El amparo básico cubre cánones de arrendamiento impagos y cuotas ordinarias de administración (usualmente hasta 36 meses), junto con la representación jurídica del proceso de restitución. Opcionalmente se adicionan servicios públicos y daños/faltantes de inventario.'],
                    ['q' => '¿Para asegurar un edificio en Propiedad Horizontal conviene hacer avalúo de reconstrucción?', 'a' => 'Sí. Un avalúo certificado evita el infraseguro (que reduciría proporcionalmente la indemnización en caso de sismo o incendio) y asegura cumplimiento exacto del Art. 15 de la Ley 675 de 2001.'],
                ],
            ],

            'publicacion-de-consultas' => [
                'badge' => 'Servicio Gratuito · Búsqueda Activa',
                'subtitle' => 'Publicamos tu requerimiento exacto de compra o arriendo (presupuesto, zona y características) para que propietarios y agentes verificados te presenten opciones reales.',
                'image_style' => 'luxury-gold',
                'image_caption' => 'Invierte el proceso tradicional: publica lo que buscas y deja que las mejores oportunidades verificadas lleguen a ti.',
                'coverage' => 'Ibagué, Tolima y toda Colombia',
                'estimated_time' => 'Publicación activa en menos de 24 horas hábiles',
                'target_audience' => 'Compradores, inversionistas y arrendatarios con presupuesto definido',
                'price_note' => 'Publicación 100% gratuita para solicitantes verificados',
                'cta_text' => 'Publicar mi Consulta Gratis',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>¿Llevas semanas buscando el apartamento, casa, finca o local ideal sin encontrar exactamente lo que necesitas? Con nuestro servicio gratuito de <strong>Publicación de Consultas Inmobiliarias</strong>, difundimos tu requerimiento específico (tipo de inmueble, ciudad/barrio, presupuesto máximo y condiciones) ante nuestra red de propietarios, aliados y agentes en Ibagué, el Tolima y Colombia.</p>'
                    . '<p>Filtramos cada respuesta antes de contactarte para ahorrarte tiempo y evitar ofertas irrelevantes o riesgosas, protegiendo tu privacidad personal en todo momento bajo la <strong>Ley 1581 de 2012</strong> y contactándote únicamente por tus canales autorizados conforme a la <strong>Ley 2300 de 2023</strong>.</p>'
                    . '<ul>'
                    . '<li><strong>Anonimato protegido:</strong> Nunca publicamos tu teléfono, correo ni cédula; las propuestas pasan primero por nuestro filtro profesional.</li>'
                    . '<li><strong>Acceso a inventario "off-market":</strong> Muchas propiedades excelentes aún no están en portales públicos pero sus dueños responden activamente a consultas reales.</li>'
                    . '<li><strong>Sin costo por publicar tu búsqueda:</strong> Solo intervienes cuando una opción coincide realmente con tus requisitos y presupuesto.</li>'
                    . '</ul>',
                'legal_framework' => [
                    [
                        'law' => 'Ley 1581 de 2012 y Decreto 1377 de 2013',
                        'title' => 'Anonimización y Custodia de Datos del Solicitante',
                        'summary' => 'Publicamos únicamente los criterios técnicos de la búsqueda (zona, presupuesto y tipo de inmueble), reservando bajo estricta confidencialidad los datos personales del interesado.',
                    ],
                    [
                        'law' => 'Ley 2300 de 2023',
                        'title' => 'Contacto Respetuoso y Autorizado',
                        'summary' => 'Solo te enviamos opciones compatibles por el canal (WhatsApp o correo) y horario que autorices expresamente.',
                    ],
                    [
                        'law' => 'Código de Comercio (Arts. 1340–1346) y Ley 1480 de 2011',
                        'title' => 'Intermediación Transparente y Ofertas Veraces',
                        'summary' => 'Validamos que las propiedades presentadas cuenten con autorización real del propietario y condiciones veraces antes de agendar visita.',
                    ],
                ],
                'deliverables' => [
                    'Publicación destacada de tu requerimiento en nuestra red comercial, sitio web y canales de aliados.',
                    'Curaduría y pre-filtrado de las propiedades recibidas que realmente cumplan tu presupuesto y ubicación.',
                    'Coordinación de visitas seguras y acompañamiento opcional en negociación y estudio de títulos.',
                ],
                'requirements' => [
                    'Modalidad buscada (compra, arriendo o permuta) y tipo de inmueble deseado.',
                    'Ciudad, sectores preferidos, presupuesto máximo/rango y forma de pago (contado, crédito aprobado, subsidio).',
                    'Aceptación expresa de nuestra política de protección de datos personales (Ley 1581 de 2012).',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Registra tu requerimiento', 'detail' => 'Envíanos tu búsqueda exacta mediante el formulario inferior o por WhatsApp.'],
                    ['step' => '2', 'title' => 'Difusión anónima y curaduría', 'detail' => 'Activamos la alerta en nuestra red de propietarios y agentes sin exponer tus datos personales.'],
                    ['step' => '3', 'title' => 'Selección de mejores opciones', 'detail' => 'Te enviamos únicamente inmuebles verificados que encajan con tu presupuesto y criterios.'],
                    ['step' => '4', 'title' => 'Visitas guiadas y cierre seguro', 'detail' => 'Agendamos recorrido presencial y te acompañamos hasta la firma del negocio.'],
                ],
                'faqs' => [
                    ['q' => '¿Mis datos personales o teléfono quedan visibles en internet?', 'a' => 'No. Jamás publicamos tu nombre completo, teléfono ni correo electrónico; únicamente difundimos el perfil del inmueble que necesitas y nosotros filtramos primero a los oferentes.'],
                    ['q' => '¿Tiene algún costo publicar mi consulta inmobiliaria?', 'a' => 'No. La publicación de tu consulta es 100% gratuita.'],
                ],
            ],

            'venta-y-compra-de-inmuebles' => [
                'badge' => 'Cierre Seguro · Código Civil & SARLAFT',
                'subtitle' => 'Comercialización de alto impacto y acompañamiento integral en compraventa: valuación objetiva, marketing, negociación, promesa, notaría y registro.',
                'image_style' => 'luxury-gold',
                'image_caption' => 'De la primera foto hasta la entrega de llaves y escritura registrada sin sorpresas tributarias ni jurídicas.',
                'coverage' => 'Ibagué, Tolima y negocios en toda Colombia',
                'estimated_time' => 'Publicación inmediata · Cierre notarial coordinado según forma de pago',
                'target_audience' => 'Propietarios vendedores, compradores, inversionistas y familias',
                'price_note' => 'Comisión de corretaje sobre cierre exitoso (3% urbano / 4%–5% rural según costumbre mercantil)',
                'cta_text' => 'Vender o Comprar con Respaldo',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>Comprar o vender una propiedad es una de las transacciones financieras más importantes de tu vida. Nuestro servicio de <strong>Venta y Compra de Inmuebles</strong> une estrategia comercial de alto impacto con <strong>blindaje jurídico, tributario y notarial de principio a fin</strong>.</p>'
                    . '<p>Para vendedores, determinamos el valor óptimo de salida con criterios técnicos de mercado, producimos contenido visual de alto nivel, filtramos compradores con capacidad real de pago (recursos propios, crédito hipotecario o leasing) y negociamos protegiendo tu patrimonio. Para compradores, garantizamos inmuebles con tradición clara, acompañamiento en promesa de compraventa (<strong>Art. 1611 C.C.</strong>), verificación <strong>SARLAFT/origen de fondos</strong>, escritura pública (<strong>Decreto 960 de 1970</strong>) y registro final (<strong>Ley 1579 de 2012</strong>).</p>'
                    . '<ul>'
                    . '<li><strong>Cálculo transparente de gastos de cierre:</strong> Desglosamos de antemano derechos notariales, retención en la fuente del 1% al vendedor (Art. 398 E.T.), boleta fiscal (impuesto de registro) y derechos registrales.</li>'
                    . '<li><strong>Verificación de gravámenes familiares e hipotecas:</strong> Revisamos afectación a vivienda familiar (Ley 258/1996), patrimonio de familia (Ley 70/1931), cancelaciones de hipoteca y paz y salvos prediales/valorización/administración.</li>'
                    . '<li><strong>Soporte en créditos bancarios y leasing:</strong> Acompañamos peritaje bancario, carta de aprobación, estudio de títulos del banco y desembolso.</li>'
                    . '</ul>',
                'legal_framework' => [
                    [
                        'law' => 'Código Civil Colombiano (Arts. 1611, 1849–1949 y 1859)',
                        'title' => 'Compraventa de Inmuebles, Promesa y Arras',
                        'summary' => 'Exige escritura pública para la validez de la venta de bienes raíces (Art. 1857), fija los requisitos obligatorios de la promesa de compraventa (Art. 1611) y regula arras confirmatorias o penitenciales.',
                    ],
                    [
                        'law' => 'Ley 1579 de 2012 y Decreto Ley 960 de 1970',
                        'title' => 'Escrituración Notarial y Tradición en Oficina de Registro',
                        'summary' => 'La propiedad solo se transfiere legalmente cuando la escritura pública queda inscrita en el Folio de Matrícula Inmobiliaria (Art. 756 C.C. y Ley 1579/2012).',
                    ],
                    [
                        'law' => 'Estatuto Tributario (Arts. 398, 300–316 y 90)',
                        'title' => 'Retención en la Fuente (1%), Valor Comercial y Ganancia Ocasional',
                        'summary' => 'Regula la retención del 1% en notaría para vendedores personas naturales, reglas de precio mínimo comercial (Art. 90 E.T.) y planeación del impuesto de ganancia ocasional.',
                    ],
                    [
                        'law' => 'Código de Comercio (Arts. 1340–1346) y Normativa SARLAFT / SAGRILAFT',
                        'title' => 'Consignación Comercial y Prevención de Lavado de Activos',
                        'summary' => 'Establece condiciones claras del corretaje y debida diligencia sobre identidad de partes y licitud del origen de fondos en transacciones inmobiliarias.',
                    ],
                    [
                        'law' => 'Ley 258 de 1996 y Ley 70 de 1931',
                        'title' => 'Afectación a Vivienda Familiar y Patrimonio de Familia',
                        'summary' => 'Verifica la exigencia de doble firma de cónyuges o compañeros permanentes y los trámites legales previos para levantar gravámenes familiares antes de escriturar.',
                    ],
                ],
                'deliverables' => [
                    'Análisis comparativo de mercado para definir precio real de venta o negociación.',
                    'Producción visual, ficha técnica completa, publicación multicanal y Brochure 3D del inmueble.',
                    'Filtrado de compradores calificados, coordinación de visitas y negociación asistida.',
                    'Borrador y revisión jurídica de Promesa de Compraventa con cronograma de pagos y cláusulas de protección.',
                    'Revisión de paz y salvos (predial, valorización, administración, servicios), liquidación de gastos y acompañamiento en notaría, registro y acta de entrega material.',
                ],
                'requirements' => [
                    'Certificado de Tradición y Libertad actualizado (no mayor a 30 días).',
                    'Copia de la Escritura Pública de adquisición y último recibo de Impuesto Predial pagado.',
                    'Paz y salvo de administración (si es propiedad horizontal) y cédulas/RUT de propietarios.',
                    'Autorización de comercialización (consignación exclusiva o abierta) firmada por el propietario.',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Valoración y revisión legal previa', 'detail' => 'Revisamos tradición, áreas, gravámenes y precio competitivo antes de salir al mercado.'],
                    ['step' => '2', 'title' => 'Lanzamiento y visitas filtradas', 'detail' => 'Desplegamos fotografía, portales, redes y revista 3D filtrando compradores con capacidad real.'],
                    ['step' => '3', 'title' => 'Negociación y Promesa de Compraventa', 'detail' => 'Acordamos precio, arras, forma de pago, crédito/desembolso y firmamos promesa blindada.'],
                    ['step' => '4', 'title' => 'Notaría, Registro y Entrega de llaves', 'detail' => 'Coordinamos escritura pública, boleta fiscal, radicación en Registro y acta formal de entrega.'],
                ],
                'faqs' => [
                    ['q' => '¿Cómo se reparten normalmente los gastos notariales y de registro en Colombia?', 'a' => 'Por costumbre comercial (salvo pacto distinto en la promesa): derechos notariales 50% comprador y 50% vendedor; retención en la fuente (1%) 100% vendedor persona natural; impuesto de registro (boleta fiscal) y derechos de registro 100% comprador.'],
                    ['q' => '¿Qué pasa si el inmueble tiene hipoteca vigente al momento de vender?', 'a' => 'Se puede vender sin problema mediante subrogación o cancelación simultánea de hipoteca con parte del precio de venta o con el desembolso del banco del comprador, debidamente pactado en la promesa de compraventa.'],
                    ['q' => '¿Cuándo es obligatorio que firmen ambos cónyuges la escritura de venta?', 'a' => 'Cuando el inmueble tiene afectación a vivienda familiar (Ley 258 de 1996) o ambos figuran como copropietarios. Verificamos este punto desde el día uno para evitar devoluciones en notaría o registro.'],
                ],
            ],

            'capacitaciones-inmobiliarias' => [
                'badge' => 'Formación Ejecutiva · Decreto 1075/2015',
                'subtitle' => 'Programas presenciales y virtuales en dirección inmobiliaria, legislación colombiana actualizada, técnicas de cierre, avalúos y administración de propiedad horizontal.',
                'image_style' => 'editorial-emerald',
                'image_caption' => 'Actualización práctica en leyes inmobiliarias, ventas consultivas y gerencia para equipos de alto desempeño.',
                'coverage' => 'Presencial en Ibagué / Tolima y Virtual en vivo para toda Colombia',
                'estimated_time' => 'Talleres desde 4 horas hasta diplomados ejecutivos a la medida',
                'target_audience' => 'Agentes inmobiliarios, gerentes de agencia, consejeros de PH y emprendedores',
                'price_note' => 'Tarifa por participante o programa corporativo cerrado para equipos',
                'cta_text' => 'Solicitar Temario y Fechas',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>Formamos agentes, asesores, administradores y directores con programas prácticos de <strong>Capacitación Inmobiliaria Presencial y Virtual</strong>, enfocados en la realidad jurídica y comercial de Colombia.</p>'
                    . '<p>Nuestros talleres combinan casuística real con actualización normativa en <strong>Ley 820 de 2003</strong> (arrendamientos), <strong>Ley 675 de 2001</strong> (propiedad horizontal), <strong>Ley 1673 de 2013</strong> (criterios de avalúos), <strong>Ley 1581 de 2012</strong> (habeas data), <strong>Ley 2300 de 2023</strong> (contacto comercial), técnicas modernas de captación, marketing digital y cierre de negocios de alto valor.</p>',
                'legal_framework' => [
                    [
                        'law' => 'Ley 115 de 1994 y Decreto 1075 de 2015 (Art. 2.6.6.8)',
                        'title' => 'Educación Informal y Formación Continua Corporativa',
                        'summary' => 'Regula los cursos, talleres y seminarios de actualización práctica con entrega de constancia de asistencia y formación empresarial.',
                    ],
                    [
                        'law' => 'Leyes 820/2003 · 675/2001 · 1673/2013 · 1581/2012 · 2300/2023',
                        'title' => 'Currículo Basado en Legislación Inmobiliaria Colombiana Vigente',
                        'summary' => 'Contenidos actualizados a la práctica notarial, registral, contractual y comercial vigente en Colombia.',
                    ],
                ],
                'deliverables' => [
                    'Sesiones presenciales o en vivo por videollamada con casos reales y talleres prácticos.',
                    'Memorias digitales, plantillas guía y checklists legales de captación, arriendo y cierre.',
                    'Constancia digital de asistencia emitida por Consulta Mis Inmuebles S.A.S.',
                ],
                'requirements' => [
                    'Inscripción previa individual o listado de colaboradores para formación empresarial.',
                    'Para modalidad virtual: conexión estable a internet y dispositivo con audio/video.',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Diagnóstico de necesidades', 'detail' => 'Definimos el nivel del grupo y los módulos prioritarios (ventas, arriendos, legal o PH).'],
                    ['step' => '2', 'title' => 'Cronograma y temario', 'detail' => 'Acordamos modalidad presencial/virtual, duración y material de apoyo.'],
                    ['step' => '3', 'title' => 'Desarrollo práctico', 'detail' => 'Ejecutamos el programa con simulaciones reales de negociación y revisión documental.'],
                    ['step' => '4', 'title' => 'Constancias y seguimiento', 'detail' => 'Entregamos constancias de asistencia y guía de aplicación inmediata.'],
                ],
                'faqs' => [
                    ['q' => '¿Realizan capacitaciones cerradas para consejos de administración o inmobiliarias?', 'a' => 'Sí. Diseñamos jornadas a la medida para equipos comerciales de constructoras, inmobiliarias y miembros de consejos de propiedad horizontal.'],
                ],
            ],

            'paquetes-para-agentes' => [
                'badge' => 'Red de Agentes · Corretaje Compartido',
                'subtitle' => 'Planes flexibles para agentes inmobiliarios independientes: publicación de portafolio, CRM, brochures 3D, respaldo jurídico y alianzas de cierre.',
                'image_style' => 'proptech-modern',
                'image_caption' => 'Infraestructura tecnológica, marca respaldada y herramientas legales listas para escalar tus comisiones.',
                'coverage' => 'Agentes en Ibagué, Tolima y toda Colombia',
                'estimated_time' => 'Activación de cuenta y herramientas en menos de 24 horas',
                'target_audience' => 'Agentes inmobiliarios independientes, corredores y equipos comerciales',
                'price_note' => 'Paquetes escalables (Pack 1, Pack 2 y Pack 3) según cupo de inmuebles y servicios',
                'cta_text' => 'Conocer Paquetes para Agentes',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>Potencia tu carrera como corredor independiente con nuestros <strong>Paquetes para Agentes Inmobiliarios</strong>. Obtén acceso a nuestra plataforma tecnológica, perfil profesional verificado, generación automática de <strong>Brochures 3D por inmueble</strong>, acompañamiento jurídico en contratos y acceso a nuestra red de inmuebles compartidos bajo reglas claras de <strong>corretaje (Arts. 1340–1346 C. de Co.)</strong>.</p>',
                'legal_framework' => [
                    [
                        'law' => 'Código de Comercio (Arts. 1340–1346)',
                        'title' => 'Acuerdos de Corretaje Compartido y Ética Comercial',
                        'summary' => 'Define reglas claras de reparto de honorarios, respeto al cliente registrado y transparencia entre agentes aliados.',
                    ],
                    [
                        'law' => 'Ley 1581 de 2012 y Ley 1480 de 2011',
                        'title' => 'Gestión Responsable de Leads y Publicaciones Veraces',
                        'summary' => 'Asegura que cada agente gestione los datos de clientes con autorización y publique información real y actualizada de sus propiedades.',
                    ],
                ],
                'deliverables' => [
                    'Usuario activo en plataforma con ficha profesional de agente y enlace directo de portafolio.',
                    'Cupo de publicación de inmuebles en venta, arriendo o modalidad dual con revistas 3D automáticas.',
                    'Acceso preferencial a estudio de pólizas, avalúos R.A.A. y asesoría en contratos para tus cierres.',
                ],
                'requirements' => [
                    'Documento de identidad, RUT (si aplica) y verificación de perfil profesional.',
                    'Aceptación del código de ética inmobiliaria y política de tratamiento de datos (Ley 1581/2012).',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Elige tu paquete', 'detail' => 'Selecciona Pack 1, Pack 2 o Pack 3 según tu volumen de propiedades y metas.'],
                    ['step' => '2', 'title' => 'Validación y activación', 'detail' => 'Activamos tu acceso al panel administrativo y configuramos tu perfil público de agente.'],
                    ['step' => '3', 'title' => 'Inducción rápida', 'detail' => 'Te entregamos nuestro Manual 3D oficial para cargar inmuebles de alto impacto en minutos.'],
                    ['step' => '4', 'title' => 'Publica y cierra negocios', 'detail' => 'Comparte tus fichas y brochures 3D y cuenta con nuestro respaldo para cierres seguros.'],
                ],
                'faqs' => [
                    ['q' => '¿Necesito tener empresa constituida para adquirir un paquete de agente?', 'a' => 'No. Pueden vincularse tanto agentes independientes como agencias pequeñas que necesiten plataforma, respaldo y red de negocios.'],
                ],
            ],

            'publicacion-de-enseres' => [
                'badge' => 'Economía Circular · Enseres & Hogar',
                'subtitle' => 'Espacio verificado para anunciar la venta o donación de muebles, electrodomésticos y enseres nuevos o usados durante mudanzas o renovaciones.',
                'image_style' => 'editorial-emerald',
                'image_caption' => 'Dale nueva vida a tus muebles y electrodomésticos al mudarte, vender o renovar tu hogar con total transparencia.',
                'coverage' => 'Ibagué y el Tolima',
                'estimated_time' => 'Aprobación y publicación en 24 horas hábiles',
                'target_audience' => 'Propietarios, arrendatarios en mudanza y familias renovando su hogar',
                'price_note' => 'Publicación económica o gratuita para donaciones y clientes activos',
                'cta_text' => 'Publicar Enseres o Donación',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>Cuando te mudas, vendes un inmueble amoblado o renuevas tus espacios, te facilitamos la <strong>Publicación de Enseres Nuevos y Usados</strong> para venta directa o donación solidaria dentro de nuestra comunidad inmobiliaria verificada.</p>'
                    . '<p>Promovemos transacciones transparentes entre particulares bajo los principios del <strong>Código Civil Colombiano</strong> (compraventa y donación de bienes muebles) y la <strong>Ley 1480 de 2011</strong> sobre información clara del estado real de cada artículo.</p>',
                'legal_framework' => [
                    [
                        'law' => 'Código Civil Colombiano (Arts. 1443 y 1849)',
                        'title' => 'Compraventa y Donación de Bienes Muebles entre Particulares',
                        'summary' => 'Regula el acuerdo libre y transparente para transferir o donar muebles, electrodomésticos y artículos del hogar.',
                    ],
                    [
                        'law' => 'Ley 1480 de 2011 y Ley 1581 de 2012',
                        'title' => 'Transparencia sobre Estado Usado y Privacidad de Contacto',
                        'summary' => 'Exige informar claramente si el bien es nuevo o usado, su estado funcional y proteger los datos de contacto del anunciante.',
                    ],
                ],
                'deliverables' => [
                    'Publicación clara con fotografías, descripción verídica del estado, precio o modalidad de donación.',
                    'Difusión en nuestra comunidad de compradores, arrendatarios y nuevos residentes.',
                ],
                'requirements' => [
                    'Fotografías reales y actuales de los muebles o enseres.',
                    'Descripción honesta del estado (nuevo/usado), medidas, ubicación y precio o condición de donación.',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Envía fotos y datos', 'detail' => 'Compártenos las imágenes, descripción y precio/donación de tus enseres.'],
                    ['step' => '2', 'title' => 'Verificación y publicación', 'detail' => 'Validamos la información y activamos tu anuncio en nuestra comunidad.'],
                    ['step' => '3', 'title' => 'Conexión con interesados', 'detail' => 'Coordinas la entrega segura o donación directamente con el interesado.'],
                ],
                'faqs' => [
                    ['q' => '¿Puedo publicar enseres para donación sin costo?', 'a' => 'Sí. Apoyamos la economía circular y las donaciones de muebles y enseres en buen estado para familias que los necesiten.'],
                ],
            ],

            'publicacion-de-inmuebles' => [
                'badge' => 'Difusión Multicanal · 14 Días Demo',
                'subtitle' => 'Publica y administra tus propiedades en nuestro portal optimizado para Google, con ficha enriquecida, mapa interactivo, WhatsApp directo y brochure 3D.',
                'image_style' => 'proptech-modern',
                'image_caption' => 'Exposición profesional para casas, apartamentos, lotes, fincas y locales con tecnología de vanguardia.',
                'coverage' => 'Toda Colombia',
                'estimated_time' => 'Activación inmediata tras validación documental básica',
                'target_audience' => 'Propietarios directos, constructoras y agentes inmobiliarios',
                'price_note' => 'Demostración disponible por 14 días y planes flexibles de publicación',
                'cta_text' => 'Publicar mi Inmueble Ahora',
                'legal_updated_at' => '2026-01-15',
                'description' => '<p>Da máxima visibilidad a tu propiedad con nuestro servicio de <strong>Publicación de Inmuebles</strong> en <strong>consultamisinmuebles.com</strong>. Tu anuncio cuenta con diseño moderno full-ancho, optimización SEO para Google, generación de <strong>Brochure 3D compartible</strong>, mapa de entidades cercanas y botón de contacto directo por WhatsApp.</p>'
                    . '<p>Cumplimos los lineamientos de <strong>publicidad inmobiliaria veraz (Ley 1480 de 2011)</strong> y <strong>protección de datos personales (Ley 1581 de 2012)</strong>, validando que cada inmueble publicado sea real, verificado y cuente con información transparente de precio, áreas, administración y condiciones comerciales.</p>',
                'legal_framework' => [
                    [
                        'law' => 'Ley 1480 de 2011 (Estatuto del Consumidor)',
                        'title' => 'Publicidad Inmobiliaria Veraz y Completa',
                        'summary' => 'Exige claridad en modalidad (venta, arriendo o dual), área total/construida, estrato, precio total, administración y condiciones comerciales.',
                    ],
                    [
                        'law' => 'Ley 1581 de 2012 y Ley 820 de 2003',
                        'title' => 'Autorización del Propietario y Protección de Datos',
                        'summary' => 'Garantiza que las publicaciones cuenten con autorización del titular y protejan la información sensible del propietario.',
                    ],
                ],
                'deliverables' => [
                    'Ficha pública optimizada para SEO/Google con galería de fotos, atributos internos/externos y mapa.',
                    'Brochure interactivo 3D (Flipbook) listo para compartir por WhatsApp y redes sociales.',
                    'Inclusión en nuestros catálogos digitales de Arriendos y/o Ventas según modalidad.',
                ],
                'requirements' => [
                    'Datos reales y verificables del inmueble (ubicación, áreas, precio, características).',
                    'Fotografías nítidas del inmueble y autorización del propietario para su difusión.',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Registro o envío de información', 'detail' => 'Cargas los datos en plataforma o nos los envías por WhatsApp para asesoría asistida.'],
                    ['step' => '2', 'title' => 'Revisión de calidad y SEO', 'detail' => 'Optimizamos título persuasivo, atributos, mapa y verificación de veracidad.'],
                    ['step' => '3', 'title' => 'Publicación y difusión 3D', 'detail' => 'Tu inmueble queda visible en la web, buscador avanzado y catálogos interactivos 3D.'],
                ],
                'faqs' => [
                    ['q' => '¿Puedo publicar un inmueble en Venta y Arriendo al mismo tiempo?', 'a' => 'Sí. Nuestra plataforma cuenta con modalidad dual "Vendo y Arriendo" para mostrar ambos precios y condiciones sin duplicar anuncios.'],
                ],
            ],

            'pintor-profesional' => [
                'badge' => 'Acabados Certificados · SG-SST & Alturas',
                'subtitle' => 'Pintura arquitectónica interior y exterior, estuco plástico, resane de fisuras, tratamiento antihumedad, fachadas en alturas y alistamiento de inmuebles para venta o entrega de arriendo.',
                'image_style' => 'editorial-emerald',
                'image_caption' => 'Acabados impecables con protección total de pisos y mobiliario, pinturas certificadas bajo VOC y cumplimiento de trabajo seguro en alturas (Res. 4272/2021).',
                'coverage' => 'Ibagué, Espinal, Melgar, Tolima y proyectos corporativos en Colombia',
                'estimated_time' => 'Visita técnica y cotización en 24 horas · Apartamentos estándar en 2 a 4 días hábiles',
                'target_audience' => 'Propietarios, arrendatarios en entrega/restitución, administradores de Propiedad Horizontal, locales comerciales y constructoras',
                'price_note' => 'Cotización discriminada por m² o llave en mano (solo mano de obra o todo incluido con pinturas certificadas)',
                'cta_text' => 'Cotizar Pintor Profesional',
                'legal_updated_at' => '2026-12-28',
                'description' => '<p>Renueva, protege y valoriza tu propiedad con nuestro servicio de <strong>Pintor Profesional para Inmuebles Residenciales, Comerciales y Propiedad Horizontal</strong>. Una pintura ejecutada con preparación técnica real, materiales certificados y acabados limpios incrementa el valor percibido de un inmueble hasta en un <strong>8% a 15%</strong>, acelera el cierre de ventas o arriendos y evita descuentos por reparaciones locativas al restituir una propiedad.</p>'
                    . '<p>Nuestro equipo especializado trabaja con protocolo de <strong>obra limpia y cero salpicaduras</strong>, cubriendo integralmente pisos, zócalos, marcos, interruptores y mobiliario antes de iniciar, y cumpliendo estrictamente las normas colombianas de <strong>Propiedad Horizontal (Ley 675 de 2001)</strong>, <strong>arrendamientos (Ley 820 de 2003)</strong> y <strong>Trabajo Seguro en Alturas con ARL vigente (Resolución 4272 de 2021)</strong>.</p>'
                    . '<ul>'
                    . '<li><strong>Pintura arquitectónica interior (Vinilos Tipo 1 lavable y Tipo 2):</strong> Renovación de muros, cielorrasos en placa o drywall, alcobas, salas, pasillos, oficinas y locales con pinturas de alto cubrimiento, bajo olor y bajo VOC (Pintuco Viniltex, Koraza, Sapolin, Sherwin-Williams o marca elegida por el cliente).</li>'
                    . '<li><strong>Preparación profesional, estuco plástico y resanes:</strong> Corrección técnica de fisuras, grietas superficiales, perforaciones de chazos, uniones de drywall, descascaramiento, lijado fino con aspiración controlada y aplicación de imprimante/sellador antialcalino.</li>'
                    . '<li><strong>Tratamiento correctivo de humedades, salitre y moho:</strong> Diagnóstico de origen (capilaridad, filtración o condensación), raspado profundo, neutralización fungicida, barrera impermeabilizante (cementicia o acrílica) y pintura antihongos lavable para baños, cocinas y zonas de ropas.</li>'
                    . '<li><strong>Fachadas, culatas y trabajo seguro en alturas:</strong> Lavado a presión, sellado elástico de juntas y aplicación de revestimientos elastoméricos resistentes a lluvia intensa y rayos UV, ejecutado por personal certificado en alturas con seguridad social y ARL activa.</li>'
                    . '<li><strong>Carpintería en madera, estructuras metálicas y pisos epóxicos:</strong> Lacado y barniz poliuretano para puertas, clósets, pérgolas y escaleras; anticorrosivo y esmalte para rejas, barandas y portones; pintura epóxica y demarcación vial para parqueaderos, cuartos técnicos y bodegas.</li>'
                    . '<li><strong>Alistamiento exprés para entrega de arriendo y Home Staging de venta:</strong> Devolución del inmueble en el tono original exigido en el acta de inventario inicial (Art. 9 Ley 820 de 2003) o actualización en paleta neutra luminosa para potenciar fotografía comercial y acelerar la venta.</li>'
                    . '</ul>',
                'legal_framework' => [
                    [
                        'law' => 'Resolución 4272 de 2021 (MinTrabajo) y Decreto 1072 de 2015',
                        'title' => 'Trabajo Seguro en Alturas y SG-SST',
                        'summary' => 'Obliga a que todo trabajo de pintura en fachadas, cubiertas, vacíos o doble altura desde 2,0 metros cuente con personal certificado, equipos de protección contra caídas, permiso de trabajo y planilla PILA/ARL vigente.',
                    ],
                    [
                        'law' => 'Ley 820 de 2003 (Arts. 9 y 15) y Código Civil (Arts. 1997–2005)',
                        'title' => 'Reparaciones Locativas y Restitución de Inmuebles Arrendados',
                        'summary' => 'Regula la obligación del arrendatario de restituir el inmueble en el mismo estado de conservación recibido salvo deterioro natural, facilitando la entrega a satisfacción frente al acta de inventario inicial.',
                    ],
                    [
                        'law' => 'Ley 675 de 2001 (Régimen de Propiedad Horizontal)',
                        'title' => 'Cumplimiento de Horarios, Permisos y Estética de Fachadas',
                        'summary' => 'Garantiza el respeto de los horarios de mantenimiento fijados por cada copropiedad, autorización de ingreso ante administración, protección de ascensores/pasillos y preservación de colores reglamentarios de fachada.',
                    ],
                    [
                        'law' => 'Ley 1480 de 2011 (Estatuto del Consumidor) y Art. 2060 C.C.',
                        'title' => 'Presupuesto Transparente y Garantía Escrita de Acabados',
                        'summary' => 'Asegura cotización clara discriminando m², capas, marcas y alcance real, respaldo de garantía escrita sobre mano de obra y cumplimiento de fichas técnicas del fabricante.',
                    ],
                    [
                        'law' => 'Resolución 0472 de 2017 y Res. 1257 de 2021 (MinAmbiente)',
                        'title' => 'Gestión Limpia de Residuos (RCD) y Pinturas Bajo VOC',
                        'summary' => 'Promueve el manejo ambientalmente responsable de envases, escombros de resane y residuos de lijado, priorizando recubrimientos ecológicos base agua con bajo contenido de compuestos orgánicos volátiles.',
                    ],
                ],
                'deliverables' => [
                    'Visita técnica de diagnóstico en sitio (o estimación preliminar por video/planos) con medición exacta por m².',
                    'Cotización formal discriminada en dos opciones: solo mano de obra o llave en mano (incluyendo pinturas e insumos certificados).',
                    'Asesoría de carta de colores, acabados (mate, satinado, semibrillante o elastomérico) y cálculo exacto de rendimiento sin desperdicios.',
                    'Alistamiento y protección integral de pisos, muebles, zócalos, puertas, marcos y tomas con plástico protector, papel kraft y cinta de enmascarar.',
                    'Preparación técnica de superficies: raspado, resane de fisuras y perforaciones, estuco plástico/acrílico, lijado uniforme e imprimante.',
                    'Aplicación profesional de 2 a 3 manos de pintura con rodillo antigoteo, brocha de corte preciso o equipo airless según especificación.',
                    'Retiro de cintas y plásticos, limpieza fina de obra y disposición ordenada de residuos.',
                    'Acta de entrega verificada con luz natural y artificial + garantía escrita sobre la mano de obra aplicada.',
                ],
                'requirements' => [
                    'Ubicación del inmueble, área aproximada (m²) y espacios a intervenir (interiores, techos, fachada, madera o metal).',
                    'Fotos o breve descripción del estado actual de las paredes (fisuras, humedades, cambios de color oscuro a claro o entrega de arriendo).',
                    'Confirmación de modalidad deseada: servicio todo incluido (materiales + mano de obra) o únicamente mano de obra calificada.',
                    'En conjuntos cerrados o edificios: autorización de ingreso ante administración y confirmación de horarios permitidos para mantenimiento.',
                    'Acceso a punto de agua y energía eléctrica en el inmueble durante los días de ejecución.',
                ],
                'process_steps' => [
                    ['step' => '1', 'title' => 'Diagnóstico y medición técnica', 'detail' => 'Evaluamos el área en m², estado de muros, humedades, alturas y tipo de pintura ideal para cada ambiente.'],
                    ['step' => '2', 'title' => 'Cotización transparente y carta de colores', 'detail' => 'Presentamos presupuesto claro con alcance, marcas recomendadas, cronograma exacto y garantía sin costos ocultos.'],
                    ['step' => '3', 'title' => 'Protección total y preparación de muros', 'detail' => 'Cubrimos pisos y mobiliario, retiramos tapas eléctricas, tratamos humedades, resanamos grietas, estucamos y lijamos.'],
                    ['step' => '4', 'title' => 'Aplicación profesional multicapa', 'detail' => 'Aplicamos sellador y las manos necesarias respetando tiempos de secado para lograr color homogéneo y bordes perfectos.'],
                    ['step' => '5', 'title' => 'Inspección final, aseo y garantía', 'detail' => 'Revisamos cada muro junto al cliente, dejamos el inmueble impecable y firmamos el acta con garantía escrita.'],
                ],
                'faqs' => [
                    ['q' => '¿El servicio puede contratarse todo incluido (pintura + mano de obra) o solo mano de obra?', 'a' => 'Ofrecemos ambas modalidades. Puedes contratarnos llave en mano (suministramos pinturas certificadas originales con factura, estucos, selladores y plásticos protectores) o únicamente mano de obra profesional si ya compraste los materiales.'],
                    ['q' => '¿Pintan inmuebles para entrega de arrendamiento o para agilizar una venta?', 'a' => 'Sí. Es uno de nuestros servicios más solicitados: dejamos el apartamento, casa o local exactamente en las condiciones pactadas en el acta de inventario inicial (Ley 820 de 2003), o aplicamos tonos neutros luminosos que potencian las fotos y aceleran la venta o el nuevo arriendo.'],
                    ['q' => '¿Qué hacen si las paredes tienen humedad, salitre, moho o grietas antes de pintar?', 'a' => 'Nunca pintamos encima de la humedad porque la pintura volvería a soplarse. Primero diagnosticamos el origen (filtración, fachada, tubería o condensación), aplicamos tratamiento antihongos, impermeabilizante y estuco acrílico/resane antes de dar el acabado final.'],
                    ['q' => '¿Realizan pintura de fachadas y zonas comunes de edificios en alturas con seguridad social?', 'a' => 'Sí. Para trabajos en fachadas, vacíos o alturas superiores a 2 metros operamos con técnicos certificados bajo la Resolución 4272 de 2021, equipos de anclaje certificados y planilla PILA/ARL al día para presentar ante la administración de la copropiedad.'],
                    ['q' => '¿Cuánto tiempo tarda pintar un apartamento o casa estándar?', 'a' => 'Un apartamento de 50 a 80 m² en buen estado de muros toma normalmente entre 2 y 3 días hábiles incluyendo protección, resanes, pintura a 2 manos y aseo final. Casas grandes, tratamientos de humedad o fachadas se programan con cronograma exacto previo al inicio.'],
                    ['q' => '¿Ofrecen garantía sobre el trabajo realizado?', 'a' => 'Sí. Entregamos garantía escrita sobre nuestra mano de obra frente a desprendimientos, bombeo por mala preparación o defectos de aplicación, siempre que se utilicen materiales certificados y no existan filtraciones estructurales activas sin corregir.'],
                ],
            ],
        ];
    }

    /**
     * Encuentra el perfil legal/técnico más preciso para cualquier servicio (por slug o similitud de nombre).
     */
    public static function matchTemplate(Service $service): array
    {
        $catalog = self::catalog();
        $slug = Str::slug((string) ($service->slug ?: $service->name));

        if (isset($catalog[$slug])) {
            return $catalog[$slug];
        }

        // Alias conocidos
        $aliases = [
            'asesoria-en-derecho-inmobiliario' => 'derecho-inmobiliario',
            'venta-de-inmuebles' => 'venta-y-compra-de-inmuebles',
            'compra-y-venta-de-inmuebles' => 'venta-y-compra-de-inmuebles',
            'propiedad-horizontal' => 'administracion-en-propiedad-horizontal',
            'avaluos' => 'avaluos-certificados',
            'polizas' => 'polizas-de-seguro',
            'seguros' => 'polizas-de-seguro',
            'fotografia' => 'estudio-fotografico',
            'pintura-profesional' => 'pintor-profesional',
            'pintura-de-inmuebles' => 'pintor-profesional',
            'pintor' => 'pintor-profesional',
        ];
        if (isset($aliases[$slug]) && isset($catalog[$aliases[$slug]])) {
            return $catalog[$aliases[$slug]];
        }

        // Búsqueda inteligente por palabras clave del nombre/slug
        $haystack = Str::slug((string) ($service->name . ' ' . $service->slug));
        if (str_contains($haystack, 'pintor') || str_contains($haystack, 'pintura')) return $catalog['pintor-profesional'];
        if (str_contains($haystack, 'horizontal')) return $catalog['administracion-en-propiedad-horizontal'];
        if (str_contains($haystack, 'corretaje')) return $catalog['administracion-por-corretaje'];
        if (str_contains($haystack, 'administracion')) return $catalog['administracion-inmobiliaria'];
        if (str_contains($haystack, 'avaluo')) return $catalog['avaluos-certificados'];
        if (str_contains($haystack, 'derecho') || str_contains($haystack, 'juridic')) return $catalog['derecho-inmobiliario'];
        if (str_contains($haystack, 'desarrollo-web') || str_contains($haystack, 'web')) return $catalog['desarrollo-web-inmobiliario'];
        if (str_contains($haystack, 'fotograf')) return $catalog['estudio-fotografico'];
        if (str_contains($haystack, 'marketing') || str_contains($haystack, 'publicidad')) return $catalog['marketing-inmobiliario'];
        if (str_contains($haystack, 'poliza') || str_contains($haystack, 'seguro')) return $catalog['polizas-de-seguro'];
        if (str_contains($haystack, 'consulta')) return $catalog['publicacion-de-consultas'];
        if (str_contains($haystack, 'ensere')) return $catalog['publicacion-de-enseres'];
        if (str_contains($haystack, 'publicacion') && str_contains($haystack, 'inmueble')) return $catalog['publicacion-de-inmuebles'];
        if (str_contains($haystack, 'capacitacion')) return $catalog['capacitaciones-inmobiliarias'];
        if (str_contains($haystack, 'agente')) return $catalog['paquetes-para-agentes'];
        if (str_contains($haystack, 'venta') || str_contains($haystack, 'compra')) return $catalog['venta-y-compra-de-inmuebles'];
        if (str_contains($haystack, 'asesoria')) return $catalog['asesoria-inmobiliaria'];

        // Fallback genérico legal colombiano para cualquier servicio futuro nuevo
        return [
            'badge' => 'Respaldo Legal & Técnico · Colombia',
            'subtitle' => 'Servicio inmobiliario profesional prestado bajo normatividad colombiana vigente, transparencia contractual y atención personalizada.',
            'image_style' => 'editorial-emerald',
            'image_caption' => 'Atención certificada por Consulta Mis Inmuebles S.A.S. en Ibagué, el Tolima y Colombia.',
            'coverage' => 'Ibagué, Tolima y toda Colombia',
            'estimated_time' => 'Respuesta diagnóstica en menos de 24 horas hábiles',
            'target_audience' => 'Propietarios, compradores, arrendatarios e inversionistas',
            'price_note' => 'Cotización personalizada según alcance y necesidades',
            'cta_text' => 'Solicitar Asesoría del Servicio',
            'legal_updated_at' => '2026-01-15',
            'description' => '<p>Servicio especializado prestado por <strong>Consulta Mis Inmuebles S.A.S.</strong> bajo estándares profesionales, ética comercial y pleno cumplimiento de la legislación inmobiliaria colombiana vigente.</p>',
            'legal_framework' => [
                [
                    'law' => 'Código Civil y Código de Comercio de Colombia',
                    'title' => 'Seguridad Contractual y Comercial',
                    'summary' => 'Acompañamiento formal con contratos claros, transparencia en honorarios y respaldo en cada etapa de la gestión.',
                ],
                [
                    'law' => 'Ley 1581 de 2012 y Ley 1480 de 2011',
                    'title' => 'Protección de Datos Personales y Derechos del Consumidor',
                    'summary' => 'Custodia segura de tu información y suministro de información veraz, oportuna y verificable.',
                ],
            ],
            'deliverables' => [
                'Diagnóstico personalizado y propuesta clara de alcance, tiempos y honorarios.',
                'Ejecución técnica/jurídica con seguimiento permanente por WhatsApp y correo corporativo.',
                'Entrega formal de informes, contratos o soportes del servicio.',
            ],
            'requirements' => [
                'Información básica de tu solicitud y documentos del inmueble (si aplica).',
                'Autorización de tratamiento de datos personales conforme a la Ley 1581 de 2012.',
            ],
            'process_steps' => [
                ['step' => '1', 'title' => 'Solicitud y diagnóstico', 'detail' => 'Revisamos tus necesidades y documentos clave.'],
                ['step' => '2', 'title' => 'Propuesta transparente', 'detail' => 'Confirmamos alcance legal, plazos y cotización.'],
                ['step' => '3', 'title' => 'Ejecución y entrega', 'detail' => 'Desarrollamos el servicio con respaldo profesional de principio a fin.'],
            ],
            'faqs' => [
                ['q' => '¿Cómo puedo cotizar este servicio?', 'a' => 'Puedes escribirnos directamente por WhatsApp (+57 320 305 2255) o diligenciar el formulario en esta página para recibir respuesta oportuna.'],
            ],
        ];
    }

    /**
     * Devuelve el perfil efectivo de un servicio (priorizando lo editado en BD y completando vacíos con el catálogo legal).
     */
    public static function resolveFor(Service $service): array
    {
        $tpl = self::matchTemplate($service);

        $legalFramework = self::decodeJsonArray($service->legal_framework ?? null);
        $deliverables = self::decodeJsonArray($service->deliverables ?? null);
        $requirements = self::decodeJsonArray($service->requirements ?? null);
        $processSteps = self::decodeJsonArray($service->process_steps ?? null);
        $faqs = self::decodeJsonArray($service->faqs ?? null);

        $styleKey = !empty($service->image_style) && isset(self::IMAGE_STYLES[$service->image_style])
            ? $service->image_style
            : ($tpl['image_style'] ?? 'editorial-emerald');

        $rawDesc = trim((string) ($service->description ?? ''));
        $hasCustomLegalInDb = !empty($legalFramework);

        return [
            'badge' => !empty($service->badge) ? $service->badge : ($tpl['badge'] ?? 'Servicio Certificado'),
            'subtitle' => !empty($service->subtitle) ? $service->subtitle : ($tpl['subtitle'] ?? ''),
            'description' => ($hasCustomLegalInDb && $rawDesc !== '') ? $rawDesc : ($tpl['description'] ?? $rawDesc),
            'legal_framework' => !empty($legalFramework) ? $legalFramework : ($tpl['legal_framework'] ?? []),
            'deliverables' => !empty($deliverables) ? $deliverables : ($tpl['deliverables'] ?? []),
            'requirements' => !empty($requirements) ? $requirements : ($tpl['requirements'] ?? []),
            'process_steps' => !empty($processSteps) ? $processSteps : ($tpl['process_steps'] ?? []),
            'faqs' => !empty($faqs) ? $faqs : ($tpl['faqs'] ?? []),
            'coverage' => !empty($service->coverage) ? $service->coverage : ($tpl['coverage'] ?? 'Ibagué, Tolima y Colombia'),
            'estimated_time' => !empty($service->estimated_time) ? $service->estimated_time : ($tpl['estimated_time'] ?? 'Respuesta en 24–48 horas'),
            'target_audience' => !empty($service->target_audience) ? $service->target_audience : ($tpl['target_audience'] ?? 'Propietarios e inversionistas'),
            'price_note' => !empty($service->price_note) ? $service->price_note : ($tpl['price_note'] ?? 'Cotización personalizada'),
            'cta_text' => !empty($service->cta_text) ? $service->cta_text : ($tpl['cta_text'] ?? 'Solicitar Servicio'),
            'legal_updated_at' => !empty($service->legal_updated_at) ? (string) $service->legal_updated_at : ($tpl['legal_updated_at'] ?? '2026-01-15'),
            'image_style' => $styleKey,
            'image_style_meta' => self::IMAGE_STYLES[$styleKey] ?? self::IMAGE_STYLES['editorial-emerald'],
            'image_caption' => !empty($service->image_caption) ? $service->image_caption : ($tpl['image_caption'] ?? ''),
            'has_custom_legal_in_db' => !empty($legalFramework),
        ];
    }

    /**
     * Hidrata/actualiza en la base de datos un servicio con su contenido legal y técnico actualizado.
     */
    public static function enrichService(Service $service, bool $overwrite = false): bool
    {
        Service::ensureSchemaReady();
        $tpl = self::matchTemplate($service);
        $dirty = false;

        $scalarFields = [
            'badge',
            'subtitle',
            'coverage',
            'estimated_time',
            'target_audience',
            'price_note',
            'cta_text',
            'legal_updated_at',
            'image_style',
            'image_caption',
        ];

        foreach ($scalarFields as $field) {
            if ($overwrite || empty($service->{$field})) {
                if (!empty($tpl[$field])) {
                    $service->{$field} = $tpl[$field];
                    $dirty = true;
                }
            }
        }

        // Descripción enriquecida: reemplaza si overwrite=true o si la descripción actual es corta (< 280 caracteres limpios)
        $currentPlain = trim(strip_tags(html_entity_decode((string) ($service->description ?? ''))));
        if (($overwrite || mb_strlen($currentPlain, 'UTF-8') < 280) && !empty($tpl['description'])) {
            $service->description = $tpl['description'];
            $dirty = true;
        }

        $jsonFields = ['legal_framework', 'deliverables', 'requirements', 'process_steps', 'faqs'];
        foreach ($jsonFields as $field) {
            $current = self::decodeJsonArray($service->{$field} ?? null);
            if (($overwrite || empty($current)) && !empty($tpl[$field])) {
                $service->{$field} = json_encode($tpl[$field], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $dirty = true;
            }
        }

        if ($dirty) {
            $service->save();
        }

        return $dirty;
    }

    /**
     * Garantiza de forma idempotente que los servicios incorporados del catálogo existan en `services`.
     * Respeta eliminaciones manuales (withTrashed): si el slug ya existe en BD (activo o en papelera), no lo recrea.
     */
    public static function ensureBuiltinServicesExist(): void
    {
        if (self::$builtinsChecked) {
            return;
        }
        self::$builtinsChecked = true;

        try {
            if (!Schema::hasTable('services')) {
                return;
            }

            $builtins = [
                [
                    'slug' => 'pintor-profesional',
                    'name' => 'Pintor Profesional',
                    'image' => 'pintor-profesional.jpg',
                    'type_service_name' => 'Mantenimiento y Adecuación',
                ],
            ];

            $serviceCols = Schema::getColumnListing('services');
            if (empty($serviceCols)) {
                return;
            }
            $serviceColMap = array_flip($serviceCols);

            // Detectar columnas legacy NOT NULL sin valor por defecto en `services`
            $requiredLegacy = [];
            try {
                $dbName = DB::getDatabaseName();
                if ($dbName) {
                    $metaRows = DB::select(
                        'SELECT COLUMN_NAME, COLUMN_TYPE, DATA_TYPE, IS_NULLABLE, COLUMN_DEFAULT, COLUMN_KEY, EXTRA FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?',
                        [$dbName, 'services']
                    );
                    foreach ($metaRows as $mr) {
                        $cn = (string) ($mr->COLUMN_NAME ?? '');
                        if (
                            $cn !== '' &&
                            !in_array($cn, ['id', 'created_at', 'updated_at', 'deleted_at'], true) &&
                            strtoupper((string) ($mr->COLUMN_KEY ?? '')) !== 'PRI' &&
                            stripos((string) ($mr->EXTRA ?? ''), 'auto_increment') === false &&
                            strtoupper((string) ($mr->IS_NULLABLE ?? '')) === 'NO' &&
                            $mr->COLUMN_DEFAULT === null
                        ) {
                            $requiredLegacy[$cn] = $mr;
                        }
                    }
                }
            } catch (\Throwable $ignore) {}

            // Tomar una fila existente como referencia segura para llaves foráneas y columnas legacy NOT NULL
            $sampleRow = null;
            try {
                $sampleRow = DB::table('services')->orderBy('id', 'ASC')->first();
            } catch (\Throwable $ignore) {}
            $sampleArr = $sampleRow ? (array) $sampleRow : [];

            foreach ($builtins as $spec) {
                $existing = Service::withTrashed()->where('slug', $spec['slug'])->first();
                if ($existing) {
                    if (
                        !$existing->trashed() &&
                        (empty($existing->image) || $existing->image === 'image_default.png') &&
                        file_exists(public_path('images/services/image/' . $spec['image']))
                    ) {
                        $existing->image = $spec['image'];
                        $existing->save();
                    }
                    continue;
                }

                // Resolver categoría de servicio (crea o reutiliza una válida)
                $typeServiceId = null;
                if (isset($serviceColMap['type_service_id']) && Schema::hasTable('type_services')) {
                    $ts = TypeService::withTrashed()
                        ->whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower($spec['type_service_name'], 'UTF-8')])
                        ->first();
                    if (!$ts) {
                        try {
                            $tsCols = array_flip(Schema::getColumnListing('type_services'));
                            $tsSample = DB::table('type_services')->orderBy('id', 'ASC')->first();
                            $tsBase = $tsSample ? (array) $tsSample : [];
                            unset($tsBase['id'], $tsBase['created_at'], $tsBase['updated_at'], $tsBase['deleted_at']);
                            $tsOverrides = [
                                'name' => $spec['type_service_name'],
                                'slug' => Str::slug($spec['type_service_name'], '-'),
                                'description' => 'Servicios técnicos de pintura profesional, mantenimiento locativo, acabados y adecuación de inmuebles.',
                                'icon' => 'format_paint',
                                'active' => 'Si',
                                'creator_id' => (int) (DB::table('users')->orderBy('id', 'ASC')->value('id') ?: 1),
                            ];
                            $tsData = array_intersect_key(array_merge($tsBase, $tsOverrides), $tsCols);
                            $ts = new TypeService();
                            foreach ($tsData as $tk => $tv) {
                                $ts->setAttribute($tk, $tv);
                            }
                            $ts->save();
                        } catch (\Throwable $ignore) {
                            $ts = TypeService::where('active', 'Si')->orderBy('id', 'ASC')->first()
                                ?: TypeService::orderBy('id', 'ASC')->first();
                        }
                    } elseif ($ts->trashed()) {
                        $ts->restore();
                    }
                    $typeServiceId = $ts ? (int) $ts->id : ($sampleArr['type_service_id'] ?? null);
                }

                // Resolver período si existe
                $typePeriodId = null;
                if (isset($serviceColMap['type_period_id']) && Schema::hasTable('type_periods')) {
                    $tp = TypePeriod::where('active', 'Si')->orderBy('id', 'ASC')->first()
                        ?: TypePeriod::orderBy('id', 'ASC')->first();
                    $typePeriodId = $tp ? (int) $tp->id : ($sampleArr['type_period_id'] ?? null);
                }

                $actorId = null;
                try {
                    $actorId = auth()->id() ?: DB::table('users')->orderBy('id', 'ASC')->value('id');
                } catch (\Throwable $e) {}
                $actorId = $actorId ? (int) $actorId : 1;

                $tpl = self::catalog()[$spec['slug']] ?? [];
                // Partir de los valores legacy seguros de un servicio existente (sin campos únicos/específicos)
                $baseFromSample = $sampleArr;
                foreach ([
                    'id', 'name', 'slug', 'code', 'image', 'file', 'barcode', 'qrcode',
                    'description', 'subtitle', 'badge', 'legal_framework', 'deliverables',
                    'requirements', 'process_steps', 'faqs', 'coverage', 'estimated_time',
                    'target_audience', 'price_note', 'cta_text', 'legal_updated_at',
                    'image_style', 'image_caption', 'created_at', 'updated_at', 'deleted_at',
                ] as $stripKey) {
                    unset($baseFromSample[$stripKey]);
                }

                $payload = array_merge($baseFromSample, [
                    'name' => $spec['name'],
                    'slug' => $spec['slug'],
                    'code' => 'CMI-SRV-PINT',
                    'sale_price' => 0,
                    'stock' => 1,
                    'type_service_id' => $typeServiceId,
                    'type_period_id' => $typePeriodId,
                    'image' => $spec['image'],
                    'description' => $tpl['description'] ?? '',
                    'subtitle' => $tpl['subtitle'] ?? null,
                    'badge' => $tpl['badge'] ?? null,
                    'legal_framework' => !empty($tpl['legal_framework']) ? json_encode($tpl['legal_framework'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    'deliverables' => !empty($tpl['deliverables']) ? json_encode($tpl['deliverables'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    'requirements' => !empty($tpl['requirements']) ? json_encode($tpl['requirements'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    'process_steps' => !empty($tpl['process_steps']) ? json_encode($tpl['process_steps'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    'faqs' => !empty($tpl['faqs']) ? json_encode($tpl['faqs'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    'coverage' => $tpl['coverage'] ?? null,
                    'estimated_time' => $tpl['estimated_time'] ?? null,
                    'target_audience' => $tpl['target_audience'] ?? null,
                    'price_note' => $tpl['price_note'] ?? null,
                    'cta_text' => $tpl['cta_text'] ?? null,
                    'legal_updated_at' => $tpl['legal_updated_at'] ?? date('Y-m-d'),
                    'image_style' => $tpl['image_style'] ?? 'editorial-emerald',
                    'image_caption' => $tpl['image_caption'] ?? null,
                    'accepted' => $sampleArr['accepted'] ?? 'Si',
                    'active' => 'Si',
                    'views' => 0,
                    'creator_id' => $actorId,
                ]);

                $payload = array_intersect_key($payload, $serviceColMap);

                // Completar cualquier otra columna legacy NOT NULL sin valor por defecto
                foreach ($requiredLegacy as $colName => $colMeta) {
                    if (array_key_exists($colName, $payload) && $payload[$colName] !== null) {
                        continue;
                    }
                    if (array_key_exists($colName, $sampleArr) && $sampleArr[$colName] !== null) {
                        $payload[$colName] = $sampleArr[$colName];
                        continue;
                    }
                    $dt = strtolower((string) ($colMeta->DATA_TYPE ?? ''));
                    if (in_array($colName, ['creator_id', 'editor_id', 'deleter_id', 'user_id'], true)) {
                        $payload[$colName] = $actorId;
                    } elseif (in_array($dt, ['tinyint', 'smallint', 'mediumint', 'int', 'integer', 'bigint', 'decimal', 'numeric', 'float', 'double'], true)) {
                        $payload[$colName] = 0;
                    } elseif ($dt === 'date') {
                        $payload[$colName] = date('Y-m-d');
                    } elseif (in_array($dt, ['datetime', 'timestamp'], true)) {
                        $payload[$colName] = date('Y-m-d H:i:s');
                    } else {
                        $payload[$colName] = '';
                    }
                }

                $created = new Service();
                foreach ($payload as $colKey => $colVal) {
                    $created->setAttribute($colKey, $colVal);
                }
                $created->save();
                if (isset($serviceColMap['code'])) {
                    $created->code = 'CMI-SRV-' . str_pad((string) $created->id, 4, '0', STR_PAD_LEFT);
                }
                try {
                    \App\Support\BarcodeService::generateForService($created, false);
                } catch (\Throwable $ignore) {}
                $created->save();
            }
        } catch (\Throwable $e) {
            try {
                Log::warning('ServiceLegalCatalogService::ensureBuiltinServicesExist error: ' . $e->getMessage());
            } catch (\Throwable $ignore) {}
        }
    }

    /**
     * Enriquece masivamente todos los servicios de la BD (idempotente).
     */
    public static function enrichAll(bool $overwrite = false): array
    {
        Service::ensureSchemaReady();
        self::ensureBuiltinServicesExist();
        $services = Service::withTrashed()->get();
        $updated = 0;
        foreach ($services as $srv) {
            if (self::enrichService($srv, $overwrite)) {
                $updated++;
            }
        }
        return [
            'total' => $services->count(),
            'updated' => $updated,
        ];
    }

    public static function decodeJsonArray($raw): array
    {
        if (is_array($raw)) {
            return $raw;
        }
        if (!is_string($raw) || trim($raw) === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }
}
