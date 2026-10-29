<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;

class PropiedadHorizontalFaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faqs = [
            // 1-10: Conceptos básicos
            ['question' => '¿Qué es la propiedad horizontal en Colombia?', 'answer' => 'Es un sistema jurídico regulado por la Ley 675 de 2001, donde coexisten derechos de propiedad exclusiva sobre bienes privados y derechos de copropiedad sobre bienes comunes en un edificio o conjunto.'],
            ['question' => '¿Cuál es la ley que regula la propiedad horizontal en Colombia en 2026?', 'answer' => 'La norma principal sigue siendo la Ley 675 de 2001, con las actualizaciones jurisprudenciales y reglamentarias que se han emitido hasta 2026, incluyendo las normativas recientes sobre plataformas digitales y asambleas virtuales.'],
            ['question' => '¿Qué son los bienes privados o de dominio particular?', 'answer' => 'Son los inmuebles debidamente delimitados, funcionalmente independientes (como apartamentos, locales o casas), cuya propiedad pertenece exclusivamente a un titular.'],
            ['question' => '¿Qué son los bienes comunes?', 'answer' => 'Son las áreas y elementos del edificio o conjunto cuyo uso y goce pertenecen a todos los copropietarios (pasillos, fachadas, ascensores, zonas verdes).'],
            ['question' => '¿Qué son los bienes comunes de uso exclusivo?', 'answer' => 'Son bienes comunes no necesarios para el disfrute general, cuyo uso se asigna de manera exclusiva a uno o varios propietarios específicos (por ejemplo, algunos balcones o terrazas).'],
            ['question' => '¿Qué es el coeficiente de copropiedad?', 'answer' => 'Es el porcentaje de participación que tiene cada propietario sobre los bienes comunes, calculado con base en el área privada construida de su inmueble. Define el poder de voto y la cuota de administración.'],
            ['question' => '¿Qué es el reglamento de propiedad horizontal (RPH)?', 'answer' => 'Es el estatuto o escritura pública que regula los derechos y obligaciones de los copropietarios, normas de convivencia, funciones de los órganos de administración, entre otros.'],
            ['question' => '¿Quién aprueba o modifica el reglamento de propiedad horizontal?', 'answer' => 'La Asamblea General de Propietarios, con el voto favorable de al menos el 70% de los coeficientes de copropiedad.'],
            ['question' => '¿Qué pasa si el reglamento contradice la ley?', 'answer' => 'Las cláusulas del reglamento que contraríen la Constitución o la Ley 675 de 2001 se entenderán como no escritas (ineficaces de pleno derecho).'],
            ['question' => '¿Es obligatoria la afiliación a la propiedad horizontal?', 'answer' => 'Sí, al adquirir un inmueble sometido a este régimen, se acepta de forma automática pertenecer a la copropiedad y sujetarse a su reglamento.'],

            // 11-20: Cuotas de administración
            ['question' => '¿Qué son las expensas comunes o cuotas de administración?', 'answer' => 'Son los aportes económicos obligatorios de los copropietarios para garantizar el mantenimiento, seguridad, administración y conservación de los bienes comunes.'],
            ['question' => '¿Cómo se calcula el valor de la cuota de administración?', 'answer' => 'Generalmente se calcula multiplicando el presupuesto anual de gastos aprobado por la asamblea, por el coeficiente de copropiedad de cada inmueble, dividido en 12 meses.'],
            ['question' => '¿Se pueden cobrar cuotas de administración iguales a todos los apartamentos sin importar su tamaño?', 'answer' => 'Solo si se trata de una parcelación o conjunto de unidades independientes, pero en edificios la ley exige que sea con base en el coeficiente, a menos que se apruebe una reforma con mayorías calificadas para ciertos gastos específicos.'],
            ['question' => '¿Qué pasa si no pago la cuota de administración?', 'answer' => 'Se generan intereses de mora, que por ley no pueden superar la tasa máxima legal permitida. Además, se puede iniciar un proceso ejecutivo para el cobro judicial.'],
            ['question' => '¿Me pueden restringir el acceso al conjunto si estoy en mora?', 'answer' => 'No. La Corte Constitucional ha establecido que no se puede restringir el acceso a la vivienda, ni cortar servicios públicos básicos. Sin embargo, sí se puede restringir el uso de zonas comunes no esenciales (piscinas, salones comunales).'],
            ['question' => '¿Se puede publicar la lista de morosos en la cartelera del conjunto?', 'answer' => 'Sí, es legal publicar la lista de morosos en zonas de tránsito de los copropietarios (no a la vista del público general externo) indicando la unidad y el valor adeudado.'],
            ['question' => '¿Qué es el fondo de imprevistos y cuánto debe ser?', 'answer' => 'Es una reserva obligatoria para atender gastos urgentes e imprevistos. Debe ser al menos el 1% del presupuesto anual de gastos ordinarios, hasta alcanzar el 50% de dicho presupuesto.'],
            ['question' => '¿Se puede usar el fondo de imprevistos para gastos ordinarios?', 'answer' => 'No, su uso está restringido a emergencias. Su uso debe ser aprobado por la asamblea, salvo casos de extrema urgencia donde el administrador con el consejo pueden disponer de él rindiendo cuentas luego.'],
            ['question' => '¿Qué son las cuotas extraordinarias?', 'answer' => 'Son aportes adicionales a la cuota ordinaria, aprobados por la asamblea, para cubrir gastos imprevistos o mejoras que no estaban en el presupuesto anual.'],
            ['question' => '¿Con qué mayoría se aprueba una cuota extraordinaria?', 'answer' => 'Si son mejoras no necesarias, requieren el 70% del coeficiente. Si son gastos necesarios de conservación, se aprueban con mayoría simple (más de la mitad de los asistentes).'],

            // 21-30: Asambleas
            ['question' => '¿Qué es la Asamblea General de Propietarios?', 'answer' => 'Es el máximo órgano de dirección de la copropiedad, integrado por todos los propietarios de los bienes privados.'],
            ['question' => '¿Cuándo se debe realizar la asamblea ordinaria?', 'answer' => 'Debe reunirse por lo menos una vez al año, en la fecha establecida en el reglamento o, en su defecto, dentro de los 3 meses siguientes al vencimiento de cada período presupuestal (generalmente antes del 31 de marzo).'],
            ['question' => '¿Qué pasa si no se convoca la asamblea ordinaria?', 'answer' => 'Los propietarios pueden reunirse por derecho propio el primer día hábil del cuarto mes siguiente al vencimiento del período presupuestal, a las 8:00 p.m. en el lugar donde funciona la administración.'],
            ['question' => '¿Son legales las asambleas virtuales en 2026?', 'answer' => 'Sí, las asambleas virtuales y mixtas (presenciales y virtuales) están plenamente reguladas y tienen la misma validez legal, siempre que se garantice la participación y el registro de las decisiones.'],
            ['question' => '¿Con cuánta anticipación se debe convocar a una asamblea ordinaria?', 'answer' => 'Debe convocarse con no menos de quince (15) días calendario de anticipación.'],
            ['question' => '¿Qué es el quórum deliberatorio?', 'answer' => 'Es el porcentaje mínimo de participación requerido para iniciar la asamblea. Para la primera convocatoria es más de la mitad de los coeficientes de copropiedad (>50%).'],
            ['question' => '¿Qué sucede si no hay quórum en la primera convocatoria?', 'answer' => 'Se debe convocar a una nueva reunión que se realizará no antes del tercer día hábil ni después del décimo día hábil. En esta reunión de segunda convocatoria, se puede sesionar y decidir con cualquier número plural de propietarios.'],
            ['question' => '¿Un inquilino (arrendatario) puede votar en la asamblea?', 'answer' => 'Solo si el propietario le ha otorgado un poder escrito. Por sí mismo, el arrendatario tiene derecho a ser escuchado en temas de convivencia, pero no a votar.'],
            ['question' => '¿Se puede multar a un propietario por no asistir a la asamblea?', 'answer' => 'Sí, siempre y cuando esta sanción esté explícitamente establecida en el Reglamento de Propiedad Horizontal y se respete el debido proceso.'],
            ['question' => '¿Quién redacta y firma el acta de la asamblea?', 'answer' => 'El presidente y el secretario nombrados en la asamblea. También suele nombrarse una comisión verificadora del acta. Debe publicarse en un plazo máximo de 20 días hábiles.'],

            // 31-40: Administrador
            ['question' => '¿Quién elige al administrador?', 'answer' => 'En los conjuntos residenciales lo elige el Consejo de Administración (si existe). Si no hay consejo, lo elige la Asamblea de Propietarios.'],
            ['question' => '¿Cuáles son las funciones principales del administrador?', 'answer' => 'Representar legalmente a la copropiedad, recaudar cuotas, ejecutar el presupuesto, llevar la contabilidad, cuidar los bienes comunes y convocar asambleas.'],
            ['question' => '¿El administrador debe ser propietario?', 'answer' => 'No necesariamente, a menos que el reglamento lo exija. Puede ser una persona natural o jurídica contratada externamente.'],
            ['question' => '¿Puede el administrador cambiar el uso de zonas comunes?', 'answer' => 'No, cambiar el uso de zonas comunes (ej. volver un jardín un parqueadero) es competencia exclusiva de la Asamblea General con mayoría calificada del 70%.'],
            ['question' => '¿Quién despide al administrador si hace mal su trabajo?', 'answer' => 'El órgano que lo nombró. Si fue el Consejo de Administración, ellos tienen la facultad de removerlo. Si fue la Asamblea, debe hacerse en asamblea.'],
            ['question' => '¿Qué responsabilidades asume el administrador?', 'answer' => 'Responde por los perjuicios que por dolo, culpa leve o grave, ocasione a la persona jurídica, a los propietarios o a terceros.'],
            ['question' => '¿El administrador puede prohibir la entrada de domiciliarios?', 'answer' => 'Sí, por temas de seguridad, puede estar reglamentado que los domicilios se reciban en portería, siempre apoyado en el manual de convivencia aprobado.'],
            ['question' => '¿Puede el administrador restringir el acceso a parqueaderos si hay mora?', 'answer' => 'Si el parqueadero es un bien común de uso exclusivo, no se puede restringir. Si es un parqueadero común (de visitantes o comunal), sí se puede restringir según el manual de convivencia.'],
            ['question' => '¿El administrador es el jefe de los guardas de seguridad?', 'answer' => 'Si los guardas son contratados a través de una empresa de vigilancia, su jefe directo es la empresa. El administrador supervisa que se cumpla el contrato.'],
            ['question' => '¿Qué debe entregar el administrador al finalizar su contrato?', 'answer' => 'Debe hacer empalme entregando todos los libros de actas, contabilidad, contratos, claves de cuentas, correspondencia y demás documentos de la copropiedad.'],

            // 41-50: Consejo de Administración
            ['question' => '¿Es obligatorio tener Consejo de Administración?', 'answer' => 'Es obligatorio en conjuntos de uso comercial o mixto con más de 30 bienes privados. En los residenciales es obligatorio si tienen más de 30 bienes privados y el reglamento lo exige.'],
            ['question' => '¿Quién elige al Consejo de Administración?', 'answer' => 'La Asamblea General de Propietarios.'],
            ['question' => '¿Los miembros del Consejo deben ser propietarios?', 'answer' => 'La Ley 675 exige que el consejo esté integrado por propietarios o sus delegados (representantes legales o apoderados).'],
            ['question' => '¿Los arrendatarios pueden pertenecer al Consejo de Administración?', 'answer' => 'Solo si el propietario del inmueble les otorga un poder específico para representarlo como delegado en el consejo.'],
            ['question' => '¿El Consejo de Administración puede imponer multas?', 'answer' => 'El consejo puede imponer sanciones y multas por incumplimiento del manual de convivencia, siempre y cuando se garantice el debido proceso y el reglamento le otorgue esa facultad.'],
            ['question' => '¿Cuál es la función del presidente del Consejo?', 'answer' => 'Presidir las reuniones del consejo, actuar como enlace principal con el administrador y firmar el contrato del administrador, pero NO es representante legal.'],
            ['question' => '¿Puede el Consejo aprobar cuotas extraordinarias?', 'answer' => 'No. La aprobación de cualquier cuota, ordinaria o extraordinaria, es competencia exclusiva e indelegable de la Asamblea.'],
            ['question' => '¿Los miembros del consejo reciben salario?', 'answer' => 'Por ley no. Es un cargo honorífico, a menos que la Asamblea apruebe una remuneración, lo cual es muy poco común.'],
            ['question' => '¿Cuántos miembros debe tener el consejo?', 'answer' => 'Debe ser un número impar (generalmente 3, 5 o 7), según lo determine el Reglamento de Propiedad Horizontal.'],
            ['question' => '¿El Consejo puede vetar las decisiones de la Asamblea?', 'answer' => 'De ninguna manera. La Asamblea es el máximo órgano y sus decisiones están por encima del Consejo y del Administrador.'],

            // 51-60: Revisor Fiscal
            ['question' => '¿Es obligatorio tener Revisor Fiscal?', 'answer' => 'Es obligatorio en conjuntos comerciales o mixtos. En los residenciales es opcional, a menos que el reglamento lo exija.'],
            ['question' => '¿Quién elige al Revisor Fiscal?', 'answer' => 'La Asamblea General de Propietarios.'],
            ['question' => '¿Puede el revisor fiscal ser propietario en el mismo conjunto?', 'answer' => 'En edificios comerciales o mixtos NO puede ser propietario ni familiar del administrador o consejo. En residenciales, la ley lo permite, pero por ética y evitar conflictos de interés, no se recomienda.'],
            ['question' => '¿Cuáles son las funciones del Revisor Fiscal?', 'answer' => 'Auditar las cuentas, revisar que el administrador y el consejo cumplan la ley, dictaminar los estados financieros y convocar a asamblea si hay irregularidades graves.'],
            ['question' => '¿A quién le rinde cuentas el Revisor Fiscal?', 'answer' => 'Única y exclusivamente a la Asamblea General de Propietarios.'],
            ['question' => '¿Qué hacer si el revisor fiscal no hace su trabajo?', 'answer' => 'La asamblea puede removerlo en cualquier momento. También se puede denunciar ante la Junta Central de Contadores.'],
            ['question' => '¿El revisor fiscal aprueba los pagos?', 'answer' => 'No, no coadministra. Revisa los pagos de forma posterior (auditoría ex post) o según establezca su contrato, pero no debe autorizar pagos para no perder independencia.'],
            ['question' => '¿Puede el contador de la copropiedad ser el mismo revisor fiscal?', 'answer' => 'Absolutamente no. Son roles incompatibles y violan la ética contable.'],
            ['question' => '¿Debe el revisor fiscal firmar las declaraciones de impuestos?', 'answer' => 'Sí, si la copropiedad está obligada a declarar (ej. IVA si explota zonas comunes comercialmente o retención en la fuente), debe llevar la firma del revisor.'],
            ['question' => '¿El revisor fiscal debe asistir a todas las reuniones de consejo?', 'answer' => 'No está obligado, pero tiene derecho a asistir (con voz pero sin voto) cuando lo considere necesario para su labor.'],

            // 61-70: Convivencia y Mascotas
            ['question' => '¿Me pueden prohibir tener mascotas en mi apartamento?', 'answer' => 'No. La Corte Constitucional (Sentencia T-035/97) ha fallado que prohibir mascotas viola el libre desarrollo de la personalidad y la intimidad. Solo pueden regular su tenencia.'],
            ['question' => '¿Qué regulaciones aplican para mascotas en zonas comunes?', 'answer' => 'Deben transitar siempre con correa, estar acompañados de un adulto, y si son razas de manejo especial, deben llevar bozal. Es obligatorio recoger sus excrementos.'],
            ['question' => '¿Qué es el Comité de Convivencia?', 'answer' => 'Es un grupo (usualmente 3 o más personas) elegido por la asamblea para mediar en conflictos entre vecinos. No imponen multas, solo buscan la conciliación.'],
            ['question' => '¿Puede la administración cortarme los servicios públicos?', 'answer' => 'El administrador NO puede cortar servicios públicos domiciliarios (agua, luz, gas). Eso es potestad exclusiva de la empresa prestadora.'],
            ['question' => '¿Existen restricciones para hacer fiestas o ruido?', 'answer' => 'Sí. El manual de convivencia establece horarios permitidos y límites de decibeles. Si se exceden, aplica llamado de atención policial y multas internas.'],
            ['question' => '¿Se puede fumar en zonas comunes?', 'answer' => 'Está estrictamente prohibido fumar o vapear en zonas comunes cerradas o techadas por la Ley Antitabaco. En zonas abiertas, depende del manual de convivencia.'],
            ['question' => '¿Se puede alquilar por Airbnb (rentas cortas) en la propiedad horizontal?', 'answer' => 'En 2026, la ley establece que las rentas cortas solo están permitidas si el Reglamento de Propiedad Horizontal (RPH) lo autoriza expresamente como uso turístico.'],
            ['question' => '¿Qué pasa si mi vecino tiene goteras que afectan mi techo?', 'answer' => 'El daño de tuberías privadas debe repararlo el dueño del apartamento superior. Si es tubería maestra, le corresponde a la administración.'],
            ['question' => '¿Puedo cambiar el color de mis ventanas o fachada?', 'answer' => 'No. La fachada es un bien común y su alteración requiere aprobación de la Asamblea General (mayoría calificada) y licencias urbanísticas.'],
            ['question' => '¿Se pueden tender ropas en las ventanas o balcones?', 'answer' => 'La mayoría de reglamentos prohíbe tender ropa hacia el exterior de las fachadas por considerarse una afectación estética a la copropiedad.'],

            // 71-80: Parqueaderos
            ['question' => '¿Cómo funciona la asignación de parqueaderos comunes?', 'answer' => 'Si no hay suficientes parqueaderos para todos, la asamblea debe aprobar un reglamento de uso (ej. sorteo mensual, anual o por asignación rotativa) y cobrar una tarifa de sostenimiento.'],
            ['question' => '¿Puedo vender mi parqueadero?', 'answer' => 'Si el parqueadero tiene matrícula inmobiliaria independiente (es un bien privado), sí puede venderlo (usualmente con preferencia a otro copropietario). Si es bien común de uso exclusivo, no se puede vender.'],
            ['question' => '¿Me pueden cobrar por usar el parqueadero de visitantes?', 'answer' => 'Sí, la asamblea puede aprobar el cobro del parqueadero de visitantes para desestimular el abuso de este y generar ingresos para la copropiedad.'],
            ['question' => '¿Qué pasa si dañan o roban mi carro en el parqueadero?', 'answer' => 'La copropiedad o la empresa de vigilancia deben responder, pero esto requiere probar que hubo negligencia o falla en el servicio (usualmente se dirime por la póliza de seguros).'],
            ['question' => '¿Puedo parquear motos o bicicletas en el parqueadero de mi carro?', 'answer' => 'Depende del manual de convivencia y las normas de bomberos. Generalmente se prohíbe si sobrepasa los límites de las líneas del parqueadero o genera riesgo.'],
            ['question' => '¿La administración puede inmovilizar mi carro por parquear mal?', 'answer' => 'No pueden usar cepos ni inmovilizadores si esto restringe el derecho al libre tránsito (Corte Constitucional), pero sí pueden imponer multas económicas.'],
            ['question' => '¿Un arrendatario tiene derecho a usar el parqueadero de visitantes?', 'answer' => 'El parqueadero de visitantes es para personas ajenas a la copropiedad. Ni propietarios ni residentes permanentes deben usarlos para sus propios vehículos.'],
            ['question' => '¿Qué pasa con los parqueaderos para discapacitados?', 'answer' => 'Por ley, todo conjunto debe tener un porcentaje de zonas de parqueo accesibles para personas con movilidad reducida, los cuales no pueden ser sorteados ni asignados permanentemente a otras personas.'],
            ['question' => '¿Me pueden prohibir instalar un cargador para carro eléctrico en mi parqueadero?', 'answer' => 'En 2026 existen facilidades normativas, pero se requiere autorización de la administración para evaluar la capacidad eléctrica del edificio y garantizar que el consumo se cobre al propietario.'],
            ['question' => '¿El parqueadero privado paga impuesto predial?', 'answer' => 'Sí, al tener matrícula inmobiliaria independiente genera impuesto predial y avalúo catastral independiente al del apartamento.'],

            // 81-90: Seguros y Sanciones
            ['question' => '¿Qué seguros son obligatorios en la propiedad horizontal?', 'answer' => 'La copropiedad debe adquirir obligatoriamente pólizas contra incendio y terremoto que cubran los bienes comunes. Se recomienda altamente incluir responsabilidad civil.'],
            ['question' => '¿El seguro del edificio cubre los daños dentro de mi apartamento?', 'answer' => 'No. La póliza de áreas comunes cubre solo eso. Cada propietario debe adquirir, si lo desea, un seguro de hogar para proteger sus bienes privados y contenidos.'],
            ['question' => '¿Qué pasa si la asamblea decide no comprar el seguro obligatorio?', 'answer' => 'El administrador debe contratarlo de todos modos. Si no lo hace, y ocurre un siniestro, los copropietarios y el administrador responden solidariamente con su patrimonio.'],
            ['question' => '¿Cuál es el debido proceso para imponer una sanción?', 'answer' => 'Notificación de los hechos, oportunidad de presentar descargos (defensa), decisión motivada del consejo, y posibilidad de recurso de reposición e impugnación.'],
            ['question' => '¿De cuánto puede ser el valor máximo de una multa?', 'answer' => 'Las multas no pueden ser superiores a dos (2) veces el valor de la expensa mensual ordinaria de administración y sumadas en el año no pueden superar diez veces esa cuota.'],
            ['question' => '¿Las multas generan intereses de mora?', 'answer' => 'Sí, al ser una obligación pecuniaria, el no pago de una multa en firme puede generar intereses moratorios, al igual que las expensas.'],
            ['question' => '¿Puedo ir a un juez para que quite una multa del conjunto?', 'answer' => 'Sí. Si el propietario considera que se violó el debido proceso, puede interponer un proceso de impugnación de decisiones o en casos de derechos fundamentales, una tutela.'],
            ['question' => '¿Me pueden embargar el apartamento por multas?', 'answer' => 'Sí, una vez la multa está en firme, presta mérito ejecutivo, y el conjunto puede demandar y solicitar el embargo del inmueble.'],
            ['question' => '¿Qué es el manual de convivencia?', 'answer' => 'Es el reglamento interno que establece las normas de comportamiento de los residentes para garantizar la paz, salubridad, y orden de la copropiedad.'],
            ['question' => '¿Quién aprueba el manual de convivencia?', 'answer' => 'La Asamblea General de Propietarios.'],

            // 91-100: Mantenimiento, reformas y extras
            ['question' => '¿Puedo reformar el interior de mi apartamento sin permiso?', 'answer' => 'Si la reforma no afecta muros estructurales, tuberías maestras o la fachada, no requiere permiso de la copropiedad, pero sí curaduría en algunos casos.'],
            ['question' => '¿Qué pasa si al remodelar daño algo del vecino?', 'answer' => 'Usted asume toda la responsabilidad civil y económica de reparar los daños ocasionados por las obras en su inmueble privado.'],
            ['question' => '¿La administración tiene que pintar la fachada de mi balcón?', 'answer' => 'Siendo la fachada un bien común, el mantenimiento y pintura debe ser costeado y ejecutado por la copropiedad para mantener la uniformidad estética.'],
            ['question' => '¿Qué pasa con el mantenimiento de las cubiertas o tejados?', 'answer' => 'Son bienes comunes. La impermeabilización y mantenimiento le corresponde a la administración con recursos comunes.'],
            ['question' => '¿Quién vigila a las administradoras de propiedad horizontal?', 'answer' => 'Las Alcaldías Locales o Municipales llevan el registro y pueden sancionar. En casos contables, interviene la Junta Central de Contadores o tribunales.'],
            ['question' => '¿Cómo me entregan la administración de un edificio nuevo?', 'answer' => 'La constructora administra hasta vender el 51% de los coeficientes. Luego, debe convocar asamblea para nombrar administrador definitivo y entregar áreas comunes.'],
            ['question' => '¿Qué pasa si la constructora no cumple con la entrega de áreas comunes?', 'answer' => 'La copropiedad, a través de su administrador, debe requerir a la constructora y, si no hay respuesta, interponer demanda civil y/o queja ante la Superintendencia de Industria y Comercio.'],
            ['question' => '¿El administrador puede entrar a mi apartamento sin permiso?', 'answer' => 'Solo en caso de emergencia extrema (incendio, fuga grave) para evitar una tragedia mayor. De lo contrario, viola el derecho a la propiedad y privacidad.'],
            ['question' => '¿El conjunto puede ser demandado por un empleado que se accidente?', 'answer' => 'Sí. Si el conjunto contrata personal directo, debe tener Sistema de Gestión de Seguridad y Salud en el Trabajo (SG-SST). Si contrata empresas, debe exigir planillas de seguridad social.'],
            ['question' => '¿Dónde encuentro más información oficial sobre Propiedad Horizontal en 2026?', 'answer' => 'En el Ministerio de Vivienda, las Alcaldías Locales y consultando la Ley 675 de 2001 y jurisprudencia de la Corte Constitucional actualizada.']
        ];

        foreach ($faqs as $index => $faq) {
            Faq::create([
                'question' => $faq['question'],
                'answer' => $faq['answer'],
                'active' => 'Si',
                'useful_yes' => 0,
                'useful_no' => 0,
                'order_by' => $index + 1,
            ]);
        }
    }
}
