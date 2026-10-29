<?php

namespace App\Services;

use Google\Analytics\Data\V1beta\Client\BetaAnalyticsDataClient;
use Google\Analytics\Data\V1beta\DateRange;
use Google\Analytics\Data\V1beta\Dimension;
use Google\Analytics\Data\V1beta\Metric;
use Google\Analytics\Data\V1beta\FilterExpression;
use Google\Analytics\Data\V1beta\FilterExpressionList;
use Google\Analytics\Data\V1beta\Filter;
use Google\Analytics\Data\V1beta\Filter\StringFilter;
use Google\Analytics\Data\V1beta\Filter\StringFilter\MatchType;

class GoogleAnalyticsService
{
    protected $client;
    protected $property_id;

    public function __construct()
    {
        $credentialsPath = storage_path('app/analytics/credentials.json');

        if (file_exists($credentialsPath)) {
            putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $credentialsPath);
            $this->client = new BetaAnalyticsDataClient();
            $this->property_id = env('GA4_PROPERTY_ID');
        }
    }

    /**
     * Get total page views for a specific URI path from GA4
     *
     * @param string $pagePath (e.g., /detalle-de-inmueble/slug)
     * @return int
     */
    public function getPageViews(string $pagePath): int
    {
        if (!$this->client || !$this->property_id) {
            return 0;
        }

        try {
            $request = new \Google\Analytics\Data\V1beta\RunReportRequest([
                'property' => 'properties/' . $this->property_id,
                'date_ranges' => [
                    new DateRange([
                        'start_date' => '2020-01-01',
                        'end_date' => 'today',
                    ]),
                ],
                'dimensions' => [
                    new Dimension([
                        'name' => 'pagePath',
                    ]),
                ],
                'metrics' => [
                    new Metric([
                        'name' => 'screenPageViews',
                    ])
                ],
                'dimension_filter' => new FilterExpression([
                    'filter' => new Filter([
                        'field_name' => 'pagePath',
                        'string_filter' => new StringFilter([
                            'match_type' => MatchType::BEGINS_WITH,
                            'value' => $pagePath
                        ])
                    ])
                ])
            ]);
            $response = $this->client->runReport($request);

            $views = 0;
            foreach ($response->getRows() as $row) {
                $views += (int) $row->getMetricValues()[0]->getValue();
            }

            return $views;
        } catch (\Exception $e) {
            \Log::error('Error fetching GA4 views: ' . $e->getMessage());
            return 0;
        }
    }
    public function getDashboardStats(): array
    {
        if (!$this->client || !$this->property_id) {
            return ['sessions' => 0, 'pageViews' => 0, 'activeUsers' => 0];
        }

        try {
            $request = new \Google\Analytics\Data\V1beta\RunReportRequest([
                'property' => 'properties/' . $this->property_id,
                'date_ranges' => [
                    new DateRange([
                        'start_date' => '30daysAgo',
                        'end_date' => 'today',
                    ]),
                ],
                'metrics' => [
                    new Metric(['name' => 'sessions']),
                    new Metric(['name' => 'screenPageViews']),
                    new Metric(['name' => 'activeUsers']),
                    new Metric(['name' => 'averageSessionDuration']),
                    new Metric(['name' => 'engagementRate']),
                ],
            ]);
            $response = $this->client->runReport($request);

            $stats = [
                'sessions' => 0, 
                'pageViews' => 0, 
                'activeUsers' => 0,
                'averageSessionDuration' => 0,
                'engagementRate' => 0
            ];
            foreach ($response->getRows() as $row) {
                $stats['sessions'] = (int) $row->getMetricValues()[0]->getValue();
                $stats['pageViews'] = (int) $row->getMetricValues()[1]->getValue();
                $stats['activeUsers'] = (int) $row->getMetricValues()[2]->getValue();
                $stats['averageSessionDuration'] = (float) $row->getMetricValues()[3]->getValue();
                $stats['engagementRate'] = (float) $row->getMetricValues()[4]->getValue();
            }

            return $stats;
        } catch (\Throwable $e) {
            \Log::error('Error fetching GA4 Dashboard Stats: ' . $e->getMessage());
            return [
                'sessions' => 0, 
                'pageViews' => 0, 
                'activeUsers' => 0,
                'averageSessionDuration' => 0,
                'engagementRate' => 0
            ];
        }
    }

    /**
     * Get top pages (properties)
     *
     * @param int $limit
     * @return array
     */
    public function getTopPages(int $limit = 10): array
    {
        if (!$this->client || !$this->property_id) {
            return [];
        }

        try {
            $request = new \Google\Analytics\Data\V1beta\RunReportRequest([
                'property' => 'properties/' . $this->property_id,
                'date_ranges' => [
                    new DateRange([
                        'start_date' => '2020-01-01',
                        'end_date' => 'today',
                    ]),
                ],
                'dimensions' => [
                    new Dimension(['name' => 'pageTitle']),
                    new Dimension(['name' => 'pagePath']),
                ],
                'metrics' => [
                    new Metric(['name' => 'screenPageViews']),
                ],
                'dimension_filter' => new FilterExpression([
                    'not_expression' => new FilterExpression([
                        'filter' => new Filter([
                            'field_name' => 'pagePath',
                            'string_filter' => new StringFilter([
                                'match_type' => MatchType::BEGINS_WITH,
                                'value' => '/administracion'
                            ])
                        ])
                    ])
                ]),
                'order_bys' => [
                    new \Google\Analytics\Data\V1beta\OrderBy([
                        'metric' => new \Google\Analytics\Data\V1beta\OrderBy\MetricOrderBy([
                            'metric_name' => 'screenPageViews'
                        ]),
                        'desc' => true
                    ])
                ],
                'limit' => $limit
            ]);

            $response = $this->client->runReport($request);

            $topPages = [];
            foreach ($response->getRows() as $row) {
                $topPages[] = [
                    'title' => $row->getDimensionValues()[0]->getValue(),
                    'path' => $row->getDimensionValues()[1]->getValue(),
                    'views' => (int) $row->getMetricValues()[0]->getValue()
                ];
            }

            return $topPages;
        } catch (\Throwable $e) {
            \Log::error('Error fetching GA4 Top Pages: ' . $e->getMessage());
            return [];
        }
    }
    public function getTopCountries(int $limit = 5): array
    {
        if (!$this->client || !$this->property_id) {
            return [];
        }

        try {
            $request = new \Google\Analytics\Data\V1beta\RunReportRequest([
                'property' => 'properties/' . $this->property_id,
                'date_ranges' => [
                    new DateRange([
                        'start_date' => '30daysAgo',
                        'end_date' => 'today',
                    ]),
                ],
                'dimensions' => [
                    new Dimension(['name' => 'country']),
                ],
                'metrics' => [
                    new Metric(['name' => 'sessions']),
                ],
                'order_bys' => [
                    new \Google\Analytics\Data\V1beta\OrderBy([
                        'metric' => new \Google\Analytics\Data\V1beta\OrderBy\MetricOrderBy([
                            'metric_name' => 'sessions'
                        ]),
                        'desc' => true
                    ])
                ],
                'limit' => $limit
            ]);

            $response = $this->client->runReport($request);
            $countryMap = [
                'United States' => 'Estados Unidos',
                'Spain' => 'España',
                'Mexico' => 'México',
                'Colombia' => 'Colombia',
                'Argentina' => 'Argentina',
                'Chile' => 'Chile',
                'Peru' => 'Perú',
                'Ecuador' => 'Ecuador',
                'Venezuela' => 'Venezuela',
                'Bolivia' => 'Bolivia',
                'Uruguay' => 'Uruguay',
                'Paraguay' => 'Paraguay',
                'Brazil' => 'Brasil',
                'Canada' => 'Canadá',
                'United Kingdom' => 'Reino Unido',
                'Germany' => 'Alemania',
                'France' => 'Francia',
                'Italy' => 'Italia'
            ];
            foreach ($response->getRows() as $row) {
                $countryName = $row->getDimensionValues()[0]->getValue();
                $results[] = [
                    'country' => $countryMap[$countryName] ?? $countryName,
                    'sessions' => (int) $row->getMetricValues()[0]->getValue()
                ];
            }
            return $results;
        } catch (\Throwable $e) {
            \Log::error('Error fetching GA4 Countries: ' . $e->getMessage());
            return [];
        }
    }

    public function getTrafficSources(int $limit = 5): array
    {
        if (!$this->client || !$this->property_id) {
            return [];
        }

        try {
            $request = new \Google\Analytics\Data\V1beta\RunReportRequest([
                'property' => 'properties/' . $this->property_id,
                'date_ranges' => [
                    new DateRange([
                        'start_date' => '30daysAgo',
                        'end_date' => 'today',
                    ]),
                ],
                'dimensions' => [
                    new Dimension(['name' => 'sessionSourceMedium']),
                ],
                'metrics' => [
                    new Metric(['name' => 'sessions']),
                ],
                'order_bys' => [
                    new \Google\Analytics\Data\V1beta\OrderBy([
                        'metric' => new \Google\Analytics\Data\V1beta\OrderBy\MetricOrderBy([
                            'metric_name' => 'sessions'
                        ]),
                        'desc' => true
                    ])
                ],
                'limit' => $limit
            ]);

            $response = $this->client->runReport($request);
            $sourceMap = [
                '(direct) / (none)' => 'Tráfico Directo',
                'google / organic' => 'Google (Orgánico)',
                'bing / organic' => 'Bing (Orgánico)',
                'yahoo / organic' => 'Yahoo (Orgánico)',
                'facebook.com / referral' => 'Facebook',
                'm.facebook.com / referral' => 'Facebook (Móvil)',
                'l.facebook.com / referral' => 'Facebook (Link)',
                'instagram.com / referral' => 'Instagram',
                't.co / referral' => 'Twitter / X',
                'linkedin.com / referral' => 'LinkedIn',
                'google / cpc' => 'Google Ads',
                'facebook / cpc' => 'Facebook Ads'
            ];
            foreach ($response->getRows() as $row) {
                $sourceName = $row->getDimensionValues()[0]->getValue();
                $results[] = [
                    'source' => $sourceMap[$sourceName] ?? $sourceName,
                    'sessions' => (int) $row->getMetricValues()[0]->getValue()
                ];
            }
            return $results;
        } catch (\Throwable $e) {
            \Log::error('Error fetching GA4 Sources: ' . $e->getMessage());
            return [];
        }
    }

    public function getDeviceCategories(): array
    {
        if (!$this->client || !$this->property_id) {
            return [];
        }

        try {
            $request = new \Google\Analytics\Data\V1beta\RunReportRequest([
                'property' => 'properties/' . $this->property_id,
                'date_ranges' => [
                    new DateRange([
                        'start_date' => '30daysAgo',
                        'end_date' => 'today',
                    ]),
                ],
                'dimensions' => [
                    new Dimension(['name' => 'deviceCategory']),
                ],
                'metrics' => [
                    new Metric(['name' => 'sessions']),
                ]
            ]);

            $response = $this->client->runReport($request);
            $deviceMap = [
                'desktop' => 'Computadora',
                'mobile' => 'Celular',
                'tablet' => 'Tablet',
                'smart tv' => 'Smart TV'
            ];
            foreach ($response->getRows() as $row) {
                $deviceName = $row->getDimensionValues()[0]->getValue();
                $results[] = [
                    'device' => $deviceMap[strtolower($deviceName)] ?? ucfirst($deviceName),
                    'sessions' => (int) $row->getMetricValues()[0]->getValue()
                ];
            }
            return $results;
        } catch (\Throwable $e) {
            \Log::error('Error fetching GA4 Devices: ' . $e->getMessage());
            return [];
        }
    }


}
