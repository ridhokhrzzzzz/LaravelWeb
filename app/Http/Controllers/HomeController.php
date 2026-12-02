<?php

namespace App\Http\Controllers;

use App\Services\PortfolioService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly PortfolioService $portfolioService,
    ) {
    }

    /**
     * Display the atelier landing page with featured works and categories.
     */
    public function index(): View
    {
        return view('home', $this->portfolioService->getHomeData());
    }
}
