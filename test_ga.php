<?php
require 'vendor/autoload.php';

use Google\Analytics\Data\V1beta\Client\BetaAnalyticsDataClient;
use Google\Analytics\Data\V1beta\DateRange;
use Google\Analytics\Data\V1beta\Dimension;
use Google\Analytics\Data\V1beta\Metric;
use Google\Analytics\Data\V1beta\FilterExpression;
use Google\Analytics\Data\V1beta\FilterExpressionList;
use Google\Analytics\Data\V1beta\Filter;
use Google\Analytics\Data\V1beta\Filter\StringFilter;
use Google\Analytics\Data\V1beta\Filter\StringFilter\MatchType;

try {
    $request = new \Google\Analytics\Data\V1beta\RunReportRequest([
        'property' => 'properties/254481978',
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
                    'match_type' => MatchType::EXACT,
                    'value' => '/detalle-de-inmueble/test'
                ])
            ])
        ])
    ]);
    echo "Success!";
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . " at " . $e->getFile() . ":" . $e->getLine();
}
