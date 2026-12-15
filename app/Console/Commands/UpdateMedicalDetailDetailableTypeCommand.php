<?php

namespace App\Console\Commands;

use App\Models\Tenant\Service;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Stancl\Tenancy\Concerns\HasATenantsOption;
use App\Models\Tenant\MedicalDetail;
use App\Models\Tenant\MedicalHistory;

class UpdateMedicalDetailDetailableTypeCommand extends Command
{
    use HasATenantsOption;

    /**
     * Legacy tenant databases stored the parent MedicalHistory in the
     * medical_details "detailable" morph columns, while the actual item was
     * stored in service_id. The current application expects detailable_* to
     * point at Service/Product, so repoint legacy rows at their service.
     */
    protected const LEGACY_TYPE = 'FWTA\\Hospital\\Entities\\MedicalHistory';
    protected const NEW_TYPE = MedicalHistory::class;

    protected $signature = 'py:update-medical-detail-detailable-type {--dry-run}';

    protected $description = 'Update medical_details.detailable_type from "FWTA\\Hospital\\Entities\\MedicalHistory" to "App\\Models\\Tenant\\MedicalHistory" for tenants.';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $totalRows = 0;

        tenancy()->runForMultiple($this->option('tenants'), function ($tenant) use ($dryRun, &$totalRows) {
            $this->line("Tenant: {$tenant->getTenantKey()}");

            $count = app(MedicalDetail::class)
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

            app(MedicalDetail::class)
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
