<?php
use App\Models\Service;
use App\Models\Banner;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

$services = Service::all();
$count = 0;

echo "Starting to process services...\n";

foreach ($services as $service) {
    if (!$service->image) continue;
    
    // Original image path
    $sourcePath = public_path('images/services/image/' . $service->image);
    
    if (File::exists($sourcePath)) {
        $slug = 'banner-servicio-' . $service->slug;
        
        // Prevent duplication
        $existingBanner = Banner::where('slug', $slug)->first();
        if ($existingBanner) {
            echo "Banner already exists for service: {$service->name}\n";
            continue;
        }

        $destFilename = 'service_' . $service->id . '_' . $service->image;
        $destPath = public_path('images/banners/long_banner/' . $destFilename);
        
        // Ensure destination directory exists
        if (!File::exists(public_path('images/banners/long_banner'))) {
            File::makeDirectory(public_path('images/banners/long_banner'), 0755, true);
        }

        // Copy the image
        File::copy($sourcePath, $destPath);
        
        // Create the banner
        $banner = new Banner();
        $banner->name = $service->name;
        $banner->subtitle = Str::limit(strip_tags(html_entity_decode($service->description)), 200);
        $banner->slug = $slug; 
        $banner->type_banner_id = 1; // Principal
        
        // Default required fields
        $banner->country_id = 'COL';
        $banner->state_id = 73; // Tolima
        $banner->city_id = 73001; // Ibague
        $banner->latitude = 4.419755;
        $banner->longitude = -75.169912;
        $banner->active = 'Si';
        
        $banner->link = url('/detalle-de-servicio/' . $service->slug);
        
        $banner->long_banner = $destFilename;
        $banner->save();
        
        echo "Created banner for service: {$service->name}\n";
        $count++;
    } else {
        echo "Image not found for service: {$service->name} (Path: {$sourcePath})\n";
    }
}

echo "Total banners created: $count\n";
