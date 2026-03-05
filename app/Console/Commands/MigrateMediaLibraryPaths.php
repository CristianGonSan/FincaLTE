<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MigrateMediaLibraryPaths extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-media-library-paths';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrar archivos';

    /**
     * Execute the console command.
     */

    public function handle()
    {
        $medias = Media::all();
        $migratedCount = 0;
        $errorCount = 0;

        foreach ($medias as $media) {
            $disk = Storage::disk($media->disk);

            $file_name = $media->file_name;

            $oldDir = "media/cattle/{$media->collection_name}/{$media->model_id}/{$file_name}";

            $date       = $media->created_at->format('Y-m');
            $mediaId    = $media->getKey();

            $newDir = "media/$date/$mediaId/{$file_name}";

            if (!$disk->exists($oldDir)) {
                continue;
            }

            if ($disk->exists($newDir)) {
                continue;
            }

            try {
                $disk->move($oldDir, $newDir);

                $migratedCount++;
                $this->info("Migrado: {$media->getKey()} / {$media->file_name}");
            } catch (\Throwable $e) {
                $errorCount++;
                $this->error("Error en {$media->getKey()}: {$e->getMessage()}");
            }
        }

        $this->info("Migración completada: {$migratedCount} migrados, {$errorCount} errores");
    }
}
