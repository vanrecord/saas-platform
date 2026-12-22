<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\ValueListRequest;
use App\Models\Tenant\ValueList;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ValueListController extends Controller
{
    public function index(): Response
    {
        authorizePermission('setting:value-list:view');

        $globalSearch = AllowedFilter::callback('global', function ($query, $value) {
            if (is_array($value)) {
                $value = implode(' ', $value);
            }
            $term = strtolower(trim($value));
            $query->where(function ($q) use ($term, $value) {
                $q->where(DB::raw('LOWER(name)'), 'LIKE', "%{$term}%")
                    ->orWhere(DB::raw('LOWER(description)'), 'LIKE', "%{$term}%");
                if (is_numeric($value)) {
                    $q->orWhere('id', (int) $value);
                }
            });
        });

        $lists = QueryBuilder::for(ValueList::query())
            ->defaultSort('-id')
            ->allowedSorts(['id', 'name', 'description'])
            ->allowedFilters(['name', $globalSearch])
            ->paginate()
            ->withQueryString();

        return Inertia::render('Tenant/Setting/ValueList/Index', [
            'categories' => $lists,
        ])->table(function (InertiaTable $table) {
            $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
            $table->withGlobalSearch();
            $table->column(key: 'actions', label: 'Action');
            $table->column(key: 'id', label: 'ID', sortable: true);
            $table->column(key: 'name', label: 'Name', sortable: true, searchable: true);
            $table->column(key: 'description', label: 'Description', sortable: true, searchable: true);
        });
    }

    public function store(ValueListRequest $request): RedirectResponse
    {
        authorizePermission('setting:value-list:create');

        $data = $request->validated();
        $data['listable_type'] = ValueList::TYPE;
        ValueList::create($data);

        return redirect()->route('settings.value-lists.index')
            ->with('success', 'Value list created successfully.');
    }

    public function update(ValueListRequest $request, $id): RedirectResponse
    {
        // This permission group has no "edit" key, so editing requires "create".
        authorizePermission('setting:value-list:create');

        $item = ValueList::findOrFail($id);
        $item->update($request->validated());

        return redirect()->route('settings.value-lists.index')
            ->with('success', 'Value list updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('setting:value-list:delete');

        $item = ValueList::findOrFail($id);
        $item->delete();

        return redirect()->route('settings.value-lists.index')
            ->with('success', 'Value list deleted successfully.');
    }
}
