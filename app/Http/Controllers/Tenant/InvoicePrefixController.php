<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\InvoicePrefixRequest;
use App\Repositories\InvoicePrefixRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;

class InvoicePrefixController extends Controller
{
    protected InvoicePrefixRepositoryInterface $prefixRepository;

    public function __construct(InvoicePrefixRepositoryInterface $prefixRepository)
    {
        $this->prefixRepository = $prefixRepository;
    }

    public function index(): Response
    {
        authorizePermission('accounting:prefix:view');

        $prefixes = $this->prefixRepository->getDataTable();

        return Inertia::render('Tenant/Setting/InvoicePrefix/Index', [
            'prefixes' => $prefixes,
        ])->table(function (InertiaTable $table) {
            $this->prefixRepository->columnsDataTable($table);
        });
    }

    public function store(InvoicePrefixRequest $request): RedirectResponse
    {
        authorizePermission('accounting:prefix:create');

        $this->prefixRepository->create($request->validated());

        return redirect()->route('settings.invoice-prefixes.index')
            ->with('success', 'Invoice Prefix created successfully.');
    }

    public function update($id, InvoicePrefixRequest $request): RedirectResponse
    {
        authorizePermission('accounting:prefix:edit');

        $this->prefixRepository->update($id, $request->validated());

        return redirect()->route('settings.invoice-prefixes.index')
            ->with('success', 'Invoice Prefix updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('accounting:prefix:delete');

        $this->prefixRepository->delete($id);

        return redirect()->route('settings.invoice-prefixes.index')
            ->with('success', 'Invoice Prefix deleted successfully.');
    }
}
