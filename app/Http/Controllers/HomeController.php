<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Display the atelier landing page with featured works and categories.
     */
    public function index(): View
    {
        $featuredPortfolios = Portfolio::query()
            ->with('category')
            ->featured()
            ->latest()
            ->take(6)
            ->get();

        if ($featuredPortfolios->isEmpty()) {
            $featuredPortfolios = Portfolio::query()
                ->with('category')
                ->latest()
                ->take(6)
                ->get();
        }

        $categories = Category::query()
            ->withCount('portfolios')
            ->orderBy('name')
            ->get();

        $totalPortfolios = Portfolio::query()->count();
        $waHeroUrl = Portfolio::whatsappLink('Halo '.config('atelier.brand_name').', saya ingin menjadwalkan konsultasi & pengukuran jahit custom.');

        return view('home', compact('featuredPortfolios', 'categories', 'totalPortfolios', 'waHeroUrl'));
    }
}
