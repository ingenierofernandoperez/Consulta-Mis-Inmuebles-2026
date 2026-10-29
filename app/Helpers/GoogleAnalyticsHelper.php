<?php

namespace App\Helpers;

use Google\Analytics\Data\V1beta\Client\BetaAnalyticsDataClient;
use Google\Analytics\Data\V1beta\DateRange;
use Google\Analytics\Data\V1beta\Dimension;
use Google\Analytics\Data\V1beta\Metric;

class GoogleAnalyticsHelper
{
    /**
     * Executes a Google Analytics 4 report request.
     *
     * @param array $metrics Array of metric names (e.g. ['activeUsers'])
     * @param array $dimensions Array of dimension names (e.g. ['pagePath'])
     * @param string $startDate Start date (e.g. '7daysAgo', '2023-01-01')
     * @param string $endDate End date (e.g. 'today')
     * @return array
     */
    public static function runReport(array $metrics, array $dimensions = [], string $startDate = '28daysAgo', string $endDate = 'today')
    {
        $property_id = env('GA4_PROPERTY_ID');
        $credentialsPath = storage_path('app/analytics/credentials.json');

        if (!$property_id || !file_exists($credentialsPath)) {
            // Retornamos data de ejemplo / vacía si no hay credenciales (Esqueleto)
            return self::getSkeletonData($metrics, $dimensions);
        }

        putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $credentialsPath);

        try {
            $client = new BetaAnalyticsDataClient();

            $gaMetrics = [];
            foreach ($metrics as $metric) {
                $gaMetrics[] = new Metric(['name' => $metric]);
            }

            $gaDimensions = [];
            foreach ($dimensions as $dimension) {
                $gaDimensions[] = new Dimension(['name' => $dimension]);
            }

            $request = new \Google\Analytics\Data\V1beta\RunReportRequest([
                'property' => 'properties/' . $property_id,
                'date_ranges' => [
                    new DateRange([
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                    ]),
                ],
                'dimensions' => $gaDimensions,
                'metrics' => $gaMetrics,
            ]);
            $response = $client->runReport($request);

            $result = [];
            foreach ($response->getRows() as $row) {
                $item = [];
                // Mapear Dimensiones
                foreach ($row->getDimensionValues() as $index => $dimensionValue) {
                    $dimName = $gaDimensions[$index]->getName();
                    $item[$dimName] = $dimensionValue->getValue();
                }
                // Mapear Métricas
                foreach ($row->getMetricValues() as $index => $metricValue) {
                    $metName = $gaMetrics[$index]->getName();
                    $item[$metName] = $metricValue->getValue();
                }
                $result[] = $item;
            }

            return $result;

        } catch (\Exception $e) {
            \Log::error('Error fetching GA4 data: ' . $e->getMessage());
            return self::getSkeletonData($metrics, $dimensions, true);
        }
    }

    /**
     * Generates dummy skeleton data when GA API is not configured or fails.
     */
    private static function getSkeletonData(array $metrics, array $dimensions, bool $isError = false)
    {
        $dummyRows = [];
        // Creamos un par de filas de ejemplo
        for ($i = 1; $i <= 5; $i++) {
            $row = [];
            foreach ($dimensions as $dim) {
                if ($dim == 'browser') {
                    $row[$dim] = ['Chrome', 'Firefox', 'Safari', 'Edge', 'Opera'][$i-1];
                } elseif ($dim == 'country') {
                    $row[$dim] = ['Colombia', 'Mexico', 'Argentina', 'Chile', 'Peru'][$i-1];
                } elseif ($dim == 'pagePath') {
                    $row[$dim] = ['/inicio', '/propiedades', '/contacto', '/nosotros', '/blog'][$i-1];
                } else {
                    $row[$dim] = "Muestra {$dim} {$i}";
                }
            }
            foreach ($metrics as $met) {
                $row[$met] = rand(10, 1000);
            }
            $dummyRows[] = $row;
        }

        // Si es un error, lo logueamos en el array también para el front
        if ($isError) {
            $dummyRows[0]['error'] = 'Error de conexión con GA4. Mostrando datos esqueleto.';
        } elseif (!env('GA4_PROPERTY_ID')) {
            $dummyRows[0]['warning'] = 'GA4_PROPERTY_ID no está configurado. Mostrando datos esqueleto.';
        } else {
            $dummyRows[0]['warning'] = 'Credenciales no encontradas en storage/app/analytics/credentials.json. Mostrando datos esqueleto.';
        }

        return $dummyRows;
    }
}
