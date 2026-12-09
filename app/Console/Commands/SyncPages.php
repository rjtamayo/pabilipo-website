<?php

namespace App\Console\Commands;

use App\Support\PageTemplates;
use Illuminate\Console\Command;

class SyncPages extends Command
{
    protected $signature = 'pages:sync';

    protected $description = 'Find page templates in resources/views/pages and add new ones to the admin panel (disabled until an admin enables them)';

    public function handle(): int
    {
        $result = PageTemplates::sync();

        foreach ($result['added'] as $template) {
            $this->line("  <info>Added</info>   {$template} (disabled)");
        }
        foreach ($result['updated'] as $template) {
            $this->line("  Updated {$template}");
        }
        foreach ($result['missing'] as $template) {
            $this->line("  <comment>Missing</comment> {$template}: the template file is gone, so the page is no longer served");
        }
        foreach ($result['warnings'] as $warning) {
            $this->warn('  '.$warning);
        }

        $this->info(sprintf(
            'Page templates synced: %d added, %d updated, %d missing.',
            count($result['added']), count($result['updated']), count($result['missing'])
        ));

        return self::SUCCESS;
    }
}
