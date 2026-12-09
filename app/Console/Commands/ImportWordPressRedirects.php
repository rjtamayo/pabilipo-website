<?php

namespace App\Console\Commands;

use App\Models\Redirect;
use Illuminate\Console\Command;

/**
 * Loads the old WordPress URLs (database/data/wordpress-urls.php) into the admin's Redirects list.
 * Safe to run again: entries that already exist are left alone (an admin may have changed them)
 * unless --force is given.
 */
class ImportWordPressRedirects extends Command
{
    protected $signature = 'redirects:import-wordpress {--force : Overwrite entries that already exist} {--dry-run : Show what would change}';

    protected $description = 'Load the redirect map for the old WordPress URLs';

    public function handle(): int
    {
        $rows = [];
        $counts = ['added' => 0, 'updated' => 0, 'kept' => 0];

        foreach (require database_path('data/wordpress-urls.php') as $from => $rule) {
            if (! isset($rule['redirect'])) {
                continue; // served by a Laravel page
            }

            [$status, $to] = $rule['redirect'];
            $existing = Redirect::query()->where('from_path', Redirect::normalisePath($from))->first();
            $action = ! $existing ? 'added' : ($this->option('force') ? 'updated' : 'kept');
            $counts[$action]++;
            $rows[] = [$from, $status, $to ?? '—', $action];

            if ($this->option('dry-run') || $action === 'kept') {
                continue;
            }

            Redirect::query()->updateOrCreate(
                ['from_path' => Redirect::normalisePath($from)],
                ['to_url' => $to, 'status_code' => $status, 'is_enabled' => true, 'note' => 'Old WordPress URL (imported)'],
            );
        }

        $this->table(['Old URL', 'Status', 'Goes to', 'Result'], $rows);
        $this->info(($this->option('dry-run') ? '[dry run] ' : '')."{$counts['added']} added, {$counts['updated']} updated, {$counts['kept']} kept as they are.");

        return self::SUCCESS;
    }
}
