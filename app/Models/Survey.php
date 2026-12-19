<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function questions()
    {
        return $this->hasMany(SurveyQuestion::class);
    }

    public function responses()
    {
        return $this->hasMany(SurveyResponse::class);
    }

    /**
     * Catálogo de encuestas inmobiliarias profesionales listas para alimentar el módulo.
     */
    public static function recommendedCatalog(): array
    {
        return [
            [
                'slug' => 'satisfaccion-atencion-asesoria-inmobiliaria',
                'name' => 'Satisfacción del Cliente — Atención y Asesoría Inmobiliaria',
                'description' => '<p>Tu opinión nos impulsa a mejorar cada día. Cuéntanos cómo fue tu experiencia recibiendo asesoría de nuestro equipo comercial y administrativo en Consulta Mis Inmuebles S.A.S.</p>',
                'questions' => [
                    ['section' => '1. Experiencia de Atención', 'question' => '¿Cómo calificas la calidad general de la atención recibida?', 'type' => 'radio', 'options' => 'Excelente, Muy buena, Buena, Regular, Por mejorar', 'is_required' => true],
                    ['section' => '1. Experiencia de Atención', 'question' => '¿Por cuál canal te comunicaste principalmente con nosotros?', 'type' => 'select', 'options' => 'WhatsApp Corporativo, Sitio Web, Teléfono, Oficina Presencial en Ibagué, Redes Sociales, Recomendación', 'is_required' => true],
                    ['section' => '2. Desempeño del Asesor', 'question' => '¿Qué aspectos destacas positivamente de tu asesor inmobiliario?', 'type' => 'checkbox', 'options' => 'Rapidez en la respuesta, Claridad en la información, Puntualidad en la visita, Conocimiento jurídico y comercial, Amabilidad y respeto, Seguimiento posterior', 'is_required' => true],
                    ['section' => '2. Desempeño del Asesor', 'question' => '¿Qué tan probable es que recomiendes a Consulta Mis Inmuebles S.A.S. a un familiar o amigo?', 'type' => 'radio', 'options' => 'Definitivamente sí (10/10), Muy probable (8-9), Probable (6-7), Poco probable (1-5)', 'is_required' => true],
                    ['section' => '3. Sugerencias', 'question' => '¿Qué podemos mejorar para superar tus expectativas en una próxima oportunidad?', 'type' => 'textarea', 'options' => null, 'is_required' => false],
                ],
            ],
            [
                'slug' => 'preferencias-vivienda-arriendo-ibague-tolima',
                'name' => 'Preferencias de Vivienda en Arriendo en Ibagué y el Tolima',
                'description' => '<p>Ayúdanos a conseguir exactamente el tipo de propiedad que estás buscando en arriendo: zonas favoritas, presupuesto mensual, comodidades y tiempos de mudanza.</p>',
                'questions' => [
                    ['section' => '1. Tipo de Inmueble y Presupuesto', 'question' => '¿Qué tipo de inmueble estás buscando en arriendo?', 'type' => 'radio', 'options' => 'Apartamento en conjunto cerrado, Casa familiar, Apartaestudio, Local comercial u oficina, Bodega o lote, Casa campestre o finca', 'is_required' => true],
                    ['section' => '1. Tipo de Inmueble y Presupuesto', 'question' => '¿Cuál es tu rango de presupuesto mensual (incluyendo administración)?', 'type' => 'select', 'options' => 'Menos de $800.000, Entre $800.000 y $1.200.000, Entre $1.200.000 y $1.800.000, Entre $1.800.000 y $2.500.000, Más de $2.500.000', 'is_required' => true],
                    ['section' => '2. Zonas y Comodidades', 'question' => '¿Qué características consideras indispensables en tu próximo hogar?', 'type' => 'checkbox', 'options' => 'Parqueadero cubierto, Permite mascotas, Vigilancia 24/7, Piscina y zonas sociales, Balcón o terraza, Cercanía a centros comerciales y transporte, Estrato 3 o 4, Amoblado', 'is_required' => true],
                    ['section' => '2. Zonas y Comodidades', 'question' => '¿En qué plazo planeas mudarte?', 'type' => 'radio', 'options' => 'De inmediato (este mes), En 1 a 2 meses, En 3 a 6 meses, Solo estoy cotizando opciones', 'is_required' => true],
                    ['section' => '2. Zonas y Comodidades', 'question' => '¿En qué barrios o sectores prefieres vivir? (Opcional)', 'type' => 'text', 'options' => null, 'is_required' => false],
                ],
            ],
            [
                'slug' => 'intencion-compra-vivienda-inversion-inmobiliaria',
                'name' => 'Intención de Compra de Vivienda e Inversión Inmobiliaria',
                'description' => '<p>Conoce cómo está evolucionando el interés por comprar vivienda propia o invertir en finca raíz. Tus respuestas nos permiten estructurar mejores oportunidades de venta y financiación.</p>',
                'questions' => [
                    ['section' => '1. Objetivo de Compra', 'question' => '¿Cuál es el propósito principal de tu compra inmobiliaria?', 'type' => 'radio', 'options' => 'Vivienda propia familiar, Inversión para renta mensual, Compra de lote o proyecto campestre, Local comercial para negocio, Segunda vivienda / descanso', 'is_required' => true],
                    ['section' => '1. Objetivo de Compra', 'question' => '¿Qué modalidad de pago o financiación planeas utilizar?', 'type' => 'checkbox', 'options' => 'Recursos propios / Contado, Crédito hipotecario bancario, Leasing habitacional, Subsidio de vivienda / Caja de compensación, Cesantías y ahorros programados, Permuta parcial', 'is_required' => true],
                    ['section' => '2. Criterios de Decisión', 'question' => '¿Cuál es tu presupuesto estimado de inversión?', 'type' => 'select', 'options' => 'Hasta $180 millones, $180 a $300 millones, $300 a $500 millones, $500 a $800 millones, Más de $800 millones', 'is_required' => true],
                    ['section' => '2. Criterios de Decisión', 'question' => '¿Qué factor pesa más en tu decisión de compra?', 'type' => 'radio', 'options' => 'Ubicación y valorización del sector, Precio justo respaldado con avalúo certificado, Estado físico y acabados, Seguridad jurídica y escritura lista, Facilidades de negociación', 'is_required' => true],
                    ['section' => '2. Criterios de Decisión', 'question' => '¿Qué información adicional te gustaría recibir antes de visitar un inmueble en venta?', 'type' => 'textarea', 'options' => null, 'is_required' => false],
                ],
            ],
            [
                'slug' => 'evaluacion-servicio-avaluos-certificados-raa',
                'name' => 'Evaluación del Servicio de Avalúos Certificados (R.A.A. / A.N.A.)',
                'description' => '<p>Encuesta dirigida a clientes, propietarios, bancos y abogados que solicitan avalúos comerciales urbanos, rurales o especiales con nuestros técnicos inscritos en el R.A.A. / A.N.A.</p>',
                'questions' => [
                    ['section' => '1. Tipo y Finalidad del Avalúo', 'question' => '¿Para qué finalidad solicitaste o necesitas un avalúo certificado?', 'type' => 'select', 'options' => 'Compraventa de inmueble, Crédito hipotecario o garantía bancaria, Sucesión / Proceso jurídico o notarial, Contabilidad NIIF / Activos empresariales, Definición de canon de arrendamiento, Impuestos o reclamación catastral', 'is_required' => true],
                    ['section' => '1. Tipo y Finalidad del Avalúo', 'question' => '¿Qué tipo de bien fue o será avaluado?', 'type' => 'radio', 'options' => 'Vivienda urbana (casa / apartamento), Inmueble comercial u oficina, Lote urbano o de expansión, Finca o predio rural, Maquinaria, equipos o enseres', 'is_required' => true],
                    ['section' => '2. Calidad del Informe y Cumplimiento', 'question' => '¿Cómo calificas la claridad técnica, metodología y puntualidad en la entrega del avalúo?', 'type' => 'radio', 'options' => 'Sobresaliente, Muy satisfactoria, Satisfactoria, Aceptable, Debe mejorar', 'is_required' => true],
                    ['section' => '2. Calidad del Informe y Cumplimiento', 'question' => '¿Qué aspectos valoras más de un avalúo comercial certificado?', 'type' => 'checkbox', 'options' => 'Registro vigente R.A.A. / A.N.A., Entrega en pocos días hábiles, Soporte fotográfico y de mercado detallado, Acompañamiento para explicar el valor, Tarifas transparentes', 'is_required' => true],
                    ['section' => '2. Calidad del Informe y Cumplimiento', 'question' => 'Comentarios o sugerencias sobre nuestro servicio de avalúos:', 'type' => 'textarea', 'options' => null, 'is_required' => false],
                ],
            ],
            [
                'slug' => 'experiencia-propietarios-administracion-inmuebles',
                'name' => 'Experiencia de Propietarios — Administración y Consignación',
                'description' => '<p>Si eres propietario o estás pensando en consignar tu inmueble con Consulta Mis Inmuebles S.A.S., cuéntanos qué servicios y garantías valoras más para proteger tu patrimonio.</p>',
                'questions' => [
                    ['section' => '1. Perfil del Propietario', 'question' => '¿Cuál es tu relación actual con nuestra inmobiliaria?', 'type' => 'radio', 'options' => 'Ya tengo inmueble(s) en administración, Tengo inmueble consignado para venta, Quiero consignar mi propiedad próximamente, Estoy comparando inmobiliarias', 'is_required' => true],
                    ['section' => '1. Perfil del Propietario', 'question' => '¿Qué beneficios son más importantes al entregar tu inmueble en administración?', 'type' => 'checkbox', 'options' => 'Pago puntual del canon de arriendo, Estudio riguroso de arrendatarios y póliza, Inventario fotográfico detallado, Gestión de mantenimientos y reparaciones, Promoción con fotografía y Revista 3D, Reportes claros de recaudo', 'is_required' => true],
                    ['section' => '2. Evaluación y Expectativas', 'question' => '¿Cómo calificas la transparencia y comunicación en la gestión de tu propiedad?', 'type' => 'radio', 'options' => 'Excelente, Muy buena, Buena, Regular, No aplica todavía', 'is_required' => true],
                    ['section' => '2. Evaluación y Expectativas', 'question' => '¿Con qué frecuencia prefieres recibir reportes sobre tu inmueble?', 'type' => 'select', 'options' => 'Mensualmente por correo y WhatsApp, Cada vez que haya una novedad importante, En tiempo real desde mi cuenta web, Trimestralmente', 'is_required' => true],
                    ['section' => '2. Evaluación y Expectativas', 'question' => '¿Qué servicio adicional te gustaría que incluyéramos para propietarios?', 'type' => 'textarea', 'options' => null, 'is_required' => false],
                ],
            ],
            [
                'slug' => 'evaluacion-experiencia-digital-revistas-3d',
                'name' => 'Experiencia Digital — Sitio Web, Simuladores y Revistas 3D',
                'description' => '<p>Recientemente renovamos nuestro portal web, simuladores de crédito y lanzamos nuestras Revistas Interactivas 3D tipo flipbook. ¡Cuéntanos qué tal te parecen!</p>',
                'questions' => [
                    ['section' => '1. Usabilidad del Portal', 'question' => '¿Qué tan fácil te resultó buscar inmuebles o servicios en nuestro sitio web?', 'type' => 'radio', 'options' => 'Muy fácil e intuitivo, Fácil, Aceptable, Un poco confuso, Difícil', 'is_required' => true],
                    ['section' => '1. Usabilidad del Portal', 'question' => '¿Desde qué dispositivo nos visitas con mayor frecuencia?', 'type' => 'radio', 'options' => 'Teléfono celular (Smartphone), Computador portátil o de escritorio, Tablet', 'is_required' => true],
                    ['section' => '2. Herramientas Interactivas', 'question' => '¿Cuáles herramientas del sitio web te han resultado más útiles?', 'type' => 'checkbox', 'options' => 'Catálogos y Revistas 3D (Flipbooks), Filtros rápidos de Arriendo y Venta, Mapa interactivo de inmuebles, Simuladores de crédito y gastos notariales, Botón directo de WhatsApp, Glosario y Preguntas Frecuentes', 'is_required' => true],
                    ['section' => '2. Herramientas Interactivas', 'question' => '¿Qué nueva función te gustaría ver en consultamisinmuebles.com?', 'type' => 'textarea', 'options' => null, 'is_required' => false],
                ],
            ],
        ];
    }

    /**
     * Alimenta de forma idempotente las encuestas recomendadas sin sobrescribir ni duplicar.
     */
    public static function seedRecommended(bool $onlyIfFew = false): int
    {
        try {
            if ($onlyIfFew && self::where('active', 'Si')->count() >= 3) {
                return 0;
            }
            $created = 0;
            foreach (self::recommendedCatalog() as $item) {
                $survey = self::firstOrCreate(
                    ['slug' => $item['slug']],
                    [
                        'name' => $item['name'],
                        'description' => $item['description'],
                        'active' => 'Si',
                    ]
                );
                if ($survey->wasRecentlyCreated) {
                    $created++;
                }
                if ($survey->questions()->count() === 0) {
                    foreach ($item['questions'] as $idx => $q) {
                        SurveyQuestion::create([
                            'survey_id' => $survey->id,
                            'section' => $q['section'],
                            'question' => $q['question'],
                            'type' => $q['type'],
                            'options' => $q['options'],
                            'is_required' => (bool) $q['is_required'],
                            'order' => $idx + 1,
                        ]);
                    }
                }
            }
            $sync = \App\Services\RealEstateSurveyCatalog::syncCatalog(!$onlyIfFew);
            return $created + (int) ($sync['created'] ?? 0);
        } catch (\Throwable $e) {
            return 0;
        }
    }
}
