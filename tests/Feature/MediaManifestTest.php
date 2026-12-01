<?php

namespace Tests\Feature;

use App\Data\MediaManifest;
use Tests\TestCase;

class MediaManifestTest extends TestCase
{
    public function test_all_manifest_media_and_cv_files_exist_on_disk(): void
    {
        $paths = [
            MediaManifest::hero()['video'],
            MediaManifest::hero()['poster'],
            MediaManifest::hero()['secondary'],
            MediaManifest::about()['portrait'],
            MediaManifest::about()['studio'],
            MediaManifest::experience()['maher_khmis'],
            MediaManifest::experience()['art_de_porterie'],
            MediaManifest::teaching()['primary'],
            MediaManifest::teaching()['secondary'],
            MediaManifest::production()['primary'],
            MediaManifest::production()['secondary'],
            config('portfolio.contact.cv_path'),
        ];

        foreach (MediaManifest::processStages() as $stage) {
            $paths[] = $stage['image'];
            if (! empty($stage['video'])) {
                $paths[] = $stage['video'];
            }
        }

        foreach (MediaManifest::portfolioItems() as $item) {
            $paths[] = $item['image'];
        }

        foreach ($paths as $webPath) {
            $fullPath = public_path(ltrim($webPath, '/'));
            $this->assertFileExists($fullPath, "Missing media asset: {$webPath}");
            $this->assertGreaterThan(1000, filesize($fullPath), "Asset looks empty: {$webPath}");
        }
    }
}
