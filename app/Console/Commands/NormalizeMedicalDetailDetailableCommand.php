<?php

namespace App\Console\Commands;

use App\Models\Tenant\Service;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Stancl\Tenancy\Concerns\HasATenantsOption;

class NormalizeMedicalDetailDetailableCommand extends Command
{
    use HasATenantsOption;

    /**
     * Legacy tenant databases stored the parent MedicalHistory in the
     * medical_details "detailable" morph columns, while the actual item was
     * stored in service_id. The current application expects detailable_* to
     * point at Service/Product, so repoint legacy rows at their service.
     */
    protected const LEGACY_TYPE = 'FWTA\\Hospital\\Entities\\MedicalHistory';

    protected $signature = 'fwta:normalize-medical-detail-detailable {--dry-run}';

    protected $description = 'Repoint legacy medical_details.detailable_* (parent MedicalHistory) to the actual Service stored in service_id.';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $totalRows = 0;

        tenancy()->runForMultiple($this->option('tenants'), function ($tenant) use ($dryRun, &$totalRows) {
            $this->line("Tenant: {$tenant->getTenantKey()}");

            if (!Schema::hasTable('medical_details')) {
                $this->warn('  Table medical_details not found, skipped.');

                return;
            }

            foreach (['detailable_id', 'detailable_type', 'service_id'] as $column) {
                if (!Schema::hasColumn('medical_details', $column)) {
                    $this->warn("  Column {$column} not found, skipped.");

                    return;
                }
            }

            $query = DB::table('medical_details')
                ->where('detailable_type', self::LEGACY_TYPE)
                ->whereNotNull('service_id')
                ->where('service_id', '>', 0);

            if ($dryRun) {
                $count = (clone $query)->count();
                $this->info($count === 0
                    ? '  No rows to update.'
                    : "  [dry-run] {$count} row(s) would be updated.");
                $totalRows += $count;

                return;
            }

            $updated = $query->update([
                'detailable_id' => DB::raw('service_id'),
                'detailable_type' => Service::class,
            ]);

            $this->info($updated === 0
                ? '  No rows to update.'
                : "  {$updated} row(s) updated.");
            $totalRows += $updated;
        });

        $this->line('');
        $this->info($dryRun
            ? "[dry-run] Total rows that would be updated: {$totalRows}"
            : "Total rows updated: {$totalRows}");

        return Command::SUCCESS;
    }
}
