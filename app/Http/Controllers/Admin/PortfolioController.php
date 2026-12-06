<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePortfolioRequest;
use App\Http\Requests\Admin\UpdatePortfolioRequest;
use App\Models\Portfolio;
use App\Services\PortfolioService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function __construct(
        private readonly PortfolioService $portfolioService,
    ) {
    }

    /**
     * Display the portfolio management table and category manager.
     */
    public function index(Request $request): View
    {
        $data = $this->portfolioService->getAdminListingData(
            $request->string('kategori')->trim()->toString(),
            $request->string('q')->trim()->toString(),
        );

        return view('admin.portfolios.index', $data);
    }

    /**
     * Show the form for uploading a new portfolio piece.
     */
    public function create(): View
    {
        return view('admin.portfolios.create', [
            'categories' => $this->portfolioService->getAllCategories(),
        ]);
    }

    /**
     * Store a newly uploaded portfolio piece.
     */
    public function store(StorePortfolioRequest $request): RedirectResponse
    {
        $this->portfolioService->createPortfolio(
            $request->validated(),
            $request->file('image'),
            $request->boolean('is_featured'),
        );

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Karya jahitan baru berhasil diunggah ke portofolio.');
    }

    /**
     * Show the form for editing an existing portfolio piece.
     */
    public function edit(Portfolio $portfolio): View
    {
        return view('admin.portfolios.edit', [
            'portfolio' => $portfolio,
            'categories' => $this->portfolioService->getAllCategories(),
        ]);
    }

    /**
     * Update an existing portfolio piece and replace its image if uploaded.
     */
    public function update(UpdatePortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        $this->portfolioService->updatePortfolio(
            $portfolio,
            $request->validated(),
            $request->file('image'),
            $request->boolean('is_featured'),
        );

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Detail karya jahitan berhasil diperbarui.');
    }

    /**
     * Soft-delete a portfolio piece.
     */
    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $this->portfolioService->deletePortfolio($portfolio);

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Karya portofolio berhasil dipindahkan ke Arsip Terhapus.');
    }

    /**
     * Display soft-deleted portfolios in the admin archive.
     */
    public function trash(): View
    {
        return view('admin.portfolios.trash', [
            'portfolios' => $this->portfolioService->getTrashedPortfolios(),
        ]);
    }

    /**
     * Restore a soft-deleted portfolio piece.
     */
    public function restore(int $portfolioId): RedirectResponse
    {
        $portfolio = $this->portfolioService->findTrashedPortfolio($portfolioId);
        $this->portfolioService->restorePortfolio($portfolio);

        return redirect()
            ->route('admin.portfolios.trash')
            ->with('success', 'Karya portofolio berhasil dipulihkan ke galeri.');
    }

    /**
     * Permanently delete a soft-deleted portfolio piece and its stored photo.
     */
    public function forceDelete(int $portfolioId): RedirectResponse
    {
        $portfolio = $this->portfolioService->findTrashedPortfolio($portfolioId);
        $this->portfolioService->forceDeletePortfolio($portfolio);

        return redirect()
            ->route('admin.portfolios.trash')
            ->with('success', 'Karya portofolio dan fotonya berhasil dihapus permanen.');
    }
}
