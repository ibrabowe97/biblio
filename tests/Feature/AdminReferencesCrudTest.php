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
        $this->actingAs($admin, 'admin')
            ->get(route('admin.domains.create'))
            ->assertOk()
            ->assertViewIs('admin.domains.create');

        // Store with blank slug -> auto-generated slug
        $this->actingAs($admin, 'admin')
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
        $indexResponse = $this->actingAs($admin, 'admin')->get(route('admin.domains.index'));
        $indexResponse->assertOk();
        $indexResponse->assertViewIs('admin.domains.index');
        $indexResponse->assertSee('Intelligence Artificielle');
        $listedDomain = $indexResponse->viewData('domains')->firstWhere('id', $domain->id);
        $this->assertSame(1, $listedDomain->documents_count);

        // Edit & Update
        $this->actingAs($admin, 'admin')
            ->get(route('admin.domains.edit', $domain))
            ->assertOk()
            ->assertViewIs('admin.domains.edit');

        $this->actingAs($admin, 'admin')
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
        $this->actingAs($admin, 'admin')
            ->delete(route('admin.domains.destroy', $domain))
            ->assertRedirect(route('admin.domains.index'))
            ->assertSessionHas('error', 'Impossible de supprimer cette entrée car elle est utilisée par 1 document(s). Désactivez-la plutôt.');

        $this->assertDatabaseHas('domains', ['id' => $domain->id]);

        // Unlink (delete document), then domain deletion succeeds
        $doc->delete();

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.domains.destroy', $domain))
            ->assertRedirect(route('admin.domains.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('domains', ['id' => $domain->id]);
    }

    public function test_admin_can_crud_publishers_and_deletion_is_guarded_when_used_by_documents(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.publishers.create'))
            ->assertOk()
            ->assertViewIs('admin.publishers.create');

        // Store with blank slug -> auto-generated slug
        $this->actingAs($admin, 'admin')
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
        $indexResponse = $this->actingAs($admin, 'admin')->get(route('admin.publishers.index'));
        $indexResponse->assertOk();
        $indexResponse->assertViewIs('admin.publishers.index');
        $indexResponse->assertSee('Presses Universitaires de Lyon');
        $listed = $indexResponse->viewData('publishers')->firstWhere('id', $publisher->id);
        $this->assertSame(1, $listed->documents_count);

        // Edit & Update
        $this->actingAs($admin, 'admin')
            ->get(route('admin.publishers.edit', $publisher))
            ->assertOk()
            ->assertViewIs('admin.publishers.edit');

        $this->actingAs($admin, 'admin')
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
        $this->actingAs($admin, 'admin')
            ->delete(route('admin.publishers.destroy', $publisher))
            ->assertRedirect(route('admin.publishers.index'))
            ->assertSessionHas('error', 'Impossible de supprimer cette entrée car elle est utilisée par 1 document(s). Désactivez-la plutôt.');

        $this->assertDatabaseHas('publishers', ['id' => $publisher->id]);

        // Unlink and delete
        $doc->delete();

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.publishers.destroy', $publisher))
            ->assertRedirect(route('admin.publishers.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('publishers', ['id' => $publisher->id]);
    }

    public function test_admin_can_crud_licenses_and_deletion_is_guarded_when_used_by_documents(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.licenses.create'))
            ->assertOk()
            ->assertViewIs('admin.licenses.create');

        // Store normalizes code to uppercase
        $this->actingAs($admin, 'admin')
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
        $indexResponse = $this->actingAs($admin, 'admin')->get(route('admin.licenses.index'));
        $indexResponse->assertOk();
        $indexResponse->assertViewIs('admin.licenses.index');
        $indexResponse->assertSee('CC-BY-NC-4.0');
        $listed = $indexResponse->viewData('licenses')->firstWhere('id', $license->id);
        $this->assertSame(1, $listed->documents_count);

        // Edit & Update
        $this->actingAs($admin, 'admin')
            ->get(route('admin.licenses.edit', $license))
            ->assertOk()
            ->assertViewIs('admin.licenses.edit');

        $this->actingAs($admin, 'admin')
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
        $this->actingAs($admin, 'admin')
            ->delete(route('admin.licenses.destroy', $license))
            ->assertRedirect(route('admin.licenses.index'))
            ->assertSessionHas('error', 'Impossible de supprimer cette entrée car elle est utilisée par 1 document(s). Désactivez-la plutôt.');

        $this->assertDatabaseHas('licenses', ['id' => $license->id]);

        // Unlink and delete
        $doc->delete();

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.licenses.destroy', $license))
            ->assertRedirect(route('admin.licenses.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('licenses', ['id' => $license->id]);
    }

    public function test_reference_requests_preserve_is_active_defaults_uniqueness_ignore_and_french_validation(): void
    {
        $admin = User::factory()->admin()->create();

        // 1. Domain: omitted is_active defaults to true on store, false on update; own name/slug ignored on update; duplicates rejected in French
        $this->actingAs($admin, 'admin')
            ->post(route('admin.domains.store'), [
                'name' => 'Physique Quantique',
                'slug' => '',
            ])
            ->assertRedirect(route('admin.domains.index'));

        $domainA = Domain::query()->where('slug', 'physique-quantique')->firstOrFail();
        $this->assertTrue($domainA->is_active);

        $domainB = Domain::factory()->create(['name' => 'Biologie', 'slug' => 'biologie']);

        // Updating domainA keeping its own name/slug with omitted is_active succeeds and sets is_active = false
        $this->actingAs($admin, 'admin')
            ->put(route('admin.domains.update', $domainA), [
                'name' => 'Physique Quantique',
                'slug' => 'physique-quantique',
            ])
            ->assertRedirect(route('admin.domains.index'));

        $this->assertFalse($domainA->refresh()->is_active);

        // Colliding with domainB fails with French messages
        $this->actingAs($admin, 'admin')
            ->put(route('admin.domains.update', $domainA), [
                'name' => 'Biologie',
                'slug' => 'biologie',
            ])
            ->assertSessionHasErrors([
                'name' => 'Ce nom de domaine existe déjà.',
                'slug' => 'Ce slug est déjà utilisé par un autre domaine.',
            ]);

        // Crafted non-string payload returns French validation error cleanly (no 500)
        $nonStringDomain = $this->actingAs($admin, 'admin')
            ->post(route('admin.domains.store'), [
                'name' => ['invalid'],
                'slug' => 'valid-slug',
            ]);
        $nonStringDomain->assertSessionHasErrors('name');
        $this->assertStringContainsString('chaîne de caractères', (string) session('errors')->first('name'));

        // 2. Publisher: omitted is_active defaults to true on store, false on update; self-ignore & duplicate French errors
        $this->actingAs($admin, 'admin')
            ->post(route('admin.publishers.store'), [
                'name' => 'Éditions Horizon',
                'slug' => '',
                'type' => PublisherType::Edition->value,
            ])
            ->assertRedirect(route('admin.publishers.index'));

        $publisherA = Publisher::query()->where('slug', 'editions-horizon')->firstOrFail();
        $this->assertTrue($publisherA->is_active);

        $publisherB = Publisher::factory()->create(['name' => 'Presses Nord', 'slug' => 'presses-nord']);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.publishers.update', $publisherA), [
                'name' => 'Éditions Horizon',
                'slug' => 'editions-horizon',
                'type' => PublisherType::Edition->value,
            ])
            ->assertRedirect(route('admin.publishers.index'));

        $this->assertFalse($publisherA->refresh()->is_active);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.publishers.update', $publisherA), [
                'name' => 'Presses Nord',
                'slug' => 'presses-nord',
                'type' => PublisherType::Edition->value,
            ])
            ->assertSessionHasErrors([
                'name' => "Cette maison d'édition existe déjà.",
                'slug' => "Ce slug est déjà utilisé par une autre maison d'édition.",
            ]);

        // 3. License: omitted is_active defaults to true on store, false on update; self-ignore & duplicate French errors
        $this->actingAs($admin, 'admin')
            ->post(route('admin.licenses.store'), [
                'name' => 'Licence Ouverte 2.0',
                'code' => 'lo-2.0',
            ])
            ->assertRedirect(route('admin.licenses.index'));

        $licenseA = License::query()->where('code', 'LO-2.0')->firstOrFail();
        $this->assertTrue($licenseA->is_active);

        $licenseB = License::factory()->create(['name' => 'MIT Libre', 'code' => 'MIT']);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.licenses.update', $licenseA), [
                'name' => 'Licence Ouverte 2.0',
                'code' => 'lo-2.0',
            ])
            ->assertRedirect(route('admin.licenses.index'));

        $this->assertFalse($licenseA->refresh()->is_active);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.licenses.update', $licenseA), [
                'name' => 'MIT Libre',
                'code' => 'mit',
            ])
            ->assertSessionHasErrors([
                'name' => 'Cette licence existe déjà.',
                'code' => 'Ce code de licence est déjà utilisé.',
            ]);

        // Whitespace-only url/description on license normalize to null; non-scalar payloads fail cleanly in French
        $this->actingAs($admin, 'admin')
            ->put(route('admin.licenses.update', $licenseA), [
                'name' => 'Licence Ouverte 2.0',
                'code' => 'lo-2.0',
                'url' => '   ',
                'description' => '   ',
            ])
            ->assertRedirect(route('admin.licenses.index'));

        $licenseA->refresh();
        $this->assertNull($licenseA->url);
        $this->assertNull($licenseA->description);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.publishers.store'), [
                'name' => 'Valide',
                'slug' => ['invalid'],
                'type' => PublisherType::Edition->value,
            ])
            ->assertSessionHasErrors('slug');

        $this->actingAs($admin, 'admin')
            ->post(route('admin.licenses.store'), [
                'name' => 'Valide',
                'code' => ['invalid'],
                'url' => ['invalid'],
            ])
            ->assertSessionHasErrors(['code', 'url']);
    }
}
