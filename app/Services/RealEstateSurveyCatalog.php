<?php

namespace App\Services;

use App\Models\Survey;
use App\Models\SurveyQuestion;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RealEstateSurveyCatalog
{
    public const CACHE_FLAG = 'cmi_surveys_catalog_102_v1';

    /**
     * Definición de las 102 encuestas nuevas agrupadas en 4 ejes temáticos:
     * - Inmobiliaria (26)
     * - Inmuebles (26)
     * - Avalúos (25)
     * - Propiedad Horizontal (25)
     * Total exacto: 102 encuestas nuevas.
     */
    public static function definitions102(): array
    {
        return [
            // =========================================================================
            // EJE 1: INMOBILIARIA (26 encuestas)
            // =========================================================================
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Percepción de Confianza y Transparencia en Agencias Inmobiliarias',
                'focus' => 'evaluar qué factores generan mayor confianza al contratar una agencia inmobiliaria en Colombia',
                'q1' => '¿Qué aspecto te genera mayor confianza al elegir una agencia inmobiliaria?',
                'o1' => 'Trayectoria y respaldo legal, Claridad en comisiones y tarifas, Reseñas verificadas de clientes, Oficina física y atención directa, Afiliación a Lonja / R.A.A.',
                'q2' => '¿Qué servicios adicionales esperas de una inmobiliaria moderna?',
                'o2' => 'Estudio jurídico de títulos, Revistas 3D y fotografía profesional, Pólizas de arrendamiento, Simulación de crédito hipotecario, Reportes digitales mensuales',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Evaluación de Tiempos de Respuesta y Seguimiento Comercial',
                'focus' => 'medir la rapidez y calidad de respuesta en WhatsApp, llamadas y visitas guiadas',
                'q1' => '¿En cuánto tiempo esperas recibir respuesta tras consultar por un inmueble?',
                'o1' => 'En menos de 15 minutos, En menos de 1 hora, El mismo día hábil, En 24 horas',
                'q2' => '¿Qué canal prefieres para recibir seguimiento de tu asesor inmobiliario?',
                'o2' => 'WhatsApp corporativo, Llamada telefónica, Correo electrónico, Videollamada o tour virtual, Cita presencial en oficina',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Expectativas sobre Comisiones de Corretaje en Venta de Inmuebles',
                'focus' => 'conocer la percepción sobre honorarios de corretaje y el valor agregado del acompañamiento comercial',
                'q1' => '¿Qué valoras más dentro de la comisión de corretaje en una venta inmobiliaria?',
                'o1' => 'Estrategia de marketing y portales, Filtrado de compradores reales, Negociación profesional del precio, Trámites notariales y de registro, Avalúo comercial de referencia',
                'q2' => '¿Cómo prefieres conocer el alcance del contrato de corretaje?',
                'o2' => 'Explicación presencial con el asesor, Brochure digital / Revista 3D, Contrato resumido en PDF, Videollamada informativa',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Consignación en Exclusividad vs. Consignación Abierta',
                'focus' => 'analizar qué motiva a los propietarios a consignar su inmueble en modalidad exclusiva',
                'q1' => '¿Qué beneficio te convencería de consignar tu inmueble en exclusividad?',
                'o1' => 'Mayor inversión en pauta digital, Fotografía y video profesional incluidos, Revista 3D personalizada del inmueble, Compromiso de informes quincenales, Prioridad en cartera de clientes',
                'q2' => '¿Cuál es tu principal temor al consignar con varias inmobiliarias a la vez?',
                'o2' => 'Publicación con precios distintos, Falta de control en las visitas, Desgaste atendiendo múltiples agentes, Poca dedicación comercial',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Digitalización de Contratos y Firma Electrónica Inmobiliaria',
                'focus' => 'conocer la aceptación de contratos digitales, firma electrónica y expedientes en línea',
                'q1' => '¿Estarías dispuesto a firmar tu contrato de arrendamiento o mandato de forma electrónica?',
                'o1' => 'Sí totalmente por agilidad, Sí si tiene plena validez jurídica, Prefiero firma presencial en notaría, Depende del monto del negocio',
                'q2' => '¿Qué trámites inmobiliarios te gustaría hacer 100% en línea?',
                'o2' => 'Radicación de documentos para arriendo, Firma de inventario fotográfico, Pago de canon y administración, Descarga de paz y salvos, Seguimiento de PQRSF',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Experiencia en Visitas Guiadas Presenciales y Recorridos Virtuales',
                'focus' => 'optimizar la agenda, puntualidad y calidad de las visitas a inmuebles',
                'q1' => '¿Qué modalidad prefieres para conocer inicialmente un inmueble?',
                'o1' => 'Visita presencial directa, Recorrido por video y fotos 3D primero, Videollamada guiada con el asesor, Visita en horario de fin de semana',
                'q2' => '¿Qué detalle marca la diferencia durante una visita presencial?',
                'o2' => 'Puntualidad del asesor, Conocimiento técnico del inmueble y sector, Ficha técnica o Revista 3D a la mano, Información clara de administración y servicios, Respeto por tu tiempo',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Importancia de las Pólizas y Seguros de Arrendamiento',
                'focus' => 'evaluar el nivel de conocimiento y preferencia sobre aseguradoras y fianzas de arriendo',
                'q1' => 'Como propietario, ¿qué cobertura priorizas en un seguro de arrendamiento?',
                'o1' => 'Pago puntual de canon mensual, Cubrimiento de cuotas de administración, Pago de servicios públicos dejados en mora, Asistencia jurídica y restitución, Daños al inmueble',
                'q2' => 'Como arrendatario, ¿qué proceso de estudio prefieres?',
                'o2' => 'Estudio 100% digital con respuesta en 24h, Opción sin codeudor con póliza, Estudio tradicional con codeudor finca raíz, Asesoría previa para revisar requisitos',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Efectividad de Redes Sociales y Marketing Inmobiliario Digital',
                'focus' => 'identificar los canales digitales donde los clientes descubren propiedades con mayor frecuencia',
                'q1' => '¿En qué plataforma sueles descubrir inmuebles disponibles en tu ciudad?',
                'o1' => 'Buscador de Google, Instagram y Reels, Facebook Marketplace y FanPage, WhatsApp y estados, Portales especializados',
                'q2' => '¿Qué formato de contenido inmobiliario te llama más la atención?',
                'o2' => 'Revistas interactivas 3D, Videos cortos con recorrido real, Carruseles con precio y ubicación clara, Planos y medidas exactas, Comparativas del sector',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Asesoría Jurídica Inmobiliaria y Estudio de Títulos',
                'focus' => 'medir la relevancia del acompañamiento legal en promesas de compraventa y escrituración',
                'q1' => '¿Qué trámite jurídico inmobiliario te genera más dudas o preocupación?',
                'o1' => 'Revisión del certificado de tradición y libertad, Redacción de promesa de compraventa, Levantamiento de hipotecas o embargos, Sucesiones y englobe de predios, Gastos notariales y de registro',
                'q2' => '¿Contratarías un estudio de títulos previo antes de dar arras o separar un inmueble?',
                'o2' => 'Sí siempre para evitar riesgos, Solo en inmuebles de alto valor, Si la inmobiliaria lo incluye en su gestión, Necesito más información sobre su costo',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Satisfacción con Canales de Pago y Recaudo Inmobiliario',
                'focus' => 'evaluar la comodidad de PSE, transferencias, corresponsales y recibos de caja digitales',
                'q1' => '¿Cuál medio de pago prefieres para cancelar tu canon de arriendo o servicios?',
                'o1' => 'PSE desde el sitio web, Transferencia bancaria / Bre-B, Nequi o Daviplata, Consignación en oficina o corresponsal, Tarjeta de crédito',
                'q2' => '¿Qué mejora valoras más en el proceso de facturación y recibos?',
                'o2' => 'Recordatorio automático por WhatsApp, Descarga inmediata del recibo de caja en PDF, Historial de pagos en línea, Facturación electrónica al instante',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Necesidades de Inversión Inmobiliaria para Colombianos en el Exterior',
                'focus' => 'identificar requisitos de connacionales en el extranjero que desean comprar o administrar inmuebles en Colombia',
                'q1' => 'Si resides en el exterior, ¿cuál es tu mayor reto al invertir en inmuebles en Colombia?',
                'o1' => 'Confianza en quien administra la propiedad, Trámite de poderes y escrituración a distancia, Giro de divisas y pagos internacionales, Verificar el estado físico del inmueble',
                'q2' => '¿Qué servicio sería decisivo para invertir desde el exterior?',
                'o2' => 'Videollamadas en vivo desde el inmueble, Administración integral con póliza garantizada, Reportes mensuales con fotos y recibos, Avalúo certificado antes de comprar',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Programa de Referidos y Alianzas Comerciales Inmobiliarias',
                'focus' => 'conocer el interés en recomendar propietarios o compradores a cambio de incentivos',
                'q1' => '¿Participarías en un programa de referidos inmobiliarios con comisión por cierre exitoso?',
                'o1' => 'Sí con mucho gusto, Sí si el proceso de registro es claro y formal, Tal vez según el porcentaje de incentivo, Prefiero solo referir por confianza',
                'q2' => '¿Qué tipo de contactos podrías referir con mayor facilidad?',
                'o2' => 'Propietarios que desean vender, Propietarios que buscan arrendar, Familias buscando vivienda, Empresas buscando locales o bodegas, Clientes que requieren avalúos',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Uso de Simuladores Financieros de Crédito y Gastos Notariales',
                'focus' => 'medir la utilidad de calculadoras hipotecarias, de leasing y gastos de escrituración',
                'q1' => '¿Qué simulador inmobiliario consideras más útil antes de tomar una decisión?',
                'o1' => 'Simulador de crédito hipotecario, Simulador de gastos notariales y registro, Simulador de leasing habitacional, Simulador de compra de cartera, Calculadora de rentabilidad de arriendo',
                'q2' => '¿Te gustaría recibir asesoría directa con bancos aliados después de simular tu crédito?',
                'o2' => 'Sí para tramitar preaprobación, Sí para comparar tasas de interés, Prefiero solo consultar de forma anónima, Más adelante cuando defina el inmueble',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Calidad de la Fotografía, Video y Presentación de Propiedades',
                'focus' => 'determinar cómo influye el material visual profesional en el interés por un inmueble',
                'q1' => '¿Qué elemento visual es indispensable para que te intereses en un anuncio inmobiliario?',
                'o1' => 'Fotos reales con buena iluminación natural, Plano arquitectónico con medidas, Video recorrido sin ediciones engañosas, Fotos de zonas comunes y fachada, Mapa de ubicación y sitios cercanos',
                'q2' => '¿Qué te hace descartar inmediatamente una publicación en internet?',
                'o2' => 'Pocas fotos o imágenes borrosas, No mostrar el precio real, Descripción incompleta sin área ni estrato, No indicar valor de administración',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Atención Postventa y Acompañamiento Durante el Arrendamiento',
                'focus' => 'evaluar el servicio posterior a la firma del contrato, reparaciones y renovaciones',
                'q1' => 'Una vez firmado el contrato de arriendo, ¿qué aspecto del servicio es más importante?',
                'o1' => 'Atención rápida a mantenimientos locativos, Claridad en el inventario de entrega y restitución, Notificación oportuna del incremento anual IPC, Facilidad para solicitar paz y salvos',
                'q2' => '¿Cómo calificas la importancia de un canal formal de atención al cliente (PQRSF)?',
                'o2' => 'Indispensable para respaldar al cliente, Muy útil para dejar trazabilidad, Útil como complemento de WhatsApp, Poco relevante si el asesor responde rápido',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Capacitación y Profesionalismo de los Agentes Inmobiliarios',
                'focus' => 'identificar qué competencias técnicas y humanas valoran más los clientes en un agente',
                'q1' => '¿Qué cualidad valoras más en un agente inmobiliario profesional?',
                'o1' => 'Honestidad y transparencia sobre el inmueble, Conocimiento legal (Ley 820 y Ley 675), Capacidad de negociación justa, Puntualidad y presentación, Dominio de precios de mercado',
                'q2' => '¿Consideras importante que el agente cuente con respaldo de una inmobiliaria constituida?',
                'o2' => 'Sí brinda total respaldo jurídico, Sí facilita pólizas y contratos formales, Depende de la experiencia del agente, No hace diferencia',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Ferias Inmobiliarias, Jornadas de Puertas Abiertas y Eventos',
                'focus' => 'medir el interés en eventos presenciales (Open House) y lanzamientos de proyectos',
                'q1' => '¿Asistirías a una jornada de Puertas Abiertas (Open House) en propiedades destacadas?',
                'o1' => 'Sí un sábado en la mañana, Sí un fin de semana en la tarde, Prefiero cita privada individual, Prefiero transmisión en vivo virtual',
                'q2' => '¿Qué tema te gustaría en charlas o talleres gratuitos de nuestra inmobiliaria?',
                'o2' => 'Cómo comprar vivienda con crédito y subsidio, Claves de la Ley de Arrendamientos, Cómo invertir en finca raíz en el Tolima, Derechos y deberes en Propiedad Horizontal, Cómo leer un avalúo comercial',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Gestión Inmobiliaria Corporativa para Empresas y Comercios',
                'focus' => 'entender requerimientos de empresas que buscan locales, oficinas o bodegas en expansión',
                'q1' => 'Como empresario, ¿qué servicio inmobiliario corporativo necesitas con más frecuencia?',
                'o1' => 'Búsqueda de locales comerciales estratégicos, Arriendo de oficinas listas para operar, Bodegas logísticas e industriales, Avalúos NIIF de activos empresariales, Administración de inmuebles propios',
                'q2' => '¿Qué factor define la contratación de una inmobiliaria corporativa?',
                'o2' => 'Facturación electrónica y formalidad tributaria, Rapidez para presentar opciones viables, Conocimiento de uso de suelos (POT), Capacidad de negociación a largo plazo',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Expectativas sobre Inventarios Fotográficos de Entrega y Restitución',
                'focus' => 'mejorar el proceso de documentación del estado del inmueble al inicio y final del arriendo',
                'q1' => '¿Qué formato de inventario de entrega te da mayor tranquilidad?',
                'o1' => 'Acta detallada con fotos y video fechados, Documento PDF firmado digitalmente, Revisión presencial punto por punto con el asesor, Lista verificable de llaves, medidores y acabados',
                'q2' => '¿Cuál es el conflicto más común que deseas evitar al finalizar un arriendo?',
                'o2' => 'Discusiones sobre pintura y desgaste normal, Saldos pendientes de servicios públicos, Devolución de depósitos o garantías, Daños no reportados en el inventario inicial',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Comunicación por Boletines, Alertas de Inmuebles y Noticias',
                'focus' => 'ajustar la periodicidad y temática de alertas de nuevos inmuebles y noticias del sector',
                'q1' => '¿Con qué frecuencia te gustaría recibir alertas de nuevos inmuebles o noticias?',
                'o1' => 'Una vez por semana, Cada quince días, Solo cuando haya una oferta que coincida con mi búsqueda, Una vez al mes',
                'q2' => '¿Qué contenido te interesa más recibir en nuestro boletín inmobiliario?',
                'o2' => 'Inmuebles recién rebajados de precio, Nuevos arriendos disponibles, Noticias sobre tasas hipotecarias y subsidios, Guías prácticas jurídicas y de avalúos, Revistas 3D actualizadas',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Percepción sobre Permutas Inmobiliarias y Negociación Mixta',
                'focus' => 'evaluar el interés en intercambiar propiedades o entregar inmuebles/vehículos en parte de pago',
                'q1' => '¿Estarías abierto a realizar una permuta inmobiliaria para vender o cambiar tu propiedad?',
                'o1' => 'Sí permutando por inmueble de menor valor más efectivo, Sí permutando por inmueble de mayor valor, Sí recibiendo vehículo o lote en parte de pago, No prefiero solo venta en efectivo',
                'q2' => '¿Qué requisito consideras clave para que una permuta sea segura?',
                'o2' => 'Avalúo certificado de ambos inmuebles, Estudio de títulos simultáneo, Mediación profesional de la inmobiliaria, Escrituración coordinada en la misma notaría',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Ética Inmobiliaria y Prevención de Estafas en Arriendos y Ventas',
                'focus' => 'identificar medidas de seguridad que los clientes valoran para evitar fraudes inmobiliarios',
                'q1' => '¿Qué señal te alerta de un posible fraude en anuncios inmobiliarios por internet?',
                'o1' => 'Precios exageradamente bajos frente al mercado, Solicitud de dinero por adelantado para mostrar el inmueble, Negativa a mostrar la propiedad presencialmente, Falta de respaldo de agencia o matrícula',
                'q2' => '¿Qué medida de verificación de Consulta Mis Inmuebles te brinda más seguridad?',
                'o2' => 'Validación previa del propietario y tradición, Pagos únicamente a cuentas empresariales oficiales, Identificación visible del agente responsable, Oficina física verificable en Ibagué',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Administración de Cartera y Gestión Preventiva de Arrendamientos',
                'focus' => 'medir la valoración de procesos preventivos para mantener baja morosidad en arriendos',
                'q1' => '¿Qué estrategia consideras más efectiva para garantizar pagos puntuales de arriendo?',
                'o1' => 'Estudio riguroso de capacidad de pago, Póliza de arrendamiento vigente, Recordatorios amables antes de fecha límite, Facilidad de pago en línea 24/7',
                'q2' => 'Ante una dificultad temporal de pago, ¿cómo esperas que actúe la inmobiliaria?',
                'o2' => 'Mediación oportuna y acuerdos formales, Comunicación transparente con el propietario, Activación inmediata de garantías si persiste mora, Asesoría jurídica clara',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Innovación Proptech e Inteligencia Artificial en Búsqueda de Inmuebles',
                'focus' => 'conocer qué herramientas tecnológicas prefieren los usuarios al buscar propiedad',
                'q1' => '¿Qué herramienta digital te ayuda más a encontrar tu inmueble ideal?',
                'o1' => 'Filtros instantáneos por barrio, precio y área, Mapa interactivo con ubicación y entidades cercanas, Revistas y catálogos interactivos 3D, Alertas personalizadas por WhatsApp, Comparador de inmuebles similares',
                'q2' => '¿Usarías un asistente virtual que te recomiende inmuebles según tu presupuesto y familia?',
                'o2' => 'Sí sería muy práctico, Sí combinado con atención humana posterior, Prefiero hablar directamente con un asesor, Prefiero explorar el catálogo por mi cuenta',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Fidelización de Clientes y Servicios Post-Escrituración',
                'focus' => 'identificar necesidades justo después de recibir llaves de un inmueble comprado o arrendado',
                'q1' => 'Después de comprar o arrendar un inmueble, ¿qué servicio aliado te sería más útil?',
                'o1' => 'Mudanza y transporte confiable, Remodelación, pintura y mantenimiento, Seguros de hogar y contenidos, Instalación de internet y servicios públicos, Diseño de interiores',
                'q2' => '¿Volverías a operar con nuestra inmobiliaria en una futura compra, venta o arriendo?',
                'o2' => 'Sí sin dudarlo, Muy probablemente, Depende de la oferta disponible, Aún estoy conociendo sus servicios',
            ],
            [
                'pillar' => 'Inmobiliaria',
                'name' => 'Cobertura Regional: Ibagué, Tolima y Proyectos en Otros Municipios',
                'focus' => 'detectar en qué municipios del Tolima y Colombia hay mayor demanda de servicios inmobiliarios',
                'q1' => '¿En qué municipio o zona del Tolima te interesa buscar o consignar inmuebles?',
                'o1' => 'Ibagué urbano, Ibagué campestre (Totumo, Calambeo, Aparco), Melgar / Carmen de Apicalá / Ricaurte, Espinal / Chicoral, Mariquita / Honda / Líbano, Otra ciudad de Colombia',
                'q2' => '¿Qué tipo de gestión inmobiliaria buscas con más frecuencia fuera de Ibagué?',
                'o2' => 'Compra de fincas o lotes recreativos, Arriendo vacacional o por temporadas, Avalúos comerciales rurales y urbanos, Venta de casas o apartamentos',
            ],

            // =========================================================================
            // EJE 2: INMUEBLES (26 encuestas)
            // =========================================================================
            [
                'pillar' => 'Inmuebles',
                'name' => 'Vivienda Nueva (Sobre Planos) vs. Vivienda Usada en Colombia',
                'focus' => 'comparar las preferencias de compradores entre proyectos sobre planos e inmuebles usados',
                'q1' => 'Al momento de comprar vivienda, ¿qué opción prefieres actualmente?',
                'o1' => 'Vivienda usada lista para habitar, Vivienda nueva para entrega inmediata, Proyecto sobre planos para pagar cuota inicial, Lote para construir a mi gusto',
                'q2' => '¿Qué ventaja valoras más en una vivienda usada frente a una nueva?',
                'o2' => 'Mayor metraje por el mismo precio, Acabados completos y listos, Ubicación en sectores consolidados, Entrega inmediata sin esperas',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Demanda de Vivienda VIS y No VIS con Subsidios de Vivienda',
                'focus' => 'conocer las barreras y oportunidades de familias que buscan aplicar subsidios de caja o gobierno',
                'q1' => '¿En qué segmento de vivienda te encuentras buscando actualmente?',
                'o1' => 'Vivienda de Interés Prioritario (VIP), Vivienda de Interés Social (VIS), Vivienda No VIS rango medio, Vivienda de alto perfil / campestre',
                'q2' => '¿Con qué apoyos planeas completar la cuota inicial de tu vivienda?',
                'o2' => 'Subsidio de Caja de Compensación, Cesantías acumuladas, Ahorro programado, Subsidio concurrente o municipal, Recursos propios familiares',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Preferencias en Apartamentos: Piso, Vista, Balcón y Distribución',
                'focus' => 'entender qué características arquitectónicas priorizan quienes buscan apartamento',
                'q1' => '¿Qué característica interior es decisiva al elegir un apartamento?',
                'o1' => 'Balcón amplio con buena vista, Cocina integral abierta estilo americano, Zona de ropas independiente y ventilada, Estudio o espacio para teletrabajo, Habitación principal con vestier y baño',
                'q2' => '¿En qué altura de piso prefieres vivir dentro de una torre residencial?',
                'o2' => 'Pisos bajos (1 a 3), Pisos intermedios (4 a 8), Pisos altos con vista panorámica (9+), Indiferente si cuenta con ascensor',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Tendencias en Casas Campestres, Condominios y Parcelaciones',
                'focus' => 'identificar el perfil y expectativas de quienes buscan vida campestre cerca de la ciudad',
                'q1' => '¿Qué te motiva principalmente a buscar una casa campestre o lote en condominio?',
                'o1' => 'Tranquilidad y contacto con la naturaleza, Espacios amplios para familia y mascotas, Clima agradable y descanso de fin de semana, Alta valorización del sector, Privacidad y seguridad',
                'q2' => '¿Qué infraestructura consideras indispensable en un condominio campestre?',
                'o2' => 'Vías internas pavimentadas, Acueducto y energía confiables, Internet de fibra óptica, Portería y vigilancia 24/7, Piscina, senderos y zonas deportivas',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Demanda de Apartaestudios para Estudiantes y Profesionales Jóvenes',
                'focus' => 'conocer requisitos clave en vivienda compacta cerca de universidades y zonas empresariales',
                'q1' => '¿Qué factor es más importante al arrendar un apartaestudio?',
                'o1' => 'Cercanía a universidad o trabajo, Canon accesible con servicios o admon incluidos, Seguridad del sector y edificio, Buena conectividad de transporte, Opción amoblada',
                'q2' => '¿Qué área consideras ideal para un apartaestudio cómodo?',
                'o2' => 'Entre 25 y 35 m², Entre 36 y 45 m², Más de 45 m² con alcoba independiente, Lo importante es la distribución',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Mercado de Inmuebles Amoblados y Rentas de Corta o Mediana Estancia',
                'focus' => 'analizar la demanda de propiedades amobladas para ejecutivos, contratistas y viajeros',
                'q1' => '¿Por cuánto tiempo sueles necesitar un inmueble amoblado?',
                'o1' => 'Por días o semanas, De 1 a 3 meses, De 3 a 6 meses, Contrato anual renovable',
                'q2' => '¿Qué dotación es imprescindible en un apartamento amoblado?',
                'o2' => 'Wi-Fi de alta velocidad y escritorio, Cocina totalmente equipada y lavadora, Aire acondicionado o ventilación, Ropa de cama y Smart TV, Parqueadero incluido',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Búsqueda de Locales Comerciales para Emprendimientos y Marcas',
                'focus' => 'evaluar variables críticas como flujo peatonal, vitrina, uso de suelo y parqueadero',
                'q1' => '¿Cuál es el criterio número uno al elegir un local comercial?',
                'o1' => 'Alto flujo peatonal y visibilidad en esquina, Uso de suelo compatible con la actividad, Parqueadero para clientes, Precio competitivo del metro cuadrado, Ubicación en centro comercial o corredor vial',
                'q2' => '¿Para qué tipo de negocio buscas o proyectas un local comercial?',
                'o2' => 'Gastronomía / Café / Restaurante, Comercio minorista / Boutique, Salud / Odontología / Estética, Servicios profesionales o tecnología, Droguería / Minimercado',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Oficinas, Consultorios y Espacios de Trabajo Híbrido',
                'focus' => 'identificar qué buscan profesionales independientes y pymes en espacios de oficina',
                'q1' => '¿Qué tipo de espacio laboral se adapta mejor a tu empresa o profesión hoy?',
                'o1' => 'Oficina privada tradicional, Consultorio médico o jurídico en edificio especializado, Casa adaptada a oficina comercial, Espacio flexible / coworking',
                'q2' => '¿Qué características priorizas en un edificio de oficinas?',
                'o2' => 'Recepción y control de acceso, Parqueadero para visitantes, Ascensor y accesibilidad, Sala de juntas comunal, Cercanía a bancos y notarías',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Bodegas Industriales, Logística y Espacios de Almacenamiento',
                'focus' => 'conocer especificaciones técnicas requeridas en inmuebles industriales y logísticos',
                'q1' => '¿Qué especificación técnica es obligatoria en una bodega para tu operación?',
                'o1' => 'Altura libre superior a 6 metros, Energía trifásica de alta capacidad, Acceso para tractomula y muelle de carga, Piso reforzado de alta resistencia, Zona de oficinas administrativas integrada',
                'q2' => '¿Qué área de bodega necesitas con mayor probabilidad?',
                'o2' => 'Menos de 200 m², Entre 200 y 500 m², Entre 500 y 1.000 m², Más de 1.000 m²',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Inversión en Lotes Urbanos, Suburbanos y Tierras de Expansión',
                'focus' => 'analizar el apetito inversionista en lotes para construcción o valorización',
                'q1' => '¿Con qué objetivo comprarías un lote actualmente?',
                'o1' => 'Construir mi casa propia, Guardar capital y aprovechar valorización, Desarrollar proyecto de vivienda o locales, Uso recreativo / finca pequeña',
                'q2' => '¿Qué verificación técnica exiges antes de comprar un lote?',
                'o2' => 'Disponibilidad real de servicios públicos, Norma urbana y uso de suelo (POT), Topografía y estudio de suelos, Linderos claros y matrícula independiente',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Fincas Productivas, Agrícolas y Predios Rurales en el Tolima',
                'focus' => 'conocer qué buscan los compradores de fincas ganaderas, cafeteras o de recreo',
                'q1' => '¿Qué uso principal le darías a una finca o predio rural?',
                'o1' => 'Recreo familiar y turismo rural, Producción agrícola (café, aguacate, frutales), Ganadería o piscicultura, Proyecto de glamping o ecoturismo',
                'q2' => '¿Qué recurso pesa más en el valor de una finca?',
                'o2' => 'Fuentes hídricas propias (nacimientos o quebradas), Estado de la vía de acceso vehicular, Casa principal e infraestructura lista, Cercanía a casco urbano',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Inmuebles Pet-Friendly: Vivienda Apta para Familias con Mascotas',
                'focus' => 'medir la importancia de aceptar mascotas en arriendos y áreas diseñadas para ellas',
                'q1' => '¿Qué tan determinante es que un inmueble en arriendo acepte mascotas?',
                'o1' => 'Totalmente indispensable, Muy importante, Poco relevante, No tengo mascotas',
                'q2' => '¿Qué amenidades pet-friendly valoras más en una vivienda o conjunto?',
                'o2' => 'Parque o zona exclusiva para mascotas, Patio, terraza o balcón seguro, Cercanía a veterinarias y parques públicos, Reglamento claro y respetuoso en copropiedad',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Sostenibilidad, Energía Solar y Eficiencia Hídrica en Vivienda',
                'focus' => 'evaluar cuánto valoran los compradores e inquilinos la construcción sostenible',
                'q1' => '¿Pagarías un poco más por un inmueble que reduzca tus facturas de energía y agua?',
                'o1' => 'Sí definitivamente por ahorro mensual, Sí hasta un 5% adicional, Solo si la inversión se recupera rápido, No es mi prioridad principal',
                'q2' => '¿Qué característica ecológica prefieres en una vivienda?',
                'o2' => 'Iluminación y ventilación natural cruzada, Paneles solares o calentador solar, Griferías ahorradoras y recolección de aguas lluvias, Iluminación LED y sensores en zonas comunes',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Espacios para Teletrabajo y Conectividad en el Hogar',
                'focus' => 'entender cómo el trabajo remoto influye en la selección de vivienda hoy',
                'q1' => '¿El teletrabajo influye en las características del inmueble que buscas?',
                'o1' => 'Sí necesito una habitación o estudio cerrado, Sí requiero al menos un espacio cómodo para escritorio, Parcialmente, No trabajo desde casa',
                'q2' => '¿Qué aspecto de conectividad verificas antes de mudarte?',
                'o2' => 'Cobertura de fibra óptica en el edificio/barrio, Buena señal celular en todas las habitaciones, Aislamiento acústico frente al ruido exterior, Buena luz natural para videollamadas',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Vivienda Accesible para Adultos Mayores y Movilidad Reducida',
                'focus' => 'identificar requerimientos de accesibilidad, rampas, ascensores y primeros pisos',
                'q1' => 'Al buscar vivienda para adultos mayores, ¿qué característica es prioritaria?',
                'o1' => 'Primer piso sin gradas o edificio con ascensor amplio, Baños con barras de apoyo y pisos antideslizantes, Cercanía a clínicas, droguerías y parques planos, Entorno tranquilo con vigilancia 24h',
                'q2' => '¿Qué tan fácil consideras encontrar viviendas adaptadas en la oferta actual?',
                'o2' => 'Fácil hay buenas opciones, Moderado requiere mucha búsqueda, Difícil casi todas tienen escaleras, No he buscado aún',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Remodelación de Inmuebles Usados para Aumentar Valor Comercial',
                'focus' => 'conocer qué remodelaciones generan mayor atractivo al vender o arrendar rápido',
                'q1' => 'Al ver un inmueble usado, ¿qué espacio remodelado influye más en tu decisión?',
                'o1' => 'Cocina moderna e integral, Baños con divisiones en vidrio y enchapes nuevos, Pisos en porcelanato o madera laminada, Pintura impecable e iluminación LED, Closets y carpintería renovada',
                'q2' => '¿Preferirías comprar un inmueble para remodelar a menor precio o uno ya remodelado?',
                'o2' => 'Ya remodelado listo para habitar, Para remodelar a mi gusto si tiene buen descuento, Depende de la ubicación y estructura',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Seguridad Residencial y Entorno del Barrio al Elegir Vivienda',
                'focus' => 'medir qué factores de seguridad física y del sector determinan la elección de un inmueble',
                'q1' => '¿Qué elemento de seguridad valoras más en tu vivienda?',
                'o1' => 'Portería y vigilancia privada 24/7, Circuito cerrado de cámaras (CCTV), Puerta de seguridad y citofonía inteligente, Iluminación y buen ambiente vecinal en la cuadra',
                'q2' => '¿Qué servicio cercano al barrio revisas primero en el mapa?',
                'o2' => 'Supermercados y comercio diario, Rutas de transporte público, Colegios y universidades, Hospitales o centros médicos, Parques y zonas deportivas',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Importancia de los Parqueaderos y Cuartos Útiles (Depósitos)',
                'focus' => 'evaluar la necesidad de garajes privados, parqueadero de moto y depósitos',
                'q1' => '¿Qué solución de parqueadero necesitas en tu inmueble?',
                'o1' => '1 parqueadero cubierto privado para carro, 2 parqueaderos privados, Parqueadero para moto o bicicleta, Parqueadero comunal es suficiente, No necesito parqueadero',
                'q2' => '¿Qué tanto valoras que el apartamento incluya depósito o cuarto útil?',
                'o2' => 'Muchísimo es casi indispensable, Muy útil para guardar equipaje y herramientas, Agradable pero no decisivo, No lo necesito',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Rentabilidad de Comprar Inmuebles para Arrendar (Inversión Patrimonial)',
                'focus' => 'analizar expectativas de retorno mensual y valorización de inversionistas en finca raíz',
                'q1' => 'Si compras para arrendar, ¿qué tipo de inmueble prefieres por rentabilidad?',
                'o1' => 'Apartamento de 2 o 3 alcobas en conjunto, Apartaestudio de alta rotación, Local comercial en zona activa, Casa bifamiliar con dos rentas, Bodega o consultorio',
                'q2' => '¿Qué indicador evalúas primero en una inversión inmobiliaria?',
                'o2' => 'Porcentaje de renta mensual sobre el valor, Facilidad y velocidad para arrendarlo, Proyección de valorización a 5 años, Bajo costo de administración e impuestos',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Domótica, Cerraduras Inteligentes y Tecnología en Viviendas Modernas',
                'focus' => 'medir el interés en automatización de luces, seguridad inteligente y cerraduras digitales',
                'q1' => '¿Qué tecnología doméstica te gustaría encontrar instalada en un inmueble?',
                'o1' => 'Cerradura digital con huella o clave, Cámaras Wi-Fi y sensores de movimiento, Control inteligente de iluminación y cortinas, Citofonía conectada al celular, Cargador para vehículo eléctrico',
                'q2' => '¿Consideras que la domótica aumenta el valor percibido de un inmueble?',
                'o2' => 'Sí notablemente, Sí especialmente en inmuebles de renta corta o estrato alto, Poco prefiero funcionalidad tradicional',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Mantenimiento Preventivo de Viviendas y Reducción de Humedades',
                'focus' => 'identificar problemas físicos más temidos por compradores e inquilinos al inspeccionar un inmueble',
                'q1' => '¿Qué aspecto técnico revisas con más cuidado al inspeccionar un inmueble?',
                'o1' => 'Ausencia de humedades y goteras en techos/muros, Presión de agua y estado de tuberías, Instalaciones eléctricas y gas domiciliario, Estado de pisos, ventanas y carpintería, Grietas estructurales',
                'q2' => '¿Valorarías contar con una inspección técnica previa antes de cerrar la compra?',
                'o2' => 'Sí daría total tranquilidad, Sí en inmuebles con más de 10 años, Solo si detecto señales visibles',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Inmuebles con Doble Propósito: Vivienda + Local Comercial',
                'focus' => 'conocer la demanda de casas rentables con local en primer piso y apartamentos arriba',
                'q1' => '¿Te interesaría adquirir una casa con local comercial y apartamentos independientes?',
                'o1' => 'Sí para generar varias rentas mensuales, Sí para vivir y tener mi propio negocio, Solo si tiene matrículas o medidores independientes, No prefiero uso estrictamente residencial',
                'q2' => '¿Qué atributo es vital en un inmueble de renta mixta?',
                'o2' => 'Servicios públicos con contadores independientes, Uso de suelo comercial aprobado, Buen frente sobre vía principal, Entradas totalmente separadas',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Impacto del Estrato Socioeconómico y Costo de Servicios Públicos',
                'focus' => 'evaluar cómo inciden el estrato, el impuesto predial y los servicios en la elección de vivienda',
                'q1' => '¿En qué estrato socioeconómico buscas inmueble preferiblemente?',
                'o1' => 'Estrato 2, Estrato 3, Estrato 4, Estrato 5 o 6, Indiferente según ubicación y precio',
                'q2' => '¿Cuánto influye el costo mensual de servicios públicos y administración en tu decisión?',
                'o2' => 'Es un factor decisivo en mi presupuesto, Influye bastante junto con el canon, Es secundario frente a la ubicación',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Inmuebles Turísticos y Segunda Vivienda en Zonas Cálidas del Tolima',
                'focus' => 'analizar la demanda de casas quintas y apartamentos vacacionales en Melgar, Carmen de Apicalá y Girardot',
                'q1' => 'Si compraras una segunda vivienda vacacional, ¿qué característica no puede faltar?',
                'o1' => 'Piscina privada o de conjunto, Zona BBQ y kiosco amplio, Aire acondicionado en todas las alcobas, Seguridad 24/7 para dejarla sola sin preocupación, Potencial para alquilarla cuando no la use',
                'q2' => '¿A qué distancia máxima de tu ciudad principal prefieres tu casa de descanso?',
                'o2' => 'Menos de 45 minutos, Entre 1 y 2 horas, Entre 2 y 3 horas, No importa la distancia si tiene buen clima',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Confort Térmico, Iluminación Natural y Orientación Solar de la Vivienda',
                'focus' => 'conocer cuánto influye el sol de la mañana/tarde y la ventilación en la compra o arriendo',
                'q1' => '¿Qué orientación solar prefieres para tu apartamento o casa?',
                'o1' => 'Sol de la mañana (más fresco en la tarde), Sol de la tarde, Ventilación cruzada con sombra, No suelo fijarme en la orientación',
                'q2' => '¿Qué elemento de confort climático valoras más?',
                'o2' => 'Ventanas amplias con buena brisa, Altura generosa de techos, Balcón o terraza sombreada, Instalación lista para aire acondicionado',
            ],
            [
                'pillar' => 'Inmuebles',
                'name' => 'Requisitos de Arrendamiento y Alternativas de Garantía para Inquilinos',
                'focus' => 'explorar cómo facilitar el acceso a vivienda en arriendo manteniendo la seguridad del propietario',
                'q1' => '¿Cuál es el mayor obstáculo que has encontrado al tramitar un arriendo?',
                'o1' => 'Conseguir codeudor con finca raíz, Demora en la aprobación del estudio, Requisitos para trabajadores independientes, Costo inicial de estudio y contrato',
                'q2' => '¿Qué alternativa de garantía preferirías como arrendatario?',
                'o2' => 'Póliza digital sin codeudor (con ingresos demostrables), Codeudor solvente por ingresos sin finca raíz, CDT o depósito de garantía bancario, Codeudor tradicional con finca raíz',
            ],

            // =========================================================================
            // EJE 3: AVALÚOS (25 encuestas)
            // =========================================================================
            [
                'pillar' => 'Avalúos',
                'name' => 'Conocimiento del Registro Abierto de Avaluadores (R.A.A. — Ley 1673)',
                'focus' => 'medir cuánto conocen los usuarios la obligación legal de contratar avaluadores inscritos en el R.A.A.',
                'q1' => '¿Sabías que en Colombia un avalúo formal solo tiene validez legal si lo firma un avaluador inscrito en el R.A.A.?',
                'o1' => 'Sí lo sabía y siempre lo verifico, Había escuchado algo pero no lo verificaba, No lo sabía, Es la primera vez que necesito un avalúo',
                'q2' => '¿Cómo verificas la idoneidad de un avaluador profesional?',
                'o2' => 'Certificado vigente del R.A.A. / A.N.A., Pertenencia a Lonja o empresa reconocida, Experiencia en la categoría del bien, Recomendación de abogado, banco o inmobiliaria',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúos Comerciales Urbanos para Compraventa de Vivienda',
                'focus' => 'evaluar la utilidad del avalúo previo para fijar precios reales de venta y negociar con respaldo',
                'q1' => 'Antes de vender o comprar una vivienda, ¿realizarías un avalúo comercial certificado?',
                'o1' => 'Sí para vender a precio justo y rápido, Sí para no pagar de más como comprador, Solo si el banco lo exige, Prefiero estimar comparando anuncios',
                'q2' => '¿Qué apartado del informe de avalúo urbano consultas con mayor atención?',
                'o2' => 'Valor comercial final y valor por m², Comparables de mercado del sector, Descripción de áreas y acabados, Análisis normativo y estado jurídico, Registro fotográfico',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúos Rurales: Fincas, Cultivos, Aguas y Construcciones Agrarias',
                'focus' => 'identificar necesidades específicas en la valoración técnica de predios rurales y agropecuarios',
                'q1' => '¿Qué componente de un predio rural requiere valoración más especializada?',
                'o1' => 'Calidad agrológica del suelo y pendientes, Cultivos permanentes y bosques, Disponibilidad de aguas y concesiones, Vías de acceso y construcciones rurales',
                'q2' => '¿Con qué finalidad sueles requerir un avalúo rural?',
                'o2' => 'Compraventa de finca, Crédito agropecuario (Finagro / Banco Agrario), Sucesión o partición familiar, Servidumbre o negociación estatal',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúos para Créditos Hipotecarios y Leasing Habitacional',
                'focus' => 'conocer la experiencia con avalúos bancarios y tiempos de aprobación de desembolso',
                'q1' => 'En un proceso de crédito hipotecario, ¿qué aspecto del avalúo te preocupa más?',
                'o1' => 'Que el valor del avalúo cubra el precio pactado, Tiempo de visita y entrega del informe, Observaciones jurídicas o de área sin licenciar, Costo del trámite',
                'q2' => '¿Te gustaría una pre-valoración antes de pagar el avalúo del banco?',
                'o2' => 'Sí para evitar sorpresas en la compra, Sí especialmente en inmuebles antiguos o ampliados, No con el del banco es suficiente',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúos bajo Normas Internacionales de Información Financiera (NIIF)',
                'focus' => 'atender requerimientos de empresas y contadores para valoración razonable de activos fijos',
                'q1' => '¿Qué tipo de activos requiere valorar tu empresa bajo estándares NIIF?',
                'o1' => 'Terrenos y edificaciones (NIC 16), Propiedades de inversión (NIC 40), Maquinaria, planta y equipo, Vehículos y mobiliario corporativo, Activos intangibles',
                'q2' => '¿Con qué periodicidad actualiza tu empresa los avalúos contables?',
                'o2' => 'Cada año al cierre fiscal, Cada 2 a 3 años según política contable, Cuando hay cambios relevantes de mercado, Aún no hemos realizado actualización NIIF',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúos para Sucesiones, Divorcios y Procesos Judiciales o Notariales',
                'focus' => 'evaluar criterios de imparcialidad y rigor técnico en avalúos para repartición de bienes',
                'q1' => 'En una sucesión o liquidación de bienes, ¿qué valoras más del avaluador?',
                'o1' => 'Total imparcialidad y objetividad, Sustento metodológico defendible ante juez o notario, Claridad para explicar el valor a las partes, Entrega ágil del dictamen',
                'q2' => '¿Qué acompañamiento adicional necesitas en avalúos judiciales?',
                'o2' => 'Sustentación técnica o aclaración del dictamen, Valoración simultánea de varios inmuebles, Determinación de frutos civiles (cánones), Coordinación con el abogado del proceso',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúo Catastral vs. Avalúo Comercial y Reclamaciones Catastrales',
                'focus' => 'medir inquietudes de propietarios frente al catastro multipropósito e impuesto predial',
                'q1' => '¿Has notado diferencias importantes entre el avalúo catastral y el valor comercial real de tu predio?',
                'o1' => 'Sí el avalúo catastral quedó muy por encima del valor real, Sí el catastral está muy por debajo, Están razonablemente alineados, No he revisado mi avalúo catastral',
                'q2' => '¿Solicitarías un avalúo comercial certificado para sustentar una revisión catastral?',
                'o2' => 'Sí para solicitar revisión formal del predial, Sí si un técnico evalúa primero la viabilidad, Necesito asesoría sobre cómo funciona este trámite',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Determinación Técnica de Canon de Arrendamiento (Avalúo de Renta)',
                'focus' => 'conocer el interés en avalúos de renta para locales comerciales, bodegas y viviendas',
                'q1' => '¿Cuándo consideras necesario un avalúo técnico de canon de arrendamiento?',
                'o1' => 'Al fijar el primer arriendo de un local o bodega, Al renegociar contratos comerciales antiguos, Cuando hay desacuerdo entre propietario e inquilino, Para rentar inmuebles especiales o campestres',
                'q2' => '¿Qué información esperas en un estudio de renta comercial?',
                'o2' => 'Comparativo de cánones reales del corredor, Rentabilidad estimada anual del inmueble, Rango mínimo, óptimo y máximo de negociación, Recomendación de condiciones contractuales',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúo de Maquinaria Fija, Equipos Industriales y Mobiliario',
                'focus' => 'evaluar la demanda de valoración técnica de activos productivos y equipos especiales',
                'q1' => '¿Para qué proceso requiere tu empresa valorar maquinaria o equipos?',
                'o1' => 'Contabilidad NIIF y estados financieros, Garantía bancaria o leasing, Compra o venta de negocio en marcha, Aseguramiento industrial, Liquidación societaria',
                'q2' => '¿Qué factor técnico consideras más crítico al avaluar maquinaria?',
                'o2' => 'Vida útil remanente y estado operativo, Obsolescencia tecnológica, Costo de reposición a nuevo, Historial de mantenimiento',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúo de Inmuebles Comerciales, Hoteles y Estaciones de Servicio',
                'focus' => 'entender la valoración de propiedades generadoras de renta mediante flujos de caja descontados',
                'q1' => 'Al valorar un inmueble comercial grande o de renta, ¿qué método consideras más certero?',
                'o1' => 'Capitalización de rentas / flujos de caja, Comparación de mercado con inmuebles similares, Costo de reposición depreciado, Combinación de varios métodos técnicos',
                'q2' => '¿Qué tipo de inmueble comercial te interesa valorar?',
                'o2' => 'Edificio o centro comercial, Hotel o glamping turístico, Local o bodega comercial, Clínica, colegio o edificio institucional',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúo de Lotes de Desarrollo Urbano (Método Residual)',
                'focus' => 'evaluar necesidades de constructoras e inversionistas en valoración según norma urbanística (POT)',
                'q1' => '¿Qué variable urbanística pesa más en el avalúo de un lote para construcción?',
                'o1' => 'Índice de construcción y altura permitida (POT), Cesiones obligatorias y afectaciones viales, Disponibilidad de acueducto y alcantarillado, Velocidad de ventas y precios de la zona',
                'q2' => '¿Solicitarías un avalúo por método residual antes de comprar un lote para proyecto?',
                'o2' => 'Sí es indispensable para la factibilidad, Sí como segunda opinión técnica, Solo para proyectos de mediana o gran escala',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúos para Seguros de Copropiedades y Valor de Reconstrucción',
                'focus' => 'medir la necesidad de valorar áreas comunes para cumplir la póliza obligatoria de Ley 675',
                'q1' => '¿Tu edificio o conjunto cuenta con avalúo actualizado de valor de reconstrucción para la póliza obligatoria?',
                'o1' => 'Sí actualizado hace menos de 2 años, Sí pero tiene más de 3 años, No sabemos con qué valor está asegurado, Necesitamos cotizar este avalúo',
                'q2' => '¿Qué riesgo buscas evitar con un avalúo correcto de reconstrucción en PH?',
                'o2' => 'Infraseguro en caso de sismo o incendio, Sobrepago innecesario en la prima del seguro, Incumplimiento legal de la Ley 675 de 2001',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúos de Servidumbres, Daño Emergente y Lucro Cesante',
                'focus' => 'explorar requerimientos técnicos en valoración de afectaciones por obras de infraestructura',
                'q1' => '¿En qué situación has requerido o requerirías un avalúo de indemnización o servidumbre?',
                'o1' => 'Paso de redes eléctricas, acueducto o gasoducto, Ampliación vial o expropiación, Afectación por obra vecina o daño estructural, Cálculo de lucro cesante por paralización',
                'q2' => '¿Qué es lo más importante en un dictamen de daño o servidumbre?',
                'o2' => 'Soporte normativo y matemático irrefutable, Acompañamiento del perito en audiencias, Inspección exhaustiva con registro fotográfico, Rapidez en la entrega',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúos de Vehículos, Flotas Empresariales y Equipos de Transporte',
                'focus' => 'evaluar demanda de valoración certificada de vehículos particulares, pesados y maquinaria amarilla',
                'q1' => '¿Qué tipo de vehículo o equipo necesitas avaluar?',
                'o1' => 'Maquinaria amarilla / construcción, Flota de camiones o transporte, Automóviles o camionetas corporativas, Vehículos especiales o agrícolas',
                'q2' => '¿Cuál es la finalidad principal de este avalúo?',
                'o2' => 'Actualización contable NIIF, Venta de activos o subasta, Garantía prendaria o crédito, Proceso jurídico o aseguramiento',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúo de Enseres, Inventarios y Activos de Oficina',
                'focus' => 'conocer necesidades de valoración de mobiliario, equipos de cómputo y enseres comerciales',
                'q1' => '¿Cuándo requieres un avalúo de muebles, enseres y equipos de oficina?',
                'o1' => 'Cierre contable o auditoría empresarial, Venta de negocio con dotación incluida, Liquidación o fusión de empresa, Respaldo para póliza de contenidos',
                'q2' => '¿Qué presentación prefieres para el informe de enseres?',
                'o2' => 'Informe técnico PDF + tabla detallada en Excel, Inventario fotográfico por oficina o zona, Resumen ejecutivo para junta directiva',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Claridad, Diseño y Comprensión de los Informes de Avalúo',
                'focus' => 'mejorar la legibilidad, gráficos y resumen ejecutivo de nuestros informes técnicos de avalúo',
                'q1' => '¿Cómo calificas generalmente la facilidad para entender un informe de avalúo comercial?',
                'o1' => 'Muy claro y fácil de leer, Comprensible pero muy técnico, Complejo requiere explicación verbal, Aún no he leído un informe completo',
                'q2' => '¿Qué elemento te gustaría encontrar siempre al inicio del informe?',
                'o2' => 'Hoja de resumen ejecutivo con el valor destacado, Mapa de ubicación y comparables, Explicación sencilla de la metodología usada, Código QR de verificación de autenticidad',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Tiempos de Entrega y Urgencia en Servicios de Avalúos Certificados',
                'focus' => 'ajustar nuestros tiempos de inspección y entrega según las necesidades reales del mercado',
                'q1' => '¿En qué plazo necesitas normalmente la entrega de un avalúo urbano estándar?',
                'o1' => 'Servicio prioritario (24 a 48 horas), Entre 3 y 4 días hábiles, Hasta 5 días hábiles, Sin afán mientras sea muy detallado',
                'q2' => '¿Qué canal prefieres para recibir el informe final del avalúo?',
                'o2' => 'PDF firmado digitalmente por correo y WhatsApp, Documento impreso encuadernado en oficina, Ambos (digital + físico original)',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúos de Inmuebles en Remate Judicial y Oportunidades de Subasta',
                'focus' => 'medir la utilidad de una valoración técnica previa antes de participar en remates judiciales',
                'q1' => 'Si participaras en un remate judicial inmobiliario, ¿solicitarías un avalúo independiente previo?',
                'o1' => 'Sí para conocer el techo real de puja, Sí para estimar costos de adecuación y saneamiento, Solo en inmuebles comerciales o de alto valor, No participo en remates',
                'q2' => '¿Qué riesgo te preocupa más en inmuebles de remate?',
                'o2' => 'Estado físico interno desconocido, Deudas ocultas de administración o predial, Valor comercial real inferior al esperado, Tiempo de entrega material',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúo de Obras de Infraestructura, Mejoras y Construcciones Inconclusas',
                'focus' => 'identificar necesidades al valorar edificaciones en obra gris o mejoras realizadas por terceros',
                'q1' => '¿En qué caso necesitas valorar una obra inconclusa o mejoras locativas?',
                'o1' => 'Liquidación de contrato de obra o sociedad, Reconocimiento de mejoras en un predio, Avance de obra para desembolso bancario, Venta de inmueble en obra gris',
                'q2' => '¿Qué soporte esperas en el avalúo de avance de obra?',
                'o2' => 'Porcentaje real de ejecución por capítulos, Costo estimado para culminar la obra, Valor comercial actual vs. valor proyectado terminado',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Valoración de Bienes Especiales, Intangibles y Establecimientos de Comercio',
                'focus' => 'conocer el interés en valorar prima comercial, marcas, clientela y negocios en marcha',
                'q1' => '¿Has necesitado valorar un establecimiento de comercio en marcha (Good Will / prima)?',
                'o1' => 'Sí para vender o comprar un negocio, Sí para entrada o salida de socios, Lo planeo a futuro, No he requerido este tipo de valoración',
                'q2' => '¿Qué variable consideras clave al valorar un negocio en marcha?',
                'o2' => 'Flujo de caja e ingresos históricos comprobables, Ubicación y contrato de arrendamiento, Marca, clientela y posicionamiento, Inventarios y activos físicos',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Actualización de Avalúos para Efectos Tributarios y Declaración Patrimonial',
                'focus' => 'medir el interés en avalúos para planificación tributaria, ganancia ocasional y patrimonio',
                'q1' => '¿Conoces el impacto del valor fiscal vs. valor comercial al vender un inmueble (ganancia ocasional)?',
                'o1' => 'Sí y planifico con contador y avaluador, Tengo nociones básicas, No conocía ese impacto tributario',
                'q2' => '¿Qué servicio combinado te resultaría más útil antes de vender tu inmueble?',
                'o2' => 'Avalúo comercial + simulación de gastos notariales e impuestos, Solo avalúo comercial certificado, Asesoría integral con la inmobiliaria',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Uso de Drones, Fotogrametría y Tecnología SIG en Avalúos Modernos',
                'focus' => 'evaluar la percepción sobre herramientas tecnológicas de medición en avalúos urbanos y rurales',
                'q1' => '¿Consideras que el uso de drones, mapas georreferenciados y datos SIG mejora la precisión de un avalúo?',
                'o1' => 'Sí aporta evidencia visual y técnica superior, Sí especialmente en fincas y lotes grandes, Es un buen complemento al trabajo de campo',
                'q2' => '¿Qué evidencia tecnológica te gustaría ver incluida en un avalúo rural o de lote?',
                'o2' => 'Plano satelital con linderos aproximados, Fotografías aéreas del entorno y accesos, Mapa de entidades y polos de desarrollo cercanos',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Avalúos de Inmuebles con Valor Patrimonial o Conservación Histórica',
                'focus' => 'explorar retos en la valoración de casas antiguas, centros históricos y predios de conservación',
                'q1' => '¿Qué dificultad principal observas al comercializar o valorar un inmueble de conservación?',
                'o1' => 'Restricciones para demoler o modificar fachada, Costos especiales de mantenimiento y restauración, Escasez de inmuebles comparables en la zona, Desconocimiento de incentivos tributarios',
                'q2' => '¿Qué uso actual consideras más viable para inmuebles patrimoniales?',
                'o2' => 'Hotel boutique o restaurante cultural, Oficinas institucionales o culturales, Vivienda restaurada de alto perfil',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Percepción sobre Tarifas y Cotización Transparente de Avalúos',
                'focus' => 'entender cómo prefieren los clientes cotizar el servicio de avalúos según tipo de bien',
                'q1' => '¿Qué información esperas recibir al solicitar una cotización de avalúo?',
                'o1' => 'Valor total exacto sin costos ocultos, Tiempo garantizado de entrega, Requisitos y documentos necesarios, Certificación R.A.A. del avaluador asignado',
                'q2' => '¿Qué te motiva a elegir una empresa avaluadora sobre otra?',
                'o2' => 'Respaldo y certificación R.A.A. / A.N.A. en 13 categorías, Rapidez y atención personalizada, Experiencia local en Ibagué y el Tolima, Relación calidad-precio',
            ],
            [
                'pillar' => 'Avalúos',
                'name' => 'Vigencia de un Avalúo Comercial y Cuándo Conviene Actualizarlo',
                'focus' => 'medir la conciencia sobre la vigencia anual del avalúo en mercados dinámicos',
                'q1' => '¿Cada cuánto consideras recomendable actualizar el avalúo comercial de una propiedad en venta o inversión?',
                'o1' => 'Cada año (vigencia estándar de mercado), Cada 2 años, Cuando hay obras importantes cerca del sector, Solo al momento exacto de negociar',
                'q2' => '¿Sientes que publicar un inmueble con el distintivo "Avalúo Vigente" acelera su venta?',
                'o2' => 'Sí genera mucha confianza al comprador, Sí reduce regateos sin fundamento, Ayuda junto con buenas fotos y precio justo',
            ],

            // =========================================================================
            // EJE 4: PROPIEDAD HORIZONTAL (25 encuestas)
            // =========================================================================
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Conocimiento y Aplicación de la Ley 675 de 2001 en Copropiedades',
                'focus' => 'medir qué tanto conocen propietarios y residentes sus derechos y deberes en Propiedad Horizontal',
                'q1' => '¿Qué tan familiarizado estás con la Ley 675 de 2001 de Propiedad Horizontal?',
                'o1' => 'La conozco bien y la consulto, Conozco los aspectos básicos, La conozco muy poco, No la conozco pero me gustaría aprender',
                'q2' => '¿Qué tema de la Ley 675 genera más dudas en tu edificio o conjunto?',
                'o2' => 'Quórum y mayorías en asambleas, Cobro de cuotas e intereses de mora, Derechos de arrendatarios vs. propietarios, Facultades del consejo y administrador, Sanciones por convivencia',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Participación y Efectividad en Asambleas Generales de Copropietarios',
                'focus' => 'evaluar cómo mejorar la asistencia, agilidad y transparencia en las asambleas anuales',
                'q1' => '¿Qué modalidad de asamblea de copropietarios prefieres actualmente?',
                'o1' => 'Mixta (presencial y virtual simultánea), 100% presencial en salón social, 100% virtual por plataforma con voto electrónico, Delegar poder a un representante',
                'q2' => '¿Cuál es el mayor problema que observas en las asambleas de PH?',
                'o2' => 'Duración excesiva y falta de orden del día, Baja asistencia y falta de quórum, Discusiones poco constructivas, Falta de información financiera enviada previamente',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Transparencia en Cuotas de Administración y Presupuesto Anual',
                'focus' => 'conocer la percepción de los copropietarios sobre el manejo y destino de la cuota de administración',
                'q1' => '¿Consideras que la cuota de administración que pagas se refleja en el estado del conjunto?',
                'o1' => 'Sí totalmente justificada, En su mayoría sí, Parcialmente hay aspectos por mejorar, No considero que falte gestión',
                'q2' => '¿Cómo prefieres recibir los informes financieros de tu copropiedad?',
                'o2' => 'Resumen mensual ejecutivo por correo o WhatsApp, Plataforma web con facturas y balances, Cartelera física y asamblea anual, Informe auditado por revisor fiscal',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Manual de Convivencia y Resolución Pacífica de Conflictos en PH',
                'focus' => 'identificar las situaciones de convivencia más frecuentes y el rol del Comité de Convivencia',
                'q1' => '¿Cuál es la situación de convivencia más frecuente en conjuntos y edificios?',
                'o1' => 'Ruido excesivo y fiestas a deshoras, Manejo inadecuado de mascotas en zonas comunes, Uso indebido de parqueaderos de visitantes, Manejo de basuras y reciclaje, Remodelaciones fuera de horario',
                'q2' => '¿Qué mecanismo prefieres para resolver un conflicto entre vecinos?',
                'o2' => 'Diálogo respetuoso mediado por el Comité de Convivencia, Llamado de atención formal de la administración, Reglas claras y campañas educativas preventivas, Multas establecidas conforme a la ley',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Gestión y Desempeño del Administrador de Propiedad Horizontal',
                'focus' => 'evaluar las cualidades más valoradas en un administrador profesional de edificios y conjuntos',
                'q1' => '¿Qué competencia valoras más en el administrador de una copropiedad?',
                'o1' => 'Transparencia financiera y rendición de cuentas, Capacidad de respuesta ante daños y emergencias, Trato imparcial y liderazgo en convivencia, Conocimiento legal y de contratación, Gestión oportuna de cartera',
                'q2' => '¿Prefieres un administrador persona natural o una firma administradora especializada?',
                'o2' => 'Firma especializada con equipo contable y jurídico, Persona natural con amplia experiencia y dedicación, Indiferente mientras cumpla metas y auditorías',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Rol y Compromiso del Consejo de Administración en Copropiedades',
                'focus' => 'analizar la relación entre el Consejo de Administración, el administrador y los residentes',
                'q1' => '¿Cómo percibes la gestión del Consejo de Administración en los conjuntos donde has vivido?',
                'o1' => 'Activa y comprometida con la valorización, Cumple lo básico, Poco comunicativa con los residentes, Suele extralimitarse o generar conflictos',
                'q2' => '¿Estarías dispuesto a postularte al Consejo de Administración de tu copropiedad?',
                'o2' => 'Sí para aportar mejoras y transparencia, Tal vez si hay un buen equipo de trabajo, No por falta de tiempo, Prefiero participar solo en asambleas',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Uso, Reserva y Mantenimiento de Zonas Comunes (Piscina, Salón, Gimnasio)',
                'focus' => 'conocer qué zonas comunes se aprovechan más y cómo optimizar su mantenimiento',
                'q1' => '¿Qué zona común utilizas o valoras más en un conjunto residencial?',
                'o1' => 'Piscina y zonas húmedas, Gimnasio dotado, Salón social y zona BBQ, Parque infantil y zonas verdes, Canchas deportivas o coworking',
                'q2' => '¿Cómo prefieres reservar el salón social o zona BBQ?',
                'o2' => 'Aplicación o formulario web con calendario, WhatsApp con la administración, Planilla presencial en portería u oficina',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Seguridad Privada, Portería y Control de Acceso en Propiedad Horizontal',
                'focus' => 'medir la satisfacción con empresas de vigilancia, citofonía y control de visitantes y domicilios',
                'q1' => '¿Qué aspecto de la seguridad en conjuntos residenciales requiere mayor mejora?',
                'o1' => 'Control ágil y seguro de visitantes y domiciliarios, Mantenimiento de cámaras y cercas eléctricas, Capacitación y amabilidad del personal de portería, Control vehicular y tags de ingreso',
                'q2' => '¿Apoyarías el uso de códigos QR temporales para autorizar ingreso de visitantes?',
                'o2' => 'Sí agiliza y mejora el registro de seguridad, Sí como complemento a la citofonía tradicional, Prefiero autorización telefónica en portería',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Tenencia Responsable de Mascotas en Edificios y Conjuntos',
                'focus' => 'promover reglas equilibradas para la convivencia armónica entre vecinos con y sin mascotas',
                'q1' => '¿Qué norma consideras fundamental para mascotas en zonas comunes?',
                'o1' => 'Recolección obligatoria de desechos con dispensadores, Uso permanente de correa en pasillos y jardines, Respeto de áreas restringidas (piscina / parque infantil), Censo de mascotas y vacunación al día',
                'q2' => '¿Consideras que las copropiedades deben habilitar una zona pet-friendly dedicada?',
                'o2' => 'Sí mejora enormemente la convivencia, Sí siempre que tenga mantenimiento diario, Depende del espacio disponible del conjunto',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Regulación de Rentas Cortas y Plataformas Turísticas (Airbnb) en PH',
                'focus' => 'conocer la postura de copropietarios frente a viviendas turísticas en conjuntos residenciales',
                'q1' => '¿Cuál es tu postura frente al alquiler por días (vivienda turística) en conjuntos residenciales?',
                'o1' => 'Debe permitirse si está regulado en el reglamento y paga recargo, Solo si cumple Registro Nacional de Turismo (RNT) y control de huéspedes, No debe permitirse en conjuntos estrictamente residenciales, Indiferente si no afecta la tranquilidad',
                'q2' => '¿Qué medida de control exigirías si se permiten rentas cortas en tu edificio?',
                'o2' => 'Registro obligatorio de huéspedes antes de llegar, Póliza de responsabilidad civil y depósito, Cumplimiento estricto del manual de convivencia, Aprobación expresa en el reglamento de PH',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Administración de Parqueaderos Comunales y de Visitantes',
                'focus' => 'identificar soluciones justas para sorteos, asignación y tarifas de parqueaderos en PH',
                'q1' => 'En conjuntos con parqueaderos comunales, ¿qué método de asignación te parece más justo?',
                'o1' => 'Sorteo periódico transparente (semestral o anual), Asignación con tarifa mensual regulada para fondo común, Prioridad a residentes con movilidad reducida y adultos mayores, Turnos por lista de espera verificable',
                'q2' => '¿Cuál es la mayor molestia respecto a los parqueaderos de visitantes?',
                'o2' => 'Residentes que los ocupan de forma permanente, Falta de control de tiempo límite, Escasez de cupos en fines de semana, Invasión de zonas de circulación',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Manejo de Cartera Morosa y Acuerdos de Pago en Copropiedades',
                'focus' => 'evaluar estrategias justas y efectivas para reducir la morosidad de cuotas de administración',
                'q1' => '¿Qué medida consideras más efectiva para mantener sana la cartera de una copropiedad?',
                'o1' => 'Descuento por pronto pago en los primeros días del mes, Recordatorios digitales y pago fácil por PSE, Acuerdos de pago formales antes de cobro jurídico, Cobro prejurídico oportuno según reglamento',
                'q2' => '¿Cómo impacta la morosidad alta en tu conjunto?',
                'o2' => 'Retrasa mantenimientos de fachadas y equipos, Obliga a aprobar cuotas extraordinarias, Deteriora la valorización de los apartamentos, Genera tensión en las asambleas',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Fondo de Imprevistos y Cuotas Extraordinarias en Propiedad Horizontal',
                'focus' => 'evaluar el nivel de comprensión sobre el ahorro obligatorio del Fondo de Imprevistos (Ley 675)',
                'q1' => '¿Conoces si tu copropiedad cumple con el recaudo del Fondo de Imprevistos obligatorio?',
                'o1' => 'Sí y se maneja en cuenta independiente, Sí pero desconozco su saldo actual, No estoy seguro, No se está recaudando adecuadamente',
                'q2' => '¿Qué destino apruebas con mayor facilidad para una cuota extraordinaria?',
                'o2' => 'Impermeabilización de cubiertas y fachadas, Modernización o reparación de ascensores y motobombas, Mejoras en seguridad perimetral y CCTV, Remodelación de zonas sociales',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Mantenimiento de Fachadas, Cubiertas e Impermeabilización en PH',
                'focus' => 'medir la importancia del mantenimiento preventivo para evitar filtraciones y desvalorización',
                'q1' => '¿Qué prioridad das al mantenimiento periódico de fachadas y techos comunales?',
                'o1' => 'Máxima prioridad porque protege la estructura y valor del inmueble, Alta prioridad si ya existen humedades, Media frente a otros gastos operativos',
                'q2' => '¿Qué garantía exiges al contratar obras de mantenimiento en tu conjunto?',
                'o2' => 'Tres cotizaciones comparables y pólizas de cumplimiento, Interventoría técnica independiente, Cronograma claro y seguridad en alturas, Garantía escrita sobre impermeabilización',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Operación y Certificación Anual de Ascensores y Equipos Comunes',
                'focus' => 'conocer la percepción sobre seguridad de ascensores, plantas eléctricas y bombas hidráulicas',
                'q1' => '¿Tu edificio cuenta con mantenimiento mensual y certificación vigente de ascensores?',
                'o1' => 'Sí con certificado visible y mantenimiento puntual, Tiene mantenimiento pero falla con frecuencia, No tiene ascensor, Desconozco si está certificado',
                'q2' => '¿Qué equipo común genera mayor impacto cuando falla en una copropiedad?',
                'o2' => 'Bombas de agua potable / presión hidráulica, Ascensores, Planta eléctrica de emergencia, Puertas vehiculares automatizadas',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Gestión Ambiental, Reciclaje y Cuartos de Residuos en Conjuntos',
                'focus' => 'evaluar hábitos de separación en la fuente y orden en shut de basuras',
                'q1' => '¿Cómo calificas la gestión de basuras y reciclaje en tu conjunto residencial?',
                'o1' => 'Excelente con separación por colores y cuarto limpio, Aceptable pero falta cultura vecinal, Deficiente presenta malos olores o desorden, No existe programa de reciclaje',
                'q2' => '¿Qué iniciativa ambiental apoyarías en tu copropiedad?',
                'o2' => 'Alianza con recicladores de oficio certificados, Punto de recolección de aceite usado y pilas, Compostaje de residuos orgánicos en zonas verdes, Campañas educativas en carteleras y WhatsApp',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Normas para Remodelaciones Internas y Mudanzas en Propiedad Horizontal',
                'focus' => 'recoger opiniones sobre horarios, depósitos de garantía y control de escombros en PH',
                'q1' => '¿Qué regla consideras esencial cuando un vecino realiza remodelaciones internas?',
                'o1' => 'Cumplimiento estricto de horarios permitidos, Retiro diario de escombros sin dañar ascensores ni pasillos, Registro previo de contratistas en portería, Depósito reembolsable por posibles daños en zonas comunes',
                'q2' => '¿Qué horario te parece adecuado para mudanzas y trasteos?',
                'o2' => 'Lunes a sábado en jornada diurna (8am a 5pm), Lunes a viernes y sábados hasta mediodía, Con aviso previo mínimo de 48 horas a administración',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Revisoría Fiscal y Auditoría Contable en Propiedad Horizontal',
                'focus' => 'medir la importancia del control contable independiente en edificios comerciales, mixtos y residenciales',
                'q1' => '¿Qué valoras más del informe del Revisor Fiscal o Contador en la asamblea?',
                'o1' => 'Verificación real de bancos, caja y conciliaciones, Revisión de contratos con proveedores, Alerta temprana sobre riesgos tributarios o laborales, Lenguaje claro comprensible para todos los propietarios',
                'q2' => '¿Consideras necesario tener Revisor Fiscal incluso en conjuntos residenciales donde es voluntario?',
                'o2' => 'Sí brinda máxima transparencia y confianza, Solo si el presupuesto del conjunto es alto, Basta con un buen contador y un consejo diligente',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Comunicación Digital y Apps de Gestión para Residentes de PH',
                'focus' => 'identificar qué herramientas digitales mejoran la comunicación entre administración y vecinos',
                'q1' => '¿Por qué medio prefieres recibir circulares y avisos de la administración?',
                'o1' => 'Grupo informativo o canal oficial de WhatsApp, Correo electrónico institucional, Aplicación móvil de la copropiedad, Carteleras físicas en ascensores y portería',
                'q2' => '¿Qué función valoras más en una app o portal de Propiedad Horizontal?',
                'o2' => 'Descarga de cuenta de cobro y pago PSE, Reporte de daños con foto, Reserva de zonas comunes, Autorización de ingreso de visitantes, Consulta de actas y reglamento',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Seguridad Laboral (SG-SST) y Cumplimiento Legal de Proveedores en PH',
                'focus' => 'medir la conciencia sobre responsabilidad solidaria de la copropiedad frente a contratistas',
                'q1' => '¿Sabías que una copropiedad puede ser sancionada si no cumple con el SG-SST y aportes de contratistas?',
                'o1' => 'Sí y exigimos cumplimiento en mi conjunto, Tenía una idea general, No conocía ese riesgo legal',
                'q2' => '¿Qué control consideras obligatorio antes de iniciar un trabajo de mantenimiento en tu conjunto?',
                'o2' => 'Planilla de seguridad social (ARL/EPS) vigente, Certificado de trabajo seguro en alturas si aplica, Contrato escrito con pólizas, Supervisión de la administración',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Póliza Obligatoria de Áreas Comunes y Gestión de Siniestros en PH',
                'focus' => 'conocer inquietudes sobre seguros contra terremoto, incendio y responsabilidad civil en copropiedades',
                'q1' => '¿Conoces qué cubre exactamente la póliza de áreas comunes de tu conjunto?',
                'o1' => 'Sí conozco coberturas y deducibles, Solo sé que existe por ley, No conozco qué cubre ni con qué aseguradora está',
                'q2' => '¿Qué cobertura complementaria te gustaría que incluyera el seguro de la copropiedad?',
                'o2' => 'Responsabilidad civil extracontractual (daños a terceros), Daño a maquinaria (ascensores y bombas), Manejo global / infidelidad financiera, Responsabilidad de directores y administradores (D&O)',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Entrega de Zonas Comunes por Parte de Constructoras a la Copropiedad',
                'focus' => 'identificar los retos más frecuentes cuando una constructora entrega edificios nuevos',
                'q1' => 'En un conjunto nuevo, ¿cuál es el reto más crítico durante la entrega de zonas comunes?',
                'o1' => 'Verificar que las obras coincidan con los planos y licencias, Corregir humedades y postventas antes de firmar recibo, Recibir manuales y garantías de equipos, Definir el presupuesto real definitivo',
                'q2' => '¿Apoyarías contratar una auditoría técnica especializada para recibir zonas comunes de la constructora?',
                'o2' => 'Sí protege la inversión de todos los propietarios, Sí dividiendo el costo entre copropietarios, Solo si se detectan fallas visibles',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Convivencia y Gestión en Copropiedades de Uso Mixto (Comercial + Residencial)',
                'focus' => 'evaluar el equilibrio entre locales en primer piso y apartamentos residenciales en edificios mixtos',
                'q1' => '¿Cuál es el mayor reto en un edificio de uso mixto (locales y viviendas)?',
                'o1' => 'Control de olores, ruido y horarios de locales, Separación justa de coeficientes y gastos comunes, Manejo de carga, descarga y basuras comerciales, Seguridad de accesos independientes',
                'q2' => '¿Qué beneficio valoras más de vivir en una copropiedad de uso mixto bien administrada?',
                'o2' => 'Comodidad de tener comercio y servicios a la mano, Mayor valorización y liquidez del inmueble, Aporte de los locales al sostenimiento del edificio',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Preparación ante Emergencias, Evacuación y Brigadas en Copropiedades',
                'focus' => 'medir el nivel de preparación de edificios y conjuntos frente a sismos e incendios',
                'q1' => '¿Conoces el plan de emergencias y punto de encuentro de tu edificio o conjunto?',
                'o1' => 'Sí y participamos en simulacros, Conozco el punto de encuentro pero no el plan, No existe o nunca nos lo han socializado',
                'q2' => '¿Qué equipamiento de emergencias consideras prioritario revisar anualmente?',
                'o2' => 'Extintores y red contra incendios, Botiquín y camilla en portería, Señalización e iluminación de emergencia en escaleras, Capacitación a porteros y brigadistas voluntarios',
            ],
            [
                'pillar' => 'Propiedad Horizontal',
                'name' => 'Actualización del Reglamento de Propiedad Horizontal y Reformas Estatutarias',
                'focus' => 'conocer necesidades de modernización de reglamentos antiguos frente a nuevas realidades urbanas',
                'q1' => '¿Qué tema debería actualizarse en los reglamentos de Propiedad Horizontal antiguos?',
                'o1' => 'Regulación de rentas cortas y plataformas digitales, Instalaciones para carga de vehículos eléctricos, Asambleas virtuales y voto electrónico, Normas modernas de mascotas y teletrabajo, Escala clara de sanciones y debido proceso',
                'q2' => '¿Buscarías asesoría jurídica especializada para reformar el reglamento de tu edificio?',
                'o2' => 'Sí para asegurar plena validez en notaría y registro, Sí previa socialización con el consejo y asamblea, Solo si es estrictamente necesario',
            ],
        ];
    }

    /**
     * Corrige la encuesta de prueba [sdsdsds] (si existe) y alimenta las 102 encuestas nuevas
     * de forma rápida (transacción + inserción masiva) y 100% idempotente.
     */
    public static function syncCatalog(bool $force = false): array
    {
        $result = ['edited_sdsdsds' => false, 'created' => 0, 'total' => 0];

        try {
            if (!$force && Cache::get(self::CACHE_FLAG)) {
                // Comprobación ultrarrápida: si ya está sincronizado y no existe sdsdsds, salir al instante
                $hasTestRow = Survey::where('name', 'like', '%sdsdsds%')
                    ->orWhere('slug', 'like', '%sdsdsds%')
                    ->exists();
                if (!$hasTestRow && Survey::count() >= 102) {
                    $result['total'] = Survey::count();
                    return $result;
                }
            }

            DB::transaction(function () use (&$result) {
                $now = now();

                // 1. Editar la encuesta de prueba "sdsdsds" / "[sdsdsds]" si existe
                $testSurveys = Survey::where('name', 'like', '%sdsdsds%')
                    ->orWhere('slug', 'like', '%sdsdsds%')
                    ->get();

                foreach ($testSurveys as $idx => $testSurvey) {
                    $baseSlug = 'diagnostico-general-mercado-inmobiliario-ibague-tolima';
                    $targetSlug = $idx === 0 ? $baseSlug : ($baseSlug . '-' . ($idx + 1));
                    if (Survey::where('slug', $targetSlug)->where('id', '!=', $testSurvey->id)->exists()) {
                        $targetSlug .= '-' . $testSurvey->id;
                    }

                    $testSurvey->update([
                        'name' => 'Diagnóstico General del Mercado Inmobiliario en Ibagué y el Tolima',
                        'slug' => $targetSlug,
                        'description' => '<p><strong>Eje temático: Inmobiliaria · Inmuebles · Avalúos · Propiedad Horizontal.</strong> Ayúdanos a construir el panorama actual del sector inmobiliario en Ibagué y el Tolima compartiendo tus planes de arriendo, compra, venta o valoración patrimonial.</p>',
                        'active' => 'Si',
                    ]);
                    $result['edited_sdsdsds'] = true;

                    // Reemplazar preguntas de prueba o vacías por 5 preguntas reales bien estructuradas
                    $existingQs = $testSurvey->questions()->get();
                    $isGarbage = $existingQs->isEmpty() || $existingQs->every(function ($q) {
                        $txt = trim(strip_tags((string) $q->question));
                        return mb_strlen($txt, 'UTF-8') < 14 || stripos($txt, 'sds') !== false || stripos($txt, 'asdf') !== false;
                    });

                    if ($isGarbage) {
                        $testSurvey->questions()->delete();
                        SurveyQuestion::insert([
                            [
                                'survey_id' => $testSurvey->id,
                                'section' => '1. Panorama Actual',
                                'question' => '¿Cuál es tu principal interés inmobiliario durante los próximos 12 meses?',
                                'type' => 'radio',
                                'options' => 'Arrendar vivienda o local, Comprar inmueble propio, Vender o consignar mi propiedad, Solicitar avalúo certificado R.A.A., Asesoría en Propiedad Horizontal',
                                'is_required' => true,
                                'order' => 1,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ],
                            [
                                'survey_id' => $testSurvey->id,
                                'section' => '1. Panorama Actual',
                                'question' => '¿Cómo percibes la evolución de precios y oportunidades inmobiliarias en Ibagué y el Tolima?',
                                'type' => 'select',
                                'options' => 'Excelente momento para invertir, Mercado estable con buenas oportunidades, Precios en aumento moderado, Prefiero esperar mejores tasas de interés',
                                'is_required' => true,
                                'order' => 2,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ],
                            [
                                'survey_id' => $testSurvey->id,
                                'section' => '2. Prioridades y Expectativas',
                                'question' => '¿Qué servicios de Consulta Mis Inmuebles S.A.S. consideras más valiosos para ti?',
                                'type' => 'checkbox',
                                'options' => 'Catálogos y Revistas 3D, Administración de arriendos con póliza, Corretaje de ventas, Avalúos certificados R.A.A. / A.N.A., Asesoría jurídica y notarial, Simuladores de crédito',
                                'is_required' => true,
                                'order' => 3,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ],
                            [
                                'survey_id' => $testSurvey->id,
                                'section' => '2. Prioridades y Expectativas',
                                'question' => '¿En qué ciudad o sector del Tolima te gustaría ver más oferta inmobiliaria?',
                                'type' => 'text',
                                'options' => null,
                                'is_required' => false,
                                'order' => 4,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ],
                            [
                                'survey_id' => $testSurvey->id,
                                'section' => '2. Prioridades y Expectativas',
                                'question' => 'Déjanos tus comentarios o sugerencias para mejorar el mercado inmobiliario local:',
                                'type' => 'textarea',
                                'options' => null,
                                'is_required' => false,
                                'order' => 5,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ],
                        ]);
                    }
                }

                // 2. Alimentar las 102 encuestas especializadas (Inmobiliaria, Inmuebles, Avalúos, Propiedad Horizontal)
                $existingSlugs = Survey::pluck('id', 'slug')->toArray();
                $surveyIdsWithQuestions = SurveyQuestion::select('survey_id')->distinct()->pluck('survey_id')->flip()->toArray();
                $questionBatch = [];

                foreach (self::definitions102() as $def) {
                    $pillar = $def['pillar'];
                    $slug = Str::slug($def['name']);
                    $desc = '<p><strong>Eje temático: ' . e($pillar) . '.</strong> Encuesta oficial de Consulta Mis Inmuebles S.A.S. orientada a ' . e($def['focus']) . '. Tus respuestas son confidenciales y nos ayudan a mejorar continuamente.</p>';

                    if (isset($existingSlugs[$slug])) {
                        $surveyId = (int) $existingSlugs[$slug];
                    } else {
                        $survey = Survey::create([
                            'name' => $def['name'],
                            'slug' => $slug,
                            'description' => $desc,
                            'active' => 'Si',
                        ]);
                        $surveyId = (int) $survey->id;
                        $existingSlugs[$slug] = $surveyId;
                        $result['created']++;
                    }

                    if (!isset($surveyIdsWithQuestions[$surveyId])) {
                        $questionBatch[] = [
                            'survey_id' => $surveyId,
                            'section' => '1. Diagnóstico · ' . $pillar,
                            'question' => $def['q1'],
                            'type' => 'radio',
                            'options' => $def['o1'],
                            'is_required' => true,
                            'order' => 1,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                        $questionBatch[] = [
                            'survey_id' => $surveyId,
                            'section' => '1. Diagnóstico · ' . $pillar,
                            'question' => $def['q2'],
                            'type' => 'checkbox',
                            'options' => $def['o2'],
                            'is_required' => true,
                            'order' => 2,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                        $questionBatch[] = [
                            'survey_id' => $surveyId,
                            'section' => '2. Perfil y Valoración',
                            'question' => '¿Cuál es tu relación principal con el tema de ' . mb_strtolower($pillar, 'UTF-8') . '?',
                            'type' => 'select',
                            'options' => 'Propietario de inmueble, Arrendatario o residente, Comprador o inversionista, Administrador / Consejo de PH, Constructor o profesional del sector, Interesado general',
                            'is_required' => true,
                            'order' => 3,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                        $questionBatch[] = [
                            'survey_id' => $surveyId,
                            'section' => '2. Perfil y Valoración',
                            'question' => '¿Qué tan importante consideras contar con asesoría profesional certificada en este tema?',
                            'type' => 'radio',
                            'options' => 'Indispensable, Muy importante, Moderadamente importante, Poco relevante',
                            'is_required' => true,
                            'order' => 4,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                        $questionBatch[] = [
                            'survey_id' => $surveyId,
                            'section' => '2. Perfil y Valoración',
                            'question' => '¿Qué sugerencia, experiencia o necesidad específica deseas compartirnos sobre "' . $def['name'] . '"? (Opcional)',
                            'type' => 'textarea',
                            'options' => null,
                            'is_required' => false,
                            'order' => 5,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                        $surveyIdsWithQuestions[$surveyId] = true;
                    }
                }

                // Inserción masiva en lotes de 200 preguntas para máxima velocidad
                foreach (array_chunk($questionBatch, 200) as $chunk) {
                    SurveyQuestion::insert($chunk);
                }
            });

            $result['total'] = Survey::count();
            Cache::put(self::CACHE_FLAG, true, 86400);
        } catch (\Throwable $e) {
            // No bloquear la página si ocurre un fallo transitorio de conexión
        }

        return $result;
    }
}
