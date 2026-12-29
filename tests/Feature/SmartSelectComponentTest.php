<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Models\User;
use App\Support\SamplePdfGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SmartSelectComponentTest extends TestCase
{
    use RefreshDatabase;

    public function test_renders_native_select_when_options_count_is_ten_or_less(): void
    {
        $domains = Domain::factory()->count(10)->create();
        $selectedDomain = $domains->first();

        $html = Blade::render(
            '<x-smart-select name="domain_id" label="Domaine" :options="$domains" :selected="$selectedId" empty-label="Tous les domaines" />',
            [
                'domains' => $domains,
                'selectedId' => $selectedDomain->id,
            ]
        );

        $this->assertStringContainsString('data-smart-select="native"', $html);
        $this->assertStringNotContainsString('data-smart-select="autocomplete"', $html);
        $this->assertStringContainsString('<select', $html);
        $this->assertStringContainsString('name="domain_id"', $html);
        $this->assertStringContainsString('Tous les domaines', $html);
        $this->assertStringContainsString($selectedDomain->name, $html);
        $this->assertMatchesRegularExpression(
            '/<option[^>]*value="'.$selectedDomain->id.'"[^>]*selected/i',
            $html
        );
    }

    public function test_renders_autocomplete_combobox_when_options_count_exceeds_ten(): void
    {
        $options = collect(range(1, 11))->map(fn (int $i) => [
            'id' => $i,
            'label' => "Éditeur Numéro {$i}",
        ])->all();

        $html = Blade::render(
            '<x-smart-select name="publisher_id" label="Maison d’édition" :options="$options" :selected="3" placeholder="Rechercher un éditeur..." :required="true" />',
            ['options' => $options]
        );

        $this->assertStringContainsString('data-smart-select="autocomplete"', $html);
        $this->assertStringNotContainsString('data-smart-select="native"', $html);
        $this->assertStringContainsString('<input', $html);
        $this->assertStringContainsString('type="hidden"', $html);
        $this->assertStringContainsString('name="publisher_id"', $html);
        $this->assertStringContainsString(':value="selectedId"', $html);
        $this->assertStringContainsString('role="combobox"', $html);
        $this->assertStringContainsString('autocomplete="off"', $html);
        $this->assertStringContainsString('x-model="query"', $html);
        $this->assertStringContainsString('@mousedown.prevent="select(option)"', $html);
        $this->assertStringContainsString('Aucune correspondance trouvée : veuillez sélectionner une valeur dans la liste.', $html);
        $this->assertStringContainsString('Éditeur Numéro 3', $html);
    }

    public function test_front_office_forms_use_smart_select_and_switch_to_autocomplete_above_ten_options(): void
    {
        $user = User::factory()->create();
        Domain::factory()->count(3)->create();
        Publisher::factory()->count(12)->create();
        License::factory()->count(4)->create();

        $document = Document::factory()->pending()->for($user)->create([
            'domain_id' => Domain::first()->id,
            'publisher_id' => Publisher::first()->id,
            'license_id' => License::first()->id,
        ]);

        // Catalog page uses smart-select (publishers > 10 => autocomplete, domains <= 10 => native)
        $catalogResponse = $this->get(route('catalog.index'));
        $catalogResponse->assertOk();
        $catalogResponse->assertSee('data-smart-select="native"', false);
        $catalogResponse->assertSee('data-smart-select="autocomplete"', false);

        // Document create page uses smart-select
        $createResponse = $this->actingAs($user)->get(route('documents.create'));
        $createResponse->assertOk();
        $createResponse->assertSee('data-smart-select="native"', false);
        $createResponse->assertSee('data-smart-select="autocomplete"', false);

        // Document edit page uses smart-select
        $editResponse = $this->actingAs($user)->get(route('documents.edit', $document));
        $editResponse->assertOk();
        $editResponse->assertSee('data-smart-select="native"', false);
        $editResponse->assertSee('data-smart-select="autocomplete"', false);
    }

    public function test_server_rejects_custom_text_for_reference_selects_on_document_store(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $pdf = UploadedFile::fake()->createWithContent(
            'manuel.pdf',
            SamplePdfGenerator::buildMultiPagePdf(['Page 1'])
        );

        $response = $this->actingAs($user)->post(route('documents.store'), [
            'title' => 'Document avec texte libre',
            'author' => 'Auteur Test',
            'domain_id' => 'Domaine Inventé',
            'publisher_id' => 'Éditeur Inventé',
            'license_id' => 'Licence Inventée',
            'published_year' => 2026,
            'description' => 'Tentative de saisie libre hors référentiel.',
            'pdf' => $pdf,
            'license_attestation' => '1',
        ]);

        $response->assertSessionHasErrors(['domain_id', 'publisher_id', 'license_id']);
        $this->assertDatabaseCount('documents', 0);
    }

    public function test_back_office_views_use_smart_select_and_no_blade_template_contains_raw_select(): void
    {
        $admin = User::factory()->admin()->create();
        $publisher = Publisher::factory()->create();

        // Admin documents index status filter uses smart-select
        $this->actingAs($admin, 'admin')
            ->get(route('admin.documents.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('id="admin-filter-status"', false)
            ->assertSee('data-smart-select="native"', false);

        // Admin clients index status filter uses smart-select
        $this->actingAs($admin, 'admin')
            ->get(route('admin.clients.index', ['status' => 'active']))
            ->assertOk()
            ->assertSee('id="clients-filter-status"', false)
            ->assertSee('data-smart-select="native"', false);

        // Admin publishers create & edit type selects use smart-select
        $this->actingAs($admin, 'admin')
            ->get(route('admin.publishers.create'))
            ->assertOk()
            ->assertSee('name="type"', false)
            ->assertSee('data-smart-select="native"', false);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.publishers.edit', $publisher))
            ->assertOk()
            ->assertSee('name="type"', false)
            ->assertSee('data-smart-select="native"', false);

        // Audit every Blade template: ONLY components/smart-select.blade.php may contain <select
        $bladeFiles = File::allFiles(resource_path('views'));
        foreach ($bladeFiles as $file) {
            $relative = str_replace('\\', '/', $file->getRelativePathname());
            if ($relative === 'components/smart-select.blade.php') {
                continue;
            }

            $this->assertStringNotContainsString(
                '<select',
                File::get($file->getPathname()),
                'Raw <select> found in '.$relative,
            );
        }
    }

    public function test_smart_select_validate_on_leave_resolves_exact_typed_match_and_rejects_unmatched_text(): void
    {
        $appJsPath = resource_path('js/app.js');
        $script = <<<'JS'
const fs = require('node:fs');
const src = fs.readFileSync(process.argv[1], 'utf8');
const match = src.match(/Alpine\.data\('smartSelect',\s*(\(config\)\s*=>\s*\(\{[\s\S]*?\}\))\);/);
if (!match) {
    console.error('smartSelect component not found');
    process.exit(1);
}
const factory = eval(match[1]);

const options = [
    { id: '1', label: 'Éditions Gallimard' },
    { id: '2', label: 'Dunod' },
];

// 1. Exact typed label match (case & accent insensitive) on blur selects the option
const compMatch = factory({ options, selectedId: '', allowEmpty: true });
compMatch.init();
compMatch.query = 'editions gallimard';
compMatch.onInput();
compMatch.validateOnLeave();

// 2. Non-matching free text on blur clears selection and sets invalidError
const compInvalid = factory({ options, selectedId: '', allowEmpty: true });
compInvalid.init();
compInvalid.query = 'Éditeur Inventé';
compInvalid.onInput();
compInvalid.validateOnLeave();

console.log(JSON.stringify({
    exactMatch: {
        selectedId: compMatch.selectedId,
        query: compMatch.query,
        invalidError: compMatch.invalidError,
        open: compMatch.open,
    },
    invalidText: {
        selectedId: compInvalid.selectedId,
        query: compInvalid.query,
        invalidError: compInvalid.invalidError,
        open: compInvalid.open,
    },
}));
JS;

        $result = Process::run(['node', '-e', $script, $appJsPath]);
        $this->assertTrue($result->successful(), $result->errorOutput());

        $output = json_decode($result->output(), true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame('1', $output['exactMatch']['selectedId']);
        $this->assertSame('Éditions Gallimard', $output['exactMatch']['query']);
        $this->assertSame('', $output['exactMatch']['invalidError']);
        $this->assertFalse($output['exactMatch']['open']);

        $this->assertSame('', $output['invalidText']['selectedId']);
        $this->assertSame('', $output['invalidText']['query']);
        $this->assertSame(
            'Aucune correspondance trouvée : veuillez sélectionner une valeur dans la liste.',
            $output['invalidText']['invalidError']
        );
        $this->assertFalse($output['invalidText']['open']);
    }
}
