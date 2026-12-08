<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AppSettingTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        // Clean up any test uploads in public/uploads/settings
        $uploadDir = public_path('uploads/settings');
        if (File::isDirectory($uploadDir)) {
            $files = File::files($uploadDir);
            foreach ($files as $file) {
                if (str_starts_with($file->getFilename(), 'test_')) {
                    File::delete($file->getPathname());
                }
            }
        }

        parent::tearDown();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/pengaturan');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_pengaturan_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/pengaturan');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Setting/Index')
            ->has('setting')
            ->where('setting.nama_pt', 'POLITEKNIK KRAKATAU')
        );
    }

    public function test_user_can_update_app_settings(): void
    {
        $user = User::factory()->create();

        $payload = [
            'nama_pt' => 'Universitas Teknologi Cilegon',
            'singkatan_pt' => 'UTC',
            'nama_yayasan' => 'Yayasan Pendidikan Teknologi',
            'alamat' => 'Jl. Jenderal Sudirman No. 10',
            'telepon' => '(0254) 123-456',
            'email' => 'info@utc.ac.id',
            'website' => 'www.utc.ac.id',
            'kota' => 'Cilegon',
        ];

        $response = $this->actingAs($user)->post('/pengaturan', $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('app_settings', [
            'nama_pt' => 'Universitas Teknologi Cilegon',
            'singkatan_pt' => 'UTC',
            'email' => 'info@utc.ac.id',
        ]);

        $setting = AppSetting::current();
        $this->assertSame('Universitas Teknologi Cilegon', $setting->nama_pt);
        $this->assertSame('UTC', $setting->singkatan_pt);
    }

    public function test_user_can_upload_custom_logo(): void
    {
        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('test_logo.png', 120, 120);

        $response = $this->actingAs($user)->post('/pengaturan', [
            'nama_pt' => 'Institut Krakatau Unggul',
            'singkatan_pt' => 'IKU',
            'kota' => 'Cilegon',
            'logo' => $file,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $setting = AppSetting::current();
        $this->assertNotNull($setting->logo_path);
        $this->assertFileExists(public_path($setting->logo_path));

        // Clean up immediately
        if (File::exists(public_path($setting->logo_path))) {
            File::delete(public_path($setting->logo_path));
        }
    }

    public function test_user_can_reset_custom_logo(): void
    {
        $user = User::factory()->create();

        // Create a dummy logo file
        $uploadDir = public_path('uploads/settings');
        if (! File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }
        $dummyPath = 'uploads/settings/test_dummy_logo.png';
        File::put(public_path($dummyPath), 'fake image data');

        $setting = AppSetting::current();
        $setting->update(['logo_path' => $dummyPath]);

        $this->assertFileExists(public_path($dummyPath));

        $response = $this->actingAs($user)->post('/pengaturan/reset-logo');

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $setting->refresh();
        $this->assertNull($setting->logo_path);
        $this->assertFileDoesNotExist(public_path($dummyPath));
    }

    public function test_app_setting_is_shared_globally_via_inertia(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('app_setting')
            ->where('app_setting.nama_pt', 'POLITEKNIK KRAKATAU')
        );
    }
}
