<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PrivatizeFiles extends Command
{
    protected $signature = 'files:privatize {--dry-run : List what would move without moving it}';

    protected $description = 'Move payment proofs and receipts from the public disk to the private disk';

    public function handle(): int
    {
        $public = Storage::disk('public');
        $private = Storage::disk('local');
        $moved = 0;

        foreach (['screenshots', 'receipts'] as $dir) {
            foreach ($public->allFiles($dir) as $path) {
                $this->line(($this->option('dry-run') ? '[dry-run] ' : 'moving ').$path);

                if (! $this->option('dry-run')) {
                    $private->put($path, $public->get($path));
                    $public->delete($path);
                }
                $moved++;
            }
        }

        $this->info("{$moved} file(s) ".($this->option('dry-run') ? 'would be moved.' : 'moved to private storage.'));

        return self::SUCCESS;
    }
}
