<?php
// app/Console/Commands/ClearSubmissions.php
// Create with: php artisan make:command ClearSubmissions

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Submission;
use Illuminate\Support\Facades\Storage;

class ClearSubmissions extends Command
{
    protected $signature = 'submissions:clear {--force : Force deletion without confirmation}';
    protected $description = 'Clear all submissions and their files';

    public function handle()
    {
        if (!$this->option('force')) {
            if (!$this->confirm('Are you sure you want to delete ALL submissions and files?')) {
                $this->info('Operation cancelled.');
                return 0;
            }
        }

        $this->info('Clearing submissions...');
        
        $submissions = Submission::all();
        $count = $submissions->count();
        $filesDeleted = 0;
        
        $bar = $this->output->createProgressBar($count);
        $bar->start();

        foreach ($submissions as $submission) {
            // Delete file if exists
            if (Storage::exists($submission->file_path)) {
                Storage::delete($submission->file_path);
                $filesDeleted++;
            }
            
            // Delete submission record
            $submission->delete();
            
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Clean up empty directories
        $this->info('Cleaning up directories...');
        $this->cleanupDirectories();

        $this->info("✅ Successfully deleted {$count} submissions and {$filesDeleted} files.");
        
        return 0;
    }
    
    protected function cleanupDirectories()
    {
        $submissionsPath = storage_path('app/public/submissions');
        
        if (is_dir($submissionsPath)) {
            $this->deleteEmptyDirectories($submissionsPath);
        }
    }
    
    protected function deleteEmptyDirectories($path)
    {
        $items = glob($path . '/*');
        
        foreach ($items as $item) {
            if (is_dir($item)) {
                $this->deleteEmptyDirectories($item);
                
                // Delete if empty
                if (count(glob($item . '/*')) === 0) {
                    rmdir($item);
                }
            }
        }
    }
}