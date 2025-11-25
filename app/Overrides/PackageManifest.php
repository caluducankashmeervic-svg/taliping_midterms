<?php

namespace App\Overrides;

use Illuminate\Foundation\PackageManifest as BasePackageManifest;

class PackageManifest extends BasePackageManifest
{
    /**
     * Get the path to the manifest file.
     *
     * @return string
     */
    public function manifestPath()
    {
        $path = $this->basePath . '/bootstrap/cache/packages.php';
        
        // Ensure the directory exists
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        // Ensure the file exists
        if (!file_exists($path)) {
            file_put_contents($path, '<?php return [];');
        }
        
        return $path;
    }

    /**
     * Build the manifest and write it to disk.
     *
     * @return void
     */
    public function build()
    {
        try {
            parent::build();
        } catch (\Exception $e) {
            // If building fails, just create an empty manifest
            $manifest = $this->manifestPath();
            file_put_contents($manifest, '<?php return [];');
        }
    }
}
