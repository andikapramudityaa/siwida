<?php

namespace Tests\Feature;

use App\Models\RequestTourism;
use App\Models\Tourism;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiwidaFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_search_and_village_filter_work(): void
    {
        $village = Village::factory()->create(['name' => 'Purasari', 'slug' => 'Purasari']);
        $otherVillage = Village::factory()->create(['name' => 'Karacak', 'slug' => 'Karacak']);

        $tourism = Tourism::factory()->create([
            'village_id' => $village->id,
            'name' => 'Curug Uji Coba',
            'slug' => 'curug-uji-coba',
        ]);

        Tourism::factory()->create([
            'village_id' => $otherVillage->id,
            'name' => 'Bukit Uji Coba',
            'slug' => 'bukit-uji-coba',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Curug Uji Coba')
            ->assertSee('Bukit Uji Coba');

        $this->get('/?search=Curug')
            ->assertOk()
            ->assertSee('Curug Uji Coba')
            ->assertDontSee('Bukit Uji Coba');

        $this->get('/?search=Tidak Ada')
            ->assertOk()
            ->assertSee('Belum ada destinasi yang cocok');

        $this->get('/villages/'.$village->slug)
            ->assertOk()
            ->assertSee('Pesona Desa Purasari')
            ->assertSee($tourism->name)
            ->assertDontSee('Bukit Uji Coba');
    }

    public function test_guest_can_register_login_and_logout(): void
    {
        $this->post('/users', [
            'username' => 'warga_baru',
            'name' => 'Warga Baru',
            'phoneNumber' => '081234567890',
            'password' => 'rahasia123',
        ])->assertRedirect('/login');

        $this->assertDatabaseHas('users', [
            'username' => 'warga_baru',
            'isAdmin' => 0,
        ]);

        $this->post('/validate', [
            'username' => 'warga_baru',
            'password' => 'rahasia123',
        ])->assertRedirect('/');

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_regular_user_can_submit_a_tourism_request(): void
    {
        Storage::fake('public');

        $village = Village::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/requestTourisms/create')
            ->assertOk()
            ->assertSee('Ajukan informasi wisata baru');

        $this->actingAs($user)
            ->post('/requestTourisms', [
                'village_id' => $village->id,
                'name' => 'Curug Baru',
                'image' => UploadedFile::fake()->create('curug.jpg', 120, 'image/jpeg'),
                'daysOpen' => 'Setiap Hari',
                'hoursOpen' => '08.00 - 17.00 WIB',
                'fee' => '10.000',
                'facility' => 'Parkir, Toilet, Mushola',
                'desc' => 'Mohon menambahkan data wisata baru.',
                'type' => '1',
            ])->assertRedirect();

        $request = RequestTourism::firstOrFail();

        $this->assertSame($user->id, $request->user_id);
        $this->assertSame($village->id, $request->village_id);
        $this->assertSame('Tambah', $request->type);
        Storage::disk('public')->assertExists($request->image);
    }

    public function test_guest_is_redirected_from_the_request_form(): void
    {
        $this->get('/requestTourisms/create')
            ->assertRedirect('/login');
    }

    public function test_admin_can_create_update_and_delete_tourism(): void
    {
        Storage::fake('public');

        $village = Village::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/tourisms')
            ->assertOk()
            ->assertSee('Kelola Wisata');

        $this->actingAs($admin)
            ->post('/admin/tourisms', [
                'village_id' => $village->id,
                'name' => 'Curug Admin Baru',
                'image' => UploadedFile::fake()->create('wisata.jpg', 150, 'image/jpeg'),
                'daysOpen' => 'Setiap Hari',
                'hoursOpen' => '08.00 - 17.00 WIB',
                'fee' => '15.000',
                'facility' => 'Parkir, Toilet, Mushola',
                'lat' => '-6.630500',
                'lng' => '106.630000',
            ])->assertRedirect('/admin/tourisms/');

        $tourism = Tourism::where('slug', 'curug-admin-baru')->firstOrFail();

        $this->assertSame($village->id, $tourism->village_id);
        Storage::disk('public')->assertExists($tourism->image);

        $this->actingAs($admin)
            ->get('/admin/tourisms/'.$tourism->slug.'/edit')
            ->assertOk()
            ->assertSee('Ubah Wisata');

        $this->actingAs($admin)
            ->put('/admin/tourisms/'.$tourism->slug, [
                'village_id' => $village->id,
                'name' => 'Curug Admin Diperbarui',
                'oldImage' => $tourism->image,
                'daysOpen' => 'Senin - Minggu',
                'hoursOpen' => '09.00 - 17.00 WIB',
                'fee' => '20.000',
                'facility' => 'Parkir, Toilet, Gazebo',
                'lat' => '-6.631000',
                'lng' => '106.631000',
            ])->assertRedirect('/admin/tourisms/');

        $this->assertDatabaseHas('tourisms', [
            'id' => $tourism->id,
            'name' => 'Curug Admin Diperbarui',
            'slug' => 'curug-admin-diperbarui',
        ]);

        $this->actingAs($admin)
            ->delete('/admin/tourisms/curug-admin-diperbarui')
            ->assertRedirect('/admin/tourisms');

        $this->assertDatabaseMissing('tourisms', ['id' => $tourism->id]);
    }

    public function test_admin_can_review_and_delete_requests(): void
    {
        $village = Village::factory()->create();
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $request = RequestTourism::factory()->create([
            'village_id' => $village->id,
            'user_id' => $user->id,
            'name' => 'Permintaan Uji',
            'type' => 'Tambah',
        ]);

        $this->actingAs($admin)
            ->get('/admin/requestTourisms')
            ->assertOk()
            ->assertSee('Permintaan Uji');

        $this->actingAs($admin)
            ->get('/admin/requestTourisms/'.$request->id)
            ->assertOk()
            ->assertSee('Permintaan Uji');

        $this->actingAs($admin)
            ->delete('/admin/requestTourisms/'.$request->id)
            ->assertRedirect('/admin/requestTourisms');

        $this->assertDatabaseMissing('request_tourisms', ['id' => $request->id]);
    }

    public function test_admin_can_update_promote_and_delete_users(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create([
            'username' => 'warga_uji',
            'name' => 'Warga Uji',
            'phoneNumber' => '081234567891',
        ]);

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('Warga Uji');

        $this->actingAs($admin)
            ->put('/admin/users/'.$user->username, [
                'name' => 'Warga Diperbarui',
                'phoneNumber' => '081234567892',
            ])->assertRedirect('/admin/users/');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Warga Diperbarui',
            'phoneNumber' => '081234567892',
        ]);

        $this->actingAs($admin)
            ->put('/admin/users/promote/'.$user->username)
            ->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'isAdmin' => 1,
        ]);

        $this->actingAs($admin)
            ->delete('/admin/users/'.$user->username)
            ->assertRedirect('/admin/users');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_regular_user_cannot_access_admin_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/tourisms')->assertForbidden();
        $this->actingAs($user)->get('/admin/users')->assertForbidden();
        $this->actingAs($user)->get('/admin/requestTourisms')->assertForbidden();
    }

    public function test_tourism_detail_page_shows_information_and_related_destinations(): void
    {
        $village = Village::factory()->create();
        $tourism = Tourism::factory()->create([
            'village_id' => $village->id,
            'name' => 'Curug Detail',
            'slug' => 'curug-detail',
        ]);
        $related = Tourism::factory()->create([
            'village_id' => $village->id,
            'name' => 'Telaga Terkait',
            'slug' => 'telaga-terkait',
        ]);

        $this->get('/tourisms/'.$tourism->slug)
            ->assertOk()
            ->assertSee('Curug Detail')
            ->assertSee('data-tourism-map', false)
            ->assertSee('Destinasi lain di Desa '.$village->name)
            ->assertSee($related->name);
    }

    public function test_public_and_admin_layouts_include_theme_toggle_and_early_theme_init(): void
    {
        $admin = User::factory()->create(['isAdmin' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-theme-toggle', false)
            ->assertSee("localStorage.getItem('siwida-theme')", false)
            ->assertSee('prefers-color-scheme: dark', false)
            ->assertSee('name="theme-color"', false)
            ->assertSee('aria-label="Ganti tema ke mode gelap"', false);

        $this->actingAs($admin)
            ->get('/admin/tourisms')
            ->assertOk()
            ->assertSee('data-theme-toggle', false)
            ->assertSee("localStorage.getItem('siwida-theme')", false)
            ->assertSee('name="theme-color"', false);
    }
}
