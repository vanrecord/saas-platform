<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Stancl\Tenancy\Concerns\HasATenantsOption;
use App\Models\Tenant\EstimateDetail;
use App\Models\Tenant\Estimate;

class UpdateEstimateDetailDetailableTypeCommand extends Command
{
    use HasATenantsOption;

    /**
     * Legacy FWTA tenant databases stored the parent Estimate class in
     * estimate_details.detailable_type. The current application resolves the
     * tenant model namespace instead.
     */
    protected const LEGACY_TYPE = 'FWTA\\Quote\\Entities\\Estimate';

    protected const NEW_TYPE = Estimate::class;

    protected $signature = 'py:update-estimate-detail-detailable-type {--dry-run}';

    protected $description = 'Update estimate_details.detailable_type from "FWTA\\Quote\\Entities\\Estimate" to "App\\Models\\Tenant\\EstimateDetail" for tenants.';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $totalRows = 0;

        tenancy()->runForMultiple($this->option('tenants'), function ($tenant) use ($dryRun, &$totalRows) {
            $this->line("Tenant: {$tenant->getTenantKey()}");

            $count = app(EstimateDetail::class)
                ->where('detailable_type', self::LEGACY_TYPE)
                ->count();

            if ($count === 0) {
                $this->line('  No rows to update.');

                return;
            }

            if ($dryRun) {
                $this->info("  [dry-run] {$count} row(s) would be updated.");
                $totalRows += $count;

                return;
            }

            app(EstimateDetail::class)
                ->where('detailable_type', self::LEGACY_TYPE)
                ->update(['detailable_type' => self::NEW_TYPE]);

            $this->info("  {$count} row(s) updated.");
            $totalRows += $count;
        });

        $this->line('');
        $this->info($dryRun
            ? "[dry-run] Total rows that would be updated: {$totalRows}"
            : "Total rows updated: {$totalRows}");

        return Command::SUCCESS;
    }
}
