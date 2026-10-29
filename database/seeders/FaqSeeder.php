<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faqs = [
            [
                'question' => '¿Cuál es la proyección de la tasa de interés para créditos hipotecarios en Colombia durante 2026?',
                'answer' => '<p>Para el año 2026, el Banco de la República ha estabilizado las tasas de referencia tras los picos inflacionarios de años anteriores. Se espera que las tasas de interés para créditos hipotecarios oscilen entre el <strong>10% y el 12% Efectivo Anual (E.A.)</strong>, ofreciendo mejores condiciones para nuevos compradores en comparación con el periodo 2023-2024. Recomendamos consultar directamente con las entidades bancarias para conocer las ofertas de tasas fijas a largo plazo.</p>',
                'active' => 'Si',
                'useful_yes' => 0,
                'useful_no' => 0,
            ],
            [
                'question' => '¿Cómo funcionan los subsidios de vivienda "Mi Casa Ya" en 2026?',
                'answer' => '<p>El programa <strong>Mi Casa Ya</strong> mantiene su enfoque en la asignación de subsidios mediante la focalización por el Sisbén IV. Para 2026, las familias clasificadas entre los grupos A1 y D20 pueden acceder a subsidios para la cuota inicial de viviendas VIS y VIP, además de la cobertura a la tasa de interés por 7 años. Es indispensable que la vivienda cuente con un avance de obra avanzado o esté lista para entrega al momento de solicitar el desembolso.</p>',
                'active' => 'Si',
                'useful_yes' => 0,
                'useful_no' => 0,
            ],
            [
                'question' => '¿Qué impacto tienen las nuevas regulaciones de alquiler turístico (tipo Airbnb) en los inmuebles?',
                'answer' => '<p>Con la normativa actualizada de turismo y copropiedades que entró en plena vigencia para 2026, cualquier propietario que desee destinar su inmueble a renta por días o cortas estancias debe contar con la <strong>autorización explícita en el reglamento de propiedad horizontal</strong>. Además, es obligatorio mantener activo y actualizado el Registro Nacional de Turismo (RNT). Los edificios que no aprueben este uso en asamblea pueden imponer multas a los infractores.</p>',
                'active' => 'Si',
                'useful_yes' => 0,
                'useful_no' => 0,
            ],
            [
                'question' => '¿Existen beneficios por comprar proyectos de vivienda sostenible en Colombia?',
                'answer' => '<p>Sí. La compra de viviendas con certificaciones de sostenibilidad como <strong>EDGE o LEED</strong> trae beneficios significativos en 2026. Los bancos ofrecen líneas de crédito "verde" con tasas de interés reducidas (hasta 1% o 2% menores que la tasa estándar). Además, algunos municipios otorgan descuentos en el pago del impuesto predial durante los primeros años para los inmuebles que demuestren eficiencia en el consumo de agua y energía.</p>',
                'active' => 'Si',
                'useful_yes' => 0,
                'useful_no' => 0,
            ],
            [
                'question' => '¿Cuáles son las proyecciones de valorización inmobiliaria en las principales ciudades para 2026?',
                'answer' => '<p>El mercado inmobiliario en 2026 presenta una valorización moderada pero constante. Ciudades principales como <strong>Medellín</strong> y <strong>Bogotá</strong> muestran valorizaciones anuales estimadas entre el 5% y el 8%, impulsadas por proyectos de renovación urbana y nuevas líneas de transporte masivo. Sin embargo, ciudades intermedias como <em>Pereira</em>, <em>Bucaramanga</em> y la <em>Sabana de Bogotá</em> están reportando las tasas de apreciación más altas debido a la creciente demanda de espacios más amplios y calidad de vida.</p>',
                'active' => 'Si',
                'useful_yes' => 0,
                'useful_no' => 0,
            ]
        ];

        \App\Models\Faq::truncate();

        foreach ($faqs as $faq) {
            \App\Models\Faq::create($faq);
        }
    }
}
