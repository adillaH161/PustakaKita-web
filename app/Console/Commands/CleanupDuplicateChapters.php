<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Chapter;

class CleanupDuplicateChapters extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cleanup-duplicate-chapters {--force}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hapus duplicate chapters (keep yang ID terpecil)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Mencari duplicate chapters...');
        
        // Find duplicates
        $duplicates = DB::table('chapters')
            ->selectRaw('buku_id, page_number, COUNT(*) as count')
            ->groupBy('buku_id', 'page_number')
            ->having('count', '>', 1)
            ->get();
        
        if ($duplicates->isEmpty()) {
            $this->info('✅ Tidak ada duplicate chapters.');
            return 0;
        }
        
        $totalDeleted = 0;
        
        $this->info('❌ Ditemukan ' . $duplicates->count() . ' group(s) dengan duplicate:');
        
        foreach ($duplicates as $dup) {
            $this->line("  - Buku ID: {$dup->buku_id}, Page: {$dup->page_number} ({$dup->count} entries)");
            
            // Find all chapters with this buku_id and page_number
            $chapters = Chapter::where('buku_id', $dup->buku_id)
                ->where('page_number', $dup->page_number)
                ->orderBy('id')
                ->get();
            
            // Keep the first one (smallest ID = oldest), delete the rest
            $keepId = $chapters->first()->id;
            $deleteIds = $chapters->skip(1)->pluck('id')->toArray();
            
            if ($this->option('force')) {
                Chapter::whereIn('id', $deleteIds)->delete();
                $totalDeleted += count($deleteIds);
                $this->line("    → Kept ID {$keepId}, deleted " . count($deleteIds) . " entry/entries");
            } else {
                $this->line("    → Would keep ID {$keepId}, delete " . count($deleteIds) . " entry/entries (use --force to execute)");
            }
        }
        
        if ($this->option('force')) {
            $this->info("✅ Deleted {$totalDeleted} duplicate chapter(s)");
        } else {
            $this->warn("⚠️  Preview mode - use --force flag to actually delete");
        }
        
        return 0;
    }
}
