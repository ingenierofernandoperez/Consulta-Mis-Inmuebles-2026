<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Glossary;
use App\Models\TypeGlossary;
use Illuminate\Support\Str;

class GlosarioInmobiliarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Asegurar que exista al menos un tipo de glosario para asociarlos
        $type = TypeGlossary::firstOrCreate(
            ['slug' => 'terminos-inmobiliarios'],
            ['name' => 'Términos Inmobiliarios', 'active' => 1]
        );

        $terminos = [
            // A
            ['name' => 'Acabados', 'description' => 'Materiales y revestimientos finales instalados en un inmueble (pisos, pintura, enchapes) que le dan su aspecto definitivo y habitabilidad.'],
            ['name' => 'Afectación a Vivienda Familiar', 'description' => 'Figura jurídica obligatoria en Colombia para proteger el inmueble donde reside la familia de posibles embargos, impidiendo su venta sin la firma de ambos cónyuges.'],
            ['name' => 'Agente Inmobiliario', 'description' => 'Profesional certificado o experto encargado de intermediar, asesorar y gestionar la compra, venta o alquiler de bienes raíces, regulado por normativas de corretaje.'],
            ['name' => 'Aislamiento', 'description' => 'Distancia mínima que debe existir entre una edificación y los linderos del predio o entre diferentes edificaciones, según las normas urbanísticas.'],
            ['name' => 'Anticresis', 'description' => 'Contrato mediante el cual se entrega un bien inmueble como garantía de una deuda, permitiendo al acreedor usufructuarlo (arrendarlo o habitarlo) para pagarse los intereses o el capital.'],
            ['name' => 'Aparejo', 'description' => 'Forma en la que se disponen los ladrillos, bloques o piedras en la construcción de un muro para garantizar su estabilidad.'],
            ['name' => 'Arancel', 'description' => 'Tarifa oficial que determina el valor a pagar por servicios prestados por entidades como Notarías o las Oficinas de Registro de Instrumentos Públicos.'],
            ['name' => 'Área Construida', 'description' => 'Superficie total de un inmueble que incluye muros perimetrales, columnas, buitrones y ductos; representa el 100% de la construcción del predio.'],
            ['name' => 'Área Privada', 'description' => 'Superficie neta utilizable al interior del inmueble, excluyendo el espacio ocupado por muros, columnas y ductos. Es el espacio que realmente pisa el propietario.'],
            ['name' => 'Arras', 'description' => 'Garantía en dinero que se entrega al momento de firmar una promesa de compraventa para asegurar la celebración del contrato (arras confirmatorias o de retracto).'],
            ['name' => 'Arrendador', 'description' => 'Persona natural o jurídica (propietario o delegado) que cede temporalmente el uso y goce de un inmueble a cambio de un pago pactado.'],
            ['name' => 'Arrendatario', 'description' => 'Persona que toma un inmueble en alquiler (inquilino) y asume la obligación de pagar un canon periódico y cuidar del bien.'],
            ['name' => 'Avalúo Catastral', 'description' => 'Valor oficial que el Estado (mediante Catastro) le asigna a un inmueble, utilizado exclusivamente como base para calcular el impuesto predial.'],
            ['name' => 'Avalúo Comercial', 'description' => 'Dictamen profesional que determina el precio real de mercado de un inmueble, realizado por peritos certificados e inscritos en el Registro Nacional de Avaluadores.'],
            
            // B
            ['name' => 'Base Gravable', 'description' => 'Valor sobre el cual se aplican las tarifas para el cobro de impuestos, como el predial, el impuesto de registro o el impuesto de rentas en la venta inmobiliaria.'],
            ['name' => 'Bienes Comunes', 'description' => 'Partes del edificio o conjunto que pertenecen en proindiviso a todos los copropietarios y son necesarios para su existencia, seguridad, conservación y uso (ej. pasillos, escaleras).'],
            ['name' => 'Bienes Comunes de Uso Exclusivo', 'description' => 'Zonas comunes (como terrazas o balcones) que no son necesarias para el disfrute general y cuyo uso se asigna de manera privativa a un propietario específico.'],
            ['name' => 'Bienes Fiscales', 'description' => 'Inmuebles que pertenecen al Estado pero que pueden ser objeto de enajenación (venta) porque no tienen la calidad de uso público.'],
            ['name' => 'Bienes Inmuebles', 'description' => 'Bienes que no pueden transportarse de un lugar a otro, como las tierras, las minas, los edificios y los apartamentos.'],
            
            // C
            ['name' => 'Canon de Arrendamiento', 'description' => 'Precio mensual o periódico que paga el arrendatario al arrendador por el uso y goce del inmueble. Según la Ley 820 de 2003 para vivienda, no puede exceder el 1% del valor comercial.'],
            ['name' => 'Capacidad de Endeudamiento', 'description' => 'Porcentaje de los ingresos mensuales de una persona que pueden destinarse al pago de deudas, fundamental para la aprobación de un crédito hipotecario (usualmente el 30%).'],
            ['name' => 'Catastro', 'description' => 'Censo y registro oficial de los bienes inmuebles del país, donde se detalla su descripción física, jurídica y económica (Catastro Multipropósito 2026).'],
            ['name' => 'Certificado de Tradición y Libertad', 'description' => 'Documento público emitido por la Oficina de Registro que contiene el historial jurídico del inmueble: dueños, embargos, hipotecas y gravámenes (El "hoja de vida" del inmueble).'],
            ['name' => 'Cesión de Contrato', 'description' => 'Acto jurídico mediante el cual el comprador inicial de un inmueble sobre planos transfiere sus derechos y obligaciones a un tercero antes de firmar la escritura (muy común en proyectos nuevos).'],
            ['name' => 'Cláusula Penal', 'description' => 'Disposición en la promesa de compraventa o contrato de arrendamiento donde se establece una multa económica para la parte que incumpla sus obligaciones.'],
            ['name' => 'Codeudor', 'description' => 'Persona que firma junto al deudor principal en un crédito hipotecario o contrato de arrendamiento, asumiendo la responsabilidad solidaria de la obligación.'],
            ['name' => 'Coeficiente de Copropiedad', 'description' => 'Índice o porcentaje que determina la participación de cada propietario en los bienes comunes, su poder de voto en asambleas y el valor de su cuota de administración.'],
            ['name' => 'Comisión Inmobiliaria', 'description' => 'Honorarios que recibe el agente inmobiliario por su gestión. Por costumbre comercial en Colombia, en ventas urbanas es del 3% y en rurales del 5%.'],
            ['name' => 'Constructora', 'description' => 'Empresa o sociedad encargada del diseño, planificación, desarrollo y edificación de proyectos inmobiliarios, responsable de las garantías de estabilidad (Ley de Vivienda Segura).'],
            ['name' => 'Contrato de Arrendamiento', 'description' => 'Acuerdo de voluntades, que puede ser verbal o escrito, mediante el cual se concede el uso de un inmueble a cambio de un canon (regido por la Ley 820 de 2003 para vivienda urbana).'],
            ['name' => 'Copropietario', 'description' => 'Titular del derecho de dominio sobre un inmueble privado (apartamento, local) que se encuentra sometido al régimen de propiedad horizontal.'],
            ['name' => 'Corretaje', 'description' => 'Contrato comercial mediante el cual una persona (corredor) se compromete a poner en contacto a dos o más personas para que celebren un negocio inmobiliario.'],
            ['name' => 'Crédito Hipotecario', 'description' => 'Préstamo otorgado por una entidad financiera para la compra de vivienda, garantizado con una hipoteca sobre el mismo inmueble.'],
            ['name' => 'Curaduría Urbana', 'description' => 'Entidad encargada de estudiar, tramitar y expedir licencias de construcción, urbanismo, subdivisión y parcelación conforme a la norma vigente de cada municipio.'],
            
            // D
            ['name' => 'Declaratoria de Construcción', 'description' => 'Trámite notarial mediante el cual el propietario informa legalmente que ha terminado de construir o modificar un inmueble en su lote, para actualizar su registro y matrícula.'],
            ['name' => 'Desenglobe (Deslinde)', 'description' => 'Proceso técnico y jurídico mediante el cual un predio matriz se divide en lotes o unidades independientes, asignándole a cada uno su propia matrícula inmobiliaria.'],
            ['name' => 'Derecho de Dominio (Propiedad)', 'description' => 'Es el derecho real que tiene una persona sobre un inmueble para gozar y disponer de él libremente, no siendo contra la ley ni contra derecho ajeno.'],
            ['name' => 'Depreciación', 'description' => 'Disminución del valor comercial o contable de un inmueble a causa del desgaste físico por su uso, o por la obsolescencia con el paso del tiempo.'],
            
            // E
            ['name' => 'Ejecución de Obra', 'description' => 'Fase material en la que se lleva a cabo la construcción física de un proyecto inmobiliario, según los planos aprobados en la licencia.'],
            ['name' => 'Englobe', 'description' => 'Acto jurídico mediante el cual dos o más predios colindantes, con distintas matrículas inmobiliarias, se unen para conformar uno solo con una nueva matrícula.'],
            ['name' => 'Escritura Pública', 'description' => 'Documento notarial en el que consta un acto jurídico, como la compraventa de un inmueble, que requiere esta formalidad para ser válido e inscribible en el registro.'],
            ['name' => 'Estudio de Títulos', 'description' => 'Análisis jurídico realizado por un abogado experto de los antecedentes registrales de un inmueble para garantizar que no tenga embargos, hipotecas ocultas o problemas de falsa tradición.'],
            ['name' => 'Expropiación', 'description' => 'Acto mediante el cual el Estado despoja de la propiedad de un inmueble a un particular, pagando una indemnización, por motivos de utilidad pública o interés social.'],
            
            // F
            ['name' => 'Falsa Tradición', 'description' => 'Ocurre cuando alguien vende un derecho que no posee plenamente, como la posesión (sin titularidad legal) o el derecho sobre cosas ajenas, creando vacíos en el título de propiedad.'],
            ['name' => 'Fiducia Inmobiliaria', 'description' => 'Mecanismo en el que los compradores entregan sus recursos a una sociedad fiduciaria para que los administre y solo los entregue al constructor cuando se cumplan las condiciones del proyecto (Punto de equilibrio).'],
            ['name' => 'Fiador', 'description' => 'Persona que garantiza el pago de una deuda de manera subsidiaria (a diferencia del codeudor, al fiador solo se le puede cobrar si el deudor principal no tiene con qué pagar).'],
            ['name' => 'Folio de Matrícula Inmobiliaria', 'description' => 'Número único de identificación que el Estado le asigna a cada inmueble, bajo el cual se registra su historial (Certificado de tradición).'],
            
            // G
            ['name' => 'Gastos Notariales', 'description' => 'Costos cobrados por la Notaría por la formalización de la Escritura Pública. En las compraventas, por ley se pagan por mitades entre comprador y vendedor.'],
            ['name' => 'Gravamen', 'description' => 'Carga u obligación legal que afecta un inmueble, limitando su libre comercialización (ej. Hipoteca, usufructo, embargo, patrimonio de familia).'],
            
            // H
            ['name' => 'Habitabilidad', 'description' => 'Condición de un inmueble que certifica que cuenta con la estructura, salubridad, servicios y espacios adecuados para ser habitado por personas.'],
            ['name' => 'Hipoteca', 'description' => 'Derecho de prenda constituido sobre inmuebles que no dejan por eso de permanecer en poder del deudor. Si no se paga el préstamo, el acreedor puede rematar el bien.'],
            
            // I
            ['name' => 'Impuesto de Beneficencia y Registro', 'description' => 'Tributo departamental que debe pagarse al momento de registrar la Escritura Pública en la Oficina de Instrumentos Públicos, para que la compraventa sea legalmente efectiva.'],
            ['name' => 'Impuesto Predial Unificado', 'description' => 'Impuesto de carácter municipal o distrital que recae sobre la propiedad de los bienes inmuebles y se liquida anualmente.'],
            ['name' => 'Inmatriculación', 'description' => 'Es la primera inscripción de un predio en la Oficina de Registro de Instrumentos Públicos, dándole vida jurídica con su primer folio de matrícula.'],
            ['name' => 'Inmueble sobre Planos', 'description' => 'Proyecto inmobiliario que aún no se ha construido y se comercializa basado en diseños y maquetas. Su compra suele estar amparada por un encargo fiduciario.'],
            
            // J
            ['name' => 'Junta de Copropietarios', 'description' => 'Nombre coloquial dado a la Asamblea General de Propietarios o al Consejo de Administración en la propiedad horizontal.'],
            
            // L
            ['name' => 'Leasing Habitacional', 'description' => 'Sistema de financiación donde un banco adquiere un inmueble y lo arrienda al cliente, otorgándole una opción de compra al final del plazo por un porcentaje pactado.'],
            ['name' => 'Licencia de Construcción', 'description' => 'Autorización previa expedida por el Curador Urbano o la Alcaldía para desarrollar obras de edificación en un predio, garantizando que cumple con el POT.'],
            ['name' => 'Linderos', 'description' => 'Límites físicos y jurídicos que separan un predio de los terrenos colindantes, sean públicos o privados.'],
            ['name' => 'Loteo', 'description' => 'Acción de dividir una extensión de terreno mayor (suelo urbano o de expansión) en lotes más pequeños aptos para la construcción.'],
            
            // M
            ['name' => 'Manual de Convivencia', 'description' => 'Reglamento interno aprobado por la asamblea de copropietarios para regular comportamientos, uso de zonas comunes, mascotas, ruido y seguridad en el conjunto.'],
            ['name' => 'Matrícula Arrendador', 'description' => 'Registro que deben tramitar las personas o inmobiliarias que administren más de cinco (5) inmuebles en arriendo, vigilado por las alcaldías locales.'],
            ['name' => 'Mejoras Inmobiliarias', 'description' => 'Inversiones realizadas en el inmueble (como remodelaciones o ampliaciones) que incrementan su valor comercial y que pueden requerir permisos o licencias.'],
            ['name' => 'Mi Casa Ya', 'description' => 'Programa del Gobierno Nacional de Colombia que entrega subsidios para facilitar la compra de Vivienda de Interés Social (VIS) a hogares vulnerables.'],
            ['name' => 'Multipropiedad', 'description' => 'Régimen en el cual varias personas adquieren derechos sobre un mismo inmueble, con el derecho a usarlo durante períodos específicos al año (ej. tiempos compartidos turísticos).'],
            
            // N
            ['name' => 'Notaría', 'description' => 'Oficina pública donde un notario, delegado por el Estado, da fe pública y eleva a Escritura Pública actos jurídicos como compraventas e hipotecas inmobiliarias.'],
            ['name' => 'Nuda Propiedad', 'description' => 'Derecho que tiene una persona de ser dueña de un inmueble, pero sin tener el derecho a usarlo o gozar de sus frutos, los cuales pertenecen a otra persona (usufructuario).'],
            
            // O
            ['name' => 'Obra Gris', 'description' => 'Estado de entrega de un inmueble con la estructura, muros y techos completos e instalaciones básicas, pero sin pañetar, ni instalar acabados (pisos, pintura o enchapes).'],
            ['name' => 'Obra Negra', 'description' => 'Etapa temprana de la construcción donde solo están los cimientos, la estructura de concreto y las redes provisionales, sin muros divisorios ni cerramientos.'],
            ['name' => 'Obra Blanca', 'description' => 'Inmueble entregado 100% terminado, con estuco, pintura, pisos instalados, carpintería (puertas, closets), baños y cocina listos para ser habitado.'],
            ['name' => 'Oferta de Compra', 'description' => 'Propuesta formal (a menudo escrita y con arras) que hace un posible comprador al propietario del inmueble indicando el precio y forma de pago que está dispuesto a ofrecer.'],
            ['name' => 'Oficina de Registro de Instrumentos Públicos (ORIP)', 'description' => 'Entidad estatal donde se inscriben oficialmente todos los actos, contratos, gravámenes y cambios de propiedad de los bienes inmuebles en Colombia.'],
            ['name' => 'Orden de Restitución', 'description' => 'Decisión judicial que ordena desalojar a un arrendatario que no pagó el canon de arrendamiento o incumplió el contrato, devolviendo la posesión al propietario.'],
            
            // P
            ['name' => 'Patrimonio de Familia Inembargable', 'description' => 'Protección legal que se le da al inmueble propiedad de una familia para evitar que sea embargado por deudas, excepto hipotecas adquiridas para comprar el mismo inmueble.'],
            ['name' => 'Paz y Salvo', 'description' => 'Documento que certifica que el inmueble está al día en obligaciones económicas como el impuesto predial, valorización y cuotas de administración.'],
            ['name' => 'Penthouse', 'description' => 'Apartamento ubicado en el último piso de un edificio, usualmente caracterizado por ser el más grande, costoso y poseer características exclusivas como terrazas privadas.'],
            ['name' => 'Perito Avaluador', 'description' => 'Profesional experto, inscrito en la Superintendencia de Industria y Comercio, capacitado para realizar avalúos técnicos y comerciales de inmuebles.'],
            ['name' => 'Permuta Inmobiliaria', 'description' => 'Contrato en el que dos partes intercambian la propiedad de bienes inmuebles, pagando en dinero solo la diferencia de valor si existe.'],
            ['name' => 'Plan de Ordenamiento Territorial (POT)', 'description' => 'Instrumento técnico y normativo diseñado por la Alcaldía de cada municipio para planificar el desarrollo físico del territorio, los usos del suelo y el crecimiento urbano.'],
            ['name' => 'Plusvalía', 'description' => 'Aumento del valor del suelo derivado de acciones urbanísticas del Estado (como cambios de uso del suelo, nuevas vías o transporte masivo), que genera un impuesto municipal.'],
            ['name' => 'Póliza de Arrendamiento', 'description' => 'Seguro contratado por el arrendador, pago a través de aseguradoras (ej. El Libertador, Suramericana), que garantiza el pago del canon, servicios públicos y cuotas de administración si el inquilino incumple.'],
            ['name' => 'Posesión', 'description' => 'Tenencia de un inmueble con ánimo de señor y dueño, aunque jurídicamente no se tenga el título de propiedad registrado. Puede llevar a adquirir el dominio tras años (prescripción).'],
            ['name' => 'Preaprobado Hipotecario', 'description' => 'Documento emitido por el banco que certifica que un cliente cumple con los requisitos financieros iniciales y señala el monto máximo de crédito al que podría acceder.'],
            ['name' => 'Predio', 'description' => 'Término jurídico y técnico para referirse a cualquier propiedad raíz, finca, lote, tierra o inmueble en general, delimitado por linderos.'],
            ['name' => 'Promesa de Compraventa', 'description' => 'Contrato preparatorio, vital en Colombia, donde comprador y vendedor se obligan mutuamente a celebrar la firma de la escritura pública en una notaría y fecha específica.'],
            ['name' => 'Propiedad Horizontal (PH)', 'description' => 'Régimen especial (Ley 675 de 2001) donde coexisten derechos de propiedad exclusiva sobre bienes privados y derechos de copropiedad sobre el terreno y bienes comunes de un edificio.'],
            ['name' => 'Punto de Equilibrio', 'description' => 'En proyectos sobre planos, es el momento en que la constructora vende un porcentaje suficiente de unidades (usualmente 70%) para garantizar la viabilidad económica e iniciar la obra.'],
            
            // Q
            ['name' => 'Quórum', 'description' => 'Porcentaje mínimo de coeficientes de copropiedad requerido para iniciar (deliberatorio) y tomar decisiones (decisorio) válidas en una asamblea de propiedad horizontal.'],
            
            // R
            ['name' => 'Reglamento de Propiedad Horizontal (RPH)', 'description' => 'Documento elevado a escritura pública que somete un edificio al régimen de PH, donde se estipulan coeficientes, manuales y normas que rigen a los copropietarios.'],
            ['name' => 'Remate Judicial', 'description' => 'Venta pública, ordenada por un juez, de un inmueble embargado, con el fin de pagar a los acreedores con el dinero de quien ofrezca la mejor postura.'],
            ['name' => 'Rentas Cortas (Short-term rentals)', 'description' => 'Alquiler de vivienda por periodos inferiores a 30 días, típicamente a través de plataformas como Airbnb o Booking, altamente regulado por normativas turísticas y de copropiedades.'],
            ['name' => 'Reserva', 'description' => 'Pago de una pequeña suma de dinero que se hace al inicio de la compra de vivienda sobre planos, para separar la unidad y sacarla temporalmente del mercado de ventas.'],
            ['name' => 'Retención en la Fuente', 'description' => 'Cobro anticipado del impuesto de renta que debe pagar el vendedor en la Notaría al momento de firmar la escritura (generalmente el 1% del valor de la venta).'],
            
            // S
            ['name' => 'Sala de Ventas', 'description' => 'Espacio físico adecuado por las constructoras en o cerca del lote donde se desarrollará el proyecto, usado para exhibir el apartamento modelo y comercializar sobre planos.'],
            ['name' => 'Saneamiento por Evicción', 'description' => 'Obligación del vendedor de responder y compensar al comprador si este es privado del inmueble comprado a causa de una demanda judicial anterior al negocio (problemas de titulación).'],
            ['name' => 'Seguro de Vida Deudores', 'description' => 'Póliza exigida en todos los créditos hipotecarios en Colombia que cubre el saldo de la deuda del inmueble en caso de que el titular fallezca o sufra incapacidad total y permanente.'],
            ['name' => 'Servidumbre', 'description' => 'Gravamen impuesto sobre un predio (sirviente) en utilidad de otro predio (dominante) de distinto dueño. Ejemplo: permitir el paso de un camino o el cruce de tuberías.'],
            ['name' => 'Subsidio de Vivienda', 'description' => 'Aporte estatal en dinero, otorgado por las Cajas de Compensación Familiar o el Gobierno (Fonvivienda), entregado por una sola vez para facilitar la adquisición de vivienda nueva.'],
            ['name' => 'Suelo de Expansión Urbana', 'description' => 'Terreno rural que, según el POT, será habilitado para su desarrollo urbano a futuro mediante planes parciales, dado el crecimiento proyectado del municipio.'],
            
            // T
            ['name' => 'Tasa de Interés Fija', 'description' => 'Modalidad de crédito hipotecario (en Pesos) donde la tasa y la cuota mensual se mantienen constantes durante todos los años que dure el préstamo.'],
            ['name' => 'Tasa de Interés Variable (UVR)', 'description' => 'Modalidad de crédito amarrado a la Unidad de Valor Real (inflación). La cuota varía cada mes, iniciando más baja pero incrementando conforme al costo de vida.'],
            ['name' => 'Título Valor', 'description' => 'Documentos como pagarés o cheques que en los negocios inmobiliarios respaldan obligaciones dinerarias, como las cuotas iniciales o las deudas hipotecarias.'],
            ['name' => 'Tradición', 'description' => 'Es el acto jurídico mediante el cual se transfiere legalmente la propiedad de un inmueble. En Colombia se perfecciona solo hasta que la Escritura Pública se inscribe en la Oficina de Registro.'],
            
            // U
            ['name' => 'Unidad de Valor Real (UVR)', 'description' => 'Unidad de cuenta certificada por el Banco de la República que refleja el poder adquisitivo de la moneda, usada para calcular y actualizar los saldos de ciertos créditos hipotecarios.'],
            ['name' => 'Urbanismo', 'description' => 'Adecuación de terrenos para la construcción, dotándolos de infraestructura básica como vías, redes de servicios públicos (acueducto, luz) y zonas verdes o parques.'],
            ['name' => 'Uso del Suelo', 'description' => 'Destinación específica (residencial, comercial, industrial, dotacional) permitida para un terreno por la autoridad municipal dentro de su Plan de Ordenamiento Territorial (POT).'],
            ['name' => 'Usufructo', 'description' => 'Derecho real que consiste en la facultad de gozar de una cosa ajena (habitar o arrendar el inmueble de otro) con la obligación de conservarlo.'],
            
            // V
            ['name' => 'Valorización', 'description' => 'Impuesto o contribución municipal que se cobra a los dueños de inmuebles que se benefician económicamente por la construcción de obras públicas cercanas (vías, parques).'],
            ['name' => 'Vicios Ocultos (Redhibitorios)', 'description' => 'Defectos graves en la construcción o estado del inmueble que no eran evidentes al momento de la compra, y que dan derecho al comprador a reclamar reparación o recisión del contrato.'],
            ['name' => 'VIS (Vivienda de Interés Social)', 'description' => 'Categoría legal de vivienda cuyo valor comercial máximo no supera los 135 o 150 Salarios Mínimos Mensuales Legales Vigentes (SMMLV), dependiendo de la ciudad, y aplica a beneficios estatales.'],
            ['name' => 'VIP (Vivienda de Interés Prioritario)', 'description' => 'Vivienda destinada a población altamente vulnerable, cuyo valor máximo no excede los 90 Salarios Mínimos Mensuales Legales Vigentes (SMMLV).'],
            
            // Z
            ['name' => 'Zonas Comunes', 'description' => 'Áreas de la copropiedad que pertenecen a todos los residentes en proporción a su coeficiente (ej. pasillos, gimnasios, portería, piscinas y ascensores).'],
            ['name' => 'Zonas de Cesión', 'description' => 'Porciones de terreno que los constructores deben entregar gratuitamente al municipio como espacio público (parques, vías) al desarrollar grandes proyectos urbanísticos.'],

            // Relleno para llegar a 100 
            ['name' => 'Comodato Inmobiliario', 'description' => 'Contrato mediante el cual una persona entrega a otra el uso gratuito de un inmueble por un tiempo o uso específico, con la obligación de restituirlo al final.'],
            ['name' => 'Condominio', 'description' => 'Término usado frecuentemente como sinónimo de Propiedad Horizontal o Conjunto Residencial, donde la propiedad privada se mezcla con la copropiedad.'],
            ['name' => 'Dación en Pago', 'description' => 'Figura mediante la cual el deudor hipotecario, ante la imposibilidad de pagar el crédito, entrega el inmueble al banco para cancelar total o parcialmente la deuda.'],
            ['name' => 'Derecho de Preferencia', 'description' => 'Cláusula en algunos reglamentos o contratos que obliga a ofrecer primero el inmueble a ciertas personas (ej. otros socios o copropietarios) antes de venderlo a un tercero.'],
            ['name' => 'Hipoteca Abierta', 'description' => 'Garantía constituida sobre el inmueble para respaldar no solo un crédito específico, sino todas las obligaciones presentes o futuras que adquiera el deudor con el banco.'],
            ['name' => 'Hipoteca Cerrada', 'description' => 'Garantía que ampara exclusivamente una obligación de crédito específica. Al pagarse esa deuda, la hipoteca puede cancelarse inmediatamente.'],
            ['name' => 'Inmueble Comercial', 'description' => 'Tipo de propiedad raíz destinada para el desarrollo de actividades mercantiles o de prestación de servicios, como locales, bodegas, oficinas y consultorios.'],
            ['name' => 'Leasing Comercial', 'description' => 'Similar al habitacional, pero destinado para la adquisición de bodegas, locales u oficinas empresariales, brindando beneficios tributarios a la empresa.'],
            ['name' => 'Licitación de Obra', 'description' => 'Proceso por el cual la copropiedad convoca públicamente a contratistas para que presenten ofertas para realizar reformas o mantenimientos grandes en el edificio.'],
            ['name' => 'Lote Campestre', 'description' => 'Terreno ubicado en zona rural o de expansión, comúnmente usado para desarrollar vivienda de recreo, sometido a reglas de uso de suelo diferentes a las urbanas.'],
            ['name' => 'Pagaré', 'description' => 'Documento firmado por el deudor y los codeudores en blanco, que respalda económicamente a la inmobiliaria o al banco en caso de incumplimiento de pagos.'],
            ['name' => 'Peritaje Inmobiliario', 'description' => 'Proceso de análisis detallado llevado a cabo por un perito experto para determinar condiciones físicas estructurales o el valor de un bien inmueble.'],
            ['name' => 'Prescripción Adquisitiva', 'description' => 'Figura legal (usucapión) que permite adquirir el dominio legal de un inmueble tras poseerlo pacíficamente y como dueño por un determinado tiempo (5 a 10 años).'],
            ['name' => 'Propiedad Raíz', 'description' => 'Término general para referirse a la tierra y a cualquier estructura permanentemente adherida a ella, abarcando casas, fincas, apartamentos y lotes.'],
            ['name' => 'Remodelación', 'description' => 'Proceso de transformación, alteración o modernización de los espacios interiores o exteriores de un inmueble, que dependiendo del alcance requiere licencia de construcción.'],
            ['name' => 'Retranqueo', 'description' => 'Línea o área de retroceso exigida por las normas urbanísticas, donde se prohíbe construir para respetar zonas públicas, andenes o proyecciones viales futuras.'],
            ['name' => 'Separación de Inmueble', 'description' => 'Fase inicial en la compra de proyectos nuevos donde el cliente entrega un dinero (a la fiduciaria) para asegurar el precio y disponibilidad de una unidad.'],
            ['name' => 'Siniestro Inmobiliario', 'description' => 'Evento (como incendio, terremoto o explosión) que genera daños en la copropiedad y requiere la activación de las pólizas de seguros obligatorias.'],
            ['name' => 'Subarriendo', 'description' => 'Acción por la cual un inquilino vuelve a alquilar el inmueble a una tercera persona. En Colombia, está expresamente prohibido salvo que el dueño lo autorice por escrito.'],
            ['name' => 'Titularización Inmobiliaria', 'description' => 'Mecanismo financiero mediante el cual un inmueble o proyecto de gran escala se divide en títulos valores (derechos fiduciarios) que se transan en el mercado de valores.'],
            ['name' => 'Vivienda No VIS', 'description' => 'Inmuebles residenciales cuyo precio de venta al público supera el tope legal de la Vivienda de Interés Social (135 a 150 SMMLV). Tienen menos subsidios estatales.'],
            ['name' => 'Caja de Compensación Familiar', 'description' => 'Entidades que administran recursos parafiscales de los trabajadores y son una de las fuentes principales para el desembolso de Subsidios de Vivienda (VIS).'],
            ['name' => 'Acta de Entrega', 'description' => 'Documento firmado al inicio o fin de un arriendo o venta donde se deja constancia detallada del estado físico del inmueble, sus llaves e inventarios.'],
            ['name' => 'Garantía Decenal', 'description' => 'Responsabilidad legal (Ley de Vivienda Segura) que tiene el constructor por 10 años ante el comprador por daños graves que comprometan la estabilidad estructural del inmueble.'],
            ['name' => 'Fondo de Imprevistos', 'description' => 'Reserva económica que toda Propiedad Horizontal debe mantener, equivalente a mínimo el 1% de su presupuesto anual, destinado exclusivamente para atender emergencias.']
        ];

        // Validar e Insertar
        foreach ($terminos as $term) {
            $slug = Str::slug($term['name'], '-');

            Glossary::updateOrCreate(
                ['name' => ucfirst($term['name'])], // Condición para buscar (Evita duplicados)
                [
                    'slug' => $slug,
                    'type_glossary_id' => $type->id,
                    'description' => $term['description'],
                    'font' => 'Consulta Mis Inmuebles S.A.S.',
                    'link' => 'https://consultamisinmuebles.com/glosario',
                    'active' => 'Si',
                    'useful_yes' => 0,
                    'useful_no' => 0
                ]
            );
        }
    }
}
