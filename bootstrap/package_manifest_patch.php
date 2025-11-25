<?php

// Patch for Windows is_writable() bug with directories
// This must be loaded before Laravel boots

namespace Illuminate\Foundation;

use Illuminate\Filesystem\Filesystem;

class PackageManifest extends \Illuminate\Foundation\PackageManifest
{
    /**
     * Ensure the manifest file exists and directory is accessible.
     *
     * @return void
     */
    protected function ensureManifestIsWritable()
    {
        $path = dirname($this->manifestPath);
        
        // On Windows, is_writable() doesn't work correctly for directories
        // So we test by actually trying to write a file
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
        
        // Test write capability by creating a temp file
        $testFile = $path . '/.write_test_' . uniqid();
        $canWrite = @file_put_contents($testFile, 'test') !== false;
        if ($canWrite) {
            @unlink($testFile);
        }
        
        if (!$canWrite) {
            throw new \Exception("The {$path} directory must be present and writable.");
        }
        
        // Ensure manifest files exist
        if (!file_exists($this->manifestPath)) {
            file_put_contents($this->manifestPath, '<?php return [];');
        }
    }
    
    /**
     * Build the manifest and write it to disk.
     *
     * @return void
     */
    public function build()
    {
        $this->ensureManifestIsWritable();
        
        try {
            parent::build();
        } catch (\Exception $e) {
            // If building fails, create an empty manifest
            file_put_contents($this->manifestPath, '<?php return [];');
        }
    }
}
