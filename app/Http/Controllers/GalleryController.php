<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display the portfolio gallery with category filtering and search.
     */
    public function index(Request $request): View
    {
        $activeCategorySlug = $request->string('kategori')->trim()->toString();
        $search = $request->string('q')->trim()->toString();

        $categories = Category::query()
            ->withCount('portfolios')
            ->orderBy('name')
            ->get();

        $activeCategory = $activeCategorySlug !== ''
            ? $categories->firstWhere('slug', $activeCategorySlug)
            : null;

        $portfolios = Portfolio::query()
            ->with('category')
            ->when($activeCategorySlug !== '', function (Builder $query) use ($activeCategorySlug): void {
                $query->whereHas('category', function (Builder $categoryQuery) use ($activeCategorySlug): void {
                    $categoryQuery->where('slug', $activeCategorySlug);
                });
            })
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('fabric_type', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('gallery.index', compact(
            'portfolios',
            'categories',
            'activeCategory',
            'activeCategorySlug',
            'search'
        ));
    }

    /**
     * Display a single bespoke garment detail page with WhatsApp consultation link.
     */
    public function show(Portfolio $portfolio): View
    {
        $portfolio->load('category');

        $relatedPortfolios = Portfolio::query()
            ->with('category')
            ->where('category_id', $portfolio->category_id)
            ->whereKeyNot($portfolio->id)
            ->latest()
            ->take(3)
            ->get();

        $whatsappUrl = $portfolio->whatsappUrl(route('gallery.show', $portfolio));

        return view('gallery.show', compact('portfolio', 'relatedPortfolios', 'whatsappUrl'));
    }
}
