<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FaqLargeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faqs = [
            // Mortgages & Financing
            [
                'question' => '¿Cuál es la diferencia entre un crédito en UVR y uno en Pesos en 2026?',
                'answer' => '<p>El crédito en Pesos tiene una cuota fija durante toda la vigencia del préstamo, mientras que en UVR la cuota varía según la inflación. Para 2026, con una inflación controlada, el UVR permite mayor capacidad de endeudamiento inicial, pero el crédito en Pesos sigue siendo la opción más segura a largo plazo.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Cuánto es el porcentaje mínimo de cuota inicial que exigen los bancos este año?',
                'answer' => '<p>Por ley, para vivienda NO VIS, los bancos prestan hasta el 70% del valor, por lo que requieres el 30% de cuota inicial. Para vivienda VIS y opciones de Leasing Habitacional, algunas entidades están financiando hasta el 80% e incluso el 90% en proyectos específicos.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Es buen momento para comprar cartera hipotecaria en 2026?',
                'answer' => '<p>Sí. Dado que las tasas han bajado frente al periodo 2023-2024, si adquiriste tu crédito con tasas superiores al 15% E.A., es un excelente momento para solicitar a otro banco que compre tu deuda con tasas actuales (alrededor del 10%-12% E.A.).</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué es el Leasing Habitacional y cuáles son sus ventajas?',
                'answer' => '<p>Es un contrato de arrendamiento con opción de compra. Sus ventajas en 2026 incluyen menor tasa de interés, financiación de hasta el 85% del valor del inmueble y beneficios tributarios ya que el activo permanece a nombre del banco hasta ejercer la opción de compra.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Puedo sumar mis ingresos con un familiar para solicitar un crédito hipotecario?',
                'answer' => '<p>Sí, la mayoría de los bancos en Colombia permiten sumar ingresos familiares (esposos, padres, hijos e incluso hermanos) para aumentar la capacidad de endeudamiento y acceder a un mejor monto de préstamo.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Cómo afecta mi historial crediticio (Datacrédito) la compra de vivienda?',
                'answer' => '<p>Un buen puntaje (score) te asegura no solo la aprobación del crédito, sino el acceso a las tasas más competitivas. En 2026, los bancos utilizan sistemas de IA para evaluar el riesgo, y un score por encima de 750 puntos abre puertas a tasas preferenciales.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué son los abonos a capital y cuándo es mejor hacerlos?',
                'answer' => '<p>Son pagos extra que haces a tu crédito. Es mejor hacerlos en los primeros años del préstamo, ya que es cuando más intereses se pagan (sistema de amortización). Puedes elegir si deseas reducir el tiempo del crédito o el valor de la cuota mensual.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Puedo usar mis cesantías para la cuota inicial de un apartamento?',
                'answer' => '<p>Sí, la ley colombiana permite el retiro parcial o total de las cesantías exclusivamente para compra de vivienda, liberación de hipoteca, mejoras locativas o pago de impuestos del inmueble.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Cuánto tiempo demora la aprobación de un crédito hipotecario en promedio?',
                'answer' => '<p>En 2026, gracias a la digitalización bancaria, una pre-aprobación toma minutos. Sin embargo, el proceso completo (estudio de títulos, avalúo y escrituración) demora entre 30 y 45 días hábiles.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Cuáles son los seguros obligatorios al tomar un crédito hipotecario?',
                'answer' => '<p>Por ley en Colombia, todo crédito hipotecario debe contar con dos seguros obligatorios: Seguro de Vida (cubre la deuda si falleces) y Seguro de Incendio y Terremoto (protege la propiedad).</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            
            // Subsidies & Government
            [
                'question' => '¿Qué son las viviendas VIS y VIP en 2026?',
                'answer' => '<p>La Vivienda de Interés Prioritario (VIP) tiene un tope de 90 SMMLV, y la Vivienda de Interés Social (VIS) tiene un tope de 135 SMMLV o 150 SMMLV en aglomeraciones urbanas. Estos topes se calculan con base en el salario mínimo del año de escrituración.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Cómo funciona la concurrencia de subsidios?',
                'answer' => '<p>La concurrencia permite unir el subsidio de la Caja de Compensación Familiar y el subsidio de Mi Casa Ya. En 2026, esto puede sumar hasta 50 SMMLV para familias con ingresos inferiores a 2 salarios mínimos, facilitando enormemente el cierre financiero.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Puedo vender mi vivienda VIS si la compré con subsidios?',
                'answer' => '<p>Sí, la normativa actual permite vender una vivienda VIS antes de los 10 años sin tener que restituir el subsidio, siempre y cuando se demuestren causales de fuerza mayor o se realice el debido proceso ante el MinVivienda.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Los colombianos en el exterior pueden acceder a Mi Casa Ya?',
                'answer' => '<p>No directamente para Mi Casa Ya, ya que requiere habitar la vivienda y cumplir requisitos de Sisbén en el territorio. Sin embargo, pueden acceder a programas específicos para migrantes y usar remesas para créditos desde el exterior.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué es la cobertura a la tasa de interés (Frech)?',
                'answer' => '<p>Es un beneficio donde el Gobierno asume entre 4 y 5 puntos porcentuales de la tasa de interés de tu crédito hipotecario durante los primeros 7 años, disminuyendo el valor de tu cuota mensual.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Se puede acceder a subsidios para vivienda usada?',
                'answer' => '<p>En su mayoría, programas como Mi Casa Ya aplican únicamente para vivienda nueva. Sin embargo, algunas Cajas de Compensación ofrecen subsidios para mejoramiento de vivienda o adquisición de usada bajo condiciones especiales en zonas rurales.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Cuáles son los requisitos de Sisbén IV para subsidios en 2026?',
                'answer' => '<p>Debes contar con una clasificación en el Sisbén IV. Generalmente, los grupos A1 hasta C8 tienen prioridad en la asignación de subsidios del estado, recibiendo un mayor monto de ayuda para la cuota inicial.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué sucede si sube mi sueldo después de que me aprueben el subsidio?',
                'answer' => '<p>Lo que cuenta es el ingreso verificado en el momento de la postulación y asignación. Si tus ingresos mejoran posteriormente a la escrituración, no perderás los beneficios otorgados.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Puedo arrendar mi apartamento si lo compré con subsidio del Gobierno?',
                'answer' => '<p>La normativa exige que el propietario habite la vivienda subsidiada por un periodo mínimo (usualmente de 5 a 10 años). Arrendarla antes de tiempo sin autorización puede resultar en la revocatoria y cobro del subsidio.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Aplica el subsidio de Caja de Compensación para solteros?',
                'answer' => '<p>Sí, en Colombia los hogares unipersonales (solteros, viudos, separados) tienen derecho a postularse a los subsidios de vivienda, siempre que cumplan con el tope de ingresos requeridos.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],

            // Investment and Taxes
            [
                'question' => '¿Cómo tributa la venta de un inmueble (Ganancia Ocasional)?',
                'answer' => '<p>Si el inmueble se poseyó por más de 2 años, la utilidad (diferencia entre costo fiscal y valor de venta) es gravada con el impuesto de Ganancia Ocasional, que en 2026 se mantiene en un 15%. Si se poseyó por menos de 2 años, cuenta como renta ordinaria.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué retenciones se aplican al vender una propiedad?',
                'answer' => '<p>La Notaría practica una retención en la fuente del 1% sobre el valor total de la venta del inmueble. Este valor podrás descontarlo en tu declaración de renta del año gravable correspondiente.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Es rentable comprar apartamentos para rentar en Airbnb (Rentabilidad de Corta Estancia)?',
                'answer' => '<p>La rentabilidad de corta estancia suele ser un 30% a 50% mayor que la tradicional. Sin embargo, en 2026, los altos costos de administración, limpieza y las nuevas regulaciones de propiedad horizontal han nivelado los retornos. Es clave analizar la ubicación turística.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Cómo funciona el cobro de valorización predial?',
                'answer' => '<p>Es un derrame que hacen las alcaldías para financiar obras públicas cercanas a tu predio. El cobro depende del estrato, área y cercanía a la obra, y al pagarlo, tu inmueble incrementa automáticamente su avalúo catastral y comercial.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué es el avalúo catastral frente al avalúo comercial?',
                'answer' => '<p>El <strong>Avalúo Catastral</strong> es el valor fijado por el municipio para cobrar impuestos (predial), usualmente entre el 60% y el 80% del valor real. El <strong>Avalúo Comercial</strong> es el valor de mercado real al que podrías vender tu inmueble hoy.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Es obligatorio declarar el arriendo recibido ante la DIAN?',
                'answer' => '<p>Sí, los ingresos por arrendamiento se consideran rentas de capital. Debes declararlos si superas los topes anuales exigidos por la DIAN, aunque puedes descontar gastos como predial, mantenimiento e intereses hipotecarios.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿En qué ciudades está creciendo más rápido la inversión inmobiliaria?',
                'answer' => '<p>Para 2026, los mayores focos de crecimiento y plusvalía son la Sabana de Bogotá (Chía, Cajicá), el Eje Cafetero (Pereira), y las afueras de Medellín (Rionegro), gracias al teletrabajo y la búsqueda de zonas campestres.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué es la rentabilidad bruta anual de un inmueble?',
                'answer' => '<p>Es un indicador clave que se calcula multiplicando el arriendo mensual por 12 meses y dividiéndolo por el valor comercial de la vivienda. En Colombia, una buena rentabilidad para vivienda tradicional oscila entre el 5% y el 7% anual.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Puedo comprar una vivienda en Colombia si soy extranjero?',
                'answer' => '<p>Sí, no existe restricción para que extranjeros adquieran propiedades. Solo requieren el pasaporte, un apoderado (opcional si no están en el país) y monetizar correctamente los fondos internacionales a través del Banco de la República (formulario cambiario).</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Es legal cobrar el arriendo en dólares en Colombia?',
                'answer' => '<p>Aunque el contrato se puede fijar en dólares, el Código de Comercio colombiano establece que todas las obligaciones de pago interno deben poder cancelarse en Pesos Colombianos a la Tasa Representativa del Mercado (TRM) del día del pago.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],

            // New vs Used
            [
                'question' => '¿Cuáles son los riesgos de comprar sobre planos?',
                'answer' => '<p>Los principales riesgos son retrasos en la entrega y posibles cambios en los acabados. En 2026 es crucial revisar que el proyecto cuente con una <strong>Fiducia</strong>, la cual administra el dinero y garantiza que solo se entregue al constructor si cumple el punto de equilibrio.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué garantía por ley tiene una vivienda nueva?',
                'answer' => '<p>El Estatuto del Consumidor (Ley 1480) exige que las viviendas nuevas tengan 10 años de garantía para la estabilidad estructural, y 1 año de garantía para acabados (pisos, pintura, carpintería) a partir de la entrega.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Es más conveniente comprar vivienda usada para remodelar o vivienda nueva?',
                'answer' => '<p>La vivienda usada usualmente ofrece áreas más grandes por menor precio y ubicaciones más consolidadas. Sin embargo, la remodelación requiere capital líquido propio. La vivienda nueva permite pagar la inicial a plazos, pero sus áreas son cada vez más reducidas.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Cuáles son los costos ocultos al comprar vivienda nueva?',
                'answer' => '<p>Se deben presupuestar: gastos notariales (escrituración), impuesto de beneficencia y registro, estudio de crédito, avalúo (si aplica), y en viviendas en obra gris, el costo completo de terminación y acabados.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué es el "Punto de Equilibrio" en un proyecto inmobiliario?',
                'answer' => '<p>Es la meta de ventas (usualmente 60%-70% del proyecto) que exige la fiduciaria al constructor para poder desembolsarle el dinero recaudado de los compradores y permitirle iniciar legalmente la obra.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Puedo desistir de la compra de un inmueble sobre planos?',
                'answer' => '<p>Sí, pero generalmente la promesa de compraventa establece unas <strong>arras de retracto</strong> o penalidades (entre el 10% y el 20% de lo abonado). Revisa las cláusulas del encargo fiduciario antes de firmar.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué debo revisar al recibir mi apartamento nuevo?',
                'answer' => '<p>Se debe revisar cuidadosamente: niveles de pisos, funcionamiento hidráulico y eléctrico, descuadres en carpintería, rayones en vidrios y correspondencia con las especificaciones del contrato. Es recomendable hacer el "Acta de Entrega" con mucha minucia.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿En cuánto se estiman los gastos de escrituración de un inmueble usado?',
                'answer' => '<p>En promedio, comprador y vendedor asumen costos notariales, retenciones, beneficencia y registro. Para el comprador, esto suma aproximadamente el 1.5% - 2% del valor total de la venta del inmueble.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Puedo negociar el valor de la administración al comprar?',
                'answer' => '<p>La cuota de administración es fijada por la asamblea de copropietarios y se basa en el coeficiente de la propiedad. Por ende, <strong>no es negociable</strong> individualmente; es un cobro obligatorio inmodificable sin votación de asamblea.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Debo pagar administración si el apartamento nuevo me lo entregaron pero el edificio sigue en obra?',
                'answer' => '<p>Desde el momento en que firmas el acta de entrega (así no te hayas mudado), te haces responsable del pago de la cuota de administración provisional fijada por la constructora.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],

            // Legal & Sustainability
            [
                'question' => '¿Qué es el Certificado de Tradición y Libertad?',
                'answer' => '<p>Es la "hoja de vida" del inmueble. Emitido por la Oficina de Instrumentos Públicos, muestra a nombre de quién está, y si posee gravámenes, hipotecas, embargos o afectaciones a vivienda familiar.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué significa Afectación a Vivienda Familiar?',
                'answer' => '<p>Es una figura legal que protege el inmueble del cónyuge o compañero permanente (evita que sea embargado por deudas personales). Para vender o hipotecar el inmueble, ambos cónyuges deben firmar el levantamiento de dicha afectación ante notario.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Cuál es la importancia de la Promesa de Compraventa?',
                'answer' => '<p>Es un contrato solemne donde las partes se obligan a comprar y vender en una fecha, precio y notaría exactos. Incluye cláusulas penales por incumplimiento y es la base jurídica ante cualquier demanda civil.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué es el Patrimonio de Familia Inembargable?',
                'answer' => '<p>Parecido a la afectación familiar, pero pensado para proteger el hogar de los hijos menores de edad. Un inmueble bajo esta figura no puede ser embargado, y su cancelación requiere la intervención de un defensor de familia si hay menores.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué ocurre si el vendedor tiene una hipoteca vigente?',
                'answer' => '<p>Es un proceso normal. El comprador asume parte del pago para que se gire directamente al banco del vendedor. Así, el banco emite el "Paz y Salvo" y se hace una firma simultánea de levantamiento de hipoteca y nueva escrituración.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué características tiene un proyecto de vivienda verde o EDGE?',
                'answer' => '<p>Los proyectos con certificación EDGE (Excellence in Design for Greater Efficiencies) garantizan al menos un 20% de ahorro en energía, un 20% en agua y un 20% en energía incorporada en materiales, impactando favorablemente tu recibo de servicios públicos.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Puedo asegurar mi inmueble contra desastres naturales?',
                'answer' => '<p>Sí, y es sumamente recomendable. Las pólizas de "Incendio y Terremoto" (Hogar) cubren la estructura de daños graves y, dependiendo de la cobertura, también los enseres y la Responsabilidad Civil frente a terceros.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Es legal vender un parqueadero o cuarto útil por separado?',
                'answer' => '<p>Depende. Si el parqueadero o cuarto útil tienen su propia matrícula inmobiliaria (son independientes), se pueden vender separados. Si están en cuerpo cierto con la misma matrícula del apartamento, no se pueden desligar.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Quién asume el pago de administración si un inquilino no lo hace?',
                'answer' => '<p>Para la administración de la copropiedad, <strong>el dueño del inmueble es siempre el responsable legal (solidario)</strong>. Si el inquilino no paga, la asamblea puede reportar y embargar al propietario directamente.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué implicaciones tiene comprar una vivienda rematada?',
                'answer' => '<p>Los remates (compras judiciales) ofrecen precios por debajo del mercado, pero requieren dinero en efectivo (no aceptan hipoteca). Además, no puedes ver el inmueble por dentro previamente y es tu responsabilidad asumir deudas pendientes (predial, administración) y procesos de desalojo.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            // More questions about specific regions, types of properties, etc.
            [
                'question' => '¿Qué son los bienes raíces fraccionados o tokenizados en 2026?',
                'answer' => '<p>Es una tendencia creciente en la que compras una fracción de un inmueble (generalmente turístico o comercial) a través de tecnología blockchain, recibiendo rendimientos proporcionales al alquiler, sin ser dueño del 100%.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Cuál es el índice de habitabilidad en las nuevas viviendas?',
                'answer' => '<p>El índice de habitabilidad mide la calidad de los espacios. Para 2026, los POT de las ciudades grandes exigen un mayor porcentaje de zonas comunes y áreas verdes por cada apartamento construido.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Es posible adquirir un predio rural para construir vivienda?',
                'answer' => '<p>Sí, pero es indispensable verificar el Esquema de Ordenamiento Territorial (EOT) del municipio. Muchos lotes rurales no permiten la construcción residencial (parcelación) sin cumplir un área mínima que suele ser de 10.000 m2.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Cómo afectan las reformas urbanas de 2026 los impuestos de la vivienda?',
                'answer' => '<p>Las reformas buscan actualizar el catastro multipropósito. Esto significa que muchos inmuebles que estaban desactualizados verán un aumento en su avalúo y consecuentemente en su impuesto predial, reflejando su valor comercial actual.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué debe incluir un buen contrato de arrendamiento en 2026?',
                'answer' => '<p>Debe especificar el canon, la cuota de administración, los incrementos permitidos por ley (atados a la inflación), cláusulas sobre mascotas, mantenimiento, y las firmas respaldadas con codeudores solidarios o aseguradoras.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Pueden prohibirme tener mascotas en un apartamento arrendado?',
                'answer' => '<p>La Corte Constitucional ha protegido la tenencia de mascotas por considerarse parte del libre desarrollo de la personalidad. Sin embargo, los reglamentos de propiedad horizontal pueden imponer multas por daños, ruido excesivo o no recolección de heces.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué pasa si descubro vicios ocultos en un inmueble usado después de comprarlo?',
                'answer' => '<p>Los vicios ocultos (daños estructurales severos no visibles a simple vista) pueden dar lugar a una demanda de saneamiento redhibitorio, donde el comprador puede pedir la reducción del precio o la resolución del contrato en un plazo específico.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Se puede pagar un inmueble en criptomonedas en Colombia?',
                'answer' => '<p>Actualmente, las criptomonedas no son de curso legal oficial. Aunque comprador y vendedor pueden acordar una permuta donde el inmueble se cambie por activos digitales, las notarías exigirán asentar el negocio en Pesos para el cobro de impuestos.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Cuáles son las restricciones para remodelar la fachada de mi apartamento?',
                'answer' => '<p>Cualquier modificación que afecte las zonas comunes, ventanas exteriores o muros estructurales (fachada) requiere aprobación previa de la administración y, en muchos casos, del curador urbano. De lo contrario te arriesgas a multas y restitución.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Es seguro utilizar agencias inmobiliarias virtuales en 2026?',
                'answer' => '<p>Sí, el mercado "proptech" (tecnología inmobiliaria) está fuertemente regulado. Sin embargo, debes verificar que la empresa tenga Matrícula de Arrendador o registro mercantil válido y buenas referencias antes de consignar cualquier tipo de arras.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            // 41-50
            [
                'question' => '¿Qué son los subsidios verdes para vivienda en 2026?',
                'answer' => '<p>Algunos bancos ofrecen una "Eco Tasa" o tasas preferenciales, con reducciones de hasta 0.5% a 1% en la tasa de interés de tu crédito hipotecario, si adquieres un inmueble con certificaciones de construcción sostenible (EDGE, LEED).</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Puedo comprar vivienda en Colombia teniendo reporte negativo en Datacrédito?',
                'answer' => '<p>Es muy difícil obtener crédito hipotecario en el sistema financiero tradicional estando reportado. La recomendación en 2026 es sanear la deuda para aplicar a la ley de borrón y cuenta nueva, o usar sistemas de financiación directos con algunas constructoras (menos comunes y más costosos).</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué es un avalúo comercial certificado y quién lo hace?',
                'answer' => '<p>Es un documento oficial que dictamina el precio real de mercado de un inmueble. Debe ser realizado por un avaluador profesional inscrito en el Registro Nacional de Avaluadores (RNA) o en la Lonja de Propiedad Raíz.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué tan seguro es firmar documentos de compraventa electrónicamente?',
                'answer' => '<p>En 2026, la firma electrónica certificada en Colombia tiene la misma validez probatoria que la firma manuscrita notariada, facilitando procesos de promesas de compraventa y contratos de arrendamiento a distancia.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Se puede embargar mi vivienda si no pago el impuesto predial?',
                'answer' => '<p>Sí. Los municipios tienen la facultad de ejercer cobro coactivo, lo que puede resultar en el embargo y eventual remate de la propiedad si existen varios años de retraso en el pago del impuesto predial.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿El vendedor debe entregar los planos arquitectónicos de la vivienda usada?',
                'answer' => '<p>No es obligatorio legalmente, pero es una excelente práctica. Al comprar usado, los planos estructurales y arquitectónicos pueden rastrearse muchas veces en la curaduría que emitió la licencia original.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Es mejor invertir en vivienda estudiantil, locales comerciales o apartamentos?',
                'answer' => '<p>En 2026, las rentas comerciales e institucionales (estudiantes, coliving) están arrojando mayores porcentajes de rentabilidad (hasta un 8-10%) que la vivienda residencial tradicional, aunque conllevan una mayor rotación de inquilinos y desgaste del predio.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Quién decide el color de pintura o cambios en el balcón?',
                'answer' => '<p>La asamblea general de copropietarios a través del reglamento de propiedad horizontal. Ningún residente puede alterar individualmente la estética exterior de ventanas, rejas o balcones.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Cómo funciona la venta de nuda propiedad en Colombia?',
                'answer' => '<p>El vendedor (usualmente adulto mayor) transfiere la titularidad del inmueble pero se reserva el derecho de usufructo (vivir en él) hasta su fallecimiento. Se vende a menor precio a cambio de esta condición.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ],
            [
                'question' => '¿Qué debe saber un extranjero antes de arrendar un apartamento?',
                'answer' => '<p>Las aseguradoras en 2026 solicitan RUT, cédula de extranjería, demostración de ingresos locales o pólizas especiales (seguros de caución). Si carece de esto, muchas veces se negocia el pago de varios meses por adelantado con el dueño de forma directa.</p>',
                'active' => 'Si', 'useful_yes' => 0, 'useful_no' => 0,
            ]
        ];

        foreach ($faqs as $faq) {
            \App\Models\Faq::create($faq);
        }
    }
}
