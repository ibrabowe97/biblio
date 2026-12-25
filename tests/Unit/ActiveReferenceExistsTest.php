<?php

namespace Tests\Unit;

use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Rules\ActiveReferenceExists;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
use Tests\TestCase;

class ActiveReferenceExistsTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_ids_pass_for_domains_publishers_and_licenses(): void
    {
        $domain = Domain::factory()->create(['is_active' => true]);
        $publisher = Publisher::factory()->create(['is_active' => true]);
        $license = License::factory()->create(['is_active' => true]);

        $validator = Validator::make(
            [
                'domain_id' => $domain->id,
                'publisher_id' => (string) $publisher->id,
                'license_id' => $license->id,
            ],
            [
                'domain_id' => [new ActiveReferenceExists('domains')],
                'publisher_id' => [new ActiveReferenceExists('publishers')],
                'license_id' => [new ActiveReferenceExists('licenses')],
            ]
        );

        $this->assertFalse($validator->fails());
    }

    public function test_free_text_custom_value_is_rejected(): void
    {
        $validator = Validator::make(
            ['publisher_id' => 'Maison Perso Inventée'],
            ['publisher_id' => [new ActiveReferenceExists('publishers')]]
        );

        $this->assertTrue($validator->fails());
        $this->assertNotEmpty($validator->errors()->first('publisher_id'));
    }

    public function test_missing_id_is_rejected(): void
    {
        $validator = Validator::make(
            ['domain_id' => 999999],
            ['domain_id' => [new ActiveReferenceExists('domains')]]
        );

        $this->assertTrue($validator->fails());
        $this->assertNotEmpty($validator->errors()->first('domain_id'));
    }

    public function test_inactive_reference_record_is_rejected(): void
    {
        $inactiveDomain = Domain::factory()->inactive()->create();
        $inactivePublisher = Publisher::factory()->inactive()->create();
        $inactiveLicense = License::factory()->inactive()->create();

        $validator = Validator::make(
            [
                'domain_id' => $inactiveDomain->id,
                'publisher_id' => $inactivePublisher->id,
                'license_id' => $inactiveLicense->id,
            ],
            [
                'domain_id' => [new ActiveReferenceExists('domains')],
                'publisher_id' => [new ActiveReferenceExists('publishers')],
                'license_id' => [new ActiveReferenceExists('licenses')],
            ]
        );

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('domain_id'));
        $this->assertTrue($validator->errors()->has('publisher_id'));
        $this->assertTrue($validator->errors()->has('license_id'));
    }

    public function test_unsupported_table_throws_invalid_argument_exception(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ActiveReferenceExists('users');
    }

    public function test_inactive_reference_passes_when_matching_allowed_current_id(): void
    {
        $inactiveDomain = Domain::factory()->inactive()->create();
        $inactivePublisher = Publisher::factory()->inactive()->create();
        $inactiveLicense = License::factory()->inactive()->create();

        $validator = Validator::make(
            [
                'domain_id' => $inactiveDomain->id,
                'publisher_id' => (string) $inactivePublisher->id,
                'license_id' => $inactiveLicense->id,
            ],
            [
                'domain_id' => [new ActiveReferenceExists('domains', $inactiveDomain->id)],
                'publisher_id' => [new ActiveReferenceExists('publishers', $inactivePublisher->id)],
                'license_id' => [new ActiveReferenceExists('licenses', $inactiveLicense->id)],
            ]
        );

        $this->assertFalse($validator->fails());
    }

    public function test_different_inactive_reference_is_still_rejected_when_allowed_current_id_is_set(): void
    {
        $currentInactiveDomain = Domain::factory()->inactive()->create();
        $otherInactiveDomain = Domain::factory()->inactive()->create();

        $validator = Validator::make(
            ['domain_id' => $otherInactiveDomain->id],
            ['domain_id' => [new ActiveReferenceExists('domains', $currentInactiveDomain->id)]]
        );

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('domain_id'));
    }

    public function test_non_existent_id_is_rejected_even_if_it_matches_allowed_current_id(): void
    {
        $validator = Validator::make(
            ['domain_id' => 999999],
            ['domain_id' => [new ActiveReferenceExists('domains', 999999)]]
        );

        $this->assertTrue($validator->fails());
    }
}
