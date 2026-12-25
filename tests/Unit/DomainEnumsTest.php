<?php

namespace Tests\Unit;

use App\Enums\PublisherType;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use PHPUnit\Framework\TestCase;

class DomainEnumsTest extends TestCase
{
    public function test_user_role_values_and_french_labels(): void
    {
        $this->assertSame('client', UserRole::Client->value);
        $this->assertSame('admin', UserRole::Admin->value);

        $this->assertSame('Client', UserRole::Client->label());
        $this->assertSame('Administrateur', UserRole::Admin->label());
    }

    public function test_user_status_values_labels_and_badge_classes(): void
    {
        $this->assertSame('active', UserStatus::Active->value);
        $this->assertSame('suspended', UserStatus::Suspended->value);
        $this->assertSame('archived', UserStatus::Archived->value);

        $this->assertSame('Actif', UserStatus::Active->label());
        $this->assertSame('Suspendu', UserStatus::Suspended->label());
        $this->assertSame('Archivé', UserStatus::Archived->label());

        foreach (UserStatus::cases() as $status) {
            $this->assertNotEmpty($status->badgeClasses());
        }
    }

    public function test_publisher_type_values_and_french_labels(): void
    {
        $this->assertSame('edition', PublisherType::Edition->value);
        $this->assertSame('etablissement', PublisherType::Etablissement->value);
        $this->assertSame('organisation', PublisherType::Organisation->value);

        $this->assertSame("Maison d'édition", PublisherType::Edition->label());
        $this->assertSame('Établissement', PublisherType::Etablissement->label());
        $this->assertSame('Organisation', PublisherType::Organisation->label());
    }
}
