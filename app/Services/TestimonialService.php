<?php

namespace App\Services;

use App\Models\Testimonial;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class TestimonialService
{
    /**
     * Retrieve paginated testimonials for the admin management page.
     *
     * @return LengthAwarePaginator<int, Testimonial>
     */
    public function getAdminTestimonials(int $perPage = 10): LengthAwarePaginator
    {
        return Testimonial::query()
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Retrieve latest testimonials to display on the public home page.
     *
     * @return Collection<int, Testimonial>
     */
    public function getHomeTestimonials(int $limit = 6): Collection
    {
        return Testimonial::query()
            ->latest()
            ->take($limit)
            ->get();
    }

    /**
     * Store a new customer testimonial with an optional wearing photo.
     *
     * @param  array<string, mixed>  $data
     */
    public function createTestimonial(array $data, ?UploadedFile $photo = null): Testimonial
    {
        $photoPath = $photo?->store('testimonials', 'public');

        return Testimonial::query()->create([
            'customer_name' => $data['customer_name'],
            'garment_type' => $data['garment_type'],
            'review' => $data['review'],
            'photo' => $photoPath,
        ]);
    }

    /**
     * Delete a testimonial and remove its optional photo from public storage.
     */
    public function deleteTestimonial(Testimonial $testimonial): void
    {
        if ($testimonial->photo !== null && $testimonial->photo !== '' && Storage::disk('public')->exists($testimonial->photo)) {
            Storage::disk('public')->delete($testimonial->photo);
        }

        $testimonial->delete();
    }
}
