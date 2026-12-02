<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TailorPortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_featured_portfolios_and_categories(): void
    {
        $kebaya = Category::query()->create([
            'name' => 'Kebaya & Busana Adat',
            'slug' => 'kebaya-busana-adat',
        ]);

        $featured = Portfolio::query()->create([
            'category_id' => $kebaya->id,
            'title' => 'Kebaya Kartini Payet Mutiara',
            'fabric_type' => 'Brokat Prancis',
            'description' => 'Jahitan halus dengan furing sutra.',
            'image' => 'portfolios/kebaya-kartini.svg',
            'is_featured' => true,
        ]);

        Portfolio::query()->create([
            'category_id' => $kebaya->id,
            'title' => 'Kebaya Non Unggulan',
            'fabric_type' => 'Katun Voile',
            'description' => 'Desain kasual.',
            'image' => 'portfolios/beskap-emas.svg',
            'is_featured' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee($featured->title);
        $response->assertSee('Kebaya &amp; Busana Adat', false);
        $response->assertDontSee('Kebaya Non Unggulan');
    }

    public function test_gallery_filters_portfolios_by_category_and_search_query(): void
    {
        $kebaya = Category::query()->create([
            'name' => 'Kebaya',
            'slug' => 'kebaya',
        ]);
        $jas = Category::query()->create([
            'name' => 'Jas Formal',
            'slug' => 'jas-formal',
        ]);

        Portfolio::query()->create([
            'category_id' => $kebaya->id,
            'title' => 'Kebaya Kutubaru Mutiara',
            'fabric_type' => 'Brokat Prancis',
            'description' => 'Kebaya pengantin.',
            'image' => 'portfolios/kebaya-kartini.svg',
            'is_featured' => true,
        ]);

        Portfolio::query()->create([
            'category_id' => $jas->id,
            'title' => 'Jas Bespoke Charcoal',
            'fabric_type' => 'Wool Merino Super 130s',
            'description' => 'Setelan jas formal.',
            'image' => 'portfolios/jas-bespoke.svg',
            'is_featured' => false,
        ]);

        $byCategory = $this->get(route('gallery.index', ['kategori' => 'jas-formal']));
        $byCategory->assertOk();
        $byCategory->assertSee('Jas Bespoke Charcoal');
        $byCategory->assertDontSee('Kebaya Kutubaru Mutiara');

        $bySearch = $this->get(route('gallery.index', ['q' => 'Brokat']));
        $bySearch->assertOk();
        $bySearch->assertSee('Kebaya Kutubaru Mutiara');
        $bySearch->assertDontSee('Jas Bespoke Charcoal');
    }

    public function test_detail_page_displays_garment_and_prefilled_whatsapp_link(): void
    {
        $category = Category::query()->create([
            'name' => 'Gaun Pesta',
            'slug' => 'gaun-pesta',
        ]);

        $portfolio = Portfolio::query()->create([
            'category_id' => $category->id,
            'title' => 'Gaun Malam Draperi Champagne',
            'fabric_type' => 'Silk Charmeuse & Tulle',
            'description' => 'Gaun malam elegan dengan korset ringan.',
            'image' => 'portfolios/gaun-champagne.svg',
            'is_featured' => true,
        ]);

        $response = $this->get(route('gallery.show', $portfolio));

        $response->assertOk();
        $response->assertSee($portfolio->title);
        $response->assertSee($portfolio->fabric_type);
        $response->assertSee('https://wa.me/', false);
        $response->assertSee(rawurlencode('Gaun Malam Draperi Champagne'), false);
        $response->assertSee('Pesan / Konsultasi via WhatsApp');
    }

    public function test_guest_is_redirected_to_admin_login_and_admin_can_sign_in(): void
    {
        $this->get(route('admin.portfolios.index'))
            ->assertRedirect(route('admin.login'));

        $admin = User::query()->create([
            'name' => 'Admin Atelier',
            'email' => 'admin@atelier.test',
            'password' => Hash::make('atelier123'),
        ]);

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@atelier.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@atelier.test',
            'password' => 'atelier123',
        ])->assertRedirect(route('admin.portfolios.index'));

        $this->assertAuthenticatedAs($admin);

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_authenticated_admin_can_upload_edit_and_delete_portfolio(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Blazer',
            'slug' => 'blazer',
        ]);

        $this->actingAs($admin);

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $image = UploadedFile::fake()->createWithContent('blazer.png', $pngBytes);

        $createResponse = $this->post(route('admin.portfolios.store'), [
            'category_id' => $category->id,
            'title' => 'Blazer Wool Navy',
            'fabric_type' => 'Wool Gabardine',
            'description' => 'Blazer formal dengan furing adem.',
            'image' => $image,
            'is_featured' => '1',
        ]);

        $createResponse->assertRedirect(route('admin.portfolios.index'));

        $portfolio = Portfolio::query()->where('title', 'Blazer Wool Navy')->firstOrFail();
        $this->assertTrue($portfolio->is_featured);
        Storage::disk('public')->assertExists($portfolio->image);

        $oldImagePath = $portfolio->image;
        $newImage = UploadedFile::fake()->createWithContent('blazer-v2.png', $pngBytes);

        $updateResponse = $this->put(route('admin.portfolios.update', $portfolio), [
            'category_id' => $category->id,
            'title' => 'Blazer Wool Navy Revisi',
            'fabric_type' => 'Linen & Wool Blend',
            'description' => 'Deskripsi diperbarui.',
            'image' => $newImage,
        ]);

        $updateResponse->assertRedirect(route('admin.portfolios.index'));

        $portfolio->refresh();
        $this->assertSame('Blazer Wool Navy Revisi', $portfolio->title);
        $this->assertFalse($portfolio->is_featured);
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($portfolio->image);

        $storedImagePath = $portfolio->image;

        $deleteResponse = $this->delete(route('admin.portfolios.destroy', $portfolio));
        $deleteResponse->assertRedirect(route('admin.portfolios.index'));

        $this->assertSoftDeleted('portfolios', ['id' => $portfolio->id]);
        $this->get(route('gallery.show', $portfolio))->assertNotFound();
        Storage::disk('public')->assertExists($storedImagePath);

        app(\App\Services\PortfolioService::class)->forceDeletePortfolio(
            Portfolio::withTrashed()->findOrFail($portfolio->id)
        );
        $this->assertDatabaseMissing('portfolios', ['id' => $portfolio->id]);
        Storage::disk('public')->assertMissing($storedImagePath);
    }

    public function test_admin_portfolio_form_request_validates_required_fields(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $this->post(route('admin.portfolios.store'), [])
            ->assertSessionHasErrors(['category_id', 'title', 'fabric_type', 'description', 'image']);
    }

    public function test_admin_can_create_category_and_cannot_delete_category_with_portfolios(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $this->post(route('admin.categories.store'), [
            'name' => 'Outer & Tunik',
        ])->assertRedirect(route('admin.portfolios.index'));

        $category = Category::query()->where('slug', 'outer-tunik')->firstOrFail();

        Portfolio::query()->create([
            'category_id' => $category->id,
            'title' => 'Tunik Organza Silk',
            'fabric_type' => 'Organza Silk',
            'description' => 'Tunik custom.',
            'image' => 'portfolios/tunik.svg',
            'is_featured' => false,
        ]);

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.portfolios.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_whatsapp_links_sanitize_non_digits_and_fallback_when_empty(): void
    {
        $category = Category::query()->create([
            'name' => 'Jas Formal',
            'slug' => 'jas-formal',
        ]);

        $portfolio = Portfolio::query()->create([
            'category_id' => $category->id,
            'title' => 'Jas Bespoke Charcoal',
            'fabric_type' => 'Wool Merino',
            'description' => 'Setelan jas bespoke.',
            'image' => 'portfolios/jas-bespoke.svg',
            'is_featured' => true,
        ]);

        config(['atelier.whatsapp_number' => '+62 882-8649-2777']);

        $this->get(route('gallery.show', $portfolio))
            ->assertOk()
            ->assertSee('https://wa.me/6288286492777?text=', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('https://wa.me/6288286492777?text=', false);

        config(['atelier.whatsapp_number' => '']);

        $this->get(route('gallery.show', $portfolio))
            ->assertOk()
            ->assertSee('https://wa.me/6288286492777?text=', false);

        config(['atelier.whatsapp_number' => '---']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('https://wa.me/6288286492777?text=', false);
    }

    public function test_activity_log_records_portfolio_and_category_changes_and_is_visible_to_admin(): void
    {
        Storage::fake('public');

        $this->get(route('admin.activity-logs.index'))
            ->assertRedirect(route('admin.login'));

        $admin = User::factory()->create(['name' => 'Admin Penjahit']);
        $this->actingAs($admin);

        $this->post(route('admin.categories.store'), ['name' => 'Kemeja Silk'])
            ->assertRedirect(route('admin.portfolios.index'));

        $category = Category::query()->where('slug', 'kemeja-silk')->firstOrFail();

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $this->post(route('admin.portfolios.store'), [
            'category_id' => $category->id,
            'title' => 'Kemeja Sutra Ivory',
            'fabric_type' => 'Sutra Alam',
            'description' => 'Kemeja formal ringan.',
            'image' => UploadedFile::fake()->createWithContent('kemeja.png', $pngBytes),
        ])->assertRedirect(route('admin.portfolios.index'));

        $portfolio = Portfolio::query()->where('title', 'Kemeja Sutra Ivory')->firstOrFail();

        $this->put(route('admin.portfolios.update', $portfolio), [
            'category_id' => $category->id,
            'title' => 'Kemeja Sutra Ivory Edisi 2',
            'fabric_type' => 'Sutra Habotai',
            'description' => 'Kemeja formal ringan.',
        ])->assertRedirect(route('admin.portfolios.index'));

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'category',
            'event' => 'created',
            'subject_id' => $category->id,
            'causer_id' => $admin->id,
        ]);

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'portfolio',
            'event' => 'updated',
            'subject_id' => $portfolio->id,
            'causer_id' => $admin->id,
        ]);

        $this->get(route('admin.activity-logs.index'))
            ->assertOk()
            ->assertSee('Kemeja Sutra Ivory Edisi 2')
            ->assertSee('Admin Penjahit');

        $this->get(route('admin.activity-logs.index', ['tipe' => 'portfolio']))
            ->assertOk()
            ->assertSee('Kemeja Sutra Ivory Edisi 2');
    }
}
