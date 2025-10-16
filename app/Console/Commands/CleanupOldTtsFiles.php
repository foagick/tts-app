<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CleanupOldTtsFiles extends Command
{
    protected $signature = 'tts:cleanup-old-files {--days=7}';
    protected $description = 'Delete TTS audio files older than N days from storage/app/public/tts';

    public function handle()
    {
        $days = (int) $this->option('days');
        $dir = 'public/tts';
        $deleted = 0;
        foreach (Storage::files($dir) as $file) {
            $full = storage_path('app/' . $file);
            if (file_exists($full) && filemtime($full) < now()->subDays($days)->getTimestamp()) {
                unlink($full);
                $deleted++;
            }
        }
        $this->info("Deleted $deleted old TTS files.");
    }
}