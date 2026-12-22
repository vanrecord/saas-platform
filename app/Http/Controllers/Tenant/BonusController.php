<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\BonusRequest;
use App\Models\Tenant\Bonus;
use App\Supports\Trait\BuildsUserOptions;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class BonusController extends Controller
{
    use BuildsUserOptions;

    public function index(): Response
    {
        authorizePermission('payroll:bonus:view');

        $globalSearch = AllowedFilter::callback('global', function ($query, $value) {
            if (is_array($value)) {
                $value = implode(' ', $value);
            }
            $term = '%' . strtolower(trim($value)) . '%';

            $query->where(function ($q) use ($term) {
                $q->where(DB::raw('LOWER(description)'), 'LIKE', $term)
                    ->orWhereHas('staff', function ($staff) use ($term) {
                        $staff->where(function ($s) use ($term) {
                            $s->where(DB::raw('LOWER(name)'), 'LIKE', $term)
                                ->orWhere(DB::raw('LOWER(username)'), 'LIKE', $term)
                                ->orWhere(DB::raw('LOWER(email)'), 'LIKE', $term)
                                ->orWhereHas('profile', fn ($p) => $p->where(DB::raw('LOWER(firstname)'), 'LIKE', $term)
                                    ->orWhere(DB::raw('LOWER(lastname)'), 'LIKE', $term));
                        });
                    });
            });
        });

        // With no dates chosen, show the current month
        $startDate = $this->filterDate('start_date');
        $endDate = $this->filterDate('end_date');
        if (!$startDate && !$endDate) {
            $startDate = now()->startOfMonth()->toDateString();
            $endDate = now()->endOfMonth()->toDateString();
        }

        $query = Bonus::query()
            ->with(['staff.profile', 'staff.roles'])
            ->when($startDate, fn ($q) => $q->whereDate('date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('date', '<=', $endDate));

        $bonuses = QueryBuilder::for($query)
            ->defaultSort('-id')
            ->allowedSorts(['id', 'date', 'amount'])
            ->allowedFilters([$globalSearch])
            ->paginate()
            ->withQueryString()
            ->through(function (Bonus $bonus) {
                $staff = $bonus->staff;
                $name = $staff?->profile?->full_name ?: ($staff?->name ?: ($staff?->username ?: $staff?->email));
                $roles = $staff?->roles->pluck('name')->implode(', ');

                return [
                    'id' => $bonus->id,
                    'date' => $bonus->date?->format('Y-m-d'),
                    'staff_id' => $bonus->staff_id,
                    'staff_name' => $roles ? "{$name} ({$roles})" : $name,
                    'amount' => $bonus->amount,
                    'description' => $bonus->description,
                ];
            });

        return Inertia::render('Tenant/Bonus/Index', [
            'bonuses' => $bonuses,
            'users' => $this->userOptions(),
            'filterDates' => ['start_date' => $startDate ?? '', 'end_date' => $endDate ?? ''],
        ])->table(function (InertiaTable $table) {
            $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
            $table->withGlobalSearch();
            $table->column(key: 'actions', label: 'Action');
            $table->column(key: 'id', label: 'ID', sortable: true);
            $table->column(key: 'date', label: 'Date', sortable: true);
            $table->column(key: 'staff_name', label: 'Staff name');
            $table->column(key: 'amount', label: 'Amount', sortable: true);
            $table->column(key: 'description', label: 'Description');
        });
    }

    private function filterDate(string $key): ?string
    {
        $value = request()->query($key);

        if (!is_string($value) || !Carbon::hasFormat($value, 'Y-m-d')) {
            return null;
        }

        // Reject impossible dates such as 2026-02-31, which Carbon would roll into March
        $date = Carbon::createFromFormat('Y-m-d', $value)->toDateString();

        return $date === $value ? $date : null;
    }

    public function store(BonusRequest $request): RedirectResponse
    {
        authorizePermission('payroll:bonus:create');

        Bonus::create($request->validated() + ['user_id' => auth()->id()]);

        return back();
    }

    public function update(BonusRequest $request, $id): RedirectResponse
    {
        authorizePermission('payroll:bonus:edit');

        Bonus::findOrFail($id)->update($request->validated());

        return back();
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('payroll:bonus:delete');

        Bonus::findOrFail($id)->delete();

        return back();
    }
}
