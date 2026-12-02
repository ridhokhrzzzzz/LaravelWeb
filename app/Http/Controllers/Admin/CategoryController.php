<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Models\Category;
use App\Services\PortfolioService;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    public function __construct(
        private readonly PortfolioService $portfolioService,
    ) {
    }

    /**
     * Store a newly created garment category.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $this->portfolioService->createCategory($request->validated('name'));

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    /**
     * Delete a garment category when it has no associated portfolios.
     */
    public function destroy(Category $category): RedirectResponse
    {
        if (! $this->portfolioService->deleteCategory($category)) {
            return redirect()
                ->route('admin.portfolios.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki karya terkait.');
        }

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
