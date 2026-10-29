<?php
use App\Models\Property;
use Illuminate\Support\Facades\File;

$properties = Property::all();
$updatedCount = 0;

echo "Starting to process photos...\n";

foreach ($properties as $property) {
    $code = $property->code;
    $path = public_path("properties/photos/{$code}/others");
    
    if (File::exists($path) && File::isDirectory($path)) {
        $files = File::files($path);
        $photosArray = [];
        
        foreach ($files as $file) {
            // Include only files, not directories, though File::files only gets files
            $filename = $file->getFilename();
            // Just double check it's an image or at least a file
            if (!in_array($filename, ['.', '..'])) {
                $photosArray[] = $filename;
            }
        }
        
        if (!empty($photosArray)) {
            $property->photos = $photosArray;
            $property->save();
            $updatedCount++;
            echo "Updated property {$code} with " . count($photosArray) . " photos.\n";
        }
    }
}

echo "Finished fixing photos. Total properties updated: {$updatedCount}\n";
