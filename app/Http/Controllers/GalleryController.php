<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Services\PortfolioService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function __construct(
        private readonly PortfolioService $portfolioService,
    ) {
    }

    /**
     * Display the portfolio gallery with category filtering and search.
     */
    public function index(Request $request): View
    {
        $data = $this->portfolioService->getGalleryData(
            $request->string('kategori')->trim()->toString(),
            $request->string('q')->trim()->toString(),
        );

        return view('gallery.index', $data);
    }

    /**
     * Display a single bespoke garment detail page with WhatsApp consultation link.
     */
    public function show(Portfolio $portfolio): View
    {
        return view('gallery.show', $this->portfolioService->getDetailData($portfolio));
    }
}
