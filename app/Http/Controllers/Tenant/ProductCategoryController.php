<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\CategoryRequest;
use App\Repositories\CategoryRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;

class ProductCategoryController extends Controller
{
    protected CategoryRepositoryInterface $category;

    public function __construct(CategoryRepositoryInterface $category)
    {
        $this->category = $category;
    }

    public function index(): Response
    {
        authorizePermission('inventory:category-product:view');

        $categories = $this->category->getDataTable('product');

        return Inertia::render('Tenant/ProductCategory/Index', [
            'categories' => $categories,
        ])->table(function (InertiaTable $table) {
            $this->category->columnsDataTable($table);
        });
    }

    public function create(): Response
    {
        authorizePermission('inventory:category-product:create');

        return Inertia::render('Tenant/ProductCategory/Create');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        authorizePermission('inventory:category-product:create');

        $this->category->createForType('product', $request->validated());

        return redirect()->route('product-categories.index')
            ->with('success', 'Product category created successfully.');
    }

    public function edit($id): Response
    {
        authorizePermission('inventory:category-product:edit');

        $category = $this->category->findForType((int) $id, 'product');

        if (!$category) {
            abort(404, 'Product category not found');
        }

        return Inertia::render('Tenant/ProductCategory/Edit', [
            'category' => $category,
        ]);
    }

    public function update(CategoryRequest $request, $id): RedirectResponse
    {
        authorizePermission('inventory:category-product:edit');

        $updated = $this->category->updateForType((int) $id, 'product', $request->validated());

        if (!$updated) {
            abort(404, 'Product category not found');
        }

        return redirect()->route('product-categories.index')
            ->with('success', 'Product category updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('inventory:category-product:delete');

        $deleted = $this->category->deleteForType((int) $id, 'product');

        if (!$deleted) {
            abort(404, 'Product category not found');
        }

        return redirect()->back()
            ->with('success', 'Product category deleted successfully.');
    }
}
