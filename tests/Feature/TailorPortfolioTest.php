<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Setting;
use App\Models\Testimonial;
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
        ])->assertSessionHasErrors('login');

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

        $admin = User::factory()->create([
            'name' => 'Admin Penjahit',
            'role' => User::ROLE_SUPERADMIN,
        ]);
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

    public function test_admin_can_view_trash_restore_and_force_delete_portfolios(): void
    {
        Storage::fake('public');

        $this->get(route('admin.portfolios.trash'))
            ->assertRedirect(route('admin.login'));

        $admin = User::factory()->create(['name' => 'Admin Arsip']);
        $this->actingAs($admin);

        $category = Category::query()->create(['name' => 'Gaun Bridal', 'slug' => 'gaun-bridal']);
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $this->post(route('admin.portfolios.store'), [
            'category_id' => $category->id,
            'title' => 'Gaun Bridal Lace',
            'fabric_type' => 'French Lace',
            'description' => 'Gaun pengantin custom.',
            'image' => UploadedFile::fake()->createWithContent('bridal.png', $pngBytes),
        ])->assertRedirect(route('admin.portfolios.index'));

        $portfolio = Portfolio::query()->where('title', 'Gaun Bridal Lace')->firstOrFail();
        $storedPath = $portfolio->image;

        $this->delete(route('admin.portfolios.destroy', $portfolio))
            ->assertRedirect(route('admin.portfolios.index'));

        $this->get(route('admin.portfolios.trash'))
            ->assertOk()
            ->assertSee('Gaun Bridal Lace');

        $this->patch(route('admin.portfolios.restore', $portfolio->id))
            ->assertRedirect(route('admin.portfolios.trash'));

        $this->assertNotSoftDeleted('portfolios', ['id' => $portfolio->id]);
        $this->get(route('gallery.show', $portfolio))->assertOk();
        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'portfolio',
            'event' => 'restored',
            'subject_id' => $portfolio->id,
            'causer_id' => $admin->id,
        ]);

        $this->delete(route('admin.portfolios.destroy', $portfolio))
            ->assertRedirect(route('admin.portfolios.index'));

        $this->delete(route('admin.portfolios.force-delete', $portfolio->id))
            ->assertRedirect(route('admin.portfolios.trash'));

        $this->assertDatabaseMissing('portfolios', ['id' => $portfolio->id]);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_admin_can_manage_testimonials_and_display_them_on_home_page(): void
    {
        Storage::fake('public');

        $this->get(route('admin.testimonials.index'))
            ->assertRedirect(route('admin.login'));

        $admin = User::factory()->create();
        $this->actingAs($admin);

        $this->post(route('admin.testimonials.store'), [])
            ->assertSessionHasErrors(['customer_name', 'garment_type', 'review']);

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $this->post(route('admin.testimonials.store'), [
            'customer_name' => 'Ibu Ratna Sari',
            'garment_type' => 'Kebaya Akad Brokat',
            'review' => 'Jahitannya sangat rapi dan pas di badan tanpa perlu banyak revisi.',
            'photo' => UploadedFile::fake()->createWithContent('ratna.png', $pngBytes),
        ])->assertRedirect(route('admin.testimonials.index'));

        $testimonial = Testimonial::query()->where('customer_name', 'Ibu Ratna Sari')->firstOrFail();
        $photoPath = $testimonial->photo;

        $this->assertNotNull($photoPath);
        Storage::disk('public')->assertExists($photoPath);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Ibu Ratna Sari')
            ->assertSee('Kebaya Akad Brokat')
            ->assertSee('Jahitannya sangat rapi dan pas di badan tanpa perlu banyak revisi.');

        $this->delete(route('admin.testimonials.destroy', $testimonial))
            ->assertRedirect(route('admin.testimonials.index'));

        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
        Storage::disk('public')->assertMissing($photoPath);
    }

    public function test_home_page_renders_interactive_cost_estimator_with_whatsapp_link(): void
    {
        config(['atelier.whatsapp_number' => '+62 882-8649-2777']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Simulasi Estimasi Biaya Jahit')
            ->assertSee('Kebaya &amp; Busana Adat', false)
            ->assertSee('Jas &amp; Setelan Formal', false)
            ->assertSee('Bawa Kain Sendiri')
            ->assertSee('Kain dari Atelier / Penjahit')
            ->assertSee('Konsultasi Hasil Simulasi via WhatsApp')
            ->assertSee('https://wa.me/6288286492777?text=', false);
    }

    public function test_admin_can_update_and_delete_dynamic_logo_with_activity_log(): void
    {
        Storage::fake('public');

        $this->post(route('admin.logo.update'), [])
            ->assertRedirect(route('admin.login'));

        $admin = User::factory()->create(['name' => 'Admin Logo']);
        $this->actingAs($admin);

        $this->post(route('admin.logo.update'), [])
            ->assertSessionHasErrors('logo');

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $this->post(route('admin.logo.update'), [
            'logo' => UploadedFile::fake()->createWithContent('logo-baru.png', $pngBytes),
        ])->assertRedirect();

        $setting = Setting::query()->where('key', Setting::SITE_LOGO_KEY)->firstOrFail();
        $storedPath = $setting->value;

        $this->assertNotNull($storedPath);
        Storage::disk('public')->assertExists($storedPath);
        $this->assertStringContainsString('/storage/'.$storedPath, Setting::logoUrl());

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'setting',
            'event' => 'created',
            'subject_id' => $setting->id,
            'causer_id' => $admin->id,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('window.openLogoModal()', false);

        $this->delete(route('admin.logo.destroy'))
            ->assertRedirect();

        $setting->refresh();
        $this->assertNull($setting->value);
        Storage::disk('public')->assertMissing($storedPath);
        $this->assertStringContainsString('images/logo-alya.png', Setting::logoUrl());

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'setting',
            'event' => 'updated',
            'subject_id' => $setting->id,
            'causer_id' => $admin->id,
        ]);
    }

    public function test_public_register_is_closed_and_superadmin_can_manage_employees(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [])->assertNotFound();

        $superadmin = User::factory()->create([
            'name' => 'Pemilik Alya',
            'username' => 'adminalya123',
            'role' => User::ROLE_SUPERADMIN,
        ]);

        $this->actingAs($superadmin);

        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Kelola Admin / Pegawai');

        $this->post(route('admin.users.store'), [
            'name' => 'Sinta Pegawai',
            'username' => 'sintapegawai',
            'email' => 'sinta@alya.test',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.users.index'));

        $employee = User::query()->where('username', 'sintapegawai')->firstOrFail();
        $this->assertSame(User::ROLE_ADMIN, $employee->role);

        $this->patch(route('admin.users.reset-password', $employee), [
            'password' => 'baru12345',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'user',
            'event' => 'password_reset',
            'subject_id' => $employee->id,
            'causer_id' => $superadmin->id,
        ]);

        $this->delete(route('admin.users.destroy', $superadmin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $superadmin->id]);

        $this->delete(route('admin.users.destroy', $employee))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $employee->id]);
    }

    public function test_employee_cannot_access_user_management_but_can_change_own_password(): void
    {
        $employee = User::factory()->create([
            'username' => 'pegawaialya',
            'password' => Hash::make('pegawai123'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->post(route('admin.login.submit'), [
            'login' => 'pegawaialya',
            'password' => 'pegawai123',
        ])->assertRedirect(route('admin.portfolios.index'));

        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('admin.activity-logs.index'))->assertForbidden();
        $this->post(route('admin.users.store'), [
            'name' => 'Hacker',
            'username' => 'hacker123',
            'password' => 'secret123',
        ])->assertForbidden();

        $this->get(route('admin.account.edit'))->assertOk();

        $this->put(route('admin.account.password.update'), [
            'current_password' => 'pegawai123',
            'password' => 'pegawaibaru123',
            'password_confirmation' => 'pegawaibaru123',
        ])->assertRedirect(route('admin.account.edit'));

        $employee->refresh();
        $this->assertTrue(Hash::check('pegawaibaru123', $employee->password));
    }

    public function test_admin_can_update_boutique_profile_and_home_displays_location_map(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Jl. Nuri No. 6')
            ->assertSee('@alya_official29')
            ->assertSee('Buka Rute di Google Maps');

        $this->get(route('admin.boutique-profile.edit'))
            ->assertRedirect(route('admin.login'));

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin);

        $this->get(route('admin.boutique-profile.edit'))
            ->assertOk()
            ->assertSee('Profil &amp; Lokasi Alya', false);

        $this->put(route('admin.boutique-profile.update'), [
            'boutique_address' => 'Jl. Sudirman No. 10, Prabumulih',
            'boutique_hours' => 'Senin - Sabtu, 09.00 - 17.00 WIB',
            'instagram_handle' => '@alya_baru',
            'instagram_url' => 'https://www.instagram.com/alya_baru/',
            'google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=-3.42,104.24',
            'google_maps_embed_url' => '<iframe src="https://maps.google.com/maps?q=-3.42,104.24&output=embed" width="600"></iframe>',
        ])->assertRedirect(route('admin.boutique-profile.edit'));

        $profile = Setting::boutiqueProfile();
        $this->assertSame('Jl. Sudirman No. 10, Prabumulih', $profile['boutique_address']);
        $this->assertSame('https://maps.google.com/maps?q=-3.42,104.24&output=embed', $profile['google_maps_embed_url']);

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'setting',
            'causer_id' => $admin->id,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Jl. Sudirman No. 10, Prabumulih')
            ->assertSee('@alya_baru')
            ->assertSee('https://maps.google.com/maps?q=-3.42,104.24&amp;output=embed', false);
    }

    public function test_about_alya_page_is_accessible_and_displays_story_and_location_map(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Cerita Singkat Alya')
            ->assertSee('Filosofi Brand ALYA')
            ->assertSee('Akurat')
            ->assertSee('Lengkap')
            ->assertSee('Yakin')
            ->assertSee('Artistik')
            ->assertSee('Jl. Nuri No. 6')
            ->assertSee('WhatsApp')
            ->assertSee('@alya_official29')
            ->assertSee('Buka Rute di Google Maps');
    }

    public function test_application_uses_asia_jakarta_timezone_and_indonesian_locale(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
        $this->assertSame('id', config('app.locale'));
        $this->assertSame('id_ID', config('app.faker_locale'));

        $superadmin = User::factory()->create(['role' => User::ROLE_SUPERADMIN]);
        $this->actingAs($superadmin);

        $this->get(route('admin.activity-logs.index'))
            ->assertOk()
            ->assertSee('WIB');
    }
}
