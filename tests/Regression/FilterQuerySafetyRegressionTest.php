<?php

namespace Tests\Regression;

use App\Models\Document;
use App\Models\ReadingHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilterQuerySafetyRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_handles_crafted_array_query_parameters_without_server_error(): void
    {
        $document = Document::factory()->approved()->create([
            'title' => 'Document Sécurisé Catalogue',
        ]);

        $this->get('/?q[]=x&domain[]=1&publisher[]=2&license[]=3&year[]=2025')
            ->assertOk()
            ->assertSee($document->title);

        $this->get('/catalogue?q[]=x&domain[]=1&publisher[]=2&license[]=3&year[]=2025')
            ->assertOk()
            ->assertSee($document->title);
    }

    public function test_admin_documents_and_clients_handle_crafted_array_query_parameters_without_server_error(): void
    {
        $admin = User::factory()->admin()->create();
        $client = User::factory()->create(['name' => 'Client Sécurisé']);
        $document = Document::factory()->pending()->for($client)->create([
            'title' => 'Document Sécurisé Admin',
        ]);

        $this->actingAs($admin, 'admin')
            ->get('/admin/documents?status[]=pending&q[]=x&domain[]=1&publisher[]=2')
            ->assertOk()
            ->assertSee($document->title);

        $this->actingAs($admin, 'admin')
            ->get('/admin/clients?status[]=active&q[]=x')
            ->assertOk()
            ->assertSee($client->name);
    }

    public function test_personal_space_routes_handle_crafted_array_query_parameters_without_server_error(): void
    {
        $user = User::factory()->create();
        $document = Document::factory()->approved()->create([
            'title' => 'Document Espace Personnel',
        ]);

        $user->readingList()->attach($document->id);
        $user->favorites()->attach($document->id);
        ReadingHistory::create([
            'user_id' => $user->id,
            'document_id' => $document->id,
            'current_page' => 2,
            'total_pages' => 10,
            'last_read_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('/liste-de-lecture?q[]=x&domain[]=1&publisher[]=2&license[]=3&year[]=2025')
            ->assertOk()
            ->assertSee($document->title);

        $this->actingAs($user)
            ->get('/favoris?q[]=x&domain[]=1&publisher[]=2&license[]=3&year[]=2025')
            ->assertOk()
            ->assertSee($document->title);

        $this->actingAs($user)
            ->get('/historique?q[]=x&domain[]=1&publisher[]=2&license[]=3&year[]=2025')
            ->assertOk()
            ->assertSee($document->title);
    }

    public function test_document_scope_filter_ignores_non_scalar_values_safely(): void
    {
        $document = Document::factory()->approved()->create([
            'title' => 'Scope Guarded Document',
            'published_year' => 2025,
        ]);

        $results = Document::query()
            ->filter([
                'q' => ['evil'],
                'domain' => ['1'],
                'publisher' => ['2'],
                'license' => ['3'],
                'year' => ['2025'],
            ])
            ->get();

        $this->assertTrue($results->contains($document));
    }
}
