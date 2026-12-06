<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortfolioService
{
    /**
     * Gather paginated featured portfolios, categories, and WhatsApp URL for the home page.
     *
     * @return array<string, mixed>
     */
    public function getHomeData(): array
    {
        $featuredPortfolios = Portfolio::query()
            ->with('category')
            ->featured()
            ->latest()
            ->paginate(6);

        if ($featuredPortfolios->isEmpty()) {
            $featuredPortfolios = Portfolio::query()
                ->with('category')
                ->latest()
                ->paginate(6);
        }

        $categories = $this->getCategoriesWithCount();
        $totalPortfolios = Portfolio::query()->count();
        $waHeroUrl = Portfolio::whatsappLink('Halo '.config('atelier.brand_name').', saya ingin menjadwalkan konsultasi & pengukuran jahit custom.');

        return compact('featuredPortfolios', 'categories', 'totalPortfolios', 'waHeroUrl');
    }

    /**
     * Gather filtered, paginated portfolios and categories for the public gallery.
     *
     * @return array<string, mixed>
     */
    public function getGalleryData(string $categorySlug, string $search): array
    {
        $categories = $this->getCategoriesWithCount();
        $activeCategory = $categorySlug !== ''
            ? $categories->firstWhere('slug', $categorySlug)
            : null;

        $portfolios = $this->filteredPortfolioQuery($categorySlug, $search, includeDescription: true)
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return [
            'portfolios' => $portfolios,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'activeCategorySlug' => $categorySlug,
            'search' => $search,
        ];
    }

    /**
     * Load garment detail, related category pieces, and WhatsApp consultation link.
     *
     * @return array<string, mixed>
     */
    public function getDetailData(Portfolio $portfolio): array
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

        return compact('portfolio', 'relatedPortfolios', 'whatsappUrl');
    }

    /**
     * Gather portfolios, categories, and summary statistics for the admin dashboard.
     *
     * @return array<string, mixed>
     */
    public function getAdminListingData(string $categoryFilter, string $search): array
    {
        $categories = $this->getCategoriesWithCount();

        $portfolios = $this->filteredPortfolioQuery($categoryFilter, $search, includeDescription: false)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total_portfolios' => Portfolio::query()->count(),
            'featured_portfolios' => Portfolio::query()->featured()->count(),
            'total_categories' => $categories->count(),
        ];

        return compact('portfolios', 'categories', 'stats', 'categoryFilter', 'search');
    }

    /**
     * Retrieve all categories ordered alphabetically for form selects.
     *
     * @return Collection<int, Category>
     */
    public function getAllCategories(): Collection
    {
        return Category::query()->orderBy('name')->get();
    }

    /**
     * Store a new portfolio piece along with its uploaded photo on the public disk.
     *
     * @param  array<string, mixed>  $data
     */
    public function createPortfolio(array $data, UploadedFile $image, bool $isFeatured): Portfolio
    {
        $imagePath = $image->store('portfolios', 'public');

        return Portfolio::query()->create([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'fabric_type' => $data['fabric_type'],
            'description' => $data['description'],
            'image' => $imagePath,
            'is_featured' => $isFeatured,
        ]);
    }

    /**
     * Update an existing portfolio piece and replace its stored photo when provided.
     *
     * @param  array<string, mixed>  $data
     */
    public function updatePortfolio(Portfolio $portfolio, array $data, ?UploadedFile $image, bool $isFeatured): Portfolio
    {
        $imagePath = $portfolio->image;

        if ($image !== null) {
            $this->deleteStoredImage($portfolio->image);
            $imagePath = $image->store('portfolios', 'public');
        }

        $portfolio->update([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'fabric_type' => $data['fabric_type'],
            'description' => $data['description'],
            'image' => $imagePath,
            'is_featured' => $isFeatured,
        ]);

        return $portfolio;
    }

    /**
     * Soft-delete a portfolio piece while keeping its photo intact for possible recovery.
     */
    public function deletePortfolio(Portfolio $portfolio): void
    {
        $portfolio->delete();
    }

    /**
     * Retrieve paginated soft-deleted portfolios for the admin archive page.
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator<int, Portfolio>
     */
    public function getTrashedPortfolios(int $perPage = 10): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return Portfolio::onlyTrashed()
            ->with('category')
            ->latest('deleted_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Find a soft-deleted portfolio by its primary key.
     */
    public function findTrashedPortfolio(int $id): Portfolio
    {
        return Portfolio::onlyTrashed()->findOrFail($id);
    }

    /**
     * Restore a soft-deleted portfolio so it appears again in the public gallery.
     */
    public function restorePortfolio(Portfolio $portfolio): void
    {
        $portfolio->restore();
    }

    /**
     * Permanently delete a portfolio piece and remove its stored photo from disk.
     */
    public function forceDeletePortfolio(Portfolio $portfolio): void
    {
        $this->deleteStoredImage($portfolio->image);
        $portfolio->forceDelete();
    }

    /**
     * Create a new category with a unique slug.
     */
    public function createCategory(string $name): Category
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 2;

        while (Category::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return Category::query()->create([
            'name' => $name,
            'slug' => $slug,
        ]);
    }

    /**
     * Delete a category only if no active or soft-deleted portfolios belong to it.
     */
    public function deleteCategory(Category $category): bool
    {
        if ($category->portfolios()->withTrashed()->exists()) {
            return false;
        }

        $category->delete();

        return true;
    }

    /**
     * Retrieve categories with their active portfolio counts.
     *
     * @return Collection<int, Category>
     */
    private function getCategoriesWithCount(): Collection
    {
        return Category::query()
            ->withCount('portfolios')
            ->orderBy('name')
            ->get();
    }

    /**
     * Build a shared query for filtering portfolios by category slug and search term.
     *
     * @return Builder<Portfolio>
     */
    private function filteredPortfolioQuery(string $categorySlug, string $search, bool $includeDescription): Builder
    {
        return Portfolio::query()
            ->with('category')
            ->when($categorySlug !== '', function (Builder $query) use ($categorySlug): void {
                $query->whereHas('category', function (Builder $categoryQuery) use ($categorySlug): void {
                    $categoryQuery->where('slug', $categorySlug);
                });
            })
            ->when($search !== '', function (Builder $query) use ($search, $includeDescription): void {
                $query->where(function (Builder $subQuery) use ($search, $includeDescription): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('fabric_type', 'like', "%{$search}%");

                    if ($includeDescription) {
                        $subQuery->orWhere('description', 'like', "%{$search}%");
                    }
                });
            });
    }

    /**
     * Remove a stored image path from the public filesystem disk if it exists.
     */
    private function deleteStoredImage(?string $path): void
    {
        if ($path !== null && $path !== '' && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
