<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTestimonialRequest;
use App\Models\Testimonial;
use App\Services\TestimonialService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class TestimonialController extends Controller
{
    public function __construct(
        private readonly TestimonialService $testimonialService,
    ) {
    }

    /**
     * Display the testimonial management page.
     */
    public function index(): View
    {
        return view('admin.testimonials.index', [
            'testimonials' => $this->testimonialService->getAdminTestimonials(),
        ]);
    }

    /**
     * Store a newly created customer testimonial.
     */
    public function store(StoreTestimonialRequest $request): RedirectResponse
    {
        $this->testimonialService->createTestimonial(
            $request->validated(),
            $request->file('photo'),
        );

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimoni pelanggan berhasil ditambahkan.');
    }

    /**
     * Delete a customer testimonial and its optional photo.
     */
    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->testimonialService->deleteTestimonial($testimonial);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimoni pelanggan berhasil dihapus.');
    }
}
