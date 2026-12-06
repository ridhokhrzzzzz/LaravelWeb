<?php

namespace App\Http\Controllers;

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
}
