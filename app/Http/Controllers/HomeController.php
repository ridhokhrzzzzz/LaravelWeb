<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\PortfolioService;
use App\Services\TestimonialService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly PortfolioService $portfolioService,
        private readonly TestimonialService $testimonialService,
    ) {
    }

    /**
     * Display the atelier landing page with featured works, categories, and testimonials.
     */
    public function index(): View
    {
        return view('home', [
            ...$this->portfolioService->getHomeData(),
            'testimonials' => $this->testimonialService->getHomeTestimonials(),
        ]);
    }

    /**
     * Display the Tentang Alya story, location, and fitting schedule page.
     */
    public function about(): View
    {
        return view('about', [
            'boutique' => Setting::boutiqueProfile(),
        ]);
    }
}
