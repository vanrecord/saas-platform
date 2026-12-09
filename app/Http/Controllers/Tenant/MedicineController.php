<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\MedicineRequest;
use App\Repositories\MedicineRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;

class MedicineController extends Controller
{
    protected MedicineRepositoryInterface $medicine;

    public function __construct(MedicineRepositoryInterface $medicine)
    {
        $this->medicine = $medicine;
    }

    public function index(): Response
    {
        authorizePermission('medicine:medicine:view');

        $medicines = $this->medicine->getDataTable();

        return Inertia::render('Tenant/Medicine/Index', [
            'medicines' => $medicines,
        ])->table(function (InertiaTable $table) {
            $this->medicine->columnsDataTable($table);
        });
    }

    public function create(): Response
    {
        authorizePermission('medicine:medicine:create');

        return Inertia::render('Tenant/Medicine/Create');
    }

    public function store(MedicineRequest $request): RedirectResponse
    {
        authorizePermission('medicine:medicine:create');

        $this->medicine->create($request->validated());

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine created successfully.');
    }

    public function edit($id): Response
    {
        authorizePermission('medicine:medicine:edit');

        $medicine = $this->medicine->find($id);

        if (!$medicine) {
            abort(404, 'Medicine not found');
        }

        return Inertia::render('Tenant/Medicine/Edit', [
            'medicine' => $medicine,
        ]);
    }

    public function update(MedicineRequest $request, $id): RedirectResponse
    {
        authorizePermission('medicine:medicine:edit');

        $medicine = $this->medicine->find($id);

        if (!$medicine) {
            abort(404, 'Medicine not found');
        }

        $this->medicine->update($medicine, $request->validated());

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('medicine:medicine:delete');

        $medicine = $this->medicine->find($id);

        if ($medicine) {
            $this->medicine->delete($medicine);
        }

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine deleted successfully.');
    }
}
