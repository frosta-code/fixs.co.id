<?php

namespace Tests\Feature;

use App\Models\Crew\CrewUser;
use App\Models\Crew\ProjectSite;
use Database\Seeders\CrewSiteSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;
use ZipArchive;

class CrewSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CrewSiteSeeder::class);
    }
    public function test_public_website_is_isolated_and_robots_disallows_crew_site(): void
    {
        $res = $this->get('/');
        $res->assertOk();
        $res->assertDontSee('/crew-site');

        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Disallow: /crew-site', $robots);
    }

    public function test_crew_site_pwa_and_noindex_headers(): void
    {
        $login = $this->get('/crew-site/login');
        $login->assertOk();
        $login->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
        $login->assertSee('noindex, nofollow', false);

        $manifest = $this->get('/crew-site/manifest.webmanifest');
        $manifest->assertOk();
        $manifest->assertJsonPath('start_url', '/crew-site/');
        $manifest->assertJsonPath('scope', '/crew-site/');

        $sw = $this->get('/crew-site/sw.js');
        $sw->assertOk();
        $sw->assertHeader('Service-Worker-Allowed', '/crew-site/');

        $this->get('/crew-site/icon.svg')->assertOk();
        $this->get('/crew-site')->assertRedirect('/crew-site/login');
    }

    public function test_all_authenticated_crew_site_pages_and_exports_render_cleanly(): void
    {
        $admin = CrewUser::where('employee_number', 'IT001')->firstOrFail();
        $this->actingAs($admin, 'crew');

        foreach ([
            '/crew-site',
            '/crew-site/history',
            '/crew-site/requests',
            '/crew-site/kiosk',
            '/crew-site/sites',
            '/crew-site/workers',
            '/crew-site/workers?view=cards',
            '/crew-site/workers/id-cards/batch',
            '/crew-site/shifts',
            '/crew-site/anomalies',
            '/crew-site/anomalies?tab=missing',
            '/crew-site/anomalies?tab=overtime',
            '/crew-site/anomalies?tab=halfday',
            '/crew-site/recap',
            '/crew-site/recap?tab=matrix',
            '/crew-site/recap?tab=logs',
            '/crew-site/recap/print',
            '/crew-site/director',
            '/crew-site/settings',
        ] as $url) {
            $res = $this->get($url);
            $res->assertOk();
            $res->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
        }

        // Verify CSV export
        $csv = $this->get('/crew-site/recap/export/csv');
        $csv->assertOk();

        // Verify 3-sheet XLSX export is valid OOXML
        $xlsx = $this->get('/crew-site/recap/export/xlsx');
        $xlsx->assertOk();
        $file = $xlsx->getFile()->getPathname();
        $zip = new ZipArchive();
        $this->assertTrue($zip->open($file) === true);
        $this->assertNotFalse($zip->locateName('xl/worksheets/sheet1.xml'));
        $this->assertNotFalse($zip->locateName('xl/worksheets/sheet2.xml'));
        $this->assertNotFalse($zip->locateName('xl/worksheets/sheet3.xml'));
        $zip->close();
    }

    public function test_offline_sync_idempotency_and_kiosk_pin_unlock(): void
    {
        $spv = CrewUser::where('employee_number', 'MANDOR-BKL')->firstOrFail();
        $site = ProjectSite::where('site_code', 'BKL-SR')->firstOrFail();
        $this->actingAs($spv, 'crew');

        // Kiosk unlock with PIN 1234
        $this->post('/crew-site/kiosk/unlock', ['pin' => '1234'])
            ->assertRedirect('/crew-site/kiosk');
        $this->get('/crew-site/kiosk')->assertOk()->assertSee('Mode Mandor');

        // Idempotent Clock-In sync test (using future test date to not clash with seeded data, then clean up)
        $uuidIn = (string) Str::uuid();
        $testDate = '2026-01-05';
        \App\Models\Crew\Attendance::where('user_id', $spv->id)->whereDate('work_date', $testDate)->delete();

        $payload = [
            'action' => 'clock_in',
            'client_uuid' => $uuidIn,
            'site_id' => $site->id,
            'work_date' => $testDate,
            'lat' => $site->latitude,
            'lng' => $site->longitude,
            'gps_accuracy_m' => 15,
            'is_offline' => true,
            'captured_at_device' => $testDate . 'T00:05:00Z',
        ];

        $first = $this->postJson('/crew-site/api/v1/attendance/sync', $payload);
        $first->assertOk()->assertJsonPath('ok', true)->assertJsonPath('status', 'ok');

        // Replay same UUID -> idempotent duplicate_ok
        $replay = $this->postJson('/crew-site/api/v1/attendance/sync', $payload);
        $replay->assertOk()->assertJsonPath('ok', true)->assertJsonPath('status', 'duplicate_ok');

        // Clean up test record
        \App\Models\Crew\Attendance::where('clock_in_uuid', $uuidIn)->delete();
    }

    public function test_worker_auto_nip_photo_upload_and_superadmin_credentials(): void
    {
        $admin = CrewUser::where('employee_number', 'IT001')->firstOrFail();
        $hr = CrewUser::where('employee_number', 'HR-FROSTA')->firstOrFail();

        // Superadmin sees ID & Sandi/PIN column; HR does not
        $this->actingAs($admin, 'crew')->get('/crew-site/workers')
            ->assertOk()
            ->assertSee('Sandi / PIN')
            ->assertSee('FrostaHR#2026');

        $this->actingAs($hr, 'crew')->get('/crew-site/workers')
            ->assertOk()
            ->assertDontSee('Sandi / PIN')
            ->assertDontSee('CrewAdmin#2026');

        // Creating a worker auto-generates WRK### NIP and stores base64 photo + encrypted password
        $tinyPng = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';
        $expectedNip = CrewUser::generateNextWorkerNip();

        $this->actingAs($admin, 'crew')->post('/crew-site/workers', [
            'name' => 'Test Worker AutoNIP',
            'role' => 'worker',
            'worker_type' => 'daily',
            'password' => 'SecretTest#2026',
            'photo_base64' => $tinyPng,
        ])->assertRedirect('/crew-site/workers');

        $created = CrewUser::where('employee_number', $expectedNip)->first();
        $this->assertNotNull($created);
        $this->assertMatchesRegularExpression('/^WRK\d{3}$/', $created->employee_number);
        $this->assertEquals('SecretTest#2026', $created->decrypted_password);
        $this->assertNotNull($created->photo_path);

        // Clean up test user & file
        if ($created->photo_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($created->photo_path);
        }
        $created->delete();
    }

    public function test_portrait_id_card_splits_full_name_onto_separate_lines_without_mid_word_cut(): void
    {
        $budi = CrewUser::where('employee_number', 'MANDOR-BKL')->firstOrFail();
        $split = $budi->splitCardName();
        $this->assertSame('Budi Santoso', $split['primary']);
        $this->assertSame('(Mandor Bengkulu)', $split['secondary']);

        $plain = new CrewUser(['name' => 'Ahmad Fauzi']);
        $this->assertSame(['primary' => 'Ahmad Fauzi', 'secondary' => null], $plain->splitCardName());

        $admin = CrewUser::where('employee_number', 'IT001')->firstOrFail();
        $this->actingAs($admin, 'crew');

        $cardsHtml = $this->get('/crew-site/workers?view=cards');
        $cardsHtml->assertOk();
        $cardsHtml->assertSee('>Budi Santoso</div>', false);
        $cardsHtml->assertSee('>(Mandor Bengkulu)</div>', false);

        $batchHtml = $this->get('/crew-site/workers/id-cards/batch');
        $batchHtml->assertOk();
        $batchHtml->assertSee('<div class="name">Budi Santoso</div>', false);
        $batchHtml->assertSee('<div class="name-sub">(Mandor Bengkulu)</div>', false);
    }
}
