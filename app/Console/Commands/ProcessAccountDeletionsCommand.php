<?php

namespace App\Console\Commands;

use App\Domain\Identity\Actions\PenghapusanAkunAction;
use Illuminate\Console\Command;

class ProcessAccountDeletionsCommand extends Command
{
    protected $signature = 'akulolos:privacy:process-deletions {--grace-days= : Override grace period days}';

    protected $description = 'Finalize due account deletion privacy requests and anonymize PII while preserving audit/FK integrity.';

    public function handle(PenghapusanAkunAction $deletionAction): int
    {
        $graceDaysOption = $this->option('grace-days');
        $graceDays = $graceDaysOption !== null ? (int) $graceDaysOption : null;

        $count = $deletionAction->processDueDeletions($graceDays);

        $this->info("Processed {$count} due account deletion request(s).");

        return self::SUCCESS;
    }
}
