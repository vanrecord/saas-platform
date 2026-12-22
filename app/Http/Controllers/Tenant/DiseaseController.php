<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\DiseaseRequest;
use App\Models\Tenant\Disease;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class DiseaseController extends Controller
{
    public function index(): Response
    {
        authorizePermission('setting:disease:view');

        $globalSearch = AllowedFilter::callback('global', function ($query, $value) {
            if (is_array($value)) {
                $value = implode(' ', $value);
            }
            $term = strtolower(trim($value));
            $query->where(function ($q) use ($term, $value) {
                $q->where(DB::raw('LOWER(name_en)'), 'LIKE', "%{$term}%")
                    ->orWhere(DB::raw('LOWER(name_kh)'), 'LIKE', "%{$term}%");
                if (is_numeric($value)) {
                    $q->orWhere('id', (int) $value);
                }
            });
        });

        $diseases = QueryBuilder::for(Disease::query())
            ->defaultSort('-id')
            ->allowedSorts(['id', 'name_en', 'name_kh', 'status', 'created_at'])
            ->allowedFilters(['name_en', 'name_kh', AllowedFilter::exact('status'), $globalSearch])
            ->paginate()
            ->withQueryString();

        return Inertia::render('Tenant/Setting/Disease/Index', [
            'diseases' => $diseases,
        ])->table(function (InertiaTable $table) {
            $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
            $table->selectFilter(key: 'status', label: 'Status', options: [
                '1' => 'Active',
                '0' => 'Inactive',
            ]);
            $table->withGlobalSearch();
            $table->column(key: 'actions', label: 'Action');
            $table->column(key: 'id', label: 'ID', sortable: true);
            $table->column(key: 'name_en', label: 'Name En', sortable: true, searchable: true);
            $table->column(key: 'name_kh', label: 'Name Kh', sortable: true, searchable: true);
            $table->column(key: 'status', label: 'Active', sortable: true);
            $table->column(key: 'created_at', label: 'Created Date', sortable: true);
        });
    }

    public function store(DiseaseRequest $request): RedirectResponse
    {
        authorizePermission('setting:disease:create');

        Disease::create($request->validated());

        return redirect()->route('settings.diseases.index')
            ->with('success', 'Disease created successfully.');
    }

    public function update(DiseaseRequest $request, $id): RedirectResponse
    {
        // This permission group has no "edit" key, so editing requires "create".
        authorizePermission('setting:disease:create');

        Disease::findOrFail($id)->update($request->validated());

        return redirect()->route('settings.diseases.index')
            ->with('success', 'Disease updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('setting:disease:delete');

        Disease::findOrFail($id)->delete();

        return redirect()->route('settings.diseases.index')
            ->with('success', 'Disease deleted successfully.');
    }
}
