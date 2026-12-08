<?php

use Illuminate\Database\Connection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Builder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $connectionName = config('activitylog.database_connection');
        $schema = Schema::connection($connectionName);
        $connection = $schema->getConnection();
        $tableName = (string) config('activitylog.table_name', 'activity_log');

        if (! $schema->hasTable($tableName)) {
            $this->createActivityLogTable($schema, $tableName);

            return;
        }

        $hasRows = $connection->table($tableName)->exists();

        $this->addMissingActivityLogColumns($schema, $tableName, $hasRows);
        $this->removeOrRelaxLegacyColumns($schema, $connection, $tableName, $hasRows);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The legacy columns removed by this migration cannot be restored
        // automatically without knowing the previous schema.
    }

    private function addMissingActivityLogColumns(Builder $schema, string $tableName, bool $hasRows): void
    {
        if (! $schema->hasColumn($tableName, 'log_name')) {
            $schema->table($tableName, function (Blueprint $table) {
                $table->string('log_name')->nullable();
            });
        }

        if (! $schema->hasColumn($tableName, 'description')) {
            $schema->table($tableName, function (Blueprint $table) use ($hasRows) {
                $table->text('description')->nullable($hasRows);
            });
        }

        if (! $schema->hasColumn($tableName, 'subject_type') && ! $schema->hasColumn($tableName, 'subject_id')) {
            $schema->table($tableName, function (Blueprint $table) {
                $table->nullableMorphs('subject', 'subject');
            });
        } else {
            if (! $schema->hasColumn($tableName, 'subject_type')) {
                $schema->table($tableName, function (Blueprint $table) {
                    $table->string('subject_type')->nullable();
                });
            }

            if (! $schema->hasColumn($tableName, 'subject_id')) {
                $schema->table($tableName, function (Blueprint $table) {
                    $table->unsignedBigInteger('subject_id')->nullable();
                });
            }
        }

        if (! $schema->hasColumn($tableName, 'causer_type') && ! $schema->hasColumn($tableName, 'causer_id')) {
            $schema->table($tableName, function (Blueprint $table) {
                $table->nullableMorphs('causer', 'causer');
            });
        } else {
            if (! $schema->hasColumn($tableName, 'causer_type')) {
                $schema->table($tableName, function (Blueprint $table) {
                    $table->string('causer_type')->nullable();
                });
            }

            if (! $schema->hasColumn($tableName, 'causer_id')) {
                $schema->table($tableName, function (Blueprint $table) {
                    $table->unsignedBigInteger('causer_id')->nullable();
                });
            }
        }

        if (! $schema->hasColumn($tableName, 'properties')) {
            $schema->table($tableName, function (Blueprint $table) {
                $table->json('properties')->nullable();
            });
        }

        if (! $schema->hasColumn($tableName, 'event')) {
            $schema->table($tableName, function (Blueprint $table) {
                $table->string('event')->nullable();
            });
        }

        if (! $schema->hasColumn($tableName, 'batch_uuid')) {
            $schema->table($tableName, function (Blueprint $table) {
                $table->uuid('batch_uuid')->nullable();
            });
        }

        if (! $schema->hasColumn($tableName, 'created_at')) {
            $schema->table($tableName, function (Blueprint $table) {
                $table->timestamp('created_at')->nullable();
            });
        }

        if (! $schema->hasColumn($tableName, 'updated_at')) {
            $schema->table($tableName, function (Blueprint $table) {
                $table->timestamp('updated_at')->nullable();
            });
        }
    }

    private function removeOrRelaxLegacyColumns(
        Builder $schema,
        Connection $connection,
        string $tableName,
        bool $hasRows
    ): void {
        $legacyColumns = array_values(array_filter(
            ['user_id', 'text', 'ip_address'],
            fn (string $column) => $schema->hasColumn($tableName, $column)
        ));

        if ($legacyColumns === []) {
            return;
        }

        if (! $hasRows) {
            $schema->table($tableName, function (Blueprint $table) use ($legacyColumns) {
                $table->dropColumn($legacyColumns);
            });

            return;
        }

        // Keep existing legacy rows, but make their columns optional so the
        // spatie package can insert new activity records.
        if (in_array('text', $legacyColumns, true)) {
            $connection->table($tableName)
                ->whereNull('description')
                ->update(['description' => $connection->raw($connection->getQueryGrammar()->wrap('text'))]);

            $schema->table($tableName, function (Blueprint $table) {
                $table->string('text')->nullable()->change();
            });
        }

        if (in_array('ip_address', $legacyColumns, true)) {
            $schema->table($tableName, function (Blueprint $table) {
                $table->string('ip_address', 64)->nullable()->change();
            });
        }

        if (in_array('user_id', $legacyColumns, true)) {
            $schema->table($tableName, function (Blueprint $table) {
                $table->integer('user_id')->nullable()->change();
            });
        }
    }

    private function createActivityLogTable(Builder $schema, string $tableName): void
    {
        $schema->create($tableName, function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('log_name')->nullable();
            $table->text('description');
            $table->nullableMorphs('subject', 'subject');
            $table->nullableMorphs('causer', 'causer');
            $table->json('properties')->nullable();
            $table->string('event')->nullable();
            $table->uuid('batch_uuid')->nullable();
            $table->timestamps();
            $table->index('log_name');
        });
    }
};
