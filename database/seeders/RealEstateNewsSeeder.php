<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\CategoryPost;
use App\Models\AttributePost;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class RealEstateNewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 0. Eliminar las noticias anteriores
        $this->command->info("Eliminando noticias anteriores generadas...");
        Post::where('source', 'Consulta Mis Inmuebles S.A.S.')->forceDelete();

        // 1. Author
        $authorName = 'Fernando Andrés Pérez Alarcón';
        $author = User::where('name', 'like', "%Fernando%")->first();
        if (!$author) {
            $author = User::create([
                'name' => $authorName,
                'email' => 'fernando@consultamisinmuebles.com',
                'password' => bcrypt('password123'),
                'active' => 'Si'
            ]);
        }

        // 2. Category
        $category = CategoryPost::firstOrCreate(
            ['slug' => Str::slug('Noticias Inmobiliarias')],
            ['name' => 'Noticias Inmobiliarias', 'active' => 'Si', 'description' => 'Noticias del sector inmobiliario en Colombia.']
        );

        // 3. Attribute (Colombia)
        $attribute = AttributePost::firstOrCreate(
            ['slug' => Str::slug('Colombia')],
            ['name' => 'Colombia', 'active' => 'Si', 'characteristic' => 'País']
        );

        // 4. Logo path
        $logoPath = public_path('images/watermarks/MarcaAgua.png');

        // Batería de datos reales en español
        $topics = ['Vivienda VIS', 'Tasas de Interés', 'Arriendos', 'Inversión Inmobiliaria', 'Valorización', 'Sector Constructor', 'Subsidios', 'Propiedad Raíz', 'Bienes Raíces', 'Hipotecas'];
        $actions = ['experimenta un alza histórica', 'muestra signos de recuperación', 'se estabiliza este año', 'presenta nuevas oportunidades', 'enfrenta nuevos retos', 'atrae inversión extranjera', 'impulsa la economía', 'genera altas expectativas', 'mantiene su dinamismo', 'se transforma digitalmente'];

        $subtitles = [
            'Expertos analizan el impacto de las recientes políticas gubernamentales en el mercado de vivienda nueva y usada.',
            'Descubra cómo las variables macroeconómicas están dictando el ritmo de las ventas y los arrendamientos este trimestre.',
            'Un panorama detallado sobre las mejores zonas para invertir y garantizar una alta rentabilidad a mediano plazo.',
            'Los compradores se adaptan a las nuevas tasas de financiación mientras los constructores ajustan sus proyectos.',
            'El sector inmobiliario colombiano sigue siendo uno de los refugios favoritos para proteger el capital contra la inflación.'
        ];

        $paragraphsIntro = [
            'El mercado de bienes raíces en Colombia ha estado sujeto a importantes transformaciones en los últimos meses. Diferentes entidades financieras han venido ajustando sus tasas de interés hipotecarias, lo que representa un punto de inflexión para miles de familias que buscan adquirir su primera vivienda.',
            'Recientes informes del sector constructor revelan que la demanda por apartamentos en zonas urbanas principales sigue creciendo. A pesar de la incertidumbre económica, la compra sobre planos continúa siendo una opción muy atractiva para los inversionistas nacionales e internacionales.',
            'En materia de arrendamientos, las principales ciudades del país han reportado incrementos moderados de acuerdo con la inflación. Esto ha permitido que los propietarios mejoren su rentabilidad sin golpear desproporcionadamente el bolsillo de los inquilinos, logrando un equilibrio en el mercado.',
            'El lanzamiento de nuevos subsidios para vivienda de interés social (VIS) ha reactivado la esperanza de muchos colombianos. Constructores y gremios celebran estas medidas que prometen dinamizar la economía y reducir el déficit habitacional en diversas regiones del país.'
        ];

        $paragraphsBody = [
            'Analistas financieros coinciden en que la finca raíz sigue siendo un activo refugio por excelencia. "La valorización histórica de los inmuebles en zonas de expansión urbana ha superado el 8% anual, demostrando la resiliencia del sector", afirmó un reciente estudio de una reconocida firma inmobiliaria.',
            'Por otro lado, la digitalización ha jugado un papel crucial. Las plataformas de tecnología inmobiliaria (PropTech) han facilitado enormemente los procesos de búsqueda, aprobación de créditos y trámites notariales, reduciendo los tiempos de cierre de negocios a la mitad en comparación con la década anterior.',
            'Las tendencias arquitectónicas también han evolucionado. Los compradores ahora priorizan proyectos que cuenten con certificaciones de sostenibilidad ambiental, espacios de co-working integrados y zonas verdes amplias, dejando de lado los diseños tradicionales que no responden a las necesidades post-pandemia.',
            'Sin embargo, el reto de los altos costos de los materiales de construcción, especialmente el acero y el cemento, sigue presionando los márgenes de utilidad de los desarrolladores. Esto ha llevado a buscar alternativas más eficientes y metodologías de construcción industrializada para mantener la competitividad en precios.'
        ];

        $paragraphsConclusion = [
            'De cara al futuro, se espera que el Banco de la República continúe monitoreando la inflación para eventualmente relajar su política monetaria, lo cual se traduciría en créditos hipotecarios más asequibles y un impulso adicional a la venta de vivienda.',
            'En conclusión, el panorama para el sector es de optimismo moderado. Quienes cuenten con liquidez encontrarán excelentes oportunidades de inversión, especialmente en proyectos de usos mixtos que garantizan un flujo de caja constante a través de rentas cortas o tradicionales.',
            'Se recomienda a los futuros compradores asesorarse adecuadamente con profesionales del sector y comparar detenidamente las diferentes ofertas de financiación disponibles en la banca comercial antes de tomar una decisión de esta envergadura.',
            'En definitiva, la profesionalización del sector y las políticas de apoyo estatales serán determinantes para superar los desafíos estructurales y continuar construyendo país a través del desarrollo urbano ordenado y sostenible.'
        ];

        $startDate = Carbon::create(2022, 1, 1);
        $endDate = Carbon::now();

        $this->command->info("Generando 300 noticias reales en español...");

        for ($i = 1; $i <= 300; $i++) {
            $topic = $topics[array_rand($topics)];
            $action = $actions[array_rand($actions)];

            // Generate Title
            $title = "$topic en Colombia $action";

            $date = Carbon::createFromTimestamp(rand($startDate->timestamp, $endDate->timestamp));

            // Build coherent Spanish content
            $subtitle = $subtitles[array_rand($subtitles)];
            $intro = $paragraphsIntro[array_rand($paragraphsIntro)];
            $body = $paragraphsBody[array_rand($paragraphsBody)];
            $conclusion = $paragraphsConclusion[array_rand($paragraphsConclusion)];

            $fullContent = "<p>$intro</p><p>$body</p><p>$conclusion</p>";

            // The extract is just the intro slightly shortened
            $extract = Str::limit($intro, 190);

            // 1. Create the Post first without the image
            $post = Post::create([
                'title' => $title,
                'subtitle' => $subtitle,
                'published' => $date,
                'categorypost_id' => $category->id,
                'description' => $fullContent,
                'extract' => $extract,
                'source' => 'Consulta Mis Inmuebles S.A.S.',
                'link' => 'https://consultamisinmuebles.com/',
                'author_id' => $author->id,
                'active' => 'Si',
            ]);

            // 2. Generate the image using the actual Post ID
            $imageName = $post->id . '.png';
            $destinationPath = public_path('posts/images/' . $post->id . '/main');

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $imagePath = $destinationPath . '/' . $imageName;

            $this->generateDynamicImage($title, $imagePath, $logoPath);

            // 3. Update Post with the image name and dates
            $post->image = $imageName;
            $post->created_at = $date;
            $post->updated_at = $date;
            $post->timestamps = false;
            $post->save();

            // Attach attribute
            $post->attribute_posts()->attach($attribute->id);

            if ($i % 50 == 0) {
                $this->command->info("Generadas $i noticias.");
            }
        }

        $this->command->info("¡300 noticias generadas exitosamente!");
    }

    private function generateDynamicImage($title, $imagePath, $logoPath)
    {
        $width = 800;
        $height = 600;

        $baseImages = File::files(public_path('images/bases'));
        if (count($baseImages) > 0) {
            $baseImageFile = $baseImages[array_rand($baseImages)]->getPathname();
            $image = @imagecreatefrompng($baseImageFile);
            if (!$image) {
                $image = @imagecreatefromjpeg($baseImageFile);
            }
            if ($image) {
                // Resize base image to 800x600 and crop
                $bg = imagecreatetruecolor($width, $height);
                $w = imagesx($image);
                $h = imagesy($image);
                imagecopyresampled($bg, $image, 0, 0, 0, 0, $width, $height, $w, $h);
                imagedestroy($image);
                $image = $bg;
            } else {
                $image = imagecreatetruecolor($width, $height);
                imagefill($image, 0, 0, imagecolorallocate($image, 240, 240, 240));
            }
        } else {
            $image = imagecreatetruecolor($width, $height);
            imagefill($image, 0, 0, imagecolorallocate($image, 240, 240, 240));
        }

        // Add semi-transparent dark overlay for text readability
        $overlay = imagecreatetruecolor($width, $height);
        $black = imagecolorallocate($overlay, 0, 0, 0);
        imagefill($overlay, 0, 0, $black);
        imagecopymerge($image, $overlay, 0, 0, 0, 0, $width, $height, 65); // 65% opacity
        imagedestroy($overlay);

        $textColor = imagecolorallocate($image, 255, 255, 255); // White text

        // Load logo
        if (File::exists($logoPath)) {
            $logo = @imagecreatefrompng($logoPath);
            if ($logo) {
                imagealphablending($image, true);
                imagesavealpha($image, true);

                $logoWidth = imagesx($logo);
                $logoHeight = imagesy($logo);
                $newLogoWidth = 250;
                $newLogoHeight = ($logoHeight / $logoWidth) * $newLogoWidth;

                $logoX = ($width - $newLogoWidth) / 2;
                $logoY = 60;

                imagecopyresampled($image, $logo, $logoX, $logoY, 0, 0, $newLogoWidth, $newLogoHeight, $logoWidth, $logoHeight);
                imagedestroy($logo);
            }
        }

        $fontPath = public_path('fonts/Roboto-Bold.ttf');
        $fontSize = 32;

        if (File::exists($fontPath)) {
            // Use TTF
            $words = explode(' ', $title);
            $lines = [];
            $currentLine = '';
            foreach ($words as $word) {
                $testLine = $currentLine ? $currentLine . ' ' . $word : $word;
                $box = imagettfbbox($fontSize, 0, $fontPath, $testLine);
                $textWidth = $box[2] - $box[0];
                if ($textWidth > ($width - 80)) {
                    $lines[] = $currentLine;
                    $currentLine = $word;
                } else {
                    $currentLine = $testLine;
                }
            }
            if ($currentLine) {
                $lines[] = $currentLine;
            }

            $totalTextHeight = count($lines) * 50;
            $y = 280; // Adjusted for logo placement

            foreach ($lines as $line) {
                $box = imagettfbbox($fontSize, 0, $fontPath, $line);
                $textWidth = $box[2] - $box[0];
                $x = ($width - $textWidth) / 2;
                imagettftext($image, $fontSize, 0, $x, $y, $textColor, $fontPath, $line);
                $y += 50;
            }

            // Add source text
            $sourceText = "Consulta Mis Inmuebles S.A.S.";
            $box = imagettfbbox(14, 0, $fontPath, $sourceText);
            $x = ($width - ($box[2] - $box[0])) / 2;
            imagettftext($image, 14, 0, $x, $height - 40, $textColor, $fontPath, $sourceText);
        } else {
            // Fallback built-in font
            $font = 5;
            $words = explode(' ', $title);
            $lines = [];
            $currentLine = '';
            foreach ($words as $word) {
                if (strlen($currentLine . ' ' . $word) > 40) {
                    $lines[] = trim($currentLine);
                    $currentLine = $word;
                } else {
                    $currentLine .= ' ' . $word;
                }
            }
            if ($currentLine) {
                $lines[] = trim($currentLine);
            }

            $y = 300;
            foreach ($lines as $line) {
                $textWidth = strlen($line) * imagefontwidth($font);
                $x = ($width - $textWidth) / 2;
                imagestring($image, $font, $x, $y, $line, $textColor);
                $y += imagefontheight($font) + 10;
            }

            $sourceText = "Consulta Mis Inmuebles S.A.S.";
            $sourceX = ($width - (strlen($sourceText) * imagefontwidth($font))) / 2;
            imagestring($image, $font, $sourceX, $height - 40, $sourceText, $textColor);
        }

        imagepng($image, $imagePath);
        imagedestroy($image);
    }
}
