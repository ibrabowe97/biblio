<?php

namespace Tests\Feature;

use App\Enums\PublisherType;
use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReferencesCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_domains_and_deletion_is_guarded_when_used_by_documents(): void
    {
        $admin = User::factory()->admin()->create();

        // Create view
        $this->actingAs($admin)
            ->get(route('admin.domains.create'))
            ->assertOk()
            ->assertViewIs('admin.domains.create');

        // Store with blank slug -> auto-generated slug
        $this->actingAs($admin)
            ->post(route('admin.domains.store'), [
                'name' => 'Intelligence Artificielle',
                'slug' => '',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.domains.index'))
            ->assertSessionHas('status');

        $domain = Domain::query()->where('slug', 'intelligence-artificielle')->first();
        $this->assertNotNull($domain);
        $this->assertSame('Intelligence Artificielle', $domain->name);
        $this->assertTrue($domain->is_active);

        // Index displays domain with documents_count
        $doc = Document::factory()->for($domain)->create();
        $indexResponse = $this->actingAs($admin)->get(route('admin.domains.index'));
        $indexResponse->assertOk();
        $indexResponse->assertViewIs('admin.domains.index');
        $indexResponse->assertSee('Intelligence Artificielle');
        $listedDomain = $indexResponse->viewData('domains')->firstWhere('id', $domain->id);
        $this->assertSame(1, $listedDomain->documents_count);

        // Edit & Update
        $this->actingAs($admin)
            ->get(route('admin.domains.edit', $domain))
            ->assertOk()
            ->assertViewIs('admin.domains.edit');

        $this->actingAs($admin)
            ->put(route('admin.domains.update', $domain), [
                'name' => 'IA & Systèmes Experts',
                'slug' => 'ia-systemes-experts',
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.domains.index'))
            ->assertSessionHas('status');

        $domain->refresh();
        $this->assertSame('IA & Systèmes Experts', $domain->name);
        $this->assertSame('ia-systemes-experts', $domain->slug);
        $this->assertFalse($domain->is_active);

        // Deletion guard: linked to 1 document -> refused with clear French error flash, NOT deleted
        $this->actingAs($admin)
            ->delete(route('admin.domains.destroy', $domain))
            ->assertRedirect(route('admin.domains.index'))
            ->assertSessionHas('error', 'Impossible de supprimer cette entrée car elle est utilisée par 1 document(s). Désactivez-la plutôt.');

        $this->assertDatabaseHas('domains', ['id' => $domain->id]);

        // Unlink (delete document), then domain deletion succeeds
        $doc->delete();

        $this->actingAs($admin)
            ->delete(route('admin.domains.destroy', $domain))
            ->assertRedirect(route('admin.domains.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('domains', ['id' => $domain->id]);
    }

    public function test_admin_can_crud_publishers_and_deletion_is_guarded_when_used_by_documents(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.publishers.create'))
            ->assertOk()
            ->assertViewIs('admin.publishers.create');

        // Store with blank slug -> auto-generated slug
        $this->actingAs($admin)
            ->post(route('admin.publishers.store'), [
                'name' => 'Presses Universitaires de Lyon',
                'slug' => '',
                'type' => PublisherType::Etablissement->value,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.publishers.index'))
            ->assertSessionHas('status');

        $publisher = Publisher::query()->where('slug', 'presses-universitaires-de-lyon')->first();
        $this->assertNotNull($publisher);
        $this->assertSame(PublisherType::Etablissement, $publisher->type);
        $this->assertTrue($publisher->is_active);

        $doc = Document::factory()->for($publisher)->create();

        // Index with documents_count
        $indexResponse = $this->actingAs($admin)->get(route('admin.publishers.index'));
        $indexResponse->assertOk();
        $indexResponse->assertViewIs('admin.publishers.index');
        $indexResponse->assertSee('Presses Universitaires de Lyon');
        $listed = $indexResponse->viewData('publishers')->firstWhere('id', $publisher->id);
        $this->assertSame(1, $listed->documents_count);

        // Edit & Update
        $this->actingAs($admin)
            ->get(route('admin.publishers.edit', $publisher))
            ->assertOk()
            ->assertViewIs('admin.publishers.edit');

        $this->actingAs($admin)
            ->put(route('admin.publishers.update', $publisher), [
                'name' => 'Éditions de Lyon',
                'slug' => 'editions-de-lyon',
                'type' => PublisherType::Edition->value,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.publishers.index'))
            ->assertSessionHas('status');

        $publisher->refresh();
        $this->assertSame('Éditions de Lyon', $publisher->name);
        $this->assertSame('editions-de-lyon', $publisher->slug);
        $this->assertSame(PublisherType::Edition, $publisher->type);
        $this->assertFalse($publisher->is_active);

        // Deletion guard when linked
        $this->actingAs($admin)
            ->delete(route('admin.publishers.destroy', $publisher))
            ->assertRedirect(route('admin.publishers.index'))
            ->assertSessionHas('error', 'Impossible de supprimer cette entrée car elle est utilisée par 1 document(s). Désactivez-la plutôt.');

        $this->assertDatabaseHas('publishers', ['id' => $publisher->id]);

        // Unlink and delete
        $doc->delete();

        $this->actingAs($admin)
            ->delete(route('admin.publishers.destroy', $publisher))
            ->assertRedirect(route('admin.publishers.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('publishers', ['id' => $publisher->id]);
    }

    public function test_admin_can_crud_licenses_and_deletion_is_guarded_when_used_by_documents(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.licenses.create'))
            ->assertOk()
            ->assertViewIs('admin.licenses.create');

        // Store normalizes code to uppercase
        $this->actingAs($admin)
            ->post(route('admin.licenses.store'), [
                'name' => 'Creative Commons BY-NC 4.0',
                'code' => 'cc-by-nc-4.0',
                'url' => 'https://creativecommons.org/licenses/by-nc/4.0/',
                'description' => 'Attribution, pas d’utilisation commerciale.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.licenses.index'))
            ->assertSessionHas('status');

        $license = License::query()->where('code', 'CC-BY-NC-4.0')->first();
        $this->assertNotNull($license);
        $this->assertSame('Creative Commons BY-NC 4.0', $license->name);
        $this->assertSame('https://creativecommons.org/licenses/by-nc/4.0/', $license->url);
        $this->assertTrue($license->is_active);

        $doc = Document::factory()->for($license)->create();

        // Index with documents_count
        $indexResponse = $this->actingAs($admin)->get(route('admin.licenses.index'));
        $indexResponse->assertOk();
        $indexResponse->assertViewIs('admin.licenses.index');
        $indexResponse->assertSee('CC-BY-NC-4.0');
        $listed = $indexResponse->viewData('licenses')->firstWhere('id', $license->id);
        $this->assertSame(1, $listed->documents_count);

        // Edit & Update
        $this->actingAs($admin)
            ->get(route('admin.licenses.edit', $license))
            ->assertOk()
            ->assertViewIs('admin.licenses.edit');

        $this->actingAs($admin)
            ->put(route('admin.licenses.update', $license), [
                'name' => 'CC BY-NC-SA 4.0',
                'code' => 'cc-by-nc-sa-4.0',
                'url' => 'https://creativecommons.org/licenses/by-nc-sa/4.0/',
                'description' => 'Partage dans les mêmes conditions.',
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.licenses.index'))
            ->assertSessionHas('status');

        $license->refresh();
        $this->assertSame('CC BY-NC-SA 4.0', $license->name);
        $this->assertSame('CC-BY-NC-SA-4.0', $license->code);
        $this->assertFalse($license->is_active);

        // Deletion guard when linked
        $this->actingAs($admin)
            ->delete(route('admin.licenses.destroy', $license))
            ->assertRedirect(route('admin.licenses.index'))
            ->assertSessionHas('error', 'Impossible de supprimer cette entrée car elle est utilisée par 1 document(s). Désactivez-la plutôt.');

        $this->assertDatabaseHas('licenses', ['id' => $license->id]);

        // Unlink and delete
        $doc->delete();

        $this->actingAs($admin)
            ->delete(route('admin.licenses.destroy', $license))
            ->assertRedirect(route('admin.licenses.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('licenses', ['id' => $license->id]);
    }
}
