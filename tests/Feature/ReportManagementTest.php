<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Report;
use App\Models\Resident;
use App\Models\ReportCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ReportManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_authenticated_user_can_create_report()
    {
        $user = User::factory()->create();
        $resident = Resident::factory()->create(['user_id' => $user->id]);
        $category = ReportCategory::factory()->create();

        $response = $this->actingAs($user)->post('/reports', [
            'title' => 'Test Report',
            'description' => 'This is a test report description',
            'report_category_id' => $category->id,
            'address' => 'Jl. Test No. 1',
            'is_anonymous' => false,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reports', [
            'title' => 'Test Report',
            'resident_id' => $resident->id,
        ]);
    }

    public function test_guest_cannot_create_report()
    {
        $category = ReportCategory::factory()->create();

        $response = $this->post('/reports', [
            'title' => 'Test Report',
            'description' => 'This is a test report',
            'report_category_id' => $category->id,
        ]);

        $response->assertRedirect('/login');
    }

    public function test_report_has_pending_status_after_creation()
    {
        $user = User::factory()->create();
        $resident = Resident::factory()->create(['user_id' => $user->id]);
        $category = ReportCategory::factory()->create();

        $this->actingAs($user)->post('/reports', [
            'title' => 'Test Report',
            'description' => 'Test description',
            'report_category_id' => $category->id,
            'address' => 'Test address',
        ]);

        $report = Report::first();
        $this->assertNotNull($report);
        
        $latestStatus = $report->statuses()->latest()->first();
        $this->assertNotNull($latestStatus);
        $this->assertEquals('pending', $latestStatus->status);
    }

    public function test_guest_can_view_public_reports_index()
    {
        $response = $this->get('/public/reports');
        $response->assertStatus(200);
    }

    public function test_guest_can_view_approved_report_detail()
    {
        $user = User::factory()->create();
        $resident = Resident::factory()->create(['user_id' => $user->id]);
        $report = Report::factory()->create(['resident_id' => $resident->id]);
        $report->statuses()->create(['status' => 'delivered']);

        $response = $this->get("/public/reports/{$report->id}");
        $response->assertStatus(200);
        $response->assertSee($report->title);
    }

    public function test_guest_cannot_view_pending_report_detail()
    {
        $user = User::factory()->create();
        $resident = Resident::factory()->create(['user_id' => $user->id]);
        $report = Report::factory()->create(['resident_id' => $resident->id]);
        $report->statuses()->create(['status' => 'pending']);

        $response = $this->get("/public/reports/{$report->id}");
        $response->assertStatus(404);
    }

    public function test_user_can_upload_image_with_report()
    {
        $user = User::factory()->create();
        $resident = Resident::factory()->create(['user_id' => $user->id]);
        $category = ReportCategory::factory()->create();
        $file = UploadedFile::fake()->image('test.jpg');

        $response = $this->actingAs($user)->post('/reports', [
            'title' => 'Test Report with Image',
            'description' => 'Test description',
            'report_category_id' => $category->id,
            'address' => 'Test address',
            'image' => $file,
        ]);

        $response->assertRedirect();
        $report = Report::first();
        $this->assertNotNull($report->image);
        Storage::disk('public')->assertExists($report->image);
    }
}
