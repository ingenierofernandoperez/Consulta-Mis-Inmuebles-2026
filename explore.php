<?php
use App\Models\Service;
use App\Models\Banner;
use App\Models\TypeBanner;

echo "Type Banners:\n";
foreach(TypeBanner::all() as $tb) {
    echo "{$tb->id} - {$tb->name}\n";
}

echo "\nFirst Service:\n";
$service = Service::first();
if ($service) {
    print_r($service->toArray());
} else {
    echo "No services found.\n";
}
