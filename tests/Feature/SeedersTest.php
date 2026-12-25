<?php

namespace Tests\Feature;

use App\Enums\DocumentStatus;
use App\Enums\PublisherType;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Models\ReadingHistory;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DomainSeeder;
use Database\Seeders\LicenseSeeder;
use Database\Seeders\PublisherSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_reference_seeders_populate_active_domains_publishers_and_licenses_with_smart_select_thresholds(): void
    {
        $this->seed([
            DomainSeeder::class,
            PublisherSeeder::class,
            LicenseSeeder::class,
        ]);

        $this->assertGreaterThanOrEqual(12, Domain::active()->count());
        $this->assertGreaterThanOrEqual(12, Publisher::active()->count());
        $this->assertSame(6, License::active()->count());

        // Mix of all 3 publisher types
        $types = Publisher::active()->pluck('type')->map(fn (PublisherType $t) => $t->value)->unique()->all();
        $this->assertContains(PublisherType::Edition->value, $types);
        $this->assertContains(PublisherType::Etablissement->value, $types);
        $this->assertContains(PublisherType::Organisation->value, $types);

        // Exact 6 open licenses with URL and description
        $expectedCodes = ['CC-BY-4.0', 'CC-BY-SA-4.0', 'CC0-1.0', 'MIT', 'GNU-FDL', 'PUBLIC-DOMAIN'];
        foreach ($expectedCodes as $code) {
            $license = License::where('code', $code)->first();
            $this->assertNotNull($license, "Licence manquante : {$code}");
            $this->assertTrue($license->is_active);
            $this->assertNotEmpty($license->name);
            $this->assertNotEmpty($license->url);
            $this->assertNotEmpty($license->description);
        }
    }

    public function test_user_seeder_creates_two_admins_and_three_realistic_clients(): void
    {
        $this->seed(UserSeeder::class);

        $this->assertSame(2, User::admins()->count());
        $this->assertSame(3, User::clients()->count());

        foreach (['admin', 'admin2'] as $adminUsername) {
            $admin = User::where('username', $adminUsername)->first();
            $this->assertNotNull($admin);
            $this->assertSame(UserRole::Admin, $admin->role);
            $this->assertSame(UserStatus::Active, $admin->status);
            $this->assertTrue($admin->hasVerifiedEmail());
            $this->assertTrue($admin->hasAcceptedCurrentTerms());
            $this->assertTrue(Hash::check('password', $admin->password));
        }

        $demo = User::where('username', 'lecteur_demo')->firstOrFail();
        $this->assertSame(UserRole::Client, $demo->role);
        $this->assertSame(UserStatus::Active, $demo->status);
        $this->assertTrue($demo->hasVerifiedEmail());
        $this->assertTrue($demo->hasAcceptedCurrentTerms());
        $this->assertTrue($demo->canPublishDocuments());
        $this->assertTrue(Hash::check('password', $demo->password));

        $newReader = User::where('username', 'nouveau_lecteur')->firstOrFail();
        $this->assertSame(UserRole::Client, $newReader->role);
        $this->assertSame(UserStatus::Active, $newReader->status);
        $this->assertNull($newReader->email);
        $this->assertFalse($newReader->hasVerifiedEmail());
        $this->assertFalse($newReader->hasAcceptedCurrentTerms());
        $this->assertFalse($newReader->canPublishDocuments());
        $this->assertTrue(Hash::check('password', $newReader->password));

        $suspended = User::where('username', 'lecteur_suspendu')->firstOrFail();
        $this->assertSame(UserRole::Client, $suspended->role);
        $this->assertSame(UserStatus::Suspended, $suspended->status);
        $this->assertNotEmpty($suspended->status_reason);
        $this->assertNotNull($suspended->suspended_at);
        $this->assertTrue(Hash::check('password', $suspended->password));
    }

    public function test_database_seeder_populates_eight_documents_across_all_statuses_demo_pdf_interactions_notifications_and_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(2, User::admins()->count());
        $this->assertSame(3, User::clients()->count());
        $this->assertGreaterThanOrEqual(12, Domain::active()->count());
        $this->assertGreaterThanOrEqual(12, Publisher::active()->count());
        $this->assertSame(6, License::active()->count());

        // 8 documents across all 4 statuses: 4 approved, 2 pending, 1 changes_requested, 1 rejected
        $this->assertSame(8, Document::count());
        $this->assertSame(4, Document::where('status', DocumentStatus::Approved)->count());
        $this->assertSame(2, Document::where('status', DocumentStatus::Pending)->count());
        $this->assertSame(1, Document::where('status', DocumentStatus::ChangesRequested)->count());
        $this->assertSame(1, Document::where('status', DocumentStatus::Rejected)->count());

        $admin = User::where('username', 'admin')->firstOrFail();
        $demo = User::where('username', 'lecteur_demo')->firstOrFail();

        $changesRequested = Document::where('status', DocumentStatus::ChangesRequested)->firstOrFail();
        $this->assertNotEmpty($changesRequested->moderation_note);
        $this->assertSame($admin->id, $changesRequested->moderated_by);
        $this->assertNotNull($changesRequested->moderated_at);

        $rejected = Document::where('status', DocumentStatus::Rejected)->firstOrFail();
        $this->assertNotEmpty($rejected->moderation_note);
        $this->assertSame($admin->id, $rejected->moderated_by);
        $this->assertNotNull($rejected->moderated_at);

        // Valid multi-page demo PDF on local (private) disk
        $this->assertTrue(Storage::disk('local')->exists('pdfs/demo-sample.pdf'));
        $pdfContent = Storage::disk('local')->get('pdfs/demo-sample.pdf');
        $this->assertStringStartsWith('%PDF-', $pdfContent);
        $this->assertStringContainsString('/Count 6', $pdfContent);

        // Realistic interactions for lecteur_demo
        $this->assertGreaterThanOrEqual(2, $demo->readingList()->count());
        $this->assertGreaterThanOrEqual(1, $demo->favorites()->count());
        $this->assertGreaterThanOrEqual(2, ReadingHistory::where('user_id', $demo->id)->count());
        $this->assertGreaterThanOrEqual(3, Review::count());

        // Initial notifications for admin and lecteur_demo
        $adminNotificationsCount = $admin->notifications()->count();
        $demoNotificationsCount = $demo->notifications()->count();
        $this->assertGreaterThanOrEqual(2, $adminNotificationsCount);
        $this->assertGreaterThanOrEqual(2, $demoNotificationsCount);

        // Running DatabaseSeeder a second time must be strictly idempotent
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(2, User::admins()->count());
        $this->assertSame(3, User::clients()->count());
        $this->assertSame(14, Domain::count());
        $this->assertSame(14, Publisher::count());
        $this->assertSame(6, License::count());
        $this->assertSame(8, Document::count());
        $this->assertSame($adminNotificationsCount, $admin->notifications()->count());
        $this->assertSame($demoNotificationsCount, $demo->notifications()->count());
    }
}
