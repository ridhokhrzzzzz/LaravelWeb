<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    /**
     * Display the portfolio management table and category manager.
     */
    public function index(Request $request): View
    {
        $categoryFilter = $request->string('kategori')->trim()->toString();
        $search = $request->string('q')->trim()->toString();

        $categories = Category::query()
            ->withCount('portfolios')
            ->orderBy('name')
            ->get();

        $portfolios = Portfolio::query()
            ->with('category')
            ->when($categoryFilter !== '', function (Builder $query) use ($categoryFilter): void {
                $query->whereHas('category', function (Builder $categoryQuery) use ($categoryFilter): void {
                    $categoryQuery->where('slug', $categoryFilter);
                });
            })
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('fabric_type', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total_portfolios' => Portfolio::query()->count(),
            'featured_portfolios' => Portfolio::query()->featured()->count(),
            'total_categories' => $categories->count(),
        ];

        return view('admin.portfolios.index', compact(
            'portfolios',
            'categories',
            'stats',
            'categoryFilter',
            'search'
        ));
    }

    /**
     * Show the form for uploading a new portfolio piece.
     */
    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.portfolios.create', compact('categories'));
    }

    /**
     * Store a newly uploaded portfolio piece.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'fabric_type' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
            'is_featured' => ['nullable', 'boolean'],
        ], [
            'category_id.required' => 'Silakan pilih kategori busana.',
            'title.required' => 'Judul karya wajib diisi.',
            'fabric_type.required' => 'Jenis kain wajib diisi.',
            'description.required' => 'Deskripsi karya wajib diisi.',
            'image.required' => 'Foto hasil jahitan wajib diunggah.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, WEBP, atau SVG.',
            'image.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $imagePath = $request->file('image')->store('portfolios', 'public');

        Portfolio::query()->create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'fabric_type' => $validated['fabric_type'],
            'description' => $validated['description'],
            'image' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Karya jahitan baru berhasil diunggah ke portofolio.');
    }

    /**
     * Show the form for editing an existing portfolio piece.
     */
    public function edit(Portfolio $portfolio): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.portfolios.edit', compact('portfolio', 'categories'));
    }

    /**
     * Update an existing portfolio piece and replace its image if uploaded.
     */
    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'fabric_type' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
            'is_featured' => ['nullable', 'boolean'],
        ], [
            'category_id.required' => 'Silakan pilih kategori busana.',
            'title.required' => 'Judul karya wajib diisi.',
            'fabric_type.required' => 'Jenis kain wajib diisi.',
            'description.required' => 'Deskripsi karya wajib diisi.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, WEBP, atau SVG.',
            'image.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $imagePath = $portfolio->image;

        if ($request->hasFile('image')) {
            if ($portfolio->image && Storage::disk('public')->exists($portfolio->image)) {
                Storage::disk('public')->delete($portfolio->image);
            }
            $imagePath = $request->file('image')->store('portfolios', 'public');
        }

        $portfolio->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'fabric_type' => $validated['fabric_type'],
            'description' => $validated['description'],
            'image' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Detail karya jahitan berhasil diperbarui.');
    }

    /**
     * Remove a portfolio piece and delete its stored photo.
     */
    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        if ($portfolio->image && Storage::disk('public')->exists($portfolio->image)) {
            Storage::disk('public')->delete($portfolio->image);
        }

        $portfolio->delete();

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Karya portofolio berhasil dihapus.');
    }
}
