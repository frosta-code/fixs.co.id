<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\MenuItem;
use App\Models\Service;
use App\Models\BlogPost;
use App\Models\ContactInquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\FixsDataSeeder;

class FixsWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(FixsDataSeeder::class);
    }

    /**
     * Test all public pages render with HTTP 200.
     */
    public function test_public_pages_render_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('PT. Frosta Inti Kreasi');

        $response = $this->get('/services');
        $response->assertStatus(200);

        $response = $this->get('/about');
        $response->assertStatus(200);

        $response = $this->get('/blog');
        $response->assertStatus(200);

        $response = $this->get('/single-post');
        $response->assertStatus(200);

        $response = $this->get('/contact-us');
        $response->assertStatus(200);
    }

    /**
     * Test AJAX contact form submission.
     */
    public function test_contact_form_submission(): void
    {
        $payload = [
            'name' => 'Budi Santoso',
            'email' => 'budi@test.com',
            'phone' => '08123456789',
            'subject' => 'Proyek U-Ditch Drainase',
            'message' => 'Halo, kami butuh penawaran untuk saluran u-ditch volume 500 meter.',
        ];

        $response = $this->postJson('/contact/send', $payload);
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'budi@test.com',
            'name' => 'Budi Santoso',
        ]);
    }

    /**
     * Test Unauthenticated Admin access redirects to login.
     */
    public function test_unauthenticated_admin_redirects_to_login(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');

        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/admin/login');

        $loginPage = $this->get('/admin/login');
        $loginPage->assertStatus(200);
        $loginPage->assertSee('PANEL ADMINISTRATOR');
    }

    /**
     * Test Admin Login and Protected CMS Dashboard.
     */
    public function test_admin_dashboard_access(): void
    {
        $user = User::first();

        // Authenticated access
        $authResponse = $this->actingAs($user)->get('/admin/dashboard');
        $authResponse->assertStatus(200);
        $authResponse->assertSee('Ringkasan Dashboard');
    }

    /**
     * Test All Admin Management Pages Render.
     */
    public function test_all_admin_management_pages(): void
    {
        $user = User::first();

        $routes = [
            '/admin/menu',
            '/admin/pages',
            '/admin/services',
            '/admin/services/create',
            '/admin/blog',
            '/admin/blog/create',
            '/admin/inquiries',
            '/admin/settings',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($user)->get($route);
            $response->assertStatus(200);
        }
    }

    /**
     * Test Dynamic Nested Menu Builder CRUD.
     */
    public function test_menu_builder_crud(): void
    {
        $user = User::first();
        $parentMenu = MenuItem::first();

        // 1. Create nested sub-menu
        $response = $this->actingAs($user)->post('/admin/menu', [
            'title' => 'Sub Layanan Khusus',
            'url' => '/services/special',
            'parent_id' => $parentMenu->id,
            'order' => 1,
            'target' => '_self',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/menu');
        $this->assertDatabaseHas('menu_items', [
            'title' => 'Sub Layanan Khusus',
            'parent_id' => $parentMenu->id,
        ]);

        $newMenu = MenuItem::where('title', 'Sub Layanan Khusus')->first();

        // 2. Update menu
        $updateResponse = $this->actingAs($user)->put('/admin/menu/' . $newMenu->id, [
            'title' => 'Sub Layanan Khusus Updated',
            'url' => '/services/special-updated',
            'parent_id' => $parentMenu->id,
            'order' => 2,
            'target' => '_self',
            'is_active' => '1',
        ]);
        $updateResponse->assertRedirect('/admin/menu');
        $this->assertDatabaseHas('menu_items', [
            'title' => 'Sub Layanan Khusus Updated',
        ]);

        // 3. Delete menu
        $deleteResponse = $this->actingAs($user)->delete('/admin/menu/' . $newMenu->id);
        $deleteResponse->assertRedirect('/admin/menu');
        $this->assertDatabaseMissing('menu_items', [
            'id' => $newMenu->id,
        ]);
    }

    /**
     * Test Page Content Editor.
     */
    public function test_page_content_editor(): void
    {
        $user = User::first();

        $response = $this->actingAs($user)->post('/admin/pages/hero', [
            'title' => 'SOLUSI INFRASTRUKTUR INDONESIA',
            'subtitle' => 'Kualitas Tanpa Kompromi',
            'content' => 'Deskripsi baru yang telah diperbarui melalui CMS.',
            'cta_text' => 'HUBUNGI KAMI',
            'cta_link' => '/contact-us',
        ]);

        $response->assertRedirect('/admin/pages');
        $this->assertDatabaseHas('page_sections', [
            'page' => 'home',
            'section_key' => 'hero',
            'title' => 'SOLUSI INFRASTRUKTUR INDONESIA',
        ]);
    }
}

