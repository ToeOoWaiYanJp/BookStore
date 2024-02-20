<?php 
namespace App\Services;

use Illuminate\Support\Facades\Storage;

class ImageService {
    public function  __construct() {

    }

    /**
     * Store an image in the provided path inside Storage (Public) Disk
     * 
     * @param string $path Path to store an image
     * 
     * @param object $image Image file
     * 
     * @return string $fullPath Full path to the User profile image
     * 
     */
    public function makeImage(string $path, object $image):string {
        $imageName = uniqid().$image->getClientOriginalName();
        $fullPath = $path.'/'.$imageName;
        Storage::disk('public')->put($fullPath, file_get_contents($image));
        return $fullPath;
    }

    /**
     * Delete an image from the given path insie Storage (Pubic) Disk
     * 
     * @param string $path Path of an image to delete
     * 
     * @return bool $status 
     */
    public function deleteImage(string $path):bool {
        if(Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
        return true;
    }
}